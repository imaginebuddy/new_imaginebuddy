<?php

namespace App\Services;

use App\Models\SeoLandingPage;
use App\Models\SeoLandingPageSection;
use App\Models\VerticalSectionPreset;
use Illuminate\Support\Facades\Schema;
use Purify;

class VerticalSectionPresetService
{
    protected ?bool $hasPresetsTable = null;

    /**
     * Check whether the vertical_section_presets table exists.
     */
    public function hasPresetsTable(): bool
    {
        if ($this->hasPresetsTable === null) {
            try {
                $this->hasPresetsTable = Schema::hasTable('vertical_section_presets');
            } catch (\Throwable $e) {
                $this->hasPresetsTable = false;
            }
        }

        return $this->hasPresetsTable;
    }

    /**
     * Return all configured vertical definitions keyed by route_prefix.
     */
    public function getAllVerticals(): array
    {
        return config('cms_verticals.verticals', []);
    }

    /**
     * Return the list of valid Target Vertical keys.
     */
    public function getVerticalKeys(): array
    {
        return array_keys($this->getAllVerticals());
    }

    /**
     * Check whether a given vertical identifier is supported.
     */
    public function isValidVertical(?string $vertical): bool
    {
        if (empty($vertical)) {
            return false;
        }

        return array_key_exists($vertical, $this->getAllVerticals());
    }

    /**
     * Get configuration for a specific vertical.
     */
    public function getVerticalConfig(string $vertical): ?array
    {
        $verticals = $this->getAllVerticals();

        return $verticals[$vertical] ?? null;
    }

    /**
     * Return all supported section types from the centralized section_library.
     */
    public function getSupportedSectionTypes(): array
    {
        return array_keys($this->getSectionLibrary());
    }

    /**
     * Return the centralized Section Library catalog (single source of truth).
     */
    public function getSectionLibrary(): array
    {
        return config('cms_verticals.section_library', []);
    }

    /**
     * Return section library grouped by category for UI dropdowns.
     */
    public function getGroupedSectionLibrary(): array
    {
        $grouped = [];
        foreach ($this->getSectionLibrary() as $type => $meta) {
            $category = $meta['category'] ?? 'General';
            $grouped[$category][$type] = $meta;
        }

        return $grouped;
    }

    /**
     * Return metadata for a single section type from the Section Library.
     */
    public function getSectionMeta(string $type): ?array
    {
        $normalized = $this->normalizeSectionType($type);
        $library = $this->getSectionLibrary();

        return $library[$normalized] ?? null;
    }

    /**
     * Normalize legacy section type aliases to canonical types.
     */
    public function normalizeSectionType(string $type): string
    {
        $aliases = config('cms_verticals.section_type_aliases', []);

        return $aliases[$type] ?? $type;
    }

    /**
     * Check whether a section type (or its alias) is supported.
     */
    public function isSupportedSectionType(string $type): bool
    {
        $normalized = $this->normalizeSectionType($type);

        return in_array($normalized, $this->getSupportedSectionTypes(), true);
    }

    /**
     * Get the active DB preset mapped to a Target Vertical, if available.
     * Inactive presets are never returned.
     */
    public function getActivePresetForVertical(string $vertical): ?VerticalSectionPreset
    {
        if (!$this->hasPresetsTable()) {
            return null;
        }

        return VerticalSectionPreset::active()
            ->where('route_prefix', $vertical)
            ->orderBy('id', 'asc')
            ->first();
    }

    /**
     * Get the ordered preset section definitions for a vertical and page type.
     * Prefers active DB preset; safely falls back to config/cms_verticals.php if none is active.
     */
    public function getPresetSections(string $vertical, string $pageType = 'solution'): array
    {
        if ($pageType === 'hub') {
            return config('cms_verticals.hub_sections', []);
        }

        $dbPreset = $this->getActivePresetForVertical($vertical);
        if ($dbPreset) {
            $enabled = $dbPreset->enabled_sections;
            if (!empty($enabled)) {
                return $enabled;
            }
        }

        $config = $this->getVerticalConfig($vertical);
        if (!$config || empty($config['sections']) || !is_array($config['sections'])) {
            $fallback = $this->getVerticalConfig('use-case');
            return $fallback['sections'] ?? [];
        }

        return $config['sections'];
    }

    /**
     * Return a lightweight summary of all vertical presets for UI previewing (Add/Edit Page).
     */
    public function getPresetSummaryForUi(): array
    {
        $summary = [];

        foreach ($this->getAllVerticals() as $key => $vertical) {
            $dbPreset = $this->getActivePresetForVertical($key);
            $rawSections = $dbPreset && !empty($dbPreset->enabled_sections)
                ? $dbPreset->enabled_sections
                : ($vertical['sections'] ?? []);

            $solutionSections = [];
            foreach ($rawSections as $idx => $sec) {
                $solutionSections[] = [
                    'sort_order' => $idx + 1,
                    'type' => $sec['type'],
                    'badge' => $sec['badge'] ?? null,
                    'heading' => $sec['heading'] ?? 'Page Title (Hero)',
                ];
            }

            $hubSections = [];
            foreach (config('cms_verticals.hub_sections', []) as $idx => $sec) {
                $hubSections[] = [
                    'sort_order' => $idx + 1,
                    'type' => $sec['type'],
                    'badge' => $sec['badge'] ?? null,
                    'heading' => $sec['heading'] ?? 'Hub Title (Hero)',
                ];
            }

            $summary[$key] = [
                'key' => $key,
                'label' => $dbPreset ? $dbPreset->name : ($vertical['label'] ?? ucwords(str_replace('-', ' ', $key))),
                'preset_id' => $dbPreset?->id,
                'preset_version' => $dbPreset?->version ?? 1,
                'source' => $dbPreset ? 'database' : 'fallback',
                'description' => $dbPreset?->description ?? ($vertical['description'] ?? ''),
                'default_schema_type' => $vertical['default_schema_type'] ?? 'Service',
                'solution' => $solutionSections,
                'hub' => $hubSections,
            ];
        }

        return $summary;
    }

    /**
     * Seed preset sections onto a page.
     *
     * @param  string  $mode  'replace' (deletes existing sections first) or 'append' (adds missing types only)
     * @param  array|null  $customSections  Optional customized sections array (e.g. from Add Page customization)
     * @return int Number of sections created
     */
    public function seedSectionsForPage(SeoLandingPage $page, string $mode = 'replace', ?array $customSections = null): int
    {
        $vertical = $page->route_prefix ?: 'use-case';
        $pageType = $page->page_type ?: 'solution';
        $presets = $customSections !== null
            ? $customSections
            : $this->getPresetSections($vertical, $pageType);

        if (empty($presets)) {
            return 0;
        }

        $existingTypes = [];
        $nextSortOrder = 1;

        if ($mode === 'replace') {
            $page->sections()->delete();
        } else {
            $existingTypes = $page->sections()->pluck('type')->map(function ($t) {
                return $this->normalizeSectionType($t);
            })->toArray();
            $nextSortOrder = ((int) $page->sections()->max('sort_order')) + 1;
        }

        $createdCount = 0;

        foreach ($presets as $preset) {
            if (!is_array($preset) || empty($preset['type'])) {
                continue;
            }
            if (array_key_exists('is_active', $preset) && !$preset['is_active']) {
                continue;
            }

            $type = $this->normalizeSectionType($preset['type']);
            if (!$this->isSupportedSectionType($type)) {
                continue;
            }

            if ($mode === 'append' && in_array($type, $existingTypes, true)) {
                continue;
            }

            $heading = $preset['heading'] ?? null;
            $subheading = $preset['subheading'] ?? null;
            $badge = $preset['badge'] ?? null;

            if ($type === 'hero') {
                $badge = $page->header_badge ?: $badge;
                $heading = $heading ?: $page->title;
                $subheading = $subheading ?: ($page->excerpt ?: 'Generate studio-grade product photos and compliance-ready visuals in minutes.');
            }

            $settings = $this->resolvePresetAssetUrls($preset['settings'] ?? []);
            $content = !empty($preset['content']) ? Purify::clean($preset['content']) : null;

            SeoLandingPageSection::create([
                'landing_page_id' => $page->id,
                'type' => $type,
                'badge' => $badge,
                'heading' => $heading,
                'subheading' => $subheading,
                'content' => $content,
                'settings' => $settings,
                'sort_order' => $nextSortOrder++,
                'is_active' => true,
            ]);

            $createdCount++;
        }

        return $createdCount;
    }

    /**
     * Resolve relative /public/... and /... paths in preset settings to full app URLs.
     */
    protected function resolvePresetAssetUrls(array $settings): array
    {
        if (empty($settings)) {
            return $settings;
        }

        if (!empty($settings['cards']) && is_array($settings['cards'])) {
            foreach ($settings['cards'] as &$card) {
                if (!empty($card['image']) && str_starts_with($card['image'], '/public/')) {
                    $card['image'] = asset(ltrim($card['image'], '/'));
                }
                if (!empty($card['cta_url']) && str_starts_with($card['cta_url'], '/') && !str_starts_with($card['cta_url'], '//')) {
                    $card['cta_url'] = url(ltrim($card['cta_url'], '/'));
                }
            }
        }

        return $settings;
    }
}
