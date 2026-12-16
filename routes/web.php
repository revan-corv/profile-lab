<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ModulPraktikumController;
use App\Http\Controllers\PeminjamanLabController;
use App\Http\Controllers\Admin\AdminDashboardController;

/*
|--------------------------------------------------------------------------
| Public Routes (Dapat Dilihat Pengunjung Umum / Guest Tanpa Login)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pilih-lab/{slug}', [HomeController::class, 'switchLab'])->name('lab.switch');
Route::get('/fasilitas', [HomeController::class, 'fasilitas'])->name('fasilitas');
Route::get('/layanan', [HomeController::class, 'layanan'])->name('layanan');
Route::get('/riset', [HomeController::class, 'riset'])->name('riset');
Route::get('/aktifitas', [HomeController::class, 'aktifitas'])->name('aktifitas');
Route::get('/berita/{slug}', [HomeController::class, 'detailBerita'])->name('berita.detail');

// Forum Komunitas (Pengunjung Umum / Guest boleh membaca & berinteraksi)
Route::get('/komunitas', [HomeController::class, 'komunitas'])->name('komunitas');
Route::post('/komunitas/thread', [HomeController::class, 'storeThread'])->name('komunitas.store');
Route::post('/komunitas/thread/{thread}/vote', [HomeController::class, 'voteThread'])->name('komunitas.vote');
Route::post('/komunitas/thread/{thread}/comment', [HomeController::class, 'storeComment'])->name('komunitas.comment');

// Halaman Modul Praktikum Dinamis & Secure View-Only Reader (Hanya Melihat)
Route::get('/modul-praktikum', [ModulPraktikumController::class, 'index'])->name('modul.index');
Route::get('/api/praktikum/{mataKuliah}/modul', [ModulPraktikumController::class, 'getModulByMataKuliah'])->name('modul.api.list');
Route::get('/api/modul/{modul}/stream', [ModulPraktikumController::class, 'streamSecure'])->name('modul.stream');

// API Ketersediaan Jadwal Lab (Read-only untuk melihat kalender fasilitas)
Route::get('/api/cek-ketersediaan-lab', [HomeController::class, 'cekKetersediaanLab'])->name('peminjaman.cekKetersediaan');
Route::get('/api/lab/rooms', [PeminjamanLabController::class, 'getRooms'])->name('lab.rooms');
Route::get('/api/lab/calendar-status', [PeminjamanLabController::class, 'getCalendarStatus'])->name('lab.calendarStatus');
Route::get('/api/lab/day-slots', [PeminjamanLabController::class, 'getDaySlots'])->name('lab.daySlots');

/*
|--------------------------------------------------------------------------
| Protected Student / Staff Routes (Wajib Login untuk Peminjaman & Akun)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/pengaturan-akun', [AuthController::class, 'showProfile'])->name('profile.edit');
    Route::patch('/pengaturan-akun', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Formulir Peminjaman Alat/Lab (Terkunci untuk pengunjung belum login)
    Route::post('/peminjaman', [HomeController::class, 'storePeminjaman'])->name('peminjaman.store');
    Route::post('/api/lab/check-conflict', [PeminjamanLabController::class, 'checkConflict'])->name('lab.checkConflict');
    Route::post('/peminjaman-lab', [PeminjamanLabController::class, 'storeBooking'])->name('lab.booking.store');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes (User, Admin, Superadmin)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Admin & Laboran Panel Routes (Protected by Auth & Role)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['auth', 'role:admin,superadmin'])->name('admin.')->group(function () {
    // Dashboard Overview (Akses: Laboran & Superadmin)
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/set-lab-filter', [AdminDashboardController::class, 'setLabFilter'])->name('setLabFilter');

    // Modul Operasional Laboran (Akses: Laboran & Superadmin)
    Route::get('/peminjaman', [AdminDashboardController::class, 'peminjaman'])->name('peminjaman');
    Route::patch('/peminjaman/{peminjaman}/status', [AdminDashboardController::class, 'updateStatusPeminjaman'])->name('peminjaman.updateStatus');
    Route::patch('/peminjaman-lab/{id}/status', [PeminjamanLabController::class, 'adminUpdateStatus'])->name('peminjamanLab.updateStatus');

    Route::get('/peminjaman-lab', [AdminDashboardController::class, 'peminjamanLab'])->name('peminjamanLab');
    Route::post('/peminjaman-lab/blackout', [AdminDashboardController::class, 'storeBlackout'])->name('peminjamanLab.storeBlackout');
    Route::delete('/peminjaman-lab/blackout/{blackout}', [AdminDashboardController::class, 'destroyBlackout'])->name('peminjamanLab.destroyBlackout');

    // Jadwal Kelas & Jam Rutin Mingguan Laboratorium
    Route::get('/jadwal-rutin', [AdminDashboardController::class, 'jadwalRutin'])->name('jadwalRutin');
    Route::post('/jadwal-rutin', [AdminDashboardController::class, 'storeJadwalRutin'])->name('jadwalRutin.store');
    Route::patch('/jadwal-rutin/{jadwalRutin}', [AdminDashboardController::class, 'updateJadwalRutin'])->name('jadwalRutin.update');
    Route::patch('/jadwal-rutin/{jadwalRutin}/toggle', [AdminDashboardController::class, 'toggleJadwalRutin'])->name('jadwalRutin.toggle');
    Route::delete('/jadwal-rutin/{jadwalRutin}', [AdminDashboardController::class, 'destroyJadwalRutin'])->name('jadwalRutin.destroy');
    Route::patch('/jadwal-praktikum/{mataKuliah}', [AdminDashboardController::class, 'updatePraktikumJadwal'])->name('jadwalPraktikum.update');

    Route::get('/modul', [AdminDashboardController::class, 'modul'])->name('modul');
    Route::post('/modul', [AdminDashboardController::class, 'storeModul'])->name('modul.store');
    Route::post('/modul/banner', [AdminDashboardController::class, 'updateBannerModul'])->name('modul.banner.update');
    Route::patch('/modul/{modul}', [AdminDashboardController::class, 'updateModul'])->name('modul.update');
    Route::delete('/modul/{modul}', [AdminDashboardController::class, 'destroyModul'])->name('modul.destroy');

    Route::get('/fasilitas', [AdminDashboardController::class, 'fasilitas'])->name('fasilitas');
    Route::post('/fasilitas', [AdminDashboardController::class, 'storeFasilitas'])->name('fasilitas.store');
    Route::patch('/fasilitas/{fasilitas}', [AdminDashboardController::class, 'updateFasilitas'])->name('fasilitas.update');
    Route::delete('/fasilitas/{fasilitas}', [AdminDashboardController::class, 'destroyFasilitas'])->name('fasilitas.destroy');

    Route::get('/layanan', [AdminDashboardController::class, 'layanan'])->name('layanan');
    Route::post('/layanan', [AdminDashboardController::class, 'storeLayanan'])->name('layanan.store');
    Route::patch('/layanan/{layanan}', [AdminDashboardController::class, 'updateLayanan'])->name('layanan.update');
    Route::delete('/layanan/{layanan}', [AdminDashboardController::class, 'destroyLayanan'])->name('layanan.destroy');

    // Modul Khusus Super Admin (Akses: Superadmin Only)
    Route::middleware('role:superadmin')->group(function () {
        Route::patch('/fasilitas/{fasilitas}/toggle-pinjam', [AdminDashboardController::class, 'togglePinjamFasilitas'])->name('fasilitas.togglePinjam');

        Route::get('/events', [AdminDashboardController::class, 'events'])->name('events');
        Route::post('/events', [AdminDashboardController::class, 'storeEvent'])->name('events.store');
        Route::patch('/events/{event}', [AdminDashboardController::class, 'updateEvent'])->name('events.update');
        Route::delete('/events/{event}', [AdminDashboardController::class, 'destroyEvent'])->name('events.destroy');
        Route::post('/events/{event}/materials', [AdminDashboardController::class, 'storeEventMaterial'])->name('events.materials.store');
        Route::delete('/event-materials/{material}', [AdminDashboardController::class, 'destroyEventMaterial'])->name('events.materials.destroy');

        Route::get('/komunitas', [AdminDashboardController::class, 'komunitas'])->name('komunitas');
        Route::patch('/komunitas/{thread}/toggle-solve', [AdminDashboardController::class, 'toggleSolveThread'])->name('komunitas.toggleSolve');
        Route::delete('/komunitas/{thread}', [AdminDashboardController::class, 'destroyThread'])->name('komunitas.destroy');

        Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
        Route::post('/users', [AdminDashboardController::class, 'storeUser'])->name('users.store');
        Route::patch('/users/{user}', [AdminDashboardController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminDashboardController::class, 'destroyUser'])->name('users.destroy');

        // Manajemen Dosen & Peneliti Riset
        Route::get('/dosen', [AdminDashboardController::class, 'dosen'])->name('dosen');
        Route::post('/dosen', [AdminDashboardController::class, 'storeDosen'])->name('dosen.store');
        Route::patch('/dosen/{dosen}', [AdminDashboardController::class, 'updateDosen'])->name('dosen.update');
        Route::delete('/dosen/{dosen}', [AdminDashboardController::class, 'destroyDosen'])->name('dosen.destroy');

        // Manajemen Profil & Statistik Laboratorium
        Route::get('/profil', [AdminDashboardController::class, 'profil'])->name('profil');
        Route::patch('/profil/{profil}', [AdminDashboardController::class, 'updateProfil'])->name('profil.update');
        Route::patch('/statistik/{stat}', [AdminDashboardController::class, 'updateStatistik'])->name('statistik.update');

        // Manajemen Berita & Pengumuman
        Route::get('/berita', [AdminDashboardController::class, 'berita'])->name('berita');
        Route::post('/berita', [AdminDashboardController::class, 'storeBerita'])->name('berita.store');
        Route::patch('/berita/{berita}', [AdminDashboardController::class, 'updateBerita'])->name('berita.update');
        Route::delete('/berita/{berita}', [AdminDashboardController::class, 'destroyBerita'])->name('berita.destroy');

        // Manajemen Galeri & Testimoni
        Route::get('/galeri-testimoni', [AdminDashboardController::class, 'galeriTestimoni'])->name('galeri-testimoni');
        Route::post('/galeri', [AdminDashboardController::class, 'storeGaleri'])->name('galeri.store');
        Route::patch('/galeri/{galeri}', [AdminDashboardController::class, 'updateGaleri'])->name('galeri.update');
        Route::delete('/galeri/{galeri}', [AdminDashboardController::class, 'destroyGaleri'])->name('galeri.destroy');
        Route::post('/testimoni', [AdminDashboardController::class, 'storeTestimoni'])->name('testimoni.store');
        Route::patch('/testimoni/{testimoni}', [AdminDashboardController::class, 'updateTestimoni'])->name('testimoni.update');
        Route::delete('/testimoni/{testimoni}', [AdminDashboardController::class, 'destroyTestimoni'])->name('testimoni.destroy');

        // Manajemen Laboratorium Dinamis (Superadmin Only)
        Route::get('/laboratorium', [AdminDashboardController::class, 'laboratorium'])->name('laboratorium');
        Route::post('/laboratorium', [AdminDashboardController::class, 'storeLaboratorium'])->name('laboratorium.store');
        Route::patch('/laboratorium/{laboratorium}', [AdminDashboardController::class, 'updateLaboratorium'])->name('laboratorium.update');
        Route::patch('/laboratorium/{laboratorium}/set-default', [AdminDashboardController::class, 'setDefaultLaboratorium'])->name('laboratorium.setDefault');
        Route::delete('/laboratorium/{laboratorium}', [AdminDashboardController::class, 'destroyLaboratorium'])->name('laboratorium.destroy');

        // Laporan & Rekapitulasi Kegiatan Laboratorium
        Route::get('/laporan', [AdminDashboardController::class, 'laporan'])->name('laporan');
    });
});

/*
|--------------------------------------------------------------------------
| Storage Asset Proxy (Untuk Vercel Serverless / S3 Supabase Storage)
|--------------------------------------------------------------------------
*/
Route::get('/storage/{path}', function (string $path) {
    if (str_contains($path, '..')) {
        abort(404);
    }

    $cleanPath = ltrim($path, '/');
    $bakedBase = realpath(storage_path('app/public'));
    $bakedFile = $bakedBase ? realpath($bakedBase . DIRECTORY_SEPARATOR . $cleanPath) : false;

    if ($bakedFile && $bakedBase && str_starts_with($bakedFile, $bakedBase . DIRECTORY_SEPARATOR) && is_file($bakedFile)) {
        return response()->file($bakedFile, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    $disk = Storage::disk('public');

    if (in_array(config('filesystems.disks.public.driver'), ['s3', 'supabase-s3'], true) && config('filesystems.disks.public.url')) {
        return redirect()->away($disk->url($cleanPath), 302, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    if (! $disk->exists($cleanPath)) {
        abort(404);
    }

    $mime = $disk->mimeType($cleanPath) ?: 'application/octet-stream';

    return response()->stream(function () use ($disk, $cleanPath) {
        $stream = $disk->readStream($cleanPath);
        if (is_resource($stream)) {
            fpassthru($stream);
            fclose($stream);
        }
    }, 200, [
        'Content-Type'  => $mime,
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->withoutMiddleware('web')->where('path', '.*')->name('storage.proxy');
