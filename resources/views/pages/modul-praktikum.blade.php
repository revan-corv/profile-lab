@extends('layouts.app')

@section('content')
<div class="bg-[#FAF6EB] min-h-screen text-[#2E3D1F]">

    <!-- 1. COMPACT HERO BANNER DINAMIS -->
    @php
        $heroImage = $banner->hero_image_path ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1920&q=80';
        if (!str_starts_with($heroImage, 'http')) {
            $heroImage = asset('storage/' . $heroImage);
        }
    @endphp
    <section class="relative overflow-hidden bg-[#172B4D] text-white min-h-[260px] md:min-h-[300px] flex items-center border-b border-[#7BA68D]/30">
        <!-- Background Image -->
        <div class="absolute inset-0">
            <img 
                src="{{ $heroImage }}" 
                alt="Banner Halaman Modul Praktikum Laboratorium SI" 
                class="w-full h-full object-cover object-center transform scale-102 transition-transform duration-1000"
                onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1920&q=80';"
            />
            <!-- Dark Navy Multi-stop Overlay -->
            <div class="absolute inset-0 bg-gradient-to-r from-[#0F1E38]/95 via-[#172B4D]/88 to-[#172B4D]/75 backdrop-blur-[1px]"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0F1E38]/85 via-transparent to-transparent"></div>
        </div>

        <!-- Banner Content: Proporsional & Compact -->
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12 z-10 w-full">
            <div class="max-w-2xl">
                <!-- Floating Glassmorphism Pill Badge -->
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#0F1E38]/80 backdrop-blur-md border border-[#7BA68D]/40 text-[11px] font-semibold text-[#F4E6C1] mb-3.5 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-[#F28C28] animate-pulse"></span>
                    <span>{{ $banner->hero_badge_text ?? '15+ Praktikum & Fasilitas Terpadu' }}</span>
                </div>

                <!-- Main Title / Headline -->
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-white leading-snug mb-2.5">
                    {{ $banner->hero_title ?? 'Modul Praktikum & Panduan Riset Terpadu' }}
                </h1>

                <!-- Subtitle / Deskripsi -->
                <p class="text-xs sm:text-sm text-[#F4E6C1]/90 leading-relaxed font-normal mb-5 max-w-xl">
                    {{ $banner->hero_subtitle ?? 'Eksplorasi silabus, materi ajar, dan petunjuk praktikum resmi Laboratorium Sistem Informasi UTM per mata kuliah secara interaktif dan terstandarisasi.' }}
                </p>

                <!-- Statistik Cepat Banner -->
                <div class="flex flex-wrap items-center gap-3 text-xs font-medium text-[#F4E6C1]">
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[#0F1E38]/75 backdrop-blur-sm border border-[#7BA68D]/35">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#7BA68D]"></span>
                        <span><strong class="text-white font-bold">{{ $totalMataKuliah }}</strong> Praktikum Aktif</span>
                    </div>
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[#0F1E38]/75 backdrop-blur-sm border border-[#7BA68D]/35">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span>
                        <span><strong class="text-white font-bold">{{ $totalModul }}</strong> Berkas Modul</span>
                    </div>
                    <div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#0F1E38]/75 backdrop-blur-sm border border-[#7BA68D]/35 text-[#F4E6C1] text-xs">
                        <svg class="w-3.5 h-3.5 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span>Protected View-Only</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. COMPACT SEARCH & FILTER SECTION -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-5 relative z-20">
        <div class="bg-[#FFFDF7] rounded-2xl shadow-md shadow-[#172B4D]/10 border border-[#7BA68D]/40 p-3.5 sm:p-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                
                <!-- Pencarian Cepat -->
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#7BA68D]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        id="searchPraktikumInput" 
                        placeholder="Cari praktikum (misal: Algoritma, Jaringan, Basis Data)..." 
                        oninput="filterPraktikumCards()"
                        class="w-full pl-9 pr-3.5 py-2 text-xs sm:text-sm rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] placeholder:text-[#2E3D1F]/40 focus:outline-none focus:ring-2 focus:ring-[#172B4D]/30 focus:border-[#172B4D] transition"
                    />
                </div>

                <!-- Tab Filter Semester -->
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0 scrollbar-none text-xs font-semibold">
                    <button 
                        type="button" 
                        onclick="setSemesterFilter('all', this)"
                        class="semester-filter-btn px-3 py-1.5 rounded-lg transition bg-[#172B4D] text-white shadow-2xs whitespace-nowrap text-xs"
                    >
                        Semua
                    </button>
                    @foreach($availableSemesters as $sem)
                        <button 
                            type="button" 
                            onclick="setSemesterFilter('{{ $sem }}', this)"
                            class="semester-filter-btn px-3 py-1.5 rounded-lg transition bg-[#F4E6C1]/60 hover:bg-[#F4E6C1] text-[#2E3D1F] border border-[#7BA68D]/30 whitespace-nowrap text-xs"
                        >
                            Sem {{ $sem }}
                        </button>
                    @endforeach
                </div>

            </div>
        </div>
    </section>

    <!-- 3. LEVEL 1: GRID CARD MATA KULIAH PRAKTIKUM (COMPACT PROPORTIONS) -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        
        <!-- Header Seksi -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-6 gap-3">
            <div>
                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-[#F4E6C1] bg-[#172B4D] px-2.5 py-0.5 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F28C28]"></span> Katalog Akademik
                </span>
                <h2 class="text-xl sm:text-2xl font-bold text-[#172B4D] tracking-tight mt-1.5">
                    Daftar Mata Kuliah Praktikum
                </h2>
                <p class="text-xs text-[#2E3D1F]/75 mt-0.5">
                    Pilih kartu praktikum di bawah untuk melihat dan membaca modul praktikum terkait.
                </p>
            </div>
            <div class="text-xs font-medium text-[#2E3D1F]/80 bg-[#FFFDF7] px-3 py-1.5 rounded-lg border border-[#7BA68D]/40 shrink-0 self-start sm:self-auto">
                Menampilkan <span id="visibleCount" class="font-bold text-[#172B4D]">{{ $mataKuliahList->count() }}</span> mata kuliah
            </div>
        </div>

        <!-- Grid Cards (Gap Ramping & Card Proporsional) -->
        <div id="praktikumGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
            @forelse($mataKuliahList as $item)
                @php
                    $modulCount = $item->modul->count();
                @endphp
                <div 
                    class="praktikum-card bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 hover:border-[#172B4D]/50 overflow-hidden shadow-2xs hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col group"
                    data-nama="{{ strtolower($item->nama) }}"
                    data-dosen="{{ strtolower($item->dosen_pengampu ?? '') }}"
                    data-semester="{{ $item->semester }}"
                >
                    <!-- Card Header Gradient (Rapi & Kompak) -->
                    <div class="relative bg-gradient-to-br from-[#172B4D] to-[#0F1E38] px-4 py-3.5 flex items-center justify-between gap-2 overflow-hidden">
                        <!-- Badge Semester & SKS -->
                        <div class="flex items-center gap-1.5 z-10">
                            <span class="px-2 py-0.5 rounded-md bg-[#F4E6C1]/20 backdrop-blur-md text-[#F4E6C1] font-bold text-[10px]">
                                Sem {{ $item->semester }}
                            </span>
                            <span class="px-2 py-0.5 rounded-md bg-[#0F1E38]/70 backdrop-blur-md text-[#F4E6C1]/90 font-semibold text-[10px]">
                                {{ $item->sks }} SKS
                            </span>
                            @if($item->ruangLab?->kode)
                                <span class="px-2 py-0.5 rounded-md bg-[#F28C28]/20 text-[#F4E6C1] font-bold text-[10px]">
                                    Lab {{ $item->ruangLab->kode }}
                                </span>
                            @endif
                        </div>

                        <!-- Status Badge -->
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold z-10 bg-[#7BA68D] text-white shadow-2xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                            Aktif
                        </span>
                    </div>

                    <!-- Card Body -->
                    <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <!-- Lab & Info -->
                            <div class="text-[10px] font-semibold text-[#2E3D1F]/65 uppercase tracking-wider mb-1 flex items-center gap-1">
                                <svg class="w-3 h-3 text-[#F28C28] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <span class="truncate">{{ $item->ruangLab?->nama_ruang ?? 'Lab Sistem Informasi' }}</span>
                            </div>

                            <!-- Course Name -->
                            <h3 class="text-base font-bold text-[#172B4D] group-hover:text-[#F28C28] transition-colors line-clamp-2 mb-2.5">
                                {{ $item->nama }}
                            </h3>

                            <!-- Dosen & Lokasi Info Box Compact -->
                            <div class="space-y-1.5 text-[11px] text-[#2E3D1F]/80 bg-[#F4E6C1]/45 p-2.5 rounded-xl border border-[#7BA68D]/30 mb-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-[#2E3D1F]/60">Dosen:</span>
                                    <span class="font-medium text-[#172B4D] truncate max-w-[150px]" title="{{ $item->dosen_pengampu ?? 'Tim Dosen SI' }}">
                                        {{ $item->dosen_pengampu ?? 'Tim Dosen SI' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[#2E3D1F]/60">Lokasi:</span>
                                    <span class="font-medium text-[#172B4D]">{{ $item->ruangLab?->lokasi ?? 'Gedung RKB C' }}</span>
                                </div>
                                <div class="flex items-center justify-between pt-1 border-t border-[#7BA68D]/25">
                                    <span class="text-[#2E3D1F]/70 font-medium">Ketersediaan:</span>
                                    <span class="font-bold {{ $modulCount > 0 ? 'text-[#172B4D]' : 'text-[#2E3D1F]/50' }}">
                                        {{ $modulCount }} Berkas Modul
                                    </span>
                                </div>
                            </div>

                            @if($modulCount > 0)
                                <div class="mb-3 space-y-1">
                                    @foreach($item->modul->take(3) as $modPreview)
                                        <button
                                            type="button"
                                            onclick="bukaSecureReader({{ $modPreview->id }}, '{{ addslashes($modPreview->judul) }}')"
                                            class="w-full text-left flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-lg bg-[#FAF6EB] hover:bg-[#F4E6C1]/70 border border-[#7BA68D]/30 text-[11px] text-[#172B4D] transition"
                                        >
                                            <span class="truncate font-medium">
                                                <span class="font-bold text-[#F28C28]">M{{ $modPreview->urutan ?? 1 }}:</span>
                                                {{ $modPreview->judul }}
                                            </span>
                                            <span class="text-[10px] font-bold text-[#172B4D]/70 shrink-0">Baca →</span>
                                        </button>
                                    @endforeach
                                    @if($modulCount > 3)
                                        <p class="text-[10px] text-[#2E3D1F]/65 px-1">+{{ $modulCount - 3 }} modul lainnya di daftar</p>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Card Action -->
                        <div class="pt-3 border-t border-[#7BA68D]/25">
                            <button 
                                type="button"
                                onclick="bukaModalPraktikum({{ $item->id }})"
                                class="w-full inline-flex items-center justify-center gap-1.5 bg-[#172B4D] hover:bg-[#0F1E38] text-white font-semibold text-xs py-2 px-3 rounded-xl shadow-2xs hover:shadow-xs transition active:scale-[0.98] group/btn"
                            >
                                <span>Lihat Daftar Modul</span>
                                <svg class="w-3.5 h-3.5 text-[#F28C28] transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 p-6">
                    <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-[#F4E6C1]/60 flex items-center justify-center text-[#172B4D]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-[#172B4D]">Belum Ada Praktikum Terdaftar</h3>
                    <p class="text-xs text-[#2E3D1F]/70 mt-1 max-w-sm mx-auto">
                        Saat ini belum ada data mata kuliah praktikum yang aktif di sistem.
                    </p>
                </div>
            @endforelse
        </div>

        <!-- Empty Filter Search Result -->
        <div id="noSearchResult" class="hidden py-12 text-center bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 p-6 mt-4">
            <div class="w-12 h-12 mx-auto mb-2 rounded-xl bg-[#F4E6C1] text-[#172B4D] flex items-center justify-center">
                <svg class="w-6 h-6 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-[#172B4D]">Mata Kuliah Tidak Ditemukan</h3>
            <p class="text-xs text-[#2E3D1F]/70 mt-0.5">Coba sesuaikan kata kunci pencarian atau ubah filter semester.</p>
        </div>
    </section>

</div>

<!-- 4. LEVEL 2: MODAL DAFTAR MODUL PRAKTIKUM (DRILL-DOWN COMPACT) -->
<div id="modalPraktikumModul" class="fixed inset-0 z-50 bg-[#0F1E38]/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 transition-all opacity-0 pointer-events-none duration-300">
    <div class="bg-[#FFFDF7] rounded-2xl max-w-xl w-full shadow-2xl border border-[#7BA68D]/40 overflow-hidden transform scale-95 transition-transform duration-300 max-h-[85vh] flex flex-col">
        
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-[#172B4D] to-[#0F1E38] p-4 sm:p-5 text-white flex items-center justify-between shrink-0 border-b border-[#7BA68D]/30">
            <div class="flex items-center gap-3 pr-3">
                <div class="w-9 h-9 rounded-xl bg-[#0F1E38] border border-[#7BA68D]/35 backdrop-blur-md flex items-center justify-center text-[#F28C28] shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <span id="modalMkBadge" class="text-[9px] font-bold uppercase tracking-wider bg-[#0F1E38]/70 px-2 py-0.5 rounded-full text-[#F4E6C1] border border-[#7BA68D]/30">
                        Semester - • - SKS
                    </span>
                    <h3 id="modalMkNama" class="text-sm sm:text-base font-bold leading-tight mt-0.5">
                        Nama Mata Kuliah Praktikum
                    </h3>
                    <p id="modalMkLab" class="text-[11px] text-[#F4E6C1]/85">
                        Lab Sistem Informasi
                    </p>
                </div>
            </div>
            <button 
                type="button" 
                onclick="tutupModalPraktikum()" 
                class="text-[#F4E6C1]/80 hover:text-white p-1.5 rounded-lg hover:bg-white/10 transition shrink-0"
                title="Tutup Modal"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Modal Info Ringkas -->
        <div class="px-5 py-2.5 bg-[#FAF6EB] border-b border-[#7BA68D]/30 flex items-center justify-between text-[11px] text-[#2E3D1F]/80 shrink-0">
            <div class="flex items-center gap-1">
                <span class="text-[#2E3D1F]/60">Dosen:</span>
                <span id="modalMkDosen" class="font-semibold text-[#172B4D]">-</span>
            </div>
            <div class="inline-flex items-center gap-1 text-[#172B4D] font-semibold">
                <svg class="w-3 h-3 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <span>Dilindungi (View-Only)</span>
            </div>
        </div>

        <!-- Modal Body: Daftar Modul List -->
        <div class="p-4 sm:p-5 overflow-y-auto flex-1 space-y-2.5">
            <!-- Loading Indicator -->
            <div id="modalLoadingModul" class="py-10 text-center text-[#2E3D1F]/60 space-y-2">
                <div class="w-7 h-7 border-2 border-[#172B4D] border-t-transparent rounded-full animate-spin mx-auto"></div>
                <p class="text-xs">Memuat daftar modul praktikum...</p>
            </div>

            <!-- Container List Modul (Dynamic via JS) -->
            <div id="modalModulListContainer" class="space-y-2.5 hidden">
                <!-- Injected via JavaScript -->
            </div>

            <!-- Empty State Modul -->
            <div id="modalEmptyModul" class="hidden py-8 text-center text-[#2E3D1F]/60 space-y-1.5">
                <svg class="w-10 h-10 text-[#7BA68D] mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="text-xs font-semibold text-[#172B4D]">Belum Ada Berkas Modul</p>
                <p class="text-[11px] text-[#2E3D1F]/60">Modul untuk praktikum ini belum diunggah.</p>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="p-3 bg-[#FAF6EB] border-t border-[#7BA68D]/30 flex items-center justify-between text-[11px] text-[#2E3D1F]/70 shrink-0">
            <span>Laboratorium Sistem Informasi UTM</span>
            <button 
                type="button" 
                onclick="tutupModalPraktikum()" 
                class="px-3 py-1.5 rounded-lg bg-[#F4E6C1] text-[#2E3D1F] border border-[#7BA68D]/40 font-semibold hover:bg-[#7BA68D]/25 transition text-xs"
            >
                Tutup
            </button>
        </div>

    </div>
</div>

<!-- 5. LEVEL 3: SECURE VIEW-ONLY READER MODAL (PDF.JS CANVAS - ZERO DOWNLOAD) -->
<div id="secureReaderModal" class="fixed inset-0 z-[60] bg-[#0F1E38]/95 backdrop-blur-md flex flex-col transition-all opacity-0 pointer-events-none duration-300">
    
    <!-- Reader Top Navigation Bar: Compact 56px (h-14) -->
    <header class="h-14 bg-[#172B4D] border-b border-[#7BA68D]/30 text-white px-4 flex items-center justify-between shrink-0 shadow-md select-none">
        <!-- Left: Back & Title -->
        <div class="flex items-center gap-2.5">
            <button 
                type="button" 
                onclick="tutupSecureReader()" 
                class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-[#0F1E38] hover:bg-[#0F1E38]/80 border border-[#7BA68D]/30 text-xs font-semibold text-[#F4E6C1] transition"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                <span class="hidden sm:inline">Kembali</span>
            </button>
            <div class="border-l border-[#7BA68D]/30 pl-2.5">
                <h4 id="readerModulJudul" class="text-xs sm:text-sm font-bold text-white truncate max-w-xs sm:max-w-md">
                    Judul Dokumen Modul
                </h4>
                <div class="flex items-center gap-1.5 text-[9px] text-[#F4E6C1]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#7BA68D]"></span>
                    <span>View-Only • Hak Cipta Dilindungi</span>
                </div>
            </div>
        </div>

        <!-- Center: Pagination Controls -->
        <div class="flex items-center gap-1.5 text-xs">
            <button 
                type="button" 
                id="prevPageBtn" 
                onclick="onPrevPage()" 
                class="p-1.5 rounded-lg bg-[#0F1E38] hover:bg-[#0F1E38]/80 text-[#F4E6C1] hover:text-white disabled:opacity-40 disabled:cursor-not-allowed transition"
                title="Halaman Sebelumnya"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <span class="text-xs text-[#F4E6C1] font-medium whitespace-nowrap">
                Hal <span id="pageNum" class="font-bold text-white">1</span> / <span id="pageCount" class="font-bold text-white">1</span>
            </span>
            <button 
                type="button" 
                id="nextPageBtn" 
                onclick="onNextPage()" 
                class="p-1.5 rounded-lg bg-[#0F1E38] hover:bg-[#0F1E38]/80 text-[#F4E6C1] hover:text-white disabled:opacity-40 disabled:cursor-not-allowed transition"
                title="Halaman Berikutnya"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

        <!-- Right: Zoom & Close -->
        <div class="flex items-center gap-1.5">
            <div class="hidden md:flex items-center gap-1 bg-[#0F1E38] p-1 rounded-lg text-xs border border-[#7BA68D]/30">
                <button type="button" onclick="zoomOut()" class="p-1 hover:bg-[#172B4D] rounded text-[#F4E6C1]" title="Perkecil (-)">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                </button>
                <span id="zoomPercent" class="px-1.5 font-mono text-[10px] text-white">100%</span>
                <button type="button" onclick="zoomIn()" class="p-1 hover:bg-[#172B4D] rounded text-[#F4E6C1]" title="Perbesar (+)">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </button>
            </div>
            <button 
                type="button" 
                onclick="tutupSecureReader()" 
                class="p-1.5 rounded-lg bg-[#F28C28]/20 text-[#F28C28] hover:bg-[#F28C28] hover:text-white transition"
                title="Tutup Reader"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </header>

    <!-- Canvas Scroll Area with Anti-download Protection -->
    <div 
        id="readerCanvasContainer" 
        class="flex-1 overflow-auto bg-[#0F1E38]/90 flex justify-center p-3 sm:p-4 select-none relative"
        oncontextmenu="return false;"
    >
        <!-- Canvas Loading Spinner -->
        <div id="readerLoadingSpinner" class="absolute inset-0 flex flex-col items-center justify-center text-white bg-[#0F1E38]/80 z-30">
            <div class="w-8 h-8 border-3 border-[#F28C28] border-t-transparent rounded-full animate-spin mb-2"></div>
            <p class="text-xs font-semibold text-[#F4E6C1]">Menyiapkan Pratinjau Terproteksi...</p>
            <p class="text-[10px] text-[#7BA68D]">PDF.js Canvas Engine</p>
        </div>

        <!-- Render Target Canvas -->
        <div class="relative shadow-2xl rounded-lg overflow-hidden bg-white my-auto max-w-full">
            <canvas id="pdfRenderCanvas" class="block"></canvas>
        </div>
    </div>

</div>

<!-- CSS Guardrails untuk Anti-Print & Selection -->
<style>
    @media print {
        body {
            display: none !important;
        }
    }
    #readerCanvasContainer canvas {
        user-select: none;
        -webkit-user-select: none;
        -ms-user-select: none;
    }
</style>

@php
    $preloadedPraktikumMap = $mataKuliahList->mapWithKeys(function ($mk) {
        return [
            $mk->id => [
                'mata_kuliah' => [
                    'id'             => $mk->id,
                    'nama'           => $mk->nama,
                    'semester'       => $mk->semester,
                    'sks'            => $mk->sks,
                    'ruang_lab'      => $mk->ruangLab?->nama_ruang ?? 'Lab Sistem Informasi',
                    'lokasi'         => $mk->ruangLab?->lokasi ?? 'Gedung RKB C',
                    'dosen_pengampu' => $mk->dosen_pengampu ?? 'Tim Dosen SI',
                ],
                'modul' => $mk->modul->map(fn ($m) => [
                    'id'           => $m->id,
                    'urutan'       => $m->urutan,
                    'judul'        => $m->judul,
                    'versi'        => $m->versi,
                    'ringkasan'    => $m->ringkasan,
                ])->values(),
            ],
        ];
    });
@endphp

<!-- PDF.js Library dari CDN Resmi Mozilla -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    const PRELOADED_MODUL_DATA = @json($preloadedPraktikumMap);

    let currentSemesterFilter = 'all';
    let currentPdfDoc = null;
    let pageNum = 1;
    let pageRendering = false;
    let pageNumPending = null;
    let scale = 1.2;
    const canvas = document.getElementById('pdfRenderCanvas');
    const ctx = canvas.getContext('2d');

    // 1. FILTERING CARD PRAKTIKUM
    function setSemesterFilter(semester, btnElement) {
        currentSemesterFilter = semester;
        
        document.querySelectorAll('.semester-filter-btn').forEach(btn => {
            btn.className = 'semester-filter-btn px-3 py-1.5 rounded-lg transition bg-[#F4E6C1]/60 hover:bg-[#F4E6C1] text-[#2E3D1F] border border-[#7BA68D]/30 whitespace-nowrap text-xs font-semibold';
        });
        btnElement.className = 'semester-filter-btn px-3 py-1.5 rounded-lg transition bg-[#172B4D] text-white shadow-2xs whitespace-nowrap text-xs font-semibold';

        filterPraktikumCards();
    }

    function filterPraktikumCards() {
        const query = document.getElementById('searchPraktikumInput').value.toLowerCase().trim();
        const cards = document.querySelectorAll('.praktikum-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const nama = card.getAttribute('data-nama') || '';
            const dosen = card.getAttribute('data-dosen') || '';
            const semester = card.getAttribute('data-semester') || '';

            const matchQuery = (nama.includes(query) || dosen.includes(query));
            const matchSemester = (currentSemesterFilter === 'all' || semester === currentSemesterFilter);

            if (matchQuery && matchSemester) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        document.getElementById('visibleCount').textContent = visibleCount;
        const noResult = document.getElementById('noSearchResult');
        if (visibleCount === 0) {
            noResult.classList.remove('hidden');
        } else {
            noResult.classList.add('hidden');
        }
    }

    // 2. MODAL DRILL-DOWN (LEVEL 2)
    function renderModalModulList(data) {
        const loading = document.getElementById('modalLoadingModul');
        const container = document.getElementById('modalModulListContainer');
        const empty = document.getElementById('modalEmptyModul');

        loading.classList.add('hidden');
        container.innerHTML = '';

        const mk = data.mata_kuliah;
        document.getElementById('modalMkNama').textContent = mk.nama;
        document.getElementById('modalMkBadge').textContent = `Semester ${mk.semester} • ${mk.sks} SKS`;
        document.getElementById('modalMkLab').textContent = `${mk.ruang_lab} (${mk.lokasi})`;
        document.getElementById('modalMkDosen').textContent = mk.dosen_pengampu;

        if (data.modul && data.modul.length > 0) {
            empty.classList.add('hidden');
            container.classList.remove('hidden');
            data.modul.forEach(m => {
                const modulEl = document.createElement('div');
                modulEl.className = 'p-3 rounded-xl bg-[#FAF6EB] hover:bg-[#F4E6C1]/60 border border-[#7BA68D]/40 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-2.5';
                modulEl.innerHTML = `
                    <div class="flex-1 pr-2">
                        <div class="flex items-center gap-1.5 mb-1">
                            <span class="px-2 py-0.5 rounded bg-[#172B4D] text-white text-[9px] font-bold">
                                Modul ${m.urutan || 1}
                            </span>
                            <span class="px-2 py-0.5 rounded bg-[#F4E6C1] text-[#2E3D1F] border border-[#7BA68D]/30 text-[9px] font-mono font-semibold">
                                v${m.versi || '1.0'}
                            </span>
                        </div>
                        <h4 class="text-xs sm:text-sm font-bold text-[#172B4D]">
                            ${m.judul}
                        </h4>
                        ${m.ringkasan ? `<p class="text-[10px] text-[#2E3D1F]/70 mt-0.5 line-clamp-1">${m.ringkasan}</p>` : ''}
                    </div>
                    <div class="shrink-0 flex items-center gap-2">
                        <button 
                            type="button" 
                            onclick="bukaSecureReader(${m.id}, '${escapeHtml(m.judul)}')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#F28C28] hover:bg-[#dc7a19] text-white text-xs font-bold shadow-2xs transition active:scale-95"
                        >
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <span>Buka Modul</span>
                        </button>
                    </div>
                `;
                container.appendChild(modulEl);
            });
        } else {
            container.classList.add('hidden');
            empty.classList.remove('hidden');
        }
    }

    function bukaModalPraktikum(mkId) {
        const modal = document.getElementById('modalPraktikumModul');
        const loading = document.getElementById('modalLoadingModul');
        const container = document.getElementById('modalModulListContainer');
        const empty = document.getElementById('modalEmptyModul');

        modal.classList.remove('opacity-0', 'pointer-events-none');
        modal.querySelector('.transform').classList.remove('scale-95');
        modal.querySelector('.transform').classList.add('scale-100');

        const preloaded = PRELOADED_MODUL_DATA[mkId];
        if (preloaded) {
            renderModalModulList(preloaded);
            return;
        }

        loading.classList.remove('hidden');
        container.classList.add('hidden');
        empty.classList.add('hidden');
        container.innerHTML = '';

        fetch(`/api/praktikum/${mkId}/modul`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    renderModalModulList(data);
                } else {
                    loading.classList.add('hidden');
                    empty.classList.remove('hidden');
                }
            })
            .catch(err => {
                loading.classList.add('hidden');
                empty.classList.remove('hidden');
                console.error("Gagal memuat modul:", err);
            });
    }

    function tutupModalPraktikum() {
        const modal = document.getElementById('modalPraktikumModul');
        modal.classList.add('opacity-0', 'pointer-events-none');
        modal.querySelector('.transform').classList.remove('scale-100');
        modal.querySelector('.transform').classList.add('scale-95');
    }

    // 3. LEVEL 3: SECURE VIEW-ONLY READER (ZERO DOWNLOAD)
    function bukaSecureReader(modulId, judulModul) {
        const readerModal = document.getElementById('secureReaderModal');
        const spinner = document.getElementById('readerLoadingSpinner');

        document.getElementById('readerModulJudul').textContent = judulModul;

        readerModal.classList.remove('opacity-0', 'pointer-events-none');
        spinner.classList.remove('hidden');

        pageNum = 1;
        scale = 1.2;
        document.getElementById('zoomPercent').textContent = '100%';

        const pdfUrl = `/api/modul/${modulId}/stream`;

        pdfjsLib.getDocument({
            url: pdfUrl,
            withCredentials: false
        }).promise.then(pdfDoc => {
            currentPdfDoc = pdfDoc;
            document.getElementById('pageCount').textContent = pdfDoc.numPages;
            renderPage(pageNum);
        }).catch(err => {
            spinner.classList.add('hidden');
            alert('Gagal memuat dokumen praktikum. Silakan hubungi asisten laboratorium.');
            console.error('PDF.js Load Error:', err);
        });
    }

    function renderPage(num) {
        pageRendering = true;
        const spinner = document.getElementById('readerLoadingSpinner');

        currentPdfDoc.getPage(num).then(page => {
            const viewport = page.getViewport({ scale: scale });
            canvas.height = viewport.height;
            canvas.width = viewport.width;

            const renderContext = {
                canvasContext: ctx,
                viewport: viewport
            };

            const renderTask = page.render(renderContext);

            renderTask.promise.then(() => {
                applyCanvasWatermark(viewport.width, viewport.height);

                pageRendering = false;
                spinner.classList.add('hidden');

                if (pageNumPending !== null) {
                    renderPage(pageNumPending);
                    pageNumPending = null;
                }
            });
        });

        document.getElementById('pageNum').textContent = num;
        document.getElementById('prevPageBtn').disabled = (num <= 1);
        document.getElementById('nextPageBtn').disabled = (num >= (currentPdfDoc ? currentPdfDoc.numPages : 1));
    }

    function queueRenderPage(num) {
        if (pageRendering) {
            pageNumPending = num;
        } else {
            renderPage(num);
        }
    }

    function onPrevPage() {
        if (pageNum <= 1) return;
        pageNum--;
        queueRenderPage(pageNum);
    }

    function onNextPage() {
        if (!currentPdfDoc || pageNum >= currentPdfDoc.numPages) return;
        pageNum++;
        queueRenderPage(pageNum);
    }

    function zoomIn() {
        scale += 0.2;
        document.getElementById('zoomPercent').textContent = Math.round((scale / 1.2) * 100) + '%';
        queueRenderPage(pageNum);
    }

    function zoomOut() {
        if (scale <= 0.6) return;
        scale -= 0.2;
        document.getElementById('zoomPercent').textContent = Math.round((scale / 1.2) * 100) + '%';
        queueRenderPage(pageNum);
    }

    function applyCanvasWatermark(width, height) {
        ctx.save();
        ctx.font = 'bold 16px Segoe UI, sans-serif';
        ctx.fillStyle = 'rgba(23, 43, 77, 0.12)';
        ctx.textAlign = 'center';

        ctx.rotate(-30 * Math.PI / 180);
        const text1 = "LABORATORIUM SISTEM INFORMASI UTM - VIEW ONLY";
        const text2 = "HAK CIPTA DILINDUNGI • DILARANG MENGGANDAKAN";

        for (let x = -width; x < width * 2; x += 300) {
            for (let y = -height; y < height * 2; y += 200) {
                ctx.fillText(text1, x, y);
                ctx.fillText(text2, x, y + 22);
            }
        }
        ctx.restore();
    }

    function tutupSecureReader() {
        const readerModal = document.getElementById('secureReaderModal');
        readerModal.classList.add('opacity-0', 'pointer-events-none');
        if (currentPdfDoc) {
            currentPdfDoc.destroy();
            currentPdfDoc = null;
        }
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    }

    function escapeHtml(text) {
        return text ? text.replace(/'/g, "\\'") : '';
    }

    window.addEventListener('keydown', function(e) {
        const readerModal = document.getElementById('secureReaderModal');
        const isReaderOpen = !readerModal.classList.contains('pointer-events-none');

        if (isReaderOpen) {
            if (e.key === 'Escape') {
                tutupSecureReader();
                return;
            }
            if (e.key === 'ArrowRight' || e.key === 'PageDown') {
                onNextPage();
                return;
            }
            if (e.key === 'ArrowLeft' || e.key === 'PageUp') {
                onPrevPage();
                return;
            }
            if ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.key === 'S' || e.key === 'p' || e.key === 'P' || e.key === 'u' || e.key === 'U')) {
                e.preventDefault();
                alert('Dokumen dilindungi oleh Laboratorium Sistem Informasi UTM. Fitur unduh dan cetak dinonaktifkan.');
                return false;
            }
            if (e.key === 'F12' || ((e.ctrlKey || e.metaKey) && e.shiftKey && (e.key === 'I' || e.key === 'i' || e.key === 'C' || e.key === 'c'))) {
                e.preventDefault();
                return false;
            }
        }
    });
</script>
@endsection
