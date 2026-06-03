<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class StorageHelper
{
    /**
     * Obtient l'URL sécurisée pour une image
     */
    public static function getImageUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        // Si c'est déjà une URL complète (vidéo YouTube, etc.)
        if (str_starts_with($path, 'http')) {
            return $path;
        }

        // Utilise le helper asset() pour la sécurité
        return asset('storage/' . $path);
    }

    /**
     * Vérifie si le lien symbolique du storage existe
     */
    public static function hasStorageSymlink(): bool
    {
        return is_link(public_path('storage'));
    }

    /**
     * Crée le lien symbolique s'il n'existe pas
     */
    public static function ensureStorageSymlink(): bool
    {
        $link = public_path('storage');
        $target = storage_path('app/public');

        // Si le lien existe déjà
        if (is_link($link)) {
            return true;
        }

        // Si un répertoire existe avec le même nom, il faut le supprimer
        if (File::exists($link) && !is_link($link)) {
            File::deleteDirectory($link);
        }

        try {
            // Crée le lien symbolique
            symlink($target, $link);
            return true;
        } catch (\Exception $e) {
            // Sur Windows, symlink peut échouer, on essaie avec une copie
            if (PHP_OS_FAMILY === 'Windows') {
                File::ensureDirectoryExists($link);
                File::copyDirectory($target, $link);
                return true;
            }
            return false;
        }
    }

    /**
     * Vérifie la santé du stockage
     */
    public static function healthCheck(): array
    {
        return [
            'storage_path_exists'   => File::exists(storage_path('app/public')),
            'symlink_exists'        => self::hasStorageSymlink(),
            'storage_writable'      => is_writable(storage_path('app/public')),
            'public_writable'       => is_writable(public_path()),
        ];
    }
}
