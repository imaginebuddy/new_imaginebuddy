<?php

namespace App\Http\Controllers;

use App\Models\SeoLandingPage;
use App\Models\SeoLandingPageSection;
use App\Models\SeoLandingPageItem;
use App\Models\Categories;
use App\Models\Images;
use App\Models\Photoshoot;
use App\Models\User;
use App\Models\RolesAndPermissions;
use App\Models\UrlRedirect;
use App\Services\PageJsonService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Image;
use Purify;

class AdminSeoLandingPageController extends Controller
{
    /**
     * Display a listing of SEO landing pages.
     */
    public function index(Request $request)
    {
        if (!auth()->user()->hasPermission('seo_pages') && !auth()->user()->hasPermission('full_access')) {
            return view('admin.unauthorized');
        }

        $query = SeoLandingPage::with(['category', 'user'])->withCount(['sections', 'items']);

        // Search by keyword
        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', '%' . $search . '%')
                  ->orWhere('internal_name', 'LIKE', '%' . $search . '%')
                  ->orWhere('slug', 'LIKE', '%' . $search . '%')
                  ->orWhere('primary_keyword', 'LIKE', '%' . $search . '%');
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->orderBy('id', 'desc')->paginate(15);
        $categories = Categories::where('mode', 'on')->orderBy('name')->get();

        return view('admin.seo-landing-pages', compact('data', 'categories'));
    }

    /**
     * Show form to create a new landing page.
     */
    public function create()
    {
        if (!auth()->user()->hasPermission('seo_pages') && !auth()->user()->hasPermission('full_access')) {
            return view('admin.unauthorized');
        }

        $categories = Categories::where('mode', 'on')->orderBy('name')->get();
        $authors = $this->getSuperAdminAuthors();

        return view('admin.seo-landing-page-create', compact('categories', 'authors'));
    }

    /**
     * Store a newly created landing page.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->hasPermission('seo_pages') && !auth()->user()->hasPermission('full_access')) {
            return view('admin.unauthorized');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'internal_name' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:seo_landing_pages,slug',
            'category_id' => 'nullable|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'excerpt' => 'nullable|string|max:1000',
            'primary_keyword' => 'nullable|string|max:150',
            'secondary_keywords' => 'nullable|string|max:1000',
            'search_intent' => 'required|in:informational,commercial,transactional',
            'status' => 'required|in:published,draft,scheduled,archived',
            'published_at' => 'nullable|date',
            'scheduled_for' => 'nullable|date',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'featured_image_alt' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:1000',
            'canonical_url' => 'nullable|url|max:500',
            'robots' => 'nullable|string|max:50',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:1000',
            'schema_type' => 'nullable|string|max:50',
        ]);

        $slug = !empty($request->slug) ? Str::slug($request->slug) : Str::slug($request->title);
        $originalSlug = $slug;
        $counter = 1;
        while (SeoLandingPage::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $page = new SeoLandingPage();
        $page->user_id = $request->user_id;
        $page->category_id = $request->category_id ?: null;
        $page->internal_name = $request->internal_name ?: $request->title;
        $page->title = $request->title;
        $page->slug = $slug;
        $page->preview_token = Str::random(64);
        $page->excerpt = $request->excerpt;
        $page->target_audience = $request->target_audience;
        $page->primary_keyword = $request->primary_keyword;
        $page->secondary_keywords = $request->secondary_keywords;
        $page->search_intent = $request->search_intent;
        $page->status = $request->status;

        if ($request->status === 'published') {
            $page->published_at = $request->published_at ? $request->published_at : now();
        } elseif ($request->status === 'scheduled') {
            $page->scheduled_for = $request->scheduled_for;
        }

        // Upload featured image
        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $uploadPath = public_path('uploads/guides');
            if (!File::isDirectory($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true, true);
            }
            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $filename);
            $page->featured_image = $filename;
            $page->featured_image_alt = $request->featured_image_alt ?: $request->title;
        }

        // SEO fields
        $page->meta_title = $request->meta_title;
        $page->meta_description = $request->meta_description;
        $page->meta_keywords = $request->meta_keywords;
        $page->canonical_url = $request->canonical_url;
        $page->robots = $request->robots ?: 'index, follow';
        $page->og_title = $request->og_title ?: $request->title;
        $page->og_description = $request->og_description ?: $request->excerpt;
        $page->schema_type = $request->schema_type ?: 'Article';
        $page->enable_table_of_contents = $request->boolean('enable_table_of_contents', true);
        $page->enable_prompt_copying = $request->boolean('enable_prompt_copying', true);

        $page->save();

        return redirect('panel/admin/seo-pages/edit/' . $page->id)
            ->with('success_message', 'SEO Landing Page created! Now configure sections and prompts.');
    }

    /**
     * Show form to edit landing page, manage sections, and connect prompts.
     */
    public function edit($id)
    {
        if (!auth()->user()->hasPermission('seo_pages') && !auth()->user()->hasPermission('full_access')) {
            return view('admin.unauthorized');
        }

        $page = SeoLandingPage::with(['sections.items.prompt', 'items.prompt', 'items.photoshoot'])->findOrFail($id);
        $categories = Categories::where('mode', 'on')->orderBy('name')->get();
        $authors = $this->getSuperAdminAuthors();

        return view('admin.seo-landing-page-edit', compact('page', 'categories', 'authors'));
    }

    /**
     * Update landing page metadata and handle slug redirection.
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user()->hasPermission('seo_pages') && !auth()->user()->hasPermission('full_access')) {
            return view('admin.unauthorized');
        }

        $page = SeoLandingPage::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'internal_name' => 'nullable|string|max:255',
            'slug' => ['required', 'string', 'max:255', Rule::unique('seo_landing_pages', 'slug')->ignore($page->id)],
            'category_id' => 'nullable|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'excerpt' => 'nullable|string|max:1000',
            'primary_keyword' => 'nullable|string|max:150',
            'secondary_keywords' => 'nullable|string|max:1000',
            'search_intent' => 'required|in:informational,commercial,transactional',
            'status' => 'required|in:published,draft,scheduled,archived',
            'published_at' => 'nullable|date',
            'scheduled_for' => 'nullable|date',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'featured_image_alt' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:1000',
            'canonical_url' => 'nullable|url|max:500',
            'robots' => 'nullable|string|max:50',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:1000',
            'schema_type' => 'nullable|string|max:50',
        ]);

        $oldSlug = $page->slug;
        $newSlug = Str::slug($request->slug);

        // Automatic 301 Redirect creation if slug changed on a published page
        if ($oldSlug !== $newSlug && $page->status === 'published') {
            UrlRedirect::create([
                'source_url' => 'guides/' . $oldSlug,
                'destination_url' => 'guides/' . $newSlug,
                'redirect_type' => 301,
                'status' => true,
                'notes' => 'Auto-generated on SEO landing page slug update: ' . $page->title,
            ]);
        }

        $page->user_id = $request->user_id;
        $page->category_id = $request->category_id ?: null;
        $page->internal_name = $request->internal_name ?: $request->title;
        $page->title = $request->title;
        $page->slug = $newSlug;
        $page->excerpt = $request->excerpt;
        $page->target_audience = $request->target_audience;
        $page->primary_keyword = $request->primary_keyword;
        $page->secondary_keywords = $request->secondary_keywords;
        $page->search_intent = $request->search_intent;
        $page->status = $request->status;

        if ($request->status === 'published') {
            $page->published_at = $request->published_at ? $request->published_at : ($page->published_at ?: now());
        } elseif ($request->status === 'scheduled') {
            $page->scheduled_for = $request->scheduled_for;
        }

        // Upload featured image
        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $uploadPath = public_path('uploads/guides');
            if (!File::isDirectory($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true, true);
            }

            // Remove old file if exists
            if (!empty($page->featured_image) && File::exists($uploadPath . '/' . $page->featured_image)) {
                File::delete($uploadPath . '/' . $page->featured_image);
            }

            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $filename);
            $page->featured_image = $filename;
        }

        if ($request->filled('featured_image_alt')) {
            $page->featured_image_alt = $request->featured_image_alt;
        }

        $page->meta_title = $request->meta_title;
        $page->meta_description = $request->meta_description;
        $page->meta_keywords = $request->meta_keywords;
        $page->canonical_url = $request->canonical_url;
        $page->robots = $request->robots ?: 'index, follow';
        $page->og_title = $request->og_title ?: $request->title;
        $page->og_description = $request->og_description ?: $request->excerpt;
        $page->schema_type = $request->schema_type ?: 'Article';
        $page->enable_table_of_contents = $request->boolean('enable_table_of_contents');
        $page->enable_prompt_copying = $request->boolean('enable_prompt_copying');

        $page->save();

        return redirect()->back()->with('success_message', 'SEO Landing Page updated successfully.');
    }

    /**
     * Delete landing page and its sections/pivots.
     */
    public function destroy($id)
    {
        $user = auth()->user();
        if (!$user->hasPermission('page_manager') && !$user->hasPermission('seo_pages') && !$user->hasPermission('full_access') && $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $page = SeoLandingPage::findOrFail($id);

        if (!empty($page->featured_image)) {
            $file = public_path('uploads/guides/' . $page->featured_image);
            if (File::exists($file)) {
                File::delete($file);
            }
        }

        $page->delete();

        return redirect('panel/admin/seo-pages')->with('success_message', 'Landing Page deleted successfully.');
    }

    /**
     * Store or update a section.
     */
    public function saveSection(Request $request, $pageId)
    {
        $user = auth()->user();
        if (!$user->hasPermission('page_manager') && !$user->hasPermission('seo_pages') && !$user->hasPermission('full_access') && $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $page = SeoLandingPage::findOrFail($pageId);

        $request->validate([
            'type' => 'required|string',
            'heading' => 'nullable|string|max:255',
            'subheading' => 'nullable|string',
            'badge' => 'nullable|string|max:100',
            'content' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $sectionId = $request->input('section_id');
        $section = $sectionId ? SeoLandingPageSection::where('landing_page_id', $page->id)->findOrFail($sectionId) : new SeoLandingPageSection();

        $section->landing_page_id = $page->id;
        $section->type = $request->type;
        $section->badge = $request->badge;
        $section->heading = $request->heading;
        $section->subheading = $request->subheading;
        $section->content = $request->content ? Purify::clean($request->content) : null;
        $section->settings = $request->settings ?: [];
        $section->sort_order = $request->sort_order ?: ($section->sort_order ?? ($page->sections()->count() + 1));
        $section->is_active = $request->boolean('is_active', true);
        $section->save();

        return response()->json([
            'success' => true,
            'message' => 'Section saved successfully',
            'section' => $section
        ]);
    }

    /**
     * Delete a section.
     */
    public function deleteSection($pageId, $sectionId)
    {
        $user = auth()->user();
        if (!$user->hasPermission('page_manager') && !$user->hasPermission('seo_pages') && !$user->hasPermission('full_access') && $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $section = SeoLandingPageSection::where('landing_page_id', $pageId)->findOrFail($sectionId);
        $section->delete();

        return response()->json(['success' => true, 'message' => 'Section deleted']);
    }

    /**
     * Reorder sections.
     */
    public function reorderSections(Request $request, $pageId)
    {
        $user = auth()->user();
        if (!$user->hasPermission('page_manager') && !$user->hasPermission('seo_pages') && !$user->hasPermission('full_access') && $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $orders = $request->input('orders', []);
        foreach ($orders as $index => $sectionId) {
            SeoLandingPageSection::where('landing_page_id', $pageId)
                ->where('id', $sectionId)
                ->update(['sort_order' => $index + 1]);
        }

        return response()->json(['success' => true, 'message' => 'Order saved']);
    }

    /**
     * AJAX search prompts for attachment.
     */
    public function searchPrompts(Request $request)
    {
        if (!auth()->user()->hasPermission('seo_pages') && !auth()->user()->hasPermission('full_access')) {
            return response()->json(['data' => []]);
        }

        $q = trim($request->get('q', ''));
        if (empty($q)) {
            return response()->json(['data' => []]);
        }

        $prompts = Images::select('id', 'title', 'slug', 'thumbnail', 'prompt', 'ai_model', 'item_for_sale')
            ->where(function ($query) use ($q) {
                $query->where('title', 'LIKE', "%{$q}%")
                      ->orWhere('slug', 'LIKE', "%{$q}%")
                      ->orWhere('prompt', 'LIKE', "%{$q}%")
                      ->orWhere('tags', 'LIKE', "%{$q}%");
            })
            ->where('status', 'active')
            ->orderBy('id', 'desc')
            ->take(20)
            ->get();

        $data = $prompts->map(function ($img) {
            return [
                'id' => $img->id,
                'title' => $img->title,
                'slug' => $img->slug,
                'thumbnail' => Storage::url(config('path.thumbnail') . $img->thumbnail),
                'ai_model' => $img->ai_model ?: 'General',
                'prompt_snippet' => Str::limit($img->prompt, 100),
                'tier' => $img->item_for_sale === 'free' ? 'Free' : 'Premium'
            ];
        });

        return response()->json(['data' => $data]);
    }

    /**
     * AJAX search photoshoots for attachment.
     */
    public function searchPhotoshoots(Request $request)
    {
        if (!auth()->user()->hasPermission('seo_pages') && !auth()->user()->hasPermission('full_access')) {
            return response()->json(['data' => []]);
        }

        $q = trim($request->get('q', ''));
        if (empty($q)) {
            return response()->json(['data' => []]);
        }

        $photoshoots = Photoshoot::select('id', 'title', 'slug', 'prompts_count', 'ai_model')
            ->with(['images' => function ($query) {
                $query->select('id', 'photoshoot_id', 'thumbnail')->take(1);
            }])
            ->where(function ($query) use ($q) {
                $query->where('title', 'LIKE', "%{$q}%")
                      ->orWhere('slug', 'LIKE', "%{$q}%")
                      ->orWhere('description', 'LIKE', "%{$q}%");
            })
            ->orderBy('id', 'desc')
            ->take(15)
            ->get();

        $data = $photoshoots->map(function ($ps) {
            $firstImg = $ps->images->first();
            return [
                'id' => $ps->id,
                'title' => $ps->title,
                'slug' => $ps->slug,
                'thumbnail' => $firstImg ? Storage::url(config('path.thumbnail') . $firstImg->thumbnail) : url('public/img', config('settings.logo_light', 'logo.png')),
                'prompts_count' => $ps->prompts_count,
                'ai_model' => $ps->ai_model ?: 'Multi-Model'
            ];
        });

        return response()->json(['data' => $data]);
    }

    /**
     * Attach an item (prompt/photoshoot) to landing page.
     */
    public function attachItem(Request $request, $pageId)
    {
        $user = auth()->user();
        if (!$user->hasPermission('page_manager') && !$user->hasPermission('seo_pages') && !$user->hasPermission('full_access') && $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $page = SeoLandingPage::findOrFail($pageId);

        $request->validate([
            'item_type' => 'required|in:prompt,photoshoot',
            'item_id' => 'required|integer',
            'custom_badge' => 'nullable|string|max:100',
            'custom_title' => 'nullable|string|max:255',
            'custom_notes' => 'nullable|string',
            'section_id' => 'nullable|exists:seo_landing_page_sections,id',
        ]);

        $item = SeoLandingPageItem::updateOrCreate(
            [
                'landing_page_id' => $page->id,
                'item_type' => $request->item_type,
                'item_id' => $request->item_id,
            ],
            [
                'section_id' => $request->section_id ?: null,
                'custom_badge' => $request->custom_badge,
                'custom_title' => $request->custom_title,
                'custom_notes' => $request->custom_notes,
                'sort_order' => $page->items()->count() + 1,
                'is_active' => true,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Item connected to page successfully',
            'item' => $item
        ]);
    }

    /**
     * Detach an item from landing page (safe: master item untouched).
     */
    public function detachItem($pageId, $itemId)
    {
        $user = auth()->user();
        if (!$user->hasPermission('page_manager') && !$user->hasPermission('seo_pages') && !$user->hasPermission('full_access') && $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $item = SeoLandingPageItem::where('landing_page_id', $pageId)->findOrFail($itemId);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Item removed from page']);
    }

    /**
     * Retrieve Super Admin authors for dropdown.
     */
    protected function getSuperAdminAuthors()
    {
        $superAdminRoleIds = RolesAndPermissions::where('permissions', 'full_access')->pluck('id');
        $authors = User::whereIn('role', $superAdminRoleIds)->orderBy('username')->get();

        if ($authors->isEmpty()) {
            $authors = User::where('id', 1)->get();
        }

        return $authors;
    }

    /**
     * Import or update SEO Landing Page with sections from AI-generated JSON in Draft mode.
     */
    public function importJson(Request $request, PageJsonService $jsonService)
    {
        $user = auth()->user();
        if (!$user->hasPermission('page_manager') && !$user->hasPermission('seo_pages') && !$user->hasPermission('full_access') && $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'json_content' => 'required|string',
            'page_id' => 'nullable|integer|exists:seo_landing_pages,id',
            'category_id' => 'nullable|exists:categories,id',
            'user_id' => 'nullable|exists:users,id',
        ]);

        try {
            $page = $jsonService->import($request->input('json_content'), [
                'page_id' => $request->input('page_id'),
                'category_id' => $request->input('category_id'),
                'user_id' => $request->input('user_id'),
                'replace_sections' => $request->boolean('replace_sections', true),
            ]);

            $redirectUrl = $request->boolean('redirect_to_page_manager', true)
                ? url('panel/admin/page-manager/edit/' . $page->id)
                : url('panel/admin/seo-pages/edit/' . $page->id);

            return response()->json([
                'success' => true,
                'message' => 'Page and modular sections created successfully in Draft mode!',
                'redirect_url' => $redirectUrl,
                'page' => $page,
            ]);
        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first() ?? 'Validation failed.';
            return response()->json([
                'success' => false,
                'message' => $firstError,
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to import JSON: ' . $e->getMessage(),
            ], 500);
        }
    }
}
