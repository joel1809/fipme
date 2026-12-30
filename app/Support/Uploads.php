<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Files added from the administration, next to those of the former WordPress site.
 */
class Uploads
{
    /**
     * The only folders the administration writes to and cleans.
     */
    private const array MANAGED_FOLDERS = ['articles', 'documents', 'offres', 'slides'];

    private const int MAX_MEGABYTES = 20;

    /**
     * The name stays readable for visitors, and the extension comes from the content, never from the sender.
     */
    public static function store(?UploadedFile $file, string $folder): ?string
    {
        if ($file === null) {
            return null;
        }

        $name = Str::of(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))->slug()->limit(80, '')->trim('-')->toString() ?: 'fichier';

        return $file->storeAs($folder, $name.'-'.Str::lower(Str::random(8)).'.'.$file->extension(), 'uploads');
    }

    /**
     * Original WordPress files are kept: other pages, such as the gallery, may use them.
     */
    public static function delete(?string $path): void
    {
        if ($path !== null && self::isManaged($path)) {
            Storage::disk('uploads')->delete($path);
        }
    }

    /**
     * Until the former site's files are copied here, they are served from their original address.
     */
    public static function url(?string $path): ?string
    {
        return match (true) {
            $path === null => null,
            Storage::disk('uploads')->exists($path) => asset('wp-content/uploads/'.$path),
            self::isManaged($path) => null,
            default => config('fipme.site.uploads_url').'/'.$path,
        };
    }

    /**
     * The server may accept less than the site does.
     */
    public static function maxMegabytes(): int
    {
        return (int) min(self::MAX_MEGABYTES, max(1, intdiv((int) UploadedFile::getMaxFilesize(), 1024 * 1024)));
    }

    private static function isManaged(string $path): bool
    {
        return in_array(Str::before($path, '/'), self::MANAGED_FOLDERS, true);
    }
}
