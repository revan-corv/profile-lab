@extends('layouts.app')

@section('content')
<main class="w-full bg-[#FAF6EB] text-[#2E3D1F]">

    <!-- 1. HERO SECTION: FASILITAS LABORATORIUM -->
    <section class="py-10 md:py-14 bg-[#172B4D] border-b border-[#7BA68D]/30 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            
            <!-- Kicker / Tag -->
            <span class="inline-block text-xs font-bold uppercase tracking-[0.2em] text-[#F28C28] mb-3">
                Fasilitas {{ $activeLab?->singkatan ?? 'Laboratorium' }}
            </span>

            <!-- Main Title -->
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white tracking-tight leading-snug uppercase max-w-4xl mx-auto">
                Fasilitas {{ $activeLab?->nama ?? 'untuk Belajar, Meneliti, dan Berkarya' }}
            </h1>

            <!-- Subtitle -->
            <p class="text-[#F4E6C1]/90 max-w-2xl mx-auto text-xs sm:text-sm md:text-base mt-3 leading-relaxed font-normal">
                Wargalab SI UTM melayani kebutuhan praktikum, riset, pelatihan, hingga konsultasi sistem informasi bagi mahasiswa, dosen, dan mitra.
            </p>

            <!-- Call to Action Button: Jelajahi Fasilitas -->
            <div class="mt-6">
                <a href="#katalog-layanan" class="inline-flex items-center justify-center px-6 py-2.5 rounded-xl bg-[#F28C28] hover:bg-[#dc7a19] text-white font-bold text-xs sm:text-sm shadow-sm transition-all duration-200 active:scale-95">
                    Jelajahi Fasilitas
                </a>
            </div>

            <!-- Feature / Highlights Bar (6 Jenis Layanan, Sasaran Pengguna, Pengajuan Online) -->
            <div class="mt-8 max-w-4xl mx-auto bg-[#0F1E38] border border-[#7BA68D]/35 rounded-2xl p-4 sm:p-5 shadow-2xs">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center justify-center text-center">
                    
                    <!-- Highlight 1: 6 Jenis Layanan -->
                    <div class="flex items-center justify-center gap-2.5 text-[#F4E6C1] font-bold text-xs sm:text-sm">
                        <span class="p-2 rounded-lg bg-[#172B4D] border border-[#7BA68D]/30 text-[#F28C28]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                        </span>
                        <span>6 Jenis Fasilitas</span>
                    </div>

                    <!-- Highlight 2: Untuk Mahasiswa, Dosen, dan Umum -->
                    <div class="flex items-center justify-center gap-2.5 text-[#F4E6C1] font-bold text-xs sm:text-sm border-t md:border-t-0 md:border-x border-[#7BA68D]/25 py-2 md:py-0 px-3">
                        <span class="p-2 rounded-lg bg-[#172B4D] border border-[#7BA68D]/30 text-[#F28C28]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </span>
                        <span>Mahasiswa, Dosen, & Umum</span>
                    </div>

                    <!-- Highlight 3: Pengajuan Online -->
                    <div class="flex items-center justify-center gap-2.5 text-[#F4E6C1] font-bold text-xs sm:text-sm border-t md:border-t-0 border-[#7BA68D]/25 pt-2 md:pt-0">
                        <span class="p-2 rounded-lg bg-[#172B4D] border border-[#7BA68D]/30 text-[#F28C28]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <span>Pengajuan Online</span>
                    </div>

                </div>
            </div>

        </div>
    </section>


    <!-- 2. SECTION KATALOG FASILITAS LABORATORIUM -->
    <section id="katalog-layanan" class="py-10 sm:py-14 bg-[#FAF6EB] border-y border-[#7BA68D]/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-8">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#172B4D] text-[#F4E6C1] text-[11px] font-bold uppercase tracking-[0.18em]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span> Katalog
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#172B4D] tracking-tight mt-2.5">
                    Fasilitas laboratorium
                </h2>
                <p class="text-[#2E3D1F]/80 text-xs sm:text-sm md:text-base mt-2">
                    Dukungan yang tepat untuk setiap tahap pembelajaran, penelitian, dan kolaborasi Anda.
                </p>

                <!-- Filter Tabs: Semua / Mahasiswa / Dosen / Umum -->
                <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 mt-6">
                    <button 
                        type="button" 
                        onclick="filterKatalog('all', this)" 
                        class="katalog-tab px-5 py-1.5 rounded-full text-xs font-semibold border border-[#7BA68D]/50 bg-[#FFFDF7] text-[#2E3D1F] hover:border-[#172B4D] hover:text-[#172B4D] transition-all shadow-sm active:scale-95"
                    >
                        Semua
                    </button>
                    <button 
                        type="button" 
                        onclick="filterKatalog('mahasiswa', this)" 
                        class="katalog-tab px-5 py-1.5 rounded-full text-xs font-semibold border border-[#172B4D] bg-[#172B4D] text-white shadow-sm transition-all active:scale-95"
                    >
                        Mahasiswa
                    </button>
                    <button 
                        type="button" 
                        onclick="filterKatalog('dosen', this)" 
                        class="katalog-tab px-5 py-1.5 rounded-full text-xs font-semibold border border-[#7BA68D]/50 bg-[#FFFDF7] text-[#2E3D1F] hover:border-[#172B4D] hover:text-[#172B4D] transition-all shadow-sm active:scale-95"
                    >
                        Dosen
                    </button>
                    <button 
                        type="button" 
                        onclick="filterKatalog('umum', this)" 
                        class="katalog-tab px-5 py-1.5 rounded-full text-xs font-semibold border border-[#7BA68D]/50 bg-[#FFFDF7] text-[#2E3D1F] hover:border-[#172B4D] hover:text-[#172B4D] transition-all shadow-sm active:scale-95"
                    >
                        Umum
                    </button>
                </div>
            </div>

            <!-- 6 Cards Grid (3 Columns x 2 Rows) -->
            <div id="katalogGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7 mt-10">
                @forelse($fasilitas as $f)
                    <div 
                        data-category="{{ strtolower($f->sasaran) }}" 
                        class="katalog-card bg-[#FFFDF7] rounded-2xl border-2 border-[#7BA68D]/40 hover:border-[#172B4D]/50 p-5 sm:p-6 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group"
                    >
                        <div>
                            <!-- Header Title -->
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-lg font-bold text-[#172B4D] group-hover:text-[#F28C28] transition-colors">
                                    {{ $f->judul }}
                                </h3>
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full shrink-0 {{ $f->status_ketersediaan === 'Tersedia' ? 'bg-[#7BA68D]/20 text-[#2E3D1F] border border-[#7BA68D]/40' : 'bg-[#F28C28]/15 text-[#172B4D] border border-[#F28C28]/40' }}">
                                    {{ $f->status_ketersediaan }}
                                </span>
                            </div>

                            <!-- Image -->
                            <div class="relative w-full h-44 rounded-xl overflow-hidden bg-[#F4E6C1]/40 my-4 border border-[#7BA68D]/30">
                                <img 
                                    src="{{ $f->foto_path ? (str_starts_with($f->foto_path, 'http') ? $f->foto_path : asset('storage/' . $f->foto_path)) : 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=700&q=80' }}" 
                                    alt="{{ $f->judul }}" 
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                    loading="lazy"
                                    onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=700&q=80';"
                                />
                                <div class="absolute bottom-2.5 right-2.5 bg-[#172B4D]/90 backdrop-blur-md px-2.5 py-1 rounded-lg shadow-sm border border-[#7BA68D]/40 flex items-center gap-1.5">
                                    <span class="text-[10px] font-bold text-[#F4E6C1]">{{ $f->kategori }}</span>
                                </div>
                            </div>

                            <!-- Description -->
                            <p class="text-xs sm:text-sm text-[#2E3D1F]/80 leading-relaxed min-h-[44px]">
                                {{ $f->deskripsi_singkat }}
                            </p>

                            <!-- Target Audience Tag -->
                            <div class="mt-3">
                                <span class="inline-block px-3 py-1 bg-[#F4E6C1]/70 text-[#2E3D1F] border border-[#7BA68D]/30 text-[11px] font-semibold rounded-md">
                                    Sasaran: {{ ucfirst($f->sasaran) }}
                                </span>
                            </div>

                            <!-- Bullet Points Cakupan -->
                            @if(!empty($f->cakupan))
                                <div class="mt-4 pt-3 border-t border-[#7BA68D]/25 space-y-1.5">
                                    @foreach($f->cakupan as $cp)
                                        <div class="flex items-center gap-2 text-xs text-[#2E3D1F]/80">
                                            <span class="text-[#7BA68D] font-bold">✓</span>
                                            <span>{{ $cp }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Action Button Pinjam (tergantung kontrol ON/OFF Superadmin & status login) -->
                        <div class="mt-6 pt-4 border-t border-[#7BA68D]/25">
                            @if($f->bisa_dipinjam ?? true)
                                @auth
                                    <button 
                                        type="button" 
                                        onclick="openPeminjamanModalWithItem('{{ $f->judul }}')"
                                        class="w-full py-2.5 px-4 rounded-xl font-bold text-xs bg-[#172B4D] hover:bg-[#0F1E38] text-white transition-all shadow-sm hover:shadow flex items-center justify-center gap-2"
                                    >
                                        <span>Ajukan Peminjaman</span>
                                        <svg class="w-4 h-4 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </button>
                                @else
                                    <button 
                                        type="button" 
                                        onclick="openGuestLockModal('{{ $f->judul }}')"
                                        class="w-full py-2.5 px-4 rounded-xl font-bold text-xs bg-[#F4E6C1]/80 hover:bg-[#F4E6C1] text-[#172B4D] border border-[#7BA68D]/45 transition-all flex items-center justify-center gap-2 cursor-pointer"
                                    >
                                        <svg class="w-4 h-4 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        <span>Masuk untuk Meminjam</span>
                                    </button>
                                @endauth
                            @else
                                <button
                                    type="button"
                                    disabled
                                    class="w-full py-2.5 px-4 rounded-xl font-bold text-xs bg-[#F4E6C1]/70 text-[#2E3D1F]/70 border border-[#7BA68D]/35 cursor-not-allowed flex items-center justify-center gap-2"
                                >
                                    <svg class="w-4 h-4 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    <span>Tidak Dapat Dipinjam</span>
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12 text-[#2E3D1F]/60">
                        Belum ada katalog fasilitas yang tersimpan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 4. SECTION PEMINJAMAN RUANG LABORATORIUM (Kalender Interaktif & Anti-Bentrok) -->
    <section id="peminjaman-lab" class="py-10 sm:py-14 bg-[#F4E6C1]/65 border-t border-[#7BA68D]/35">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-8">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#172B4D] text-[#F4E6C1] text-[11px] font-bold uppercase tracking-[0.18em]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span> Peminjaman Khusus
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#172B4D] tracking-tight mt-2.5">
                    Sistem Peminjaman Ruang Laboratorium
                </h2>
                <p class="text-[#2E3D1F]/80 text-xs sm:text-sm md:text-base mt-2 leading-relaxed">
                    Ajukan peminjaman ruang laboratorium secara online dengan sistem anti-bentrok jadwal real-time.
                    Pilih ruang lab, cek ketersediaan via kalender, dan isi formulir pengajuan.
                </p>
            </div>

            <!-- Lab Room Tab Switcher -->
            <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 mb-6">
                @foreach($ruangLabs as $index => $lab)
                    <button
                        type="button"
                        onclick="switchLabTab('{{ $lab->id }}', this)"
                        data-lab-id="{{ $lab->id }}"
                        data-lab-kode="{{ $lab->kode }}"
                        data-lab-nama="{{ $lab->nama_ruang }}"
                        data-lab-pc="{{ $lab->kapasitas_pc }}"
                        data-lab-lokasi="{{ $lab->lokasi }}"
                        class="lab-tab px-5 py-2 rounded-full text-xs font-semibold border transition-all shadow-sm active:scale-95 {{ $index === 0 ? 'bg-[#172B4D] text-white border-[#172B4D]' : 'bg-[#FFFDF7] text-[#2E3D1F] border-[#7BA68D]/50 hover:border-[#172B4D] hover:text-[#172B4D]' }}"
                    >
                        <span class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 {{ $index === 0 ? 'text-[#F28C28]' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Lab {{ $lab->kode }} — {{ $lab->nama_ruang }}
                        </span>
                    </button>
                @endforeach
            </div>

            <!-- Lab Info & Legend Card -->
            <div id="labInfoBadge" class="max-w-5xl mx-auto mb-6 bg-[#FFFDF7] border border-[#7BA68D]/40 rounded-2xl p-4 shadow-2xs">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-xs">
                    <!-- Left: Selected Lab Info -->
                    <div class="flex items-center gap-4 flex-wrap justify-center md:justify-start">
                        <div class="flex items-center gap-2">
                            <span class="p-1.5 rounded-lg bg-[#172B4D] text-[#F28C28]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </span>
                            <span id="activeLabNameDisplay" class="font-bold text-[#172B4D]">Lab {{ $ruangLabs->first()?->kode }} — {{ $ruangLabs->first()?->nama_ruang }}</span>
                        </div>
                        <div class="hidden sm:block h-4 w-px bg-[#7BA68D]/40"></div>
                        <div class="flex items-center gap-1.5 text-[#2E3D1F]/80">
                            <svg class="w-3.5 h-3.5 text-[#7BA68D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>Kapasitas: <strong id="activeLabPcDisplay" class="text-[#172B4D]">{{ $ruangLabs->first()?->kapasitas_pc ?? 30 }} PC Workstation</strong></span>
                        </div>
                        <div class="hidden sm:block h-4 w-px bg-[#7BA68D]/40"></div>
                        <div class="flex items-center gap-1.5 text-[#2E3D1F]/80">
                            <svg class="w-3.5 h-3.5 text-[#7BA68D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span id="activeLabLocDisplay">{{ $ruangLabs->first()?->lokasi ?? 'Gedung RKB C' }}</span>
                        </div>
                    </div>

                    <!-- Right: Legend Indicators -->
                    <div class="flex items-center gap-3 shrink-0 font-medium text-[11px] text-[#2E3D1F]/80">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#7BA68D]"></span> Tersedia
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#F28C28]"></span> Sebagian
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span> Penuh
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#2E3D1F]/40"></span> Tutup
                        </span>
                    </div>
                </div>
            </div>

            <!-- Calendar + Day Detail Panel Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

                <!-- Left: Calendar (3 cols) -->
                <div class="lg:col-span-3">
                    <div class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 shadow-sm p-4 sm:p-5">
                        <!-- Calendar Header: Month Navigation -->
                        <div class="flex items-center justify-between mb-4">
                            <button type="button" onclick="calNavMonth(-1)" class="p-2 rounded-lg hover:bg-[#F4E6C1]/60 transition text-[#172B4D]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <h3 id="calMonthTitle" class="text-base sm:text-lg font-bold text-[#172B4D]">November 2026</h3>
                            <button type="button" onclick="calNavMonth(1)" class="p-2 rounded-lg hover:bg-[#F4E6C1]/60 transition text-[#172B4D]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>

                        <!-- Day-of-Week Headers -->
                        <div class="grid grid-cols-7 gap-1 mb-1">
                            <div class="text-center text-[10px] font-bold text-rose-600 py-1">Min</div>
                            <div class="text-center text-[10px] font-bold text-[#2E3D1F]/70 py-1">Sen</div>
                            <div class="text-center text-[10px] font-bold text-[#2E3D1F]/70 py-1">Sel</div>
                            <div class="text-center text-[10px] font-bold text-[#2E3D1F]/70 py-1">Rab</div>
                            <div class="text-center text-[10px] font-bold text-[#2E3D1F]/70 py-1">Kam</div>
                            <div class="text-center text-[10px] font-bold text-[#2E3D1F]/70 py-1">Jum</div>
                            <div class="text-center text-[10px] font-bold text-[#2E3D1F]/70 py-1">Sab</div>
                        </div>

                        <!-- Calendar Day Cells (Rendered via JS) -->
                        <div id="calGrid" class="grid grid-cols-7 gap-1">
                            <!-- JS will populate this -->
                        </div>

                        <!-- Calendar Loading Indicator -->
                        <div id="calLoading" class="hidden flex items-center justify-center py-8">
                            <svg class="animate-spin w-6 h-6 text-[#172B4D]" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <span class="ml-2 text-xs text-[#2E3D1F]/70">Memuat kalender...</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Day Detail Panel (2 cols) -->
                <div class="lg:col-span-2">
                    <div id="dayDetailPanel" class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 shadow-sm p-4 sm:p-5 min-h-[380px]">

                        <!-- Empty State (before clicking a date) -->
                        <div id="dayDetailEmpty" class="flex flex-col items-center justify-center h-full py-10 text-center">
                            <div class="w-14 h-14 rounded-2xl bg-[#172B4D] text-[#F28C28] flex items-center justify-center mb-3 shadow-xs">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="text-sm font-semibold text-[#172B4D]">Pilih Tanggal di Kalender</p>
                            <p class="text-xs text-[#2E3D1F]/70 mt-1">Klik salah satu tanggal untuk melihat detail slot waktu dan agenda laboratorium.</p>
                        </div>

                        <!-- Day Detail Content (hidden by default) -->
                        <div id="dayDetailContent" class="hidden">
                            <!-- Date Header -->
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <h4 id="dayDetailDate" class="text-sm font-bold text-[#172B4D]">Senin, 18 November 2026</h4>
                                    <span id="dayDetailBadge" class="inline-block mt-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-[#7BA68D]/20 text-[#2E3D1F] border border-[#7BA68D]/40">Tersedia Penuh</span>
                                </div>
                                <button type="button" onclick="closeDayDetail()" class="p-1.5 rounded-lg hover:bg-[#F4E6C1]/60 text-[#2E3D1F]/50 hover:text-[#172B4D] transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <!-- Agenda List -->
                            <div id="dayAgendaList" class="space-y-2 mb-4 max-h-32 overflow-y-auto">
                                <!-- Populated by JS -->
                            </div>

                            <!-- Sesi Availability Cards -->
                            <div class="border-t border-[#7BA68D]/30 pt-3">
                                <h5 class="text-[11px] font-bold text-[#172B4D] uppercase tracking-wider mb-2">Ketersediaan Sesi</h5>
                                <div id="daySesiList" class="space-y-1.5 max-h-44 overflow-y-auto">
                                    <!-- Populated by JS -->
                                </div>
                            </div>

                            <!-- Loading for Day Slots -->
                            <div id="dayLoading" class="hidden flex items-center justify-center py-6">
                                <svg class="animate-spin w-5 h-5 text-[#172B4D]" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                <span class="ml-2 text-xs text-[#2E3D1F]/70">Memuat detail...</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- MODAL: FORMULIR PEMINJAMAN RUANG LABORATORIUM -->
    <div id="labBookingModal" class="fixed inset-0 z-50 bg-[#0F1E38]/75 backdrop-blur-sm items-center justify-center p-4 transition-all" style="display: none;">
        <div class="bg-[#FFFDF7] rounded-3xl max-w-lg w-full shadow-2xl overflow-hidden border border-[#7BA68D]/40 max-h-[90vh] flex flex-col">

            <!-- Modal Header -->
            <div class="bg-[#172B4D] p-5 text-white flex items-center justify-between shrink-0 border-b border-[#7BA68D]/30">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#0F1E38] border border-[#7BA68D]/30 flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold">Formulir Peminjaman Lab</h3>
                        <p id="bookingModalSubtitle" class="text-xs text-[#F4E6C1]/90">Lab A — Sesi 1: 07:00 - 09:30</p>
                    </div>
                </div>
                <button type="button" onclick="closeLabBookingModal()" class="text-[#F4E6C1]/80 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Modal Form Body (Scrollable) -->
            <div class="p-5 sm:p-6 overflow-y-auto flex-1">
                <form id="labBookingForm" action="{{ route('lab.booking.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <!-- Hidden Fields -->
                    <input type="hidden" name="ruang_lab_id" id="bookRuangLabId">
                    <input type="hidden" name="tanggal_peminjaman" id="bookTanggal">
                    <input type="hidden" name="jam_mulai" id="bookJamMulai">
                    <input type="hidden" name="jam_selesai" id="bookJamSelesai">
                    <input type="hidden" name="sesi_label" id="bookSesiLabel">

                    <!-- Selected Slot Summary -->
                    <div id="bookingSlotSummary" class="mb-4 p-3 bg-[#F4E6C1]/60 border border-[#7BA68D]/40 rounded-xl">
                        <div class="flex items-center gap-2 text-xs text-[#172B4D] font-semibold">
                            <svg class="w-4 h-4 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span id="bookSlotText">Lab A — Sesi 1 (07:00 - 09:30) — 18 November 2026</span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <!-- Nama Lengkap -->
                        <div>
                            <label class="block text-xs font-bold text-[#172B4D] mb-1">Nama Lengkap <span class="text-rose-600">*</span></label>
                            <input type="text" name="nama_peminjam" required placeholder="Nama lengkap peminjam" class="w-full px-3.5 py-2.5 rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] text-sm focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D] transition placeholder:text-[#2E3D1F]/40">
                        </div>

                        <!-- NIM / NIP -->
                        <div>
                            <label class="block text-xs font-bold text-[#172B4D] mb-1">NIM / NIP <span class="text-rose-600">*</span></label>
                            <input type="text" name="nim_nip" required placeholder="Contoh: 220411100xxx" class="w-full px-3.5 py-2.5 rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] text-sm focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D] transition placeholder:text-[#2E3D1F]/40">
                        </div>

                        <!-- Email & WhatsApp (2-col) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-[#172B4D] mb-1">Email <span class="text-rose-600">*</span></label>
                                <input type="email" name="email" required placeholder="email@student.utm.ac.id" class="w-full px-3.5 py-2.5 rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] text-sm focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D] transition placeholder:text-[#2E3D1F]/40">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#172B4D] mb-1">No. WhatsApp <span class="text-rose-600">*</span></label>
                                <input type="text" name="no_whatsapp" required placeholder="08xxxxxxxxxx" class="w-full px-3.5 py-2.5 rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] text-sm focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D] transition placeholder:text-[#2E3D1F]/40">
                            </div>
                        </div>

                        <!-- Prodi & Organisasi (2-col) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-[#172B4D] mb-1">Program Studi</label>
                                <select name="prodi" class="w-full px-3.5 py-2.5 rounded-xl border border-[#7BA68D]/50 bg-white text-sm focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D] transition text-[#2E3D1F]">
                                    <option value="Sistem Informasi">Sistem Informasi</option>
                                    <option value="Teknik Informatika">Teknik Informatika</option>
                                    <option value="Teknik Komputer">Teknik Komputer</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#172B4D] mb-1">Organisasi / Kelompok</label>
                                <input type="text" name="organisasi_kegiatan" placeholder="Contoh: HIMSI, BEM, dll" class="w-full px-3.5 py-2.5 rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] text-sm focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D] transition placeholder:text-[#2E3D1F]/40">
                            </div>
                        </div>

                        <!-- Estimasi Peserta -->
                        <div>
                            <label class="block text-xs font-bold text-[#172B4D] mb-1">Estimasi Peserta <span class="text-rose-600">*</span></label>
                            <input type="number" name="estimasi_peserta" required min="1" max="100" value="20" class="w-full px-3.5 py-2.5 rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] text-sm focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D] transition">
                        </div>

                        <!-- Keperluan -->
                        <div>
                            <label class="block text-xs font-bold text-[#172B4D] mb-1">Keperluan Peminjaman <span class="text-rose-600">*</span></label>
                            <textarea name="keperluan" required rows="3" placeholder="Jelaskan tujuan/keperluan peminjaman ruang laboratorium..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] text-sm focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D] transition placeholder:text-[#2E3D1F]/40 resize-none"></textarea>
                        </div>

                        <!-- Upload Surat Izin -->
                        <div>
                            <label class="block text-xs font-bold text-[#172B4D] mb-1">Upload Surat Izin (Opsional)</label>
                            <div class="relative">
                                <input type="file" name="file_surat" accept=".pdf,.jpg,.jpeg,.png" class="w-full px-3.5 py-2 rounded-xl border border-[#7BA68D]/50 bg-white text-xs text-[#2E3D1F] file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#F4E6C1] file:text-[#172B4D] hover:file:bg-[#F28C28]/20 transition">
                            </div>
                            <p class="text-[10px] text-[#2E3D1F]/60 mt-1">Format: PDF, JPG, PNG. Maks 3MB</p>
                        </div>
                    </div>

                    <!-- Conflict Check Result -->
                    <div id="bookConflictResult" class="hidden mt-4 p-3 rounded-xl text-xs font-medium border"></div>

                    <!-- Submit Buttons -->
                    <div class="flex items-center gap-3 mt-5 pt-4 border-t border-[#7BA68D]/30">
                        <button type="button" onclick="closeLabBookingModal()" class="w-1/3 py-2.5 px-4 rounded-xl border border-[#7BA68D]/50 text-[#2E3D1F] font-semibold text-xs hover:bg-[#F4E6C1]/40 transition">
                            Batal
                        </button>
                        <button type="submit" id="bookSubmitBtn" class="w-2/3 py-2.5 px-4 rounded-xl bg-[#F28C28] hover:bg-[#dc7a19] text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- SUCCESS NOTIFICATION TOAST -->
    <div id="labBookingToast" class="fixed top-6 right-6 z-[60] max-w-sm transform translate-x-full transition-transform duration-500" style="display: none;">
        <div class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D] shadow-xl p-4 flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#7BA68D]/20 text-[#2E3D1F] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-[#172B4D]">Pengajuan Berhasil!</h4>
                <p id="toastBookingCode" class="text-xs text-[#2E3D1F]/80 mt-0.5">Kode Booking: LAB-20261118-001</p>
                <p class="text-[10px] text-[#2E3D1F]/60 mt-1">Status: Menunggu konfirmasi laboran. Pantau via WhatsApp atau email.</p>
            </div>
            <button type="button" onclick="hideBookingToast()" class="text-[#2E3D1F]/50 hover:text-[#172B4D] p-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>


    <!-- 5. SECTION ALUR: CARA MENGAJUKAN LAYANAN -->
     <section class="py-10 sm:py-14 bg-[#FAF6EB] border-t border-[#7BA68D]/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#172B4D] text-[#F4E6C1] text-[11px] font-bold uppercase tracking-[0.18em]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span> Panduan Peminjaman
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#172B4D] tracking-tight mt-2.5">
                    Tata Cara Peminjaman Fasilitas
                </h2>
                <p class="text-[#2E3D1F]/80 text-xs sm:text-sm md:text-base mt-2">
                    Ikuti tiga langkah mudah berikut untuk meminjam ruang laboratorium, komputer, atau perangkat pendukung lainnya.
                </p>
            </div>

            <!-- Steps Grid (1, 2, 3 dalam kartu rapi) -->
            <div class="relative max-w-5xl mx-auto">
                
                <!-- Garis horizontal penghubung -->
                <div class="hidden md:block absolute top-10 left-[20%] right-[20%] h-0.5 border-t-2 border-dashed border-[#7BA68D]/60 z-0"></div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 relative z-10">
                    
                    <!-- STEP 1: Pilih Fasilitas -->
                    <div class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 p-6 shadow-xs hover:shadow-lg transition-shadow duration-300 text-center">
                        <div class="w-14 h-14 rounded-full bg-[#172B4D] text-white font-extrabold flex items-center justify-center text-lg shadow-md shadow-[#172B4D]/25 ring-4 ring-[#FAF6EB] mx-auto">
                            1
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-[#F4E6C1]/70 text-[#172B4D] flex items-center justify-center mx-auto mt-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-[#172B4D] mt-3 mb-2">
                            Pilih Fasilitas
                        </h3>
                        <p class="text-xs sm:text-sm text-[#2E3D1F]/80 leading-relaxed">
                            Tentukan ruang lab atau perangkat yang ingin dipinjam berdasarkan kebutuhan kegiatan Anda.
                        </p>
                    </div>

                    <!-- STEP 2: Isi Formulir Peminjaman -->
                    <div class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 p-6 shadow-xs hover:shadow-lg transition-shadow duration-300 text-center">
                        <div class="w-14 h-14 rounded-full bg-[#F28C28] text-white font-extrabold flex items-center justify-center text-lg shadow-md shadow-[#F28C28]/25 ring-4 ring-[#FAF6EB] mx-auto">
                            2
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-[#F4E6C1]/70 text-[#172B4D] flex items-center justify-center mx-auto mt-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-[#172B4D] mt-3 mb-2">
                            Isi Formulir Peminjaman
                        </h3>
                        <p class="text-xs sm:text-sm text-[#2E3D1F]/80 leading-relaxed">
                            Lengkapi formulir dengan data peminjam, tanggal & sesi pemakaian, tujuan kegiatan, serta nomor WhatsApp aktif.
                        </p>
                    </div>

                    <!-- STEP 3: Verifikasi & Persetujuan Admin -->
                    <div class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 p-6 shadow-xs hover:shadow-lg transition-shadow duration-300 text-center">
                        <div class="w-14 h-14 rounded-full bg-[#7BA68D] text-white font-extrabold flex items-center justify-center text-lg shadow-md shadow-[#7BA68D]/25 ring-4 ring-[#FAF6EB] mx-auto">
                            3
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-[#F4E6C1]/70 text-[#172B4D] flex items-center justify-center mx-auto mt-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-[#172B4D] mt-3 mb-2">
                            Verifikasi & Persetujuan
                        </h3>
                        <p class="text-xs sm:text-sm text-[#2E3D1F]/80 leading-relaxed">
                            Admin lab memverifikasi ketersediaan jadwal. Setelah disetujui, notifikasi konfirmasi akan dikirim via WhatsApp.
                        </p>
                    </div>

                </div>

            </div>

            <!-- Callout Box: Informasi Penting Peminjaman -->
            <div class="max-w-5xl mx-auto mt-10">
                <div class="bg-[#FFFDF7] border border-[#7BA68D]/50 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row items-start gap-4 shadow-xs">
                    <div class="w-10 h-10 rounded-xl bg-[#172B4D] text-[#F28C28] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-[#172B4D] mb-1">Ketentuan Peminjaman</p>
                        <p class="text-xs sm:text-sm text-[#2E3D1F]/80 leading-relaxed">
                            Pengajuan peminjaman fasilitas dilakukan minimal <strong class="text-[#172B4D]">H-2 (dua hari)</strong> sebelum tanggal pemakaian. Pastikan nomor WhatsApp yang dicantumkan aktif agar admin dapat mengirimkan konfirmasi persetujuan. Tanggal yang sudah terverifikasi akan otomatis ditandai <strong class="text-[#172B4D]">"Sudah Dibooking"</strong> pada kalender ketersediaan.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>


</main>


<!-- MODAL: DETAIL LAYANAN FASILITAS -->
<div id="detailLayananModal" class="fixed inset-0 z-50 bg-[#0F1E38]/75 backdrop-blur-sm items-center justify-center p-4 transition-all" style="display: none;">
    <div class="bg-[#FFFDF7] rounded-3xl max-w-lg w-full shadow-2xl overflow-hidden border border-[#7BA68D]/40 transform transition-all animate-fade-in">
        
        <!-- Modal Header with Image -->
        <div class="relative h-48 w-full bg-[#172B4D] overflow-hidden">
            <img id="detailModalImage" src="" alt="Layanan" class="w-full h-full object-cover opacity-90">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0F1E38]/90 via-[#172B4D]/45 to-transparent"></div>
            
            <button 
                type="button" 
                onclick="tutupDetailLayanan()" 
                class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/20 hover:bg-white/35 backdrop-blur-md text-white flex items-center justify-center transition"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="absolute bottom-4 left-5 right-5 text-white">
                <span id="detailModalBadge" class="inline-block px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-[#F28C28] text-white mb-1.5 uppercase tracking-wide">
                    Kategori
                </span>
                <h3 id="detailModalTitle" class="text-xl font-bold leading-tight">
                    Nama Layanan
                </h3>
            </div>
        </div>

        <!-- Modal Body -->
        <div class="p-6">
            <p id="detailModalDesc" class="text-xs sm:text-sm text-[#2E3D1F]/80 leading-relaxed mb-4">
                Deskripsi lengkap layanan.
            </p>

            <div class="mb-5">
                <h4 class="text-xs font-bold text-[#172B4D] uppercase tracking-wider mb-2">Cakupan & Fasilitas:</h4>
                <ul id="detailModalList" class="space-y-2 text-xs text-[#2E3D1F]/85">
                    <!-- Populated dynamically -->
                </ul>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-3 pt-3 border-t border-[#7BA68D]/30">
                <button 
                    type="button" 
                    onclick="tutupDetailLayanan()" 
                    class="w-1/2 py-2.5 px-4 rounded-xl border border-[#7BA68D]/50 text-[#2E3D1F] font-semibold text-xs hover:bg-[#F4E6C1]/40 transition"
                >
                    Tutup
                </button>
                <button 
                    type="button" 
                    id="detailModalSubmitBtn"
                    class="w-1/2 py-2.5 px-4 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white font-semibold text-xs shadow-md transition"
                >
                    Ajukan Layanan
                </button>
            </div>
        </div>

    </div>
</div>


<!-- MODAL: LIHAT MODUL PRAKTIKUM & SOP -->
<div id="modulSopModal" class="fixed inset-0 z-50 bg-[#0F1E38]/75 backdrop-blur-sm items-center justify-center p-4 transition-all" style="display: none;">
    <div class="bg-[#FFFDF7] rounded-3xl max-w-lg w-full shadow-2xl overflow-hidden border border-[#7BA68D]/40 transform transition-all animate-fade-in">
        
        <div class="bg-[#172B4D] p-5 text-white flex items-center justify-between border-b border-[#7BA68D]/30">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#0F1E38] border border-[#7BA68D]/30 flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold">Modul Praktikum & SOP Laboratorium</h3>
                    <p class="text-xs text-[#F4E6C1]/90">Wargalab Sistem Informasi UTM</p>
                </div>
            </div>
            <button 
                type="button" 
                onclick="tutupModulSopModal()" 
                class="text-[#F4E6C1]/80 hover:text-white p-1 rounded-lg hover:bg-white/10 transition"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-6">
            <div class="space-y-3">
                <div class="p-3.5 rounded-xl bg-[#FAF6EB] border border-[#7BA68D]/40 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-[#172B4D]">SOP Peminjaman Inventaris Lab 2026</div>
                        <div class="text-[11px] text-[#2E3D1F]/70">PDF Document • 1.2 MB</div>
                    </div>
                    <a href="javascript:void(0)" onclick="alert('Mengunduh SOP Peminjaman Inventaris Lab 2026...')" class="px-3 py-1.5 rounded-lg bg-[#172B4D] text-white text-xs font-semibold hover:bg-[#0F1E38] transition">
                        Unduh
                    </a>
                </div>

                <div class="p-3.5 rounded-xl bg-[#FAF6EB] border border-[#7BA68D]/40 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-[#172B4D]">Modul Terpadu Praktikum SI Semester Ganjil</div>
                        <div class="text-[11px] text-[#2E3D1F]/70">Kumpulan 6 Modul Praktikum • 4.8 MB</div>
                    </div>
                    <a href="{{ route('aktifitas') }}" class="px-3 py-1.5 rounded-lg bg-[#F28C28] text-white text-xs font-semibold hover:bg-[#dc7a19] transition">
                        Lihat Jadwal
                    </a>
                </div>

                <div class="p-3.5 rounded-xl bg-[#FAF6EB] border border-[#7BA68D]/40 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-[#172B4D]">Formulir Berita Acara Kerusakan & Pengembalian</div>
                        <div class="text-[11px] text-[#2E3D1F]/70">Docx Template • 540 KB</div>
                    </div>
                    <a href="javascript:void(0)" onclick="alert('Mengunduh Formulir Berita Acara...')" class="px-3 py-1.5 rounded-lg bg-[#F4E6C1] text-[#2E3D1F] border border-[#7BA68D]/40 text-xs font-semibold hover:bg-[#7BA68D]/25 transition">
                        Unduh
                    </a>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-[#7BA68D]/30 flex justify-end">
                <button 
                    type="button" 
                    onclick="tutupModulSopModal()" 
                    class="py-2 px-5 rounded-xl bg-[#F4E6C1]/70 text-[#2E3D1F] border border-[#7BA68D]/40 text-xs font-semibold hover:bg-[#F4E6C1] transition"
                >
                    Tutup
                </button>
            </div>
        </div>

    </div>
</div>


<!-- JAVASCRIPT LOGIC UNTUK FILTER KATALOG & MODAL INTERAKTIF -->
<script>
    // Filter Katalog berdasarkan peran pengguna (Semua, Mahasiswa, Dosen, Umum)
    function filterKatalog(kategori, btnElement) {
        // Update styling tombol tab
        const allTabs = document.querySelectorAll('.katalog-tab');
        allTabs.forEach(tab => {
            tab.classList.remove('bg-[#172B4D]', 'text-white', 'border-[#172B4D]');
            tab.classList.add('bg-[#FFFDF7]', 'text-[#172B4D]', 'border-[#7BA68D]/50');
        });

        btnElement.classList.remove('bg-[#FFFDF7]', 'text-[#172B4D]', 'border-[#7BA68D]/50');
        btnElement.classList.add('bg-[#172B4D]', 'text-white', 'border-[#172B4D]');

        // Filter cards
        const cards = document.querySelectorAll('.katalog-card');
        cards.forEach(card => {
            const cardCategories = card.getAttribute('data-category') || '';
            if (kategori === 'all' || cardCategories.includes(kategori)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Modal Detail Layanan
    function bukaDetailLayanan(title, badge, desc, imgUrl, points) {
        document.getElementById('detailModalTitle').innerText = title;
        document.getElementById('detailModalBadge').innerText = badge;
        document.getElementById('detailModalDesc').innerText = desc;
        document.getElementById('detailModalImage').src = imgUrl;

        const listContainer = document.getElementById('detailModalList');
        listContainer.innerHTML = '';
        if (points && points.length > 0) {
            points.forEach(pt => {
                const li = document.createElement('li');
                li.className = 'flex items-center gap-2';
                li.innerHTML = `<svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg><span>${pt}</span>`;
                listContainer.appendChild(li);
            });
        }

        const submitBtn = document.getElementById('detailModalSubmitBtn');
        submitBtn.onclick = function() {
            tutupDetailLayanan();
            if (typeof handlePinjam === 'function') {
                handlePinjam(title, 'Tersedia');
            } else {
                alert('Silakan ajukan permohonan melalui formulir peminjaman terpadu.');
            }
        };

        const modal = document.getElementById('detailLayananModal');
        modal.style.display = 'flex';
    }

    function tutupDetailLayanan() {
        const modal = document.getElementById('detailLayananModal');
        modal.style.display = 'none';
    }

    // Modal SOP & Modul Praktikum
    function bukaModulSopModal() {
        document.getElementById('modulSopModal').style.display = 'flex';
    }

    function tutupModulSopModal() {
        document.getElementById('modulSopModal').style.display = 'none';
    }

    // Tutup modal jika klik di luar box modal
    window.addEventListener('click', function(event) {
        const detailModal = document.getElementById('detailLayananModal');
        if (event.target === detailModal) {
            tutupDetailLayanan();
        }
        const sopModal = document.getElementById('modulSopModal');
        if (event.target === sopModal) {
            tutupModulSopModal();
        }
        const labModal = document.getElementById('labBookingModal');
        if (event.target === labModal) {
            closeLabBookingModal();
        }
    });


    // ======================================================================
    // PEMINJAMAN RUANG LABORATORIUM — Interactive Calendar & Booking System
    // ======================================================================

    // State Management
    let calState = {
        activeLabId: '{{ $ruangLabs->first()?->id ?? "" }}',
        activeLabKode: '{{ $ruangLabs->first()?->kode ?? "Lab A" }}',
        month: new Date().getMonth() + 1,
        year: new Date().getFullYear(),
        matrix: {},
        selectedDate: null,
    };

    const BULAN_NAMES = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    // ---- Lab Tab Switcher ----
    function switchLabTab(labId, btnElement) {
        calState.activeLabId = labId;
        const kode = btnElement.getAttribute('data-lab-kode') || 'A';
        const nama = btnElement.getAttribute('data-lab-nama') || '';
        const pc = btnElement.getAttribute('data-lab-pc') || '30';
        const lokasi = btnElement.getAttribute('data-lab-lokasi') || '';

        calState.activeLabKode = 'Lab ' + kode;

        // Update UI displays
        const nameEl = document.getElementById('activeLabNameDisplay');
        const pcEl = document.getElementById('activeLabPcDisplay');
        const locEl = document.getElementById('activeLabLocDisplay');

        if (nameEl) nameEl.textContent = `Lab ${kode} — ${nama}`;
        if (pcEl) pcEl.textContent = `${pc} PC Workstation`;
        if (locEl) locEl.textContent = lokasi;

        // Update tab styling
        document.querySelectorAll('.lab-tab').forEach(tab => {
            tab.classList.remove('bg-[#172B4D]', 'text-white', 'border-[#172B4D]');
            tab.classList.add('bg-[#FFFDF7]', 'text-[#172B4D]', 'border-[#7BA68D]/50');
        });
        btnElement.classList.remove('bg-[#FFFDF7]', 'text-[#172B4D]', 'border-[#7BA68D]/50');
        btnElement.classList.add('bg-[#172B4D]', 'text-white', 'border-[#172B4D]');

        // Reset day detail & reload calendar
        closeDayDetail();
        loadCalendar();
    }

    // ---- Month Navigation ----
    function calNavMonth(delta) {
        calState.month += delta;
        if (calState.month > 12) { calState.month = 1; calState.year++; }
        if (calState.month < 1)  { calState.month = 12; calState.year--; }
        closeDayDetail();
        loadCalendar();
    }

    // ---- Load Calendar Data from API ----
    async function loadCalendar() {
        const grid = document.getElementById('calGrid');
        const loading = document.getElementById('calLoading');
        const title = document.getElementById('calMonthTitle');

        title.textContent = BULAN_NAMES[calState.month] + ' ' + calState.year;
        grid.innerHTML = '';
        loading.classList.remove('hidden');

        try {
            const url = `/api/lab/calendar-status?ruang_lab_id=${calState.activeLabId}&bulan=${calState.month}&tahun=${calState.year}`;
            const res = await fetch(url);
            const data = await res.json();
            calState.matrix = data.matrix || {};
        } catch (err) {
            console.error('Calendar API error:', err);
            calState.matrix = {};
        }

        loading.classList.add('hidden');
        renderCalendar();
    }

    // ---- Render Calendar Grid ----
    function renderCalendar() {
        const grid = document.getElementById('calGrid');
        grid.innerHTML = '';

        const firstDay = new Date(calState.year, calState.month - 1, 1);
        const lastDay = new Date(calState.year, calState.month, 0);
        const startDow = firstDay.getDay(); // 0=Sunday
        const totalDays = lastDay.getDate();
        const today = new Date();
        const todayStr = today.getFullYear() + '-' + String(today.getMonth()+1).padStart(2,'0') + '-' + String(today.getDate()).padStart(2,'0');

        // Empty cells before first day
        for (let i = 0; i < startDow; i++) {
            const empty = document.createElement('div');
            empty.className = 'h-10 sm:h-12';
            grid.appendChild(empty);
        }

        // Day cells
        for (let d = 1; d <= totalDays; d++) {
            const dateStr = calState.year + '-' + String(calState.month).padStart(2,'0') + '-' + String(d).padStart(2,'0');
            const info = calState.matrix[dateStr] || { status: 'available', color: 'emerald', badge: 'Tersedia' };
            const isToday = dateStr === todayStr;
            const isPast = new Date(dateStr) < new Date(todayStr);

            const cell = document.createElement('button');
            cell.type = 'button';

            // Color mapping
            let bgClass = '', textClass = '', dotClass = '';
            switch (info.color) {
                case 'emerald':
                    bgClass = 'bg-[#7BA68D]/15 hover:bg-[#7BA68D]/25 border-[#7BA68D]/50';
                    textClass = 'text-[#2E3D1F]';
                    dotClass = 'bg-[#7BA68D]';
                    break;
                case 'amber':
                    bgClass = 'bg-[#F4E6C1]/65 hover:bg-[#F4E6C1] border-[#F28C28]/50';
                    textClass = 'text-[#2E3D1F]';
                    dotClass = 'bg-[#F28C28]';
                    break;
                case 'rose':
                    bgClass = 'bg-rose-50 hover:bg-rose-100 border-rose-200';
                    textClass = 'text-rose-800';
                    dotClass = 'bg-rose-500';
                    break;
                case 'slate': case 'gray':
                    bgClass = 'bg-[#172B4D]/5 hover:bg-[#172B4D]/10 border-[#7BA68D]/30';
                    textClass = 'text-[#2E3D1F]/60';
                    dotClass = 'bg-[#2E3D1F]/40';
                    break;
                default:
                    bgClass = 'bg-[#FFFDF7] hover:bg-[#F4E6C1]/40 border-[#7BA68D]/35';
                    textClass = 'text-[#172B4D]';
                    dotClass = 'bg-[#7BA68D]';
            }

            if (isPast) {
                bgClass = 'bg-[#FAF6EB] border-[#7BA68D]/20';
                textClass = 'text-[#2E3D1F]/40';
                dotClass = 'bg-[#7BA68D]/40';
            }

            const todayRing = isToday ? 'ring-2 ring-[#172B4D] ring-offset-1' : '';
            const selectedRing = calState.selectedDate === dateStr ? 'ring-2 ring-[#F28C28] ring-offset-1' : '';

            cell.className = `h-11 sm:h-13 rounded-lg border ${bgClass} ${todayRing} ${selectedRing} flex flex-col items-center justify-center transition-all duration-150 cursor-pointer active:scale-95 relative py-1`;
            
            const bookingTag = info.has_booking 
                ? `<span class="text-[8px] font-extrabold text-white bg-[#F28C28] px-1 py-0.2 rounded leading-none mt-0.5 hidden sm:inline-block">Dibooking</span>` 
                : `<span class="w-1.5 h-1.5 rounded-full ${dotClass} mt-0.5"></span>`;

            cell.innerHTML = `
                <span class="text-xs sm:text-sm font-bold ${textClass}">${d}</span>
                ${bookingTag}
            `;
            cell.title = info.badge + (info.keterangan ? ': ' + info.keterangan : '');
            cell.onclick = () => selectDate(dateStr);

            grid.appendChild(cell);
        }
    }

    // ---- Select Date → Load Day Slots ----
    async function selectDate(dateStr) {
        calState.selectedDate = dateStr;
        renderCalendar(); // Re-render to show selection ring

        const emptyEl = document.getElementById('dayDetailEmpty');
        const contentEl = document.getElementById('dayDetailContent');
        const loadingEl = document.getElementById('dayLoading');
        const dateEl = document.getElementById('dayDetailDate');
        const badgeEl = document.getElementById('dayDetailBadge');
        const agendaEl = document.getElementById('dayAgendaList');
        const sesiEl = document.getElementById('daySesiList');

        emptyEl.classList.add('hidden');
        contentEl.classList.remove('hidden');
        agendaEl.innerHTML = '';
        sesiEl.innerHTML = '';
        loadingEl.classList.remove('hidden');

        try {
            const url = `/api/lab/day-slots?ruang_lab_id=${calState.activeLabId}&tanggal=${dateStr}`;
            const res = await fetch(url);
            const data = await res.json();

            loadingEl.classList.add('hidden');

            // Set date header
            dateEl.textContent = data.tanggal_formatted || dateStr;

            // Set badge from matrix
            const matrixInfo = calState.matrix[dateStr] || {};
            const badgeColors = {
                'emerald': 'bg-[#7BA68D]/20 text-[#2E3D1F] border border-[#7BA68D]/40',
                'amber': 'bg-[#F28C28]/15 text-[#172B4D] border border-[#F28C28]/40',
                'rose': 'bg-rose-100 text-rose-800 border border-rose-200',
                'slate': 'bg-[#F4E6C1]/60 text-[#2E3D1F]/70 border border-[#7BA68D]/30',
                'gray': 'bg-[#F4E6C1]/60 text-[#2E3D1F]/70 border border-[#7BA68D]/30',
            };

            if (matrixInfo.has_booking) {
                badgeEl.textContent = matrixInfo.badge || 'Lagi Dibooking';
                badgeEl.className = 'inline-block mt-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-[#F28C28]/15 text-[#172B4D] border border-[#F28C28]/40';
            } else {
                badgeEl.textContent = matrixInfo.badge || 'Tersedia';
                badgeEl.className = 'inline-block mt-1 px-2 py-0.5 rounded-md text-[10px] font-bold ' + (badgeColors[matrixInfo.color] || 'bg-[#7BA68D]/20 text-[#2E3D1F] border border-[#7BA68D]/40');
            }

            // Render agendas
            if (data.agendas && data.agendas.length > 0) {
                data.agendas.forEach(a => {
                    agendaEl.innerHTML += `
                        <div class="p-2 rounded-lg border ${a.badge} text-[11px]">
                            <div class="flex items-center justify-between">
                                <span class="font-bold">${a.judul}</span>
                                <span class="text-[9px] font-extrabold uppercase px-1.5 py-0.2 rounded bg-white/70">${a.status}</span>
                            </div>
                            <div class="flex items-center gap-2 mt-0.5 opacity-80">
                                <span>${a.jam}</span>
                                <span>•</span>
                                <span>${a.peminjam}</span>
                            </div>
                        </div>
                    `;
                });
            } else {
                agendaEl.innerHTML = '<p class="text-[11px] text-slate-400 italic">Belum ada agenda pada tanggal ini.</p>';
            }

            // Render sesi availability
            if (data.sesi_list && data.sesi_list.length > 0) {
                data.sesi_list.forEach(s => {
                    const isPast = new Date(dateStr) < new Date(new Date().toISOString().split('T')[0]);
                    const canBook = s.is_available && !data.is_blackout && !isPast;

                    sesiEl.innerHTML += `
                        <div class="flex items-center justify-between p-2 rounded-lg border ${s.is_available ? 'border-[#7BA68D]/50 bg-[#7BA68D]/10' : (s.is_booked ? 'border-[#F28C28]/45 bg-[#F4E6C1]/65' : 'border-[#7BA68D]/30 bg-[#FAF6EB]')}">
                            <div>
                                <div class="text-[11px] font-bold ${s.is_available ? 'text-[#172B4D]' : (s.is_booked ? 'text-[#2E3D1F]' : 'text-[#2E3D1F]/60')}">${s.label}</div>
                                <div class="text-[10px] ${s.is_available ? 'text-[#2E3D1F]/80' : (s.is_booked ? 'text-[#2E3D1F]/80' : 'text-[#2E3D1F]/50')}">${s.jam}</div>
                                ${s.clash_with ? `<div class="text-[10px] text-rose-600 font-medium mt-0.5">↳ ${s.clash_with}</div>` : ''}
                            </div>
                            ${canBook
                                ? `<button type="button" onclick="openLabBookingModal('${dateStr}', '${s.jam_mulai}', '${s.jam_selesai}', '${s.label}')" class="px-2.5 py-1 rounded-lg bg-[#172B4D] hover:bg-[#F28C28] text-white text-[10px] font-bold transition active:scale-95 shrink-0">Pinjam</button>`
                                : `<span class="px-2 py-1 rounded-lg text-[10px] font-bold ${s.is_booked ? 'bg-[#F28C28] text-white' : (s.is_available ? 'bg-[#7BA68D]/25 text-[#2E3D1F]' : 'bg-rose-100 text-rose-700')}">${isPast ? 'Lewat' : (s.is_booked ? 'Lagi Dibooking' : (s.is_available ? 'Tutup' : 'Terisi Kuliah'))}</span>`
                            }
                        </div>
                    `;
                });
            }

        } catch (err) {
            loadingEl.classList.add('hidden');
            agendaEl.innerHTML = '<p class="text-[11px] text-rose-500">Gagal memuat data. Silakan coba lagi.</p>';
            console.error('Day slots API error:', err);
        }
    }

    // ---- Close Day Detail ----
    function closeDayDetail() {
        calState.selectedDate = null;
        document.getElementById('dayDetailEmpty').classList.remove('hidden');
        document.getElementById('dayDetailContent').classList.add('hidden');
        renderCalendar();
    }

    // ---- Lab Booking Modal ----
    function openLabBookingModal(tanggal, jamMulai, jamSelesai, sesiLabel) {
        if (typeof isAuthenticatedUser !== 'undefined' && !isAuthenticatedUser) {
            if (typeof openGuestLockModal === 'function') {
                openGuestLockModal(`Ruang ${calState.activeLabKode || 'Laboratorium'}`);
            }
            return;
        }
        document.getElementById('bookRuangLabId').value = calState.activeLabId;
        document.getElementById('bookTanggal').value = tanggal;
        document.getElementById('bookJamMulai').value = jamMulai;
        document.getElementById('bookJamSelesai').value = jamSelesai;
        document.getElementById('bookSesiLabel').value = sesiLabel;

        // Format date for display
        const dt = new Date(tanggal);
        const hariNames = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        const dateDisplay = hariNames[dt.getDay()] + ', ' + dt.getDate() + ' ' + BULAN_NAMES[dt.getMonth()+1] + ' ' + dt.getFullYear();

        document.getElementById('bookingModalSubtitle').textContent = calState.activeLabKode + ' — ' + sesiLabel;
        document.getElementById('bookSlotText').textContent = calState.activeLabKode + ' — ' + sesiLabel + ' (' + jamMulai + ' - ' + jamSelesai + ') — ' + dateDisplay;

        // Reset form
        document.getElementById('labBookingForm').reset();
        document.getElementById('bookRuangLabId').value = calState.activeLabId;
        document.getElementById('bookTanggal').value = tanggal;
        document.getElementById('bookJamMulai').value = jamMulai;
        document.getElementById('bookJamSelesai').value = jamSelesai;
        document.getElementById('bookSesiLabel').value = sesiLabel;

        // Hide conflict result
        document.getElementById('bookConflictResult').classList.add('hidden');

        // Show modal
        document.getElementById('labBookingModal').style.display = 'flex';
    }

    function closeLabBookingModal() {
        document.getElementById('labBookingModal').style.display = 'none';
    }

    // ---- Form Submission with Conflict Check ----
    document.getElementById('labBookingForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = this;
        const submitBtn = document.getElementById('bookSubmitBtn');
        const conflictEl = document.getElementById('bookConflictResult');

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Memeriksa...';

        // Step 1: Check conflict first
        try {
            const conflictRes = await fetch('/api/lab/check-conflict', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    ruang_lab_id: document.getElementById('bookRuangLabId').value,
                    tanggal: document.getElementById('bookTanggal').value,
                    jam_mulai: document.getElementById('bookJamMulai').value,
                    jam_selesai: document.getElementById('bookJamSelesai').value,
                }),
            });
            const conflictData = await conflictRes.json();

            if (!conflictData.available) {
                conflictEl.classList.remove('hidden');
                conflictEl.className = 'mt-4 p-3 rounded-xl text-xs font-medium border border-rose-200 bg-rose-50 text-rose-700';
                conflictEl.innerHTML = '⚠️ ' + conflictData.message;
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg> Kirim Pengajuan';
                return;
            }
        } catch (err) {
            console.error('Conflict check error:', err);
        }

        // Step 2: Submit form
        submitBtn.innerHTML = '<svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Mengirim...';

        try {
            const formData = new FormData(form);
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                },
                body: formData,
            });

            const result = await res.json();

            if (result.status === 'success') {
                closeLabBookingModal();
                showBookingToast(result.booking?.kode_booking || 'LAB-XXXXX');
                // Reload calendar & day detail
                loadCalendar();
                if (calState.selectedDate) {
                    setTimeout(() => selectDate(calState.selectedDate), 500);
                }
            } else {
                conflictEl.classList.remove('hidden');
                conflictEl.className = 'mt-4 p-3 rounded-xl text-xs font-medium border border-rose-200 bg-rose-50 text-rose-700';
                conflictEl.innerHTML = '⚠️ ' + (result.message || 'Terjadi kesalahan. Silakan coba lagi.');
            }
        } catch (err) {
            conflictEl.classList.remove('hidden');
            conflictEl.className = 'mt-4 p-3 rounded-xl text-xs font-medium border border-rose-200 bg-rose-50 text-rose-700';
            conflictEl.innerHTML = '⚠️ Gagal mengirim pengajuan. Periksa koneksi internet dan coba lagi.';
            console.error('Submit error:', err);
        }

        submitBtn.disabled = false;
        submitBtn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg> Kirim Pengajuan';
    });

    // ---- Toast Notification ----
    function showBookingToast(kodeBooking) {
        const toast = document.getElementById('labBookingToast');
        document.getElementById('toastBookingCode').textContent = 'Kode Booking: ' + kodeBooking;
        toast.style.display = 'block';
        setTimeout(() => { toast.classList.remove('translate-x-full'); toast.classList.add('translate-x-0'); }, 50);
        setTimeout(() => { hideBookingToast(); }, 8000);
    }

    function hideBookingToast() {
        const toast = document.getElementById('labBookingToast');
        toast.classList.remove('translate-x-0');
        toast.classList.add('translate-x-full');
        setTimeout(() => { toast.style.display = 'none'; }, 500);
    }

    // ---- Initialize Calendar on Page Load ----
    document.addEventListener('DOMContentLoaded', function() {
        if (calState.activeLabId) {
            loadCalendar();
        }
    });
</script>
@endsection

