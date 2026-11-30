<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projet extends Model
{
    // Champs modifiables
    protected $fillable = [
        'titre',
        'slug',
        'description',
        'date_realisation',
        'meta_title',
        'meta_description',
        'actif',
    ];

    // Casts
    protected $casts = [
        'date_realisation' => 'date',
        'actif' => 'boolean',
    ];

    /**
     * Médias associés (plusieurs)
     */
    public function media()
    {
        return $this->morphMany(Media::class, 'mediable')->orderBy('ordre');
    }

    /**
     * Média principal
     */
    public function mediaPrincipal()
    {
        return $this->morphOne(Media::class, 'mediable')
            ->where('principal', true);
    }

    /**
     * Média à afficher (fallback sur le premier si aucun principal)
     */
    public function mediaAffiche()
    {
        $media = $this->mediaPrincipal()->first()
              ?? $this->media()->first();

        if ($media && empty($media->alt)) {
            $media->update([
                'alt' => $this->titre ?? class_basename($this),
            ]);
        }

        return $media;
    }

    /**
     * Route model binding par slug
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
    public function articles()
{
    return $this->belongsToMany(Article::class);
}

}
