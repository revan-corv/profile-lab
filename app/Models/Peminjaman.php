<?php

namespace App\Models;

use App\Models\Concerns\BelongsToLaboratorium;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use BelongsToLaboratorium;

    protected $table = 'peminjaman';
    protected $fillable = [
        'laboratorium_id',
        'user_id',
        'fasilitas_id',
        'ruang_lab_id',
        'nama_alat_ruang',
        'nama_peminjam',
        'nim_nip',
        'email',
        'no_telp',
        'tanggal_mulai',
        'tanggal_selesai',
        'jam_mulai',
        'jam_selesai',
        'sesi',
        'durasi',
        'keperluan',
        'status', // Pending, Disetujui, Ditolak, Selesai
        'catatan_laboran',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function fasilitas()
    {
        return $this->belongsTo(Fasilitas::class, 'fasilitas_id');
    }

    public function ruangLab()
    {
        return $this->belongsTo(RuangLab::class, 'ruang_lab_id');
    }
}
