<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SkillMediaStorageService
{
    /**
     * Determine whether skill media (images & videos) should be stored on S3 + CloudFront.
     */
    public function isS3Enabled(): bool
    {
        $diskSetting = strtolower((string) env('SKILLS_MEDIA_DISK', 'auto'));
        if (in_array($diskSetting, ['local', 'public'], true)) {
            return false;
        }

        $bucket = config('filesystems.disks.s3.bucket');
        $key = config('filesystems.disks.s3.key');
        $secret = config('filesystems.disks.s3.secret');
        $url = config('filesystems.disks.s3.url');

        return !empty($bucket) && !empty($key) && !empty($secret) && !empty($url);
    }

    /**
     * Build public CDN/S3 URL for a relative S3 key.
     */
    public function s3PublicUrl(string $key): string
    {
        $cleanKey = ltrim($key, '/');
        $baseUrl = rtrim((string) config('filesystems.disks.s3.url'), '/');
        if (!empty($baseUrl)) {
            return $baseUrl . '/' . $cleanKey;
        }

        return Storage::disk('s3')->url($cleanKey);
    }

    /**
     * Optimize and store an uploaded or local image (WebP main + lightweight WebP thumbnail).
     *
     * @param  UploadedFile|string  $source
     * @return array{file_path:string,thumbnail_path:string,width:?int,height:?int,aspect_ratio:?float,storage:string}
     */
    public function uploadImage($source, string $subDir, string $baseName, int $maxWidth = 1600, int $thumbWidth = 600): array
    {
        $isUploaded = $source instanceof UploadedFile;
        $rawPath = $isUploaded ? $source->getRealPath() : (string) $source;
        $origExt = strtolower($isUploaded ? $source->getClientOriginalExtension() : pathinfo($rawPath, PATHINFO_EXTENSION));
        if (empty($origExt)) {
            $origExt = 'jpg';
        }

        $size = @getimagesize($rawPath);
        $width = ($size && !empty($size[0])) ? (int) $size[0] : null;
        $height = ($size && !empty($size[1])) ? (int) $size[1] : null;
        $aspectRatio = ($width && $height && $height > 0) ? round($width / $height, 2) : null;

        $cleanSubDir = trim($subDir, '/');
        $mainTemp = null;
        $thumbTemp = null;
        $mainExt = $origExt;
        $mainMime = $this->guessImageMime($origExt);

        if ($this->canEncodeWebP()) {
            $mainTemp = $this->encodeResizedWebP($rawPath, $maxWidth, 85);
            if ($mainTemp !== null) {
                $mainExt = 'webp';
                $mainMime = 'image/webp';
                $thumbTemp = $this->encodeResizedWebP($rawPath, $thumbWidth, 80);
            }
        }

        $mainFileName = $baseName . '.' . $mainExt;
        $mainKey = 'uploads/skills/' . $cleanSubDir . '/' . $mainFileName;
        $thumbKey = $thumbTemp ? ('uploads/skills/' . $cleanSubDir . '/thumbs/' . $baseName . '-thumb.webp') : $mainKey;

        try {
            if ($this->isS3Enabled()) {
                $mainReadPath = $mainTemp ?: $rawPath;
                $this->putToS3($mainKey, $mainReadPath, $mainMime);

                if ($thumbTemp) {
                    $this->putToS3($thumbKey, $thumbTemp, 'image/webp');
                }

                return [
                    'file_path' => $this->s3PublicUrl($mainKey),
                    'thumbnail_path' => $this->s3PublicUrl($thumbKey),
                    'width' => $width,
                    'height' => $height,
                    'aspect_ratio' => $aspectRatio,
                    'storage' => 's3',
                ];
            }

            // Local fallback
            $localDir = public_path('uploads/skills/' . $cleanSubDir);
            if (!File::exists($localDir)) {
                File::makeDirectory($localDir, 0755, true);
            }

            if ($mainTemp) {
                @copy($mainTemp, $localDir . '/' . $mainFileName);
            } elseif ($isUploaded) {
                $source->move($localDir, $mainFileName);
            } else {
                @copy($rawPath, $localDir . '/' . $mainFileName);
            }

            if ($thumbTemp) {
                $localThumbDir = $localDir . '/thumbs';
                if (!File::exists($localThumbDir)) {
                    File::makeDirectory($localThumbDir, 0755, true);
                }
                @copy($thumbTemp, $localThumbDir . '/' . $baseName . '-thumb.webp');
            }

            return [
                'file_path' => $mainKey,
                'thumbnail_path' => $thumbKey,
                'width' => $width,
                'height' => $height,
                'aspect_ratio' => $aspectRatio,
                'storage' => 'local',
            ];
        } finally {
            if ($mainTemp && file_exists($mainTemp)) {
                @unlink($mainTemp);
            }
            if ($thumbTemp && file_exists($thumbTemp)) {
                @unlink($thumbTemp);
            }
        }
    }

    /**
     * Store an uploaded or local video (applying ffmpeg faststart when available).
     *
     * @param  UploadedFile|string  $source
     * @return array{file_path:string,thumbnail_path:?string,storage:string}
     */
    public function uploadVideo($source, string $subDir, string $fileName): array
    {
        $isUploaded = $source instanceof UploadedFile;
        $rawPath = $isUploaded ? $source->getRealPath() : (string) $source;
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $mime = $this->guessVideoMime($ext);
        $cleanSubDir = trim($subDir, '/');
        $key = 'uploads/skills/' . $cleanSubDir . '/' . $fileName;

        $faststartTemp = $this->remuxFaststart($rawPath, $ext);
        $readPath = $faststartTemp ?: $rawPath;

        try {
            if ($this->isS3Enabled()) {
                $this->putToS3($key, $readPath, $mime);

                return [
                    'file_path' => $this->s3PublicUrl($key),
                    'thumbnail_path' => null,
                    'storage' => 's3',
                ];
            }

            $localDir = public_path('uploads/skills/' . $cleanSubDir);
            if (!File::exists($localDir)) {
                File::makeDirectory($localDir, 0755, true);
            }

            if ($faststartTemp) {
                @copy($faststartTemp, $localDir . '/' . $fileName);
            } elseif ($isUploaded) {
                $source->move($localDir, $fileName);
            } else {
                @copy($rawPath, $localDir . '/' . $fileName);
            }

            return [
                'file_path' => $key,
                'thumbnail_path' => null,
                'storage' => 'local',
            ];
        } finally {
            if ($faststartTemp && file_exists($faststartTemp)) {
                @unlink($faststartTemp);
            }
        }
    }

    /**
     * Safely delete a skill media asset from S3 or local public storage.
     */
    public function deletePath(?string $path): void
    {
        if (empty($path)) {
            return;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            $s3Url = rtrim((string) config('filesystems.disks.s3.url'), '/');
            $bucket = (string) config('filesystems.disks.s3.bucket');
            $isOurCdn = (!empty($s3Url) && str_starts_with($path, $s3Url))
                || (!empty($bucket) && str_contains($path, $bucket . '.s3'));

            if ($isOurCdn) {
                $key = ltrim((string) parse_url($path, PHP_URL_PATH), '/');
                if ($key !== '') {
                    try {
                        Storage::disk('s3')->delete($key);
                    } catch (\Throwable $e) {
                        Log::warning('Failed to delete S3 skill media: ' . $key . ' - ' . $e->getMessage());
                    }
                }
            }
            return;
        }

        $cleanRel = ltrim(str_replace('public/', '', $path), '/');
        if ($cleanRel === '') {
            return;
        }

        $fullPath = public_path($cleanRel);
        if (File::exists($fullPath)) {
            @File::delete($fullPath);
        }
    }

    protected function putToS3(string $key, string $localFilePath, string $contentType): void
    {
        $stream = fopen($localFilePath, 'rb');
        if ($stream === false) {
            throw new \RuntimeException('Unable to open file for S3 upload: ' . $localFilePath);
        }

        try {
            Storage::disk('s3')->put($key, $stream, [
                'ContentType' => $contentType,
                'CacheControl' => 'public, max-age=31536000, immutable',
            ]);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }
    }

    protected function canEncodeWebP(): bool
    {
        return extension_loaded('gd') && function_exists('imagecreatefromstring') && function_exists('imagewebp');
    }

    protected function encodeResizedWebP(string $filePath, int $maxWidth, int $quality): ?string
    {
        $rawBytes = @file_get_contents($filePath);
        if ($rawBytes === false) {
            return null;
        }

        $srcImg = @imagecreatefromstring($rawBytes);
        if (!$srcImg) {
            return null;
        }

        $origW = imagesx($srcImg);
        $origH = imagesy($srcImg);
        if ($origW <= 0 || $origH <= 0) {
            imagedestroy($srcImg);
            return null;
        }

        $targetImg = $srcImg;
        if ($origW > $maxWidth) {
            $newW = $maxWidth;
            $newH = max(1, (int) round(($origH / $origW) * $newW));
            $resized = imagecreatetruecolor($newW, $newH);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
            imagefilledrectangle($resized, 0, 0, $newW, $newH, $transparent);
            imagecopyresampled($resized, $srcImg, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            $targetImg = $resized;
        } else {
            imagepalettetotruecolor($targetImg);
            imagealphablending($targetImg, true);
            imagesavealpha($targetImg, true);
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'skill_webp_');
        $ok = @imagewebp($targetImg, $tmpFile, $quality);

        if ($targetImg !== $srcImg) {
            imagedestroy($targetImg);
        }
        imagedestroy($srcImg);

        if (!$ok || !file_exists($tmpFile) || filesize($tmpFile) === 0) {
            if ($tmpFile && file_exists($tmpFile)) {
                @unlink($tmpFile);
            }
            return null;
        }

        return $tmpFile;
    }

    protected function remuxFaststart(string $inputPath, string $ext): ?string
    {
        if (!in_array($ext, ['mp4', 'mov', 'm4v'], true) || !function_exists('exec')) {
            return null;
        }

        $disabled = array_map('trim', explode(',', (string) ini_get('disable_functions')));
        if (in_array('exec', $disabled, true)) {
            return null;
        }

        $ffmpegBin = $this->findFfmpegBinary();
        if (!$ffmpegBin) {
            return null;
        }

        $tmpOut = tempnam(sys_get_temp_dir(), 'skill_vid_') . '.mp4';
        $cmd = escapeshellcmd($ffmpegBin)
            . ' -y -i ' . escapeshellarg($inputPath)
            . ' -c copy -movflags +faststart '
            . escapeshellarg($tmpOut) . ' 2>&1';

        @exec($cmd, $output, $exitCode);
        if ($exitCode === 0 && file_exists($tmpOut) && filesize($tmpOut) > 0) {
            return $tmpOut;
        }

        if (file_exists($tmpOut)) {
            @unlink($tmpOut);
        }
        return null;
    }

    protected function findFfmpegBinary(): ?string
    {
        static $cached = false;
        if ($cached !== false) {
            return $cached;
        }

        $checkCmd = DIRECTORY_SEPARATOR === '\\' ? 'where.exe ffmpeg 2>NUL' : 'command -v ffmpeg 2>/dev/null';
        @exec($checkCmd, $lines, $code);
        $cached = ($code === 0 && !empty($lines[0])) ? trim($lines[0]) : null;
        return $cached;
    }

    protected function guessImageMime(string $ext): string
    {
        return match ($ext) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            default => 'image/jpeg',
        };
    }

    protected function guessVideoMime(string $ext): string
    {
        return match ($ext) {
            'webm' => 'video/webm',
            'mov' => 'video/quicktime',
            'm4v' => 'video/x-m4v',
            default => 'video/mp4',
        };
    }
}
