<?php

namespace App\Models;

use App\Models\Concerns\BelongsToLaboratorium;
use Illuminate\Database\Eloquent\Model;

class StatistikUmum extends Model
{
    use BelongsToLaboratorium;

    protected $table = 'statistik_umum';
    protected $fillable = ['laboratorium_id', 'key', 'label', 'nilai', 'satuan', 'urutan', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}

