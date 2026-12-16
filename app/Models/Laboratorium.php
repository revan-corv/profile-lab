<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laboratorium extends Model
{
    protected $table = 'laboratoriums';

    protected $fillable = [
        'kode',
        'slug',
        'nama',
        'singkatan',
        'tagline',
        'deskripsi',
        'lokasi',
        'logo_path',
        'is_default',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_active'  => 'boolean',
    ];

    public function profilLaboratorium()
    {
        return $this->hasMany(ProfilLaboratorium::class, 'laboratorium_id');
    }

    public function statistikUmum()
    {
        return $this->hasMany(StatistikUmum::class, 'laboratorium_id');
    }

    public function ruangLab()
    {
        return $this->hasMany(RuangLab::class, 'laboratorium_id');
    }

    public function mataKuliahPraktikum()
    {
        return $this->hasMany(MataKuliahPraktikum::class, 'laboratorium_id');
    }

    public function layanan()
    {
        return $this->hasMany(Layanan::class, 'laboratorium_id');
    }

    public function fasilitas()
    {
        return $this->hasMany(Fasilitas::class, 'laboratorium_id');
    }

    public function events()
    {
        return $this->hasMany(Event::class, 'laboratorium_id');
    }

    public function berita()
    {
        return $this->hasMany(Berita::class, 'laboratorium_id');
    }

    public function galeri()
    {
        return $this->hasMany(Galeri::class, 'laboratorium_id');
    }

    public function testimoni()
    {
        return $this->hasMany(Testimoni::class, 'laboratorium_id');
    }

    public function faq()
    {
        return $this->hasMany(Faq::class, 'laboratorium_id');
    }

    public function sopPoin()
    {
        return $this->hasMany(SopPoin::class, 'laboratorium_id');
    }
}
