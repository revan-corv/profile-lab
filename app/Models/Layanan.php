<?php

namespace App\Models;

use App\Models\Concerns\BelongsToLaboratorium;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use BelongsToLaboratorium;

    protected $table = 'layanan';
    protected $fillable = ['laboratorium_id', 'judul', 'slug', 'deskripsi_singkat', 'deskripsi_lengkap', 'foto_path', 'sasaran', 'cakupan', 'urutan', 'is_active'];
    protected $casts = [
        'cakupan' => 'array',
        'is_active' => 'boolean',
    ];
}

