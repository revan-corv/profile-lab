<?php

namespace App\Models;

use App\Models\Concerns\BelongsToLaboratorium;
use Illuminate\Database\Eloquent\Model;

class MataKuliahPraktikum extends Model
{
    use BelongsToLaboratorium;

    protected $table = 'mata_kuliah_praktikum';
    protected $fillable = [
        'laboratorium_id',
        'ruang_lab_id',
        'nama',
        'semester',
        'sks',
        'status',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'kelas',
        'dosen_pengampu',
        'slug',
        'deskripsi',
    ];

    public function ruangLab()
    {
        return $this->belongsTo(RuangLab::class, 'ruang_lab_id');
    }

    public function modul()
    {
        return $this->hasMany(ModulPraktikum::class, 'mata_kuliah_id');
    }
}

