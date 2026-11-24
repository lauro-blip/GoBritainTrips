<?php

namespace App\Console\Commands;

use App\Services\ImageProcessor;
use Illuminate\Console\Command;

class ImportSeedImages extends Command
{
    protected $signature = 'images:import {dir : Folder of source images (the file name becomes the public/img name)} {--ratio= : Optional crop ratio width/height, e.g. 1.5 (default: keep original shape)}';
    protected $description = 'Convert source photos to optimised responsive WebP in public/img';

    public function handle(ImageProcessor $images): int
    {
        $dir = rtrim($this->argument('dir'), '\\/');
        $ratio = $this->option('ratio') ? (float) $this->option('ratio') : null;

        foreach (glob($dir.'/*.{jpg,jpeg,png,webp}', GLOB_BRACE) as $file) {
            $name = pathinfo($file, PATHINFO_FILENAME);
            $out = $images->process($file, public_path('img/'.$name), $ratio);
            $this->info("{$name}: {$out['width']}x{$out['height']}");
        }

        return self::SUCCESS;
    }
}
