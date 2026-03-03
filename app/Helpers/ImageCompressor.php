<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;

class ImageCompressor
{
    /**
     * Compress and resize an uploaded image, then move it to destination.
     *
     * @param UploadedFile $file      The uploaded file
     * @param string       $destDir   Destination directory (e.g. 'Uploads/')
     * @param string       $filename  The filename to save as
     * @param int          $maxWidth  Max width in pixels (default 800)
     * @param int          $quality   JPEG quality 1-100 (default 80)
     * @return bool
     */
    public static function compressAndMove(UploadedFile $file, string $destDir, string $filename, int $maxWidth = 800, int $quality = 80): bool
    {
        $destPath = public_path(rtrim($destDir, '/') . '/' . $filename);

        // Ensure directory exists
        $dir = dirname($destPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $tmpPath = $file->getRealPath();
        $info = @getimagesize($tmpPath);

        // If not a valid image or GD not available, fall back to simple move
        if (!$info || !function_exists('imagecreatefromjpeg')) {
            $file->move($destDir, $filename);
            return true;
        }

        [$origW, $origH, $type] = $info;

        // Load image based on type
        $img = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($tmpPath),
            IMAGETYPE_PNG  => @imagecreatefrompng($tmpPath),
            IMAGETYPE_WEBP => @imagecreatefromwebp($tmpPath),
            IMAGETYPE_GIF  => @imagecreatefromgif($tmpPath),
            default        => null,
        };

        if (!$img) {
            $file->move($destDir, $filename);
            return true;
        }

        // Resize if wider than maxWidth
        if ($origW > $maxWidth) {
            $newW = $maxWidth;
            $newH = (int) round($origH * ($maxWidth / $origW));
            $resized = imagecreatetruecolor($newW, $newH);

            // Preserve transparency for PNG/GIF
            if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_GIF) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
                imagefilledrectangle($resized, 0, 0, $newW, $newH, $transparent);
            }

            imagecopyresampled($resized, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagedestroy($img);
            $img = $resized;
        }

        // Save compressed
        $saved = match ($type) {
            IMAGETYPE_JPEG => imagejpeg($img, $destPath, $quality),
            IMAGETYPE_PNG  => imagepng($img, $destPath, 8),
            IMAGETYPE_WEBP => imagewebp($img, $destPath, $quality),
            IMAGETYPE_GIF  => imagegif($img, $destPath),
            default        => false,
        };

        imagedestroy($img);

        // Fallback if save failed
        if (!$saved) {
            $file->move($destDir, $filename);
        }

        return true;
    }

    /**
     * Compress and store an uploaded image to Laravel storage disk.
     * Used for event images that go through Storage::storeAs().
     *
     * @param UploadedFile $file       The uploaded file
     * @param string       $storagePath Storage path (e.g. 'public/event/')
     * @param string       $filename   The filename to save as
     * @param int          $maxWidth   Max width in pixels (default 1200)
     * @param int          $quality    JPEG quality 1-100 (default 80)
     * @return bool
     */
    public static function compressAndStore(UploadedFile $file, string $storagePath, string $filename, int $maxWidth = 1200, int $quality = 80): bool
    {
        $destDir = storage_path('app/' . rtrim($storagePath, '/'));
        $destPath = $destDir . '/' . $filename;

        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $tmpPath = $file->getRealPath();
        $info = @getimagesize($tmpPath);

        if (!$info || !function_exists('imagecreatefromjpeg')) {
            $file->storeAs($storagePath, $filename);
            return true;
        }

        [$origW, $origH, $type] = $info;

        $img = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($tmpPath),
            IMAGETYPE_PNG  => @imagecreatefrompng($tmpPath),
            IMAGETYPE_WEBP => @imagecreatefromwebp($tmpPath),
            IMAGETYPE_GIF  => @imagecreatefromgif($tmpPath),
            default        => null,
        };

        if (!$img) {
            $file->storeAs($storagePath, $filename);
            return true;
        }

        if ($origW > $maxWidth) {
            $newW = $maxWidth;
            $newH = (int) round($origH * ($maxWidth / $origW));
            $resized = imagecreatetruecolor($newW, $newH);

            if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_GIF) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
                imagefilledrectangle($resized, 0, 0, $newW, $newH, $transparent);
            }

            imagecopyresampled($resized, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagedestroy($img);
            $img = $resized;
        }

        $saved = match ($type) {
            IMAGETYPE_JPEG => imagejpeg($img, $destPath, $quality),
            IMAGETYPE_PNG  => imagepng($img, $destPath, 8),
            IMAGETYPE_WEBP => imagewebp($img, $destPath, $quality),
            IMAGETYPE_GIF  => imagegif($img, $destPath),
            default        => false,
        };

        imagedestroy($img);

        if (!$saved) {
            $file->storeAs($storagePath, $filename);
        }

        return true;
    }
}
