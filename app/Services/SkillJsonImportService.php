<?php

namespace App\Services;

use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SkillMedia;
use App\Models\UrlRedirect;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use JsonException;
use Throwable;

class SkillJsonImportService
{
    public const MAX_JSON_BYTES = 524288; // 512 KB

    protected SkillZipVaultService $vaultService;
    protected SkillMediaStorageService $mediaStorage;

    public function __construct(SkillZipVaultService $vaultService, SkillMediaStorageService $mediaStorage)
    {
        $this->vaultService = $vaultService;
        $this->mediaStorage = $mediaStorage;
    }

    /**
     * Export an existing Skill into an edit-ready JSON payload array.
     */
    public function toJsonPayload(Skill $skill): array
    {
        $skill->loadMissing('categoryRel');
        $instructions = [];
        if (!empty($skill->usage_instructions)) {
            $instructions = array_values(array_filter(array_map(
                'trim',
                preg_split('/\r\n|\r|\n/', (string) $skill->usage_instructions)
            )));
        }

        return [
            'title' => $skill->title,
            'slug' => $skill->slug,
            'category' => $skill->category,
            'category_slug' => $skill->categoryRel?->slug,
            'status' => $skill->status,
            'is_featured' => (bool) $skill->is_featured,
            'sort_order' => (int) $skill->sort_order,
            'version' => $skill->version ?: '1.0.0',
            'ai_platform' => $skill->ai_platform,
            'platform_version' => $skill->platform_version,
            'short_description' => $skill->short_description,
            'description' => $skill->description,
            'usage_instructions' => $instructions,
            'tags' => $skill->tags_array,
            'cover_image' => $skill->cover_image,
            'preview_video_url' => $skill->preview_video_url,
            'seo' => [
                'meta_title' => $skill->meta_title,
                'meta_description' => $skill->meta_description,
            ],
            'faqs' => is_array($skill->faqs) ? $skill->faqs : [],
        ];
    }

    /**
     * Parse, normalize, and validate a JSON skill payload without persisting anything.
     */
    public function parseAndValidate(
        string $rawJson,
        string $duplicateMode = 'fail',
        bool $hasUploadedZip = false,
        bool $hasUploadedCover = false,
        ?Skill $existingSkill = null
    ): array {
        $trimmed = trim($rawJson);
        if ($trimmed === '') {
            return [
                'valid' => false,
                'errors' => ['json' => ['JSON payload cannot be empty.']],
            ];
        }

        if (strlen($trimmed) > self::MAX_JSON_BYTES) {
            return [
                'valid' => false,
                'errors' => ['json' => ['JSON payload exceeds the maximum allowed size of 512 KB.']],
            ];
        }

        try {
            $decoded = json_decode($trimmed, true, 32, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            return [
                'valid' => false,
                'errors' => ['json' => ['Invalid JSON syntax: ' . $e->getMessage()]],
            ];
        }

        if (!is_array($decoded) || array_is_list($decoded)) {
            return [
                'valid' => false,
                'errors' => ['json' => ['Root JSON value must be a single skill object {...}.']],
            ];
        }

        // Normalize tags (supports comma string or array + optional seo.focus_keyword / secondary_keywords)
        $rawTags = $decoded['tags'] ?? [];
        $tagList = is_array($rawTags)
            ? array_map('trim', array_map('strval', $rawTags))
            : array_map('trim', explode(',', (string) $rawTags));

        $seo = is_array($decoded['seo'] ?? null) ? $decoded['seo'] : [];
        if (!empty($seo['focus_keyword']) && is_string($seo['focus_keyword'])) {
            $tagList[] = trim($seo['focus_keyword']);
        }
        if (!empty($seo['secondary_keywords'])) {
            $sec = is_array($seo['secondary_keywords'])
                ? $seo['secondary_keywords']
                : explode(',', (string) $seo['secondary_keywords']);
            foreach ($sec as $kw) {
                $tagList[] = trim((string) $kw);
            }
        }
        $tagList = array_values(array_unique(array_filter($tagList, fn($t) => $t !== '')));
        $tagsString = Str::limit(implode(', ', $tagList), 500, '');

        // Normalize usage_instructions (array of steps or newline string)
        $rawInstructions = $decoded['usage_instructions'] ?? null;
        if (is_array($rawInstructions)) {
            $cleanSteps = array_values(array_filter(array_map(fn($s) => trim((string) $s), $rawInstructions)));
            $usageInstructions = implode("\n", $cleanSteps);
        } else {
            $usageInstructions = is_string($rawInstructions) ? trim($rawInstructions) : null;
        }

        // Normalize SEO fields (top-level or nested under seo.{meta_title, meta_description})
        $metaTitle = $decoded['meta_title'] ?? ($seo['meta_title'] ?? null);
        $metaDescription = $decoded['meta_description'] ?? ($seo['meta_description'] ?? null);

        $input = [
            'title' => isset($decoded['title']) ? trim((string) $decoded['title']) : '',
            'slug' => isset($decoded['slug']) ? trim((string) $decoded['slug']) : '',
            'category' => isset($decoded['category']) ? strtolower(trim((string) $decoded['category'])) : '',
            'category_id' => $decoded['category_id'] ?? null,
            'category_slug' => isset($decoded['category_slug']) ? trim((string) $decoded['category_slug']) : null,
            'short_description' => isset($decoded['short_description']) ? trim((string) $decoded['short_description']) : '',
            'description' => isset($decoded['description']) ? trim((string) $decoded['description']) : '',
            'ai_platform' => isset($decoded['ai_platform']) ? trim((string) $decoded['ai_platform']) : '',
            'platform_version' => isset($decoded['platform_version']) ? trim((string) $decoded['platform_version']) : null,
            'tags' => $tagsString ?: null,
            'meta_title' => $metaTitle !== null ? trim(strip_tags((string) $metaTitle)) : null,
            'meta_description' => $metaDescription !== null ? trim(strip_tags((string) $metaDescription)) : null,
            'version' => !empty($decoded['version']) ? trim((string) $decoded['version']) : '1.0.0',
            'status' => !empty($decoded['status']) ? strtolower(trim((string) $decoded['status'])) : 'draft',
            'is_featured' => !empty($decoded['is_featured']),
            'sort_order' => isset($decoded['sort_order']) ? (int) $decoded['sort_order'] : 0,
            'cover_image' => isset($decoded['cover_image']) ? trim((string) $decoded['cover_image']) : '',
            'preview_video_url' => isset($decoded['preview_video_url']) ? trim((string) $decoded['preview_video_url']) : null,
            'usage_instructions' => $usageInstructions,
            'gallery_media' => $decoded['gallery_media'] ?? [],
            'faqs' => $decoded['faqs'] ?? [],
        ];

        $validator = Validator::make($input, [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category' => 'required|in:image,video',
            'category_id' => 'nullable|integer|exists:skill_categories,id',
            'category_slug' => 'nullable|string|max:100',
            'short_description' => 'required|string|max:1000',
            'description' => 'required|string',
            'ai_platform' => 'required|string|max:100',
            'platform_version' => 'nullable|string|max:50',
            'tags' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:320',
            'version' => 'required|string|max:50',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'sort_order' => 'integer|min:0',
            'cover_image' => 'nullable|string|max:500',
            'preview_video_url' => 'nullable|string|max:500',
            'usage_instructions' => 'nullable|string',
            'gallery_media' => 'nullable|array|max:20',
            'gallery_media.*.media_type' => 'nullable|in:image,video',
            'gallery_media.*.file_path' => 'required_with:gallery_media.*|string|max:500',
            'gallery_media.*.title' => 'nullable|string|max:255',
            'faqs' => 'nullable|array|max:15',
            'faqs.*.question' => 'required_with:faqs.*|string|max:500',
            'faqs.*.answer' => 'required_with:faqs.*|string|max:2000',
        ]);

        $errors = $validator->fails() ? $validator->errors()->toArray() : [];
        $warnings = [];

        // Resolve category_id from category_slug if provided
        $resolvedCategoryId = $input['category_id'];
        $resolvedCategoryName = null;
        if (empty($resolvedCategoryId) && !empty($input['category_slug'])) {
            $cat = SkillCategory::where('slug', $input['category_slug'])->first();
            if ($cat) {
                $resolvedCategoryId = $cat->id;
                $resolvedCategoryName = $cat->name;
            } else {
                $errors['category_slug'][] = 'No skill category found with slug "' . $input['category_slug'] . '".';
            }
        } elseif (!empty($resolvedCategoryId)) {
            $cat = SkillCategory::find($resolvedCategoryId);
            $resolvedCategoryName = $cat?->name;
        }

        // Validate safe media URLs/paths
        if ($input['cover_image'] !== '' && !$this->isSafeMediaReference($input['cover_image'])) {
            $errors['cover_image'][] = 'cover_image must be a valid HTTP(S) URL or safe relative uploads path.';
        }
        if (!empty($input['preview_video_url']) && !$this->isSafeMediaReference($input['preview_video_url'])) {
            $errors['preview_video_url'][] = 'preview_video_url must be a valid HTTP(S) URL or safe relative uploads path.';
        }

        $cleanGallery = [];
        if (is_array($input['gallery_media'])) {
            foreach ($input['gallery_media'] as $gIdx => $gItem) {
                $path = trim((string) ($gItem['file_path'] ?? ''));
                if ($path === '') {
                    continue;
                }
                if (!$this->isSafeMediaReference($path)) {
                    $errors["gallery_media.{$gIdx}.file_path"][] = 'Gallery item path must be a valid HTTP(S) URL or safe relative uploads path.';
                    continue;
                }
                $cleanGallery[] = [
                    'media_type' => ($gItem['media_type'] ?? 'image') === 'video' ? 'video' : 'image',
                    'file_path' => $path,
                    'title' => !empty($gItem['title']) ? trim(strip_tags((string) $gItem['title'])) : ('Showcase Item ' . ($gIdx + 1)),
                    'sort_order' => $gIdx,
                ];
            }
        }

        // Sanitize FAQs
        $cleanFaqs = [];
        if (is_array($input['faqs'])) {
            foreach ($input['faqs'] as $fItem) {
                $q = trim(strip_tags((string) ($fItem['question'] ?? '')));
                $a = trim(strip_tags((string) ($fItem['answer'] ?? '')));
                if ($q !== '' && $a !== '') {
                    $cleanFaqs[] = ['question' => $q, 'answer' => $a];
                }
            }
        }

        // Slug generation & duplicate check (active skills block; soft-deleted skills can be freed on import)
        $baseSlug = $input['slug'] !== '' ? Str::slug($input['slug']) : Str::slug($input['title']);
        if ($baseSlug === '') {
            $errors['slug'][] = 'A valid URL slug could not be generated from the title or slug.';
        } else {
            $activeQuery = Skill::where('slug', $baseSlug);
            $trashedQuery = Skill::onlyTrashed()->where('slug', $baseSlug);
            if ($existingSkill) {
                $activeQuery->where('id', '!=', $existingSkill->id);
                $trashedQuery->where('id', '!=', $existingSkill->id);
            }

            $activeExists = $activeQuery->exists();
            if ($activeExists) {
                if ($duplicateMode === 'suffix') {
                    $counter = 1;
                    $candidate = $baseSlug;
                    while (Skill::withTrashed()->where('slug', $candidate)->when($existingSkill, fn($q) => $q->where('id', '!=', $existingSkill->id))->exists()) {
                        $candidate = $baseSlug . '-' . $counter++;
                    }
                    $warnings[] = "Slug \"{$baseSlug}\" already exists; it will be saved as \"{$candidate}\".";
                    $baseSlug = $candidate;
                } else {
                    $errors['slug'][] = "A skill with slug \"{$baseSlug}\" already exists. Choose a unique slug or enable auto-suffix.";
                }
            } elseif ($trashedQuery->exists()) {
                $warnings[] = "A previously deleted skill held slug \"{$baseSlug}\"; its archived slug will be freed automatically on save.";
            }
        }

        // Quality gate: prevent publishing incomplete skills without ZIP or cover image
        $effectiveHasZip = $hasUploadedZip || ($existingSkill && !empty($existingSkill->zip_file_path));
        $effectiveHasCover = $hasUploadedCover || $input['cover_image'] !== '' || ($existingSkill && !empty($existingSkill->cover_image));
        if ($input['status'] === 'published') {
            if (!$effectiveHasZip) {
                $errors['status'][] = 'Cannot save as "published" without a .zip skill pack. Attach a .zip file or set status to "draft".';
            }
            if (!$effectiveHasCover) {
                $errors['cover_image'][] = 'A cover_image URL/path in JSON or an uploaded cover image file is required to publish.';
            }
        } else {
            if (!$effectiveHasZip) {
                $warnings[] = 'No .zip file attached: skill will be saved as Draft until a ZIP pack is uploaded.';
            }
            if (!$effectiveHasCover) {
                $warnings[] = 'No cover_image provided: default fallback cover will display until a cover image is uploaded.';
            }
        }

        if (!empty($errors)) {
            return [
                'valid' => false,
                'errors' => $errors,
                'warnings' => $warnings,
            ];
        }

        $normalized = [
            'category_id' => $resolvedCategoryId,
            'title' => $input['title'],
            'slug' => $baseSlug,
            'category' => $input['category'],
            'short_description' => $input['short_description'],
            'description' => $input['description'],
            'ai_platform' => $input['ai_platform'],
            'platform_version' => $input['platform_version'] ?: null,
            'tags' => $input['tags'],
            'meta_title' => $input['meta_title'] ?: null,
            'meta_description' => $input['meta_description'] ?: null,
            'cover_image' => $input['cover_image'],
            'preview_video_url' => $input['preview_video_url'] ?: null,
            'usage_instructions' => $input['usage_instructions'] ?: null,
            'faqs' => !empty($cleanFaqs) ? $cleanFaqs : null,
            'version' => $input['version'],
            'status' => $input['status'],
            'is_featured' => (bool) $input['is_featured'],
            'sort_order' => (int) $input['sort_order'],
            'gallery_media' => $cleanGallery,
        ];

        $effectiveTitle = $normalized['meta_title'] ?: ($normalized['title'] . ' AI Skill (' . $normalized['ai_platform'] . ') | ' . (config('settings.title') ?: 'ImagineBuddy'));
        $effectiveDesc = $normalized['meta_description'] ?: Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($normalized['short_description']))), 155);

        return [
            'valid' => true,
            'normalized' => $normalized,
            'warnings' => $warnings,
            'preview' => [
                'title' => $normalized['title'],
                'slug' => $normalized['slug'],
                'canonical_url' => SeoService::CANONICAL_ORIGIN . '/skills/' . $normalized['slug'],
                'category_type' => $normalized['category'],
                'category_name' => $resolvedCategoryName ?: 'Uncategorized',
                'ai_platform' => $normalized['ai_platform'],
                'status' => $normalized['status'],
                'version' => $normalized['version'],
                'seo_title' => $effectiveTitle,
                'seo_title_length' => mb_strlen($effectiveTitle),
                'seo_description' => $effectiveDesc,
                'seo_description_length' => mb_strlen($effectiveDesc),
                'faqs_count' => count($cleanFaqs),
                'gallery_count' => count($cleanGallery),
                'has_zip' => $effectiveHasZip,
                'has_cover' => $effectiveHasCover,
            ],
        ];
    }

    /**
     * Update an existing Skill from a validated normalized JSON payload inside a DB transaction.
     *
     * @throws Throwable
     */
    public function updateSkill(Skill $skill, array $normalized, ?UploadedFile $zipFile = null, ?UploadedFile $coverFile = null): Skill
    {
        $storedZipPath = null;
        $storedCoverPath = null;
        $oldSlug = $skill->slug;
        $oldZipToDelete = null;

        try {
            $zipPath = $skill->zip_file_path;
            $zipName = $skill->zip_file_name;
            $fileSize = $skill->file_size;

            if ($zipFile) {
                $zipMeta = $this->vaultService->storeZip($zipFile);
                $oldZipToDelete = $skill->zip_file_path;
                $zipPath = $zipMeta['storage_path'];
                $zipName = $zipMeta['original_name'];
                $fileSize = $zipMeta['file_size'];
                $storedZipPath = $zipPath;
            }

            $coverImageValue = $normalized['cover_image'] !== '' ? $normalized['cover_image'] : $skill->cover_image;
            $coverMeta = null;
            if ($coverFile) {
                $coverMeta = $this->mediaStorage->uploadImage(
                    $coverFile,
                    'covers',
                    $normalized['slug'] . '-cover-' . time()
                );
                $coverImageValue = ($coverMeta['storage'] ?? '') === 's3'
                    ? $coverMeta['file_path']
                    : basename($coverMeta['file_path']);
                $storedCoverPath = $coverMeta['file_path'];
            }

            $galleryItems = $normalized['gallery_media'] ?? [];
            unset($normalized['gallery_media']);

            $updated = DB::transaction(function () use ($skill, $oldSlug, $normalized, $zipPath, $zipName, $fileSize, $coverImageValue, $coverMeta, $galleryItems) {
                $trashedMatches = Skill::onlyTrashed()
                    ->where('slug', $normalized['slug'])
                    ->where('id', '!=', $skill->id)
                    ->get();
                foreach ($trashedMatches as $trashed) {
                    $trashed->slug = Str::limit($trashed->slug, 230, '') . '-deleted-' . $trashed->id;
                    $trashed->save();
                }

                $skill->update([
                    'category_id' => $normalized['category_id'],
                    'title' => $normalized['title'],
                    'slug' => $normalized['slug'],
                    'category' => $normalized['category'],
                    'short_description' => $normalized['short_description'],
                    'description' => $normalized['description'],
                    'ai_platform' => $normalized['ai_platform'],
                    'platform_version' => $normalized['platform_version'],
                    'tags' => $normalized['tags'],
                    'meta_title' => $normalized['meta_title'],
                    'meta_description' => $normalized['meta_description'],
                    'cover_image' => $coverImageValue,
                    'preview_video_url' => $normalized['preview_video_url'],
                    'usage_instructions' => $normalized['usage_instructions'],
                    'faqs' => $normalized['faqs'],
                    'zip_file_path' => $zipPath,
                    'zip_file_name' => $zipName,
                    'file_size' => $fileSize,
                    'version' => $normalized['version'],
                    'status' => $normalized['status'],
                    'is_featured' => $normalized['is_featured'],
                    'sort_order' => $normalized['sort_order'],
                ]);

                if (!empty($oldSlug) && $normalized['slug'] !== $oldSlug) {
                    $sourcePath = UrlRedirect::normalizeSourceUrl('/skills/' . $oldSlug);
                    $destPath = '/skills/' . $normalized['slug'];
                    UrlRedirect::updateOrCreate(
                        ['source_url' => $sourcePath],
                        [
                            'destination_url' => $destPath,
                            'redirect_type' => 301,
                            'status' => true,
                            'preserve_query' => true,
                            'notes' => 'Auto-created on skill JSON slug update (Skill #' . $skill->id . ')',
                        ]
                    );
                    UrlRedirect::where('source_url', UrlRedirect::normalizeSourceUrl($destPath))->delete();
                }

                if (!empty($coverMeta)) {
                    $firstMedia = $skill->media()->orderBy('sort_order', 'asc')->first();
                    if ($firstMedia && str_contains((string) $firstMedia->file_path, 'covers/')) {
                        $firstMedia->update([
                            'file_path' => $coverMeta['file_path'],
                            'thumbnail_path' => $coverMeta['thumbnail_path'],
                            'width' => $coverMeta['width'],
                            'height' => $coverMeta['height'],
                            'aspect_ratio' => $coverMeta['aspect_ratio'],
                        ]);
                    } else {
                        SkillMedia::create([
                            'skill_id' => $skill->id,
                            'media_type' => 'image',
                            'file_path' => $coverMeta['file_path'],
                            'thumbnail_path' => $coverMeta['thumbnail_path'],
                            'title' => 'Master Concept View',
                            'width' => $coverMeta['width'],
                            'height' => $coverMeta['height'],
                            'aspect_ratio' => $coverMeta['aspect_ratio'],
                            'sort_order' => 0,
                        ]);
                    }
                }

                if (!empty($galleryItems)) {
                    $maxOrder = SkillMedia::where('skill_id', $skill->id)->max('sort_order') ?? 0;
                    $nextOrder = $maxOrder + 1;
                    foreach ($galleryItems as $gItem) {
                        $exists = SkillMedia::where('skill_id', $skill->id)
                            ->where('file_path', $gItem['file_path'])
                            ->exists();
                        if (!$exists) {
                            SkillMedia::create([
                                'skill_id' => $skill->id,
                                'media_type' => $gItem['media_type'],
                                'file_path' => $gItem['file_path'],
                                'thumbnail_path' => null,
                                'title' => $gItem['title'],
                                'width' => null,
                                'height' => null,
                                'aspect_ratio' => null,
                                'sort_order' => $nextOrder++,
                            ]);
                        }
                    }
                }

                return $skill;
            });

            if ($oldZipToDelete) {
                $this->vaultService->deleteZip($oldZipToDelete);
            }

            return $updated;
        } catch (Throwable $e) {
            if ($storedZipPath) {
                $this->vaultService->deleteZip($storedZipPath);
            }
            if ($storedCoverPath) {
                $this->mediaStorage->deletePath($storedCoverPath);
            }
            throw $e;
        }
    }

    /**
     * Persist a validated normalized payload inside a database transaction.
     *
     * @throws Throwable
     */
    public function import(array $normalized, ?UploadedFile $zipFile = null, ?UploadedFile $coverFile = null): Skill
    {
        $storedZipPath = null;
        $storedCoverPath = null;

        try {
            $zipPath = '';
            $zipName = '';
            $fileSize = 0;

            if ($zipFile) {
                $zipMeta = $this->vaultService->storeZip($zipFile);
                $zipPath = $zipMeta['storage_path'];
                $zipName = $zipMeta['original_name'];
                $fileSize = $zipMeta['file_size'];
                $storedZipPath = $zipPath;
            }

            $coverImageValue = $normalized['cover_image'] ?? '';
            $coverMeta = null;
            if ($coverFile) {
                $coverMeta = $this->mediaStorage->uploadImage(
                    $coverFile,
                    'covers',
                    $normalized['slug'] . '-cover-' . time()
                );
                $coverImageValue = ($coverMeta['storage'] ?? '') === 's3'
                    ? $coverMeta['file_path']
                    : basename($coverMeta['file_path']);
                $storedCoverPath = $coverMeta['file_path'];
            }

            $galleryItems = $normalized['gallery_media'] ?? [];
            unset($normalized['gallery_media']);

            return DB::transaction(function () use ($normalized, $zipPath, $zipName, $fileSize, $coverImageValue, $coverMeta, $galleryItems) {
                // Free slug if held by an earlier soft-deleted record
                $trashedMatches = Skill::onlyTrashed()->where('slug', $normalized['slug'])->get();
                foreach ($trashedMatches as $trashed) {
                    $trashed->slug = Str::limit($trashed->slug, 230, '') . '-deleted-' . $trashed->id;
                    $trashed->save();
                }

                $skill = Skill::create([
                    'category_id' => $normalized['category_id'],
                    'title' => $normalized['title'],
                    'slug' => $normalized['slug'],
                    'category' => $normalized['category'],
                    'short_description' => $normalized['short_description'],
                    'description' => $normalized['description'],
                    'ai_platform' => $normalized['ai_platform'],
                    'platform_version' => $normalized['platform_version'],
                    'tags' => $normalized['tags'],
                    'meta_title' => $normalized['meta_title'],
                    'meta_description' => $normalized['meta_description'],
                    'cover_image' => $coverImageValue,
                    'preview_images' => [],
                    'preview_video_url' => $normalized['preview_video_url'],
                    'usage_instructions' => $normalized['usage_instructions'],
                    'faqs' => $normalized['faqs'],
                    'zip_file_path' => $zipPath,
                    'zip_file_name' => $zipName,
                    'file_size' => $fileSize,
                    'version' => $normalized['version'],
                    'status' => $normalized['status'],
                    'is_featured' => $normalized['is_featured'],
                    'sort_order' => $normalized['sort_order'],
                ]);

                $sortIdx = 0;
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

                foreach ($galleryItems as $gItem) {
                    SkillMedia::create([
                        'skill_id' => $skill->id,
                        'media_type' => $gItem['media_type'],
                        'file_path' => $gItem['file_path'],
                        'thumbnail_path' => null,
                        'title' => $gItem['title'],
                        'width' => null,
                        'height' => null,
                        'aspect_ratio' => null,
                        'sort_order' => $sortIdx++,
                    ]);
                }

                return $skill;
            });
        } catch (Throwable $e) {
            if ($storedZipPath) {
                $this->vaultService->deleteZip($storedZipPath);
            }
            if ($storedCoverPath) {
                $this->mediaStorage->deletePath($storedCoverPath);
            }
            throw $e;
        }
    }

    /**
     * Validate that a media URL/path uses safe HTTP(S) or a clean relative uploads path.
     */
    protected function isSafeMediaReference(string $value): bool
    {
        if (str_contains($value, '..') || preg_match('#^(javascript|data|vbscript|file):#i', $value)) {
            return false;
        }

        if (preg_match('#^https?://#i', $value)) {
            return filter_var($value, FILTER_VALIDATE_URL) !== false;
        }

        return (bool) preg_match('#^(?:public/)?uploads/[a-zA-Z0-9_\-./]+$#', ltrim($value, '/'));
    }
}
