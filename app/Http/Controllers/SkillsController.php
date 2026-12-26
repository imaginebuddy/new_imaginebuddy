<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SkillHeroCard;
use App\Models\WebsitePageSetting;
use App\Helper;
use Illuminate\Http\Request;

class SkillsController extends Controller
{
    /**
     * Public Skills Directory & Marketplace
     */
    public function index(Request $request)
    {
        $pageSettings = WebsitePageSetting::getByKey('skills');

        $activeType = in_array($request->get('type'), ['image', 'video'], true)
            ? $request->get('type')
            : 'image';

        $query = Skill::published()
            ->where('category', $activeType)
            ->with([
                'categoryRel:id,name,slug',
                'media' => function ($q) {
                    $q->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
                },
            ]);

        // Filter by Thematic Category Slug
        if ($request->filled('category') && $request->category !== 'all') {
            $categorySlug = trim($request->category);
            $query->whereHas('categoryRel', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        // Filter by AI Platform
        if ($request->filled('platform') && $request->platform !== 'all') {
            $query->where('ai_platform', trim($request->platform));
        }

        // Filter by Tag
        if ($request->filled('tag')) {
            $tag = trim($request->tag);
            $query->where('tags', 'like', "%{$tag}%");
        }

        // Search Query
        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('tags', 'like', "%{$search}%")
                  ->orWhere('ai_platform', 'like', "%{$search}%");
            });
        }

        // Sorting (with deterministic id tie-breaker for stable pagination)
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'popular':
                $query->orderByDesc('views_count')->orderByDesc('id');
                break;
            case 'downloads':
                $query->orderByDesc('downloads_count')->orderByDesc('id');
                break;
            case 'title_asc':
                $query->orderBy('title', 'asc')->orderByDesc('id');
                break;
            case 'featured':
                $query->orderByDesc('is_featured')->orderBy('sort_order', 'asc')->latest('id');
                break;
            case 'newest':
            default:
                $query->latest('id');
                break;
        }

        $perPage = $request->filled('limit')
            ? max(1, min(24, (int) $request->input('limit')))
            : 6;

        $skills = $query->paginate($perPage)->withQueryString();

        $page = $request->input('page');
        if ($page !== null && $page !== '' && (!is_numeric($page) || (int) $page < 1 || (int) $page > $skills->lastPage())) {
            abort(404);
        }

        $hasSkillFacets = ($activeType !== 'image')
            || ($request->filled('category') && $request->category !== 'all')
            || ($request->filled('platform') && $request->platform !== 'all')
            || $request->filled('tag')
            || $request->filled('q')
            || ($request->filled('sort') && $request->sort !== 'newest');

        Helper::seo()->setPage('skills_index')->override([
            'canonical' => Helper::seo()->canonicalUrl('skills'),
            'robots' => ($hasSkillFacets || $skills->total() === 0) ? 'noindex, follow' : 'index, follow',
        ]);

        // Check user entitlement and locale
        $canDownload = auth()->check() ? auth()->user()->canDownloadSkills() : false;
        $isIndia = Helper::isIndia();
        $curr = Helper::currentCurrency();

        // AJAX response for live filter search, tab switch, and infinite scroll pagination
        if ($request->ajax()) {
            $isAppend = $request->boolean('append');
            $payload = [
                'type' => $activeType,
                'has_more' => $skills->hasMorePages(),
                'next_page' => $skills->hasMorePages() ? $skills->currentPage() + 1 : null,
                'current_page' => $skills->currentPage(),
                'total' => $skills->total(),
            ];

            if ($isAppend) {
                $cardsHtml = '';
                foreach ($skills as $skill) {
                    $cardsHtml .= view('default.skills.partials.card', compact('skill', 'canDownload'))->render();
                }
                $payload['items_html'] = $cardsHtml;
            } else {
                $payload['html'] = view('default.skills.partials.grid', compact('skills', 'canDownload'))->render();
            }

            return response()->json($payload);
        }

        $categories = SkillCategory::active()->get();
        $platforms = Skill::published()->select('ai_platform')->distinct()->pluck('ai_platform');

        // Retrieve the 9 Showcase Hero Cards
        $heroCards = SkillHeroCard::active()->orderBy('sort_order', 'asc')->take(9)->get();
        if ($heroCards->count() < 9) {
            $defaultDeck = SkillHeroCard::getDefaultDeck();
            $existingPositions = $heroCards->pluck('position')->toArray();
            foreach ($defaultDeck as $p => $d) {
                if (!in_array($p, $existingPositions)) {
                    $heroCards->push((object)[
                        'position' => $p,
                        'title' => $d['title'],
                        'url' => asset($d['image_path']),
                        'alt_text' => $d['alt_text'],
                        'sort_order' => $d['sort_order'],
                        'custom_url' => null,
                        'skill' => null,
                    ]);
                }
            }
            $heroCards = $heroCards->sortBy('sort_order')->values();
        }

        return view('default.skills.index', compact(
            'pageSettings',
            'skills',
            'activeType',
            'categories',
            'platforms',
            'canDownload',
            'isIndia',
            'curr',
            'heroCards'
        ));
    }

    /**
     * Submit Creator Feedback & Reviews
     */
    public function feedback(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'skill_id' => 'nullable|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'required|string|max:2000',
        ]);

        \Log::info('AI Skill Creator Feedback:', $request->only(['name', 'email', 'skill_id', 'rating', 'feedback']));

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your review! Our art direction team reviews every submission to continuously improve our AI skills.',
        ]);
    }

    /**
     * Dedicated Skill Detail Page
     */
    public function show($slug)
    {
        $skill = Skill::published()->where('slug', $slug)->with(['categoryRel', 'media'])->firstOrFail();

        Helper::seo()->setEntity($skill);

        // Increment view count quietly for real visitors (skip search/AI crawlers)
        if (!\App\Services\AnalyticsService::isSearchEngineCrawler(request())) {
            $skill->increment('views_count');
        }

        $relatedSkills = Skill::published()
            ->where('id', '!=', $skill->id)
            ->where('category', $skill->category)
            ->with(['categoryRel', 'media'])
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [(int) ($skill->category_id ?? 0)])
            ->orderByDesc('is_featured')
            ->orderByDesc('downloads_count')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $canDownload = auth()->check() ? auth()->user()->canDownloadSkills() : false;
        $isIndia = Helper::isIndia();
        $curr = Helper::currentCurrency();

        $topicClusterLinks = \Illuminate\Support\Facades\Cache::remember(
            'skill_topic_links_' . $skill->id,
            900,
            function () use ($skill) {
                $terms = array_values(array_unique(array_filter(array_merge(
                    $skill->tags_array,
                    $skill->categoryRel ? [$skill->categoryRel->name] : [],
                    array_filter(explode(' ', preg_replace('/[^a-z0-9\s]/i', ' ', $skill->title)), fn($w) => mb_strlen($w) >= 4)
                ))));
                $terms = array_slice($terms, 0, 6);

                $promptLinks = collect();
                if (class_exists(\App\Models\PromptCollection::class)) {
                    $pQuery = \App\Models\PromptCollection::where('status', 'active')
                        ->whereNotNull('slug')
                        ->where('slug', '!=', '')
                        ->whereHas('activePrompts');

                    if (!empty($terms)) {
                        $pQuery->where(function ($q) use ($terms) {
                            foreach ($terms as $t) {
                                $q->orWhere('title', 'like', "%{$t}%")
                                  ->orWhere('slug', 'like', "%{$t}%");
                            }
                        });
                    }

                    $promptLinks = $pQuery->orderByDesc('is_featured')->orderByDesc('id')->take(3)->get(['id', 'title', 'slug']);
                    if ($promptLinks->isEmpty()) {
                        $promptLinks = \App\Models\PromptCollection::where('status', 'active')
                            ->whereNotNull('slug')->where('slug', '!=', '')
                            ->whereHas('activePrompts')
                            ->orderByDesc('is_featured')->orderByDesc('id')->take(3)->get(['id', 'title', 'slug']);
                    }
                }

                $guideLinks = collect();
                if (class_exists(\App\Models\SeoLandingPage::class)) {
                    $gQuery = \App\Models\SeoLandingPage::published()
                        ->where(function ($q) {
                            $q->whereNull('robots')->orWhere('robots', 'not like', '%noindex%');
                        });

                    if (!empty($terms)) {
                        $gQuery->where(function ($q) use ($terms) {
                            foreach ($terms as $t) {
                                $q->orWhere('title', 'like', "%{$t}%")
                                  ->orWhere('primary_keyword', 'like', "%{$t}%");
                            }
                        });
                    }

                    $guideLinks = $gQuery->orderByDesc('id')->take(3)->get(['id', 'title', 'slug', 'route_prefix', 'page_type']);
                }

                return [
                    'prompts' => $promptLinks->map(fn($p) => [
                        'title' => $p->title,
                        'url' => url('prompts/' . $p->slug),
                        'type' => 'Prompt Collection',
                    ])->values()->all(),
                    'guides' => $guideLinks->map(function ($g) {
                        $path = !empty($g->route_prefix)
                            ? ($g->page_type === 'hub' ? $g->route_prefix : $g->route_prefix . '/' . $g->slug)
                            : 'guides/' . $g->slug;
                        return [
                            'title' => $g->title,
                            'url' => url($path),
                            'type' => 'Workflow Guide',
                        ];
                    })->values()->all(),
                ];
            }
        );

        return view('default.skills.show', compact(
            'skill',
            'relatedSkills',
            'canDownload',
            'isIndia',
            'curr',
            'topicClusterLinks'
        ));
    }

    /**
     * Quick View Modal Content
     */
    public function quickView($id)
    {
        $skill = Skill::published()->with(['categoryRel', 'media'])->findOrFail($id);
        $canDownload = auth()->check() ? auth()->user()->canDownloadSkills() : false;
        $isIndia = Helper::isIndia();
        $curr = Helper::currentCurrency();

        return view('default.skills.partials.quick_view_modal', compact('skill', 'canDownload', 'isIndia', 'curr'));
    }
}
