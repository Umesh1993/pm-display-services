<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    public static function url(?string $path): ?string
    {
        return $path ? Storage::disk(config('media.disk'))->url($path) : null;
    }

    /** Resizes large photos and saves them as WebP. */
    public function storeImage(UploadedFile $file, string $folder): string
    {
        $source = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        abort_if($source === false, 422, 'This image could not be read.');

        // Phone photos carry their rotation in EXIF data.
        if (function_exists('exif_read_data') && $file->getMimeType() === 'image/jpeg') {
            $angle = [3 => 180, 6 => -90, 8 => 90][@exif_read_data($file->getRealPath())['Orientation'] ?? 0] ?? 0;
            if ($angle !== 0) {
                $source = imagerotate($source, $angle, 0);
            }
        }

        if (imagesx($source) > config('media.max_width')) {
            $source = imagescale($source, config('media.max_width'));
        }
        imagepalettetotruecolor($source);
        imagesavealpha($source, true);

        ob_start();
        imagewebp($source, null, 82);
        $data = ob_get_clean();

        $path = $folder.'/'.Str::uuid().'.webp';
        abort_unless(Storage::disk(config('media.disk'))->put($path, $data), 500, 'The image could not be stored.');

        return $path;
    }

    public function storeFile(UploadedFile $file, string $folder): string
    {
        $path = $file->store($folder, config('media.disk'));
        abort_if($path === false, 500, 'The file could not be stored.');

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk(config('media.disk'))->delete($path);
        }
    }
}
