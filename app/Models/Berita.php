<?php

namespace App\Models;

use App\Models\Concerns\BelongsToLaboratorium;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use BelongsToLaboratorium;

    protected $table = 'berita';

    protected $fillable = [
        'laboratorium_id',
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'isi',
        'penulis',
        'foto_path',
        'published_at',
        'views',
        'is_active',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_active' => 'boolean',
    ];
}

