<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class ImageOptimizer
{
    public const MAX_DIMENSION = 900;
    public const THUMB_SIZE = 400;
    public const JPEG_QUALITY = 82;
    public const WEBP_QUALITY = 80;

    /**
     * Simpan file upload dengan resize, kompresi progresif, WebP, dan thumbnail.
     */
    public static function storeUpload(UploadedFile $file, string $directory): string
    {
        self::ensureDirectories($directory);

        $mime = strtolower((string) $file->getMimeType());
        $isPng = $mime === 'image/png';
        $ext = $isPng ? 'png' : 'jpg';
        $baseName = uniqid('img');
        $filename = $baseName . '.' . $ext;
        $targetPath = $directory . DIRECTORY_SEPARATOR . $filename;

        if (! extension_loaded('gd')) {
            $fallbackExt = strtolower($file->extension() ?: $ext);
            $fallbackName = $baseName . '.' . $fallbackExt;
            $file->move($directory, $fallbackName);

            return $fallbackName;
        }

        $image = self::loadImage($file->getRealPath(), $mime);
        if (! $image) {
            $fallbackExt = strtolower($file->extension() ?: $ext);
            $fallbackName = $baseName . '.' . $fallbackExt;
            $file->move($directory, $fallbackName);

            return $fallbackName;
        }

        $image = self::fixOrientation($image, $file->getRealPath(), $mime);
        self::writeVariants($image, $directory, $baseName, $ext);
        imagedestroy($image);

        // Pastikan file utama benar-benar terbentuk; jika gagal, fallback simpan langsung.
        if (! is_file($targetPath)) {
            $file->move($directory, $filename);
        }

        return $filename;
    }

    /**
     * Optimasi gambar yang sudah ada di folder (resize jika terlalu besar, buat WebP & thumbnail).
     *
     * @return array{original_bytes: int, optimized_bytes: int, webp_bytes: int, thumb_bytes: int}|null
     */
    public static function optimizeExisting(string $filename, string $directory): ?array
    {
        $filename = basename($filename);
        $sourcePath = $directory . DIRECTORY_SEPARATOR . $filename;

        if (! extension_loaded('gd') || ! is_file($sourcePath)) {
            return null;
        }

        $info = @getimagesize($sourcePath);
        if (! $info || empty($info['mime'])) {
            return null;
        }

        $originalBytes = filesize($sourcePath) ?: 0;
        $mime = strtolower($info['mime']);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $baseName = pathinfo($filename, PATHINFO_FILENAME);

        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return null;
        }

        self::ensureDirectories($directory);

        $image = self::loadImage($sourcePath, $mime);
        if (! $image) {
            return null;
        }

        $image = self::fixOrientation($image, $sourcePath, $mime);
        $saveExt = $ext === 'png' ? 'png' : ($ext === 'webp' ? 'webp' : $ext);

        self::writeVariants($image, $directory, $baseName, $saveExt, keepSmallerOriginal: true);
        imagedestroy($image);

        clearstatcache(true, $sourcePath);
        $webpPath = $directory . DIRECTORY_SEPARATOR . $baseName . '.webp';
        $thumbWebpPath = $directory . DIRECTORY_SEPARATOR . 'thumbs' . DIRECTORY_SEPARATOR . $baseName . '.webp';
        $thumbFallbackPath = $directory . DIRECTORY_SEPARATOR . 'thumbs' . DIRECTORY_SEPARATOR . $filename;

        return [
            'original_bytes' => $originalBytes,
            'optimized_bytes' => is_file($sourcePath) ? (filesize($sourcePath) ?: 0) : 0,
            'webp_bytes' => is_file($webpPath) ? (filesize($webpPath) ?: 0) : 0,
            'thumb_bytes' => is_file($thumbWebpPath)
                ? (filesize($thumbWebpPath) ?: 0)
                : (is_file($thumbFallbackPath) ? (filesize($thumbFallbackPath) ?: 0) : 0),
        ];
    }

    /**
     * Optimasi seluruh gambar di dalam direktori.
     *
     * @return array<string, array{original_bytes: int, optimized_bytes: int, webp_bytes: int, thumb_bytes: int}>
     */
    public static function optimizeDirectory(string $directory): array
    {
        $results = [];
        if (! is_dir($directory)) {
            return $results;
        }

        foreach (scandir($directory) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..' || $entry === 'thumbs') {
                continue;
            }
            $full = $directory . DIRECTORY_SEPARATOR . $entry;
            if (! is_file($full)) {
                continue;
            }
            $ext = strtolower(pathinfo($entry, PATHINFO_EXTENSION));
            if (! in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
                continue;
            }
            $stats = self::optimizeExisting($entry, $directory);
            if ($stats !== null) {
                $results[$entry] = $stats;
            }
        }

        return $results;
    }

    /**
     * Hapus gambar utama beserta versi WebP dan thumbnail-nya.
     */
    public static function delete(?string $filename, string $directory): void
    {
        if (! $filename) {
            return;
        }

        $filename = basename($filename);
        $baseName = pathinfo($filename, PATHINFO_FILENAME);

        $paths = [
            $directory . DIRECTORY_SEPARATOR . $filename,
            $directory . DIRECTORY_SEPARATOR . $baseName . '.webp',
            $directory . DIRECTORY_SEPARATOR . 'thumbs' . DIRECTORY_SEPARATOR . $filename,
            $directory . DIRECTORY_SEPARATOR . 'thumbs' . DIRECTORY_SEPARATOR . $baseName . '.webp',
        ];

        foreach (array_unique($paths) as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    private static function ensureDirectories(string $directory): void
    {
        if (! is_dir($directory)) {
            @mkdir($directory, 0755, true);
        }
        $thumbDir = $directory . DIRECTORY_SEPARATOR . 'thumbs';
        if (! is_dir($thumbDir)) {
            @mkdir($thumbDir, 0755, true);
        }
    }

    private static function loadImage(string $path, string $mime): ?\GdImage
    {
        $img = match ($mime) {
            'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default => false,
        };

        if (! $img instanceof \GdImage) {
            return null;
        }

        if (! imageistruecolor($img)) {
            imagepalettetotruecolor($img);
        }

        return $img;
    }

    private static function fixOrientation(\GdImage $image, string $path, string $mime): \GdImage
    {
        if (! in_array($mime, ['image/jpeg', 'image/jpg'], true) || ! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $orientation = (int) ($exif['Orientation'] ?? 1);

        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => null,
        };

        if ($rotated instanceof \GdImage) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }

    private static function writeVariants(\GdImage $source, string $directory, string $baseName, string $ext, bool $keepSmallerOriginal = false): void
    {
        $preserveAlpha = $ext === 'png';
        $srcW = imagesx($source);
        $srcH = imagesy($source);
        $wasResized = max($srcW, $srcH) > self::MAX_DIMENSION;

        // 1. Versi utama teroptimasi (maks 900px, proporsional)
        $main = self::resizeFit($source, self::MAX_DIMENSION, $preserveAlpha);
        $mainPath = $directory . DIRECTORY_SEPARATOR . $baseName . '.' . $ext;

        if ($keepSmallerOriginal && ! $wasResized && is_file($mainPath)) {
            $tmpPath = $mainPath . '.tmp';
            self::saveFile($main, $tmpPath, $ext);
            if (is_file($tmpPath) && (filesize($tmpPath) ?: PHP_INT_MAX) < (filesize($mainPath) ?: 0)) {
                @rename($tmpPath, $mainPath);
            } else {
                @unlink($tmpPath);
            }
        } else {
            self::saveFile($main, $mainPath, $ext);
        }

        if (function_exists('imagewebp') && $ext !== 'webp') {
            self::saveFile($main, $directory . DIRECTORY_SEPARATOR . $baseName . '.webp', 'webp');
        }
        imagedestroy($main);

        // 2. Versi thumbnail kotak 400x400 (center-crop, cocok untuk kartu katalog & tabel admin)
        $thumb = self::resizeCoverSquare($source, self::THUMB_SIZE, $preserveAlpha);
        $thumbDir = $directory . DIRECTORY_SEPARATOR . 'thumbs';
        self::saveFile($thumb, $thumbDir . DIRECTORY_SEPARATOR . $baseName . '.' . $ext, $ext);

        if (function_exists('imagewebp') && $ext !== 'webp') {
            self::saveFile($thumb, $thumbDir . DIRECTORY_SEPARATOR . $baseName . '.webp', 'webp');
        }
        imagedestroy($thumb);
    }

    private static function resizeFit(\GdImage $source, int $maxDim, bool $preserveAlpha): \GdImage
    {
        $srcW = imagesx($source);
        $srcH = imagesy($source);

        $scale = min(1.0, $maxDim / max($srcW, $srcH, 1));
        $dstW = max(1, (int) round($srcW * $scale));
        $dstH = max(1, (int) round($srcH * $scale));

        $dst = self::createCanvas($dstW, $dstH, $preserveAlpha);
        imagecopyresampled($dst, $source, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);

        return $dst;
    }

    private static function resizeCoverSquare(\GdImage $source, int $targetSize, bool $preserveAlpha): \GdImage
    {
        $srcW = imagesx($source);
        $srcH = imagesy($source);

        $cropSide = min($srcW, $srcH);
        $srcX = (int) floor(($srcW - $cropSide) / 2);
        $srcY = (int) floor(($srcH - $cropSide) / 2);

        // Jangan upscale gambar yang lebih kecil dari targetSize
        $dstSize = max(1, min($targetSize, $cropSide));

        $dst = self::createCanvas($dstSize, $dstSize, $preserveAlpha);
        imagecopyresampled($dst, $source, 0, 0, $srcX, $srcY, $dstSize, $dstSize, $cropSide, $cropSide);

        return $dst;
    }

    private static function createCanvas(int $width, int $height, bool $preserveAlpha): \GdImage
    {
        $canvas = imagecreatetruecolor($width, $height);
        if ($preserveAlpha) {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
            imagefilledrectangle($canvas, 0, 0, $width, $height, $transparent);
        } else {
            $white = imagecolorallocate($canvas, 255, 255, 255);
            imagefilledrectangle($canvas, 0, 0, $width, $height, $white);
        }

        return $canvas;
    }

    private static function saveFile(\GdImage $image, string $path, string $ext): void
    {
        if ($ext === 'png') {
            imagesavealpha($image, true);
            imagepng($image, $path, 7);
        } elseif ($ext === 'webp' && function_exists('imagewebp')) {
            imagesavealpha($image, true);
            imagewebp($image, $path, self::WEBP_QUALITY);
        } else {
            imageinterlace($image, true);
            imagejpeg($image, $path, self::JPEG_QUALITY);
        }
    }
}