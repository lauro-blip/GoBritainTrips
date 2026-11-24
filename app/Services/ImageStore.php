<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/** Saves an admin upload as responsive WebP in storage/app/public/uploads and returns the DB path. */
class ImageStore
{
    public function __construct(private ImageProcessor $processor)
    {
    }

    /** @return array{path:string,width:int,height:int} path is relative to the public disk, e.g. uploads/abc.webp */
    public function save(UploadedFile $file, ?float $ratio = null): array
    {
        $name = Str::lower(Str::random(20));
        $dir = storage_path('app/public/uploads');
        File::ensureDirectoryExists($dir);

        $out = $this->processor->process($file->getRealPath(), $dir.'/'.$name, $ratio);

        return ['path' => 'uploads/'.$name.'.webp'] + $out;
    }

    /** Remove a stored image and its variants. Only touches files under uploads/. */
    public function delete(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'uploads/') || str_contains($path, '..')) {
            return;
        }
        $base = storage_path('app/public/'.preg_replace('/\.webp$/', '', $path));
        foreach ([$base.'.webp', ...array_map(fn ($w) => $base.'-'.$w.'.webp', ImageProcessor::WIDTHS)] as $f) {
            @unlink($f);
        }
    }
}
