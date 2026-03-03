<?php
/**
 * Bulk Image Compressor for EX-SGHS Registration
 * Resizes and compresses student photos to reduce page load times.
 * Run once via browser: https://ex-students-sghs.org/compress_images.php
 * DELETE this file after running!
 */

set_time_limit(0);
ini_set('memory_limit', '512M');

$dirs = [
    __DIR__ . '/Uploads',
    __DIR__ . '/storage/event',
];

$maxWidth = 600;    // Max width in pixels
$quality  = 75;     // JPEG quality (1-100)

$processed = 0;
$skipped   = 0;
$errors    = 0;
$savedBytes = 0;

echo "<pre>\n";
echo "=== EX-SGHS Image Compression Tool ===\n\n";

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        echo "Directory not found: $dir\n";
        continue;
    }

    echo "Processing: $dir\n";
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS)
    );

    foreach ($files as $file) {
        $path = $file->getPathname();
        $ext  = strtolower($file->getExtension());

        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            continue;
        }

        $originalSize = filesize($path);

        // Skip already small files (under 100KB)
        if ($originalSize < 100 * 1024) {
            $skipped++;
            continue;
        }

        try {
            $info = getimagesize($path);
            if (!$info) {
                $skipped++;
                continue;
            }

            list($origW, $origH, $type) = $info;

            // Load image
            switch ($type) {
                case IMAGETYPE_JPEG:
                    $img = imagecreatefromjpeg($path);
                    break;
                case IMAGETYPE_PNG:
                    $img = imagecreatefrompng($path);
                    break;
                case IMAGETYPE_WEBP:
                    $img = imagecreatefromwebp($path);
                    break;
                default:
                    $skipped++;
                    continue 2;
            }

            if (!$img) {
                $skipped++;
                continue;
            }

            // Resize if wider than maxWidth
            if ($origW > $maxWidth) {
                $newW = $maxWidth;
                $newH = (int) round($origH * ($maxWidth / $origW));
                $resized = imagecreatetruecolor($newW, $newH);

                // Preserve transparency for PNG
                if ($type === IMAGETYPE_PNG) {
                    imagealphablending($resized, false);
                    imagesavealpha($resized, true);
                }

                imagecopyresampled($resized, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
                imagedestroy($img);
                $img = $resized;
            }

            // Save compressed
            switch ($type) {
                case IMAGETYPE_JPEG:
                    imagejpeg($img, $path, $quality);
                    break;
                case IMAGETYPE_PNG:
                    imagepng($img, $path, 8); // 0-9, higher = more compression
                    break;
                case IMAGETYPE_WEBP:
                    imagewebp($img, $path, $quality);
                    break;
            }

            imagedestroy($img);

            $newSize = filesize($path);
            $saved   = $originalSize - $newSize;

            if ($saved > 0) {
                $savedBytes += $saved;
                $processed++;
                $pct = round(($saved / $originalSize) * 100);
                echo "  ✓ " . basename($path) . " — " . formatSize($originalSize) . " → " . formatSize($newSize) . " (-{$pct}%)\n";
            } else {
                $skipped++;
            }

            // Flush output periodically
            if ($processed % 50 === 0) {
                flush();
                ob_flush();
            }

        } catch (Exception $e) {
            $errors++;
            echo "  ✗ " . basename($path) . " — Error: " . $e->getMessage() . "\n";
        }
    }
}

echo "\n=== Summary ===\n";
echo "Compressed: $processed files\n";
echo "Skipped: $skipped files (already small or unsupported)\n";
echo "Errors: $errors\n";
echo "Total saved: " . formatSize($savedBytes) . "\n";
echo "\n⚠️  DELETE this file now for security!\n";
echo "</pre>";

function formatSize($bytes) {
    if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
    if ($bytes >= 1024) return round($bytes / 1024, 1) . ' KB';
    return $bytes . ' B';
}
