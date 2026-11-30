<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'titre',
        'slug',
        'resume',
        'contenu',
        'actif',
        'published_at',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'actif' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function media()
    {
        return $this->morphMany(Media::class, 'mediable')->orderBy('ordre');
    }

    public function mediaPrincipal()
    {
        return $this->morphOne(Media::class, 'mediable')
            ->where('principal', true);
    }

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
public function projets()
{
    return $this->belongsToMany(Projet::class);
}
// Article.php
public function services()
{
    return $this->belongsToMany(Service::class);
}



}
