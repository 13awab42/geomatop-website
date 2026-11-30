<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    protected $fillable = [
        'titre',
        'slug',
        'description',
        'ordre',
        'actif',
        'meta_title',
        'meta_description',
    ];
    protected static function booted()
    {
        static::creating(function ($service) {
            $service->slug = Str::slug($service->titre);
        });

        static::updating(function ($service) {
            if ($service->isDirty('titre')) {
                $service->slug = Str::slug($service->titre);
            }
        });
    }

    protected $casts = [
        'actif' => 'boolean'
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
// Service.php
public function articles()
{
    return $this->belongsToMany(Article::class);
}


}
