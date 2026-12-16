<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Event;
use App\Models\Fasilitas;
use App\Models\Laboratorium;
use App\Models\Layanan;
use App\Models\MataKuliahPraktikum;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MultiLabAndGuestAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_landing_page_loads_default_lab_bis_for_guest_without_login(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSeeText('Laboratorium Bisnis Intelijen Sistem');
        $response->assertSeeText('Laboratorium');
        $response->assertSeeText('Masuk');
    }

    public function test_switching_lab_filters_fasilitas_layanan_aktifitas_and_modul_while_riset_is_shared(): void
    {
        $bis = Laboratorium::where('slug', 'bis')->firstOrFail();
        $ti  = Laboratorium::where('slug', 'ti')->firstOrFail();

        Fasilitas::create([
            'laboratorium_id' => $bis->id,
            'judul'           => 'Workstation Analitik Power BI',
            'slug'            => 'ws-power-bi',
            'kategori'        => 'Hardware',
            'sasaran'         => 'mahasiswa',
            'bisa_dipinjam'   => true,
            'is_active'       => true,
        ]);

        Fasilitas::create([
            'laboratorium_id' => $ti->id,
            'judul'           => 'Router Mikrotik CCR Lab TI',
            'slug'            => 'router-ccr-ti',
            'kategori'        => 'Jaringan',
            'sasaran'         => 'mahasiswa',
            'bisa_dipinjam'   => true,
            'is_active'       => true,
        ]);

        Layanan::create([
            'laboratorium_id'   => $bis->id,
            'judul'             => 'Klinik Data & BI',
            'slug'              => 'klinik-data-bi',
            'deskripsi_singkat' => 'Layanan analitik BIS',
            'sasaran'           => 'mahasiswa',
            'is_active'         => true,
        ]);

        Layanan::create([
            'laboratorium_id'   => $ti->id,
            'judul'             => 'Uji Topologi Jaringan',
            'slug'              => 'uji-topologi-jaringan',
            'deskripsi_singkat' => 'Layanan infrastruktur TI',
            'sasaran'           => 'mahasiswa',
            'is_active'         => true,
        ]);

        Event::create([
            'laboratorium_id' => $bis->id,
            'judul'           => 'Bootcamp Business Intelligence',
            'slug'            => 'bootcamp-bi',
            'kategori'        => 'Workshop',
            'tanggal'         => now()->addDays(5)->toDateString(),
            'lokasi'          => 'Lab BIS',
            'status'          => 'Akan Datang',
            'is_active'       => true,
        ]);

        Event::create([
            'laboratorium_id' => $ti->id,
            'judul'           => 'Workshop Mikrotik Automation',
            'slug'            => 'workshop-mikrotik',
            'kategori'        => 'Workshop',
            'tanggal'         => now()->addDays(6)->toDateString(),
            'lokasi'          => 'Lab TI',
            'status'          => 'Akan Datang',
            'is_active'       => true,
        ]);

        MataKuliahPraktikum::create([
            'laboratorium_id' => $bis->id,
            'nama'            => 'Praktikum Data Warehouse',
            'semester'        => 5,
            'sks'             => 2,
            'status'          => 'aktif',
        ]);

        MataKuliahPraktikum::create([
            'laboratorium_id' => $ti->id,
            'nama'            => 'Praktikum Jaringan Komputer',
            'semester'        => 3,
            'sks'             => 2,
            'status'          => 'aktif',
        ]);

        Dosen::create([
            'nama'      => 'Dr. Budi Riset Bersama',
            'prodi'     => 'S1',
            'keahlian'  => 'Sistem Informasi',
            'is_active' => true,
        ]);

        // 1. Default = Lab BIS
        $this->get('/fasilitas')->assertStatus(200)
            ->assertSeeText('Workstation Analitik Power BI')
            ->assertDontSeeText('Router Mikrotik CCR Lab TI');

        $this->get('/layanan')->assertStatus(200)
            ->assertSeeText('Klinik Data & BI')
            ->assertDontSeeText('Uji Topologi Jaringan');

        $this->get('/aktifitas')->assertStatus(200)
            ->assertSeeText('Bootcamp Business Intelligence')
            ->assertDontSeeText('Workshop Mikrotik Automation');

        $this->get('/modul-praktikum')->assertStatus(200)
            ->assertSeeText('Praktikum Data Warehouse')
            ->assertDontSeeText('Praktikum Jaringan Komputer');

        // 2. Pindah ke Lab TI melalui route switcher
        $this->get('/pilih-lab/ti')->assertRedirect();

        $this->get('/')->assertStatus(200)
            ->assertSeeText('Laboratorium Teknologi Informasi');

        $this->get('/fasilitas')->assertStatus(200)
            ->assertSeeText('Router Mikrotik CCR Lab TI')
            ->assertDontSeeText('Workstation Analitik Power BI');

        $this->get('/layanan')->assertStatus(200)
            ->assertSeeText('Uji Topologi Jaringan')
            ->assertDontSeeText('Klinik Data & BI');

        $this->get('/aktifitas')->assertStatus(200)
            ->assertSeeText('Workshop Mikrotik Automation')
            ->assertDontSeeText('Bootcamp Business Intelligence');

        $this->get('/modul-praktikum')->assertStatus(200)
            ->assertSeeText('Praktikum Jaringan Komputer')
            ->assertDontSeeText('Praktikum Data Warehouse');

        // 3. Riset & Dosen tetap bersama lintas lab
        $this->get('/riset')->assertStatus(200)
            ->assertSeeText('Dr. Budi Riset Bersama');
    }

    public function test_guest_cannot_submit_peminjaman_but_can_interact_in_komunitas(): void
    {
        // Guest mencoba pinjam alat / ruang -> ditolak ke login
        $this->post('/peminjaman', [
            'nama_alat_ruang' => 'Router',
            'nama_peminjam'   => 'Orang Luar',
            'nim_nip'         => '000',
            'email'           => 'tamu@example.com',
            'no_telp'         => '08123',
            'keperluan'       => 'Coba pinjam',
        ])->assertRedirect('/login');

        $this->post('/peminjaman-lab', [])->assertRedirect('/login');

        // Guest membuka & berinteraksi di Komunitas dengan badge Pengunjung
        $this->get('/komunitas')->assertStatus(200);

        $this->post('/komunitas/thread', [
            'guest_nama' => 'Pengunjung Eksternal',
            'judul'      => 'Tanya jadwal seminar terbuka',
            'kategori'   => 'Lainnya',
            'body'       => 'Apakah orang luar boleh ikut seminar?',
        ])->assertRedirect();

        $this->assertDatabaseHas('threads', [
            'author_nama' => 'Pengunjung Eksternal',
            'author_role' => 'Pengunjung',
            'judul'       => 'Tanya jadwal seminar terbuka',
        ]);

        $thread = Thread::firstOrFail();

        $this->postJson("/komunitas/thread/{$thread->id}/comment", [
            'guest_nama' => 'Tamu Kedua',
            'body'       => 'Ikut memantau informasinya.',
        ])->assertStatus(201)->assertJsonPath('comment.author_role', 'Pengunjung');

        $this->postJson("/komunitas/thread/{$thread->id}/vote", [
            'type' => 'up',
        ])->assertStatus(200)->assertJsonPath('is_liked', true);
    }

    public function test_superadmin_can_create_new_lab_dynamically_and_it_appears_in_navbar(): void
    {
        $superadmin = User::create([
            'name'     => 'Super Admin',
            'username' => 'superadmin_test',
            'email'    => 'super@utm.ac.id',
            'password' => bcrypt('secret123'),
            'role'     => 'superadmin',
        ]);

        $this->actingAs($superadmin)
            ->post('/admin/laboratorium', [
                'kode'       => 'AI',
                'singkatan'  => 'Lab AI',
                'nama'       => 'Laboratorium Kecerdasan Buatan',
                'tagline'    => 'Riset Machine Learning & Data Science',
                'urutan'     => 3,
                'is_active'  => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('laboratoriums', [
            'kode' => 'AI',
            'slug' => 'ai',
            'nama' => 'Laboratorium Kecerdasan Buatan',
        ]);

        // Pengunjung tanpa login langsung melihat Lab AI di Mega-Dropdown navbar
        auth()->logout();
        $this->get('/')->assertStatus(200)
            ->assertSeeText('Laboratorium Kecerdasan Buatan');
    }

    public function test_admin_pages_and_set_default_lab_work_properly(): void
    {
        $superadmin = User::create([
            'name'     => 'Super Admin',
            'username' => 'superadmin_view',
            'email'    => 'superview@utm.ac.id',
            'password' => bcrypt('secret123'),
            'role'     => 'superadmin',
        ]);

        $ti = Laboratorium::where('slug', 'ti')->firstOrFail();

        $this->actingAs($superadmin);

        foreach ([
            '/admin',
            '/admin/laboratorium',
            '/admin/fasilitas',
            '/admin/layanan',
            '/admin/events',
            '/admin/profil',
            '/admin/berita',
            '/admin/galeri-testimoni',
        ] as $url) {
            $this->get($url)->assertStatus(200);
        }

        // Jadikan Lab TI sebagai default Home
        $this->patch("/admin/laboratorium/{$ti->id}/set-default")->assertRedirect();
        $this->assertTrue((bool) $ti->fresh()->is_default);

        // Pengunjung baru tanpa session langsung melihat Lab TI di Home
        auth()->logout();
        $this->withSession([])->get('/')->assertStatus(200)
            ->assertSeeText('Laboratorium Teknologi Informasi');
    }

    public function test_superadmin_can_upload_logo_for_laboratorium(): void
    {
        Storage::fake('public');

        $superadmin = User::create([
            'name'     => 'Super Admin Logo',
            'username' => 'superadmin_logo',
            'email'    => 'superlogo@utm.ac.id',
            'password' => bcrypt('secret123'),
            'role'     => 'superadmin',
        ]);

        $bis = Laboratorium::where('slug', 'bis')->firstOrFail();

        $this->actingAs($superadmin)
            ->patch("/admin/laboratorium/{$bis->id}", [
                'kode'       => $bis->kode,
                'singkatan'  => $bis->singkatan,
                'nama'       => $bis->nama,
                'tagline'    => $bis->tagline,
                'deskripsi'  => $bis->deskripsi,
                'lokasi'     => $bis->lokasi,
                'urutan'     => $bis->urutan,
                'is_default' => 1,
                'is_active'  => 1,
                'logo'       => UploadedFile::fake()->image('logo-bis.png', 200, 200),
            ])
            ->assertRedirect();

        $bis->refresh();
        $this->assertNotEmpty($bis->logo_path);
        $this->assertStringStartsWith('laboratorium/', $bis->logo_path);
    }
}
