<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SkillMedia extends Model
{
    use HasFactory;

    protected $table = 'skill_media';

    protected $fillable = [
        'skill_id',
        'media_type',
        'file_path',
        'thumbnail_path',
        'title',
        'width',
        'height',
        'aspect_ratio',
        'sort_order',
    ];

    protected $casts = [
        'width' => 'integer',
        'height' => 'integer',
        'sort_order' => 'integer',
    ];

    public function skill()
    {
        return $this->belongsTo(Skill::class, 'skill_id');
    }

    /**
     * Absolute URL to the media file
     */
    public function getUrlAttribute(): string
    {
        if (empty($this->file_path)) {
            return '';
        }

        if (str_starts_with($this->file_path, 'http://') || str_starts_with($this->file_path, 'https://')) {
            return $this->file_path;
        }

        $clean = ltrim($this->file_path, '/');
        if (str_starts_with($clean, 'public/')) {
            return url($clean);
        }

        return url('public/' . $clean);
    }

    /**
     * Absolute URL to the thumbnail (or null if none)
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        if (!empty($this->thumbnail_path)) {
            $pathOnly = parse_url($this->thumbnail_path, PHP_URL_PATH) ?: $this->thumbnail_path;
            $ext = strtolower(pathinfo($pathOnly, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'avif'])) {
                if (str_starts_with($this->thumbnail_path, 'http://') || str_starts_with($this->thumbnail_path, 'https://')) {
                    return $this->thumbnail_path;
                }
                $clean = ltrim($this->thumbnail_path, '/');
                return str_starts_with($clean, 'public/') ? url($clean) : url('public/' . $clean);
            }
        }

        return null;
    }

    /**
     * Whether this media item has a genuine image thumbnail (not a video URL)
     */
    public function getHasImageThumbnailAttribute(): bool
    {
        $thumb = $this->thumbnail_url;
        if (empty($thumb)) {
            return false;
        }
        $pathOnly = parse_url($thumb, PHP_URL_PATH) ?: $thumb;
        $ext = strtolower(pathinfo($pathOnly, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'avif']);
    }

    /**
     * CSS Aspect Ratio style string
     */
    public function getAspectRatioStyleAttribute(): string
    {
        if ($this->width && $this->height) {
            return "aspect-ratio: {$this->width} / {$this->height};";
        }

        if (!empty($this->aspect_ratio)) {
            $parts = explode(':', $this->aspect_ratio);
            if (count($parts) === 2 && is_numeric($parts[0]) && is_numeric($parts[1])) {
                return "aspect-ratio: {$parts[0]} / {$parts[1]};";
            }
        }

        return '';
    }

    /**
     * Whether this media item is a video
     */
    public function getIsVideoAttribute(): bool
    {
        if ($this->media_type === 'video') {
            return true;
        }
        if (!empty($this->file_path)) {
            $pathOnly = parse_url($this->file_path, PHP_URL_PATH) ?: $this->file_path;
            $ext = strtolower(pathinfo($pathOnly, PATHINFO_EXTENSION));
            return in_array($ext, ['mp4', 'webm', 'mov', 'm4v', 'ogg', 'mkv', 'avi']);
        }
        return false;
    }

    /**
     * Cached image dimensions [width, height] for local skill media paths to avoid repeated disk getimagesize() calls.
     */
    public static function getCachedDimensions(?string $filePath): ?array
    {
        if (empty($filePath) || str_starts_with($filePath, 'http://') || str_starts_with($filePath, 'https://')) {
            return null;
        }

        $cleanRel = ltrim(str_replace('public/', '', $filePath), '/');
        if ($cleanRel === '') {
            return null;
        }

        static $memo = [];
        if (array_key_exists($cleanRel, $memo)) {
            return $memo[$cleanRel];
        }

        $dims = Cache::remember('skill_img_dim_' . md5($cleanRel), 86400, function () use ($cleanRel) {
            $fullPath = public_path($cleanRel);
            if (!file_exists($fullPath)) {
                return null;
            }
            $sz = @getimagesize($fullPath);
            if ($sz && !empty($sz[0]) && !empty($sz[1])) {
                return [(int) $sz[0], (int) $sz[1]];
            }
            return null;
        });

        return $memo[$cleanRel] = $dims;
    }
}
