<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\PeminjamanLaboratorium;
use App\Models\LabBlackoutDate;
use App\Models\JadwalRutinLab;
use App\Models\ModulPraktikum;
use App\Models\MataKuliahPraktikum;
use App\Models\RuangLab;
use App\Models\Fasilitas;
use App\Models\Event;
use App\Models\EventMaterial;
use App\Models\Thread;
use App\Models\PengajuanLayanan;
use App\Models\Dosen;
use App\Models\StatistikUmum;
use App\Models\ProfilLaboratorium;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Testimoni;
use App\Models\Layanan;
use App\Models\PengaturanHalaman;
use App\Models\Laboratorium;
use App\Support\MediaStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AdminDashboardController extends Controller
{
    private function resolveAdminLabId(?Request $request = null): ?int
    {
        $val = ($request ?? request())->session()->get('admin_lab_id');
        if (empty($val) || $val === 'all') {
            return null;
        }
        return (int) $val;
    }

    private function resolveTargetLabId(Request $request, ?int $fallbackId = null): ?int
    {
        if ($request->filled('laboratorium_id')) {
            return (int) $request->input('laboratorium_id');
        }
        if ($fallbackId) {
            return $fallbackId;
        }
        return $this->resolveAdminLabId($request)
            ?? Laboratorium::where('is_default', true)->value('id')
            ?? Laboratorium::orderBy('urutan')->value('id');
    }

    public function setLabFilter(Request $request): RedirectResponse
    {
        $labId = $request->input('admin_lab_id', 'all');
        if ($labId === 'all' || empty($labId)) {
            $request->session()->forget('admin_lab_id');
        } else {
            $exists = Laboratorium::where('id', (int) $labId)->exists();
            if ($exists) {
                $request->session()->put('admin_lab_id', (int) $labId);
            }
        }
        return back();
    }

    /**
     * Tampilan utama dashboard overview.
     */
    public function index(): View
    {
        $stats = [
            'pending_peminjaman' => Peminjaman::where('status', 'Pending')->count(),
            'total_peminjaman'   => Peminjaman::count(),
            'total_modul'        => ModulPraktikum::count(),
            'total_events'       => Event::count(),
            'total_threads'      => Thread::count(),
            'pending_pengajuan'  => PengajuanLayanan::where('status', 'pending')->count(),
            'total_users'        => User::count(),
            'total_fasilitas'    => Fasilitas::count(),
        ];

        $recentPeminjaman = Peminjaman::with('user', 'fasilitas')->latest()->take(5)->get();
        $upcomingEvents   = Event::where('status', 'Akan Datang')->orderBy('tanggal')->take(4)->get();
        $recentThreads    = Thread::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentPeminjaman', 'upcomingEvents', 'recentThreads'));
    }

    /**
     * MODUL PEMINJAMAN (Kelola peminjaman alat & ruang - Laboran & Superadmin).
     */
    public function peminjaman(Request $request): View
    {
        $adminLabId = $this->resolveAdminLabId($request);
        $query = Peminjaman::with('user', 'fasilitas', 'laboratorium')->latest();

        if ($adminLabId) {
            $query->where('laboratorium_id', $adminLabId);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $peminjaman = $query->paginate(15);
        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function updateStatusPeminjaman(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        $validated = $request->validate([
            'status'          => 'required|in:Pending,Disetujui,Ditolak,Selesai',
            'catatan_laboran' => 'nullable|string',
        ]);

        $peminjaman->update($validated);

        return back()->with('success', 'Status peminjaman berhasil diperbarui.');
    }

    /**
     * MODUL PEMINJAMAN LABORATORIUM (Kelola booking ruang lab - Laboran & Superadmin).
     */
    public function peminjamanLab(Request $request): View
    {
        $adminLabId = $this->resolveAdminLabId($request);
        $query = PeminjamanLaboratorium::with('ruangLab')->latest();

        if ($adminLabId) {
            $query->whereHas('ruangLab', fn ($q) => $q->where('laboratorium_id', $adminLabId));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('ruang_lab_id')) {
            $query->where('ruang_lab_id', $request->ruang_lab_id);
        }

        $bookings    = $query->paginate(15)->withQueryString();
        $ruangLabsQuery = RuangLab::where('is_active', true)->orderBy('kode');
        if ($adminLabId) {
            $ruangLabsQuery->where('laboratorium_id', $adminLabId);
        }
        $ruangLabs   = $ruangLabsQuery->get();
        $blackouts   = LabBlackoutDate::with('ruangLab')->where('is_active', true)->orderBy('tanggal_mulai', 'desc')->get();
        $stats       = [
            'total'    => PeminjamanLaboratorium::count(),
            'pending'  => PeminjamanLaboratorium::where('status', 'Pending')->count(),
            'approved' => PeminjamanLaboratorium::where('status', 'Approved')->count(),
            'rejected' => PeminjamanLaboratorium::where('status', 'Rejected')->count(),
        ];

        return view('admin.peminjaman-lab.index', compact('bookings', 'ruangLabs', 'blackouts', 'stats'));
    }

    /**
     * Admin: Tambah blackout date untuk lab.
     */
    public function storeBlackout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ruang_lab_id'    => 'nullable|exists:ruang_lab,id',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'keterangan'      => 'required|string|max:255',
        ]);

        LabBlackoutDate::create([
            'ruang_lab_id'    => $validated['ruang_lab_id'] ?? null,
            'tanggal_mulai'   => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'keterangan'      => $validated['keterangan'],
            'is_active'       => true,
        ]);

        return back()->with('success', 'Blackout date berhasil ditambahkan.');
    }

    /**
     * Admin: Hapus blackout date.
     */
    public function destroyBlackout(LabBlackoutDate $blackout): RedirectResponse
    {
        $blackout->delete();
        return back()->with('success', 'Blackout date berhasil dihapus.');
    }

    /**
     * MODUL JADWAL KELAS & JAM RUTIN MINGGUAN LABORATORIUM.
     */
    public function jadwalRutin(Request $request): View
    {
        $query = JadwalRutinLab::with('ruangLab');

        if ($request->filled('ruang_lab_id')) {
            if ($request->ruang_lab_id === 'all_labs') {
                $query->whereNull('ruang_lab_id');
            } else {
                $query->where('ruang_lab_id', $request->ruang_lab_id);
            }
        }
        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }

        $jadwals = $query
            ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 ELSE 7 END")
            ->orderBy('jam_mulai')
            ->get();

        $ruangLabs  = RuangLab::where('is_active', true)->orderBy('kode')->get();
        $praktikums = MataKuliahPraktikum::with('ruangLab')
            ->orderBy('ruang_lab_id')
            ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 ELSE 7 END")
            ->orderBy('jam_mulai')
            ->get();

        $stats = [
            'total'           => JadwalRutinLab::count(),
            'aktif'           => JadwalRutinLab::where('is_active', true)->count(),
            'nonaktif'        => JadwalRutinLab::where('is_active', false)->count(),
            'praktikum_aktif' => MataKuliahPraktikum::where('status', 'aktif')->count(),
        ];

        return view('admin.jadwal-rutin.index', compact('jadwals', 'ruangLabs', 'praktikums', 'stats'));
    }

    public function storeJadwalRutin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ruang_lab_id'     => 'nullable|exists:ruang_lab,id',
            'nama_jadwal'      => 'required|string|max:255',
            'hari'             => 'required|array|min:1',
            'hari.*'           => 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'        => 'required|date_format:H:i',
            'jam_selesai'      => 'required|date_format:H:i|after:jam_mulai',
            'penanggung_jawab' => 'nullable|string|max:255',
            'keterangan'       => 'nullable|string|max:255',
        ], [
            'hari.required'     => 'Pilih minimal satu hari pelaksanaan.',
            'jam_selesai.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
        ]);

        $jamMulai   = $validated['jam_mulai'] . ':00';
        $jamSelesai = $validated['jam_selesai'] . ':00';

        foreach ($validated['hari'] as $hari) {
            JadwalRutinLab::create([
                'ruang_lab_id'     => ($validated['ruang_lab_id'] ?? null) ?: null,
                'nama_jadwal'      => $validated['nama_jadwal'],
                'hari'             => $hari,
                'jam_mulai'        => $jamMulai,
                'jam_selesai'      => $jamSelesai,
                'penanggung_jawab' => $validated['penanggung_jawab'] ?? null,
                'keterangan'       => $validated['keterangan'] ?? null,
                'is_active'        => true,
            ]);
        }

        $jumlahHari = count($validated['hari']);
        return back()->with('success', "Berhasil menambahkan {$jumlahHari} jadwal rutin mingguan. Kalender peminjaman lab otomatis terkunci di jam tersebut.");
    }

    public function updateJadwalRutin(Request $request, JadwalRutinLab $jadwalRutin): RedirectResponse
    {
        $validated = $request->validate([
            'ruang_lab_id'     => 'nullable|exists:ruang_lab,id',
            'nama_jadwal'      => 'required|string|max:255',
            'hari'             => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'        => 'required|string|max:8',
            'jam_selesai'      => 'required|string|max:8',
            'penanggung_jawab' => 'nullable|string|max:255',
            'keterangan'       => 'nullable|string|max:255',
            'is_active'        => 'nullable|boolean',
        ]);

        $jamMulai   = substr($validated['jam_mulai'], 0, 5) . ':00';
        $jamSelesai = substr($validated['jam_selesai'], 0, 5) . ':00';

        if ($jamMulai >= $jamSelesai) {
            return back()->with('error', 'Jam selesai harus lebih akhir dari jam mulai.');
        }

        $jadwalRutin->update([
            'ruang_lab_id'     => ($validated['ruang_lab_id'] ?? null) ?: null,
            'nama_jadwal'      => $validated['nama_jadwal'],
            'hari'             => $validated['hari'],
            'jam_mulai'        => $jamMulai,
            'jam_selesai'      => $jamSelesai,
            'penanggung_jawab' => $validated['penanggung_jawab'] ?? null,
            'keterangan'       => $validated['keterangan'] ?? null,
            'is_active'        => $request->has('is_active') ? (bool) $request->is_active : $jadwalRutin->is_active,
        ]);

        return back()->with('success', 'Jadwal rutin berhasil diperbarui.');
    }

    public function toggleJadwalRutin(JadwalRutinLab $jadwalRutin): RedirectResponse
    {
        $jadwalRutin->is_active = !$jadwalRutin->is_active;
        $jadwalRutin->save();

        $statusLabel = $jadwalRutin->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Jadwal \"{$jadwalRutin->nama_jadwal}\" ({$jadwalRutin->hari}) berhasil {$statusLabel}.");
    }

    public function destroyJadwalRutin(JadwalRutinLab $jadwalRutin): RedirectResponse
    {
        $jadwalRutin->delete();
        return back()->with('success', 'Jadwal rutin berhasil dihapus.');
    }

    public function updatePraktikumJadwal(Request $request, MataKuliahPraktikum $mataKuliah): RedirectResponse
    {
        $validated = $request->validate([
            'ruang_lab_id'   => 'nullable|exists:ruang_lab,id',
            'hari'           => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'      => 'required|string|max:8',
            'jam_selesai'    => 'required|string|max:8',
            'kelas'          => 'nullable|string|max:10',
            'dosen_pengampu' => 'nullable|string|max:255',
            'status'         => 'required|in:aktif,selesai,nonaktif',
        ]);

        $jamMulai   = substr($validated['jam_mulai'], 0, 5) . ':00';
        $jamSelesai = substr($validated['jam_selesai'], 0, 5) . ':00';

        if ($jamMulai >= $jamSelesai) {
            return back()->with('error', 'Jam selesai praktikum harus lebih akhir dari jam mulai.');
        }

        $mataKuliah->update([
            'ruang_lab_id'   => ($validated['ruang_lab_id'] ?? null) ?: null,
            'hari'           => $validated['hari'],
            'jam_mulai'      => $jamMulai,
            'jam_selesai'    => $jamSelesai,
            'kelas'          => $validated['kelas'] ?? $mataKuliah->kelas,
            'dosen_pengampu' => $validated['dosen_pengampu'] ?? null,
            'status'         => $validated['status'],
        ]);

        return back()->with('success', "Jadwal praktikum \"{$mataKuliah->nama}\" berhasil diperbarui.");
    }

    /**
     * MODUL MODUL PRAKTIKUM (Kelola berkas modul praktikum - Laboran & Superadmin).
     */
    public function modul(): View
    {
        $modulList  = ModulPraktikum::with('mataKuliah.ruangLab')->orderBy('mata_kuliah_id')->orderBy('urutan')->paginate(15);
        $mataKuliah = MataKuliahPraktikum::orderBy('semester')->orderBy('nama')->get();
        $heroBanner = PengaturanHalaman::where('page_key', 'modul_praktikum_hero')->first();

        return view('admin.modul.index', compact('modulList', 'mataKuliah', 'heroBanner'));
    }

    public function updateBannerModul(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_title'      => 'required|string|max:255',
            'hero_subtitle'   => 'nullable|string',
            'hero_badge_text' => 'nullable|string|max:100',
            'hero_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $banner = PengaturanHalaman::firstOrNew(['page_key' => 'modul_praktikum_hero']);

        if ($request->hasFile('hero_image')) {
            $newBannerPath = MediaStorage::store($request->file('hero_image'), 'banners');
            if (!$newBannerPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah gambar banner ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
            MediaStorage::delete($banner->hero_image_path);
            $banner->hero_image_path = $newBannerPath;
        }

        $banner->hero_title      = $validated['hero_title'];
        $banner->hero_subtitle   = $validated['hero_subtitle'] ?? null;
        $banner->hero_badge_text = $validated['hero_badge_text'] ?? null;
        $banner->is_active       = true;
        $banner->save();

        return back()->with('success', 'Banner halaman modul praktikum berhasil diperbarui.');
    }

    public function storeModul(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah_praktikum,id',
            'urutan'         => 'nullable|integer|min:1',
            'judul'          => 'required|string|max:255',
            'versi'          => 'nullable|string|max:20',
            'ringkasan'      => 'nullable|string|max:1000',
            'is_published'   => 'nullable|boolean',
            'file_modul'     => 'required|file|mimes:pdf|max:25600', // max 25MB (PDF only)
        ]);

        // Simpan ke private/local storage agar terlindungi dari direct public link
        $filePath = MediaStorage::store($request->file('file_modul'), 'modul_praktikum', 'local');
        if (!$filePath) {
            $detail = MediaStorage::lastError() ? ' (' . MediaStorage::lastError() . ')' : '';
            return back()->withInput()->with('error', 'Gagal mengunggah berkas PDF modul ke penyimpanan server. Pastikan konfigurasi storage aktif.' . $detail);
        }

        ModulPraktikum::create([
            'mata_kuliah_id' => $validated['mata_kuliah_id'],
            'urutan'         => $validated['urutan'] ?? 1,
            'judul'          => $validated['judul'],
            'slug'           => Str::slug($validated['judul']) . '-' . uniqid(),
            'versi'          => $validated['versi'] ?? '1.0',
            'ringkasan'      => $validated['ringkasan'] ?? null,
            'is_published'   => $request->has('is_published') ? (bool) $request->is_published : true,
            'file_path'      => $filePath,
            'published_at'   => now(),
        ]);

        return back()->with('success', 'Modul praktikum berhasil diunggah ke penyimpanan terproteksi.');
    }

    public function destroyModul(ModulPraktikum $modul): RedirectResponse
    {
        if ($modul->file_path) {
            MediaStorage::delete($modul->file_path, 'local');
            MediaStorage::delete($modul->file_path, 'public');
        }
        $modul->delete();

        return back()->with('success', 'Modul praktikum berhasil dihapus.');
    }

    public function updateModul(Request $request, ModulPraktikum $modul): RedirectResponse
    {
        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah_praktikum,id',
            'urutan'         => 'nullable|integer|min:1',
            'judul'          => 'required|string|max:255',
            'versi'          => 'nullable|string|max:20',
            'ringkasan'      => 'nullable|string|max:1000',
            'is_published'   => 'nullable|boolean',
            'file_modul'     => 'nullable|file|mimes:pdf|max:25600',
        ]);

        if ($request->hasFile('file_modul')) {
            $newFilePath = MediaStorage::store($request->file('file_modul'), 'modul_praktikum', 'local');
            if (!$newFilePath) {
                $detail = MediaStorage::lastError() ? ' (' . MediaStorage::lastError() . ')' : '';
                return back()->withInput()->with('error', 'Gagal mengunggah berkas PDF modul ke penyimpanan server. Pastikan konfigurasi storage aktif.' . $detail);
            }
            if ($modul->file_path) {
                MediaStorage::delete($modul->file_path, 'local');
                MediaStorage::delete($modul->file_path, 'public');
            }
            $modul->file_path = $newFilePath;
        }

        $modul->mata_kuliah_id = $validated['mata_kuliah_id'];
        $modul->urutan         = $validated['urutan'] ?? $modul->urutan;
        $modul->judul          = $validated['judul'];
        $modul->versi          = $validated['versi'] ?? $modul->versi;
        $modul->ringkasan      = $validated['ringkasan'] ?? $modul->ringkasan;
        $modul->is_published   = $request->has('is_published')
            ? filter_var($request->input('is_published'), FILTER_VALIDATE_BOOLEAN)
            : false;
        $modul->save();

        return back()->with('success', 'Modul praktikum berhasil diperbarui.');
    }

    /**
     * MODUL FASILITAS (Laboran & Superadmin).
     */
    public function fasilitas(Request $request): View
    {
        $adminLabId = $this->resolveAdminLabId($request);
        $query = Fasilitas::with('laboratorium')->orderBy('urutan');
        if ($adminLabId) {
            $query->where('laboratorium_id', $adminLabId);
        }
        $fasilitas = $query->get();
        $labs = Laboratorium::orderBy('urutan')->orderBy('id')->get();
        return view('admin.fasilitas.index', compact('fasilitas', 'labs', 'adminLabId'));
    }

    public function storeFasilitas(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'laboratorium_id'     => 'nullable|exists:laboratoriums,id',
            'judul'               => 'required|string|max:255',
            'kategori'            => 'required|string|max:100',
            'status_ketersediaan' => 'required|in:Tersedia,Dalam Perawatan,Dipinjam',
            'deskripsi_singkat'   => 'nullable|string',
            'sasaran'             => 'required|string|max:50',
            'cakupan'             => 'nullable|string',
            'urutan'              => 'nullable|integer',
            'foto'                => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $slug = \Illuminate\Support\Str::slug($validated['judul']) . '-' . rand(100, 999);
        $cakupan = null;
        if (!empty($validated['cakupan'])) {
            $cakupan = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $validated['cakupan'])));
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = MediaStorage::store($request->file('foto'), 'fasilitas');
            if (!$fotoPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto fasilitas ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
        }

        $bisaDipinjam = Auth::user()?->role === 'superadmin'
            ? ($request->has('bisa_dipinjam') ? filter_var($request->input('bisa_dipinjam'), FILTER_VALIDATE_BOOLEAN) : true)
            : true;

        Fasilitas::create([
            'laboratorium_id'     => $this->resolveTargetLabId($request),
            'judul'               => $validated['judul'],
            'slug'                => $slug,
            'kategori'            => $validated['kategori'],
            'status_ketersediaan' => $validated['status_ketersediaan'],
            'bisa_dipinjam'       => $bisaDipinjam,
            'deskripsi_singkat'   => $validated['deskripsi_singkat'] ?? null,
            'sasaran'             => $validated['sasaran'],
            'cakupan'             => $cakupan,
            'urutan'              => $validated['urutan'] ?? 0,
            'foto_path'           => $fotoPath,
            'is_active'           => true,
        ]);

        return back()->with('success', 'Fasilitas baru berhasil ditambahkan.');
    }

    public function updateFasilitas(Request $request, Fasilitas $fasilitas): RedirectResponse
    {
        $validated = $request->validate([
            'laboratorium_id'     => 'nullable|exists:laboratoriums,id',
            'judul'               => 'required|string|max:255',
            'kategori'            => 'required|string|max:100',
            'status_ketersediaan' => 'required|in:Tersedia,Dalam Perawatan,Dipinjam',
            'deskripsi_singkat'   => 'nullable|string',
            'sasaran'             => 'required|string|max:50',
            'cakupan'             => 'nullable|string',
            'urutan'              => 'nullable|integer',
            'foto'                => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $cakupan = null;
        if (!empty($validated['cakupan'])) {
            $cakupan = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $validated['cakupan'])));
        }

        if ($request->hasFile('foto')) {
            $newFotoPath = MediaStorage::store($request->file('foto'), 'fasilitas');
            if (!$newFotoPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto fasilitas ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
            MediaStorage::delete($fasilitas->foto_path);
            $fasilitas->foto_path = $newFotoPath;
        }

        $bisaDipinjam = Auth::user()?->role === 'superadmin'
            ? ($request->has('bisa_dipinjam') ? filter_var($request->input('bisa_dipinjam'), FILTER_VALIDATE_BOOLEAN) : false)
            : $fasilitas->bisa_dipinjam;

        $fasilitas->update([
            'laboratorium_id'     => $this->resolveTargetLabId($request, $fasilitas->laboratorium_id),
            'judul'               => $validated['judul'],
            'kategori'            => $validated['kategori'],
            'status_ketersediaan' => $validated['status_ketersediaan'],
            'bisa_dipinjam'       => $bisaDipinjam,
            'deskripsi_singkat'   => $validated['deskripsi_singkat'] ?? null,
            'sasaran'             => $validated['sasaran'],
            'cakupan'             => $cakupan,
            'urutan'              => $validated['urutan'] ?? $fasilitas->urutan,
        ]);

        return back()->with('success', 'Fasilitas berhasil diperbarui.');
    }

    /**
     * Toggle ON/OFF status apakah barang fasilitas boleh dipinjam (Khusus Superadmin).
     */
    public function togglePinjamFasilitas(Request $request, Fasilitas $fasilitas)
    {
        $fasilitas->bisa_dipinjam = !$fasilitas->bisa_dipinjam;
        $fasilitas->save();

        $label = $fasilitas->bisa_dipinjam ? 'Bisa Dipinjam (ON)' : 'Tidak Bisa Dipinjam (OFF)';
        $message = "Status peminjaman \"{$fasilitas->judul}\" diubah menjadi {$label}.";

        if ($request->expectsJson()) {
            return response()->json([
                'status'        => 'success',
                'bisa_dipinjam' => $fasilitas->bisa_dipinjam,
                'message'       => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function destroyFasilitas(Fasilitas $fasilitas): RedirectResponse
    {
        MediaStorage::delete($fasilitas->foto_path);
        $fasilitas->delete();
        return back()->with('success', 'Fasilitas berhasil dihapus.');
    }

    /**
     * MODUL MANAJEMEN USERS (Superadmin Only).
     */
    public function users(Request $request): View
    {
        $query = User::latest();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required_without:email|nullable|string|min:3|max:50|alpha_dash|unique:users,username',
            'email'    => 'required_without:username|nullable|email|unique:users,email',
            'nim_nip'  => 'required|string|max:30',
            'role'     => 'required|in:user,admin,superadmin',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name'     => $validated['name'],
            'username' => !empty($validated['username']) ? strtolower($validated['username']) : null,
            'email'    => $validated['email'] ?? null,
            'nim_nip'  => $validated['nim_nip'],
            'role'     => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required_without:email|nullable|string|min:3|max:50|alpha_dash|unique:users,username,' . $user->id,
            'email'    => 'required_without:username|nullable|email|unique:users,email,' . $user->id,
            'nim_nip'  => 'required|string|max:30',
            'role'     => 'required|in:user,admin,superadmin',
            'password' => 'nullable|string|min:6',
        ]);

        $user->name     = $validated['name'];
        $user->username = !empty($validated['username']) ? strtolower($validated['username']) : null;
        $user->email    = $validated['email'] ?? null;
        $user->nim_nip  = $validated['nim_nip'];
        $user->role     = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return back()->with('success', 'Data akun pengguna berhasil diperbarui.');
    }

    public function destroyUser(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();
        return back()->with('success', 'Akun berhasil dihapus.');
    }

    /**
     * MODUL EVENTS & REGISTRASI (Superadmin).
     */
    public function events(Request $request): View
    {
        $adminLabId = $this->resolveAdminLabId($request);
        $query = Event::with('materials', 'laboratorium')->withCount('materials')->latest();
        if ($adminLabId) {
            $query->where('laboratorium_id', $adminLabId);
        }
        $events = $query->paginate(15);
        $labs = Laboratorium::orderBy('urutan')->orderBy('id')->get();
        return view('admin.events.index', compact('events', 'labs', 'adminLabId'));
    }

    public function storeEvent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'laboratorium_id' => 'nullable|exists:laboratoriums,id',
            'judul'           => 'required|string|max:255',
            'kategori'        => 'required|in:Workshop,Praktikum,Sharing Session',
            'tanggal'         => 'required|date',
            'lokasi'          => 'required|string|max:150',
            'mentor_nama'     => 'nullable|string|max:100',
            'thumbnail'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'archive_file'    => 'nullable|file|mimes:pdf,ppt,pptx,doc,docx,zip,jpg,jpeg,png,webp|max:15360',
            'archive_title'   => 'nullable|string|max:150',
            'archive_link'    => 'nullable|url|max:500',
        ]);

        $slug = \Illuminate\Support\Str::slug($validated['judul']) . '-' . rand(100, 999);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = MediaStorage::store($request->file('thumbnail'), 'events');
            if (!$thumbnailPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah poster event ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
        }

        $archivePath = null;
        $archiveFile = $request->file('archive_file');
        if ($archiveFile) {
            $archivePath = MediaStorage::store($archiveFile, 'event_materials');
            if (!$archivePath) {
                MediaStorage::delete($thumbnailPath);
                return back()->withInput()->with('error', 'Gagal mengunggah berkas arsip ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
        }

        $event = Event::create([
            'laboratorium_id'   => $this->resolveTargetLabId($request),
            'judul'             => $validated['judul'],
            'slug'              => $slug,
            'kategori'          => $validated['kategori'],
            'kuota_total'       => 0,
            'tanggal'           => $validated['tanggal'],
            'lokasi'            => $validated['lokasi'],
            'mentor_nama'       => $validated['mentor_nama'] ?? null,
            'thumbnail_path'    => $thumbnailPath,
            'status'            => 'Akan Datang',
            'status_registrasi' => 'Closed',
        ]);

        if ($archiveFile && $archivePath) {
            $ext = strtolower($archiveFile->getClientOriginalExtension());
            $tipe = match (true) {
                $ext === 'pdf' => 'pdf',
                in_array($ext, ['ppt', 'pptx']) => 'ppt',
                in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) => 'image',
                default => 'doc',
            };
            EventMaterial::create([
                'event_id'  => $event->id,
                'nama'      => $validated['archive_title'] ?: $archiveFile->getClientOriginalName(),
                'tipe'      => $tipe,
                'file_path' => $archivePath,
            ]);
        }

        if (!empty($validated['archive_link'])) {
            EventMaterial::create([
                'event_id'   => $event->id,
                'nama'       => $validated['archive_title'] ?: 'Tautan Dokumentasi',
                'tipe'       => 'link',
                'github_url' => $validated['archive_link'],
            ]);
        }

        return back()->with('success', 'Agenda baru berhasil ditambahkan.');
    }

    public function storeEventMaterial(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'nama'         => 'nullable|string|max:150',
            'archive_file' => 'nullable|file|mimes:pdf,ppt,pptx,doc,docx,zip,jpg,jpeg,png,webp|max:15360',
            'archive_link' => 'nullable|url|max:500',
        ]);

        if (!$request->hasFile('archive_file') && empty($validated['archive_link'])) {
            return back()->with('error', 'Harap unggah file dokumentasi atau masukkan tautan dokumentasi.');
        }

        if ($request->hasFile('archive_file')) {
            $file = $request->file('archive_file');
            $ext = strtolower($file->getClientOriginalExtension());
            $tipe = match (true) {
                $ext === 'pdf' => 'pdf',
                in_array($ext, ['ppt', 'pptx']) => 'ppt',
                in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) => 'image',
                default => 'doc',
            };
            $archivePath = MediaStorage::store($file, 'event_materials');
            if (!$archivePath) {
                return back()->withInput()->with('error', 'Gagal mengunggah berkas arsip ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
            EventMaterial::create([
                'event_id'  => $event->id,
                'nama'      => $validated['nama'] ?: $file->getClientOriginalName(),
                'tipe'      => $tipe,
                'file_path' => $archivePath,
            ]);
        }

        if (!empty($validated['archive_link'])) {
            EventMaterial::create([
                'event_id'   => $event->id,
                'nama'       => $validated['nama'] ?: 'Tautan Dokumentasi / Materi',
                'tipe'       => 'link',
                'github_url' => $validated['archive_link'],
            ]);
        }

        return back()->with('success', 'File arsip & dokumentasi berhasil ditambahkan ke agenda.');
    }

    public function destroyEventMaterial(EventMaterial $material): RedirectResponse
    {
        MediaStorage::delete($material->file_path);
        $material->delete();
        return back()->with('success', 'Berkas arsip berhasil dihapus.');
    }

    public function updateEvent(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'laboratorium_id' => 'nullable|exists:laboratoriums,id',
            'judul'           => 'required|string|max:255',
            'kategori'        => 'required|in:Workshop,Praktikum,Sharing Session',
            'tanggal'         => 'required|date',
            'lokasi'          => 'required|string|max:150',
            'mentor_nama'     => 'nullable|string|max:100',
            'status'          => 'required|in:Akan Datang,Berlangsung,Selesai',
            'thumbnail'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('thumbnail')) {
            $newThumbnailPath = MediaStorage::store($request->file('thumbnail'), 'events');
            if (!$newThumbnailPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah poster event ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
            MediaStorage::delete($event->thumbnail_path);
            $event->thumbnail_path = $newThumbnailPath;
        }

        $event->update([
            'laboratorium_id' => $this->resolveTargetLabId($request, $event->laboratorium_id),
            'judul'           => $validated['judul'],
            'kategori'        => $validated['kategori'],
            'tanggal'         => $validated['tanggal'],
            'lokasi'          => $validated['lokasi'],
            'mentor_nama'     => $validated['mentor_nama'] ?? null,
            'status'          => $validated['status'],
        ]);

        return back()->with('success', 'Data agenda event berhasil diperbarui.');
    }

    public function destroyEvent(Event $event): RedirectResponse
    {
        MediaStorage::delete($event->thumbnail_path);
        foreach ($event->materials as $mat) {
            MediaStorage::delete($mat->file_path);
        }
        $event->delete();
        return back()->with('success', 'Event berhasil dihapus.');
    }

    /**
     * MODUL KOMUNITAS & FORUM (Superadmin Moderasi).
     */
    public function komunitas(): View
    {
        $threads = Thread::with('user')->withCount('votes')->latest()->paginate(20);
        return view('admin.komunitas.index', compact('threads'));
    }

    public function toggleSolveThread(Thread $thread): RedirectResponse
    {
        $thread->update(['is_solved' => !$thread->is_solved]);
        return back()->with('success', 'Status solved thread diperbarui.');
    }

    public function destroyThread(Thread $thread): RedirectResponse
    {
        $thread->delete();
        return back()->with('success', 'Thread berhasil dihapus.');
    }

    /**
     * MODUL DOSEN & PENELITI (Superadmin Only).
     */
    public function dosen(): View
    {
        $dosen = Dosen::orderBy('nama')->paginate(15);
        return view('admin.dosen.index', compact('dosen'));
    }

    public function storeDosen(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'         => 'required|string|max:255',
            'nip'          => 'nullable|string|max:50',
            'prodi'        => 'required|string|max:20',
            'keahlian'     => 'nullable|string|max:255',
            'bidang_minat' => 'nullable|string|max:255',
            'email'        => 'nullable|email|max:100',
            'no_telp'      => 'nullable|string|max:30',
            'foto'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = MediaStorage::store($request->file('foto'), 'dosen');
            if (!$fotoPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto dosen ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
        }

        Dosen::create([
            'nama'         => $validated['nama'],
            'nip'          => $validated['nip'] ?? null,
            'prodi'        => $validated['prodi'],
            'keahlian'     => $validated['keahlian'] ?? null,
            'bidang_minat' => $validated['bidang_minat'] ?? null,
            'email'        => $validated['email'] ?? null,
            'no_telp'      => $validated['no_telp'] ?? null,
            'foto_path'    => $fotoPath,
            'is_active'    => true,
        ]);

        return back()->with('success', 'Data dosen/peneliti berhasil ditambahkan.');
    }

    public function updateDosen(Request $request, Dosen $dosen): RedirectResponse
    {
        $validated = $request->validate([
            'nama'         => 'required|string|max:255',
            'nip'          => 'nullable|string|max:50',
            'prodi'        => 'required|string|max:20',
            'keahlian'     => 'nullable|string|max:255',
            'bidang_minat' => 'nullable|string|max:255',
            'email'        => 'nullable|email|max:100',
            'no_telp'      => 'nullable|string|max:30',
            'foto'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('foto')) {
            $newFotoPath = MediaStorage::store($request->file('foto'), 'dosen');
            if (!$newFotoPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto dosen ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
            MediaStorage::delete($dosen->foto_path);
            $dosen->foto_path = $newFotoPath;
        }

        $dosen->nama         = $validated['nama'];
        $dosen->nip          = $validated['nip'] ?? null;
        $dosen->prodi        = $validated['prodi'];
        $dosen->keahlian     = $validated['keahlian'] ?? null;
        $dosen->bidang_minat = $validated['bidang_minat'] ?? null;
        $dosen->email        = $validated['email'] ?? null;
        $dosen->no_telp      = $validated['no_telp'] ?? null;
        $dosen->save();

        return back()->with('success', 'Data dosen/peneliti berhasil diperbarui.');
    }

    public function destroyDosen(Dosen $dosen): RedirectResponse
    {
        MediaStorage::delete($dosen->foto_path);
        $dosen->delete();
        return back()->with('success', 'Data dosen berhasil dihapus.');
    }

    /**
     * MODUL PROFIL & STATISTIK LABORATORIUM (Superadmin Only).
     */
    public function profil(Request $request): View
    {
        $adminLabId = $this->resolveAdminLabId($request);
        $profilsQuery = ProfilLaboratorium::with('laboratorium')->orderBy('laboratorium_id')->orderBy('urutan');
        $statsQuery   = StatistikUmum::with('laboratorium')->orderBy('laboratorium_id')->orderBy('urutan');
        if ($adminLabId) {
            $profilsQuery->where('laboratorium_id', $adminLabId);
            $statsQuery->where('laboratorium_id', $adminLabId);
        }
        $profils = $profilsQuery->get();
        $stats   = $statsQuery->get();
        return view('admin.profil.index', compact('profils', 'stats'));
    }

    public function updateProfil(Request $request, ProfilLaboratorium $profil): RedirectResponse
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:255',
            'gelar'     => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('foto')) {
            $newFotoPath = MediaStorage::store($request->file('foto'), 'profil');
            if (!$newFotoPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto profil ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
            MediaStorage::delete($profil->foto_path);
            $profil->foto_path = $newFotoPath;
        }

        $profil->nama      = $validated['nama'];
        $profil->gelar     = $validated['gelar'] ?? null;
        $profil->deskripsi = $validated['deskripsi'] ?? null;
        $profil->save();

        return back()->with('success', 'Profil pimpinan laboratorium berhasil diperbarui.');
    }

    public function updateStatistik(Request $request, StatistikUmum $stat): RedirectResponse
    {
        $validated = $request->validate([
            'nilai'  => 'required|string|max:20',
            'satuan' => 'nullable|string|max:30',
        ]);

        $stat->update($validated);
        return back()->with('success', 'Angka statistik berhasil diperbarui.');
    }

    // =========================================================================
    // MODUL BERITA & PENGUMUMAN (Superadmin Only)
    // =========================================================================

    public function berita(Request $request): View
    {
        $adminLabId = $this->resolveAdminLabId($request);
        $query = Berita::with('laboratorium')->latest();
        if ($adminLabId) {
            $query->where('laboratorium_id', $adminLabId);
        }
        $beritaList = $query->paginate(15);
        $labs = Laboratorium::orderBy('urutan')->orderBy('id')->get();
        return view('admin.berita.index', compact('beritaList', 'labs', 'adminLabId'));
    }

    public function storeBerita(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'laboratorium_id' => 'nullable|exists:laboratoriums,id',
            'judul'           => 'required|string|max:255',
            'kategori'        => 'required|in:Berita,Pengumuman,Agenda',
            'ringkasan'       => 'nullable|string|max:500',
            'isi'             => 'required|string',
            'penulis'         => 'nullable|string|max:100',
            'foto'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = MediaStorage::store($request->file('foto'), 'berita');
            if (!$fotoPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto berita ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
        }

        $slug = Str::slug($validated['judul']) . '-' . rand(100, 999);

        Berita::create([
            'laboratorium_id' => $this->resolveTargetLabId($request),
            'judul'           => $validated['judul'],
            'slug'            => $slug,
            'kategori'        => $validated['kategori'],
            'ringkasan'       => $validated['ringkasan'] ?? null,
            'isi'             => $validated['isi'],
            'penulis'         => $validated['penulis'] ?? 'Admin Lab SI',
            'foto_path'       => $fotoPath,
            'published_at'    => now(),
            'is_active'       => true,
        ]);

        return back()->with('success', 'Berita/pengumuman berhasil ditambahkan.');
    }

    public function updateBerita(Request $request, Berita $berita): RedirectResponse
    {
        $validated = $request->validate([
            'laboratorium_id' => 'nullable|exists:laboratoriums,id',
            'judul'           => 'required|string|max:255',
            'kategori'        => 'required|in:Berita,Pengumuman,Agenda',
            'ringkasan'       => 'nullable|string|max:500',
            'isi'             => 'required|string',
            'penulis'         => 'nullable|string|max:100',
            'is_active'       => 'nullable|boolean',
            'foto'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('foto')) {
            $newFotoPath = MediaStorage::store($request->file('foto'), 'berita');
            if (!$newFotoPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto berita ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
            MediaStorage::delete($berita->foto_path);
            $berita->foto_path = $newFotoPath;
        }

        $berita->laboratorium_id = $this->resolveTargetLabId($request, $berita->laboratorium_id);
        $berita->judul     = $validated['judul'];
        $berita->kategori  = $validated['kategori'];
        $berita->ringkasan = $validated['ringkasan'] ?? null;
        $berita->isi       = $validated['isi'];
        $berita->penulis   = $validated['penulis'] ?? 'Admin Lab SI';
        $berita->is_active = $request->has('is_active')
            ? filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN)
            : false;
        $berita->save();

        return back()->with('success', 'Berita/pengumuman berhasil diperbarui.');
    }

    public function destroyBerita(Berita $berita): RedirectResponse
    {
        MediaStorage::delete($berita->foto_path);
        $berita->delete();
        return back()->with('success', 'Berita berhasil dihapus.');
    }

    // =========================================================================
    // MODUL GALERI & TESTIMONI (Superadmin Only)
    // =========================================================================

    public function galeriTestimoni(Request $request): View
    {
        $adminLabId = $this->resolveAdminLabId($request);
        $galeriQuery = Galeri::with('laboratorium')->orderBy('urutan');
        $testimoniQuery = Testimoni::with('laboratorium')->orderBy('urutan');
        if ($adminLabId) {
            $galeriQuery->where('laboratorium_id', $adminLabId);
            $testimoniQuery->where('laboratorium_id', $adminLabId);
        }
        $galeriList = $galeriQuery->get();
        $testimoniList = $testimoniQuery->get();
        $labs = Laboratorium::orderBy('urutan')->orderBy('id')->get();
        return view('admin.galeri.index', compact('galeriList', 'testimoniList', 'labs', 'adminLabId'));
    }

    public function storeGaleri(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'laboratorium_id' => 'nullable|exists:laboratoriums,id',
            'judul'           => 'required|string|max:255',
            'deskripsi'       => 'nullable|string|max:500',
            'kategori'        => 'required|in:Praktikum,Workshop,Riset',
            'urutan'          => 'nullable|integer',
            'foto'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = MediaStorage::store($request->file('foto'), 'galeri');
            if (!$fotoPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto galeri ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
        }

        Galeri::create([
            'laboratorium_id' => $this->resolveTargetLabId($request),
            'judul'           => $validated['judul'],
            'deskripsi'       => $validated['deskripsi'] ?? null,
            'kategori'        => $validated['kategori'],
            'urutan'          => $validated['urutan'] ?? 0,
            'foto_path'       => $fotoPath,
            'is_active'       => true,
        ]);

        return back()->with('success', 'Galeri berhasil ditambahkan.');
    }

    public function updateGaleri(Request $request, Galeri $galeri): RedirectResponse
    {
        $validated = $request->validate([
            'laboratorium_id' => 'nullable|exists:laboratoriums,id',
            'judul'           => 'required|string|max:255',
            'deskripsi'       => 'nullable|string|max:500',
            'kategori'        => 'required|in:Praktikum,Workshop,Riset',
            'urutan'          => 'nullable|integer',
            'foto'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('foto')) {
            $newFotoPath = MediaStorage::store($request->file('foto'), 'galeri');
            if (!$newFotoPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto galeri ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
            MediaStorage::delete($galeri->foto_path);
            $galeri->foto_path = $newFotoPath;
        }

        $galeri->laboratorium_id = $this->resolveTargetLabId($request, $galeri->laboratorium_id);
        $galeri->judul     = $validated['judul'];
        $galeri->deskripsi = $validated['deskripsi'] ?? null;
        $galeri->kategori  = $validated['kategori'];
        $galeri->urutan    = $validated['urutan'] ?? 0;
        $galeri->save();

        return back()->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroyGaleri(Galeri $galeri): RedirectResponse
    {
        MediaStorage::delete($galeri->foto_path);
        $galeri->delete();
        return back()->with('success', 'Galeri berhasil dihapus.');
    }

    public function storeTestimoni(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'laboratorium_id' => 'nullable|exists:laboratoriums,id',
            'nama'            => 'required|string|max:100',
            'role'            => 'required|string|max:100',
            'angkatan'        => 'nullable|string|max:50',
            'kutipan'         => 'required|string|max:600',
            'urutan'          => 'nullable|integer',
            'foto'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = MediaStorage::store($request->file('foto'), 'testimoni');
            if (!$fotoPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto testimoni ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
        }

        Testimoni::create([
            'laboratorium_id' => $this->resolveTargetLabId($request),
            'nama'            => $validated['nama'],
            'role'            => $validated['role'],
            'angkatan'        => $validated['angkatan'] ?? null,
            'kutipan'         => $validated['kutipan'],
            'urutan'          => $validated['urutan'] ?? 0,
            'foto_path'       => $fotoPath,
            'is_active'       => true,
        ]);

        return back()->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function updateTestimoni(Request $request, Testimoni $testimoni): RedirectResponse
    {
        $validated = $request->validate([
            'laboratorium_id' => 'nullable|exists:laboratoriums,id',
            'nama'            => 'required|string|max:100',
            'role'            => 'required|string|max:100',
            'angkatan'        => 'nullable|string|max:50',
            'kutipan'         => 'required|string|max:600',
            'urutan'          => 'nullable|integer',
            'foto'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('foto')) {
            $newFotoPath = MediaStorage::store($request->file('foto'), 'testimoni');
            if (!$newFotoPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto testimoni ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
            MediaStorage::delete($testimoni->foto_path);
            $testimoni->foto_path = $newFotoPath;
        }

        $testimoni->laboratorium_id = $this->resolveTargetLabId($request, $testimoni->laboratorium_id);
        $testimoni->nama     = $validated['nama'];
        $testimoni->role     = $validated['role'];
        $testimoni->angkatan = $validated['angkatan'] ?? null;
        $testimoni->kutipan  = $validated['kutipan'];
        $testimoni->urutan   = $validated['urutan'] ?? 0;
        $testimoni->save();

        return back()->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroyTestimoni(Testimoni $testimoni): RedirectResponse
    {
        MediaStorage::delete($testimoni->foto_path);
        $testimoni->delete();
        return back()->with('success', 'Testimoni berhasil dihapus.');
    }

    // =========================================================================
    // MODUL KATALOG LAYANAN LABORATORIUM
    // =========================================================================

    public function layanan(Request $request): View
    {
        $adminLabId = $this->resolveAdminLabId($request);
        $query = Layanan::with('laboratorium')->orderBy('urutan');
        if ($adminLabId) {
            $query->where('laboratorium_id', $adminLabId);
        }
        $layananList = $query->paginate(15);
        $labs = Laboratorium::orderBy('urutan')->orderBy('id')->get();
        return view('admin.layanan.index', compact('layananList', 'labs', 'adminLabId'));
    }

    public function storeLayanan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'laboratorium_id'   => 'nullable|exists:laboratoriums,id',
            'judul'             => 'required|string|max:255',
            'sasaran'           => 'required|in:mahasiswa,dosen,umum',
            'deskripsi_singkat' => 'required|string',
            'deskripsi_lengkap' => 'nullable|string',
            'cakupan'           => 'nullable|string',
            'urutan'            => 'nullable|integer',
            'foto'              => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $slug = Str::slug($validated['judul']) . '-' . rand(100, 999);

        $cakupan = null;
        if (!empty($validated['cakupan'])) {
            $cakupan = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $validated['cakupan'])));
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = MediaStorage::store($request->file('foto'), 'layanan');
            if (!$fotoPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto layanan ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
        }

        Layanan::create([
            'laboratorium_id'   => $this->resolveTargetLabId($request),
            'judul'             => $validated['judul'],
            'slug'              => $slug,
            'sasaran'           => $validated['sasaran'],
            'deskripsi_singkat' => $validated['deskripsi_singkat'],
            'deskripsi_lengkap' => $validated['deskripsi_lengkap'] ?? null,
            'cakupan'           => $cakupan,
            'urutan'            => $validated['urutan'] ?? 0,
            'foto_path'         => $fotoPath,
            'is_active'         => true,
        ]);

        return back()->with('success', 'Layanan laboratorium baru berhasil ditambahkan.');
    }

    public function updateLayanan(Request $request, Layanan $layanan): RedirectResponse
    {
        $validated = $request->validate([
            'laboratorium_id'   => 'nullable|exists:laboratoriums,id',
            'judul'             => 'required|string|max:255',
            'sasaran'           => 'required|in:mahasiswa,dosen,umum',
            'deskripsi_singkat' => 'required|string',
            'deskripsi_lengkap' => 'nullable|string',
            'cakupan'           => 'nullable|string',
            'urutan'            => 'nullable|integer',
            'foto'              => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $cakupan = null;
        if (!empty($validated['cakupan'])) {
            $cakupan = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $validated['cakupan'])));
        }

        if ($request->hasFile('foto')) {
            $newFotoPath = MediaStorage::store($request->file('foto'), 'layanan');
            if (!$newFotoPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto layanan ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
            MediaStorage::delete($layanan->foto_path);
            $layanan->foto_path = $newFotoPath;
        }

        $layanan->update([
            'laboratorium_id'   => $this->resolveTargetLabId($request, $layanan->laboratorium_id),
            'judul'             => $validated['judul'],
            'sasaran'           => $validated['sasaran'],
            'deskripsi_singkat' => $validated['deskripsi_singkat'],
            'deskripsi_lengkap' => $validated['deskripsi_lengkap'] ?? null,
            'cakupan'           => $cakupan,
            'urutan'            => $validated['urutan'] ?? $layanan->urutan,
        ]);

        return back()->with('success', 'Layanan laboratorium berhasil diperbarui.');
    }

    public function destroyLayanan(Layanan $layanan): RedirectResponse
    {
        MediaStorage::delete($layanan->foto_path);
        $layanan->delete();
        return back()->with('success', 'Layanan laboratorium berhasil dihapus.');
    }

    /**
     * MODUL LAPORAN & REKAPITULASI KEGIATAN LABORATORIUM (Khusus Superadmin).
     */
    public function laporan(Request $request): View
    {
        $periode = $request->input('periode', 'semua');
        $startDate = null;
        $endDate = null;

        $now = \Carbon\Carbon::now();

        if ($periode === 'bulan_ini') {
            $startDate = $now->copy()->startOfMonth();
            $endDate = $now->copy()->endOfMonth();
        } elseif ($periode === 'semester_ganjil') {
            // Semester Ganjil: September - Januari
            $startDate = \Carbon\Carbon::create($now->year, 9, 1)->startOfDay();
            $endDate = \Carbon\Carbon::create($now->year + 1, 1, 31)->endOfDay();
        } elseif ($periode === 'semester_genap') {
            // Semester Genap: Februari - Juni
            $startDate = \Carbon\Carbon::create($now->year, 2, 1)->startOfDay();
            $endDate = \Carbon\Carbon::create($now->year, 6, 30)->endOfDay();
        } elseif ($periode === 'custom' && $request->filled('start_date') && $request->filled('end_date')) {
            $startDate = \Carbon\Carbon::parse($request->input('start_date'))->startOfDay();
            $endDate = \Carbon\Carbon::parse($request->input('end_date'))->endOfDay();
        }

        // 1. Rekap Peminjaman Lab & Alat
        $peminjamanQuery = Peminjaman::with('ruangLab', 'fasilitas')->latest();
        if ($startDate && $endDate) {
            $peminjamanQuery->whereBetween('tanggal_mulai', [$startDate->toDateString(), $endDate->toDateString()]);
        }
        $peminjamanList = $peminjamanQuery->get();

        // 2. Rekap Agenda, Pelatihan & Workshop
        $eventsQuery = Event::latest('tanggal');
        if ($startDate && $endDate) {
            $eventsQuery->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()]);
        }
        $eventsList = $eventsQuery->get();

        // 3. Rekap Praktikum & Modul
        $praktikumList = MataKuliahPraktikum::with('ruangLab')->withCount('modul')->orderBy('ruang_lab_id')->orderBy('hari')->get();

        // 4. Ringkasan Angka Statistik
        $totalPeminjamanSelesai = $peminjamanList->whereIn('status', ['Disetujui', 'Selesai'])->count();
        $totalEventSelesai      = $eventsList->count();
        $totalPraktikumAktif    = $praktikumList->where('status', 'aktif')->count();

        return view('admin.laporan.index', compact(
            'peminjamanList',
            'eventsList',
            'praktikumList',
            'periode',
            'startDate',
            'endDate',
            'totalPeminjamanSelesai',
            'totalEventSelesai',
            'totalPraktikumAktif'
        ));
    }

    // =========================================================================
    // MODUL MANAJEMEN LABORATORIUM DINAMIS (Superadmin Only)
    // =========================================================================

    public function laboratorium(): View
    {
        $laboratoriumList = Laboratorium::withCount([
            'fasilitas',
            'layanan',
            'events',
            'ruangLab',
            'mataKuliahPraktikum',
        ])->orderBy('urutan')->orderBy('id')->get();

        return view('admin.laboratorium.index', compact('laboratoriumList'));
    }

    public function storeLaboratorium(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode'       => 'required|string|max:20',
            'nama'       => 'required|string|max:150',
            'singkatan'  => 'required|string|max:60',
            'tagline'    => 'nullable|string|max:255',
            'deskripsi'  => 'nullable|string',
            'lokasi'     => 'nullable|string|max:150',
            'urutan'     => 'nullable|integer|min:0',
            'is_default' => 'nullable|boolean',
            'is_active'  => 'nullable|boolean',
            'logo'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $baseSlug = Str::slug($validated['kode'] ?: $validated['singkatan']);
        $slug = $baseSlug ?: 'lab';
        $suffix = 1;
        while (Laboratorium::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = MediaStorage::store($request->file('logo'), 'laboratorium');
            if (!$logoPath) {
                $detail = MediaStorage::lastError() ? ' (' . MediaStorage::lastError() . ')' : '';
                return back()->withInput()->with('error', 'Gagal mengunggah logo laboratorium ke storage server.' . $detail);
            }
        }

        $isDefault = $request->boolean('is_default');
        if ($isDefault) {
            Laboratorium::query()->update(['is_default' => false]);
        }

        $lab = Laboratorium::create([
            'kode'       => strtoupper(trim($validated['kode'])),
            'slug'       => $slug,
            'nama'       => $validated['nama'],
            'singkatan'  => $validated['singkatan'],
            'tagline'    => $validated['tagline'] ?? null,
            'deskripsi'  => $validated['deskripsi'] ?? null,
            'lokasi'     => $validated['lokasi'] ?? null,
            'logo_path'  => $logoPath,
            'is_default' => $isDefault,
            'urutan'     => $validated['urutan'] ?? 0,
            'is_active'  => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        $this->seedDefaultsForLab($lab);

        return back()->with('success', "Laboratorium \"{$lab->nama}\" berhasil ditambahkan beserta template profil & statistik awalnya.");
    }

    public function updateLaboratorium(Request $request, Laboratorium $laboratorium): RedirectResponse
    {
        $validated = $request->validate([
            'kode'       => 'required|string|max:20',
            'nama'       => 'required|string|max:150',
            'singkatan'  => 'required|string|max:60',
            'tagline'    => 'nullable|string|max:255',
            'deskripsi'  => 'nullable|string',
            'lokasi'     => 'nullable|string|max:150',
            'urutan'     => 'nullable|integer|min:0',
            'is_default' => 'nullable|boolean',
            'is_active'  => 'nullable|boolean',
            'logo'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('logo')) {
            $newLogo = MediaStorage::store($request->file('logo'), 'laboratorium');
            if (!$newLogo) {
                $detail = MediaStorage::lastError() ? ' (' . MediaStorage::lastError() . ')' : '';
                return back()->withInput()->with('error', 'Gagal mengunggah logo laboratorium ke storage server.' . $detail);
            }
            MediaStorage::delete($laboratorium->logo_path);
            $laboratorium->logo_path = $newLogo;
        }

        $isDefault = $request->boolean('is_default');
        if ($isDefault) {
            Laboratorium::where('id', '!=', $laboratorium->id)->update(['is_default' => false]);
        } elseif ($laboratorium->is_default && !$isDefault) {
            // Jangan biarkan tanpa lab default jika masih ada lab ini
            $isDefault = true;
        }

        $laboratorium->kode       = strtoupper(trim($validated['kode']));
        $laboratorium->nama       = $validated['nama'];
        $laboratorium->singkatan  = $validated['singkatan'];
        $laboratorium->tagline    = $validated['tagline'] ?? null;
        $laboratorium->deskripsi  = $validated['deskripsi'] ?? null;
        $laboratorium->lokasi     = $validated['lokasi'] ?? null;
        $laboratorium->urutan     = $validated['urutan'] ?? $laboratorium->urutan;
        $laboratorium->is_default = $isDefault;
        $laboratorium->is_active  = $isDefault ? true : $request->boolean('is_active');
        $laboratorium->save();

        return back()->with('success', "Data laboratorium \"{$laboratorium->nama}\" berhasil diperbarui.");
    }

    public function setDefaultLaboratorium(Laboratorium $laboratorium): RedirectResponse
    {
        Laboratorium::query()->update(['is_default' => false]);
        $laboratorium->update([
            'is_default' => true,
            'is_active'  => true,
        ]);

        return back()->with('success', "\"{$laboratorium->nama}\" ditetapkan sebagai Laboratorium Default saat halaman Home dibuka.");
    }

    public function destroyLaboratorium(Laboratorium $laboratorium): RedirectResponse
    {
        if (Laboratorium::count() <= 1) {
            return back()->with('error', 'Minimal harus ada 1 laboratorium aktif di sistem.');
        }

        if ($laboratorium->is_default) {
            return back()->with('error', 'Laboratorium default tidak dapat dihapus. Jadikan laboratorium lain sebagai default terlebih dahulu.');
        }

        MediaStorage::delete($laboratorium->logo_path);
        $nama = $laboratorium->nama;
        $laboratorium->delete();

        if (session('admin_lab_id') == $laboratorium->id) {
            session()->forget('admin_lab_id');
        }

        return back()->with('success', "Laboratorium \"{$nama}\" berhasil dihapus.");
    }

    private function seedDefaultsForLab(Laboratorium $lab): void
    {
        if (StatistikUmum::where('laboratorium_id', $lab->id)->doesntExist()) {
            $defaultStats = [
                ['key' => 'ruang_lab', 'label' => 'Ruang Praktikum', 'nilai' => '2', 'satuan' => ' Ruang', 'urutan' => 1],
                ['key' => 'pc_workstation', 'label' => 'PC Workstation', 'nilai' => '40+', 'satuan' => '', 'urutan' => 2],
                ['key' => 'asisten_lab', 'label' => 'Asisten Lab Aktif', 'nilai' => '8+', 'satuan' => '', 'urutan' => 3],
                ['key' => 'integrasi', 'label' => 'Terintegrasi Online', 'nilai' => '100', 'satuan' => '%', 'urutan' => 4],
            ];
            foreach ($defaultStats as $st) {
                StatistikUmum::create(array_merge($st, [
                    'laboratorium_id' => $lab->id,
                    'is_active'       => true,
                ]));
            }
        }

        if (ProfilLaboratorium::where('laboratorium_id', $lab->id)->doesntExist()) {
            ProfilLaboratorium::create([
                'laboratorium_id' => $lab->id,
                'jabatan'         => 'kepala_lab',
                'nama'            => 'Kepala ' . $lab->singkatan,
                'gelar'           => 'S.Kom., M.Kom.',
                'deskripsi'       => 'Mengkoordinasikan kegiatan praktikum, riset, dan layanan pada ' . $lab->nama . '.',
                'urutan'          => 1,
                'is_active'       => true,
            ]);
            ProfilLaboratorium::create([
                'laboratorium_id' => $lab->id,
                'jabatan'         => 'laboran',
                'nama'            => 'Laboran ' . $lab->singkatan,
                'gelar'           => 'S.Kom.',
                'deskripsi'       => 'Pengelola operasional harian, peminjaman fasilitas, dan asistensi di ' . $lab->nama . '.',
                'urutan'          => 2,
                'is_active'       => true,
            ]);
        }
    }
}

