<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $fillable = [
        'fichier',
        'nom_original',
        'mime_type',
        'extension',
        'taille',
        'type',
        'alt',
        'mediable_type',
        'mediable_id',
        'ordre',
        'principal',
    ];

    /* =======================
     |  ACCESSORS
     ======================= */

    // ✅ URL publique du fichier
    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->fichier);
    }

    // ✅ Est-ce une image ?
    public function getIsImageAttribute(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    /* =======================
     |  RELATION POLYMORPHIQUE
     ======================= */

    public function mediable()
    {
        return $this->morphTo();
    }


}
