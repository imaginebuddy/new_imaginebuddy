<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SkillMedia;
use App\Models\SkillDownload;
use App\Services\SkillMediaStorageService;
use App\Services\SkillZipVaultService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Exception;

class AdminSkillsController extends Controller
{
    protected SkillZipVaultService $vaultService;
    protected SkillMediaStorageService $mediaStorage;

    public function __construct(SkillZipVaultService $vaultService, SkillMediaStorageService $mediaStorage)
    {
        $this->middleware('auth');
        $this->vaultService = $vaultService;
        $this->mediaStorage = $mediaStorage;
    }

    protected function checkAdminAccess()
    {
        if (auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('skills') || auth()->user()->hasPermission('full_access')) {
            return;
        }
        abort(403, 'Unauthorized access to AI Skills Library management.');
    }

    /**
     * Parse optional custom FAQ question/answer pairs from request inputs.
     */
    protected function parseFaqsFromRequest(Request $request): ?array
    {
        $questions = $request->input('faq_questions', []);
        $answers = $request->input('faq_answers', []);
        if (!is_array($questions) || !is_array($answers)) {
            return null;
        }

        $faqs = [];
        foreach ($questions as $idx => $q) {
            $qText = trim(strip_tags((string) $q));
            $aText = trim(strip_tags((string) ($answers[$idx] ?? '')));
            if ($qText !== '' && $aText !== '') {
                $faqs[] = [
                    'question' => $qText,
                    'answer' => $aText,
                ];
            }
        }

        return !empty($faqs) ? $faqs : null;
    }

    /**
     * Display a listing of skills
     */
    public function index(Request $request)
    {
        $this->checkAdminAccess();

        $query = Skill::with('categoryRel')->latest('id');

        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('tags', 'like', "%{$search}%")
                  ->orWhere('ai_platform', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('platform') && $request->platform !== 'all') {
            $query->where('ai_platform', $request->platform);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $skills = $query->paginate(20)->withQueryString();
        $categories = SkillCategory::active()->get();
        $platforms = Skill::select('ai_platform')->distinct()->whereNotNull('ai_platform')->pluck('ai_platform');

        $metrics = [
            'total' => Skill::count(),
            'published' => Skill::where('status', 'published')->count(),
            'image_skills' => Skill::where('category', 'image')->count(),
            'video_skills' => Skill::where('category', 'video')->count(),
            'total_downloads' => Skill::sum('downloads_count'),
        ];

        return view('admin.skills.index', compact('skills', 'categories', 'platforms', 'metrics'));
    }

    /**
     * Show form to create a new skill
     */
    public function create()
    {
        $this->checkAdminAccess();
        $categories = SkillCategory::active()->get();
        return view('admin.skills.create', compact('categories'));
    }

    /**
     * Store a newly created skill
     */
    public function store(Request $request)
    {
        $this->checkAdminAccess();

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:skills,slug',
            'category' => 'required|in:image,video',
            'category_id' => 'nullable|exists:skill_categories,id',
            'short_description' => 'required|string|max:1000',
            'description' => 'required|string',
            'ai_platform' => 'required|string|max:100',
            'platform_version' => 'nullable|string|max:50',
            'tags' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:320',
            'faq_questions.*' => 'nullable|string|max:500',
            'faq_answers.*' => 'nullable|string|max:2000',
            'version' => 'required|string|max:50',
            'status' => 'required|in:draft,published,archived',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
            'preview_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'example_media.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,mp4,webm,mov|max:35840',
            'example_media_titles.*' => 'nullable|string|max:255',
            'preview_video_url' => 'nullable|url|max:500',
            'usage_instructions' => 'nullable|string',
            'zip_file' => [
                'required',
                'file',
                'max:262144', // 256 MB max
                function ($attribute, $value, $fail) {
                    if ($value) {
                        $ext = strtolower($value->getClientOriginalExtension());
                        if ($ext !== 'zip') {
                            $fail('The ZIP archive file must be a valid .zip compressed archive.');
                        }
                    }
                }
            ],
            'sort_order' => 'nullable|integer',
            'is_featured' => 'nullable|boolean',
        ]);

        try {
            $oldSlug = $skill->slug;
            $slug = !empty($request->slug) ? Str::slug($request->slug) : Str::slug($request->title);
            $originalSlug = $slug;
            $counter = 1;
            while (Skill::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }

            // Handle cover image upload (optimized WebP + S3/CloudFront when enabled)
            $coverFileName = '';
            $coverMeta = null;
            if ($request->hasFile('cover_image')) {
                $coverMeta = $this->mediaStorage->uploadImage(
                    $request->file('cover_image'),
                    'covers',
                    $slug . '-cover-' . time()
                );
                $coverFileName = $coverMeta['storage'] === 's3'
                    ? $coverMeta['file_path']
                    : basename($coverMeta['file_path']);
            }

            // Handle legacy preview images upload
            $previewPaths = [];
            $previewMetas = [];
            if ($request->hasFile('preview_images')) {
                foreach ($request->file('preview_images') as $idx => $previewFile) {
                    $pMeta = $this->mediaStorage->uploadImage(
                        $previewFile,
                        'previews',
                        $slug . '-prev-' . $idx . '-' . time()
                    );
                    $previewPaths[] = $pMeta['file_path'];
                    $previewMetas[] = $pMeta;
                }
            }

            // Handle ZIP file upload via SkillZipVaultService
            $zipMeta = $this->vaultService->storeZip($request->file('zip_file'));

            $skill = Skill::create([
                'category_id' => $request->category_id,
                'title' => $request->title,
                'slug' => $slug,
                'category' => $request->category,
                'short_description' => $request->short_description,
                'description' => $request->description,
                'ai_platform' => $request->ai_platform,
                'platform_version' => $request->platform_version,
                'tags' => $request->tags,
                'meta_title' => $request->filled('meta_title') ? trim($request->meta_title) : null,
                'meta_description' => $request->filled('meta_description') ? trim($request->meta_description) : null,
                'cover_image' => $coverFileName,
                'preview_images' => $previewPaths,
                'preview_video_url' => $request->preview_video_url,
                'usage_instructions' => $request->usage_instructions,
                'faqs' => $this->parseFaqsFromRequest($request),
                'zip_file_path' => $zipMeta['storage_path'],
                'zip_file_name' => $zipMeta['original_name'],
                'file_size' => $zipMeta['file_size'],
                'version' => $request->version,
                'status' => $request->status,
                'is_featured' => $request->has('is_featured'),
                'sort_order' => $request->sort_order ?: 0,
            ]);

            $sortIdx = 0;

            // Auto-seed primary cover into gallery items
            if (!empty($coverMeta)) {
                SkillMedia::create([
                    'skill_id' => $skill->id,
                    'media_type' => 'image',
                    'file_path' => $coverMeta['file_path'],
                    'thumbnail_path' => $coverMeta['thumbnail_path'],
                    'title' => 'Master Concept View',
                    'width' => $coverMeta['width'],
                    'height' => $coverMeta['height'],
                    'aspect_ratio' => $coverMeta['aspect_ratio'],
                    'sort_order' => $sortIdx++,
                ]);
            }

            // Process multi-media example files (images and videos)
            if ($request->hasFile('example_media')) {
                $titles = $request->input('example_media_titles', []);
                foreach ($request->file('example_media') as $mIdx => $mediaFile) {
                    if (!$mediaFile->isValid()) continue;

                    $ext = strtolower($mediaFile->getClientOriginalExtension());
                    $isVideo = in_array($ext, ['mp4', 'webm', 'mov']);
                    $mediaType = $isVideo ? 'video' : 'image';
                    $title = !empty($titles[$mIdx]) ? $titles[$mIdx] : ($isVideo ? 'Motion Preview' : 'Angle Variation ' . $sortIdx);

                    if ($isVideo) {
                        $mFileName = $slug . '-gallery-' . $sortIdx . '-' . time() . '.' . $ext;
                        $res = $this->mediaStorage->uploadVideo($mediaFile, 'media', $mFileName);
                        SkillMedia::create([
                            'skill_id' => $skill->id,
                            'media_type' => 'video',
                            'file_path' => $res['file_path'],
                            'thumbnail_path' => null,
                            'title' => $title,
                            'width' => null,
                            'height' => null,
                            'aspect_ratio' => null,
                            'sort_order' => $sortIdx++,
                        ]);
                    } else {
                        $res = $this->mediaStorage->uploadImage(
                            $mediaFile,
                            'media',
                            $slug . '-gallery-' . $sortIdx . '-' . time()
                        );
                        SkillMedia::create([
                            'skill_id' => $skill->id,
                            'media_type' => 'image',
                            'file_path' => $res['file_path'],
                            'thumbnail_path' => $res['thumbnail_path'],
                            'title' => $title,
                            'width' => $res['width'],
                            'height' => $res['height'],
                            'aspect_ratio' => $res['aspect_ratio'],
                            'sort_order' => $sortIdx++,
                        ]);
                    }
                }
            }

            // Also add any legacy preview images into gallery if provided
            if (!empty($previewMetas)) {
                foreach ($previewMetas as $pMeta) {
                    SkillMedia::create([
                        'skill_id' => $skill->id,
                        'media_type' => 'image',
                        'file_path' => $pMeta['file_path'],
                        'thumbnail_path' => $pMeta['thumbnail_path'],
                        'title' => 'Variation ' . $sortIdx,
                        'width' => $pMeta['width'],
                        'height' => $pMeta['height'],
                        'aspect_ratio' => $pMeta['aspect_ratio'],
                        'sort_order' => $sortIdx++,
                    ]);
                }
            }

            return redirect()->route('admin.skills.index')->withSuccess('Skill created successfully with media gallery.');
        } catch (\Throwable $e) {
            \Log::error('Skill creation failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->withInput()->withErrors(['error' => 'Failed to save skill: ' . $e->getMessage()]);
        }
    }

    /**
     * Show form to edit an existing skill
     */
    public function edit($id)
    {
        $this->checkAdminAccess();
        $skill = Skill::with('media')->findOrFail($id);
        $categories = SkillCategory::active()->get();
        return view('admin.skills.edit', compact('skill', 'categories'));
    }

    /**
     * Update an existing skill
     */
    public function update(Request $request, $id)
    {
        $this->checkAdminAccess();
        $skill = Skill::with('media')->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:skills,slug,' . $id,
            'category' => 'required|in:image,video',
            'category_id' => 'nullable|exists:skill_categories,id',
            'short_description' => 'required|string|max:1000',
            'description' => 'required|string',
            'ai_platform' => 'required|string|max:100',
            'platform_version' => 'nullable|string|max:50',
            'tags' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:320',
            'faq_questions.*' => 'nullable|string|max:500',
            'faq_answers.*' => 'nullable|string|max:2000',
            'version' => 'required|string|max:50',
            'status' => 'required|in:draft,published,archived',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'preview_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'example_media.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,mp4,webm,mov|max:35840',
            'example_media_titles.*' => 'nullable|string|max:255',
            'remove_media_ids.*' => 'nullable|integer',
            'existing_media_titles.*' => 'nullable|string|max:255',
            'existing_media_orders.*' => 'nullable|integer',
            'preview_video_url' => 'nullable|url|max:500',
            'usage_instructions' => 'nullable|string',
            'zip_file' => [
                'nullable',
                'file',
                'max:262144',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        $ext = strtolower($value->getClientOriginalExtension());
                        if ($ext !== 'zip') {
                            $fail('The ZIP archive file must be a valid .zip compressed archive.');
                        }
                    }
                }
            ],
            'sort_order' => 'nullable|integer',
            'is_featured' => 'nullable|boolean',
        ]);

        try {
            $oldSlug = $skill->slug;
            $slug = !empty($request->slug) ? Str::slug($request->slug) : Str::slug($request->title);
        if ($slug !== $skill->slug) {
            $originalSlug = $slug;
            $counter = 1;
            while (Skill::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }
        }

        $coverFileName = $skill->cover_image;
        if ($request->hasFile('cover_image')) {
            if (!empty($skill->cover_image)) {
                $oldCover = str_starts_with($skill->cover_image, 'http')
                    ? $skill->cover_image
                    : ('uploads/skills/covers/' . $skill->cover_image);
                $this->mediaStorage->deletePath($oldCover);
            }

            $coverMeta = $this->mediaStorage->uploadImage(
                $request->file('cover_image'),
                'covers',
                $slug . '-cover-' . time()
            );
            $coverFileName = $coverMeta['storage'] === 's3'
                ? $coverMeta['file_path']
                : basename($coverMeta['file_path']);

            // Update first media item if it matches old cover
            $firstMedia = $skill->media()->orderBy('sort_order', 'asc')->first();
            if ($firstMedia && str_contains($firstMedia->file_path, 'covers/')) {
                $this->mediaStorage->deletePath($firstMedia->file_path);
                if ($firstMedia->thumbnail_path && $firstMedia->thumbnail_path !== $firstMedia->file_path) {
                    $this->mediaStorage->deletePath($firstMedia->thumbnail_path);
                }
                $firstMedia->update([
                    'file_path' => $coverMeta['file_path'],
                    'thumbnail_path' => $coverMeta['thumbnail_path'],
                    'width' => $coverMeta['width'],
                    'height' => $coverMeta['height'],
                    'aspect_ratio' => $coverMeta['aspect_ratio'],
                ]);
            }
        }

        // Preview images handling
        $previewPaths = is_array($skill->preview_images) ? $skill->preview_images : [];
        if ($request->has('remove_previews') && is_array($request->remove_previews)) {
            foreach ($request->remove_previews as $removePath) {
                if (($key = array_search($removePath, $previewPaths)) !== false) {
                    unset($previewPaths[$key]);
                    $this->mediaStorage->deletePath($removePath);
                }
            }
            $previewPaths = array_values($previewPaths);
        }

        if ($request->hasFile('preview_images')) {
            foreach ($request->file('preview_images') as $idx => $previewFile) {
                $pMeta = $this->mediaStorage->uploadImage(
                    $previewFile,
                    'previews',
                    $slug . '-prev-' . $idx . '-' . time()
                );
                $previewPaths[] = $pMeta['file_path'];
            }
        }

        // Handle Example Media: Remove selected media items
        if ($request->has('remove_media_ids') && is_array($request->remove_media_ids)) {
            $toDelete = SkillMedia::where('skill_id', $skill->id)
                ->whereIn('id', $request->remove_media_ids)
                ->get();
            foreach ($toDelete as $delItem) {
                $this->mediaStorage->deletePath($delItem->file_path);
                if ($delItem->thumbnail_path && $delItem->thumbnail_path !== $delItem->file_path) {
                    $this->mediaStorage->deletePath($delItem->thumbnail_path);
                }
                $delItem->delete();
            }
        }

        // Handle Example Media: Update titles and ordering
        if ($request->has('existing_media_titles') && is_array($request->existing_media_titles)) {
            foreach ($request->existing_media_titles as $mId => $mTitle) {
                $order = $request->input("existing_media_orders.{$mId}", 0);
                SkillMedia::where('id', $mId)
                    ->where('skill_id', $skill->id)
                    ->update([
                        'title' => $mTitle,
                        'sort_order' => (int)$order,
                    ]);
            }
        }

        // Handle Example Media: Upload new items
        $maxOrder = SkillMedia::where('skill_id', $skill->id)->max('sort_order') ?? 0;
        $nextOrder = $maxOrder + 1;

        if ($request->hasFile('example_media')) {
            $titles = $request->input('example_media_titles', []);
            foreach ($request->file('example_media') as $mIdx => $mediaFile) {
                if (!$mediaFile->isValid()) continue;

                $ext = strtolower($mediaFile->getClientOriginalExtension());
                $isVideo = in_array($ext, ['mp4', 'webm', 'mov']);
                $title = !empty($titles[$mIdx]) ? $titles[$mIdx] : ($isVideo ? 'Motion Preview' : 'Angle Variation ' . $nextOrder);

                if ($isVideo) {
                    $mFileName = $slug . '-gallery-' . $nextOrder . '-' . time() . '.' . $ext;
                    $res = $this->mediaStorage->uploadVideo($mediaFile, 'media', $mFileName);
                    SkillMedia::create([
                        'skill_id' => $skill->id,
                        'media_type' => 'video',
                        'file_path' => $res['file_path'],
                        'thumbnail_path' => null,
                        'title' => $title,
                        'width' => null,
                        'height' => null,
                        'aspect_ratio' => null,
                        'sort_order' => $nextOrder++,
                    ]);
                } else {
                    $res = $this->mediaStorage->uploadImage(
                        $mediaFile,
                        'media',
                        $slug . '-gallery-' . $nextOrder . '-' . time()
                    );
                    SkillMedia::create([
                        'skill_id' => $skill->id,
                        'media_type' => 'image',
                        'file_path' => $res['file_path'],
                        'thumbnail_path' => $res['thumbnail_path'],
                        'title' => $title,
                        'width' => $res['width'],
                        'height' => $res['height'],
                        'aspect_ratio' => $res['aspect_ratio'],
                        'sort_order' => $nextOrder++,
                    ]);
                }
            }
        }

        // ZIP file update
        $zipFilePath = $skill->zip_file_path;
        $zipFileName = $skill->zip_file_name;
        $fileSize = $skill->file_size;

        if ($request->hasFile('zip_file')) {
            try {
                $zipMeta = $this->vaultService->storeZip($request->file('zip_file'));
                // Delete previous zip file safely
                $this->vaultService->deleteZip($skill->zip_file_path);
                $zipFilePath = $zipMeta['storage_path'];
                $zipFileName = $zipMeta['original_name'];
                $fileSize = $zipMeta['file_size'];
            } catch (Exception $e) {
                return back()->withInput()->withErrors(['zip_file' => 'ZIP upload failed: ' . $e->getMessage()]);
            }
        }

        $skill->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => $slug,
            'category' => $request->category,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'ai_platform' => $request->ai_platform,
            'platform_version' => $request->platform_version,
            'tags' => $request->tags,
            'meta_title' => $request->filled('meta_title') ? trim($request->meta_title) : null,
            'meta_description' => $request->filled('meta_description') ? trim($request->meta_description) : null,
            'cover_image' => $coverFileName,
            'preview_images' => $previewPaths,
            'preview_video_url' => $request->preview_video_url,
            'usage_instructions' => $request->usage_instructions,
            'faqs' => $this->parseFaqsFromRequest($request),
            'zip_file_path' => $zipFilePath,
            'zip_file_name' => $zipFileName,
            'file_size' => $fileSize,
            'version' => $request->version,
            'status' => $request->status,
            'is_featured' => $request->has('is_featured'),
            'sort_order' => $request->sort_order ?: 0,
        ]);

        if (!empty($oldSlug) && $slug !== $oldSlug) {
            $sourcePath = \App\Models\UrlRedirect::normalizeSourceUrl('/skills/' . $oldSlug);
            $destPath = '/skills/' . $slug;
            \App\Models\UrlRedirect::updateOrCreate(
                ['source_url' => $sourcePath],
                [
                    'destination_url' => $destPath,
                    'redirect_type' => 301,
                    'status' => true,
                    'preserve_query' => true,
                    'notes' => 'Auto-created on skill slug update (Skill #' . $skill->id . ')',
                ]
            );
            \App\Models\UrlRedirect::where('source_url', \App\Models\UrlRedirect::normalizeSourceUrl($destPath))->delete();
        }

            return redirect()->route('admin.skills.index')->withSuccess('Skill updated successfully.');
        } catch (\Throwable $e) {
            \Log::error('Skill update failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->withInput()->withErrors(['error' => 'Failed to update skill: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete an individual media item via AJAX
     */
    public function deleteMedia(Request $request, $skillId, $mediaId)
    {
        $this->checkAdminAccess();
        $media = SkillMedia::where('skill_id', $skillId)->findOrFail($mediaId);

        $this->mediaStorage->deletePath($media->file_path);
        if ($media->thumbnail_path && $media->thumbnail_path !== $media->file_path) {
            $this->mediaStorage->deletePath($media->thumbnail_path);
        }
        $media->delete();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Media item deleted successfully.']);
        }

        return back()->withSuccess('Media item deleted.');
    }

    /**
     * Delete/Archive a skill
     */
    public function destroy($id)
    {
        $this->checkAdminAccess();
        $skill = Skill::findOrFail($id);
        if (!str_contains($skill->slug, '-deleted-' . $skill->id)) {
            $skill->slug = Str::limit($skill->slug, 230, '') . '-deleted-' . $skill->id;
            $skill->save();
        }
        $skill->delete(); // Soft delete
        return redirect()->route('admin.skills.index')->withSuccess('Skill has been archived.');
    }

    /**
     * Toggle status via AJAX or POST
     */
    public function toggleStatus($id)
    {
        $this->checkAdminAccess();
        $skill = Skill::findOrFail($id);
        $newStatus = $skill->status === 'published' ? 'draft' : 'published';
        $skill->update(['status' => $newStatus]);

        if (request()->ajax()) {
            return response()->json(['success' => true, 'status' => $newStatus]);
        }
        return back()->withSuccess('Skill status updated to ' . ucfirst($newStatus) . '.');
    }

    /**
     * Toggle featured status via AJAX or POST
     */
    public function toggleFeatured($id)
    {
        $this->checkAdminAccess();
        $skill = Skill::findOrFail($id);
        $skill->update(['is_featured' => !$skill->is_featured]);

        if (request()->ajax()) {
            return response()->json(['success' => true, 'is_featured' => $skill->is_featured]);
        }
        return back()->withSuccess('Skill featured status updated.');
    }

    /**
     * Download Analytics report
     */
    public function analytics()
    {
        $this->checkAdminAccess();

        $totalDownloads = SkillDownload::count();
        $uniqueUsers = SkillDownload::distinct('user_id')->count('user_id');
        $topSkills = Skill::orderByDesc('downloads_count')->take(10)->get();

        $recentDownloads = SkillDownload::with(['user', 'skill', 'subscription'])
            ->latest('id')
            ->paginate(25);

        return view('admin.skills.analytics', compact('totalDownloads', 'uniqueUsers', 'topSkills', 'recentDownloads'));
    }

    /**
     * Show JSON Skill Import form
     */
    public function importForm()
    {
        $this->checkAdminAccess();
        $categories = SkillCategory::active()->get(['id', 'name', 'slug', 'type']);
        return view('admin.skills.import', compact('categories'));
    }

    /**
     * Validate and preview a JSON skill payload without saving
     */
    public function importPreview(Request $request, \App\Services\SkillJsonImportService $importer)
    {
        $this->checkAdminAccess();

        $duplicateMode = $request->input('duplicate_mode') === 'suffix' ? 'suffix' : 'fail';
        $hasZip = $request->boolean('has_zip') || $request->hasFile('zip_file');
        $hasCover = $request->boolean('has_cover') || $request->hasFile('cover_image');

        $result = $importer->parseAndValidate(
            (string) $request->input('json_payload', ''),
            $duplicateMode,
            $hasZip,
            $hasCover
        );

        return response()->json($result, $result['valid'] ? 200 : 422);
    }

    /**
     * Validate and atomically import a JSON skill payload
     */
    public function importStore(Request $request, \App\Services\SkillJsonImportService $importer)
    {
        $this->checkAdminAccess();

        $request->validate([
            'json_payload' => 'required|string|max:524288',
            'duplicate_mode' => 'nullable|in:fail,suffix',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'zip_file' => [
                'nullable',
                'file',
                'max:262144',
                function ($attribute, $value, $fail) {
                    if ($value && strtolower($value->getClientOriginalExtension()) !== 'zip') {
                        $fail('The ZIP archive file must be a valid .zip compressed archive.');
                    }
                },
            ],
        ]);

        $duplicateMode = $request->input('duplicate_mode') === 'suffix' ? 'suffix' : 'fail';
        $zipFile = $request->file('zip_file');
        $coverFile = $request->file('cover_image');

        $validation = $importer->parseAndValidate(
            (string) $request->input('json_payload', ''),
            $duplicateMode,
            $zipFile !== null,
            $coverFile !== null
        );

        if (!$validation['valid']) {
            return back()->withInput()->with('import_errors', $validation['errors']);
        }

        try {
            $skill = $importer->import($validation['normalized'], $zipFile, $coverFile);
            return redirect()
                ->route('admin.skills.edit', $skill->id)
                ->withSuccess('Skill "' . $skill->title . '" imported successfully (' . ucfirst($skill->status) . ').');
        } catch (\Throwable $e) {
            \Log::error('JSON Skill import failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->withInput()->with('import_errors', [
                'import' => ['Import failed safely and no partial records were saved. ' . $e->getMessage()],
            ]);
        }
    }

    /**
     * Show JSON Editor pre-filled with an existing skill's details
     */
    public function editJsonForm($id, \App\Services\SkillJsonImportService $importer)
    {
        $this->checkAdminAccess();
        $editingSkill = Skill::with('categoryRel')->findOrFail($id);
        $categories = SkillCategory::active()->get(['id', 'name', 'slug', 'type']);
        $initialJson = json_encode($importer->toJsonPayload($editingSkill), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return view('admin.skills.import', compact('categories', 'editingSkill', 'initialJson'));
    }

    /**
     * Validate and preview a JSON skill update payload without saving
     */
    public function editJsonPreview($id, Request $request, \App\Services\SkillJsonImportService $importer)
    {
        $this->checkAdminAccess();
        $editingSkill = Skill::findOrFail($id);

        $duplicateMode = $request->input('duplicate_mode') === 'suffix' ? 'suffix' : 'fail';
        $hasZip = $request->boolean('has_zip') || $request->hasFile('zip_file');
        $hasCover = $request->boolean('has_cover') || $request->hasFile('cover_image');

        $result = $importer->parseAndValidate(
            (string) $request->input('json_payload', ''),
            $duplicateMode,
            $hasZip,
            $hasCover,
            $editingSkill
        );

        return response()->json($result, $result['valid'] ? 200 : 422);
    }

    /**
     * Validate and atomically update an existing skill via JSON
     */
    public function editJsonUpdate($id, Request $request, \App\Services\SkillJsonImportService $importer)
    {
        $this->checkAdminAccess();
        $editingSkill = Skill::findOrFail($id);

        $request->validate([
            'json_payload' => 'required|string|max:524288',
            'duplicate_mode' => 'nullable|in:fail,suffix',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'zip_file' => [
                'nullable',
                'file',
                'max:262144',
                function ($attribute, $value, $fail) {
                    if ($value && strtolower($value->getClientOriginalExtension()) !== 'zip') {
                        $fail('The ZIP archive file must be a valid .zip compressed archive.');
                    }
                },
            ],
        ]);

        $duplicateMode = $request->input('duplicate_mode') === 'suffix' ? 'suffix' : 'fail';
        $zipFile = $request->file('zip_file');
        $coverFile = $request->file('cover_image');

        $validation = $importer->parseAndValidate(
            (string) $request->input('json_payload', ''),
            $duplicateMode,
            $zipFile !== null,
            $coverFile !== null,
            $editingSkill
        );

        if (!$validation['valid']) {
            return back()->withInput()->with('import_errors', $validation['errors']);
        }

        try {
            $skill = $importer->updateSkill($editingSkill, $validation['normalized'], $zipFile, $coverFile);
            return redirect()
                ->route('admin.skills.edit', $skill->id)
                ->withSuccess('Skill "' . $skill->title . '" updated via JSON successfully.');
        } catch (\Throwable $e) {
            \Log::error('JSON Skill update failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->withInput()->with('import_errors', [
                'import' => ['Update failed safely and no partial changes were saved. ' . $e->getMessage()],
            ]);
        }
    }
}
