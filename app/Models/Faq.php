<?php

namespace App\Models;

use App\Models\Concerns\BelongsToLaboratorium;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use BelongsToLaboratorium;

    protected $table = 'faq';
    protected $fillable = ['laboratorium_id', 'halaman', 'pertanyaan', 'jawaban', 'urutan', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}

