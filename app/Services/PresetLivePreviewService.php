<?php

namespace App\Services;

use App\Models\Images;
use App\Models\SeoLandingPage;
use App\Models\SeoLandingPageSection;
use App\Models\Testimonial;
use Illuminate\Support\Collection;

class PresetLivePreviewService
{
    public function __construct(
        protected VerticalSectionPresetService $presetService
    ) {}

    /**
     * Build an in-memory SeoLandingPage and its active sections (never persisted to DB)
     * with realistic preview-only demo content where fields are empty.
     */
    public function buildPreviewPayload(array $input): array
    {
        $vertical = $this->presetService->isValidVertical($input['route_prefix'] ?? null)
            ? $input['route_prefix']
            : 'use-case';

        $verticalConfig = $this->presetService->getVerticalConfig($vertical);
        $presetName = trim((string) ($input['name'] ?? ($verticalConfig['label'] ?? 'Preset Preview')));
        $verticalLabel = $verticalConfig['label'] ?? ucwords(str_replace('-', ' ', $vertical));

        $page = new SeoLandingPage([
            'id' => 0,
            'route_prefix' => $vertical,
            'page_type' => 'solution',
            'title' => "[Demo Preview] AI {$verticalLabel} Product Photography",
            'slug' => 'preset-live-preview-demo',
            'header_badge' => $verticalConfig['default_header_badge'] ?? 'DEMO PRESET PREVIEW',
            'header_cta_text' => 'Start Free Trial',
            'header_cta_url' => '#demo-cta',
            'header_cta_subtext' => 'Demo preview • Sample copy shown for layout visualization',
            'before_label' => 'Raw Snapshot',
            'after_label' => 'Studio Ready',
            'excerpt' => "Live frontend preview of the \"{$presetName}\" preset for /{$vertical}. Sample text and demo cards below illustrate spacing, typography, and responsive layout.",
            'search_intent' => 'commercial',
            'schema_type' => $verticalConfig['default_schema_type'] ?? 'Service',
            'status' => 'draft',
        ]);

        $rawSections = is_array($input['sections'] ?? null) ? $input['sections'] : [];
        $activeSections = new Collection();
        $sortOrder = 1;

        foreach ($rawSections as $idx => $sec) {
            if (!is_array($sec) || empty($sec['type'])) {
                continue;
            }
            if (array_key_exists('is_active', $sec) && !$sec['is_active']) {
                continue;
            }

            $type = $this->presetService->normalizeSectionType((string) $sec['type']);
            if (!$this->presetService->isSupportedSectionType($type)) {
                continue;
            }

            $hydrated = $this->hydrateDemoSection($type, $sec, $page, $sortOrder++);
            $activeSections->push($hydrated);
        }

        $page->setRelation('activeSections', $activeSections);
        $page->setRelation('sections', $activeSections);

        // Provide preview-only attached prompts, testimonials, and related pages without mutating DB
        $attachedPrompts = Images::where('status', 'active')->orderBy('id', 'desc')->limit(3)->get();
        $testimonials = Testimonial::active()->ordered()->limit(3)->get();
        if ($testimonials->isEmpty()) {
            $testimonials = collect([
                new Testimonial([
                    'author_name' => 'Demo Brand Founder',
                    'author_role' => 'E-Commerce Lead (Sample Review)',
                    'quote' => 'Demonstration testimonial: Our catalog turnaround dropped from two weeks to a single afternoon.',
                    'rating' => 5,
                ]),
                new Testimonial([
                    'author_name' => 'Demo Creative Director',
                    'author_role' => 'D2C Agency (Sample Review)',
                    'quote' => 'Demonstration testimonial: Consistent studio lighting across every seasonal SKU launch.',
                    'rating' => 5,
                ]),
                new Testimonial([
                    'author_name' => 'Demo Marketplace Seller',
                    'author_role' => 'Catalog Ops (Sample Review)',
                    'quote' => 'Demonstration testimonial: Clean RGB 255 packshots ready for marketplace upload.',
                    'rating' => 5,
                ]),
            ]);
        }

        $relatedPages = SeoLandingPage::published()
            ->where('route_prefix', $vertical)
            ->orderBy('id', 'desc')
            ->limit(3)
            ->get();

        if ($relatedPages->isEmpty()) {
            $relatedPages = collect([
                new SeoLandingPage(['route_prefix' => $vertical, 'slug' => 'demo-workflow-1', 'title' => 'Sample Related Workflow #1', 'excerpt' => 'Demo sibling solution card showing cross-linking layout.']),
                new SeoLandingPage(['route_prefix' => $vertical, 'slug' => 'demo-workflow-2', 'title' => 'Sample Related Workflow #2', 'excerpt' => 'Demo sibling solution card showing 3-column responsive grid.']),
                new SeoLandingPage(['route_prefix' => $vertical, 'slug' => 'demo-workflow-3', 'title' => 'Sample Related Workflow #3', 'excerpt' => 'Demo sibling solution card for preset layout inspection.']),
            ]);
        }

        return [
            'page' => $page,
            'prefix' => $vertical,
            'attachedPrompts' => $attachedPrompts,
            'testimonials' => $testimonials,
            'relatedPages' => $relatedPages,
            'isPresetPreview' => true,
            'presetName' => $presetName,
        ];
    }

    /**
     * Create an in-memory SeoLandingPageSection with realistic demo fallback data.
     */
    protected function hydrateDemoSection(string $type, array $sec, SeoLandingPage $page, int $sortOrder): SeoLandingPageSection
    {
        $meta = $this->presetService->getSectionMeta($type) ?? [];
        $defaultSettings = $meta['settings_schema']['default_settings'] ?? [];
        $settings = is_array($sec['settings'] ?? null) && !empty($sec['settings'])
            ? $sec['settings']
            : $this->getDemoSettings($type, $defaultSettings);

        // Normalize relative image/CTA URLs for preview rendering
        if (!empty($settings['cards']) && is_array($settings['cards'])) {
            foreach ($settings['cards'] as &$card) {
                if (!empty($card['image']) && str_starts_with($card['image'], '/public/')) {
                    $card['image'] = asset(ltrim($card['image'], '/'));
                }
            }
        }

        $heading = !empty($sec['heading']) ? $sec['heading'] : ($type === 'hero' ? $page->title : ($meta['label'] ?? ucwords(str_replace('_', ' ', $type))));
        $subheading = !empty($sec['subheading']) ? $sec['subheading'] : ($type === 'hero' ? $page->excerpt : 'Preview demonstration copy showing how this section heading, spacing, and components appear on a published page.');
        $badge = !empty($sec['badge']) ? $sec['badge'] : strtoupper(str_replace('_', ' ', $type));
        $content = !empty($sec['content']) ? $sec['content'] : ($type === 'rich_text' ? $this->getDemoRichText() : null);

        return new SeoLandingPageSection([
            'id' => $sortOrder,
            'landing_page_id' => 0,
            'type' => $type,
            'badge' => $badge,
            'heading' => $heading,
            'subheading' => $subheading,
            'content' => $content,
            'settings' => $settings,
            'sort_order' => $sortOrder,
            'is_active' => true,
        ]);
    }

    protected function getDemoSettings(string $type, array $defaultSettings): array
    {
        if (!empty($defaultSettings) && $this->hasNonEmptyItems($defaultSettings)) {
            return $defaultSettings;
        }

        return match ($type) {
            'problem_solution' => [
                'cards' => [
                    ['icon' => 'bi bi-clock-history', 'title' => 'Sample Bottleneck #1', 'description' => 'Demo card illustrating how studio scheduling delays are communicated clearly to visitors.'],
                    ['icon' => 'bi bi-cash-stack', 'title' => 'Sample Bottleneck #2', 'description' => 'Demo card demonstrating 3-column grid alignment and card height consistency.'],
                    ['icon' => 'bi bi-sliders', 'title' => 'Sample Bottleneck #3', 'description' => 'Demo card highlighting repeatable lighting and framing across SKUs.'],
                ],
            ],
            'role_grid' => [
                'cards' => [
                    ['tag' => 'DEMO ROLE 01', 'num' => '01', 'title' => 'D2C Founders', 'description' => 'Sample persona card showing title, summary, and bullet hierarchy.', 'bullets' => ['Sample benefit one', 'Sample benefit two', 'Sample benefit three']],
                    ['tag' => 'DEMO ROLE 02', 'num' => '02', 'title' => 'Catalog Managers', 'description' => 'Sample persona card demonstrating responsive 3-column layout.', 'bullets' => ['Consistent framing', 'Fast batch export', 'Platform ready']],
                    ['tag' => 'DEMO ROLE 03', 'num' => '03', 'title' => 'Growth Teams', 'description' => 'Sample persona card for evaluating ad creative workflows.', 'bullets' => ['Rapid A/B tests', 'Multi-ratio crops', 'Brand consistency']],
                ],
            ],
            'alternating_rows' => [
                'cards' => [
                    [
                        'badge' => 'DEMO WORKFLOW 01',
                        'title' => 'Sample Split Feature Row (Left Media)',
                        'description' => 'Demonstration split row showing image alignment, heading hierarchy, and checklist bullets on the live page.',
                        'bullets' => ['Preserves product labels & geometry', 'Consistent brand lighting', 'Export-ready high resolution'],
                        'cta_text' => 'Sample Action CTA',
                        'cta_url' => '#demo-cta',
                        'image' => asset('public/img/premium-white-oud-perfume-ad-02.webp'),
                    ],
                    [
                        'badge' => 'DEMO WORKFLOW 02',
                        'title' => 'Sample Split Feature Row (Right Media)',
                        'description' => 'Alternating row automatically reverses media placement on desktop and stacks cleanly on mobile.',
                        'bullets' => ['1:1, 4:5, and 9:16 aspect ratios', 'Curated studio & lifestyle scenes', 'Zero studio overhead'],
                        'cta_text' => 'Explore Demo',
                        'cta_url' => '#demo-cta',
                        'image' => asset('public/img/White-Oud-Perfume-01.webp'),
                    ],
                ],
            ],
            'specs_table' => [
                'specs' => [
                    ['key' => 'Sample Spec #1', 'value' => 'Pure White RGB (255, 255, 255) Demo Value', 'compliant' => true],
                    ['key' => 'Sample Spec #2', 'value' => '85%+ Frame Fill Coverage', 'compliant' => true],
                    ['key' => 'Sample Spec #3', 'value' => 'Up to 4000 x 4000 px sRGB Export', 'compliant' => true],
                ],
            ],
            'metrics_counter' => [
                'stats' => [
                    ['number' => '10x', 'value' => '10x', 'label' => 'Demo Metric #1', 'description' => 'Sample turnaround improvement'],
                    ['number' => '80%', 'value' => '80%', 'label' => 'Demo Metric #2', 'description' => 'Sample cost efficiency'],
                    ['number' => '3.4x', 'value' => '3.4x', 'label' => 'Demo Metric #3', 'description' => 'Sample creative velocity'],
                    ['number' => '99%', 'value' => '99%', 'label' => 'Demo Metric #4', 'description' => 'Sample consistency score'],
                ],
            ],
            'faq_accordion' => [
                'faqs' => [
                    ['question' => 'Sample FAQ #1: How does this preset structure render?', 'answer' => '<p>This is demonstration FAQ content showing accordion expansion, spacing, and typography.</p>'],
                    ['question' => 'Sample FAQ #2: Is demo content saved to the database?', 'answer' => '<p>No. Preview-only sample content is generated in memory and is never persisted.</p>'],
                ],
            ],
            default => $defaultSettings,
        };
    }

    protected function hasNonEmptyItems(array $settings): bool
    {
        foreach ($settings as $val) {
            if (is_array($val) && !empty($val)) {
                return true;
            }
        }
        return false;
    }

    protected function getDemoRichText(): string
    {
        return '<h3>Sample Editorial Guide Heading</h3><p>This is preview-only rich text content demonstrating how headings, paragraphs, and bullet lists render inside the live frontend card layout.</p><ul><li><strong>Structured Hierarchy:</strong> Clear H3 headings and scannable 40–60 word paragraphs.</li><li><strong>List Styling:</strong> Clean bullet spacing and bold lead-ins for readability.</li></ul>';
    }
}
