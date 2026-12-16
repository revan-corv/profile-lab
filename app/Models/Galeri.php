<?php

namespace App\Models;

use App\Models\Concerns\BelongsToLaboratorium;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use BelongsToLaboratorium;

    protected $table = 'galeri';

    protected $fillable = [
        'laboratorium_id',
        'judul',
        'deskripsi',
        'kategori',
        'foto_path',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

