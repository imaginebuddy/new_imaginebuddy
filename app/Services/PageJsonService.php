<?php

namespace App\Services;

use App\Models\Categories;
use App\Models\SeoLandingPage;
use App\Models\SeoLandingPageSection;
use App\Models\VerticalSectionPreset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Purify;

class PageJsonService
{
    public function __construct(
        protected VerticalSectionPresetService $presetService
    ) {}

    /**
     * Decode and sanitize raw JSON input (supports markdown fences, BOM, smart quotes, trailing commas).
     *
     * @throws ValidationException
     */
    public function decodeJson(string $rawJson): array
    {
        $raw = trim($rawJson);

        if (substr($raw, 0, 3) === "\xEF\xBB\xBF") {
            $raw = substr($raw, 3);
        }

        if (Str::startsWith($raw, '```json')) {
            $raw = Str::after($raw, '```json');
        } elseif (Str::startsWith($raw, '```')) {
            $raw = Str::after($raw, '```');
        }
        if (Str::endsWith($raw, '```')) {
            $raw = Str::beforeLast($raw, '```');
        }
        $raw = trim($raw);

        $raw = str_replace(
            ["\xE2\x80\x9C", "\xE2\x80\x9D", "\xE2\x80\x98", "\xE2\x80\x99", '“', '”', '‘', '’'],
            ['"', '"', "'", "'", '"', '"', "'", "'"],
            $raw
        );

        $data = json_decode($raw, true);

        if (!$data) {
            $sanitized = preg_replace_callback('/"(?:\\\\.|[^"\\\\])*"/s', function ($matches) {
                return str_replace(
                    ["\r\n", "\n", "\r", "\t"],
                    ['\n', '\n', '\n', '\t'],
                    $matches[0]
                );
            }, $raw);

            $sanitized = preg_replace('/,\s*([\}\]])/m', '$1', $sanitized);
            $data = json_decode($sanitized, true);

            if (!$data) {
                $sanitized = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $sanitized);
                $data = json_decode($sanitized, true);
            }
        }

        if (!$data || !is_array($data)) {
            $lastErr = json_last_error_msg();
            throw ValidationException::withMessages([
                'json_content' => ['Invalid JSON structure: ' . $lastErr . '. Please verify that quotes inside content are escaped (\") and all brackets/commas match.'],
            ]);
        }

        return $data;
    }

    /**
     * Validate decoded JSON payload against vertical and section schemas.
     *
     * @throws ValidationException
     */
    public function validateImportPayload(array $data): array
    {
        $pageData = isset($data['page']) && is_array($data['page']) ? $data['page'] : $data;
        $sectionsData = $data['sections'] ?? null;

        $errors = [];

        if (empty($pageData['title']) || !is_string($pageData['title'])) {
            $errors['title'][] = 'The JSON must contain a non-empty "title" field.';
        }

        if (isset($pageData['route_prefix']) && $pageData['route_prefix'] !== '') {
            if (!$this->presetService->isValidVertical($pageData['route_prefix'])) {
                $allowed = implode(', ', $this->presetService->getVerticalKeys());
                $errors['route_prefix'][] = "Invalid route_prefix '{$pageData['route_prefix']}'. Allowed verticals: {$allowed}.";
            }
        }

        if (isset($pageData['page_type']) && $pageData['page_type'] !== '') {
            if (!in_array($pageData['page_type'], ['solution', 'hub'], true)) {
                $errors['page_type'][] = "Invalid page_type '{$pageData['page_type']}'. Allowed values: solution, hub.";
            }
        }

        if ($sectionsData !== null) {
            if (!is_array($sectionsData)) {
                $errors['sections'][] = 'The "sections" field must be an array.';
            } else {
                $supported = implode(', ', $this->presetService->getSupportedSectionTypes());
                foreach ($sectionsData as $index => $sec) {
                    if (!is_array($sec)) {
                        $errors["sections.{$index}"][] = "Section at index {$index} must be an object.";
                        continue;
                    }

                    $rawType = $sec['type'] ?? 'rich_text';
                    if (!is_string($rawType) || !$this->presetService->isSupportedSectionType($rawType)) {
                        $errors["sections.{$index}.type"][] = "Unsupported section type '{$rawType}' at index {$index}. Supported types: {$supported}.";
                    }

                    if (isset($sec['settings']) && !is_array($sec['settings'])) {
                        $errors["sections.{$index}.settings"][] = "Section 'settings' at index {$index} must be an object or array.";
                    }
                }
            }
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }

        return [
            'page' => $pageData,
            'sections' => is_array($sectionsData) ? $sectionsData : [],
            'attached_prompts' => $data['attached_prompts'] ?? ($pageData['attached_prompts'] ?? []),
        ];
    }

    /**
     * Import a page and its sections from raw JSON string.
     *
     * @throws ValidationException
     */
    public function import(string $rawJson, array $options = []): SeoLandingPage
    {
        $decoded = $this->decodeJson($rawJson);
        $validated = $this->validateImportPayload($decoded);

        $pageData = $validated['page'];
        $sectionsData = $validated['sections'];
        $attachedPrompts = $validated['attached_prompts'];

        return DB::transaction(function () use ($pageData, $sectionsData, $attachedPrompts, $options) {
            $pageId = $options['page_id'] ?? null;
            $isNew = empty($pageId);

            if ($pageId) {
                $page = SeoLandingPage::findOrFail($pageId);
            } else {
                $page = new SeoLandingPage();
                $page->preview_token = Str::random(64);
            }

            // Always enforce draft mode on import
            $page->status = 'draft';
            $page->user_id = $options['user_id'] ?? ($page->user_id ?: ($pageData['user_id'] ?? auth()->id()));

            if (!empty($options['category_id'])) {
                $page->category_id = $options['category_id'];
            } elseif (!empty($pageData['category'])) {
                $matchedCat = Categories::where('name', 'LIKE', '%' . trim($pageData['category']) . '%')->first();
                if ($matchedCat) {
                    $page->category_id = $matchedCat->id;
                }
            }

            $page->route_prefix = !empty($pageData['route_prefix'])
                ? $pageData['route_prefix']
                : ($page->route_prefix ?: 'use-case');

            $page->page_type = !empty($pageData['page_type'])
                ? $pageData['page_type']
                : ($page->page_type ?: 'solution');

            $page->title = $pageData['title'];
            $page->internal_name = !empty($pageData['internal_name']) ? $pageData['internal_name'] : $pageData['title'];

            $slugCandidate = !empty($pageData['slug']) ? Str::slug($pageData['slug']) : Str::slug($pageData['title']);
            if (!$page->exists || ($page->slug !== $slugCandidate)) {
                $slug = $slugCandidate;
                $counter = 1;
                while (
                    SeoLandingPage::where('route_prefix', $page->route_prefix)
                        ->where('slug', $slug)
                        ->where('id', '!=', $page->id ?? 0)
                        ->exists()
                ) {
                    $slug = $slugCandidate . '-' . $counter++;
                }
                $page->slug = $slug;
            }

            $page->icon = $pageData['icon'] ?? $page->icon;
            $page->header_badge = $pageData['header_badge'] ?? $page->header_badge;
            $page->header_cta_text = $pageData['header_cta_text'] ?? $page->header_cta_text;
            $page->header_cta_url = $pageData['header_cta_url'] ?? $page->header_cta_url;
            $page->header_cta_subtext = $pageData['header_cta_subtext'] ?? $page->header_cta_subtext;
            $page->before_label = $pageData['before_label'] ?? $page->before_label;
            $page->after_label = $pageData['after_label'] ?? $page->after_label;

            if (!empty($pageData['before_image'])) {
                $page->before_image = $pageData['before_image'];
            }
            if (!empty($pageData['after_image'])) {
                $page->after_image = $pageData['after_image'];
            }
            if (!empty($pageData['featured_image'])) {
                $page->featured_image = $pageData['featured_image'];
            }
            if (!empty($pageData['featured_image_alt'])) {
                $page->featured_image_alt = $pageData['featured_image_alt'];
            }

            $page->excerpt = $pageData['excerpt'] ?? $page->excerpt;
            $page->target_audience = $pageData['target_audience'] ?? $page->target_audience;
            $page->primary_keyword = $pageData['primary_keyword'] ?? $page->primary_keyword;
            $page->secondary_keywords = is_array($pageData['secondary_keywords'] ?? null)
                ? implode(', ', $pageData['secondary_keywords'])
                : ($pageData['secondary_keywords'] ?? $page->secondary_keywords);

            if (!empty($pageData['search_intent']) && in_array($pageData['search_intent'], ['informational', 'commercial', 'transactional'], true)) {
                $page->search_intent = $pageData['search_intent'];
            } elseif (!$page->search_intent) {
                $page->search_intent = 'informational';
            }

            $page->meta_title = $pageData['meta_title'] ?? $page->meta_title;
            $page->meta_description = $pageData['meta_description'] ?? $page->meta_description;
            $page->meta_keywords = is_array($pageData['meta_keywords'] ?? null)
                ? implode(', ', $pageData['meta_keywords'])
                : ($pageData['meta_keywords'] ?? $page->meta_keywords);
            $page->canonical_url = $pageData['canonical_url'] ?? $page->canonical_url;
            $page->robots = $pageData['robots'] ?? ($page->robots ?: 'index, follow');
            $page->og_title = $pageData['og_title'] ?? ($pageData['meta_title'] ?? $page->title);
            $page->og_description = $pageData['og_description'] ?? ($pageData['meta_description'] ?? $page->excerpt);
            $page->schema_type = $pageData['schema_type'] ?? ($page->schema_type ?: 'Service');

            if (isset($pageData['enable_table_of_contents'])) {
                $page->enable_table_of_contents = (bool) $pageData['enable_table_of_contents'];
            }

            $page->save();

            // Persist imported sections, or seed vertical preset if new page omitted sections
            if (!empty($sectionsData)) {
                $replaceSections = $options['replace_sections'] ?? true;
                if ($replaceSections) {
                    $page->sections()->delete();
                }

                $sortOrder = $replaceSections ? 1 : (((int) $page->sections()->max('sort_order')) + 1);
                foreach ($sectionsData as $sec) {
                    $type = $this->presetService->normalizeSectionType($sec['type'] ?? 'rich_text');
                    $settings = $this->normalizeSectionSettings($type, $sec['settings'] ?? []);

                    $section = new SeoLandingPageSection();
                    $section->landing_page_id = $page->id;
                    $section->type = $type;
                    $section->badge = $sec['badge'] ?? null;
                    $section->heading = $sec['heading'] ?? null;
                    $section->subheading = $sec['subheading'] ?? null;
                    $section->content = !empty($sec['content']) ? Purify::clean($sec['content']) : null;
                    $section->settings = $settings;
                    $section->sort_order = isset($sec['sort_order']) ? (int) $sec['sort_order'] : $sortOrder;
                    $section->is_active = array_key_exists('is_active', $sec) ? (bool) $sec['is_active'] : true;
                    $section->save();

                    $sortOrder++;
                }
            } elseif ($isNew) {
                $this->presetService->seedSectionsForPage($page, 'replace');
            }

            if (!empty($attachedPrompts) && is_array($attachedPrompts)) {
                $page->items()->delete();
                $itemSort = 1;
                foreach ($attachedPrompts as $promptItem) {
                    $promptId = is_array($promptItem) ? ($promptItem['id'] ?? null) : $promptItem;
                    if ($promptId) {
                        $page->items()->create([
                            'item_type' => 'prompt',
                            'item_id' => $promptId,
                            'custom_badge' => is_array($promptItem) ? ($promptItem['custom_badge'] ?? ($promptItem['badge'] ?? null)) : null,
                            'custom_title' => is_array($promptItem) ? ($promptItem['custom_title'] ?? null) : null,
                            'sort_order' => $itemSort++,
                            'is_active' => true,
                        ]);
                    }
                }
            }

            return $page->fresh(['sections', 'items']);
        });
    }

    /**
     * Export a page and its sections in import-compatible JSON structure.
     */
    public function export(SeoLandingPage $page): array
    {
        $page->loadMissing(['sections' => function ($q) {
            $q->orderBy('sort_order', 'asc');
        }, 'items']);

        return [
            'page' => [
                'route_prefix' => $page->route_prefix,
                'page_type' => $page->page_type ?: 'solution',
                'title' => $page->title,
                'internal_name' => $page->internal_name,
                'slug' => $page->slug,
                'icon' => $page->icon,
                'header_badge' => $page->header_badge,
                'header_cta_text' => $page->header_cta_text,
                'header_cta_url' => $page->header_cta_url,
                'header_cta_subtext' => $page->header_cta_subtext,
                'before_label' => $page->before_label,
                'after_label' => $page->after_label,
                'excerpt' => $page->excerpt,
                'target_audience' => $page->target_audience,
                'primary_keyword' => $page->primary_keyword,
                'secondary_keywords' => $page->secondary_keywords,
                'search_intent' => $page->search_intent,
                'meta_title' => $page->meta_title,
                'meta_description' => $page->meta_description,
                'meta_keywords' => $page->meta_keywords,
                'canonical_url' => $page->canonical_url,
                'robots' => $page->robots,
                'schema_type' => $page->schema_type,
                'enable_table_of_contents' => (bool) $page->enable_table_of_contents,
            ],
            'sections' => $page->sections->map(function (SeoLandingPageSection $sec) {
                return [
                    'type' => $sec->type,
                    'badge' => $sec->badge,
                    'heading' => $sec->heading,
                    'subheading' => $sec->subheading,
                    'content' => $sec->content,
                    'settings' => $sec->settings ?? [],
                    'sort_order' => $sec->sort_order,
                    'is_active' => (bool) $sec->is_active,
                ];
            })->values()->all(),
            'attached_prompts' => $page->items
                ->where('item_type', 'prompt')
                ->map(function ($item) {
                    return [
                        'id' => $item->item_id,
                        'custom_badge' => $item->custom_badge,
                        'custom_title' => $item->custom_title,
                    ];
                })->values()->all(),
        ];
    }

    /**
     * Normalize section settings (auto-wrapping bare lists and normalizing metrics_counter stats).
     */
    protected function normalizeSectionSettings(string $type, array $settings): array
    {
        if (!empty($settings) && array_is_list($settings)) {
            $meta = $this->presetService->getSectionMeta($type);
            $rootKey = $meta['settings_schema']['root_key'] ?? 'cards';
            if (in_array($rootKey, ['cards', 'specs', 'stats', 'faqs', 'steps', 'rows', 'areas'], true)) {
                $settings = [$rootKey => $settings];
            } else {
                $settings = ['cards' => $settings];
            }
        }

        if ($type === 'metrics_counter' && !empty($settings['stats']) && is_array($settings['stats'])) {
            foreach ($settings['stats'] as &$st) {
                if (is_array($st)) {
                    $num = $st['number'] ?? ($st['value'] ?? '10x');
                    $st['number'] = $num;
                    $st['value'] = $num;
                }
            }
        }

        return $settings;
    }

    /**
     * Export a VerticalSectionPreset as a logically separate preset JSON payload.
     */
    public function exportPreset(VerticalSectionPreset $preset): array
    {
        return [
            'preset' => [
                'name' => $preset->name,
                'identifier' => $preset->identifier,
                'route_prefix' => $preset->route_prefix,
                'description' => $preset->description,
                'notes' => $preset->notes,
                'is_active' => (bool) $preset->is_active,
                'version' => $preset->version,
            ],
            'sections' => is_array($preset->sections_config) ? array_values($preset->sections_config) : [],
        ];
    }

    /**
     * Import a VerticalSectionPreset from JSON without touching any existing pages.
     *
     * @throws ValidationException
     */
    public function importPreset(string $rawJson, ?int $userId = null): VerticalSectionPreset
    {
        $decoded = $this->decodeJson($rawJson);
        $presetData = isset($decoded['preset']) && is_array($decoded['preset']) ? $decoded['preset'] : $decoded;
        $sectionsData = $decoded['sections'] ?? ($presetData['sections_config'] ?? null);

        $errors = [];

        if (empty($presetData['name']) || !is_string($presetData['name'])) {
            $errors['name'][] = 'Preset JSON must contain a non-empty "name" field.';
        }

        $routePrefix = $presetData['route_prefix'] ?? null;
        if (empty($routePrefix) || !$this->presetService->isValidVertical($routePrefix)) {
            $allowed = implode(', ', $this->presetService->getVerticalKeys());
            $errors['route_prefix'][] = "Invalid or missing preset route_prefix. Allowed verticals: {$allowed}.";
        }

        if (!is_array($sectionsData) || empty($sectionsData)) {
            $errors['sections'][] = 'Preset JSON must contain a non-empty "sections" array.';
        } else {
            $supported = implode(', ', $this->presetService->getSupportedSectionTypes());
            foreach ($sectionsData as $idx => $sec) {
                if (!is_array($sec) || empty($sec['type'])) {
                    $errors["sections.{$idx}"][] = "Section at index {$idx} must be an object with a 'type'.";
                    continue;
                }
                if (!$this->presetService->isSupportedSectionType($sec['type'])) {
                    $errors["sections.{$idx}.type"][] = "Unsupported section type '{$sec['type']}' at index {$idx}. Supported: {$supported}.";
                }
            }
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }

        $normalizedSections = [];
        foreach ($sectionsData as $sec) {
            $type = $this->presetService->normalizeSectionType($sec['type']);
            $normalizedSections[] = [
                'type' => $type,
                'badge' => $sec['badge'] ?? null,
                'heading' => $sec['heading'] ?? null,
                'subheading' => $sec['subheading'] ?? null,
                'content' => !empty($sec['content']) ? Purify::clean($sec['content']) : null,
                'settings' => $this->normalizeSectionSettings($type, is_array($sec['settings'] ?? null) ? $sec['settings'] : []),
                'is_active' => array_key_exists('is_active', $sec) ? (bool) $sec['is_active'] : true,
            ];
        }

        $identifier = !empty($presetData['identifier'])
            ? Str::slug($presetData['identifier'])
            : Str::slug($presetData['name']);

        $existing = VerticalSectionPreset::where('identifier', $identifier)->first();

        if ($existing) {
            $existing->previous_config = [
                'name' => $existing->name,
                'route_prefix' => $existing->route_prefix,
                'description' => $existing->description,
                'notes' => $existing->notes,
                'is_active' => $existing->is_active,
                'sections_config' => $existing->sections_config,
                'version' => $existing->version,
            ];
            $existing->version = $existing->version + 1;
            $preset = $existing;
        } else {
            $preset = new VerticalSectionPreset();
            $preset->identifier = $identifier;
            $preset->version = 1;
        }

        $preset->name = $presetData['name'];
        $preset->route_prefix = $routePrefix;
        $preset->description = $presetData['description'] ?? null;
        $preset->notes = $presetData['notes'] ?? null;
        $preset->is_active = array_key_exists('is_active', $presetData) ? (bool) $presetData['is_active'] : true;
        $preset->sections_config = $normalizedSections;
        $preset->updated_by = $userId ?? auth()->id();
        $preset->save();

        return $preset;
    }
}
