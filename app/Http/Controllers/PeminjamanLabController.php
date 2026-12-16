<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\RuangLab;
use App\Models\PeminjamanLaboratorium;
use App\Models\LabBlackoutDate;
use App\Models\MataKuliahPraktikum;
use App\Models\JadwalRutinLab;
use App\Models\Peminjaman;
use App\Support\LabContext;
use App\Support\MediaStorage;

class PeminjamanLabController extends Controller
{
    /**
     * Jam operasional laboratorium (07:00 - 17:35 WIB)
     */
    const JAM_OPERASIONAL_BUKA  = '07:00:00';
    const JAM_OPERASIONAL_TUTUP = '17:35:00';

    /**
     * Definisi 4 Sesi Standar Hari Kerja (Senin - Jumat)
     */
    const SESI_STANDAR = [
        'sesi_1' => [
            'id'    => 'sesi_1',
            'label' => 'Sesi 1: Pagi',
            'jam'   => '07:00 - 09:30 WIB',
            'start' => '07:00:00',
            'end'   => '09:30:00',
        ],
        'sesi_2' => [
            'id'    => 'sesi_2',
            'label' => 'Sesi 2: Pagi ke Siang',
            'jam'   => '09:30 - 12:00 WIB',
            'start' => '09:30:00',
            'end'   => '12:00:00',
        ],
        'sesi_3' => [
            'id'    => 'sesi_3',
            'label' => 'Sesi 3: Siang',
            'jam'   => '12:35 - 15:05 WIB',
            'start' => '12:35:00',
            'end'   => '15:05:00',
        ],
        'sesi_4' => [
            'id'    => 'sesi_4',
            'label' => 'Sesi 4: Sore',
            'jam'   => '15:05 - 17:35 WIB',
            'start' => '15:05:00',
            'end'   => '17:35:00',
        ],
    ];

    /**
     * Definisi Sesi Akhir Pekan (Sabtu & Minggu): 1 Hari Penuh
     */
    const SESI_WEEKEND = [
        'sesi_weekend' => [
            'id'    => 'sesi_weekend',
            'label' => 'Sesi Weekend: Full Day (1 Hari Penuh)',
            'jam'   => '07:00 - 17:35 WIB',
            'start' => '07:00:00',
            'end'   => '17:35:00',
        ],
    ];

    /**
     * Mengembalikan daftar sesi berdasarkan tipe hari (Weekday: 4 sesi, Weekend: 1 sesi penuh).
     */
    private function getSessionsForDate(Carbon $tanggal): array
    {
        return $tanggal->isWeekend() ? self::SESI_WEEKEND : self::SESI_STANDAR;
    }

    /**
     * Memetakan rentang waktu peminjaman dari tabel `peminjaman` ke format HH:MM:SS.
     */
    private function resolveLegacyPeminjamanRange(Peminjaman $p): array
    {
        $start = !empty($p->jam_mulai) ? substr(trim($p->jam_mulai), 0, 5) . ':00' : null;
        $end   = !empty($p->jam_selesai) ? substr(trim($p->jam_selesai), 0, 5) . ':00' : null;
        if ($start && $end) {
            return ['start' => $start, 'end' => $end];
        }

        $sesiMap = [
            'Pagi (07:00 - 09:30)'             => ['start' => '07:00:00', 'end' => '09:30:00'],
            'Pagi ke Siang (09:30 - 12:00)'    => ['start' => '09:30:00', 'end' => '12:00:00'],
            'Siang (12:35 - 15:05)'            => ['start' => '12:35:00', 'end' => '15:05:00'],
            'Sore (15:05 - 17:35)'             => ['start' => '15:05:00', 'end' => '17:35:00'],
            'Weekend Full Day (07:00 - 17:35)' => ['start' => '07:00:00', 'end' => '17:35:00'],
            'Pagi (08:00 - 12:00)'             => ['start' => '08:00:00', 'end' => '12:00:00'],
            'Siang (13:00 - 17:00)'            => ['start' => '13:00:00', 'end' => '17:00:00'],
            'Malam (18:30 - 21:00)'            => ['start' => '18:30:00', 'end' => '21:00:00'],
            'Full Day (08:00 - 17:00)'         => ['start' => '08:00:00', 'end' => '17:00:00'],
        ];

        return $sesiMap[$p->sesi ?? ''] ?? ['start' => '07:00:00', 'end' => '09:30:00'];
    }

    /**
     * Mengambil daftar ruang lab yang aktif beserta spesifikasi.
     */
    public function getRooms(Request $request): JsonResponse
    {
        $activeLab = LabContext::resolve($request);
        $rooms = RuangLab::forLab($activeLab)->where('is_active', true)->orderBy('kode')->get();

        return response()->json([
            'status' => 'success',
            'data'   => $rooms,
        ]);
    }

    /**
     * Mengambil status ketersediaan kalender bulanan (Hijau, Kuning, Merah, Abu-abu).
     */
    public function getCalendarStatus(Request $request): JsonResponse
    {
        $ruangLabId = $request->query('ruang_lab_id');
        $bulan      = (int) $request->query('bulan', now()->month);
        $tahun      = (int) $request->query('tahun', now()->year);

        if (!$ruangLabId) {
            $activeLab = LabContext::resolve($request);
            $firstRoom = RuangLab::forLab($activeLab)->where('is_active', true)->orderBy('kode')->first();
            $ruangLabId = $firstRoom?->id;
        }

        $startDate = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $endDate   = $startDate->copy()->endOfMonth();

        // 1. Ambil data blackout dates di bulan ini
        $blackouts = LabBlackoutDate::where('is_active', true)
            ->where(function ($q) use ($ruangLabId) {
                $q->whereNull('ruang_lab_id')->orWhere('ruang_lab_id', $ruangLabId);
            })
            ->where('tanggal_mulai', '<=', $endDate->toDateString())
            ->where('tanggal_selesai', '>=', $startDate->toDateString())
            ->get();

        // 2. Ambil jadwal praktikum mingguan rutin untuk ruang lab ini
        $praktikums = MataKuliahPraktikum::where('ruang_lab_id', $ruangLabId)
            ->where('status', 'aktif')
            ->get()
            ->groupBy('hari');

        // 2b. Ambil jadwal kelas/jam rutin mingguan dari tabel jadwal_rutin_lab
        $jadwalRutins = JadwalRutinLab::where('is_active', true)
            ->where(function ($q) use ($ruangLabId) {
                $q->whereNull('ruang_lab_id')->orWhere('ruang_lab_id', $ruangLabId);
            })
            ->get()
            ->groupBy('hari');

        // 3. Ambil data peminjaman di bulan ini (dari kedua tabel peminjaman)
        $bookings = PeminjamanLaboratorium::where('ruang_lab_id', $ruangLabId)
            ->whereBetween('tanggal_peminjaman', [$startDate->toDateString(), $endDate->toDateString()])
            ->whereIn('status', ['Approved', 'Pending'])
            ->get()
            ->groupBy(fn ($item) => $item->tanggal_peminjaman->format('Y-m-d'));

        $legacyBookings = Peminjaman::where('ruang_lab_id', $ruangLabId)
            ->whereBetween('tanggal_mulai', [$startDate->toDateString(), $endDate->toDateString()])
            ->whereIn('status', ['Disetujui', 'Pending'])
            ->get()
            ->groupBy(fn ($item) => Carbon::parse($item->tanggal_mulai)->format('Y-m-d'));

        $daysMap = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];

        $matrix = [];
        $current = $startDate->copy();

        while ($current->lte($endDate)) {
            $dateStr = $current->toDateString();
            $hari    = $daysMap[$current->dayOfWeek];
            $isWeekend = $current->isWeekend();

            // Cek Blackout Dates (Libur / Maintenance)
            $isBlackout = $blackouts->first(function ($b) use ($dateStr) {
                return $dateStr >= $b->tanggal_mulai->toDateString() && $dateStr <= $b->tanggal_selesai->toDateString();
            });

            if ($isBlackout) {
                $matrix[$dateStr] = [
                    'status'    => 'blackout',
                    'color'     => 'gray',
                    'badge'     => 'Maintenance',
                    'keterangan'=> $isBlackout->keterangan,
                    'count'     => 0,
                ];
                $current->addDay();
                continue;
            }

            // Hitung okupansi sesi pada hari ini (Weekday: 4 sesi, Weekend: 1 sesi Full Day)
            $hariPraktikum      = $praktikums->get($hari, collect());
            $hariRutins         = $jadwalRutins->get($hari, collect());
            $hariBookings       = $bookings->get($dateStr, collect());
            $hariLegacyBookings = $legacyBookings->get($dateStr, collect());
            $sessionsForDay     = $this->getSessionsForDate($current);
            $totalSessions      = count($sessionsForDay);

            $totalAgendas = $hariPraktikum->count() + $hariRutins->count() + $hariBookings->count() + $hariLegacyBookings->count();

            // Evaluasi status sesi pada hari berjalan
            $terisiCount = 0;
            $hasBooking  = ($hariBookings->count() + $hariLegacyBookings->count()) > 0;
            $hasApproved = $hariBookings->contains(fn($b) => $b->status === 'Approved')
                || $hariLegacyBookings->contains(fn($p) => $p->status === 'Disetujui');

            foreach ($sessionsForDay as $sesi) {
                $bentrok = false;

                // Cek irisan kuliah
                foreach ($hariPraktikum as $mk) {
                    $mkStart = $mk->jam_mulai ? substr($mk->jam_mulai, 0, 8) : '07:00:00';
                    $mkEnd   = $mk->jam_selesai ? substr($mk->jam_selesai, 0, 8) : '09:30:00';
                    if ($sesi['start'] < $mkEnd && $sesi['end'] > $mkStart) {
                        $bentrok = true;
                        break;
                    }
                }

                // Cek irisan jadwal rutin mingguan
                if (!$bentrok) {
                    foreach ($hariRutins as $jr) {
                        $jrStart = substr($jr->jam_mulai, 0, 8);
                        $jrEnd   = substr($jr->jam_selesai, 0, 8);
                        if ($sesi['start'] < $jrEnd && $sesi['end'] > $jrStart) {
                            $bentrok = true;
                            break;
                        }
                    }
                }

                // Cek irisan booking (PeminjamanLaboratorium + Peminjaman)
                if (!$bentrok) {
                    foreach ($hariBookings as $b) {
                        $bStart = substr($b->jam_mulai, 0, 8);
                        $bEnd   = substr($b->jam_selesai, 0, 8);
                        if ($sesi['start'] < $bEnd && $sesi['end'] > $bStart) {
                            $bentrok = true;
                            break;
                        }
                    }
                }
                if (!$bentrok) {
                    foreach ($hariLegacyBookings as $p) {
                        $pRange = $this->resolveLegacyPeminjamanRange($p);
                        if ($sesi['start'] < $pRange['end'] && $sesi['end'] > $pRange['start']) {
                            $bentrok = true;
                            break;
                        }
                    }
                }

                if ($bentrok) {
                    $terisiCount++;
                }
            }

            if ($terisiCount === 0) {
                $matrix[$dateStr] = [
                    'status'      => 'available',
                    'color'       => 'emerald',
                    'badge'       => $isWeekend ? 'Tersedia (1 Hari Full)' : 'Tersedia Penuh',
                    'keterangan'  => $isWeekend ? 'Weekend: tersedia 1 sesi penuh (07:00 - 17:35 WIB)' : 'Semua slot waktu (4 sesi) dapat dipinjam',
                    'count'       => 0,
                    'has_booking' => false,
                ];
            } elseif ($hasBooking) {
                $statusText = $hasApproved ? 'Disetujui' : 'Menunggu Review';
                if ($terisiCount >= $totalSessions) {
                    $matrix[$dateStr] = [
                        'status'      => 'full',
                        'color'       => 'rose',
                        'badge'       => 'Lagi Dibooking (Penuh)',
                        'keterangan'  => 'Seluruh sesi waktu telah dibooking / terisi',
                        'count'       => $totalAgendas,
                        'has_booking' => true,
                    ];
                } else {
                    $matrix[$dateStr] = [
                        'status'      => 'partial',
                        'color'       => 'amber',
                        'badge'       => 'Lagi Dibooking',
                        'keterangan'  => ($terisiCount) . ' dari ' . $totalSessions . ' sesi terisi (' . ($hariBookings->count() + $hariLegacyBookings->count()) . ' booking ' . $statusText . ')',
                        'count'       => $totalAgendas,
                        'has_booking' => true,
                    ];
                }
            } elseif ($terisiCount >= $totalSessions) {
                $matrix[$dateStr] = [
                    'status'      => 'full',
                    'color'       => 'rose',
                    'badge'       => $isWeekend ? 'Penuh (Weekend)' : 'Penuh (Kuliah)',
                    'keterangan'  => 'Seluruh sesi waktu terisi agenda / perkuliahan',
                    'count'       => $totalAgendas,
                    'has_booking' => false,
                ];
            } else {
                $matrix[$dateStr] = [
                    'status'      => 'partial',
                    'color'       => 'amber',
                    'badge'       => 'Sebagian Kuliah',
                    'keterangan'  => ($terisiCount) . ' dari ' . $totalSessions . ' sesi terpakai praktikum',
                    'count'       => $totalAgendas,
                    'has_booking' => false,
                ];
            }

            $current->addDay();
        }

        return response()->json([
            'status'     => 'success',
            'ruang_id'   => $ruangLabId,
            'bulan'      => $bulan,
            'tahun'      => $tahun,
            'matrix'     => $matrix,
        ]);
    }

    /**
     * Mengambil detail jadwal, slot waktu terisi & ketersediaan sesi pada tanggal terpilih.
     */
    public function getDaySlots(Request $request): JsonResponse
    {
        $ruangLabId = $request->query('ruang_lab_id');
        $tanggalStr = $request->query('tanggal', now()->toDateString());

        $ruang = RuangLab::find($ruangLabId);
        if (!$ruang) {
            $ruang = RuangLab::where('is_active', true)->orderBy('kode')->first();
            $ruangLabId = $ruang?->id;
        }

        try {
            $tanggal = Carbon::parse($tanggalStr);
        } catch (\Throwable $e) {
            $tanggal = now();
        }

        $daysMap = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];
        $hari = $daysMap[$tanggal->dayOfWeek];

        // Format tanggal Indonesia
        $tanggalFormatted = $tanggal->locale('id')->isoFormat('dddd, D MMMM YYYY');

        // 1. Blackout Check
        $blackout = LabBlackoutDate::where('is_active', true)
            ->where(function ($q) use ($ruangLabId) {
                $q->whereNull('ruang_lab_id')->orWhere('ruang_lab_id', $ruangLabId);
            })
            ->where('tanggal_mulai', '<=', $tanggal->toDateString())
            ->where('tanggal_selesai', '>=', $tanggal->toDateString())
            ->first();

        // 2. Praktikum Rutin Hari Ini
        $praktikums = MataKuliahPraktikum::where('ruang_lab_id', $ruangLabId)
            ->where('hari', $hari)
            ->where('status', 'aktif')
            ->get();

        // 2b. Jadwal Kelas/Jam Rutin Hari Ini
        $jadwalRutins = JadwalRutinLab::where('is_active', true)
            ->where('hari', $hari)
            ->where(function ($q) use ($ruangLabId) {
                $q->whereNull('ruang_lab_id')->orWhere('ruang_lab_id', $ruangLabId);
            })
            ->orderBy('jam_mulai')
            ->get();

        // 3. Peminjaman Hari Ini (dari kedua tabel peminjaman)
        $bookings = PeminjamanLaboratorium::where('ruang_lab_id', $ruangLabId)
            ->where('tanggal_peminjaman', $tanggal->toDateString())
            ->whereIn('status', ['Approved', 'Pending'])
            ->get();

        $legacyBookings = Peminjaman::where('ruang_lab_id', $ruangLabId)
            ->where('tanggal_mulai', $tanggal->toDateString())
            ->whereIn('status', ['Disetujui', 'Pending'])
            ->get();

        $agendas = [];

        if ($blackout) {
            $agendas[] = [
                'tipe'       => 'Maintenance / Libur',
                'judul'      => $blackout->keterangan,
                'peminjam'   => 'Admin Laboratorium SI',
                'jam'        => 'Sepanjang Hari',
                'status'     => 'Terkunci',
                'badge'      => 'bg-slate-100 text-slate-800 border-slate-300',
            ];
        }

        foreach ($praktikums as $mk) {
            $mkStart = substr($mk->jam_mulai ?? '07:00', 0, 5);
            $mkEnd   = substr($mk->jam_selesai ?? '09:30', 0, 5);
            $agendas[] = [
                'tipe'       => 'Perkuliahan Praktikum',
                'judul'      => $mk->nama . ' (Kelas ' . ($mk->kelas ?? 'A') . ')',
                'peminjam'   => $mk->dosen_pengampu ?? 'Dosen Pengampu',
                'jam'        => "{$mkStart} - {$mkEnd} WIB",
                'status'     => 'Jadwal Rutin',
                'badge'      => 'bg-blue-100 text-[#1E3A8A] border-blue-200',
            ];
        }

        foreach ($jadwalRutins as $jr) {
            $jrStart = substr($jr->jam_mulai, 0, 5);
            $jrEnd   = substr($jr->jam_selesai, 0, 5);
            $agendas[] = [
                'tipe'       => 'Jadwal Kelas Rutin',
                'judul'      => $jr->nama_jadwal,
                'peminjam'   => $jr->penanggung_jawab ?: 'Jadwal Rutin Lab',
                'jam'        => "{$jrStart} - {$jrEnd} WIB",
                'status'     => 'Berulang Mingguan',
                'badge'      => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            ];
        }

        foreach ($bookings as $b) {
            $bStart = substr($b->jam_mulai, 0, 5);
            $bEnd   = substr($b->jam_selesai, 0, 5);
            $statusLabel = $b->status === 'Approved' ? 'Lagi Dibooking (Disetujui)' : 'Lagi Dibooking (Menunggu Review)';
            $agendas[] = [
                'tipe'       => 'Peminjaman Ruang',
                'judul'      => $b->keperluan,
                'peminjam'   => $b->nama_peminjam . ' (' . ($b->organisasi_kegiatan ?: $b->prodi) . ')',
                'jam'        => "{$bStart} - {$bEnd} WIB",
                'status'     => $statusLabel,
                'badge'      => $b->status === 'Approved' ? 'bg-rose-100 text-rose-800 border-rose-200' : 'bg-amber-100 text-amber-800 border-amber-200',
                'is_booking' => true,
            ];
        }

        foreach ($legacyBookings as $p) {
            $pRange = $this->resolveLegacyPeminjamanRange($p);
            $pStart = substr($pRange['start'], 0, 5);
            $pEnd   = substr($pRange['end'], 0, 5);
            $statusLabel = $p->status === 'Disetujui' ? 'Lagi Dibooking (Disetujui)' : 'Lagi Dibooking (Menunggu Review)';
            $agendas[] = [
                'tipe'       => 'Peminjaman Lab',
                'judul'      => $p->keperluan,
                'peminjam'   => $p->nama_peminjam . ' (' . $p->nim_nip . ')',
                'jam'        => "{$pStart} - {$pEnd} WIB",
                'status'     => $statusLabel,
                'badge'      => $p->status === 'Disetujui' ? 'bg-rose-100 text-rose-800 border-rose-200' : 'bg-amber-100 text-amber-800 border-amber-200',
                'is_booking' => true,
            ];
        }

        // 4. Hitung Ketersediaan Sesi (Weekday: 4 sesi, Weekend: 1 sesi Full Day)
        $sesiList = [];
        $sessionsForDay = $this->getSessionsForDate($tanggal);
        foreach ($sessionsForDay as $sesiKey => $sesi) {
            $isAvailable = true;
            $isBooked    = false;
            $clashWith   = null;

            if ($blackout) {
                $isAvailable = false;
                $clashWith   = $blackout->keterangan;
            } else {
                // Cek kuliah
                foreach ($praktikums as $mk) {
                    $mkStart = $mk->jam_mulai ? substr($mk->jam_mulai, 0, 8) : '07:00:00';
                    $mkEnd   = $mk->jam_selesai ? substr($mk->jam_selesai, 0, 8) : '09:30:00';
                    if ($sesi['start'] < $mkEnd && $sesi['end'] > $mkStart) {
                        $isAvailable = false;
                        $clashWith   = "Praktikum: {$mk->nama}";
                        break;
                    }
                }

                // Cek jadwal kelas rutin mingguan
                if ($isAvailable) {
                    foreach ($jadwalRutins as $jr) {
                        $jrStart = substr($jr->jam_mulai, 0, 8);
                        $jrEnd   = substr($jr->jam_selesai, 0, 8);
                        if ($sesi['start'] < $jrEnd && $sesi['end'] > $jrStart) {
                            $isAvailable = false;
                            $jrJam = substr($jrStart, 0, 5) . ' - ' . substr($jrEnd, 0, 5);
                            $clashWith   = "Jadwal Kelas: {$jr->nama_jadwal} ({$jrJam} WIB)";
                            break;
                        }
                    }
                }

                // Cek booking (PeminjamanLaboratorium + Peminjaman)
                if ($isAvailable) {
                    foreach ($bookings as $b) {
                        $bStart = substr($b->jam_mulai, 0, 8);
                        $bEnd   = substr($b->jam_selesai, 0, 8);
                        if ($sesi['start'] < $bEnd && $sesi['end'] > $bStart) {
                            $isAvailable = false;
                            $isBooked    = true;
                            $clashWith   = "Lagi Dibooking: {$b->keperluan} ({$b->nama_peminjam})";
                            break;
                        }
                    }
                }
                if ($isAvailable) {
                    foreach ($legacyBookings as $p) {
                        $pRange = $this->resolveLegacyPeminjamanRange($p);
                        if ($sesi['start'] < $pRange['end'] && $sesi['end'] > $pRange['start']) {
                            $isAvailable = false;
                            $isBooked    = true;
                            $clashWith   = "Lagi Dibooking: {$p->keperluan} ({$p->nama_peminjam})";
                            break;
                        }
                    }
                }
            }

            $sesiList[] = [
                'id'           => $sesi['id'],
                'label'        => $sesi['label'],
                'jam'          => $sesi['jam'],
                'jam_mulai'    => substr($sesi['start'], 0, 5),
                'jam_selesai'  => substr($sesi['end'], 0, 5),
                'is_available' => $isAvailable,
                'is_booked'    => $isBooked,
                'clash_with'   => $clashWith,
            ];
        }

        return response()->json([
            'status'            => 'success',
            'ruang'             => $ruang,
            'tanggal'           => $tanggal->toDateString(),
            'tanggal_formatted' => $tanggalFormatted,
            'is_sunday'         => false,
            'is_weekend'        => $tanggal->isWeekend(),
            'is_blackout'       => (bool) $blackout,
            'blackout_reason'   => $blackout?->keterangan,
            'agendas'           => $agendas,
            'sesi_list'         => $sesiList,
        ]);
    }

    /**
     * Validasi Instan Anti-Bentrok Jadwal (Zero-Conflict Validation Engine)
     */
    public function checkConflict(Request $request): JsonResponse
    {
        $ruangLabId = $request->input('ruang_lab_id');
        $tanggalStr = $request->input('tanggal');
        $jamMulai   = $request->input('jam_mulai');
        $jamSelesai = $request->input('jam_selesai');

        if (!$ruangLabId || !$tanggalStr || !$jamMulai || !$jamSelesai) {
            return response()->json([
                'available' => false,
                'message'   => 'Lengkapi ruangan, tanggal, jam mulai, dan jam selesai.',
            ], 422);
        }

        // Normalisasi format jam HH:MM:SS
        if (strlen($jamMulai) === 5) $jamMulai .= ':00';
        if (strlen($jamSelesai) === 5) $jamSelesai .= ':00';

        if ($jamMulai >= $jamSelesai) {
            return response()->json([
                'available' => false,
                'message'   => 'Jam mulai harus lebih awal dari jam selesai peminjaman.',
            ], 422);
        }

        $tanggal = Carbon::parse($tanggalStr);

        $daysMap = [0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
        $hari = $daysMap[$tanggal->dayOfWeek];

        // 1. Cek Blackout
        $blackout = LabBlackoutDate::where('is_active', true)
            ->where(function ($q) use ($ruangLabId) {
                $q->whereNull('ruang_lab_id')->orWhere('ruang_lab_id', $ruangLabId);
            })
            ->where('tanggal_mulai', '<=', $tanggal->toDateString())
            ->where('tanggal_selesai', '>=', $tanggal->toDateString())
            ->first();

        if ($blackout) {
            return response()->json([
                'available' => false,
                'message'   => 'Ruang lab terkunci untuk pemeliharaan/libur: ' . $blackout->keterangan,
            ]);
        }

        // 2. Cek Overlap dengan Praktikum Rutin
        $kelasBentrok = MataKuliahPraktikum::where('ruang_lab_id', $ruangLabId)
            ->where('hari', $hari)
            ->where('status', 'aktif')
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->first();

        if ($kelasBentrok) {
            $jamStr = substr($kelasBentrok->jam_mulai, 0, 5) . ' - ' . substr($kelasBentrok->jam_selesai, 0, 5) . ' WIB';
            return response()->json([
                'available' => false,
                'message'   => "Bentrok dengan Jadwal Perkuliahan: {$kelasBentrok->nama} (Kelas {$kelasBentrok->kelas}, {$jamStr}).",
            ]);
        }

        // 2b. Cek Overlap dengan Jadwal Kelas/Jam Rutin Mingguan
        $rutinBentrok = JadwalRutinLab::where('is_active', true)
            ->where(function ($q) use ($ruangLabId) {
                $q->whereNull('ruang_lab_id')->orWhere('ruang_lab_id', $ruangLabId);
            })
            ->where('hari', $hari)
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->first();

        if ($rutinBentrok) {
            $jamStr = substr($rutinBentrok->jam_mulai, 0, 5) . ' - ' . substr($rutinBentrok->jam_selesai, 0, 5) . ' WIB';
            return response()->json([
                'available' => false,
                'message'   => "Bentrok dengan Jadwal Kelas Rutin: {$rutinBentrok->nama_jadwal} (Setiap {$hari}, {$jamStr}).",
            ]);
        }

        // 3. Cek Overlap dengan Peminjaman Lain yang Aktif
        $bookingBentrok = PeminjamanLaboratorium::where('ruang_lab_id', $ruangLabId)
            ->where('tanggal_peminjaman', $tanggal->toDateString())
            ->whereIn('status', ['Approved', 'Pending'])
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->first();

        if ($bookingBentrok) {
            $jamStr = substr($bookingBentrok->jam_mulai, 0, 5) . ' - ' . substr($bookingBentrok->jam_selesai, 0, 5) . ' WIB';
            return response()->json([
                'available' => false,
                'message'   => "Slot waktu telah dipesan oleh {$bookingBentrok->nama_peminjam} ({$jamStr}) untuk agenda: {$bookingBentrok->keperluan}.",
            ]);
        }

        // 3b. Cek Overlap dengan Peminjaman pada tabel `peminjaman`
        $legacyBentrok = Peminjaman::where('ruang_lab_id', $ruangLabId)
            ->where('tanggal_mulai', $tanggal->toDateString())
            ->whereIn('status', ['Disetujui', 'Pending'])
            ->get()
            ->first(function ($p) use ($jamMulai, $jamSelesai) {
                $pRange = $this->resolveLegacyPeminjamanRange($p);
                return $jamMulai < $pRange['end'] && $jamSelesai > $pRange['start'];
            });

        if ($legacyBentrok) {
            $pRange = $this->resolveLegacyPeminjamanRange($legacyBentrok);
            $jamStr = substr($pRange['start'], 0, 5) . ' - ' . substr($pRange['end'], 0, 5) . ' WIB';
            return response()->json([
                'available' => false,
                'message'   => "Slot waktu telah dipesan oleh {$legacyBentrok->nama_peminjam} ({$jamStr}) untuk agenda: {$legacyBentrok->keperluan}.",
            ]);
        }

        return response()->json([
            'available' => true,
            'message'   => 'Slot waktu laboratorium tersedia!',
        ]);
    }

    /**
     * Menyimpan Pengajuan Peminjaman Laboratorium Baru (Atomic Zero-Conflict Lock)
     */
    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'ruang_lab_id'        => 'required|exists:ruang_lab,id',
            'nama_peminjam'       => 'required|string|max:255',
            'nim_nip'             => 'required|string|max:50',
            'email'               => 'required|email|max:255',
            'no_whatsapp'         => 'required|string|max:30',
            'prodi'               => 'nullable|string|max:100',
            'organisasi_kegiatan' => 'nullable|string|max:255',
            'estimasi_peserta'    => 'required|integer|min:1|max:100',
            'tanggal_peminjaman'  => 'required|date|after_or_equal:today',
            'jam_mulai'           => 'required|string|max:10',
            'jam_selesai'         => 'required|string|max:10',
            'sesi_label'          => 'nullable|string|max:100',
            'keperluan'           => 'required|string|max:1000',
            'file_surat'          => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:3072',
        ]);

        $jamMulai   = strlen($validated['jam_mulai']) === 5 ? $validated['jam_mulai'] . ':00' : $validated['jam_mulai'];
        $jamSelesai = strlen($validated['jam_selesai']) === 5 ? $validated['jam_selesai'] . ':00' : $validated['jam_selesai'];

        if ($jamMulai >= $jamSelesai) {
            return back()->withErrors(['jam_selesai' => 'Jam selesai harus lebih akhir dari jam mulai.'])->withInput();
        }

        // Upload File Surat jika ada
        $filePath = null;
        if ($request->hasFile('file_surat')) {
            $file = $request->file('file_surat');
            $filename = 'surat_' . time() . '_' . Str::slug($validated['nim_nip']) . '.' . $file->getClientOriginalExtension();
            $filePath = MediaStorage::store($file, 'surat_izin_lab', 'public', $filename);
            if (!$filePath) {
                $msg = 'Gagal mengunggah berkas surat ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.';
                if ($request->wantsJson()) {
                    return response()->json(['status' => 'error', 'message' => $msg], 500);
                }
                return back()->withErrors(['file_surat' => $msg])->withInput();
            }
        }

        // Gunakan Transaction dengan Pessimistic Concurrency Lock untuk mencegah race condition
        try {
            $booking = DB::transaction(function () use ($validated, $jamMulai, $jamSelesai, $filePath) {
                $tanggal = Carbon::parse($validated['tanggal_peminjaman']);
                $daysMap = [0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
                $hari = $daysMap[$tanggal->dayOfWeek];

                // 1. Cek Bentrok Kuliah
                $bentrokKuliah = MataKuliahPraktikum::where('ruang_lab_id', $validated['ruang_lab_id'])
                    ->where('hari', $hari)
                    ->where('status', 'aktif')
                    ->where('jam_mulai', '<', $jamSelesai)
                    ->where('jam_selesai', '>', $jamMulai)
                    ->lockForUpdate()
                    ->first();

                if ($bentrokKuliah) {
                    throw new \Exception("Jadwal bentrok dengan perkuliahan: {$bentrokKuliah->nama} (Kelas {$bentrokKuliah->kelas}).");
                }

                // 1b. Cek Bentrok Jadwal Kelas/Jam Rutin Mingguan
                $bentrokRutin = JadwalRutinLab::where('is_active', true)
                    ->where(function ($q) use ($validated) {
                        $q->whereNull('ruang_lab_id')->orWhere('ruang_lab_id', $validated['ruang_lab_id']);
                    })
                    ->where('hari', $hari)
                    ->where('jam_mulai', '<', $jamSelesai)
                    ->where('jam_selesai', '>', $jamMulai)
                    ->lockForUpdate()
                    ->first();

                if ($bentrokRutin) {
                    $jamStr = substr($bentrokRutin->jam_mulai, 0, 5) . ' - ' . substr($bentrokRutin->jam_selesai, 0, 5);
                    throw new \Exception("Jadwal bentrok dengan jadwal kelas rutin: {$bentrokRutin->nama_jadwal} (Setiap {$hari}, {$jamStr} WIB).");
                }

                // 2. Cek Bentrok Peminjaman Lain
                $bentrokBooking = PeminjamanLaboratorium::where('ruang_lab_id', $validated['ruang_lab_id'])
                    ->where('tanggal_peminjaman', $validated['tanggal_peminjaman'])
                    ->whereIn('status', ['Approved', 'Pending'])
                    ->where('jam_mulai', '<', $jamSelesai)
                    ->where('jam_selesai', '>', $jamMulai)
                    ->lockForUpdate()
                    ->first();

                if ($bentrokBooking) {
                    throw new \Exception("Slot waktu telah terisi oleh peminjaman lain ({$bentrokBooking->nama_peminjam}).");
                }

                // 2b. Cek Bentrok Peminjaman di tabel `peminjaman`
                $legacyBentrok = Peminjaman::where('ruang_lab_id', $validated['ruang_lab_id'])
                    ->where('tanggal_mulai', $validated['tanggal_peminjaman'])
                    ->whereIn('status', ['Disetujui', 'Pending'])
                    ->lockForUpdate()
                    ->get()
                    ->first(function ($p) use ($jamMulai, $jamSelesai) {
                        $pRange = $this->resolveLegacyPeminjamanRange($p);
                        return $jamMulai < $pRange['end'] && $jamSelesai > $pRange['start'];
                    });

                if ($legacyBentrok) {
                    throw new \Exception("Slot waktu telah terisi oleh peminjaman lain ({$legacyBentrok->nama_peminjam}).");
                }

                // 3. Generate Kode Booking Unik: LAB-YYYYMMDD-XXXX
                $dateCode = date('Ymd', strtotime($validated['tanggal_peminjaman']));
                $countToday = PeminjamanLaboratorium::whereDate('created_at', now())->count() + 1;
                $kodeBooking = 'LAB-' . $dateCode . '-' . str_pad($countToday, 3, '0', STR_PAD_LEFT);

                return PeminjamanLaboratorium::create([
                    'kode_booking'        => $kodeBooking,
                    'ruang_lab_id'        => $validated['ruang_lab_id'],
                    'user_id'             => Auth::id(),
                    'nama_peminjam'       => $validated['nama_peminjam'],
                    'nim_nip'             => $validated['nim_nip'],
                    'email'               => $validated['email'],
                    'no_whatsapp'         => $validated['no_whatsapp'],
                    'prodi'               => $validated['prodi'] ?: 'Sistem Informasi',
                    'organisasi_kegiatan' => $validated['organisasi_kegiatan'],
                    'estimasi_peserta'    => $validated['estimasi_peserta'],
                    'tanggal_peminjaman'  => $validated['tanggal_peminjaman'],
                    'jam_mulai'           => $jamMulai,
                    'jam_selesai'         => $jamSelesai,
                    'sesi_label'          => $validated['sesi_label'],
                    'keperluan'           => $validated['keperluan'],
                    'file_surat_path'     => $filePath,
                    'status'              => 'Pending',
                ]);
            });

            if ($request->wantsJson()) {
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Pengajuan peminjaman laboratorium berhasil dikirim! Menunggu konfirmasi laboran.',
                    'booking' => $booking,
                ], 201);
            }

            return back()->with('success', "Pengajuan peminjaman ruang lab berhasil dikirim dengan Kode Booking: {$booking->kode_booking}. Silakan pantau status via WhatsApp atau email.");
        } catch (\Throwable $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->withErrors(['booking_error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Admin: Mengubah status peminjaman lab (Approve / Reject) & Otomatisasi WhatsApp.
     */
    public function adminUpdateStatus(Request $request, $id)
    {
        $booking = PeminjamanLaboratorium::with('ruangLab')->findOrFail($id);
        $status  = $request->input('status'); // Approved, Rejected, Completed, Cancelled
        $catatan = $request->input('catatan_admin');

        $validStatuses = ['Pending', 'Approved', 'Rejected', 'Completed', 'Cancelled'];
        if (!in_array($status, $validStatuses)) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Status tidak valid.'], 422);
            }
            return back()->with('error', 'Status tidak valid.');
        }

        $booking->update([
            'status'        => $status,
            'catatan_admin' => $catatan ?: $booking->catatan_admin,
            'approved_by'   => in_array($status, ['Approved', 'Rejected']) ? Auth::id() : $booking->approved_by,
            'approved_at'   => in_array($status, ['Approved', 'Rejected']) ? now() : $booking->approved_at,
        ]);

        // Format nomor WhatsApp peminjam ke format standar 62...
        $rawPhone = preg_replace('/[^0-9]/', '', $booking->no_whatsapp);
        if (str_starts_with($rawPhone, '0')) {
            $cleanPhone = '62' . substr($rawPhone, 1);
        } elseif (str_starts_with($rawPhone, '62')) {
            $cleanPhone = $rawPhone;
        } else {
            $cleanPhone = '62' . $rawPhone;
        }

        $waUrl = null;
        if ($status === 'Approved') {
            $tgl = $booking->tanggal_peminjaman ? $booking->tanggal_peminjaman->locale('id')->isoFormat('dddd, D MMMM YYYY') : '-';
            $jamMulai = substr($booking->jam_mulai, 0, 5);
            $jamSelesai = substr($booking->jam_selesai, 0, 5);
            $labNama = 'Lab ' . ($booking->ruangLab?->kode ?? '') . ' (' . ($booking->ruangLab?->nama_ruang ?? 'Laboratorium') . ')';
            $sesi = $booking->sesi_label ? " [{$booking->sesi_label}]" : '';

            $pesan = "Halo *{$booking->nama_peminjam}*,\n\n"
                   . "Pemberitahuan dari *Laboratorium Sistem Informasi UTM*:\n"
                   . "Pengajuan peminjaman laboratorium Anda telah *DISETUJUI*! \xE2\x9C\x85\n\n"
                   . "\xF0\x9F\x93\x8B *Detail Peminjaman:*\n"
                   . "• *Kode Booking:* {$booking->kode_booking}\n"
                   . "• *Ruang:* {$labNama}\n"
                   . "• *Tanggal:* {$tgl}\n"
                   . "• *Waktu:* {$jamMulai} - {$jamSelesai} WIB{$sesi}\n"
                   . "• *Keperluan:* {$booking->keperluan}\n\n"
                   . "\xF0\x9F\x93\x8C *Catatan Laboran:*\n"
                   . ($catatan ?: 'Harap hadir tepat waktu dan menjaga ketertiban serta kebersihan fasilitas laboratorium.') . "\n\n"
                   . "Terima kasih.\n"
                   . "_Laboran Lab SI UTM_";

            $waUrl = "https://api.whatsapp.com/send?phone={$cleanPhone}&text=" . urlencode($pesan);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'status'       => 'success',
                'message'      => "Status peminjaman laboratorium berhasil diubah menjadi {$status}.",
                'booking'      => $booking->fresh(['ruangLab']),
                'whatsapp_url' => $waUrl,
            ]);
        }

        $redirect = back()->with('success', "Peminjaman {$booking->kode_booking} berhasil diubah menjadi {$status}.");

        if ($waUrl) {
            $redirect->with([
                'whatsapp_url'      => $waUrl,
                'whatsapp_peminjam' => $booking->nama_peminjam,
                'whatsapp_nomor'    => $booking->no_whatsapp,
            ]);
        }

        return $redirect;
    }
}

