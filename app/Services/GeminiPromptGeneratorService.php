<?php

namespace App\Services;

use App\Models\SeoLandingPage;

class GeminiPromptGeneratorService
{
    public function __construct(
        protected VerticalSectionPresetService $presetService
    ) {}

    /**
     * Build the live configuration context for a given vertical, page type, and search intent.
     */
    public function buildContext(string $vertical, string $pageType, string $searchIntent): array
    {
        $verticalConfig = $this->presetService->getVerticalConfig($vertical);
        $activeDbPreset = $pageType === 'solution'
            ? $this->presetService->getActivePresetForVertical($vertical)
            : null;
        $presetSections = $this->presetService->getPresetSections($vertical, $pageType);
        $sectionLibrary = $this->presetService->getSectionLibrary();

        $mappedSections = [];
        foreach ($presetSections as $idx => $sec) {
            if (!is_array($sec) || empty($sec['type'])) {
                continue;
            }
            $type = $this->presetService->normalizeSectionType($sec['type']);
            $libMeta = $sectionLibrary[$type] ?? [
                'label' => ucwords(str_replace('_', ' ', $type)),
                'description' => 'CMS section block',
            ];

            $mappedSections[] = [
                'sort_order' => $idx + 1,
                'type' => $type,
                'label' => $libMeta['label'],
                'category' => $libMeta['category'] ?? 'General',
                'required' => (bool) ($libMeta['required'] ?? false),
                'purpose' => $libMeta['description'],
                'badge' => $sec['badge'] ?? null,
                'default_heading' => $sec['heading'] ?? null,
                'default_subheading' => $sec['subheading'] ?? null,
                'has_content' => !empty($sec['content']) || $type === 'rich_text',
                'settings_schema' => $this->getSectionSettingsSchema($type, $sec['settings'] ?? []),
                'sample_settings' => $sec['settings'] ?? [],
                'is_active' => array_key_exists('is_active', $sec) ? (bool) $sec['is_active'] : true,
            ];
        }

        return [
            'vertical' => [
                'key' => $vertical,
                'label' => $verticalConfig['label'] ?? ucwords(str_replace('-', ' ', $vertical)),
                'url_prefix' => $verticalConfig['url_prefix'] ?? '/' . $vertical,
                'description' => $verticalConfig['description'] ?? '',
                'default_schema_type' => $pageType === 'hub'
                    ? 'WebPage'
                    : ($verticalConfig['default_schema_type'] ?? 'Service'),
                'default_header_badge' => $verticalConfig['default_header_badge'] ?? 'AI PRODUCT PHOTOGRAPHY',
            ],
            'page_type' => $pageType,
            'search_intent' => $searchIntent,
            'preset' => [
                'id' => $activeDbPreset?->id,
                'name' => $activeDbPreset?->name ?? ($verticalConfig['label'] ?? ucwords(str_replace('-', ' ', $vertical))) . ($pageType === 'hub' ? ' (Hub Preset)' : ' (System Preset)'),
                'version' => $activeDbPreset?->version ?? 1,
                'source' => $activeDbPreset ? 'database' : ($pageType === 'hub' ? 'hub_config' : 'config_fallback'),
                'sections_count' => count($mappedSections),
            ],
            'sections' => $mappedSections,
            'page_schema' => $this->getPageSchemaConstraints($verticalConfig, $pageType),
        ];
    }

    /**
     * Generate a complete, copy-ready Google Gemini system prompt from the live context and admin inputs.
     */
    public function generatePrompt(array $input): array
    {
        $vertical = $input['route_prefix'];
        $pageType = $input['page_type'];
        $searchIntent = $input['search_intent'];
        $topicTitle = trim($input['topic_title']);
        $shortDescription = trim($input['short_description']);
        $referenceUrls = array_values(array_filter(array_map('trim', $input['reference_urls'] ?? [])));
        $uploadedImages = $input['uploaded_images'] ?? [];
        $additionalInstructions = trim((string) ($input['additional_instructions'] ?? ''));

        $context = $this->buildContext($vertical, $pageType, $searchIntent);
        $vMeta = $context['vertical'];
        $presetMeta = $context['preset'];

        $intentGuidance = $this->getSearchIntentGuidance($searchIntent);
        $verticalGuidance = $this->getVerticalStrategyGuidance($vertical, $pageType);

        $sectionsSpecText = $this->formatSectionsSpec($context['sections']);
        $pageSchemaText = $this->formatPageSchemaSpec($context['page_schema'], $vMeta, $pageType, $searchIntent);
        $referencesBlock = $this->formatReferencesBlock($referenceUrls, $uploadedImages, $additionalInstructions);

        $prompt = <<<PROMPT
You are an expert Technical SEO Strategist, Generative Engine Optimization (GEO) Specialist, Conversion Rate Optimization (CRO) Copywriter, and Laravel CMS Data Architect for ImagineBuddy.

Your task is to generate ONE complete, production-ready, database-compatible JSON object for ImagineBuddy's Page Manager (`POST /panel/admin/seo-pages/import-json`) based on the exact configuration, Auto-Loaded Section Preset, and admin brief below.

======================================================================
1. SELECTED PAGE CONFIGURATION (SINGLE SOURCE OF TRUTH)
======================================================================
- Target Vertical / Silo (`route_prefix`): "{$vMeta['key']}" ({$vMeta['label']} — public URL prefix: {$vMeta['url_prefix']}/)
- Page Type (`page_type`): "{$pageType}"
- Search Intent (`search_intent`): "{$searchIntent}"
- Recommended Schema.org Type (`schema_type`): "{$vMeta['default_schema_type']}"
- Active Section Preset: "{$presetMeta['name']}" (v{$presetMeta['version']}, source: {$presetMeta['source']}, {$presetMeta['sections_count']} sections)
- Vertical Context: {$vMeta['description']}

======================================================================
2. ADMIN PAGE BRIEF
======================================================================
- Proposed Page Title / Topic: {$topicTitle}
  (If this is a broad topic rather than a polished title, craft an SEO-optimized, compelling H1/title.)
- Short Description / Page Purpose: {$shortDescription}
{$referencesBlock}
======================================================================
3. SEO, GEO & CONVERSION STRATEGY
======================================================================
### Search Intent Strategy ({$searchIntent})
{$intentGuidance}

### Vertical Content & Conversion Strategy ({$vMeta['label']} / {$pageType})
{$verticalGuidance}

### SEO & Keyword Optimization Rules
1. Identify one high-intent `primary_keyword` aligned with the topic, vertical, and "{$searchIntent}" intent.
2. Identify 6-10 semantically related `secondary_keywords` and long-tail modifiers (comma-separated string).
3. Optimize `meta_title` (aim 50-60 chars, max 255), `meta_description` (aim 140-160 chars, max 500), `slug` (lowercase kebab-case), headings, and body copy with natural keyword placement—zero keyword stuffing.
4. Include relevant domain entities, topical relationships, and real buyer questions in `faq_accordion` and `rich_text`.
5. **TRUTHFULNESS:** Never fabricate search volumes, keyword difficulty scores, SERP ranking positions, customer testimonials, or unsupported claims.

### GEO & Local SEO Rules
- If a target country, state, city, or regional market is mentioned in the brief or instructions, incorporate natural location-specific terminology and regional commerce context without artificial repetition or doorway-page fluff.
- Never invent physical addresses, offices, or unverified local business claims.

### Conversion Optimization (CRO) Rules
- Identify the target audience's core bottleneck early in the hero and problem sections.
- Explain the solution clearly with specific workflow benefits and differentiators.
- Address buyer objections directly (e.g., quality, accuracy, licensing, compliance, turnaround time).
- Use persuasive, action-oriented CTAs (`header_cta_text`, `header_cta_url`, card `cta_text`/`cta_url`) pointing only to valid site paths (`/register`, `/pricing`, `/photoshoots`, `/{$vMeta['key']}`).

======================================================================
4. EXACT PAGE OBJECT SCHEMA & VALIDATION CONSTRAINTS
======================================================================
{$pageSchemaText}

======================================================================
5. EXACT AUTO-LOADED SECTION PRESET SCHEMA ({$presetMeta['sections_count']} SECTIONS IN ORDER)
======================================================================
You MUST generate every active section below in the EXACT `sort_order` and `type` listed.
Do NOT invent unsupported section types, rename keys, or omit required properties.

{$sectionsSpecText}

======================================================================
6. STRICT JSON OUTPUT & CODE EDITOR COMPATIBILITY (CRITICAL)
======================================================================
1. Return EXACTLY ONE valid JSON object with top-level keys `"page"` and `"sections"`.
2. Format the JSON cleanly using consistent **2-space indentation** (`JSON.stringify(obj, null, 2)` style), with every nested object and array properly structured and readable.
3. Output RAW JSON ONLY—no Markdown code fences (no ```json or ```), no comments, no introductory text, and no explanations before or after the JSON.
4. Ensure every opening and closing brace `{}`, bracket `[]`, quotation mark `"`, and comma `,` is balanced and placed correctly.
5. Use double quotes for all JSON keys and string values. Inside HTML strings (`content`, `answer`), NEVER use unescaped double quotes on attributes (e.g. NEVER `<a href="/register">`) — always use single quotes (`<a href='/register'>`) or escaped double quotes (`<a href=\\"/register\\">`). Escape internal double quotes (\\"), newlines (\\n), backslashes (\\\\), and special/control characters properly.
6. No trailing commas, no `undefined`, `NaN`, `Infinity`, JavaScript expressions, hidden control characters, or invalid Unicode sequences.
7. No `<script>` tags, event handlers, or unsupported executable HTML. Clean HTML in `rich_text.content` and `faq_accordion` answers must use only safe tags (`<h3>`, `<p>`, `<ul>`, `<li>`, `<strong>`, `<a href='...'>`).
8. Respect all required section keys, field identifiers, data types, character limits, and allowed enum values so the output can be pasted directly into the Page Manager JSON code editor and saved with zero manual cleanup.
PROMPT;

        return [
            'prompt' => $prompt,
            'context' => $context,
        ];
    }

    /**
     * Read expected settings structure dynamically from the centralized Section Library.
     */
    protected function getSectionSettingsSchema(string $type, array $sampleSettings = []): array
    {
        $meta = $this->presetService->getSectionMeta($type);
        if ($meta && !empty($meta['settings_schema']) && is_array($meta['settings_schema'])) {
            return [
                'root_key' => $meta['settings_schema']['root_key'] ?? 'object',
                'item_fields' => $meta['settings_schema']['item_fields'] ?? [],
            ];
        }

        return [
            'root_key' => 'object',
            'item_fields' => array_keys($sampleSettings),
        ];
    }

    /**
     * Derive page-level schema rules from actual SeoLandingPage model & controller validation.
     */
    protected function getPageSchemaConstraints(?array $verticalConfig, string $pageType): array
    {
        return [
            'table' => (new SeoLandingPage())->getTable(),
            'fields' => [
                'route_prefix' => ['type' => 'string', 'required' => true, 'allowed' => $this->presetService->getVerticalKeys()],
                'page_type' => ['type' => 'string', 'required' => true, 'allowed' => ['solution', 'hub']],
                'title' => ['type' => 'string', 'required' => true, 'max' => 255],
                'internal_name' => ['type' => 'string', 'required' => false, 'max' => 255],
                'slug' => ['type' => 'string', 'required' => true, 'max' => 255, 'format' => 'lowercase kebab-case'],
                'header_badge' => ['type' => 'string', 'required' => false, 'max' => 100],
                'icon' => ['type' => 'string', 'required' => false, 'max' => 100],
                'header_cta_text' => ['type' => 'string', 'required' => false, 'max' => 100],
                'header_cta_url' => ['type' => 'string', 'required' => false, 'max' => 255],
                'header_cta_subtext' => ['type' => 'string', 'required' => false, 'max' => 255],
                'before_label' => ['type' => 'string', 'required' => false, 'max' => 100],
                'after_label' => ['type' => 'string', 'required' => false, 'max' => 100],
                'excerpt' => ['type' => 'string', 'required' => true, 'max' => 1000],
                'target_audience' => ['type' => 'string', 'required' => false, 'max' => 255],
                'primary_keyword' => ['type' => 'string', 'required' => true, 'max' => 150],
                'secondary_keywords' => ['type' => 'string', 'required' => false, 'max' => 1000],
                'search_intent' => ['type' => 'string', 'required' => true, 'allowed' => ['informational', 'commercial', 'transactional']],
                'meta_title' => ['type' => 'string', 'required' => true, 'max' => 255],
                'meta_description' => ['type' => 'string', 'required' => true, 'max' => 500],
                'meta_keywords' => ['type' => 'string', 'required' => false, 'max' => 1000],
                'robots' => ['type' => 'string', 'required' => true, 'allowed' => ['index, follow', 'noindex, follow', 'noindex, nofollow']],
                'schema_type' => ['type' => 'string', 'required' => true, 'allowed' => ['Service', 'Product', 'WebPage', 'HowTo']],
            ],
        ];
    }

    protected function getSearchIntentGuidance(string $searchIntent): string
    {
        return match ($searchIntent) {
            'informational' => '- Prioritize educational clarity, step-by-step explanations, technical definitions, and answer-first paragraphs structured for Featured Snippets and AI Overviews, while guiding readers naturally toward trying the workflow.',
            'transactional' => '- Prioritize immediate conversion readiness: clear deliverables, fast turnaround, risk-reversal trust signals, compliance/licensing clarity, and direct action CTAs.',
            default => '- Prioritize commercial evaluation: contrast manual/studio bottlenecks against AI workflow ROI, highlight differentiators, and address pre-purchase objections.',
        };
    }

    protected function getVerticalStrategyGuidance(string $vertical, string $pageType): string
    {
        if ($pageType === 'hub') {
            return '- This is a Hub Directory page (`/{$vertical}`). Keep copy high-level, authoritative, and directory-oriented—guiding visitors to explore child solution pages in this vertical.';
        }

        return match ($vertical) {
            'marketplace' => '- Focus on marketplace compliance (RGB 255 pure white, >=85% frame fill, zoom resolution, sRGB), zero catalog suppressions, and multi-image listing stacks.',
            'garment' => '- Focus on fabric weave/embroidery retention, natural gravity & drape, virtual model diversity, and studio-to-editorial lookbook conversion.',
            'industry' => '- Focus on sector-specific material/lighting challenges (glass, metal, textures), category-matched environments, and multi-SKU catalog consistency.',
            'product' => '- Focus on placement-native deliverable formats (1:1, 4:5, 9:16, 16:9), negative-space safe zones, and deployment across PDPs, carousels, and banners.',
            'platform-ai-ads' => '- Focus on ad fatigue reduction, CTR/ROAS creative velocity, UI safe zones for Reels/TikTok/Feed, and rapid A/B visual testing.',
            default => '- Focus on eliminating physical shoot bottlenecks, step-by-step workflow automation, repeatable prompt consistency, and measurable ROI.',
        };
    }

    protected function formatPageSchemaSpec(array $schema, array $vMeta, string $pageType, string $searchIntent): string
    {
        $lines = [
            'Top-level `"page"` object (do NOT include `id`, `status`, `user_id`, `preview_token`, `views_count`, `created_at`, or `updated_at` — the importer sets `status: "draft"` automatically):',
            '- `"route_prefix"`: MUST be `"' . $vMeta['key'] . '"`',
            '- `"page_type"`: MUST be `"' . $pageType . '"`',
            '- `"search_intent"`: MUST be `"' . $searchIntent . '"`',
            '- `"schema_type"`: Recommended `"' . $vMeta['default_schema_type'] . '"` (allowed: `Service`, `Product`, `WebPage`, `HowTo`)',
            '- `"robots"`: `"index, follow"` (allowed: `index, follow`, `noindex, follow`, `noindex, nofollow`)',
        ];

        foreach ($schema['fields'] as $field => $rules) {
            if (in_array($field, ['route_prefix', 'page_type', 'search_intent', 'schema_type', 'robots'], true)) {
                continue;
            }
            $req = !empty($rules['required']) ? 'required' : 'optional';
            $max = !empty($rules['max']) ? ", max {$rules['max']} chars" : '';
            $fmt = !empty($rules['format']) ? ", {$rules['format']}" : '';
            $lines[] = "- `\"{$field}\"`: {$rules['type']} ({$req}{$max}{$fmt})";
        }

        return implode("\n", $lines);
    }

    protected function formatSectionsSpec(array $sections): string
    {
        $blocks = [];

        foreach ($sections as $sec) {
            $reqLabel = !empty($sec['required']) ? 'Required' : 'Optional / Preset-Enabled';
            $catLabel = $sec['category'] ?? 'General';
            $lines = [
                "### Section {$sec['sort_order']}: `type` = `\"{$sec['type']}\"` ({$sec['label']} — {$catLabel} | {$reqLabel})",
                "- Purpose: {$sec['purpose']}",
                "- Required fields: `\"type\": \"{$sec['type']}\"`, `\"sort_order\": {$sec['sort_order']}`, `\"is_active\": true`",
                '- `badge` (string, max 100 chars): Eyebrow label' . (!empty($sec['badge']) ? " (Preset default: `\"{$sec['badge']}\"`)" : ''),
                '- `heading` (string, max 255 chars): Section H2/H1' . (!empty($sec['default_heading']) ? " (Preset default: `\"{$sec['default_heading']}\"`)" : ''),
                '- `subheading` (string): 1-3 concise sentences explaining the section value',
            ];

            if ($sec['has_content']) {
                $lines[] = '- `content` (string, REQUIRED clean HTML — NEVER plain text): Must use proper HTML tags (`<h3>`, `<p>`, `<ul>`, `<li>`, `<strong>`, `<a href="...">`) so headings, paragraphs, and bullet lists render cleanly instead of merging into a single wall of text. Example: `"<h3>1. Step Title</h3><p>Concise 2-3 sentence explanation.</p><ul><li><strong>Key Point:</strong> Actionable detail.</li></ul>"`.';
            }

            $sSchema = $sec['settings_schema'];
            if (!empty($sSchema['item_fields'])) {
                $lines[] = "- `settings` (object with `{$sSchema['root_key']}`): Each item must use exact keys: `" . implode('`, `', $sSchema['item_fields']) . '`';
            } else {
                $lines[] = "- `settings`: `{}` (empty object — populated automatically by CMS relations/components)";
            }

            $blocks[] = implode("\n", $lines);
        }

        return implode("\n\n", $blocks);
    }

    protected function formatReferencesBlock(array $referenceUrls, array $uploadedImages, string $additionalInstructions): string
    {
        $parts = [];

        if (!empty($referenceUrls)) {
            $urlLines = array_map(fn ($u) => "  - {$u}", $referenceUrls);
            $parts[] = "- Reference URLs (analyze only if accessible; do NOT copy verbatim or fabricate details from inaccessible URLs):\n" . implode("\n", $urlLines);
        }

        if (!empty($uploadedImages)) {
            $imgLines = array_map(fn ($img) => "  - {$img['original_name']} ({$img['url']})", $uploadedImages);
            $parts[] = "- Reference Images Provided (analyze only images that are directly accessible/attached in your Gemini session; never invent visual details from unavailable or unclear images):\n" . implode("\n", $imgLines);
        }

        if ($additionalInstructions !== '') {
            $parts[] = "- Additional Admin Instructions:\n  {$additionalInstructions}";
        }

        return empty($parts) ? '' : "\n" . implode("\n", $parts) . "\n";
    }
}
