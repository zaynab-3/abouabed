<?php

namespace App;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

final class MenuVersion
{
    public const PATH = 'menu-version.txt';

    public static function current(): string
    {
        $disk = Storage::disk('public');
        return $disk->exists(self::PATH) ? $disk->get(self::PATH) : 'initial';
    }

    public static function publish(): void
    {
        // Atomic replacement on the local public disk, served directly via public/storage.
        $path = Storage::disk('public')->path(self::PATH);
        File::ensureDirectoryExists(dirname($path));
        File::replace($path, bin2hex(random_bytes(12)), 0644);
    }
}
