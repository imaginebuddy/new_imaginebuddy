<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SkillMedia;
use App\Models\SkillDownload;
use App\Services\SkillZipVaultService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Exception;

class AdminSkillsController extends Controller
{
    protected SkillZipVaultService $vaultService;

    public function __construct(SkillZipVaultService $vaultService)
    {
        $this->middleware('auth');
        $this->vaultService = $vaultService;
    }

    protected function checkAdminAccess()
    {
        if (auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('skills') || auth()->user()->hasPermission('full_access')) {
            return;
        }
        abort(403, 'Unauthorized access to AI Skills Library management.');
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
            $slug = !empty($request->slug) ? Str::slug($request->slug) : Str::slug($request->title);
            $originalSlug = $slug;
            $counter = 1;
            while (Skill::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }

            // Handle cover image upload
            $coverFileName = '';
            if ($request->hasFile('cover_image')) {
                $coverDir = public_path('uploads/skills/covers');
                if (!File::exists($coverDir)) {
                    File::makeDirectory($coverDir, 0755, true);
                }
                $coverFileName = $slug . '-cover-' . time() . '.' . $request->file('cover_image')->getClientOriginalExtension();
                $request->file('cover_image')->move($coverDir, $coverFileName);
            }

            // Handle legacy preview images upload
            $previewPaths = [];
            if ($request->hasFile('preview_images')) {
                $previewDir = public_path('uploads/skills/previews');
                if (!File::exists($previewDir)) {
                    File::makeDirectory($previewDir, 0755, true);
                }
                foreach ($request->file('preview_images') as $idx => $previewFile) {
                    $pFileName = $slug . '-prev-' . $idx . '-' . time() . '.' . $previewFile->getClientOriginalExtension();
                    $previewFile->move($previewDir, $pFileName);
                    $previewPaths[] = 'uploads/skills/previews/' . $pFileName;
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
                'cover_image' => $coverFileName,
                'preview_images' => $previewPaths,
                'preview_video_url' => $request->preview_video_url,
                'usage_instructions' => $request->usage_instructions,
                'zip_file_path' => $zipMeta['storage_path'],
                'zip_file_name' => $zipMeta['original_name'],
                'file_size' => $zipMeta['file_size'],
                'version' => $request->version,
                'status' => $request->status,
                'is_featured' => $request->has('is_featured'),
                'sort_order' => $request->sort_order ?: 0,
            ]);

            // Process Example Media Gallery items
            $mediaDir = public_path('uploads/skills/media');
            if (!File::exists($mediaDir)) {
                File::makeDirectory($mediaDir, 0755, true);
            }

            $sortIdx = 0;

            // Auto-seed primary cover into gallery items
            if (!empty($coverFileName)) {
                $coverFullPath = public_path('uploads/skills/covers/' . $coverFileName);
                $width = null;
                $height = null;
                $aspectRatio = null;
                if (File::exists($coverFullPath)) {
                    $size = @getimagesize($coverFullPath);
                    if ($size && $size[1] > 0) {
                        $width = $size[0];
                        $height = $size[1];
                        $aspectRatio = round($width / $height, 2);
                    }
                }
                SkillMedia::create([
                    'skill_id' => $skill->id,
                    'media_type' => 'image',
                    'file_path' => 'uploads/skills/covers/' . $coverFileName,
                    'thumbnail_path' => 'uploads/skills/covers/' . $coverFileName,
                    'title' => 'Master Concept View',
                    'width' => $width,
                    'height' => $height,
                    'aspect_ratio' => $aspectRatio,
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
                    $mFileName = $slug . '-gallery-' . $sortIdx . '-' . time() . '.' . $ext;
                    $mediaFile->move($mediaDir, $mFileName);
                    $relPath = 'uploads/skills/media/' . $mFileName;

                    $width = null;
                    $height = null;
                    $aspectRatio = null;
                    if (!$isVideo) {
                        $size = @getimagesize($mediaDir . '/' . $mFileName);
                        if ($size && $size[1] > 0) {
                            $width = $size[0];
                            $height = $size[1];
                            $aspectRatio = round($width / $height, 2);
                        }
                    }

                    $title = !empty($titles[$mIdx]) ? $titles[$mIdx] : ($isVideo ? 'Motion Preview' : 'Angle Variation ' . $sortIdx);

                    SkillMedia::create([
                        'skill_id' => $skill->id,
                        'media_type' => $mediaType,
                        'file_path' => $relPath,
                        'thumbnail_path' => $isVideo ? null : $relPath,
                        'title' => $title,
                        'width' => $width,
                        'height' => $height,
                        'aspect_ratio' => $aspectRatio,
                        'sort_order' => $sortIdx++,
                    ]);
                }
            }

            // Also add any legacy preview images into gallery if provided
            if (!empty($previewPaths)) {
                foreach ($previewPaths as $pPath) {
                    $pFullPath = public_path($pPath);
                    $width = null;
                    $height = null;
                    $aspectRatio = null;
                    if (File::exists($pFullPath)) {
                        $size = @getimagesize($pFullPath);
                        if ($size && $size[1] > 0) {
                            $width = $size[0];
                            $height = $size[1];
                            $aspectRatio = round($width / $height, 2);
                        }
                    }
                    SkillMedia::create([
                        'skill_id' => $skill->id,
                        'media_type' => 'image',
                        'file_path' => $pPath,
                        'thumbnail_path' => $pPath,
                        'title' => 'Variation ' . $sortIdx,
                        'width' => $width,
                        'height' => $height,
                        'aspect_ratio' => $aspectRatio,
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
            $coverDir = public_path('uploads/skills/covers');
            if (!File::exists($coverDir)) {
                File::makeDirectory($coverDir, 0755, true);
            }
            if (!empty($skill->cover_image) && File::exists($coverDir . '/' . $skill->cover_image)) {
                @File::delete($coverDir . '/' . $skill->cover_image);
            }
            $coverFileName = $slug . '-cover-' . time() . '.' . $request->file('cover_image')->getClientOriginalExtension();
            $request->file('cover_image')->move($coverDir, $coverFileName);

            // Update first media item if it matches old cover
            $firstMedia = $skill->media()->orderBy('sort_order', 'asc')->first();
            if ($firstMedia && str_contains($firstMedia->file_path, 'covers/')) {
                $firstMedia->update([
                    'file_path' => 'uploads/skills/covers/' . $coverFileName,
                    'thumbnail_path' => 'uploads/skills/covers/' . $coverFileName,
                ]);
            }
        }

        // Preview images handling
        $previewPaths = is_array($skill->preview_images) ? $skill->preview_images : [];
        if ($request->has('remove_previews') && is_array($request->remove_previews)) {
            foreach ($request->remove_previews as $removePath) {
                if (($key = array_search($removePath, $previewPaths)) !== false) {
                    unset($previewPaths[$key]);
                    if (File::exists(public_path($removePath))) {
                        @File::delete(public_path($removePath));
                    }
                }
            }
            $previewPaths = array_values($previewPaths);
        }

        if ($request->hasFile('preview_images')) {
            $previewDir = public_path('uploads/skills/previews');
            if (!File::exists($previewDir)) {
                File::makeDirectory($previewDir, 0755, true);
            }
            foreach ($request->file('preview_images') as $idx => $previewFile) {
                $pFileName = $slug . '-prev-' . $idx . '-' . time() . '.' . $previewFile->getClientOriginalExtension();
                $previewFile->move($previewDir, $pFileName);
                $previewPaths[] = 'uploads/skills/previews/' . $pFileName;
            }
        }

        // Handle Example Media: Remove selected media items
        if ($request->has('remove_media_ids') && is_array($request->remove_media_ids)) {
            $toDelete = SkillMedia::where('skill_id', $skill->id)
                ->whereIn('id', $request->remove_media_ids)
                ->get();
            foreach ($toDelete as $delItem) {
                if (!empty($delItem->file_path) && !str_starts_with($delItem->file_path, 'http')) {
                    $fPath = public_path($delItem->file_path);
                    if (File::exists($fPath)) {
                        @File::delete($fPath);
                    }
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
        $mediaDir = public_path('uploads/skills/media');
        if (!File::exists($mediaDir)) {
            File::makeDirectory($mediaDir, 0755, true);
        }

        $maxOrder = SkillMedia::where('skill_id', $skill->id)->max('sort_order') ?? 0;
        $nextOrder = $maxOrder + 1;

        if ($request->hasFile('example_media')) {
            $titles = $request->input('example_media_titles', []);
            foreach ($request->file('example_media') as $mIdx => $mediaFile) {
                if (!$mediaFile->isValid()) continue;

                $ext = strtolower($mediaFile->getClientOriginalExtension());
                $isVideo = in_array($ext, ['mp4', 'webm', 'mov']);
                $mediaType = $isVideo ? 'video' : 'image';
                $mFileName = $slug . '-gallery-' . $nextOrder . '-' . time() . '.' . $ext;
                $mediaFile->move($mediaDir, $mFileName);
                $relPath = 'uploads/skills/media/' . $mFileName;

                $width = null;
                $height = null;
                $aspectRatio = null;
                if (!$isVideo) {
                    $size = @getimagesize($mediaDir . '/' . $mFileName);
                    if ($size && $size[1] > 0) {
                        $width = $size[0];
                        $height = $size[1];
                        $aspectRatio = round($width / $height, 2);
                    }
                }

                $title = !empty($titles[$mIdx]) ? $titles[$mIdx] : ($isVideo ? 'Motion Preview' : 'Angle Variation ' . $nextOrder);

                SkillMedia::create([
                    'skill_id' => $skill->id,
                    'media_type' => $mediaType,
                    'file_path' => $relPath,
                    'thumbnail_path' => $isVideo ? null : $relPath,
                    'title' => $title,
                    'width' => $width,
                    'height' => $height,
                    'aspect_ratio' => $aspectRatio,
                    'sort_order' => $nextOrder++,
                ]);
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
            'cover_image' => $coverFileName,
            'preview_images' => $previewPaths,
            'preview_video_url' => $request->preview_video_url,
            'usage_instructions' => $request->usage_instructions,
            'zip_file_path' => $zipFilePath,
            'zip_file_name' => $zipFileName,
            'file_size' => $fileSize,
            'version' => $request->version,
            'status' => $request->status,
            'is_featured' => $request->has('is_featured'),
            'sort_order' => $request->sort_order ?: 0,
        ]);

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

        if (!empty($media->file_path) && !str_starts_with($media->file_path, 'http')) {
            $fPath = public_path($media->file_path);
            if (File::exists($fPath)) {
                @File::delete($fPath);
            }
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
}
