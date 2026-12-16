<?php

namespace App\Console\Commands;

use App\Models\Skill;
use App\Models\SkillHeroCard;
use App\Models\SkillMedia;
use App\Services\SkillMediaStorageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MigrateSkillMediaToS3 extends Command
{
    protected $signature = 'skills:migrate-media-to-s3
                            {--dry-run : Preview files to migrate without uploading or updating the database}
                            {--delete-local : Delete local files after successful S3 upload and DB update}
                            {--include-howto : Also upload public/uploads/skills/How-To-Install.mp4 to S3}';

    protected $description = 'Optimize (WebP/faststart) and migrate local skill images and videos to AWS S3 + CloudFront';

    public function handle(SkillMediaStorageService $storage): int
    {
        if (!$storage->isS3Enabled()) {
            $this->error('S3 is not configured or SKILLS_MEDIA_DISK is set to local. Check AWS_* and SKILLS_MEDIA_DISK in .env.');
            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');
        $deleteLocal = (bool) $this->option('delete-local');

        $this->info(($dryRun ? '[DRY RUN] ' : '') . 'Migrating skill media to S3 (' . config('filesystems.disks.s3.url') . ')...');

        $migrated = 0;
        $skipped = 0;
        $failed = 0;

        // 1. Migrate SkillMedia rows
        $mediaItems = SkillMedia::with('skill:id,slug')->get();
        foreach ($mediaItems as $item) {
            if (empty($item->file_path) || str_starts_with($item->file_path, 'http://') || str_starts_with($item->file_path, 'https://')) {
                $skipped++;
                continue;
            }

            $localFull = $this->resolveLocalPath($item->file_path);
            if (!$localFull) {
                $this->warn("  [MISSING] SkillMedia #{$item->id}: {$item->file_path}");
                $failed++;
                continue;
            }

            $slug = $item->skill->slug ?? ('skill-' . $item->skill_id);
            $isVideo = $item->is_video;

            if ($dryRun) {
                $this->line("  [DRY] SkillMedia #{$item->id} ({$item->media_type}): {$item->file_path}");
                $migrated++;
                continue;
            }

            try {
                if ($isVideo) {
                    $fileName = basename($localFull);
                    $res = $storage->uploadVideo($localFull, 'media', $fileName);
                    $item->file_path = $res['file_path'];
                } else {
                    $baseName = pathinfo($localFull, PATHINFO_FILENAME);
                    $subDir = str_contains($item->file_path, 'covers/') ? 'covers' : 'media';
                    $res = $storage->uploadImage($localFull, $subDir, $baseName);
                    $item->file_path = $res['file_path'];
                    $item->thumbnail_path = $res['thumbnail_path'];
                    if (empty($item->width) && !empty($res['width'])) {
                        $item->width = $res['width'];
                        $item->height = $res['height'];
                        $item->aspect_ratio = $res['aspect_ratio'];
                    }
                }
                $item->save();

                if ($deleteLocal && file_exists($localFull)) {
                    @unlink($localFull);
                }
                $migrated++;
                $this->info("  [OK] SkillMedia #{$item->id} -> {$item->file_path}");
            } catch (\Throwable $e) {
                $failed++;
                $this->error("  [ERR] SkillMedia #{$item->id}: " . $e->getMessage());
            }
        }

        // 2. Migrate Skill cover_image columns
        foreach (Skill::all() as $skill) {
            if (empty($skill->cover_image) || str_starts_with($skill->cover_image, 'http://') || str_starts_with($skill->cover_image, 'https://')) {
                continue;
            }

            $localCover = $this->resolveSkillCoverPath($skill->cover_image);
            if (!$localCover) {
                $this->warn("  [MISSING] Skill #{$skill->id} cover_image: {$skill->cover_image}");
                continue;
            }

            if ($dryRun) {
                $this->line("  [DRY] Skill #{$skill->id} cover: {$skill->cover_image}");
                $migrated++;
                continue;
            }

            try {
                $baseName = pathinfo($localCover, PATHINFO_FILENAME);
                $res = $storage->uploadImage($localCover, 'covers', $baseName);
                $skill->cover_image = $res['file_path'];
                $skill->save();

                if ($deleteLocal && file_exists($localCover)) {
                    @unlink($localCover);
                }
                $migrated++;
                $this->info("  [OK] Skill #{$skill->id} cover -> {$skill->cover_image}");
            } catch (\Throwable $e) {
                $failed++;
                $this->error("  [ERR] Skill #{$skill->id} cover: " . $e->getMessage());
            }
        }

        // 3. Migrate SkillHeroCard images
        foreach (SkillHeroCard::all() as $card) {
            if (empty($card->image_path) || str_starts_with($card->image_path, 'http://') || str_starts_with($card->image_path, 'https://')) {
                continue;
            }

            $localHero = $this->resolveLocalPath($card->image_path);
            if (!$localHero) {
                continue;
            }

            if ($dryRun) {
                $this->line("  [DRY] HeroCard #{$card->position}: {$card->image_path}");
                $migrated++;
                continue;
            }

            try {
                $baseName = pathinfo($localHero, PATHINFO_FILENAME);
                $res = $storage->uploadImage($localHero, 'hero', $baseName);
                $card->image_path = $res['file_path'];
                if (empty($card->width) && !empty($res['width'])) {
                    $card->width = $res['width'];
                    $card->height = $res['height'];
                    $card->aspect_ratio = $res['aspect_ratio'];
                }
                $card->save();

                if ($deleteLocal && str_contains($localHero, 'uploads/skills/hero') && file_exists($localHero)) {
                    @unlink($localHero);
                }
                $migrated++;
                $this->info("  [OK] HeroCard #{$card->position} -> {$card->image_path}");
            } catch (\Throwable $e) {
                $failed++;
                $this->error("  [ERR] HeroCard #{$card->position}: " . $e->getMessage());
            }
        }

        // 4. Optional How-To-Install.mp4
        if ($this->option('include-howto')) {
            $howtoLocal = public_path('uploads/skills/How-To-Install.mp4');
            if (File::exists($howtoLocal)) {
                if ($dryRun) {
                    $this->line("  [DRY] How-To-Install.mp4 -> uploads/skills/How-To-Install.mp4");
                } else {
                    $res = $storage->uploadVideo($howtoLocal, '', 'How-To-Install.mp4');
                    $this->info("  [OK] How-To-Install.mp4 -> {$res['file_path']}");
                    $this->line("  Add to .env: SKILLS_HOWTO_VIDEO_URL=\"{$res['file_path']}\"");
                }
            }
        }

        $this->newLine();
        $this->info("Summary: Migrated={$migrated}, Skipped={$skipped}, Failed={$failed}");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    protected function resolveLocalPath(string $relPath): ?string
    {
        $clean = ltrim(str_replace('public/', '', $relPath), '/');
        $full = public_path($clean);
        return file_exists($full) ? $full : null;
    }

    protected function resolveSkillCoverPath(string $cover): ?string
    {
        $candidates = [
            'uploads/skills/covers/' . $cover,
            'uploads/preview/' . $cover,
            'uploads/skills/media/' . $cover,
            $cover,
        ];
        foreach ($candidates as $rel) {
            $clean = ltrim(str_replace('public/', '', $rel), '/');
            $full = public_path($clean);
            if (file_exists($full)) {
                return $full;
            }
        }
        return null;
    }
}
