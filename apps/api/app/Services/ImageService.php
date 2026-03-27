<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Store an uploaded image, converting to WebP if applicable.
     *
     * @param UploadedFile $file The uploaded file
     * @param string $directory The storage directory
     * @param string $disk The storage disk
     * @param int $quality WebP quality (1-100)
     * @return array{path: string, mime_type: string, size: int, extension: string}
     */
    public static function storeAsWebP(
        UploadedFile $file,
        string $directory,
        string $disk = 'public',
        int $quality = 85
    ): array {
        $mimeType = $file->getMimeType();
        $uuid = Str::uuid();

        // Check if this is an image that should be converted to WebP
        $convertibleTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        $isConvertible = in_array($mimeType, $convertibleTypes);

        if ($isConvertible) {
            $webpData = self::convertToWebP($file->getPathname(), $mimeType, $quality);

            if ($webpData !== false) {
                $fileName = $uuid . '.webp';
                $path = rtrim($directory, '/') . '/' . $fileName;

                Storage::disk($disk)->put($path, $webpData);

                return [
                    'path' => $path,
                    'mime_type' => 'image/webp',
                    'size' => strlen($webpData),
                    'extension' => 'webp',
                ];
            }
        }

        // Fallback: store original file
        $extension = $file->getClientOriginalExtension();
        $fileName = $uuid . '.' . $extension;
        $path = $file->storeAs($directory, $fileName, ['disk' => $disk]);

        return [
            'path' => $path,
            'mime_type' => $mimeType,
            'size' => $file->getSize(),
            'extension' => $extension,
        ];
    }

    /**
     * Convert image to WebP format using GD.
     *
     * @param string $sourcePath Path to the source image
     * @param string $mimeType MIME type of the source image
     * @param int $quality WebP quality (1-100)
     * @return string|false WebP binary data or false on failure
     */
    public static function convertToWebP(string $sourcePath, string $mimeType, int $quality = 85): string|false
    {
        // Create image resource based on type (use global namespace for GD functions)
        $image = match ($mimeType) {
            'image/jpeg', 'image/jpg' => @\imagecreatefromjpeg($sourcePath),
            'image/png' => @\imagecreatefrompng($sourcePath),
            default => false,
        };

        if (!$image) {
            return false;
        }

        // Preserve transparency for PNG
        if ($mimeType === 'image/png') {
            \imagepalettetotruecolor($image);
            \imagealphablending($image, true);
            \imagesavealpha($image, true);
        }

        // Capture WebP output to string
        ob_start();
        $success = \imagewebp($image, null, $quality);
        $webpData = ob_get_clean();

        // Free memory
        \imagedestroy($image);

        return $success ? $webpData : false;
    }
}
