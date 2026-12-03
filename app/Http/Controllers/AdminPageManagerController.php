<?php

namespace App\Http\Controllers;

use App\Models\SeoLandingPage;
use App\Models\SeoLandingPageSection;
use App\Models\SeoLandingPageItem;
use App\Models\Categories;
use App\Models\Images;
use App\Models\Photoshoot;
use App\Models\User;
use App\Models\UrlRedirect;
use App\Models\RolesAndPermissions;
use App\Services\GeminiPromptGeneratorService;
use App\Services\PageJsonService;
use App\Services\VerticalSectionPresetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Image;
use Purify;

class AdminPageManagerController extends Controller
{
    /**
     * Check permission helper.
     */
    protected function checkPermission()
    {
        $user = auth()->user();
        if (!$user->hasPermission('page_manager') && !$user->hasPermission('seo_pages') && !$user->hasPermission('full_access')) {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Display a master listing of all managed pages.
     */
    public function index(Request $request)
    {
        $this->checkPermission();

        $query = SeoLandingPage::with(['category', 'user'])
            ->withCount(['sections', 'items'])
            ->whereNotNull('route_prefix')
            ->where('route_prefix', '!=', '');

        // Filter by vertical prefix
        if ($request->filled('vertical') && $request->vertical !== 'all') {
            $query->where('route_prefix', $request->vertical);
        }

        // Filter by page type
        if ($request->filled('type')) {
            $query->where('page_type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by keyword
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'LIKE', "%{$q}%")
                    ->orWhere('slug', 'LIKE', "%{$q}%")
                    ->orWhere('primary_keyword', 'LIKE', "%{$q}%")
                    ->orWhere('internal_name', 'LIKE', "%{$q}%");
            });
        }

        $pages = $query->orderBy('id', 'desc')->paginate(20);

        // Counts per vertical tab (strictly for the 6 vertical CMS silos)
        $counts = [
            'all' => SeoLandingPage::whereNotNull('route_prefix')->where('route_prefix', '!=', '')->count(),
            'use-case' => SeoLandingPage::where('route_prefix', 'use-case')->count(),
            'industry' => SeoLandingPage::where('route_prefix', 'industry')->count(),
            'product' => SeoLandingPage::where('route_prefix', 'product')->count(),
            'garment' => SeoLandingPage::where('route_prefix', 'garment')->count(),
            'marketplace' => SeoLandingPage::where('route_prefix', 'marketplace')->count(),
            'platform-ai-ads' => SeoLandingPage::where('route_prefix', 'platform-ai-ads')->count(),
        ];

        return view('admin.page-manager.index', compact('pages', 'counts'));
    }

    /**
     * Show form to create a new page.
     */
    public function create(VerticalSectionPresetService $presetService)
    {
        $this->checkPermission();

        $categories = Categories::where('mode', 'on')->orderBy('name')->get();
        $authors = $this->getSuperAdminAuthors();
        $verticalPresets = $presetService->getPresetSummaryForUi();

        return view('admin.page-manager.create', compact('categories', 'authors', 'verticalPresets'));
    }

    /**
     * Return dynamic preset and schema context for the selected vertical, page type, and search intent.
     */
    public function getPresetContext(
        Request $request,
        VerticalSectionPresetService $presetService,
        GeminiPromptGeneratorService $geminiService
    ) {
        $this->checkPermission();

        $verticalKeys = implode(',', $presetService->getVerticalKeys());
        $request->validate([
            'route_prefix' => 'required|string|in:' . $verticalKeys,
            'page_type' => 'required|string|in:solution,hub',
            'search_intent' => 'required|string|in:informational,commercial,transactional',
        ]);

        $context = $geminiService->buildContext(
            $request->input('route_prefix'),
            $request->input('page_type'),
            $request->input('search_intent')
        );

        return response()->json([
            'success' => true,
            'context' => $context,
        ]);
    }

    /**
     * Generate a configuration-aware Google Gemini system prompt for page creation.
     */
    public function generateGeminiPrompt(
        Request $request,
        VerticalSectionPresetService $presetService,
        GeminiPromptGeneratorService $geminiService
    ) {
        $this->checkPermission();

        $verticalKeys = implode(',', $presetService->getVerticalKeys());
        $validated = $request->validate([
            'route_prefix' => 'required|string|in:' . $verticalKeys,
            'page_type' => 'required|string|in:solution,hub',
            'search_intent' => 'required|string|in:informational,commercial,transactional',
            'topic_title' => 'required|string|max:255',
            'short_description' => 'required|string|max:2000',
            'reference_urls' => 'nullable|array|max:10',
            'reference_urls.*' => 'nullable|url|max:500',
            'additional_instructions' => 'nullable|string|max:3000',
        ]);

        $result = $geminiService->generatePrompt([
            'route_prefix' => $validated['route_prefix'],
            'page_type' => $validated['page_type'],
            'search_intent' => $validated['search_intent'],
            'topic_title' => $validated['topic_title'],
            'short_description' => $validated['short_description'],
            'reference_urls' => $validated['reference_urls'] ?? [],
            'additional_instructions' => $validated['additional_instructions'] ?? '',
        ]);

        return response()->json([
            'success' => true,
            'prompt' => $result['prompt'],
            'context' => $result['context'],
        ]);
    }

    /**
     * Store a newly created page.
     */
    public function store(Request $request, VerticalSectionPresetService $presetService)
    {
        $this->checkPermission();

        $request->validate([
            'title' => 'required|string|max:255',
            'internal_name' => 'nullable|string|max:255',
            'route_prefix' => 'required|string|in:use-case,industry,product,garment,marketplace,platform-ai-ads',
            'page_type' => 'required|string|in:solution,hub',
            'slug' => 'nullable|string|max:255',
            'user_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'icon' => 'nullable|string|max:100',
            'header_badge' => 'nullable|string|max:100',
            'header_cta_text' => 'nullable|string|max:100',
            'header_cta_url' => 'nullable|string|max:255',
            'header_cta_subtext' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string|max:1000',
            'primary_keyword' => 'nullable|string|max:150',
            'secondary_keywords' => 'nullable|string|max:1000',
            'search_intent' => 'required|in:informational,commercial,transactional',
            'status' => 'required|in:published,draft,scheduled,archived',
            'published_at' => 'nullable|date',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'before_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'after_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'before_label' => 'nullable|string|max:100',
            'after_label' => 'nullable|string|max:100',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:1000',
            'canonical_url' => 'nullable|url|max:500',
            'robots' => 'nullable|string|max:50',
            'schema_type' => 'nullable|string|max:50',
        ]);

        $slug = !empty($request->slug) ? Str::slug($request->slug) : Str::slug($request->title);
        $prefix = $request->route_prefix ?: null;

        // Ensure slug uniqueness within this route_prefix
        $originalSlug = $slug;
        $counter = 1;
        while (SeoLandingPage::where('route_prefix', $prefix)->where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $page = new SeoLandingPage();
        $page->user_id = $request->user_id;
        $page->category_id = $request->category_id ?: null;
        $page->page_type = $request->page_type;
        $page->route_prefix = $prefix;
        $page->icon = $request->icon ?: null;
        $page->header_badge = $request->header_badge ?: null;
        $page->header_cta_text = $request->header_cta_text ?: 'Get Started Free';
        $page->header_cta_url = $request->header_cta_url ?: url('register');
        $page->header_cta_subtext = $request->header_cta_subtext ?: 'No credit card required • Instant export';
        $page->internal_name = $request->internal_name ?: $request->title;
        $page->title = $request->title;
        $page->slug = $slug;
        $page->preview_token = Str::random(32);
        $page->excerpt = $request->excerpt;
        $page->target_audience = $request->target_audience;
        $page->primary_keyword = $request->primary_keyword;
        $page->secondary_keywords = $request->secondary_keywords;
        $page->search_intent = $request->search_intent;
        $page->status = $request->status;
        $page->published_at = ($request->status === 'published' && empty($request->published_at)) ? now() : $request->published_at;
        $page->meta_title = $request->meta_title ?: $request->title . ' - ImagineBuddy';
        $page->meta_description = $request->meta_description ?: ($request->excerpt ?: Str::limit($request->title, 150));
        $page->meta_keywords = $request->meta_keywords ?: $request->primary_keyword;
        $page->canonical_url = $request->canonical_url;
        $page->robots = $request->robots ?: 'index, follow';
        $page->schema_type = $request->schema_type ?: ($request->page_type === 'solution' ? 'Service' : 'WebPage');
        $page->before_label = $request->before_label ?: 'Raw Snapshot';
        $page->after_label = $request->after_label ?: 'Campaign Ready';

        $destPath = public_path('uploads/guides');
        if (!File::exists($destPath)) {
            File::makeDirectory($destPath, 0755, true);
        }

        // Handle before_image upload
        if ($request->hasFile('before_image')) {
            $image = $request->file('before_image');
            $filename = 'before_' . time() . '_' . Str::random(8) . '.' . $image->getClientOriginalExtension();
            $image->move($destPath, $filename);
            $page->before_image = $filename;
        }

        // Handle after_image / featured_image upload
        $afterFile = $request->file('after_image') ?: $request->file('featured_image');
        if ($afterFile) {
            $filename = 'page_' . time() . '_' . Str::random(8) . '.' . $afterFile->getClientOriginalExtension();
            $afterFile->move($destPath, $filename);
            $page->after_image = $filename;
            $page->featured_image = $filename;
            $page->og_image = $filename;
        }

        $page->save();

        // Seed vertical-specific preset sections
        $presetService->seedSectionsForPage($page, 'replace');

        // Attach any prompts selected during page creation
        if ($request->has('attached_prompts') && is_array($request->attached_prompts)) {
            $sortOrder = 1;
            $seenIds = [];
            foreach ($request->attached_prompts as $promptInput) {
                $promptId = is_array($promptInput) ? ($promptInput['id'] ?? null) : $promptInput;
                $promptId = is_numeric($promptId) ? (int) $promptId : null;
                if (!$promptId || in_array($promptId, $seenIds, true)) {
                    continue;
                }
                if (!Images::where('id', $promptId)->exists()) {
                    continue;
                }
                $seenIds[] = $promptId;
                SeoLandingPageItem::create([
                    'landing_page_id' => $page->id,
                    'item_type' => 'prompt',
                    'item_id' => $promptId,
                    'custom_badge' => is_array($promptInput) ? ($promptInput['custom_badge'] ?? null) : null,
                    'sort_order' => $sortOrder++,
                    'is_active' => true,
                ]);
            }
        }

        return redirect('panel/admin/page-manager/edit/' . $page->id . '#tab-sections')
            ->with('success_message', 'Page created successfully with ' . ucwords(str_replace('-', ' ', $page->route_prefix)) . ' section preset!');
    }

    /**
     * Show edit form with 4-tab manager.
     */
    public function edit($id, VerticalSectionPresetService $presetService)
    {
        $this->checkPermission();

        $page = SeoLandingPage::with([
            'sections' => function ($q) {
                $q->orderBy('sort_order', 'asc');
            },
            'items.prompt.stock',
            'items.photoshoot'
        ])->findOrFail($id);

        $categories = Categories::where('mode', 'on')->orderBy('name')->get();
        $authors = $this->getSuperAdminAuthors();
        $verticalPresets = $presetService->getPresetSummaryForUi();
        $groupedSectionLibrary = $presetService->getGroupedSectionLibrary();

        return view('admin.page-manager.edit', compact('page', 'categories', 'authors', 'verticalPresets', 'groupedSectionLibrary'));
    }

    /**
     * Explicitly apply a vertical's preset sections to an existing page (opt-in only).
     */
    public function applyPreset(Request $request, $id, VerticalSectionPresetService $presetService)
    {
        $this->checkPermission();

        $page = SeoLandingPage::findOrFail($id);

        $request->validate([
            'mode' => 'required|in:append,replace',
            'vertical' => 'nullable|string|in:' . implode(',', $presetService->getVerticalKeys()),
        ]);

        if ($request->filled('vertical') && $request->vertical !== $page->route_prefix) {
            // Temporarily use requested vertical for seeding without mutating saved route_prefix unless saved via General tab
            $tempPage = clone $page;
            $tempPage->route_prefix = $request->vertical;
            $count = $presetService->seedSectionsForPage($tempPage, $request->mode);
            $verticalLabel = ucwords(str_replace('-', ' ', $request->vertical));
        } else {
            $count = $presetService->seedSectionsForPage($page, $request->mode);
            $verticalLabel = ucwords(str_replace('-', ' ', $page->route_prefix ?: 'use-case'));
        }

        $actionLabel = $request->mode === 'replace' ? 'Replaced sections with' : 'Appended missing sections from';

        return redirect('panel/admin/page-manager/edit/' . $page->id . '#tab-sections')
            ->with('success_message', "{$actionLabel} the {$verticalLabel} preset ({$count} sections added).");
    }

    /**
     * Export page and its sections as JSON compatible with importJson.
     */
    public function exportJson(Request $request, $id, PageJsonService $jsonService)
    {
        $this->checkPermission();

        $page = SeoLandingPage::findOrFail($id);
        $payload = $jsonService->export($page);

        if ($request->boolean('raw')) {
            return response()->json($payload, 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        }

        $filename = ($page->route_prefix ?: 'page') . '-' . ($page->slug ?: $page->id) . '.json';

        return response(
            json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            200,
            [
                'Content-Type' => 'application/json',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]
        );
    }

    /**
     * Update page details with automated 301 redirect protection and granular field preservation.
     */
    public function update(Request $request, $id)
    {
        $this->checkPermission();

        $page = SeoLandingPage::findOrFail($id);

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'internal_name' => 'nullable|string|max:255',
            'route_prefix' => 'sometimes|required|string|in:use-case,industry,product,garment,marketplace,platform-ai-ads',
            'page_type' => 'sometimes|required|string|in:solution,hub',
            'slug' => 'sometimes|required|string|max:255',
            'user_id' => 'sometimes|required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'icon' => 'nullable|string|max:100',
            'header_badge' => 'nullable|string|max:100',
            'header_cta_text' => 'nullable|string|max:100',
            'header_cta_url' => 'nullable|string|max:255',
            'header_cta_subtext' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string|max:1000',
            'target_audience' => 'nullable|string|max:255',
            'primary_keyword' => 'nullable|string|max:150',
            'secondary_keywords' => 'nullable|string|max:1000',
            'search_intent' => 'sometimes|required|in:informational,commercial,transactional',
            'status' => 'sometimes|required|in:published,draft,scheduled,archived',
            'published_at' => 'nullable|date',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'before_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'after_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'before_label' => 'nullable|string|max:100',
            'after_label' => 'nullable|string|max:100',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:1000',
            'canonical_url' => 'nullable|url|max:500',
            'robots' => 'nullable|string|max:50',
            'schema_type' => 'nullable|string|max:50',
        ]);

        // 1. Slug & Route Prefix (with automated 301 redirect protection)
        if ($request->exists('slug') || $request->exists('route_prefix')) {
            $newSlug = $request->exists('slug') ? Str::slug($request->slug) : $page->slug;
            $oldPrefix = $page->route_prefix;
            $newPrefix = $request->exists('route_prefix') ? ($request->route_prefix ?: null) : $oldPrefix;

            // Check if slug changed on a published page -> register automatic 301 redirect!
            if ($page->status === 'published' && ($page->slug !== $newSlug || $oldPrefix !== $newPrefix)) {
                $oldUrl = ($oldPrefix ? $oldPrefix . '/' : 'guides/') . $page->slug;
                $newUrl = ($newPrefix ? $newPrefix . '/' : 'guides/') . $newSlug;

                if (class_exists(UrlRedirect::class) && $oldUrl !== $newUrl) {
                    UrlRedirect::updateOrCreate(
                        ['source_url' => '/' . ltrim($oldUrl, '/')],
                        [
                            'destination_url' => '/' . ltrim($newUrl, '/'),
                            'redirect_type' => 301,
                            'status' => true,
                            'notes' => 'Auto-generated by Page Manager upon slug update.'
                        ]
                    );
                }
            }

            if ($request->exists('slug')) {
                $page->slug = $newSlug;
            }
            if ($request->exists('route_prefix')) {
                $page->route_prefix = $newPrefix;
            }
        }

        // 2. Core Identity & Author
        if ($request->exists('title')) {
            $page->title = $request->title;
            if ($request->exists('internal_name')) {
                $page->internal_name = $request->internal_name ?: $request->title;
            } elseif (empty($page->internal_name)) {
                $page->internal_name = $request->title;
            }
        } elseif ($request->exists('internal_name')) {
            $page->internal_name = $request->internal_name;
        }

        if ($request->exists('user_id')) {
            $page->user_id = $request->user_id;
        }
        if ($request->exists('category_id')) {
            $page->category_id = $request->category_id ?: null;
        }
        if ($request->exists('page_type')) {
            $page->page_type = $request->page_type;
        }

        // 3. Header & Badges
        if ($request->exists('icon')) {
            $page->icon = $request->icon ?: null;
        }
        if ($request->exists('header_badge')) {
            $page->header_badge = $request->header_badge ?: null;
        }
        if ($request->exists('header_cta_text')) {
            $page->header_cta_text = $request->header_cta_text ?: 'Get Started Free';
        }
        if ($request->exists('header_cta_url')) {
            $page->header_cta_url = $request->header_cta_url ?: url('register');
        }
        if ($request->exists('header_cta_subtext')) {
            $page->header_cta_subtext = $request->header_cta_subtext ?: 'No credit card required';
        }

        // 4. Content & Audience
        if ($request->exists('excerpt')) {
            $page->excerpt = $request->excerpt;
        }
        if ($request->exists('target_audience')) {
            $page->target_audience = $request->target_audience;
        }

        // 5. Publishing Status & Search Intent
        if ($request->exists('search_intent')) {
            $page->search_intent = $request->search_intent;
        }
        if ($request->exists('status')) {
            $page->status = $request->status;
            if ($request->exists('published_at')) {
                $page->published_at = ($request->status === 'published' && empty($request->published_at)) ? ($page->published_at ?: now()) : $request->published_at;
            } elseif ($request->status === 'published' && empty($page->published_at)) {
                $page->published_at = now();
            }
        } elseif ($request->exists('published_at')) {
            $page->published_at = $request->published_at;
        }

        // 6. Before / After Labels
        if ($request->exists('before_label')) {
            $page->before_label = $request->before_label ?: 'Raw Snapshot';
        }
        if ($request->exists('after_label')) {
            $page->after_label = $request->after_label ?: 'Campaign Ready';
        }

        // 7. SEO & Social Meta
        if ($request->exists('meta_title')) {
            $page->meta_title = $request->meta_title;
        }
        if ($request->exists('meta_description')) {
            $page->meta_description = $request->meta_description;
        }
        if ($request->exists('meta_keywords')) {
            $page->meta_keywords = $request->meta_keywords;
        }
        if ($request->exists('primary_keyword')) {
            $page->primary_keyword = $request->primary_keyword;
        }
        if ($request->exists('secondary_keywords')) {
            $page->secondary_keywords = $request->secondary_keywords;
        }
        if ($request->exists('canonical_url')) {
            $page->canonical_url = $request->canonical_url;
        }
        if ($request->exists('robots')) {
            $page->robots = $request->robots ?: 'index, follow';
        }
        if ($request->exists('schema_type')) {
            $page->schema_type = $request->schema_type;
        }

        // 8. Media Handling
        $destPath = public_path('uploads/guides');
        if (!File::exists($destPath)) {
            File::makeDirectory($destPath, 0755, true);
        }

        // Handle before_image removal or upload
        if ($request->boolean('remove_before_image')) {
            if (!empty($page->before_image)) {
                $oldPath = public_path('uploads/guides/' . $page->before_image);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }
            $page->before_image = null;
        } elseif ($request->hasFile('before_image')) {
            if (!empty($page->before_image)) {
                $oldPath = public_path('uploads/guides/' . $page->before_image);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }
            $image = $request->file('before_image');
            $filename = 'before_' . time() . '_' . Str::random(8) . '.' . $image->getClientOriginalExtension();
            $image->move($destPath, $filename);
            $page->before_image = $filename;
        }

        // Handle after_image / featured_image removal or upload
        if ($request->boolean('remove_after_image') || $request->boolean('remove_featured_image')) {
            $existing = $page->after_image ?: $page->featured_image;
            if (!empty($existing)) {
                $oldPath = public_path('uploads/guides/' . $existing);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }
            $page->after_image = null;
            $page->featured_image = null;
            $page->og_image = null;
        } elseif ($request->hasFile('after_image') || $request->hasFile('featured_image')) {
            $afterFile = $request->file('after_image') ?: $request->file('featured_image');
            if ($afterFile) {
                $existing = $page->after_image ?: $page->featured_image;
                if (!empty($existing)) {
                    $oldPath = public_path('uploads/guides/' . $existing);
                    if (File::exists($oldPath)) {
                        File::delete($oldPath);
                    }
                }
                $filename = 'page_' . time() . '_' . Str::random(8) . '.' . $afterFile->getClientOriginalExtension();
                $afterFile->move($destPath, $filename);
                $page->after_image = $filename;
                $page->featured_image = $filename;
                $page->og_image = $filename;
            }
        }

        $page->save();

        $activeTab = $request->input('active_tab');
        $redirectUrl = url('panel/admin/page-manager/edit/' . $page->id);
        if ($activeTab) {
            $redirectUrl .= '#' . ltrim($activeTab, '#');
        }

        return redirect($redirectUrl)->with('success_message', 'Page settings updated successfully.');
    }

    /**
     * Delete page and its relations.
     */
    public function destroy($id)
    {
        $this->checkPermission();

        $page = SeoLandingPage::findOrFail($id);
        $page->delete();

        return redirect('panel/admin/page-manager')->with('success_message', 'Page deleted successfully.');
    }

    /**
     * Save / update a section.
     */
    public function saveSection(Request $request, $pageId)
    {
        $this->checkPermission();

        $request->validate([
            'section_id' => 'nullable|exists:seo_landing_page_sections,id',
            'type' => 'required|string|max:50',
            'badge' => 'nullable|string|max:100',
            'heading' => 'nullable|string|max:255',
            'subheading' => 'nullable|string',
            'content' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $section = $request->filled('section_id')
            ? SeoLandingPageSection::where('landing_page_id', $pageId)->findOrFail($request->section_id)
            : new SeoLandingPageSection();

        $section->landing_page_id = $pageId;
        $section->type = $request->type;
        $section->badge = $request->badge;
        $section->heading = $request->heading;
        $section->subheading = $request->subheading;
        $section->content = $request->content ? Purify::clean($request->content) : null;
        $section->sort_order = $request->sort_order ?? ($section->sort_order ?? 0);
        $section->is_active = $request->has('is_active') ? (bool)$request->is_active : true;

        // Structured settings handling (cards, faqs, specs, stats)
        $settings = $section->settings ?? [];
        if ($request->filled('settings_json')) {
            $rawJson = trim($request->settings_json);

            // Strip UTF-8 BOM if present
            if (substr($rawJson, 0, 3) === "\xEF\xBB\xBF") {
                $rawJson = substr($rawJson, 3);
            }

            // Normalize curly / smart quotes to standard ASCII quotes
            $normalizedJson = str_replace(
                ["\u{201C}", "\u{201D}", "\u{2018}", "\u{2019}", '“', '”', '‘', '’'],
                ['"', '"', "'", "'", '"', '"', "'", "'"],
                $rawJson
            );

            // Strip trailing commas before closing braces/brackets
            $cleanedJson = preg_replace('/,\s*([\]}])/m', '$1', $normalizedJson);

            $decoded = json_decode($cleanedJson, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $settings = $decoded;
            } else {
                $decodedRaw = json_decode($rawJson, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decodedRaw)) {
                    $settings = $decodedRaw;
                } else {
                    return redirect()->back()
                        ->withErrors(['settings_json' => 'Invalid JSON in Structured JSON Data: ' . json_last_error_msg()])
                        ->withInput()
                        ->with('error_message', 'Could not save section: The Structured JSON Data contains syntax errors (' . json_last_error_msg() . '). Please verify and try again.');
                }
            }

            // Auto-wrap bare lists into proper structured root keys if user pasted a raw array of items
            if (is_array($settings) && array_is_list($settings) && !empty($settings)) {
                if (in_array($section->type, ['prompt_grid', 'problem_solution', 'role_grid', 'alternating_rows'])) {
                    $settings = ['cards' => $settings];
                } elseif ($section->type === 'faq_accordion') {
                    $settings = ['faqs' => $settings];
                } elseif ($section->type === 'metrics_counter') {
                    $settings = ['stats' => $settings];
                } elseif ($section->type === 'specs_table') {
                    $settings = ['specs' => $settings];
                } else {
                    $settings = ['cards' => $settings];
                }
            }
        } elseif ($request->has('settings_json') && trim($request->settings_json) === '') {
            $settings = [];
        }

        // Support direct card form inputs if provided (merges with settings['cards'] to preserve any other properties)
        if ($request->has('cards') && is_array($request->cards)) {
            if (!isset($settings['cards']) || !is_array($settings['cards'])) {
                $settings['cards'] = [];
            }
            foreach ($request->cards as $idx => $cardInput) {
                if (!isset($settings['cards'][$idx])) {
                    $settings['cards'][$idx] = [];
                }
                foreach ($cardInput as $key => $val) {
                    $settings['cards'][$idx][$key] = $val;
                }
            }
        }

        // Handle step / card images for alternating_rows, prompt_grid, and card sections
        if (isset($settings['cards']) && is_array($settings['cards'])) {
            $destPath = public_path('uploads/guides');
            if (!File::exists($destPath)) {
                File::makeDirectory($destPath, 0755, true);
            }

            // Remove card image if requested
            if ($request->has('remove_card_image')) {
                foreach ($request->remove_card_image as $idx => $val) {
                    if (isset($settings['cards'][$idx])) {
                        $settings['cards'][$idx]['image'] = null;
                    }
                }
            }

            // Upload card image file (new file upload takes priority)
            if ($request->hasFile('card_images')) {
                foreach ($request->file('card_images') as $idx => $file) {
                    if ($file && $file->isValid() && isset($settings['cards'][$idx])) {
                        $filename = 'step_' . ($section->id ?: 'new') . '_' . $idx . '_' . time() . '.' . $file->getClientOriginalExtension();
                        $file->move($destPath, $filename);
                        $settings['cards'][$idx]['image'] = asset('public/uploads/guides/' . $filename);
                    }
                }
            }

            // Direct URL input: Only set if user changed the input or if JSON card had no image
            if ($request->has('card_image_urls') && is_array($request->card_image_urls)) {
                $origUrls = $request->input('card_image_urls_orig', []);
                foreach ($request->card_image_urls as $idx => $url) {
                    $url = trim($url);
                    if (isset($settings['cards'][$idx])) {
                        $origUrl = isset($origUrls[$idx]) ? trim($origUrls[$idx]) : null;
                        if ($origUrl !== null && $url !== $origUrl) {
                            // User intentionally changed the URL input in the form
                            $settings['cards'][$idx]['image'] = $url;
                        } elseif (!empty($url) && empty($settings['cards'][$idx]['image'])) {
                            // Default to form URL if JSON card image was empty
                            $settings['cards'][$idx]['image'] = $url;
                        }
                    }
                }
            }
        }

        // Normalize metrics counter if applicable
        if ($section->type === 'metrics_counter' && !empty($settings['stats']) && is_array($settings['stats'])) {
            foreach ($settings['stats'] as &$st) {
                $num = $st['number'] ?? ($st['value'] ?? '10x');
                $st['number'] = $num;
                $st['value'] = $num;
            }
        }

        $section->settings = $settings;
        $section->save();

        // Clear cache
        \Illuminate\Support\Facades\Cache::forget('footer_cms_navigation');
        if (class_exists(\App\Http\Controllers\SitemapController::class)) {
            \App\Http\Controllers\SitemapController::clearCache();
        }

        return redirect()->back()->with('success_message', 'Section saved successfully.');
    }

    /**
     * Delete a section.
     */
    public function deleteSection($pageId, $sectionId)
    {
        $this->checkPermission();

        $section = SeoLandingPageSection::where('landing_page_id', $pageId)->findOrFail($sectionId);
        $section->delete();

        return redirect()->back()->with('success_message', 'Section removed successfully.');
    }

    /**
     * Reorder sections via Ajax.
     */
    public function reorderSections(Request $request, $pageId)
    {
        $this->checkPermission();

        $order = $request->input('order', []);
        if (is_array($order)) {
            foreach ($order as $sort => $id) {
                SeoLandingPageSection::where('landing_page_id', $pageId)
                    ->where('id', $id)
                    ->update(['sort_order' => $sort + 1]);
            }
        }

        return response()->json(['success' => true]);
    }

    /**
     * Attach prompt or photoshoot item.
     */
    public function attachItem(Request $request, $pageId)
    {
        $this->checkPermission();

        $request->validate([
            'item_type' => 'required|in:prompt,photoshoot',
            'item_id' => 'required|integer',
            'custom_badge' => 'nullable|string|max:100',
        ]);

        $exists = SeoLandingPageItem::where('landing_page_id', $pageId)
            ->where('item_type', $request->item_type)
            ->where('item_id', $request->item_id)
            ->exists();

        if ($exists) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'This item is already attached to this page.'], 422);
            }
            return redirect()->back()->withErrors(['item_id' => 'This item is already attached to this page.']);
        }

        $item = SeoLandingPageItem::create([
            'landing_page_id' => $pageId,
            'item_type' => $request->item_type,
            'item_id' => $request->item_id,
            'custom_badge' => $request->custom_badge,
            'sort_order' => (SeoLandingPageItem::where('landing_page_id', $pageId)->max('sort_order') ?? 0) + 1,
            'is_active' => true,
        ]);

        if ($request->expectsJson()) {
            $item->load('prompt.stock');
            $previewUrl = $item->preview_image_url ?: ($item->prompt ? $item->prompt->preview_url : null);
            $count = SeoLandingPageItem::where('landing_page_id', $pageId)->where('item_type', 'prompt')->count();

            return response()->json([
                'success' => true,
                'message' => 'Prompt attached successfully.',
                'count' => $count,
                'item' => [
                    'id' => $item->id,
                    'item_id' => $item->item_id,
                    'title' => $item->prompt->title ?? ('Prompt #' . $item->item_id),
                    'custom_badge' => $item->custom_badge,
                    'preview_url' => $previewUrl,
                    'detach_url' => url('panel/admin/page-manager/' . $pageId . '/items/detach/' . $item->id),
                ],
            ]);
        }

        return redirect()->back()->with('success_message', 'Item attached successfully.');
    }

    /**
     * Detach item.
     */
    public function detachItem(Request $request, $pageId, $itemId)
    {
        $this->checkPermission();

        $item = SeoLandingPageItem::where('landing_page_id', $pageId)->where('id', $itemId)->first();
        $detachedPromptId = $item?->item_id;
        if ($item) {
            $item->delete();
        }

        if ($request->expectsJson()) {
            $count = SeoLandingPageItem::where('landing_page_id', $pageId)->where('item_type', 'prompt')->count();
            return response()->json([
                'success' => true,
                'message' => 'Item detached successfully.',
                'item_id' => $detachedPromptId,
                'count' => $count,
            ]);
        }

        return redirect()->back()->with('success_message', 'Item detached successfully.');
    }

    /**
     * Ajax search prompts by optional category_id and query across title, id, description, and prompt content.
     */
    public function searchPrompts(Request $request)
    {
        $this->checkPermission();

        $q = trim((string) $request->input('q', ''));
        $categoryId = $request->input('category_id');

        $query = Images::with('category:id,name')
            ->where('status', 'active');

        if (!empty($categoryId) && is_numeric($categoryId)) {
            $query->where('categories_id', (int) $categoryId);
        }

        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(function ($sub) use ($q, $like) {
                $sub->where('title', 'LIKE', $like)
                    ->orWhere('description', 'LIKE', $like)
                    ->orWhere('prompt', 'LIKE', $like)
                    ->orWhereRaw('CAST(id AS CHAR) LIKE ?', [$like]);
                if (is_numeric($q)) {
                    $sub->orWhere('id', (int) $q);
                }
            });
            if (is_numeric($q)) {
                $query->orderByRaw('CASE WHEN id = ? THEN 0 ELSE 1 END', [(int) $q]);
            }
        }

        $results = $query->orderBy('id', 'desc')
            ->limit(50)
            ->get(['id', 'title', 'description', 'prompt', 'categories_id', 'thumbnail', 'preview'])
            ->map(function ($img) {
                return [
                    'id' => $img->id,
                    'title' => $img->title ?: ('Prompt #' . $img->id),
                    'description' => $img->description,
                    'prompt' => $img->prompt,
                    'categories_id' => $img->categories_id,
                    'category_name' => $img->category?->name,
                    'thumbnail' => $img->thumbnail,
                    'preview' => $img->preview,
                ];
            });

        return response()->json($results);
    }

    /**
     * Retrieve Super Admin authors for dropdown.
     */
    protected function getSuperAdminAuthors()
    {
        $superAdminRoleIds = RolesAndPermissions::where('permissions', 'full_access')->pluck('id');
        $authors = User::whereIn('role', $superAdminRoleIds)->orderBy('name')->get();

        if ($authors->isEmpty()) {
            $authors = User::where('id', 1)->get();
        }

        return $authors;
    }
}
