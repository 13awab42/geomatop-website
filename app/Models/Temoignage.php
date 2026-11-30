<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Temoignage extends Model
{
    protected $fillable = [
        'nom',
        'fonction',
        'entreprise',
        'message',
        'actif'
    ];

    protected $casts = [
        'actif' => 'boolean'
    ];

    public function media()
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    public function avatar()
    {
        return $this->mediaPrincipal();
    }

    public function mediaPrincipal()
    {
        return $this->morphOne(Media::class, 'mediable')->where('principal', true);
    }
}
