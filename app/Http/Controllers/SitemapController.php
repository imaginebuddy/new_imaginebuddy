<?php

namespace App\Http\Controllers;

use App\Models\AdminSettings;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Categories;
use App\Models\HireSetting;
use App\Models\Images;
use App\Models\Pages;
use App\Models\Photoshoot;
use App\Models\Plans;
use App\Models\PromptCollection;
use App\Models\SeoLandingPage;
use App\Models\Skill;
use App\Models\Subcategories;
use App\Models\UrlRedirect;
use App\Services\SeoService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SitemapController extends Controller
{
    /**
     * Number of prompt items per chunked sitemap (well below Google's 50,000 URL limit).
     */
    const CHUNK_SIZE = 5000;

    /**
     * Cache duration in minutes (short TTL to keep sitemaps fresh while protecting DB under bursts).
     */
    const CACHE_MINUTES = 5;

    /**
     * Build an XML sitemap response with short public/CDN cache headers for edge efficiency.
     */
    protected function xmlResponse(string $xml)
    {
        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=300, s-maxage=900');
    }

    /**
     * Invalidate all cached XML sitemaps.
     */
    public static function clearCache(): void
    {
        Cache::forget('sitemap_index_xml');
        Cache::forget('sitemap_core_xml');
        Cache::forget('sitemap_photoshoots_xml');
        Cache::forget('sitemap_prompts_xml');
        Cache::forget('sitemap_skills_xml');
        Cache::forget('sitemap_main_xml');

        try {
            $totalPrompts = Images::where('status', 'active')->count();
            $totalPages = max(1, (int) ceil($totalPrompts / self::CHUNK_SIZE));
            for ($page = 1; $page <= $totalPages + 2; $page++) {
                Cache::forget("sitemap_prompts_{$page}_xml");
                Cache::forget("sitemap_prompt_items_{$page}_xml");
            }
        } catch (\Throwable $e) {
            Cache::forget('sitemap_prompt_items_1_xml');
        }
    }

    /**
     * Build canonical HTTPS www URL regardless of incoming request host or APP_URL.
     */
    protected function canonicalUrl(string $path = ''): string
    {
        $clean = trim($path);
        if (preg_match('#^https?://#i', $clean)) {
            $clean = parse_url($clean, PHP_URL_PATH) ?: '/';
        }

        $clean = '/' . trim($clean, '/');
        if ($clean === '/') {
            return SeoService::CANONICAL_ORIGIN . '/';
        }

        return SeoService::CANONICAL_ORIGIN . $clean;
    }

    /**
     * Format a database timestamp as ISO 8601, or return null if absent.
     */
    protected function formatIsoDate($value): ?string
    {
        if (empty($value) || $value === '0000-00-00 00:00:00') {
            return null;
        }

        try {
            return Carbon::parse($value)->toIso8601String();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Retrieve normalized active redirect paths to ensure redirected URLs are excluded from sitemaps.
     */
    protected function getRedirectedPaths(): array
    {
        try {
            return array_keys(UrlRedirect::getCachedMap());
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Append a unique, non-redirected URL entry to a urlset list.
     */
    protected function pushUrl(array &$urls, array &$seen, array $redirectedPaths, string $path, ?string $lastmod = null): void
    {
        $loc = $this->canonicalUrl($path);
        $normPath = strtolower('/' . trim(parse_url($loc, PHP_URL_PATH) ?: '/', '/'));

        if (isset($seen[$loc]) || in_array($normPath, $redirectedPaths, true)) {
            return;
        }

        $seen[$loc] = true;
        $urls[] = [
            'loc' => $loc,
            'lastmod' => $lastmod,
        ];
    }

    /**
     * Master Sitemap Index (/sitemap_index.xml).
     * Exposes core, photoshoots, prompt collections, and skills sitemaps (withholding prompt-items initially).
     */
    public function index(Request $request)
    {
        if ($request->has('refresh') || $request->has('clear_cache')) {
            self::clearCache();
        }

        $xml = Cache::remember('sitemap_index_xml', now()->addMinutes(self::CACHE_MINUTES), function () {
            $latestPhotoshoot = Photoshoot::whereHas('images', function ($q) {
                $q->where('status', 'active');
            })->max('created_at');

            $latestPromptInPhotoshoot = Images::where('status', 'active')
                ->whereNotNull('photoshoot_id')
                ->max('date');

            $photoshootLastMod = $this->formatIsoDate(max(array_filter([$latestPhotoshoot, $latestPromptInPhotoshoot])) ?: null);

            $latestCollection = class_exists(PromptCollection::class)
                ? PromptCollection::where('status', 'active')
                    ->whereHas('activePrompts')
                    ->max('updated_at')
                : null;

            $latestSkill = class_exists(Skill::class)
                ? Skill::published()
                    ->whereNotNull('slug')
                    ->where('slug', '!=', '')
                    ->max('updated_at')
                : null;

            $latestBlog = class_exists(BlogPost::class) ? BlogPost::published()->max('updated_at') : null;
            $latestLanding = class_exists(SeoLandingPage::class) ? SeoLandingPage::published()->max('updated_at') : null;
            $coreLastMod = $this->formatIsoDate(max(array_filter([$latestCollection, $latestPhotoshoot, $latestSkill, $latestBlog, $latestLanding])) ?: null);

            $sitemaps = [
                [
                    'url' => $this->canonicalUrl('sitemap-core.xml'),
                    'lastmod' => $coreLastMod,
                ],
                [
                    'url' => $this->canonicalUrl('sitemap-photoshoots.xml'),
                    'lastmod' => $photoshootLastMod,
                ],
                [
                    'url' => $this->canonicalUrl('sitemap-prompts.xml'),
                    'lastmod' => $this->formatIsoDate($latestCollection),
                ],
                [
                    'url' => $this->canonicalUrl('sitemap-skills.xml'),
                    'lastmod' => $this->formatIsoDate($latestSkill),
                ],
            ];

            return view('default.sitemaps-index', [
                'sitemaps' => $sitemaps,
            ])->render();
        });

        return $this->xmlResponse($xml);
    }

    /**
     * Core Pages Sitemap (/sitemap-core.xml).
     */
    public function core(Request $request)
    {
        if ($request->has('refresh') || $request->has('clear_cache')) {
            Cache::forget('sitemap_core_xml');
        }

        $xml = Cache::remember('sitemap_core_xml', now()->addMinutes(self::CACHE_MINUTES), function () {
            $urls = [];
            $seen = [];
            $redirected = $this->getRedirectedPaths();
            $settings = AdminSettings::first();

            $latestPhotoshoot = Photoshoot::whereHas('images', fn($q) => $q->where('status', 'active'))->max('created_at');
            $latestCollection = class_exists(PromptCollection::class)
                ? PromptCollection::where('status', 'active')->whereHas('activePrompts')->max('updated_at')
                : null;
            $latestSkill = class_exists(Skill::class) ? Skill::published()->max('updated_at') : null;
            $latestPrompt = Images::where('status', 'active')->max('date');

            // 1. Primary Core Hubs
            $this->pushUrl($urls, $seen, $redirected, '/', $this->formatIsoDate(max(array_filter([$latestPhotoshoot, $latestCollection, $latestPrompt])) ?: null));
            $this->pushUrl($urls, $seen, $redirected, 'photoshoots', $this->formatIsoDate($latestPhotoshoot));
            $this->pushUrl($urls, $seen, $redirected, 'prompts', $this->formatIsoDate($latestCollection));
            $this->pushUrl($urls, $seen, $redirected, 'skills', $this->formatIsoDate($latestSkill));

            // 2. Important Static & Directory Pages
            if ($settings && Plans::whereStatus('1')->count() > 0 && $settings->sell_option === 'on') {
                $this->pushUrl($urls, $seen, $redirected, 'pricing');
            }
            if (class_exists(HireSetting::class) && (HireSetting::getSettings()->status ?? 'on') === 'on') {
                $this->pushUrl($urls, $seen, $redirected, 'hire');
            }
            $this->pushUrl($urls, $seen, $redirected, 'directory');
            $this->pushUrl($urls, $seen, $redirected, 'categories');
            $this->pushUrl($urls, $seen, $redirected, 'ai-models');
            $this->pushUrl($urls, $seen, $redirected, 'contact');
            $this->pushUrl($urls, $seen, $redirected, 'frequently-asked-questions');

            // 3. Active Categories & Subcategories with >= 1 active prompt
            $categories = Categories::where('mode', 'on')
                ->whereHas('images', fn($q) => $q->where('status', 'active'))
                ->get();
            foreach ($categories as $category) {
                $catLastMod = Images::where('status', 'active')->where('categories_id', $category->id)->max('date');
                $this->pushUrl($urls, $seen, $redirected, 'category/' . $category->slug, $this->formatIsoDate($catLastMod));
            }

            $subcategories = Subcategories::with(['category:id,slug,mode'])
                ->where('mode', 'on')
                ->whereHas('category', fn($q) => $q->where('mode', 'on'))
                ->get();
            foreach ($subcategories as $subcategory) {
                if (!$subcategory->category) {
                    continue;
                }
                $subLastMod = Images::where('status', 'active')
                    ->where('subcategories_id', $subcategory->id)
                    ->max('date');
                if ($subLastMod) {
                    $this->pushUrl($urls, $seen, $redirected, 'category/' . $subcategory->category->slug . '/' . $subcategory->slug, $this->formatIsoDate($subLastMod));
                }
            }

            // 4. AI Model Pages with >= 1 active prompt
            $activeModels = Images::where('status', 'active')
                ->whereNotNull('ai_model')
                ->where('ai_model', '!=', '')
                ->select('ai_model', DB::raw('MAX(date) as last_mod'))
                ->groupBy('ai_model')
                ->get();
            foreach ($activeModels as $mRow) {
                $slug = Str::slug($mRow->ai_model);
                if (!empty($slug)) {
                    $this->pushUrl($urls, $seen, $redirected, 'ai-model/' . $slug, $this->formatIsoDate($mRow->last_mod));
                }
            }

            // 5. Static CMS Pages (default locale deduplicated)
            $defaultLocale = config('app.fallback_locale', 'en');
            $staticPages = Pages::where('lang', $defaultLocale)->get();
            if ($staticPages->isEmpty()) {
                $staticPages = Pages::all()->unique('slug');
            }
            foreach ($staticPages as $page) {
                if (!empty($page->slug)) {
                    $this->pushUrl($urls, $seen, $redirected, 'page/' . $page->slug);
                }
            }

            // 6. Blog Hub, Active Categories & Indexable Posts
            $latestBlogPost = BlogPost::published()->max('updated_at');
            $this->pushUrl($urls, $seen, $redirected, 'blog', $this->formatIsoDate($latestBlogPost));

            foreach (BlogCategory::active()->whereHas('publishedPosts')->get() as $bCat) {
                $this->pushUrl($urls, $seen, $redirected, 'blog/category/' . $bCat->slug, $this->formatIsoDate($bCat->updated_at));
            }

            $blogPosts = BlogPost::published()
                ->where(function ($q) {
                    $q->whereNull('robots')->orWhere('robots', 'not like', '%noindex%');
                })
                ->get();
            foreach ($blogPosts as $bPost) {
                $canonicalPath = $bPost->canonical_url ? parse_url($bPost->canonical_url, PHP_URL_PATH) : null;
                if ($canonicalPath && trim($canonicalPath, '/') !== 'blog/' . $bPost->slug) {
                    continue;
                }
                $this->pushUrl($urls, $seen, $redirected, 'blog/' . $bPost->slug, $this->formatIsoDate($bPost->updated_at));
            }

            // 7. CMS Vertical Hubs & Indexable Landing Pages
            $verticalHubs = ['use-case', 'industry', 'product', 'garment', 'marketplace', 'platform-ai-ads'];
            foreach ($verticalHubs as $hub) {
                $hubLastMod = SeoLandingPage::published()
                    ->where('route_prefix', $hub)
                    ->max('updated_at');
                $this->pushUrl($urls, $seen, $redirected, $hub, $this->formatIsoDate($hubLastMod));
            }

            $landingPages = SeoLandingPage::published()
                ->where(function ($q) {
                    $q->whereNull('robots')->orWhere('robots', 'not like', '%noindex%');
                })
                ->orderBy('updated_at', 'desc')
                ->get();
            foreach ($landingPages as $lp) {
                $lpPath = !empty($lp->route_prefix)
                    ? ($lp->page_type === 'hub' ? $lp->route_prefix : $lp->route_prefix . '/' . $lp->slug)
                    : 'guides/' . $lp->slug;

                if (!empty($lp->canonical_url)) {
                    $lpCanonicalPath = trim((string) parse_url($lp->canonical_url, PHP_URL_PATH), '/');
                    if ($lpCanonicalPath !== '' && $lpCanonicalPath !== trim($lpPath, '/')) {
                        continue;
                    }
                }
                $this->pushUrl($urls, $seen, $redirected, $lpPath, $this->formatIsoDate($lp->updated_at));
            }

            return view('default.sitemap-urlset', ['urls' => $urls])->render();
        });

        return $this->xmlResponse($xml);
    }

    /**
     * P1 Photoshoots Sitemap (/sitemap-photoshoots.xml).
     */
    public function photoshoots(Request $request)
    {
        if ($request->has('refresh') || $request->has('clear_cache')) {
            Cache::forget('sitemap_photoshoots_xml');
        }

        $xml = Cache::remember('sitemap_photoshoots_xml', now()->addMinutes(self::CACHE_MINUTES), function () {
            $urls = [];
            $seen = [];
            $redirected = $this->getRedirectedPaths();

            $photoshoots = Photoshoot::whereNotNull('slug')
                ->where('slug', '!=', '')
                ->whereHas('images', fn($q) => $q->where('status', 'active'))
                ->withMax(['images as latest_prompt_date' => fn($q) => $q->where('status', 'active')], 'date')
                ->orderBy('id', 'desc')
                ->get();

            foreach ($photoshoots as $photoshoot) {
                $bestTimestamp = max(array_filter([$photoshoot->created_at, $photoshoot->latest_prompt_date])) ?: null;
                $this->pushUrl(
                    $urls,
                    $seen,
                    $redirected,
                    'photoshoots/' . $photoshoot->slug,
                    $this->formatIsoDate($bestTimestamp)
                );
            }

            return view('default.sitemap-urlset', ['urls' => $urls])->render();
        });

        return $this->xmlResponse($xml);
    }

    /**
     * P2 Prompt Collections Sitemap (/sitemap-prompts.xml).
     */
    public function promptsCollection(Request $request)
    {
        if ($request->has('refresh') || $request->has('clear_cache')) {
            Cache::forget('sitemap_prompts_xml');
        }

        $xml = Cache::remember('sitemap_prompts_xml', now()->addMinutes(self::CACHE_MINUTES), function () {
            $urls = [];
            $seen = [];
            $redirected = $this->getRedirectedPaths();

            if (class_exists(PromptCollection::class)) {
                $collections = PromptCollection::where('status', 'active')
                    ->whereNotNull('slug')
                    ->where('slug', '!=', '')
                    ->whereHas('activePrompts')
                    ->orderBy('updated_at', 'desc')
                    ->get();

                foreach ($collections as $collection) {
                    $this->pushUrl(
                        $urls,
                        $seen,
                        $redirected,
                        'prompts/' . $collection->slug,
                        $this->formatIsoDate($collection->updated_at ?: $collection->created_at)
                    );
                }
            }

            return view('default.sitemap-urlset', ['urls' => $urls])->render();
        });

        return $this->xmlResponse($xml);
    }

    /**
     * Skills Library Sitemap (/sitemap-skills.xml).
     */
    public function skills(Request $request)
    {
        if ($request->has('refresh') || $request->has('clear_cache')) {
            Cache::forget('sitemap_skills_xml');
        }

        $xml = Cache::remember('sitemap_skills_xml', now()->addMinutes(self::CACHE_MINUTES), function () {
            $items = [];
            $seen = [];
            $redirected = $this->getRedirectedPaths();

            if (class_exists(Skill::class)) {
                $skills = Skill::published()
                    ->with(['media' => fn($q) => $q->orderBy('sort_order', 'asc')->orderBy('id', 'asc')])
                    ->whereNotNull('slug')
                    ->where('slug', '!=', '')
                    ->orderBy('updated_at', 'desc')
                    ->get();

                foreach ($skills as $skill) {
                    $loc = $this->canonicalUrl('skills/' . $skill->slug);
                    $normPath = strtolower('/skills/' . $skill->slug);
                    if (isset($seen[$loc]) || in_array($normPath, $redirected, true)) {
                        continue;
                    }
                    $seen[$loc] = true;

                    $rawCover = $skill->cover_image_url;
                    $imageLoc = null;
                    if (!empty($rawCover)) {
                        if (str_starts_with($rawCover, 'https://') && !str_contains($rawCover, '127.0.0.1') && !str_contains($rawCover, 'localhost')) {
                            $imageLoc = $rawCover;
                        } else {
                            $imgPath = parse_url($rawCover, PHP_URL_PATH);
                            if ($imgPath) {
                                $imageLoc = SeoService::CANONICAL_ORIGIN . '/' . ltrim($imgPath, '/');
                            }
                        }
                    }

                    $items[] = [
                        'loc' => $loc,
                        'image_loc' => $imageLoc,
                        'lastmod' => $this->formatIsoDate($skill->updated_at ?: $skill->created_at),
                    ];
                }
            }

            return view('default.sitemaps-media-chunk', ['items' => $items])->render();
        });

        return $this->xmlResponse($xml);
    }

    /**
     * P3 Individual Prompt Items Sitemap (/sitemap-prompt-items.xml & chunked pages — withheld from initial sitemap_index.xml).
     */
    public function promptItems(Request $request, $page = 1)
    {
        $page = (int) $page;
        if ($page < 1) {
            abort(404);
        }

        if ($request->has('refresh') || $request->has('clear_cache')) {
            Cache::forget("sitemap_prompt_items_{$page}_xml");
        }

        $xml = Cache::remember("sitemap_prompt_items_{$page}_xml", now()->addMinutes(self::CACHE_MINUTES), function () use ($page) {
            $offset = ($page - 1) * self::CHUNK_SIZE;
            $redirected = $this->getRedirectedPaths();

            $images = Images::select(['id', 'title', 'slug', 'thumbnail', 'preview', 'date'])
                ->where('status', 'active')
                ->whereNotNull('slug')
                ->where('slug', '!=', '')
                ->orderBy('id', 'desc')
                ->skip($offset)
                ->take(self::CHUNK_SIZE)
                ->get();

            if ($images->isEmpty() && $page > 1) {
                return null;
            }

            $items = [];
            $seen = [];
            foreach ($images as $img) {
                $loc = $this->canonicalUrl('prompt/' . $img->slug);
                $normPath = strtolower('/prompt/' . $img->slug);
                if (isset($seen[$loc]) || in_array($normPath, $redirected, true)) {
                    continue;
                }
                $seen[$loc] = true;

                $previewUrl = null;
                if (!empty($img->preview)) {
                    $rawUrl = Storage::url(config('path.preview') . $img->preview);
                    $previewPath = parse_url($rawUrl, PHP_URL_PATH);
                    $previewUrl = $previewPath ? (SeoService::CANONICAL_ORIGIN . '/' . ltrim($previewPath, '/')) : null;
                }

                $items[] = [
                    'loc' => $loc,
                    'image_loc' => $previewUrl,
                    'lastmod' => $this->formatIsoDate($img->date),
                ];
            }

            return view('default.sitemaps-media-chunk', [
                'items' => $items,
            ])->render();
        });

        if (!$xml) {
            abort(404);
        }

        return $this->xmlResponse($xml);
    }
}
