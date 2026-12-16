<?php

namespace App\Models;

use App\Models\Concerns\BelongsToLaboratorium;
use Illuminate\Database\Eloquent\Model;

class Testimoni extends Model
{
    use BelongsToLaboratorium;

    protected $table = 'testimoni';

    protected $fillable = [
        'laboratorium_id',
        'nama',
        'role',
        'angkatan',
        'kutipan',
        'foto_path',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

