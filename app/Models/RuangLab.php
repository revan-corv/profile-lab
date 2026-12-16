<?php

namespace App\Models;

use App\Models\Concerns\BelongsToLaboratorium;
use Illuminate\Database\Eloquent\Model;

class RuangLab extends Model
{
    use BelongsToLaboratorium;

    protected $table = 'ruang_lab';
    protected $fillable = ['laboratorium_id', 'kode', 'nama_ruang', 'kapasitas_pc', 'lokasi', 'deskripsi', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function mataKuliah()
    {
        return $this->hasMany(MataKuliahPraktikum::class, 'ruang_lab_id');
    }

    public function peminjamanLaboratorium()
    {
        return $this->hasMany(PeminjamanLaboratorium::class, 'ruang_lab_id');
    }

    public function blackoutDates()
    {
        return $this->hasMany(LabBlackoutDate::class, 'ruang_lab_id');
    }

    public function jadwalRutin()
    {
        return $this->hasMany(JadwalRutinLab::class, 'ruang_lab_id');
    }
}

