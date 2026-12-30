<?php

namespace App;

use Illuminate\Support\Facades\Storage;

final class PublicUploads
{
    // Called on an authenticated upload. Leave existing directories and links untouched.
    public static function linkIfMissing(): void
    {
        $target = storage_path('app/public');
        $link = public_path('storage');
        if (app()->runningUnitTests() || !function_exists('symlink') || is_link($link)
            || file_exists($link) || !is_dir($target) || !is_writable(public_path())) {
            return;
        }
        @symlink($target, $link);
    }

    public function __invoke(string $folder, string $file)
    {
        $types = ['jpg'=>'image/jpeg', 'jpeg'=>'image/jpeg', 'png'=>'image/png', 'webp'=>'image/webp', 'svg'=>'image/svg+xml'];
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        abort_unless(isset($types[$ext]) && ($ext !== 'svg' || $folder === 'icons'), 404);
        $disk = Storage::disk('public');
        $root = realpath($disk->path(''));
        $path = realpath($disk->path("$folder/$file"));
        abort_unless($root && $path && str_starts_with($path, $root.DIRECTORY_SEPARATOR) && is_file($path), 404);
        return response()->file($path, [
            'Content-Type' => $types[$ext],
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox",
        ])->setPublic()->setMaxAge(86400);
    }
}
