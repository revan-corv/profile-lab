@extends('layouts.app')

@section('content')
    <!-- 1. HERO SECTION: BERANDA LABORATORIUM (Video Background + 60% Navy #172B4D) -->
    <section id="beranda" class="relative w-full min-h-[420px] md:min-h-[460px] lg:h-[70vh] flex items-center overflow-hidden bg-[#172B4D] border-b border-[#7BA68D]/30">

        <!-- Video Background: mengisi penuh section secara cover -->
        <div class="absolute inset-0 z-0">
            <video
                class="w-full h-full object-cover object-center"
                autoplay loop muted playsinline
                src="{{ asset('video_profil.mp4') }}">
            </video>
            <!-- Gradient Overlay: Dark Navy #172B4D di area teks, memudar halus ke kanan -->
            <div class="absolute inset-0"></div>
        </div>

        <!-- Konten Teks: z-10 agar berada di atas video -->
        <div class="z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14">
            <div class="max-w-2xl text-left">

                <!-- Kicker / Tag Pil Oranye Cerah -->
                <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.2em] text-[#F28C28] bg-[#F28C28]/15 border border-[#F28C28]/40 px-3.5 py-1 rounded-full mb-2.5">
                    <span class="w-2 h-2 rounded-full bg-[#F28C28] shadow-xs"></span>
                    {{ $activeLab?->tagline ?? 'Pusat Keunggulan Komputasi & Riset Terapan' }}
                </span>

                <!-- Main Title H1 -->
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white tracking-tight leading-snug uppercase mb-3">
                    {{ $activeLab?->nama ?? 'Laboratorium Sistem Informasi' }}
                </h1>

                <!-- Subtitle -->
                <p class="text-[#F4E6C1]/90 text-xs sm:text-sm md:text-base leading-relaxed font-normal mb-5 max-w-xl">
                    {{ $activeLab?->deskripsi ?? 'Fakultas Teknik, Universitas Trunojoyo Madura. Pusat kegiatan praktikum komputasi terpadu, riset teknologi informasi, dan pengembangan talenta digital berintegritas.' }}
                </p>

                <!-- Call to Action Buttons -->
                <div class="flex flex-wrap items-center gap-3 mb-6">
                    <a href="{{ route('layanan') }}" class="inline-flex items-center justify-center px-6 py-2.5 rounded-xl bg-[#F28C28] hover:bg-[#dc7a19] text-white font-bold text-xs sm:text-sm shadow-md shadow-black/20 transition-all duration-200 active:scale-95">
                        Layanan Laboratorium
                    </a>
                    <a href="#profil" class="inline-flex items-center justify-center px-6 py-2.5 rounded-xl border border-[#F4E6C1]/60 text-[#F4E6C1] hover:bg-[#F4E6C1]/15 font-bold text-xs sm:text-sm transition-all duration-200 active:scale-95 shadow-2xs">
                        Profil &amp; SOP Lab
                    </a>
                </div>

                <!-- Quick Stats Bar -->
                <div class="max-w-2xl rounded-2xl p-3.5 sm:p-4 shadow-md bg-[#0F1E38]/90 backdrop-blur-md border border-[#7BA68D]/35">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center sm:text-left">
                        @forelse($stats as $s)
                            <div class="border-l-2 border-[#F28C28] pl-2.5">
                                <div class="text-base sm:text-lg font-bold text-[#F4E6C1]">{{ $s->nilai }}{{ $s->satuan }}</div>
                                <div class="text-[10px] sm:text-[11px] text-white/80 font-medium">{{ $s->label }}</div>
                            </div>
                        @empty
                            <div class="border-l-2 border-[#F28C28] pl-2.5">
                                <div class="text-base sm:text-lg font-bold text-[#F4E6C1]">4 Lab</div>
                                <div class="text-[10px] sm:text-[11px] text-white/80 font-medium">Spesialisasi Riset</div>
                            </div>
                            <div class="border-l-2 border-[#F28C28] pl-2.5">
                                <div class="text-base sm:text-lg font-bold text-[#F4E6C1]">120+</div>
                                <div class="text-[10px] sm:text-[11px] text-white/80 font-medium">PC Workstation</div>
                            </div>
                            <div class="border-l-2 border-[#F28C28] pl-2.5">
                                <div class="text-base sm:text-lg font-bold text-[#F4E6C1]">18+</div>
                                <div class="text-[10px] sm:text-[11px] text-white/80 font-medium">Asisten Lab Aktif</div>
                            </div>
                            <div class="border-l-2 border-[#F28C28] pl-2.5">
                                <div class="text-base sm:text-lg font-bold text-[#F4E6C1]">100%</div>
                                <div class="text-[10px] sm:text-[11px] text-white/80 font-medium">Terintegrasi Online</div>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- 2. SECTION PROFIL & SOP LABORATORIUM (30% Krem Champagne #F4E6C1) -->
    <section id="profil" class="py-10 sm:py-14 bg-[#F4E6C1] border-y border-[#7BA68D]/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-8">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#172B4D] text-[#F4E6C1] text-xs font-bold uppercase tracking-[0.2em]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span>
                    Profil &amp; Tata Kelola
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#172B4D] tracking-tight mt-2">
                    Profil {{ $activeLab?->nama ?? 'Laboratorium Sistem Informasi' }}
                </h2>
                <p class="text-[#2E3D1F] text-xs sm:text-sm md:text-base mt-2">
                    Mendukung Tridharma Perguruan Tinggi dengan standar fasilitas komputasi berkelas dan tata kelola berintegritas tinggi.
                </p>
            </div>

            <!-- Profil Pimpinan Dinamis dari Supabase (Grid 2 Kolom Berdampingan) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6 mb-8">
                @php
                    $kaprodi = $profils->firstWhere('jabatan', 'kaprodi');
                    $kepalaLab = $profils->firstWhere('jabatan', 'kepala_lab');

                    $kaprodiImg = null;
                    if ($kaprodi && $kaprodi->foto_path) {
                        $kaprodiImg = str_starts_with($kaprodi->foto_path, 'http') ? $kaprodi->foto_path : asset('storage/' . $kaprodi->foto_path);
                    } elseif (file_exists(public_path('doniii-294x300.png'))) {
                        $kaprodiImg = asset('doniii-294x300.png');
                    } else {
                        $kaprodiImg = 'https://ui-avatars.com/api/?name=' . urlencode($kaprodi?->nama ?? 'Kaprodi') . '&background=172B4D&color=ffffff';
                    }

                    $kepalaLabImg = null;
                    if ($kepalaLab && $kepalaLab->foto_path) {
                        $kepalaLabImg = str_starts_with($kepalaLab->foto_path, 'http') ? $kepalaLab->foto_path : asset('storage/' . $kepalaLab->foto_path);
                    } elseif (file_exists(public_path('wahyudi-290x300.png'))) {
                        $kepalaLabImg = asset('wahyudi-290x300.png');
                    } else {
                        $kepalaLabImg = 'https://ui-avatars.com/api/?name=' . urlencode($kepalaLab?->nama ?? 'Kepala Lab') . '&background=172B4D&color=ffffff';
                    }
                @endphp

                <!-- Profil Kaprodi -->
                <div class="bg-[#FFFDF7] rounded-2xl border border-[#172B4D]/15 p-5 sm:p-6 shadow-xs hover:shadow-md transition-all duration-300 flex items-center sm:items-start gap-4 sm:gap-5">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 shrink-0 rounded-full overflow-hidden shadow-xs border-2 border-[#F4E6C1] ring-2 ring-[#7BA68D]/40 bg-[#F4E6C1]/40">
                        <img src="{{ $kaprodiImg }}" alt="Foto Kaprodi" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($kaprodi?->nama ?? 'Kaprodi') }}&background=172B4D&color=ffffff';">
                    </div>
                    <div class="flex-1 min-w-0 text-left">
                        <h3 class="text-base sm:text-lg font-bold text-[#172B4D] leading-snug">{{ $kaprodi?->nama ?? 'Dr. Firman Arifin, S.T., M.T.' }}</h3>
                        <span class="inline-block px-2.5 py-0.5 rounded-md text-[11px] font-semibold text-[#172B4D] bg-[#172B4D]/10 border border-[#172B4D]/20 mt-1 mb-2">{{ $kaprodi?->gelar ?? 'Koordinator Program Studi Sistem Informasi' }}</span>
                        <p class="text-xs sm:text-sm text-[#2E3D1F]/85 leading-relaxed">
                            {{ $kaprodi?->deskripsi ?? 'Memimpin dan mengkoordinasikan seluruh kegiatan akademik di lingkungan program studi Sistem Informasi UTM.' }}
                        </p>
                    </div>
                </div>

                <!-- Profil Kepala Lab -->
                <div class="bg-[#FFFDF7] rounded-2xl border border-[#172B4D]/15 p-5 sm:p-6 shadow-xs hover:shadow-md transition-all duration-300 flex items-center sm:items-start gap-4 sm:gap-5">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 shrink-0 rounded-full overflow-hidden shadow-xs border-2 border-[#F4E6C1] ring-2 ring-[#7BA68D]/40 bg-[#F4E6C1]/40">
                        <img src="{{ $kepalaLabImg }}" alt="Foto Kepala Laboratorium" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($kepalaLab?->nama ?? 'Kepala Lab') }}&background=172B4D&color=ffffff';">
                    </div>
                    <div class="flex-1 min-w-0 text-left">
                        <h3 class="text-base sm:text-lg font-bold text-[#172B4D] leading-snug">{{ $kepalaLab?->nama ?? 'Achmad Jauhari, S.T., M.Kom.' }}</h3>
                        <span class="inline-block px-2.5 py-0.5 rounded-md text-[11px] font-semibold text-[#2E3D1F] bg-[#F4E6C1] border border-[#F28C28]/45 mt-1 mb-2">{{ $kepalaLab?->gelar ?? 'Kepala Laboratorium Sistem Informasi' }}</span>
                        <p class="text-xs sm:text-sm text-[#2E3D1F]/85 leading-relaxed">
                            {{ $kepalaLab?->deskripsi ?? 'Memfasilitasi kegiatan praktikum berkualitas tinggi, riset mahasiswa, serta pengembangan soft skill dan hard skill berbasis teknologi mutakhir.' }}
                        </p>
                    </div>
                </div>
            </div>


            <!-- 2-Column Grid Layout: Profil & SOP -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-7 items-stretch">
                
                <!-- Kolom 1: Profil & Sejarah Wargalab -->
                <div class="bg-[#FFFDF7] rounded-2xl border border-[#172B4D]/15 p-5 sm:p-6 shadow-xs hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-4 bg-[#172B4D] text-[#F4E6C1]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-[#172B4D] mb-2.5">Profil &amp; Peran Laboratorium</h3>
                        
                        <p class="text-[#2E3D1F]/85 leading-relaxed text-xs sm:text-sm mb-3">
                            <strong class="text-[#172B4D]">Wargalab SI UTM</strong> merupakan wadah ekosistem teknologi di bawah naungan Program Studi Sistem Informasi, Jurusan Teknik Informatika, Fakultas Teknik, Universitas Trunojoyo Madura. Didirikan sebagai sarana akselerasi kompetensi praktis mahasiswa dalam rekayasa perangkat lunak, data intelligence, jaringan komputer, serta audit sistem informasi.
                        </p>
                        
                        <p class="text-[#2E3D1F]/85 leading-relaxed text-xs sm:text-sm mb-4">
                            Laboratorium ini tidak hanya difungsikan untuk jadwal praktikum perkuliahan reguler, melainkan juga berfungsi sebagai laboratorium riset terapan dosen, sarana pelatihan sertifikasi profesi, dan pengabdian masyarakat.
                        </p>

                        <!-- Role CO Praktikum (Highlight Box) -->
                        <div class="rounded-xl p-3.5 sm:p-4 border-l-4 border-[#172B4D] bg-[#F4E6C1]/55 mb-4">
                            <h4 class="font-bold text-xs sm:text-sm flex items-center gap-2 mb-1 text-[#172B4D]">
                                <svg class="w-4 h-4 text-[#172B4D]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                                Peran Asisten Laboratorium (CO Praktikum)
                            </h4>
                            <p class="text-[11px] sm:text-xs text-[#2E3D1F]/90">
                                Asisten Laboratorium (CO Praktikum) diseleksi secara ketat dari mahasiswa berprestasi untuk membimbing praktikan, mengevaluasi modul praktikum mingguan, memastikan kedisiplinan lab, serta mengawal transfer pengetahuan akademis secara interaktif.
                            </p>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-[#7BA68D]/30 flex items-center justify-between text-[11px] sm:text-xs text-[#2E3D1F]/75">
                        <span>Gedung Fakultas Teknik Lantai 2, Kampus UTM</span>
                        <span class="font-semibold text-[#172B4D]">Status: Terakreditasi Unggul</span>
                    </div>
                </div>

                <!-- Kolom 2: Tata Tertib & SOP Laboratorium -->
                <div class="bg-[#FFFDF7] rounded-2xl border border-[#172B4D]/15 p-5 sm:p-6 shadow-xs hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-4 bg-[#F28C28] text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-[#172B4D] mb-2.5">Tata Tertib &amp; SOP Penggunaan Lab</h3>
                        
                        <p class="text-[#2E3D1F]/85 leading-relaxed text-xs sm:text-sm mb-3">
                            Setiap praktikan dan pengunjung laboratorium wajib mematuhi protokol tata tertib operasional demi kelancaran kegiatan akademik dan pemeliharaan fasilitas komputasi:
                        </p>
                        
                        <ul class="space-y-2 text-xs sm:text-sm text-[#2E3D1F]/85 mb-4">
                            <li class="flex items-start gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28] mt-1.5 shrink-0"></span>
                                <span>Wajib mengenakan jas laboratorium resmi dan kartu identitas (KTM/Co-Card) selama sesi praktikum.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28] mt-1.5 shrink-0"></span>
                                <span>Dilarang membawa makanan dan minuman ke dalam ruang komputasi demi keselamatan perangkat.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28] mt-1.5 shrink-0"></span>
                                <span>Menjaga kebersihan meja kerja serta mematikan (shutdown) PC setelah sesi praktikum selesai.</span>
                            </li>
                        </ul>

                        <!-- Highlight Box Regulasi -->
                        <div class="rounded-xl p-3.5 sm:p-4 border-l-4 border-[#F28C28] bg-[#F4E6C1]/65 mb-4">
                            <h4 class="font-bold text-xs sm:text-sm flex items-center gap-2 mb-1 text-[#2E3D1F]">
                                <svg class="w-4 h-4 text-[#F28C28]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                </svg>
                                Prosedur Peminjaman Alat &amp; Ruang
                            </h4>
                            <p class="text-[11px] sm:text-xs text-[#2E3D1F]/90">
                                Pengajuan izin praktikum susulan, riset mandiri, atau peminjaman perangkat lab dapat dilakukan secara online melalui menu Layanan minimal H-2 kegiatan.
                            </p>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-[#7BA68D]/30 flex items-center justify-between text-[11px] sm:text-xs text-[#2E3D1F]/75">
                        <span>Berlaku Semester Gasal / Genap</span>
                        <span class="font-semibold text-[#172B4D]">SOP Resmi Jurusan TI UTM</span>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- 3. SECTION BERITA & PENGUMUMAN TERBARU (60% Navy #172B4D) -->
    <section id="berita" class="py-10 sm:py-14 bg-[#172B4D] border-b border-[#7BA68D]/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Section Header --}}
            <div class="text-center max-w-3xl mx-auto mb-8">
                <span class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold uppercase tracking-[0.2em] text-[#F28C28]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span>
                    Informasi Terkini
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white tracking-tight mt-1">
                    Berita &amp; Pengumuman Terbaru
                </h2>
                <p class="text-[#F4E6C1]/90 text-xs sm:text-sm md:text-base mt-2">
                    Ikuti perkembangan terkini dari Laboratorium Sistem Informasi UTM — mulai dari pengumuman akademik, kegiatan, hingga rekrutmen asisten.
                </p>
            </div>

            {{-- Grid 3 Kolom Card Berita --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7">
                @forelse($beritaList as $b)
                    @php
                        $beritaImg = null;
                        if (!empty($b->foto_path)) {
                            $beritaImg = str_starts_with($b->foto_path, 'http') ? $b->foto_path : asset('storage/' . $b->foto_path);
                        } else {
                            $beritaImg = $b->kategori === 'Pengumuman'
                                ? 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=700&q=80'
                                : 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=700&q=80';
                        }
                    @endphp
                    <div class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/35 p-5 sm:p-6 shadow-md hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group">
                        <div>
                            {{-- Judul Berita --}}
                            <h3 class="text-lg font-bold text-[#172B4D] group-hover:text-[#F28C28] transition-colors line-clamp-2 leading-snug">
                                <a href="/berita/{{ $b->slug }}">{{ $b->judul }}</a>
                            </h3>

                            {{-- Gambar Thumbnail --}}
                            <div class="relative w-full h-44 rounded-xl overflow-hidden bg-[#F4E6C1]/40 my-4 border border-[#7BA68D]/30">
                                @if($beritaImg)
                                    <img src="{{ $beritaImg }}"
                                         alt="{{ $b->judul }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                         loading="lazy"
                                         onerror="this.onerror=null; this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                                @endif
                                <div class="{{ $beritaImg ? 'hidden' : '' }} absolute inset-0 flex flex-col items-center justify-center gap-2" style="background: linear-gradient(135deg, #F4E6C1 0%, #FAF6EB 100%);">
                                    @if($b->kategori === 'Pengumuman')
                                        <svg class="w-8 h-8 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                                    @else
                                        <svg class="w-8 h-8 text-[#172B4D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                    @endif
                                </div>

                                {{-- Watermark Wargalab --}}
                                <div class="absolute bottom-2.5 right-2.5 bg-[#FFFDF7]/95 backdrop-blur-md px-2.5 py-1 rounded-lg shadow-sm border border-[#7BA68D]/35 flex items-center gap-1.5">
                                    <img src="{{ asset('logo si.png') }}" alt="SI" class="h-4 w-auto object-contain">
                                    <span class="text-[10px] font-bold text-[#172B4D]">Wargalab</span>
                                </div>
                            </div>

                            {{-- Tanggal & Penulis --}}
                            <p class="text-[11px] text-[#2E3D1F]/70 mb-2">
                                {{ $b->published_at ? $b->published_at->format('d F Y') : $b->created_at->format('d F Y') }}
                                &bull; {{ $b->penulis }}
                            </p>

                            {{-- Ringkasan --}}
                            <p class="text-xs sm:text-sm text-[#2E3D1F]/85 leading-relaxed line-clamp-2 min-h-[40px]">
                                {{ $b->ringkasan }}
                            </p>

                            {{-- Badge Sasaran/Kategori --}}
                            <div class="mt-3">
                                <span class="inline-block px-3 py-1 text-[11px] font-medium rounded-md border {{ $b->kategori === 'Pengumuman' ? 'bg-[#F4E6C1] text-[#2E3D1F] border-[#F28C28]/45' : 'bg-[#172B4D]/10 text-[#172B4D] border-[#172B4D]/20' }}">
                                    {{ $b->kategori }}
                                </span>
                            </div>
                        </div>

                        {{-- Tombol Lihat Detail --}}
                        <div class="mt-5 pt-3 border-t border-[#7BA68D]/25">
                            <a href="/berita/{{ $b->slug }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#172B4D] hover:text-[#F28C28] group-hover:translate-x-1 transition-all">
                                <span>Baca Selengkapnya</span>
                                <span class="text-sm font-bold">&rarr;</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 text-[#F4E6C1]/80">Belum ada berita atau pengumuman.</div>
                @endforelse
            </div>{{-- /grid berita --}}
        </div>
    </section>


    <!-- 4. SECTION GALERI KEGIATAN PRAKTIKUM (Soft Cream Canvas #FAF6EB) -->
    <section id="galeri" class="py-10 sm:py-14 bg-[#FAF6EB] border-b border-[#7BA68D]/35">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Section Header --}}
            <div class="text-center max-w-3xl mx-auto mb-8">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#F4E6C1] text-[#172B4D] border border-[#7BA68D]/40 text-xs font-bold uppercase tracking-[0.2em]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span>
                    Dokumentasi Kegiatan
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#172B4D] tracking-tight mt-2">
                    Galeri Kegiatan Praktikum
                </h2>
                <p class="text-[#2E3D1F]/85 text-xs sm:text-sm md:text-base mt-2">
                    Sekilas dokumentasi kegiatan praktikum, workshop, dan riset kolaboratif yang telah berlangsung di Laboratorium SI UTM.
                </p>
            </div>

            {{-- Grid Galeri --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7">
                @forelse($galeriList as $g)
                    @php
                        $galeriImg = null;
                        if (!empty($g->foto_path)) {
                            $galeriImg = str_starts_with($g->foto_path, 'http') ? $g->foto_path : asset('storage/' . $g->foto_path);
                        }
                    @endphp
                    <div class="group relative rounded-2xl overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 border border-[#7BA68D]/40 bg-[#FFFDF7] aspect-4/3 sm:aspect-16/10 flex items-center justify-center">
                        @if($galeriImg)
                            <img src="{{ $galeriImg }}" alt="{{ $g->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center"
                                 style="background: linear-gradient(135deg, {{ $g->kategori === 'Workshop' ? '#F4E6C1, #FAF6EB' : '#172B4D, #0F1E38' }});">
                                @if($g->kategori === 'Workshop')
                                    <svg class="w-10 h-10 mb-2 opacity-80 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                @elseif($g->kategori === 'Riset')
                                    <svg class="w-10 h-10 mb-2 opacity-80 text-[#F4E6C1]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                                @else
                                    <svg class="w-10 h-10 mb-2 opacity-80 text-[#F4E6C1]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                @endif
                            </div>
                        @endif

                        <!-- Gradient Overlay Hover -->
                        <div class="absolute inset-0 bg-gradient-to-t from-[#172B4D]/95 via-[#172B4D]/45 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4 z-10">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#F28C28] mb-1">{{ $g->kategori }}</span>
                            <p class="text-xs sm:text-sm font-bold text-white leading-tight">{{ $g->judul }}</p>
                            @if($g->deskripsi)
                                <p class="text-[11px] text-[#F4E6C1]/90 mt-1 line-clamp-2">{{ $g->deskripsi }}</p>
                            @endif
                        </div>

                        <!-- Floating Badge Kiri Atas -->
                        <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider z-20 shadow-xs border
                            {{ $g->kategori === 'Workshop' ? 'bg-[#F4E6C1] text-[#2E3D1F] border-[#F28C28]/45' : 'bg-[#172B4D] text-[#F4E6C1] border-[#7BA68D]/40' }}">
                            {{ $g->kategori }}
                        </span>

                        <!-- Floating Watermark Kanan Bawah -->
                        <div class="absolute bottom-3 right-3 bg-[#FFFDF7]/95 backdrop-blur-md px-2.5 py-1 rounded-lg shadow-sm border border-[#7BA68D]/35 flex items-center gap-1.5 z-20">
                            <img src="{{ asset('logo si.png') }}" alt="SI" class="h-3.5 w-auto object-contain">
                            <span class="text-[9px] font-bold text-[#172B4D]">Wargalab</span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 text-[#2E3D1F]/70">Belum ada galeri kegiatan.</div>
                @endforelse
            </div>{{-- /grid galeri --}}
        </div>
    </section>


    <!-- 5. SECTION TESTIMONI ASISTEN / MAHASISWA (60% Navy #172B4D) -->
    <section id="testimoni" class="py-10 sm:py-14 bg-[#172B4D] border-b border-[#7BA68D]/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Section Header --}}
            <div class="text-center max-w-3xl mx-auto mb-8">
                <span class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold uppercase tracking-[0.2em] text-[#F28C28]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span>
                    Suara Mereka
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white tracking-tight mt-1">
                    Testimoni Asisten &amp; Mahasiswa
                </h2>
                <p class="text-[#F4E6C1]/90 text-xs sm:text-sm md:text-base mt-2">
                    Kisah nyata dari para mahasiswa, asisten, dan alumni yang telah merasakan manfaat langsung dari ekosistem laboratorium SI UTM.
                </p>
            </div>

            {{-- Grid Testimoni dari Database --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7">
                @forelse($testimoni as $t)
                    <div class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/35 p-5 sm:p-6 shadow-md hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group text-center">
                        <div>
                            {{-- Avatar --}}
                            @if($t->foto_path)
                                @php
                                    $testimoniImg = str_starts_with($t->foto_path, 'http') ? $t->foto_path : asset('storage/' . ltrim(preg_replace('#^storage/#', '', $t->foto_path), '/'));
                                @endphp
                                <img src="{{ $testimoniImg }}" alt="{{ $t->nama }}" class="w-14 h-14 sm:w-16 sm:h-16 rounded-full object-cover mx-auto mb-3.5 border-2 border-[#F4E6C1] ring-2 ring-[#7BA68D]/40 shadow-xs" onerror="this.onerror=null; this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                                <div class="hidden w-14 h-14 sm:w-16 sm:h-16 rounded-full flex items-center justify-center mx-auto mb-3.5 font-extrabold text-lg shadow-xs bg-[#F4E6C1] text-[#172B4D] border border-[#7BA68D]/40">
                                    {{ strtoupper(substr($t->nama, 0, 1)) }}
                                </div>
                            @else
                                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full flex items-center justify-center mx-auto mb-3.5 font-extrabold text-lg shadow-xs bg-[#F4E6C1] text-[#172B4D] border border-[#7BA68D]/40">
                                    {{ strtoupper(substr($t->nama, 0, 1)) }}
                                </div>
                            @endif
                            <h4 class="text-base font-bold text-[#172B4D]">{{ $t->nama }}</h4>
                            <p class="text-xs font-semibold text-[#F28C28] mt-0.5">{{ $t->role }}</p>
                            @if($t->angkatan)
                                <p class="text-[11px] text-[#2E3D1F]/70 mb-3">{{ $t->angkatan }}</p>
                            @else
                                <div class="mb-3"></div>
                            @endif
                            <p class="text-xs sm:text-sm text-[#2E3D1F] leading-relaxed italic">
                                &ldquo;{{ $t->kutipan }}&rdquo;
                            </p>
                        </div>

                        <div class="mt-4 pt-3 border-t border-[#7BA68D]/25 flex items-center justify-center gap-1 text-[#F28C28] text-xs">
                            <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 text-[#F4E6C1]/80">Belum ada testimoni.</div>
                @endforelse
            </div>{{-- /grid testimoni --}}
        </div>
    </section>


    <!-- 6. SECTION FREQUENTLY ASKED QUESTIONS (FAQ - 30% Krem Champagne #F4E6C1/60) -->
    <section id="faq" class="py-10 sm:py-14 bg-[#F4E6C1]/60 border-b border-[#7BA68D]/35">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Section Header --}}
            <div class="text-center max-w-3xl mx-auto mb-8">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#172B4D] text-[#F4E6C1] text-xs font-bold uppercase tracking-[0.2em]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span>
                    Pertanyaan Umum
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#172B4D] tracking-tight mt-2">
                    Frequently Asked Questions
                </h2>
                <p class="text-[#2E3D1F] text-xs sm:text-sm md:text-base mt-2">
                    Temukan jawaban atas pertanyaan yang paling sering diajukan seputar kegiatan, fasilitas, dan layanan Laboratorium SI UTM.
                </p>
            </div>

            {{-- List FAQ Akordion dari Database --}}
            <div class="max-w-3xl mx-auto space-y-3">
                @forelse($faqList as $idx => $faq)
                    <div class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 shadow-xs overflow-hidden transition-all duration-200 hover:border-[#172B4D]">
                        <button type="button"
                            onclick="toggleFaq('faq-{{ $faq->id }}')"
                            class="w-full flex items-center justify-between px-5 py-4 text-left focus:outline-none group">
                            <span class="text-xs sm:text-sm md:text-base font-bold pr-4 text-[#172B4D] group-hover:text-[#F28C28] transition-colors">
                                {{ $faq->pertanyaan }}
                            </span>
                            <div class="w-7 h-7 rounded-full bg-[#F4E6C1] flex items-center justify-center shrink-0 text-[#172B4D] group-hover:bg-[#F28C28] group-hover:text-white transition-colors">
                                <svg id="faq-icon-{{ $faq->id }}" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </button>
                        <div id="faq-{{ $faq->id }}" class="hidden px-5 pb-4">
                            <p class="text-xs sm:text-sm text-[#2E3D1F]/90 leading-relaxed border-t border-[#7BA68D]/30 pt-3">
                                {{ $faq->jawaban }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-[#2E3D1F]/70 py-8">Belum ada FAQ tersedia.</p>
                @endforelse
            </div>{{-- /list faq --}}
        </div>
    </section>

    <script>
    function toggleFaq(id) {
        const el = document.getElementById(id);
        const icon = document.getElementById('faq-icon-' + id.replace('faq-', ''));
        if (el.classList.contains('hidden')) {
            el.classList.remove('hidden');
            icon.style.transform = 'rotate(180deg)';
        } else {
            el.classList.add('hidden');
            icon.style.transform = 'rotate(0deg)';
        }
    }
    </script>


    <!-- 7. SECTION KEMITRAAN & KOLABORASI -->
    <section id="kemitraan" class="py-10 sm:py-12 bg-[#FAF6EB]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Section Header (kecil) --}}
            <div class="text-center mb-6">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#F4E6C1] text-[#172B4D] border border-[#7BA68D]/40 text-xs font-bold uppercase tracking-[0.2em]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span>
                    Jaringan Kami
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#172B4D] tracking-tight mt-2">
                    Kemitraan &amp; Kolaborasi
                </h2>
            </div>

            {{-- Baris Logo Mitra (5 placeholder, rata tengah) --}}
            <div class="flex flex-wrap items-center justify-center gap-5 sm:gap-6">

                {{-- Logo Mitra 1 --}}
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-[#FFFDF7] border border-[#7BA68D]/40 flex items-center justify-center shrink-0 shadow-2xs hover:shadow-xs hover:border-[#172B4D] transition group">
                    <svg class="w-7 h-7 text-[#2E3D1F]/70 group-hover:text-[#F28C28] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>

                {{-- Logo Mitra 2 --}}
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-[#FFFDF7] border border-[#7BA68D]/40 flex items-center justify-center shrink-0 shadow-2xs hover:shadow-xs hover:border-[#172B4D] transition group">
                    <svg class="w-7 h-7 text-[#2E3D1F]/70 group-hover:text-[#F28C28] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>

                {{-- Logo Mitra 3 --}}
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-[#FFFDF7] border border-[#7BA68D]/40 flex items-center justify-center shrink-0 shadow-2xs hover:shadow-xs hover:border-[#172B4D] transition group">
                    <svg class="w-7 h-7 text-[#2E3D1F]/70 group-hover:text-[#F28C28] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>

                {{-- Logo Mitra 4 --}}
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-[#FFFDF7] border border-[#7BA68D]/40 flex items-center justify-center shrink-0 shadow-2xs hover:shadow-xs hover:border-[#172B4D] transition group">
                    <svg class="w-7 h-7 text-[#2E3D1F]/70 group-hover:text-[#F28C28] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                    </svg>
                </div>

                {{-- Logo Mitra 5 --}}
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-[#FFFDF7] border border-[#7BA68D]/40 flex items-center justify-center shrink-0 shadow-2xs hover:shadow-xs hover:border-[#172B4D] transition group">
                    <svg class="w-7 h-7 text-[#2E3D1F]/70 group-hover:text-[#F28C28] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>

            </div>{{-- /baris logo mitra --}}
        </div>
    </section>

@endsection