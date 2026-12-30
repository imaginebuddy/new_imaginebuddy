<?php

namespace App\Services;

use App\Models\Skill;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;
use Exception;

class SkillZipVaultService
{
    /**
     * Private storage folder inside storage/app
     */
    protected const STORAGE_DIRECTORY = 'private/skills_zips';

    /**
     * Max allowed uncompressed size in bytes (1 GB)
     */
    protected const MAX_UNCOMPRESSED_BYTES = 1073741824;

    /**
     * Dangerous file extensions that should never be inside a Skill ZIP pack
     */
    protected const FORBIDDEN_EXTENSIONS = [
        'php', 'phtml', 'php3', 'php4', 'php5', 'phps', 'phar',
        'exe', 'bat', 'sh', 'cmd', 'vbs', 'com', 'msi', 'jsp',
        'asp', 'aspx', 'cgi', 'pl'
    ];

    /**
     * Store and validate an uploaded skill ZIP archive
     *
     * @param UploadedFile $file
     * @return array [storage_path, original_name, file_size]
     * @throws Exception
     */
    public function storeZip(UploadedFile $file): array
    {
        // 1. Basic validation
        $extension = strtolower($file->getClientOriginalExtension());
        if ($extension !== 'zip') {
            throw new Exception('Invalid file format. Only .zip archives are permitted.');
        }

        // 2. Validate ZIP structure & security inspection using ZipArchive
        $this->inspectArchive($file->getRealPath(), $file->getSize());

        // 3. Ensure target directory exists in storage
        $fullStorageDir = storage_path('app/' . self::STORAGE_DIRECTORY);
        if (!file_exists($fullStorageDir)) {
            mkdir($fullStorageDir, 0755, true);
        }

        // 4. Generate unique randomized storage filename
        $uuid = (string) Str::uuid();
        $storageFileName = $uuid . '.zip';
        $relativeStoragePath = self::STORAGE_DIRECTORY . '/' . $storageFileName;

        // 5. Store file securely in private local storage
        $file->storeAs(self::STORAGE_DIRECTORY, $storageFileName, 'local');

        return [
            'storage_path' => $relativeStoragePath,
            'original_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
        ];
    }

    /**
     * Inspect archive for ZIP bombs, directory traversal and executable payloads
     *
     * @param string $filePath
     * @param int $compressedSize
     * @throws Exception
     */
    protected function inspectArchive(string $filePath, int $compressedSize): void
    {
        $zip = new ZipArchive();
        $res = $zip->open($filePath, ZipArchive::CHECKCONS);

        if ($res !== true) {
            throw new Exception('Corrupted or invalid ZIP file archive.');
        }

        $totalUncompressed = 0;
        $fileCount = $zip->numFiles;

        if ($fileCount > 5000) {
            $zip->close();
            throw new Exception('The archive contains too many files (' . $fileCount . '). Max allowed is 5,000 files.');
        }

        for ($i = 0; $i < $fileCount; $i++) {
            $stat = $zip->statIndex($i);
            if (!$stat) {
                continue;
            }

            $entryName = $stat['name'];
            $entrySize = $stat['size'];
            $totalUncompressed += $entrySize;

            // Check Directory Traversal
            if (str_contains($entryName, '../') || str_contains($entryName, '..\\')) {
                $zip->close();
                throw new Exception('Security violation: ZIP archive contains illegal path traversal ("..").');
            }

            // Check Forbidden Extensions
            $entryExt = strtolower(pathinfo($entryName, PATHINFO_EXTENSION));
            if (in_array($entryExt, self::FORBIDDEN_EXTENSIONS)) {
                $zip->close();
                throw new Exception('Security violation: Archive contains forbidden executable extension: .' . $entryExt);
            }
        }

        // Check for decompression bomb (ratio > 20x or > MAX_UNCOMPRESSED_BYTES)
        if ($totalUncompressed > self::MAX_UNCOMPRESSED_BYTES) {
            $zip->close();
            throw new Exception('Decompression bomb protection: Archive uncompressed size exceeds allowable safety limits.');
        }

        if ($compressedSize > 0 && ($totalUncompressed / $compressedSize) > 25) {
            $zip->close();
            throw new Exception('Decompression bomb protection: Uncompressed compression ratio is abnormally high.');
        }

        $zip->close();
    }

    /**
     * Safely delete a ZIP file from storage
     */
    public function deleteZip(?string $storagePath): void
    {
        if (empty($storagePath)) {
            return;
        }

        if (Storage::disk('local')->exists($storagePath)) {
            Storage::disk('local')->delete($storagePath);
        }

        if (Storage::disk('default')->exists($storagePath)) {
            Storage::disk('default')->delete($storagePath);
        }

        $localPath = storage_path('app/' . $storagePath);
        if (file_exists($localPath)) {
            @unlink($localPath);
        }

        $publicPath = public_path($storagePath);
        if (file_exists($publicPath)) {
            @unlink($publicPath);
        }
    }

    /**
     * Resolve the storage disk and path for a skill ZIP, or null if missing.
     */
    public function resolveStorageDisk(Skill $skill): ?string
    {
        $storagePath = $skill->zip_file_path;
        if (empty($storagePath)) {
            return null;
        }

        if (Storage::disk('local')->exists($storagePath) || file_exists(storage_path('app/' . $storagePath))) {
            return 'local';
        }

        if (Storage::disk('default')->exists($storagePath) || file_exists(public_path($storagePath))) {
            return 'default';
        }

        return null;
    }

    /**
     * Check whether the skill ZIP file exists in vault storage.
     */
    public function hasZipFile(Skill $skill): bool
    {
        return $this->resolveStorageDisk($skill) !== null;
    }

    /**
     * Stream download response without revealing real server disk paths
     */
    public function downloadResponse(Skill $skill): StreamedResponse
    {
        $storagePath = $skill->zip_file_path;
        $disk = $this->resolveStorageDisk($skill);

        if ($disk === null) {
            abort(404, 'The requested skill archive file was not found in vault storage.');
        }

        // Use the exact uploaded ZIP file name (e.g. v2-update-latest-poster-creator.zip)
        // If empty, fallback to clean ImagineBuddy naming: imaginebuddy-skill-{slug}-v{version}.zip
        $downloadFilename = !empty($skill->zip_file_name)
            ? $skill->zip_file_name
            : ('imaginebuddy-skill-' . Str::slug($skill->title) . '-v' . ($skill->version ?: '1.0') . '.zip');

        if (!str_ends_with(strtolower($downloadFilename), '.zip')) {
            $downloadFilename .= '.zip';
        }

        return Storage::disk($disk)->download($storagePath, $downloadFilename, [
            'Content-Type' => 'application/zip',
            'Cache-Control' => 'private, no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
