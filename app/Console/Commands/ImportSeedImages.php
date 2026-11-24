<?php

namespace App\Console\Commands;

use App\Services\ImageProcessor;
use Illuminate\Console\Command;

class ImportSeedImages extends Command
{
    protected $signature = 'images:import {dir : Folder containing source jpgs named hero, england, wales, ...}';
    protected $description = 'Convert source photos to optimised WebP in public/img (3:2 crop, 16:9 for hero)';

    public function handle(ImageProcessor $images): int
    {
        $dir = rtrim($this->argument('dir'), '\\/');
        foreach (glob($dir.'/*.{jpg,jpeg,png,webp}', GLOB_BRACE) as $file) {
            $name = pathinfo($file, PATHINFO_FILENAME);
            $ratio = $name === 'hero' ? 16 / 9 : 3 / 2;
            $out = $images->process($file, public_path('img/'.$name), $ratio);
            $this->info("{$name}: {$out['width']}x{$out['height']}");
        }

        return self::SUCCESS;
    }
}
