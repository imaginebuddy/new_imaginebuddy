<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Skill extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'preview_images' => 'array',
        'faqs' => 'array',
        'is_featured' => 'boolean',
        'file_size' => 'integer',
        'views_count' => 'integer',
        'downloads_count' => 'integer',
    ];

    protected static function booted()
    {
        static::saved(function () {
            if (class_exists(\App\Http\Controllers\SitemapController::class)) {
                \App\Http\Controllers\SitemapController::clearCache();
            }
        });

        static::deleted(function () {
            if (class_exists(\App\Http\Controllers\SitemapController::class)) {
                \App\Http\Controllers\SitemapController::clearCache();
            }
        });
    }

    /**
     * Relationship with SkillCategory
     */
    public function categoryRel()
    {
        return $this->belongsTo(SkillCategory::class, 'category_id');
    }

    /**
     * Relationship with SkillDownload
     */
    public function downloads()
    {
        return $this->hasMany(SkillDownload::class, 'skill_id');
    }

    /**
     * Relationship with SkillMedia (ordered gallery items)
     */
    public function media()
    {
        return $this->hasMany(SkillMedia::class, 'skill_id')->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    /**
     * Scope for published skills
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope for featured skills
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for category (image / video)
     */
    public function scopeType($query, $type)
    {
        if (in_array($type, ['image', 'video'])) {
            return $query->where('category', $type);
        }
        return $query;
    }

    /**
     * Scope for platform filter
     */
    public function scopePlatform($query, $platform)
    {
        if (!empty($platform) && $platform !== 'all') {
            return $query->where('ai_platform', $platform);
        }
        return $query;
    }

    /**
     * Formatted human-readable file size (e.g., "14.8 MB")
     */
    public function getFormattedFileSizeAttribute(): string
    {
        $bytes = (int) $this->file_size;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 0) . ' KB';
        }
        return $bytes . ' B';
    }

    /**
     * Cover image URL with fallback
     */
    public function getCoverImageUrlAttribute(): string
    {
        if (!empty($this->cover_image)) {
            if (str_starts_with($this->cover_image, 'http://') || str_starts_with($this->cover_image, 'https://')) {
                return $this->cover_image;
            }

            $candidatePaths = [
                'uploads/skills/covers/' . $this->cover_image,
                'uploads/preview/' . $this->cover_image,
                'uploads/skills/media/' . $this->cover_image,
                $this->cover_image,
            ];

            foreach ($candidatePaths as $rel) {
                if (file_exists(public_path($rel))) {
                    return url('public/' . ltrim($rel, '/'));
                }
            }

            return asset('public/uploads/skills/covers/' . $this->cover_image);
        }

        // Fallback to first existing media item
        if ($this->relationLoaded('media') ? $this->media->isNotEmpty() : $this->media()->exists()) {
            $first = $this->relationLoaded('media') ? $this->media->first() : $this->media()->orderBy('sort_order', 'asc')->first();
            if ($first && !empty($first->url)) {
                return $first->url;
            }
        }

        return url('public/uploads/skills/covers/festive-commercial-packshot.jpg');
    }

    /**
     * Preview image URLs with automatic path resolution
     */
    public function getPreviewImageUrlsAttribute(): array
    {
        $urls = [];
        if (!empty($this->preview_images) && is_array($this->preview_images)) {
            foreach ($this->preview_images as $img) {
                if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
                    $urls[] = $img;
                } elseif (str_starts_with($img, 'public/')) {
                    $urls[] = url($img);
                } else {
                    $urls[] = url('public/' . ltrim($img, '/'));
                }
            }
        }
        return $urls;
    }

    /**
     * Complete ordered collection of gallery items (images and videos)
     */
    public function getGalleryItemsAttribute()
    {
        $hasMedia = $this->relationLoaded('media') ? $this->media->isNotEmpty() : $this->media()->exists();

        if ($hasMedia) {
            $items = collect($this->relationLoaded('media') ? $this->media : $this->media()->orderBy('sort_order', 'asc')->get());
            if (!empty($this->preview_video_url)) {
                $alreadyHasVideo = $items->contains(function ($m) {
                    return ($m->file_path === $this->preview_video_url) || ($m->url === $this->preview_video_url);
                });
                if (!$alreadyHasVideo) {
                    $videoObj = (object)[
                        'id' => 'video-' . $this->id,
                        'media_type' => 'video',
                        'file_path' => $this->preview_video_url,
                        'url' => $this->preview_video_url,
                        'thumbnail_url' => $this->cover_image_url ?: ($items->first()?->thumbnail_url ?: $items->first()?->url),
                        'has_image_thumbnail' => !empty($this->cover_image),
                        'title' => $this->title . ' - Motion Video Preview',
                        'is_video' => true,
                        'aspect_ratio_style' => 'aspect-ratio: 16 / 9;',
                        'sort_order' => $this->category === 'video' ? -1 : $items->count(),
                    ];
                    if ($this->category === 'video') {
                        $items->prepend($videoObj);
                    } else {
                        $items->push($videoObj);
                    }
                }
            }
            return $items;
        }

        // Fallback for legacy skills without skill_media records
        $items = collect();
        $idx = 0;

        if ($this->category === 'video' && !empty($this->preview_video_url)) {
            $items->push((object)[
                'id' => 'video-' . $this->id,
                'media_type' => 'video',
                'file_path' => $this->preview_video_url,
                'url' => $this->preview_video_url,
                'thumbnail_url' => $this->cover_image_url,
                'has_image_thumbnail' => !empty($this->cover_image),
                'title' => $this->title . ' - Motion Video Preview',
                'is_video' => true,
                'aspect_ratio_style' => 'aspect-ratio: 16 / 9;',
                'sort_order' => $idx++,
            ]);
        }

        if (!empty($this->cover_image)) {
            $items->push((object)[
                'id' => 'cover-' . $this->id,
                'media_type' => 'image',
                'file_path' => $this->cover_image_url,
                'url' => $this->cover_image_url,
                'thumbnail_url' => $this->cover_image_url,
                'has_image_thumbnail' => true,
                'title' => $this->title . ' - Primary Cover',
                'is_video' => false,
                'aspect_ratio_style' => '',
                'sort_order' => $idx++,
            ]);
        }

        foreach ($this->preview_image_urls as $prevUrl) {
            $items->push((object)[
                'id' => 'prev-' . $idx . '-' . $this->id,
                'media_type' => 'image',
                'file_path' => $prevUrl,
                'url' => $prevUrl,
                'thumbnail_url' => $prevUrl,
                'has_image_thumbnail' => true,
                'title' => $this->title . ' - Example ' . $idx,
                'is_video' => false,
                'aspect_ratio_style' => '',
                'sort_order' => $idx++,
            ]);
        }

        if ($this->category !== 'video' && !empty($this->preview_video_url)) {
            $items->push((object)[
                'id' => 'video-' . $this->id,
                'media_type' => 'video',
                'file_path' => $this->preview_video_url,
                'url' => $this->preview_video_url,
                'thumbnail_url' => $this->cover_image_url,
                'has_image_thumbnail' => !empty($this->cover_image),
                'title' => $this->title . ' - Motion Video Preview',
                'is_video' => true,
                'aspect_ratio_style' => 'aspect-ratio: 16 / 9;',
                'sort_order' => $idx++,
            ]);
        }

        return $items;
    }

    /**
     * Whether this skill has multiple gallery items
     */
    public function getHasMultipleMediaAttribute(): bool
    {
        return $this->gallery_items->count() > 1;
    }

    /**
     * Tags as array
     */
    public function getTagsArrayAttribute(): array
    {
        if (empty($this->tags)) {
            return [];
        }
        return array_values(array_filter(array_map('trim', explode(',', $this->tags))));
    }
}
