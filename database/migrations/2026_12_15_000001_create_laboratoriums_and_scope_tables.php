<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $scopedTables = [
        'profil_laboratorium',
        'statistik_umum',
        'ruang_lab',
        'mata_kuliah_praktikum',
        'layanan',
        'fasilitas',
        'faq',
        'sop_poin',
        'events',
        'berita',
        'galeri',
        'testimoni',
        'peminjaman',
    ];

    public function up(): void
    {
        if (!Schema::hasTable('laboratoriums')) {
            Schema::create('laboratoriums', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 20);
                $table->string('slug', 100)->unique();
                $table->string('nama', 150);
                $table->string('singkatan', 60);
                $table->string('tagline', 255)->nullable();
                $table->text('deskripsi')->nullable();
                $table->string('lokasi', 150)->nullable();
                $table->string('logo_path', 255)->nullable();
                $table->boolean('is_default')->default(false);
                $table->integer('urutan')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        $bisId = DB::table('laboratoriums')->where('slug', 'bis')->value('id');
        if (!$bisId) {
            $bisId = DB::table('laboratoriums')->insertGetId([
                'kode'       => 'BIS',
                'slug'       => 'bis',
                'nama'       => 'Laboratorium Bisnis Intelijen Sistem',
                'singkatan'  => 'Lab BIS',
                'tagline'    => 'Pusat Keunggulan Data Analytics, Business Intelligence & Tata Kelola SI',
                'deskripsi'  => 'Fakultas Teknik, Universitas Trunojoyo Madura. Pusat kegiatan praktikum bisnis intelijen, analitik data terapan, pemodelan proses bisnis, dan tata kelola sistem informasi.',
                'lokasi'     => 'Gedung Laboratorium SI — Universitas Trunojoyo Madura',
                'is_default' => true,
                'urutan'     => 1,
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (!DB::table('laboratoriums')->where('slug', 'ti')->exists()) {
            DB::table('laboratoriums')->insert([
                'kode'       => 'TI',
                'slug'       => 'ti',
                'nama'       => 'Laboratorium Teknologi Informasi',
                'singkatan'  => 'Lab TI',
                'tagline'    => 'Pusat Keunggulan Infrastruktur Jaringan, Komputasi & Rekayasa Sistem',
                'deskripsi'  => 'Fakultas Teknik, Universitas Trunojoyo Madura. Pusat kegiatan praktikum teknologi informasi, jaringan komputer, server & cloud computing, serta pengembangan perangkat lunak.',
                'lokasi'     => 'Gedung Laboratorium SI — Universitas Trunojoyo Madura',
                'is_default' => false,
                'urutan'     => 2,
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Ubah unique index statistik_umum.key menjadi unique(laboratorium_id, key)
        if (Schema::hasTable('statistik_umum') && !Schema::hasColumn('statistik_umum', 'laboratorium_id')) {
            Schema::table('statistik_umum', function (Blueprint $table) {
                $table->dropUnique(['key']);
            });
        }

        foreach ($this->scopedTables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'laboratorium_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreignId('laboratorium_id')
                        ->nullable()
                        ->after('id')
                        ->constrained('laboratoriums')
                        ->nullOnDelete();
                });
            }

            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'laboratorium_id')) {
                DB::table($tableName)->whereNull('laboratorium_id')->update([
                    'laboratorium_id' => $bisId,
                ]);
            }
        }

        if (Schema::hasTable('statistik_umum') && Schema::hasColumn('statistik_umum', 'laboratorium_id')) {
            try {
                Schema::table('statistik_umum', function (Blueprint $table) {
                    $table->unique(['laboratorium_id', 'key']);
                });
            } catch (\Throwable $e) {
                // Abaikan jika index sudah ada
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('statistik_umum') && Schema::hasColumn('statistik_umum', 'laboratorium_id')) {
            try {
                Schema::table('statistik_umum', function (Blueprint $table) {
                    $table->dropUnique(['laboratorium_id', 'key']);
                });
            } catch (\Throwable $e) {
            }
        }

        foreach ($this->scopedTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'laboratorium_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropConstrainedForeignId('laboratorium_id');
                });
            }
        }

        if (Schema::hasTable('statistik_umum')) {
            try {
                Schema::table('statistik_umum', function (Blueprint $table) {
                    $table->unique('key');
                });
            } catch (\Throwable $e) {
            }
        }

        Schema::dropIfExists('laboratoriums');
    }
};
