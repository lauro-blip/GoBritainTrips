<?php

namespace App\Services;

use RuntimeException;

/**
 * Converts an uploaded/downloaded image to WebP at several widths using GD.
 *
 * Naming convention (relied on by <x-picture>): the main file is `name.webp` (largest size)
 * and each smaller variant is `name-{width}.webp`. Nothing else needs to be stored in the DB.
 */
class ImageProcessor
{
    public const WIDTHS = [1600, 1000, 800, 600, 400];
    /** Variant widths below the main file (used for srcset). */
    public const VARIANTS = [400, 600, 800, 1000];
    public const MAX_BYTES = 8 * 1024 * 1024;
    public const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/webp'];

    /**
     * @param  string  $source   path of the source image on disk
     * @param  string  $destBase absolute path WITHOUT extension, e.g. /public/img/hero
     * @param  float|null $ratio crop to this width/height ratio (centre crop), null = keep original
     * @return array{width:int,height:int}
     */
    public function process(string $source, string $destBase, ?float $ratio = null, int $quality = 78): array
    {
        $info = @getimagesize($source);
        if (! $info || ! in_array($info['mime'], self::ALLOWED_MIME, true)) {
            throw new RuntimeException('Unsupported image type.');
        }

        $img = match ($info['mime']) {
            'image/jpeg' => imagecreatefromjpeg($source),
            'image/png' => imagecreatefrompng($source),
            'image/webp' => imagecreatefromwebp($source),
        };
        if (! $img) {
            throw new RuntimeException('Could not read image.');
        }
        imagepalettetotruecolor($img);

        // Respect EXIF orientation for JPEGs.
        if ($info['mime'] === 'image/jpeg' && function_exists('exif_read_data')) {
            $orientation = @exif_read_data($source)['Orientation'] ?? 1;
            $img = match ((int) $orientation) {
                3 => imagerotate($img, 180, 0),
                6 => imagerotate($img, -90, 0),
                8 => imagerotate($img, 90, 0),
                default => $img,
            };
        }

        $w = imagesx($img);
        $h = imagesy($img);

        if ($ratio) {
            if ($w / $h > $ratio) {                 // too wide: trim sides
                $nw = (int) round($h * $ratio);
                $img = imagecrop($img, ['x' => (int) (($w - $nw) / 2), 'y' => 0, 'width' => $nw, 'height' => $h]);
            } else {                                // too tall: trim top and bottom (bias upwards)
                $nh = (int) round($w / $ratio);
                $img = imagecrop($img, ['x' => 0, 'y' => (int) (($h - $nh) * 0.4), 'width' => $w, 'height' => $nh]);
            }
            $w = imagesx($img);
            $h = imagesy($img);
        }

        @mkdir(dirname($destBase), 0775, true);
        $largest = min($w, self::WIDTHS[0]);
        $outW = $outH = 0;

        foreach (self::WIDTHS as $i => $target) {
            $tw = min($target, $w);
            if ($i > 0 && $tw >= $largest) {
                continue; // source smaller than this variant
            }
            $th = (int) round($h * $tw / $w);
            $copy = imagecreatetruecolor($tw, $th);
            imagecopyresampled($copy, $img, 0, 0, 0, 0, $tw, $th, $w, $h);
            $file = $i === 0 ? $destBase.'.webp' : $destBase.'-'.$target.'.webp';
            imagewebp($copy, $file, $quality);
            if ($i === 0) {
                [$outW, $outH] = [$tw, $th];
            }
        }

        return ['width' => $outW, 'height' => $outH];
    }
}
