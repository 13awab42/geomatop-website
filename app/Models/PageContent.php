<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PageContent extends Model
{
    protected $fillable = [
        'page_key',
        'section',
        'label',
        'value',
        'type',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /* ===========================
     |  RELATIONS
     =========================== */

    /**
     * Tous les médias attachés
     */
    public function media()
    {
        return $this->morphMany(Media::class, 'mediable')
            ->orderBy('ordre');
    }

    /**
     * Média principal uniquement
     */
    public function mainMedia()
    {
        return $this->morphOne(Media::class, 'mediable')
            ->where('principal', true);
    }

    /* ===========================
     |  SCOPES
     =========================== */

    /**
     * Scope pour contenus actifs
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope par section
     */
    public function scopeBySection($query, string $section)
    {
        return $query->where('section', $section);
    }

    /**
     * Scope par type
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope par clé
     */
    public function scopeByKey($query, string $key)
    {
        return $query->where('page_key', $key);
    }

    /* ===========================
     |  EVENTS
     =========================== */

    /**
     * Boot method pour gérer les événements
     */
    protected static function boot()
    {
        parent::boot();

        // Supprimer les médias du storage quand PageContent est supprimé
        static::deleting(function ($pageContent) {
            foreach ($pageContent->media as $media) {
                // Supprimer le fichier du storage
                Storage::disk('public')->delete($media->fichier);
                // Supprimer l'entrée en base
                $media->delete();
            }
        });
    }

    /* ===========================
     |  ACCESSORS
     =========================== */

    /**
     * Obtenir l'URL du média principal
     */
    public function getMediaUrlAttribute(): ?string
    {
        return $this->mainMedia?->url;
    }

    /**
     * Vérifier si le contenu a un média
     */
    public function getHasMediaAttribute(): bool
    {
        return $this->mainMedia !== null;
    }
}
