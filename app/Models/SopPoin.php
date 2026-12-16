<?php

namespace App\Models;

use App\Models\Concerns\BelongsToLaboratorium;
use Illuminate\Database\Eloquent\Model;

class SopPoin extends Model
{
    use BelongsToLaboratorium;

    protected $table = 'sop_poin';
    protected $fillable = ['laboratorium_id', 'halaman', 'isi', 'urutan', 'icon_type', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}

