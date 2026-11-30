<?php

use App\Models\PageContent;
use Illuminate\Support\Collection;

if (!function_exists('page_content')) {
    /**
     * Récupérer un contenu texte par clé
     * 
     * @param string $key La clé du contenu (page_key)
     * @param string|null $default Valeur par défaut si non trouvé
     * @return string|null
     */
    function page_content(string $key, ?string $default = null): ?string
    {
        $content = PageContent::where('page_key', $key)
            ->where('is_active', true)
            ->first();

        return $content?->value ?? $default;
    }
}

if (!function_exists('page_media')) {
    /**
     * Récupérer le media principal associé à une clé
     * 
     * @param string $key La clé du contenu (page_key)
     * @return \App\Models\Media|null
     */
    function page_media(string $key)
    {
        $content = PageContent::where('page_key', $key)
            ->where('is_active', true)
            ->with('mainMedia')
            ->first();

        return $content?->mainMedia;
    }
}

if (!function_exists('page_media_url')) {
    /**
     * Récupérer directement l'URL du media
     * 
     * @param string $key La clé du contenu (page_key)
     * @param string|null $default URL par défaut si non trouvé
     * @return string|null
     */
    function page_media_url(string $key, ?string $default = null): ?string
    {
        return page_media($key)?->url ?? $default;
    }
}

if (!function_exists('page_section')) {
    /**
     * Récupérer tous les contenus actifs d'une section
     * 
     * @param string $section Nom de la section
     * @return Collection
     */
    function page_section(string $section): Collection
    {
        return PageContent::where('section', $section)
            ->where('is_active', true)
            ->with('media')
            ->orderBy('order')
            ->get();
    }
}

if (!function_exists('page_all_media')) {
    /**
     * Récupérer tous les médias d'un contenu (pas seulement le principal)
     * 
     * @param string $key La clé du contenu (page_key)
     * @return Collection
     */
    function page_all_media(string $key): Collection
    {
        $content = PageContent::where('page_key', $key)
            ->where('is_active', true)
            ->with('media')
            ->first();

        return $content?->media ?? collect();
    }
}
