<?php

namespace App\Models;

use App\Models\Concerns\BelongsToLaboratorium;
use Illuminate\Database\Eloquent\Model;

class ProfilLaboratorium extends Model
{
    use BelongsToLaboratorium;

    protected $table = 'profil_laboratorium';
    protected $fillable = ['laboratorium_id', 'jabatan', 'nama', 'gelar', 'foto_path', 'deskripsi', 'urutan', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}

