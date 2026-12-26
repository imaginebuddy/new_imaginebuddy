<?php

namespace App\Services;

use App\Models\SeoMetadata;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class SeoService
{
    /**
     * Authoritative production canonical origin.
     */
    public const CANONICAL_ORIGIN = 'https://www.imaginebuddy.com';

    /**
     * Explicit page key set by controller or middleware.
     */
    protected ?string $pageKey = null;

    /**
     * Build a clean canonical URL using the authoritative HTTPS + www origin.
     */
    public function canonicalUrl(string $path = ''): string
    {
        $clean = trim($path);
        if (preg_match('#^https?://#i', $clean)) {
            $parsedPath = parse_url($clean, PHP_URL_PATH) ?: '/';
            $clean = $parsedPath;
        }

        $clean = '/' . trim($clean, '/');
        if ($clean === '/') {
            return self::CANONICAL_ORIGIN . '/';
        }

        return self::CANONICAL_ORIGIN . $clean;
    }

    /**
     * Active model entity (e.g. Image, Category, Photoshoot).
     */
    protected $entity = null;

    /**
     * Resolved SEO data cache for current request cycle.
     */
    protected ?array $resolved = null;

    /**
     * Set explicit page key and clear any prior entity/overrides from earlier cycles.
     */
    public function setPage(string $key): self
    {
        $this->pageKey = $key;
        $this->entity = null;
        $this->resolved = null;
        $this->overrides = [];
        return $this;
    }

    /**
     * Set explicit entity and clear any prior page key/overrides from earlier cycles.
     */
    public function setEntity($entity): self
    {
        $this->entity = $entity;
        $this->pageKey = null;
        $this->resolved = null;
        $this->overrides = [];
        return $this;
    }

    /**
     * Runtime metadata overrides.
     */
    protected array $overrides = [];

    /**
     * Override specific SEO fields at runtime.
     */
    public function override(array $data): self
    {
        $this->overrides = array_merge($this->overrides, $data);
        if ($this->resolved !== null) {
            $this->resolved = array_merge($this->resolved, $data);
        }
        return $this;
    }

    /**
     * Reset the service state for testing or new cycle.
     */
    public function reset(): self
    {
        $this->pageKey = null;
        $this->entity = null;
        $this->resolved = null;
        $this->overrides = [];
        return $this;
    }

    /**
     * Get cached registry of all active SEO records.
     */
    public function getRegistry()
    {
        try {
            return Cache::rememberForever(SeoMetadata::CACHE_KEY, function () {
                return SeoMetadata::active()->get();
            });
        } catch (\Throwable $e) {
            return collect();
        }
    }

    /**
     * Resolve the active SEO configuration.
     */
    public function resolve(): array
    {
        if ($this->resolved !== null) {
            return $this->resolved;
        }

        $siteTitle = config('settings.title') ?: config('app.name', 'ImagineBuddy');
        $registry = $this->getRegistry();

        // 1. Check if an entity is provided (Prompt/Image, Category, Photoshoot)
        if ($this->entity) {
            $payload = $this->resolveEntityMetadata($this->entity, $registry, $siteTitle);
            return $this->finalizePayload($payload);
        }

        // 2. Lookup by explicit pageKey if specified
        if ($this->pageKey) {
            $record = $registry->firstWhere('page_key', $this->pageKey);
            if ($record) {
                $payload = $this->recordToPayload($record, $siteTitle);
                return $this->finalizePayload($payload);
            }
        }

        // 3. Lookup by Route Name
        $currentRoute = Request::route() ? Request::route()->getName() : null;
        if ($currentRoute) {
            $record = $registry->firstWhere('route_name', $currentRoute);
            if ($record) {
                $payload = $this->recordToPayload($record, $siteTitle);
                return $this->finalizePayload($payload);
            }
        }

        // 4. Lookup by normalized Path
        $currentPath = '/' . trim(Request::path(), '/');
        if ($currentPath === '') {
            $currentPath = '/';
        }
        $record = $registry->firstWhere('path', $currentPath);
        if ($record) {
            $payload = $this->recordToPayload($record, $siteTitle);
            return $this->finalizePayload($payload);
        }

        // 5. Fallback for known standard routes if pageKey was not directly assigned
        $fallbackKey = $this->detectFallbackKey($currentPath);
        if ($fallbackKey) {
            $record = $registry->firstWhere('page_key', $fallbackKey);
            if ($record) {
                $payload = $this->recordToPayload($record, $siteTitle);
                return $this->finalizePayload($payload);
            }
        }

        // 6. Global default fallback
        $defaultDesc = trans('seo.description') !== 'seo.description' ? trans('seo.description') : 'AI Prompts, Stock Photos and Creative Assets';
        $defaultKeywords = trans('seo.keywords') !== 'seo.keywords' ? trans('seo.keywords') : 'AI prompts, stock photos, Midjourney';

        $payload = [
            'title' => $siteTitle . ' - ' . (trans('seo.welcome_subtitle') !== 'seo.welcome_subtitle' ? trans('seo.welcome_subtitle') : 'AI Image Prompts'),
            'description' => $defaultDesc,
            'keywords' => $defaultKeywords,
            'canonical' => $this->canonicalUrl($currentPath),
            'robots' => 'index, follow',
            'og_title' => null,
            'og_description' => null,
            'og_image' => url('public/img', config('settings.logo_light', 'logo.png')),
            'og_type' => 'website',
            'twitter_card' => 'summary_large_image',
            'schema_type' => 'WebSite',
            'schema_custom' => null,
            'has_custom_title' => false,
            'has_custom_desc' => false,
            'has_custom_keywords' => false,
            'has_custom_og_title' => false,
            'has_custom_og_desc' => false,
        ];

        return $this->finalizePayload($payload);
    }

    /**
     * Finalize payload by applying pagination, faceted query consolidation, and runtime overrides.
     */
    protected function finalizePayload(array $payload): array
    {
        if (!empty($this->overrides)) {
            $payload = array_merge($payload, $this->overrides);
        }

        // Normalize canonical URL to authoritative HTTPS www origin
        if (!empty($payload['canonical'])) {
            $payload['canonical'] = $this->normalizeCanonicalWithAllowedQuery($payload['canonical']);
        }

        // Handle faceted parameters on listing/explore pages (page 1 consolidates to clean base URL)
        $currentPath = '/' . trim(Request::path(), '/');
        $hasFacetParams = Request::hasAny(['ai_model', 'timeframe', 'sort', 'filter', 'tier', 'category', 'q', 'platform', 'type', 'tag']);

        if ($hasFacetParams && $this->isFacetedListingPath($currentPath)) {
            $payload['robots'] = str_contains($payload['robots'] ?? '', 'nofollow')
                ? 'noindex, nofollow'
                : 'noindex, follow';
        }

        if ($this->isPaginatedRequest()) {
            $pageNum = (int) Request::query('page');
            // Self-canonicalize paginated views to avoid conflicting canonical-to-page-1 signals
            $payload['canonical'] = $this->canonicalUrl($currentPath) . '?page=' . $pageNum;
        } elseif ($hasFacetParams && $this->isFacetedListingPath($currentPath)) {
            $payload['canonical'] = $this->canonicalUrl($currentPath);
        }

        $this->resolved = $payload;
        return $this->resolved;
    }

    /**
     * Determine if path is a faceted listing route.
     */
    protected function isFacetedListingPath(string $path): bool
    {
        $facetedPrefixes = [
            '/latest',
            '/featured',
            '/popular',
            '/most/',
            '/prompts/free',
            '/prompts/premium',
            '/category/',
            '/ai-model/',
            '/tags/',
            '/prompts',
            '/photoshoots',
            '/skills',
        ];

        foreach ($facetedPrefixes as $prefix) {
            if ($path === rtrim($prefix, '/') || str_starts_with($path, $prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Normalize a canonical URL to https://www.imaginebuddy.com while stripping tracking params.
     */
    protected function normalizeCanonicalWithAllowedQuery(string $url): string
    {
        $parsed = parse_url($url);
        $base = $this->canonicalUrl($parsed['path'] ?? '/');

        if (!empty($parsed['query'])) {
            parse_str($parsed['query'], $qParams);
            $trackingKeys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'ref', 'fbclid', 'gclid', 'autocopy', 'autocopy_id'];
            foreach ($trackingKeys as $tk) {
                unset($qParams[$tk]);
            }
            if (isset($qParams['page']) && (int) $qParams['page'] <= 1) {
                unset($qParams['page']);
            }
            if (!empty($qParams)) {
                return $base . '?' . http_build_query($qParams);
            }
        }

        return $base;
    }

    /**
     * Determine whether the current request is a paginated page (page >= 2).
     */
    public function isPaginatedRequest(): bool
    {
        $page = Request::query('page');
        if ($page === null || !is_numeric($page) || (int) $page <= 1) {
            return false;
        }

        // Only treat ?page=N as paginated on listing/index routes, never on detail pages
        $routeName = Request::route() ? Request::route()->getName() : null;
        $nonPaginatedRoutes = [
            'skills.show',
            'guides.show',
            'blog.show',
            'prompt.detail',
            'photoshoots.show',
        ];
        if ($routeName && in_array($routeName, $nonPaginatedRoutes, true)) {
            return false;
        }

        return true;
    }

    /**
     * Adjust robots directive for paginated requests.
     */
    public function adjustRobotsForPagination(string $currentRobots): string
    {
        if (!$this->isPaginatedRequest()) {
            return $currentRobots;
        }

        return str_contains($currentRobots, 'nofollow')
            ? 'noindex, nofollow'
            : 'noindex, follow';
    }

    /**
     * Map a path to a known fallback page_key.
     */
    protected function detectFallbackKey(string $path): ?string
    {
        $map = [
            '/' => 'home',
            '/pricing' => 'pricing',
            '/photoshoots' => 'photoshoots_index',
            '/prompts/free' => 'prompts_free',
            '/prompts/premium' => 'prompts_premium',
            '/photos/premium' => 'prompts_premium',
            '/featured' => 'explore_featured',
            '/popular' => 'explore_popular',
            '/latest' => 'explore_latest',
            '/most/viewed' => 'explore_viewed',
            '/most/downloads' => 'explore_downloads',
            '/most/copied' => 'explore_copied',
            '/page/terms-and-conditions' => 'page_terms',
            '/page/privacy-policy' => 'page_privacy',
            '/contact' => 'contact',
            '/ai-models' => 'ai_models',
            '/faq' => 'faq',
            '/frequently-asked-questions' => 'faq',
            '/blog' => 'blog_index',
        ];

        return $map[$path] ?? null;
    }

    /**
     * Convert an SeoMetadata Eloquent record to standard payload.
     */
    protected function recordToPayload(SeoMetadata $record, string $siteTitle): array
    {
        $canonical = $record->canonical_url
            ? $this->canonicalUrl($record->canonical_url)
            : $this->canonicalUrl($record->path ?: Request::path());
        $title = $record->meta_title ?: $siteTitle;
        $description = $record->meta_description ?: (trans('seo.description') ?: 'AI Prompts & Creative Stock');
        $ogImage = $record->og_image ? url($record->og_image) : url('public/img', config('settings.logo_light', 'logo.png'));

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $record->meta_keywords ?: '',
            'canonical' => $canonical,
            'robots' => $record->robots ?: 'index, follow',
            'og_title' => $record->og_title ?: $title,
            'og_description' => $record->og_description ?: $description,
            'og_image' => $ogImage,
            'og_type' => 'website',
            'twitter_card' => $record->twitter_card ?: 'summary_large_image',
            'schema_type' => $record->schema_type ?: 'WebPage',
            'schema_custom' => $record->schema_custom,
            'has_custom_title' => !empty($record->meta_title),
            'has_custom_desc' => !empty($record->meta_description),
            'has_custom_keywords' => !empty($record->meta_keywords),
            'has_custom_og_title' => !empty($record->og_title),
            'has_custom_og_desc' => !empty($record->og_description),
        ];
    }

    /**
     * Resolve metadata for dynamic entities (Images, Categories, Photoshoots).
     */
    protected function resolveEntityMetadata($entity, $registry, string $siteTitle): array
    {
        $className = class_basename($entity);

        // Case A: Image / Prompt
        if ($className === 'Images') {
            $template = $registry->firstWhere('page_key', 'prompt_template');
            $titlePattern = $template ? $template->meta_title : '{title} - AI Prompt & Image | {site_name}';
            $descPattern = $template ? $template->meta_description : 'Get the prompt for "{title}" generated in {category}. Copy parameters and tags on {site_name}.';

            $categoryName = $entity->category ? $entity->category->name : 'General';
            $authorName = $entity->author ? $entity->author->username : 'ImagineBuddy';
            $tags = $entity->tags ?: 'AI Art, Prompt';

            $tokens = [
                '{title}' => $entity->title,
                '{category}' => $categoryName,
                '{tags}' => $tags,
                '{author}' => $authorName,
                '{site_name}' => $siteTitle,
                '{year}' => date('Y'),
            ];

            $keywordsPattern = $template && !empty($template->meta_keywords) ? $template->meta_keywords : '{tags}, {category}, AI prompt';

            $finalTitle = $entity->meta_title ?: str_replace(array_keys($tokens), array_values($tokens), $titlePattern);
            $rawDesc = $entity->meta_description ?: str_replace(array_keys($tokens), array_values($tokens), $descPattern);
            $finalDesc = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($rawDesc))), 160);
            $finalKeywords = !empty($entity->meta_keywords) ? $entity->meta_keywords : str_replace(array_keys($tokens), array_values($tokens), $keywordsPattern);

            $previewUrl = $entity->preview ? url('public/uploads/preview', $entity->preview) : url('public/img', config('settings.logo_light'));

            return [
                'title' => $finalTitle,
                'description' => $finalDesc,
                'keywords' => $finalKeywords,
                'canonical' => $this->canonicalUrl('prompt/' . $entity->slug),
                'robots' => 'index, follow',
                'og_title' => $finalTitle,
                'og_description' => $finalDesc,
                'og_image' => $previewUrl,
                'og_type' => 'article',
                'twitter_card' => 'summary_large_image',
                'schema_type' => 'ImageObject',
                'schema_custom' => null,
                'entity' => $entity,
                'has_custom_title' => true,
                'has_custom_desc' => true,
                'has_custom_keywords' => true,
            ];
        }

        // Case B: Category
        if ($className === 'Categories') {
            $template = $registry->firstWhere('page_key', 'category_template');
            $titlePattern = $template ? $template->meta_title : 'Best {category} AI Prompts & Images | {site_name}';
            $descPattern = $template ? $template->meta_description : 'Browse and copy top {category} prompts. Download high-resolution AI art on {site_name}.';
            $keywordsPattern = $template && !empty($template->meta_keywords) ? $template->meta_keywords : '{category} prompts, {category} AI art, prompt engineering';

            $tokens = [
                '{category}' => $entity->name,
                '{title}' => $entity->name,
                '{site_name}' => $siteTitle,
                '{year}' => date('Y'),
            ];

            $finalTitle = !empty($entity->seo_title) ? $entity->seo_title : str_replace(array_keys($tokens), array_values($tokens), $titlePattern);
            $finalDesc = !empty($entity->description) ? $entity->description : str_replace(array_keys($tokens), array_values($tokens), $descPattern);
            $finalKeywords = !empty($entity->keywords) ? $entity->keywords : str_replace(array_keys($tokens), array_values($tokens), $keywordsPattern);

            $catImage = !empty($entity->thumbnail) ? url('public/img-category', $entity->thumbnail) : url('public/img', config('settings.logo_light'));

            return [
                'title' => $finalTitle,
                'description' => $finalDesc,
                'keywords' => $finalKeywords,
                'canonical' => $this->canonicalUrl('category/' . $entity->slug),
                'robots' => 'index, follow',
                'og_title' => $finalTitle,
                'og_description' => $finalDesc,
                'og_image' => $catImage,
                'og_type' => 'website',
                'twitter_card' => 'summary_large_image',
                'schema_type' => 'CollectionPage',
                'schema_custom' => null,
                'entity' => $entity,
                'has_custom_title' => true,
                'has_custom_desc' => true,
                'has_custom_keywords' => true,
            ];
        }

        // Case C: Subcategory
        if ($className === 'Subcategories') {
            $template = $registry->firstWhere('page_key', 'category_template');
            $titlePattern = $template ? $template->meta_title : 'Best {category} AI Prompts & Images | {site_name}';
            $descPattern = $template ? $template->meta_description : 'Browse and copy top {category} prompts. Download high-resolution AI art on {site_name}.';
            $keywordsPattern = $template && !empty($template->meta_keywords) ? $template->meta_keywords : '{category} prompts, {category} AI art, prompt engineering';

            $catName = $entity->category ? $entity->category->name : '';
            $subName = $entity->name . ($catName ? ' - ' . $catName : '');

            $tokens = [
                '{category}' => $subName,
                '{title}' => $entity->name,
                '{site_name}' => $siteTitle,
                '{year}' => date('Y'),
            ];

            $finalTitle = str_replace(array_keys($tokens), array_values($tokens), $titlePattern);
            $finalDesc = str_replace(array_keys($tokens), array_values($tokens), $descPattern);
            $finalKeywords = str_replace(array_keys($tokens), array_values($tokens), $keywordsPattern);

            return [
                'title' => $finalTitle,
                'description' => $finalDesc,
                'keywords' => $finalKeywords,
                'canonical' => $this->canonicalUrl('category/' . ($entity->category ? $entity->category->slug : 'all') . '/' . $entity->slug),
                'robots' => 'index, follow',
                'og_title' => $finalTitle,
                'og_description' => $finalDesc,
                'og_image' => url('public/img', config('settings.logo_light')),
                'og_type' => 'website',
                'twitter_card' => 'summary_large_image',
                'schema_type' => 'CollectionPage',
                'schema_custom' => null,
                'entity' => $entity,
                'has_custom_title' => true,
                'has_custom_desc' => true,
                'has_custom_keywords' => true,
                'has_custom_og_title' => true,
                'has_custom_og_desc' => true,
            ];
        }

        // Case D: Photoshoot
        if ($className === 'Photoshoot') {
            $template = $registry->firstWhere('page_key', 'photoshoot_template');
            $titlePattern = $template && !empty($template->meta_title) ? $template->meta_title : '{title} - AI Photoshoot Set | {site_name}';
            $descPattern = $template && !empty($template->meta_description) ? $template->meta_description : 'Explore the {title} AI photoshoot session with consistent models and prompt recipes on {site_name}.';
            $keywordsPattern = $template && !empty($template->meta_keywords) ? $template->meta_keywords : '{title}, {category}, AI photoshoot, consistent AI characters, photoshoot prompts';

            $categoryName = $entity->category ? $entity->category->name : 'General';
            $authorName = $entity->user ? $entity->user->username : 'ImagineBuddy';

            $tokens = [
                '{title}' => $entity->title,
                '{category}' => $categoryName,
                '{author}' => $authorName,
                '{site_name}' => $siteTitle,
                '{year}' => date('Y'),
            ];

            $finalTitle = !empty($entity->meta_title) ? $entity->meta_title : str_replace(array_keys($tokens), array_values($tokens), $titlePattern);

            $rawDesc = !empty($entity->meta_description)
                ? $entity->meta_description
                : (!empty($entity->description)
                    ? $entity->description
                    : str_replace(array_keys($tokens), array_values($tokens), $descPattern));
            $finalDesc = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($rawDesc))), 160);

            $finalKeywords = !empty($entity->meta_keywords)
                ? $entity->meta_keywords
                : str_replace(array_keys($tokens), array_values($tokens), $keywordsPattern);

            $firstImage = $entity->relationLoaded('images') ? $entity->images->first() : $entity->images()->first();
            $coverUrl = ($firstImage && $firstImage->preview)
                ? url('public/uploads/preview', $firstImage->preview)
                : url('public/img', config('settings.logo_light', 'logo.png'));

            return [
                'title' => $finalTitle,
                'description' => $finalDesc,
                'keywords' => $finalKeywords,
                'canonical' => $this->canonicalUrl('photoshoots/' . $entity->slug),
                'robots' => 'index, follow',
                'og_title' => $finalTitle,
                'og_description' => $finalDesc,
                'og_image' => $coverUrl,
                'og_type' => 'website',
                'twitter_card' => 'summary_large_image',
                'schema_type' => 'ImageGallery',
                'schema_custom' => null,
                'entity' => $entity,
                'has_custom_title' => true,
                'has_custom_desc' => true,
                'has_custom_keywords' => true,
                'has_custom_og_title' => true,
                'has_custom_og_desc' => true,
            ];
        }

        // Case D2: PromptCollection (/prompts/{slug})
        if ($className === 'PromptCollection') {
            $engine = $entity->ai_engine ?: 'Midjourney, Gemini & ChatGPT';
            $count = $entity->prompts_total_count ?? ($entity->relationLoaded('activePrompts') ? $entity->activePrompts->count() : $entity->activePrompts()->count());
            $finalTitle = !empty($entity->meta_title)
                ? $entity->meta_title
                : ($entity->title . ' - AI Prompts | ' . $siteTitle);
            $rawDesc = !empty($entity->meta_description)
                ? $entity->meta_description
                : (!empty($entity->summary)
                    ? $entity->summary
                    : ('Curated collection of ' . $count . '+ tested commercial photography prompts for ' . $entity->title . ' across ' . $engine . '.'));
            $finalDesc = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($rawDesc))), 160);
            $finalKeywords = !empty($entity->meta_keywords)
                ? $entity->meta_keywords
                : ($entity->title . ', AI product photography prompts, ' . $engine);

            return [
                'title' => $finalTitle,
                'description' => $finalDesc,
                'keywords' => $finalKeywords,
                'canonical' => $this->canonicalUrl('prompts/' . $entity->slug),
                'robots' => 'index, follow',
                'og_title' => $finalTitle,
                'og_description' => $finalDesc,
                'og_image' => $entity->cover_image_url ?: url('public/img', config('settings.logo_light', 'logo.png')),
                'og_type' => 'website',
                'twitter_card' => 'summary_large_image',
                'schema_type' => 'CollectionPage',
                'schema_custom' => null,
                'entity' => $entity,
                'has_custom_title' => true,
                'has_custom_desc' => true,
                'has_custom_keywords' => true,
                'has_custom_og_title' => true,
                'has_custom_og_desc' => true,
            ];
        }

        // Case E: AI Model
        if ($className === 'AiModel' || (is_object($entity) && property_exists($entity, 'is_ai_model'))) {
            $template = $registry->firstWhere('page_key', 'ai_model_template');
            $titlePattern = $template && !empty($template->meta_title) ? $template->meta_title : '{model} AI Prompts & Images | {site_name}';
            $descPattern = $template && !empty($template->meta_description) ? $template->meta_description : 'Explore tested {model} AI prompts. Generate realistic commercial visuals with tested prompts for {model} on {site_name}.';
            $keywordsPattern = $template && !empty($template->meta_keywords) ? $template->meta_keywords : '{model} prompts, {model} AI art, {model} photography, commercial prompts';

            $modelName = $entity->name ?? 'AI';
            $modelSlug = $entity->slug ?? \Illuminate\Support\Str::slug($modelName);
            $totalPrompts = isset($entity->total_prompts) ? number_format($entity->total_prompts) : '0';

            $tokens = [
                '{model}' => $modelName,
                '{title}' => $modelName,
                '{count}' => $totalPrompts,
                '{total}' => $totalPrompts,
                '{site_name}' => $siteTitle,
                '{year}' => date('Y'),
            ];

            $finalTitle = str_replace(array_keys($tokens), array_values($tokens), $titlePattern);
            $finalDesc = str_replace(array_keys($tokens), array_values($tokens), $descPattern);
            $finalKeywords = str_replace(array_keys($tokens), array_values($tokens), $keywordsPattern);

            $coverUrl = url('public/img', config('settings.logo_light', 'logo.png'));

            return [
                'title' => $finalTitle,
                'description' => $finalDesc,
                'keywords' => $finalKeywords,
                'canonical' => $this->canonicalUrl('ai-model/' . $modelSlug),
                'robots' => 'index, follow',
                'og_title' => $finalTitle,
                'og_description' => $finalDesc,
                'og_image' => $coverUrl,
                'og_type' => 'website',
                'twitter_card' => 'summary_large_image',
                'schema_type' => 'CollectionPage',
                'schema_custom' => null,
                'entity' => $entity,
                'has_custom_title' => true,
                'has_custom_desc' => true,
                'has_custom_keywords' => true,
                'has_custom_og_title' => true,
                'has_custom_og_desc' => true,
            ];
        }

        // Case F: BlogPost
        if ($className === 'BlogPost') {
            $postTitle = $entity->meta_title ?: ($entity->title . ' - ' . $siteTitle . ' Blog');
            $postDesc = $entity->meta_description ?: ($entity->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($entity->content), 160));
            $postKeywords = $entity->meta_keywords ?: '';
            if (empty($postKeywords) && $entity->relationLoaded('tags')) {
                $postKeywords = $entity->tags->pluck('name')->implode(', ');
            }
            $postCanonical = $entity->canonical_url ? $this->canonicalUrl($entity->canonical_url) : $this->canonicalUrl('blog/' . $entity->slug);
            $coverUrl = $entity->featured_image
                ? url(config('path.blog', 'uploads/blog/') . $entity->featured_image)
                : url('public/img', config('settings.logo_light', 'logo.png'));

            return [
                'title' => $postTitle,
                'description' => $postDesc,
                'keywords' => $postKeywords,
                'canonical' => $postCanonical,
                'robots' => $entity->robots ?: 'index, follow',
                'og_title' => $entity->og_title ?: $postTitle,
                'og_description' => $entity->og_description ?: $postDesc,
                'og_image' => $coverUrl,
                'og_type' => 'article',
                'twitter_card' => $entity->twitter_card ?: 'summary_large_image',
                'schema_type' => $entity->schema_type ?: 'BlogPosting',
                'schema_custom' => null,
                'entity' => $entity,
                'has_custom_title' => true,
                'has_custom_desc' => true,
                'has_custom_keywords' => !empty($postKeywords),
                'has_custom_og_title' => true,
                'has_custom_og_desc' => true,
            ];
        }

        // Case G: BlogCategory
        if ($className === 'BlogCategory') {
            $catTitle = !empty($entity->seo_title) ? $entity->seo_title : ($entity->name . ' - Guides & Articles | ' . $siteTitle);
            $catDesc = !empty($entity->seo_description) ? $entity->seo_description : (!empty($entity->description) ? $entity->description : ('Read our curated ' . $entity->name . ' guides, tutorials, and insights on ' . $siteTitle . '.'));
            $catCanonical = $this->canonicalUrl('blog/category/' . $entity->slug);

            return [
                'title' => $catTitle,
                'description' => $catDesc,
                'keywords' => $entity->name . ', AI blog, prompt guides',
                'canonical' => $catCanonical,
                'robots' => 'index, follow',
                'og_title' => $catTitle,
                'og_description' => $catDesc,
                'og_image' => url('public/img', config('settings.logo_light', 'logo.png')),
                'og_type' => 'website',
                'twitter_card' => 'summary_large_image',
                'schema_type' => 'CollectionPage',
                'schema_custom' => null,
                'entity' => $entity,
                'has_custom_title' => true,
                'has_custom_desc' => true,
                'has_custom_keywords' => true,
                'has_custom_og_title' => true,
                'has_custom_og_desc' => true,
            ];
        }

        // Case H: Skill
        if ($className === 'Skill') {
            $platformName = $entity->ai_platform ?: 'AI';
            if (!empty($entity->meta_title)) {
                $skillTitle = trim(strip_tags((string) $entity->meta_title));
            } else {
                $skillTitle = $entity->title . ' AI Skill (' . $platformName . ') | ' . $siteTitle;
                if (mb_strlen($skillTitle) > 65) {
                    $skillTitle = Str::limit($entity->title, 45, '') . ' AI Skill | ' . $siteTitle;
                }
            }

            if (!empty($entity->meta_description)) {
                $cleanMetaDesc = trim(preg_replace('/\s+/', ' ', strip_tags((string) $entity->meta_description)));
                $skillDesc = mb_strlen($cleanMetaDesc) <= 165
                    ? $cleanMetaDesc
                    : (rtrim(preg_replace('/\s+\S*$/u', '', mb_substr($cleanMetaDesc, 0, 160)), '.,;:- ') . '...');
            } else {
                $rawDesc = !empty($entity->short_description)
                    ? strip_tags($entity->short_description)
                    : strip_tags((string) ($entity->description ?? ''));
                $cleanDesc = trim(preg_replace('/\s+/', ' ', $rawDesc));
                if (mb_strlen($cleanDesc) < 60) {
                    $cleanDesc = rtrim($cleanDesc, '.') . '. Ready-to-use AI workflow for ' . $platformName . '.';
                }
                $skillDesc = mb_strlen($cleanDesc) <= 160
                    ? $cleanDesc
                    : (rtrim(preg_replace('/\s+\S*$/u', '', mb_substr($cleanDesc, 0, 155)), '.,;:- ') . '...');
            }
            $skillCanonical = $this->canonicalUrl('skills/' . $entity->slug);
            $skillOgImage = $entity->cover_image_url ?: url('public/img', config('settings.logo_light', 'logo.png'));

            return [
                'title' => $skillTitle,
                'description' => $skillDesc,
                'keywords' => !empty($entity->tags) ? $entity->tags : ($entity->title . ', AI skill, ' . $platformName),
                'canonical' => $skillCanonical,
                'robots' => 'index, follow',
                'og_title' => $skillTitle,
                'og_description' => $skillDesc,
                'og_image' => $skillOgImage,
                'og_type' => 'website',
                'twitter_card' => 'summary_large_image',
                'schema_type' => 'Skill',
                'schema_custom' => null,
                'entity' => $entity,
                'has_custom_title' => true,
                'has_custom_desc' => true,
                'has_custom_keywords' => !empty($entity->tags),
                'has_custom_og_title' => true,
                'has_custom_og_desc' => true,
            ];
        }

        // Default fallback
        return $this->resolve();
    }

    /**
     * Generate Schema.org JSON-LD structured data.
     */
    public function generateJsonLd(): string
    {
        $data = $this->resolve();
        if (($data['schema_type'] ?? '') === 'Skill') {
            return '';
        }

        $siteUrl = self::CANONICAL_ORIGIN . '/';
        $siteName = config('settings.title') ?: config('app.name', 'ImagineBuddy');
        $logoUrl = url('public/img', config('settings.logo_light', 'logo.png'));

        $schemas = [];

        // Base Organization
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $siteName,
            'url' => $siteUrl,
            'logo' => $logoUrl,
        ];

        // Specific Schemas
        switch ($data['schema_type']) {
            case 'WebSite':
                $schemas[] = [
                    '@context' => 'https://schema.org',
                    '@type' => 'WebSite',
                    'name' => $siteName,
                    'url' => $siteUrl,
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => rtrim($siteUrl, '/') . '/search?q={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ];
                break;

            case 'PricingPage':
                $schemas[] = [
                    '@context' => 'https://schema.org',
                    '@type' => 'WebPage',
                    'name' => $data['title'],
                    'description' => $data['description'],
                    'url' => $data['canonical'],
                ];
                break;

            case 'ContactPage':
                $schemas[] = [
                    '@context' => 'https://schema.org',
                    '@type' => 'ContactPage',
                    'name' => $data['title'],
                    'description' => $data['description'],
                    'url' => $data['canonical'],
                ];
                break;

            case 'FAQPage':
                $faqItems = \App\Models\Faq::active()->ordered()->get();
                $mainEntities = [];
                foreach ($faqItems as $faqItem) {
                    $mainEntities[] = [
                        '@type' => 'Question',
                        'name' => $faqItem->question,
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => trim(strip_tags($faqItem->answer)),
                        ],
                    ];
                }
                $schemas[] = [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'name' => $data['title'],
                    'description' => $data['description'],
                    'url' => $data['canonical'],
                    'mainEntity' => $mainEntities,
                ];
                break;

            case 'ImageObject':
                if (isset($data['entity']) && class_basename($data['entity']) === 'Images') {
                    $img = $data['entity'];
                    $isFree = ($img->item_for_sale === 'free');

                    $imageSchema = [
                        '@context' => 'https://schema.org',
                        '@type' => 'ImageObject',
                        'name' => $img->title,
                        'caption' => $img->title,
                        'description' => $data['description'],
                        'contentUrl' => $data['og_image'],
                        'url' => $data['canonical'],
                        'author' => [
                            '@type' => 'Person',
                            'name' => $img->author ? $img->author->username : 'ImagineBuddy',
                        ],
                        'datePublished' => $img->date ? date('c', strtotime($img->date)) : date('c'),
                        'isAccessibleForFree' => $isFree,
                    ];

                    // Paywalled / Subscriber-Gated content declaration for Google
                    if (!$isFree) {
                        $imageSchema['hasPart'] = [
                            '@type' => 'WebPageElement',
                            'isAccessibleForFree' => false,
                            'cssSelector' => '.prompt-inner-content-box',
                        ];
                    }

                    $schemas[] = $imageSchema;

                    // BreadcrumbList Schema for prompt page (prefer PromptCollection -> Photoshoot -> Category)
                    $breadcrumbItems = [
                        [
                            '@type' => 'ListItem',
                            'position' => 1,
                            'name' => 'Home',
                            'item' => $siteUrl,
                        ],
                    ];

                    $pos = 2;
                    $parentCollection = $img->relationLoaded('promptCollections') ? $img->promptCollections->first() : null;
                    if ($parentCollection) {
                        $breadcrumbItems[] = [
                            '@type' => 'ListItem',
                            'position' => $pos++,
                            'name' => 'Prompts',
                            'item' => $this->canonicalUrl('prompts'),
                        ];
                        $breadcrumbItems[] = [
                            '@type' => 'ListItem',
                            'position' => $pos++,
                            'name' => $parentCollection->title,
                            'item' => $this->canonicalUrl('prompts/' . $parentCollection->slug),
                        ];
                    } elseif ($img->photoshoot) {
                        $breadcrumbItems[] = [
                            '@type' => 'ListItem',
                            'position' => $pos++,
                            'name' => 'Photoshoots',
                            'item' => $this->canonicalUrl('photoshoots'),
                        ];
                        $breadcrumbItems[] = [
                            '@type' => 'ListItem',
                            'position' => $pos++,
                            'name' => $img->photoshoot->title,
                            'item' => $this->canonicalUrl('photoshoots/' . $img->photoshoot->slug),
                        ];
                    } else {
                        $breadcrumbItems[] = [
                            '@type' => 'ListItem',
                            'position' => $pos++,
                            'name' => 'Categories',
                            'item' => $this->canonicalUrl('categories'),
                        ];
                        if ($img->category) {
                            $breadcrumbItems[] = [
                                '@type' => 'ListItem',
                                'position' => $pos++,
                                'name' => $img->category->name,
                                'item' => $this->canonicalUrl('category/' . $img->category->slug),
                            ];
                        }
                    }

                    $breadcrumbItems[] = [
                        '@type' => 'ListItem',
                        'position' => $pos,
                        'name' => $img->title,
                        'item' => $data['canonical'],
                    ];

                    $schemas[] = [
                        '@context' => 'https://schema.org',
                        '@type' => 'BreadcrumbList',
                        'itemListElement' => $breadcrumbItems,
                    ];
                }
                break;

            case 'ImageGallery':
                if (isset($data['entity']) && class_basename($data['entity']) === 'Photoshoot') {
                    $photoshoot = $data['entity'];
                    $gallerySchema = [
                        '@context' => 'https://schema.org',
                        '@type' => 'ImageGallery',
                        'name' => $data['title'],
                        'description' => $data['description'],
                        'url' => $data['canonical'],
                        'datePublished' => $photoshoot->created_at ? date('c', strtotime($photoshoot->created_at)) : date('c'),
                        'author' => [
                            '@type' => 'Person',
                            'name' => $photoshoot->user ? $photoshoot->user->username : $siteName,
                        ],
                    ];
                    if (!empty($data['og_image'])) {
                        $gallerySchema['image'] = $data['og_image'];
                    }

                    $photoshootImages = $photoshoot->relationLoaded('images') ? $photoshoot->images : $photoshoot->images()->take(10)->get();
                    if ($photoshootImages && $photoshootImages->count() > 0) {
                        $itemList = [];
                        foreach ($photoshootImages as $idx => $img) {
                            $imgPreview = $img->preview ? url('public/uploads/preview', $img->preview) : null;
                            $itemList[] = [
                                '@type' => 'ImageObject',
                                'position' => $idx + 1,
                                'name' => $img->title,
                                'url' => url('prompt/' . $img->slug),
                                'contentUrl' => $imgPreview ?: $data['og_image'],
                            ];
                        }
                        $gallerySchema['associatedMedia'] = $itemList;
                    }

                    $schemas[] = $gallerySchema;

                    // BreadcrumbList Schema for Photoshoot Detail
                    $breadcrumbItems = [
                        [
                            '@type' => 'ListItem',
                            'position' => 1,
                            'name' => 'Home',
                            'item' => $siteUrl,
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 2,
                            'name' => 'Photoshoots',
                            'item' => $this->canonicalUrl('photoshoots'),
                        ],
                    ];

                    $pos = 3;
                    if ($photoshoot->category) {
                        $breadcrumbItems[] = [
                            '@type' => 'ListItem',
                            'position' => $pos++,
                            'name' => $photoshoot->category->name,
                            'item' => $this->canonicalUrl('category/' . $photoshoot->category->slug),
                        ];
                    }

                    $breadcrumbItems[] = [
                        '@type' => 'ListItem',
                        'position' => $pos,
                        'name' => $photoshoot->title,
                        'item' => $data['canonical'],
                    ];

                    $schemas[] = [
                        '@context' => 'https://schema.org',
                        '@type' => 'BreadcrumbList',
                        'itemListElement' => $breadcrumbItems,
                    ];
                } else {
                    $schemas[] = [
                        '@context' => 'https://schema.org',
                        '@type' => 'ImageGallery',
                        'name' => $data['title'],
                        'description' => $data['description'],
                        'url' => $data['canonical'],
                    ];
                }
                break;

            case 'Skill':
                // Skill-specific SoftwareApplication, HowTo, and FAQPage @graph is rendered in default.skills.show
                break;

            case 'Blog':
                $schemas[] = [
                    '@context' => 'https://schema.org',
                    '@type' => 'Blog',
                    'name' => $data['title'],
                    'description' => $data['description'],
                    'url' => $data['canonical'],
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => $siteName,
                        'url' => $siteUrl,
                        'logo' => $logoUrl,
                    ],
                ];
                break;

            case 'BlogPosting':
            case 'Article':
                if (isset($data['entity']) && class_basename($data['entity']) === 'BlogPost') {
                    $post = $data['entity'];
                    $authorName = $post->user ? ($post->user->name ?: $post->user->username) : $siteName;
                    $authorUrl = $post->user ? url($post->user->username) : $siteUrl;

                    $postSchema = [
                        '@context' => 'https://schema.org',
                        '@type' => $data['schema_type'] ?: 'BlogPosting',
                        'mainEntityOfPage' => [
                            '@type' => 'WebPage',
                            '@id' => $data['canonical'],
                        ],
                        'headline' => $post->title,
                        'description' => $data['description'],
                        'image' => [
                            '@type' => 'ImageObject',
                            'url' => !empty($data['og_image']) ? $data['og_image'] : $logoUrl,
                            'width' => 1200,
                            'height' => 675,
                        ],
                        'datePublished' => $post->published_at ? date('c', strtotime($post->published_at)) : date('c', strtotime($post->created_at)),
                        'dateModified' => $post->updated_at ? date('c', strtotime($post->updated_at)) : date('c'),
                        'author' => [
                            '@type' => 'Person',
                            'name' => $authorName,
                            'url' => $authorUrl,
                        ],
                        'publisher' => [
                            '@type' => 'Organization',
                            'name' => $siteName,
                            'url' => $siteUrl,
                            'logo' => [
                                '@type' => 'ImageObject',
                                'url' => $logoUrl,
                            ],
                        ],
                    ];

                    if (!empty($post->category)) {
                        $postSchema['articleSection'] = $post->category->name;
                    }

                    if (!empty($data['keywords'])) {
                        $postSchema['keywords'] = $data['keywords'];
                    }

                    if (!empty($post->excerpt)) {
                        $postSchema['abstract'] = $post->excerpt;
                    }

                    $schemas[] = $postSchema;

                    // BreadcrumbList Schema for blog post
                    $schemas[] = [
                        '@context' => 'https://schema.org',
                        '@type' => 'BreadcrumbList',
                        'itemListElement' => [
                            [
                                '@type' => 'ListItem',
                                'position' => 1,
                                'name' => 'Home',
                                'item' => $siteUrl,
                            ],
                            [
                                '@type' => 'ListItem',
                                'position' => 2,
                                'name' => 'Blog',
                                'item' => url('blog'),
                            ],
                            [
                                '@type' => 'ListItem',
                                'position' => 3,
                                'name' => $post->category ? $post->category->name : 'Articles',
                                'item' => $post->category ? url('blog/category/' . $post->category->slug) : url('blog'),
                            ],
                            [
                                '@type' => 'ListItem',
                                'position' => 4,
                                'name' => $post->title,
                                'item' => $data['canonical'],
                            ],
                        ],
                    ];
                } else {
                    $schemas[] = [
                        '@context' => 'https://schema.org',
                        '@type' => $data['schema_type'] ?: 'BlogPosting',
                        'name' => $data['title'],
                        'description' => $data['description'],
                        'url' => $data['canonical'],
                    ];
                }
                break;

            case 'CollectionPage':
                if (isset($data['entity']) && class_basename($data['entity']) === 'PromptCollection') {
                    $collection = $data['entity'];
                    $collectionSchema = [
                        '@context' => 'https://schema.org',
                        '@type' => 'CollectionPage',
                        'name' => $data['title'],
                        'description' => $data['description'],
                        'url' => $data['canonical'],
                        'image' => $data['og_image'],
                    ];

                    $collectionPrompts = $collection->relationLoaded('activePrompts') ? $collection->activePrompts : collect();
                    if ($collectionPrompts->isNotEmpty()) {
                        $itemList = [];
                        foreach ($collectionPrompts->take(12) as $idx => $pImg) {
                            $itemList[] = [
                                '@type' => 'ListItem',
                                'position' => $idx + 1,
                                'name' => $pImg->title,
                                'url' => $this->canonicalUrl('prompt/' . $pImg->slug),
                            ];
                        }
                        $collectionSchema['mainEntity'] = [
                            '@type' => 'ItemList',
                            'itemListElement' => $itemList,
                        ];
                    }
                    $schemas[] = $collectionSchema;

                    $breadcrumbItems = [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $siteUrl],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Prompts', 'item' => $this->canonicalUrl('prompts')],
                    ];
                    $pos = 3;
                    if ($collection->category) {
                        $breadcrumbItems[] = [
                            '@type' => 'ListItem',
                            'position' => $pos++,
                            'name' => $collection->category->name,
                            'item' => $this->canonicalUrl('category/' . $collection->category->slug),
                        ];
                    }
                    $breadcrumbItems[] = [
                        '@type' => 'ListItem',
                        'position' => $pos,
                        'name' => $collection->title,
                        'item' => $data['canonical'],
                    ];
                    $schemas[] = [
                        '@context' => 'https://schema.org',
                        '@type' => 'BreadcrumbList',
                        'itemListElement' => $breadcrumbItems,
                    ];

                    $faqs = $collection->faq_items ?? [];
                    if (!empty($faqs)) {
                        $faqEntities = [];
                        foreach ($faqs as $faq) {
                            if (!empty($faq['question']) && !empty($faq['answer'])) {
                                $faqEntities[] = [
                                    '@type' => 'Question',
                                    'name' => $faq['question'],
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => trim(strip_tags($faq['answer'])),
                                    ],
                                ];
                            }
                        }
                        if (!empty($faqEntities)) {
                            $schemas[] = [
                                '@context' => 'https://schema.org',
                                '@type' => 'FAQPage',
                                'mainEntity' => $faqEntities,
                            ];
                        }
                    }
                } else {
                    $schemas[] = [
                        '@context' => 'https://schema.org',
                        '@type' => 'CollectionPage',
                        'name' => $data['title'],
                        'description' => $data['description'],
                        'url' => $data['canonical'],
                    ];
                }
                break;

            default:
                $schemas[] = [
                    '@context' => 'https://schema.org',
                    '@type' => $data['schema_type'] ?: 'WebPage',
                    'name' => $data['title'],
                    'description' => $data['description'],
                    'url' => $data['canonical'],
                ];
                break;
        }

        // Custom schema override if defined
        if (!empty($data['schema_custom'])) {
            $custom = json_decode($data['schema_custom'], true);
            if (is_array($custom)) {
                $schemas[] = $custom;
            }
        }

        return '<script type="application/ld+json">' . json_encode($schemas, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>';
    }
}
