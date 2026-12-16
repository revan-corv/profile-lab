@extends('layouts.app')

@push('styles')
<!-- Font Awesome 6 CDN untuk Ikonografi Forum -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<!-- ScrollCraft Animation Stylesheet (dengan Graceful Fallback) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/scrollcraft@1.0.1/dist/scrollcraft.min.css" onerror="this.onerror=null; window.scrollCraftStyleFailed=true;">

<style>
    [data-scrollcraft], [data-sc] {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        will-change: opacity, transform;
    }

    .sc-visible, [data-scrollcraft].sc-revealed, [data-sc].sc-revealed {
        opacity: 1 !important;
        transform: translateY(0) scale(1) !important;
    }

    @media (prefers-reduced-motion: reduce) {
        *, ::before, ::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
        }
        [data-scrollcraft], [data-sc] {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
    }
</style>
@endpush

@section('content')
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.showCommunityToast === 'function') {
            window.showCommunityToast('{{ addslashes(session('success')) }}');
        }
    });
</script>
@endif

@php
    $threads = $threads ?? [];
    $topContributors = $topContributors ?? [];
    $popularTags = $popularTags ?? [];
    $solvedCount = collect($threads)->where('is_solved', true)->count();
    $totalCommentsAll = collect($threads)->sum('replies_count');
@endphp

<main class="w-full text-[#2E3D1F] bg-[#FAF6EB] min-h-screen pb-16">

    <!-- ==========================================
         1. HEADER BANNER KOMUNITAS
         ========================================== -->
    <header class="relative overflow-hidden bg-[#172B4D] py-10 md:py-14 border-b border-[#7BA68D]/30 text-white">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto text-center space-y-4">

                <span data-scrollcraft="fade-up" data-sc="fade-up" data-sc-delay="100" class="inline-block text-xs sm:text-sm font-bold uppercase tracking-[0.2em] text-[#F28C28] mb-1">
                    <i class="fa-solid fa-comments text-[#F28C28] mr-1.5"></i> Forum Terbuka Civitas Laboratorium SI
                </span>

                <h1 data-scrollcraft="fade-up" data-sc="fade-up" data-sc-delay="200" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white tracking-tight leading-tight uppercase max-w-4xl mx-auto">
                    KOMUNITAS &amp; <span class="text-[#F4E6C1]">FORUM DISKUSI</span>
                </h1>

                <p data-scrollcraft="fade-up" data-sc="fade-up" data-sc-delay="300" class="text-[#F4E6C1]/90 max-w-2xl mx-auto text-xs sm:text-sm md:text-base mt-3 leading-relaxed font-normal">
                    Ajukan diskusi, bagikan gambar atau kode, sukai pembahasan bermanfaat, dan saling membalas komentar untuk meraih peringkat Top Kontributor Lab SI UTM.
                </p>

                <!-- Box Statistik Ringkas -->
                <div data-scrollcraft="fade-up" data-sc="fade-up" data-sc-delay="400" class="pt-4 max-w-2xl mx-auto">
                    <div class="grid grid-cols-3 gap-3 p-4 sm:p-5 bg-[#0F1E38] rounded-2xl border border-[#7BA68D]/35 text-center shadow-2xs">
                        <div>
                            <span class="block text-2xl sm:text-3xl font-extrabold text-white tracking-tight" id="stat-threads-count">{{ count($threads) }}</span>
                            <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-[#F28C28] mt-1.5 block">Topik Diskusi</span>
                        </div>
                        <div class="border-x border-[#7BA68D]/25 px-2 sm:px-4">
                            <span class="block text-2xl sm:text-3xl font-extrabold text-[#F4E6C1] tracking-tight" id="stat-comments-count">{{ $totalCommentsAll }}</span>
                            <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-[#F28C28] mt-1.5 block">Total Komentar</span>
                        </div>
                        <div>
                            <span class="block text-2xl sm:text-3xl font-extrabold text-white tracking-tight" id="stat-solved-count">{{ $solvedCount }}</span>
                            <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-[#F28C28] mt-1.5 block">Terjawab / Solved</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </header>


    <!-- ==========================================
         2. BILAH AKSI UTAMA (MAIN ACTION BAR)
         ========================================== -->
    <nav class="sticky top-16 z-20 bg-[#FFFDF7]/95 backdrop-blur-md border-b border-[#7BA68D]/35 shadow-2xs py-2.5 sm:py-3 mb-6" aria-label="Bilah filter topik diskusi">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">

            <!-- Segmented Control Filter Tabs -->
            <div class="flex items-center gap-1.5 p-1 bg-[#F4E6C1]/70 rounded-xl border border-[#7BA68D]/40 w-full sm:w-auto" role="tablist" aria-label="Filter status diskusi">
                <button
                    type="button"
                    id="tab-btn-latest"
                    onclick="switchThreadTab('latest')"
                    role="tab"
                    aria-selected="true"
                    class="flex-1 sm:flex-none px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-all duration-200 bg-[#172B4D] text-white shadow-xs focus:outline-hidden focus:ring-2 focus:ring-[#172B4D]"
                >
                    <i class="fa-solid fa-clock-rotate-left mr-1.5 text-xs"></i>
                    <span>Terbaru</span>
                </button>
                <button
                    type="button"
                    id="tab-btn-popular"
                    onclick="switchThreadTab('popular')"
                    role="tab"
                    aria-selected="false"
                    class="flex-1 sm:flex-none px-4 py-2 rounded-lg text-xs sm:text-sm font-medium transition-all duration-200 text-[#2E3D1F] hover:text-[#172B4D] hover:bg-[#FFFDF7] focus:outline-hidden focus:ring-2 focus:ring-[#172B4D]"
                >
                    <i class="fa-solid fa-fire text-[#F28C28] mr-1.5 text-xs"></i>
                    <span>Populer</span>
                </button>
                <button
                    type="button"
                    id="tab-btn-unsolved"
                    onclick="switchThreadTab('unsolved')"
                    role="tab"
                    aria-selected="false"
                    class="flex-1 sm:flex-none px-4 py-2 rounded-lg text-xs sm:text-sm font-medium transition-all duration-200 text-[#2E3D1F] hover:text-[#172B4D] hover:bg-[#FFFDF7] focus:outline-hidden focus:ring-2 focus:ring-[#172B4D]"
                >
                    <i class="fa-regular fa-circle-question text-rose-600 mr-1.5 text-xs"></i>
                    <span>Belum Terjawab</span>
                </button>
            </div>

            <!-- Bagian Kanan: Filter Tag Aktif + Tombol Buat Diskusi Baru -->
            <div class="flex items-center justify-between sm:justify-end gap-3 w-full sm:w-auto">
                <div id="active-tag-chip" class="hidden items-center gap-1.5 px-3 py-1.5 bg-[#F4E6C1] border border-[#7BA68D]/50 text-[#172B4D] rounded-lg text-xs font-bold">
                    <i class="fa-solid fa-tag text-[10px] text-[#F28C28]"></i>
                    <span id="active-tag-name">#Laravel</span>
                    <button type="button" onclick="resetFilterTag()" class="ml-1 text-[#2E3D1F]/60 hover:text-[#172B4D]" aria-label="Hapus filter tag">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </button>
                </div>

                <button
                    type="button"
                    id="btn-open-thread-modal"
                    onclick="openNewThreadModal(this)"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-[#F28C28] hover:bg-[#dc7a19] text-white font-bold text-xs sm:text-sm shadow-sm shadow-[#F28C28]/20 hover:shadow-md transition active:scale-95 focus:outline-hidden focus:ring-2 focus:ring-[#F28C28] focus:ring-offset-2"
                >
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>Buat Diskusi Baru</span>
                </button>
            </div>

        </div>
    </nav>


    <!-- ==========================================
         LAYOUT DUA KOLOM: Kiri Diskusi + Komentar | Kanan Top Kontributor
         ========================================== -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <div class="grid grid-cols-12 gap-8">

            <!-- ==========================================
                 3. AREA UTAMA THREAD DISKUSI (KOLOM KIRI 75%)
                 ========================================== -->
            <section class="col-span-12 lg:col-span-9 space-y-6" aria-labelledby="thread-list-title">
                <h2 id="thread-list-title" class="sr-only">Daftar Diskusi Komunitas</h2>

                <div id="threads-container" class="space-y-6">
                    @forelse($threads as $thread)
                        @php
                            $staggerDelay = ($loop->index % 4) * 80 + 50;
                            $hasCode = !empty($thread['code_snippet']);
                            $likeCount = $thread['likes_count'] ?? 0;
                            $isLiked = $thread['is_liked'] ?? false;
                            $isSolved = $thread['is_solved'] ?? false;
                        @endphp

                        <article
                            class="thread-card group bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 hover:border-[#172B4D]/50 shadow-xs hover:shadow-md transition-all duration-200 overflow-hidden"
                            data-id="{{ $thread['id'] }}"
                            data-category="{{ $thread['category'] ?? '' }}"
                            data-tags="{{ implode(',', array_merge([$thread['category'] ?? ''], $thread['tags'] ?? [])) }}"
                            data-solved="{{ $isSolved ? 'true' : 'false' }}"
                            data-score="{{ $likeCount + ($thread['replies_count'] ?? 0) }}"
                            data-views="{{ $thread['views_count'] ?? 0 }}"
                            data-timestamp="{{ strtotime($thread['created_at']) }}"
                            data-scrollcraft="fade-up"
                            data-sc="fade-up"
                            data-sc-delay="{{ $staggerDelay }}"
                        >
                            <!-- Konten Utama Diskusi (Tanpa Widget Nomor/Vote di Samping) -->
                            <div class="p-5 sm:p-6 space-y-4">

                                <!-- Meta Penulis & Status -->
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <div class="flex items-center gap-2.5">
                                        <img
                                            src="{{ $thread['author']['avatar'] }}"
                                            alt="{{ $thread['author']['name'] }}"
                                            class="w-8 h-8 rounded-full object-cover border border-[#7BA68D]/40 shrink-0"
                                            loading="lazy"
                                            onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($thread['author']['name']) }}&background=172B4D&color=F4E6C1';"
                                        >
                                        <div>
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <span class="font-bold text-[#172B4D]">{{ $thread['author']['name'] }}</span>
                                                @if(!empty($thread['author']['username']))
                                                    <span class="text-[#2E3D1F]/60 font-medium">{{ '@' . $thread['author']['username'] }}</span>
                                                @endif
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold border {{ ($thread['author']['role'] ?? '') === 'Pengunjung' ? 'bg-[#7BA68D]/20 text-[#2E3D1F] border-[#7BA68D]/50' : 'bg-[#F4E6C1]/80 text-[#172B4D] border-[#7BA68D]/40' }}">
                                                    {{ $thread['author']['role'] }}
                                                </span>
                                            </div>
                                            <time datetime="{{ $thread['created_at'] }}" class="text-[11px] text-[#2E3D1F]/60 font-medium block">
                                                {{ $thread['time_relative'] }}
                                            </time>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <span class="px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-[#172B4D] text-[#F4E6C1]">
                                            {{ $thread['category'] ?? 'Diskusi' }}
                                        </span>
                                        @if($isSolved)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#7BA68D]/20 text-[#2E3D1F] border border-[#7BA68D]/45">
                                                <i class="fa-solid fa-circle-check text-xs text-[#7BA68D]"></i>
                                                <span>Terjawab / Solved</span>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Judul Diskusi -->
                                <h3 class="text-base sm:text-lg font-bold text-[#172B4D] leading-snug">
                                    {{ $thread['title'] }}
                                </h3>

                                <!-- Isi Diskusi -->
                                <p class="text-xs sm:text-sm text-[#2E3D1F]/85 leading-relaxed whitespace-pre-line">
                                    {{ $thread['body'] }}
                                </p>

                                <!-- Gambar Opsional Diskusi -->
                                @if(!empty($thread['image_url']))
                                    <div class="rounded-xl overflow-hidden border border-[#7BA68D]/35 bg-[#FAF6EB] my-2">
                                        <img
                                            src="{{ $thread['image_url'] }}"
                                            alt="Lampiran gambar {{ $thread['title'] }}"
                                            class="w-full max-h-96 object-contain mx-auto"
                                            loading="lazy"
                                        >
                                    </div>
                                @endif

                                <!-- Preview Blok Kode (Bila Tersedia) -->
                                @if($hasCode)
                                    <div class="bg-[#0F1E38] text-[#FAF6EB] rounded-xl overflow-hidden border border-[#172B4D] my-3 shadow-inner code-snippet-box">
                                        <div class="flex items-center justify-between px-3.5 py-2 bg-[#172B4D] border-b border-[#7BA68D]/30 text-xs">
                                            <div class="flex items-center gap-1.5">
                                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500 inline-block"></span>
                                                <span class="w-2.5 h-2.5 rounded-full bg-[#F28C28] inline-block"></span>
                                                <span class="w-2.5 h-2.5 rounded-full bg-[#7BA68D] inline-block"></span>
                                                <span class="ml-2 font-mono text-[11px] text-[#F4E6C1]/80 font-semibold">{{ $thread['code_snippet']['language'] }}</span>
                                            </div>
                                            <button
                                                type="button"
                                                onclick="copyCode(this)"
                                                class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md text-[11px] font-medium text-[#F4E6C1] hover:text-white hover:bg-[#0F1E38] transition focus:outline-hidden"
                                            >
                                                <i class="fa-regular fa-copy"></i>
                                                <span class="copy-label">Salin</span>
                                            </button>
                                        </div>
                                        <pre class="p-3.5 overflow-x-auto font-mono text-[12px] leading-relaxed text-[#FAF6EB]"><code>{{ $thread['code_snippet']['code'] }}</code></pre>
                                    </div>
                                @endif

                                <!-- Bar Aksi Bawah Diskusi: Like & Jumlah Komentar + Tags -->
                                <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-[#7BA68D]/25 text-xs">
                                    <div class="flex items-center gap-2.5">
                                        <!-- Tombol Like -->
                                        <button
                                            type="button"
                                            onclick="toggleLike(this, {{ $thread['id'] }})"
                                            aria-pressed="{{ $isLiked ? 'true' : 'false' }}"
                                            class="like-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-bold transition active:scale-95 cursor-pointer {{ $isLiked ? 'bg-[#F28C28] text-white border-[#F28C28]' : 'bg-[#F4E6C1]/60 hover:bg-[#F4E6C1] text-[#172B4D] border-[#7BA68D]/40' }}"
                                        >
                                            <i class="fa-{{ $isLiked ? 'solid' : 'regular' }} fa-heart"></i>
                                            <span>Suka</span>
                                            <span class="like-count ml-0.5 px-1.5 py-0.2 rounded-full text-[10px] {{ $isLiked ? 'bg-white/25 text-white' : 'bg-[#172B4D] text-white' }}">{{ $likeCount }}</span>
                                        </button>

                                        <!-- Indikator Komentar -->
                                        <button
                                            type="button"
                                            onclick="focusCommentInput({{ $thread['id'] }})"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-[#7BA68D]/40 bg-white hover:bg-[#FAF6EB] text-[#172B4D] text-xs font-bold transition cursor-pointer"
                                        >
                                            <i class="fa-regular fa-comment-dots text-[#F28C28]"></i>
                                            <span id="comment-count-{{ $thread['id'] }}">{{ $thread['replies_count'] }}</span>
                                            <span>Komentar</span>
                                        </button>
                                    </div>

                                    <!-- Tags & Views -->
                                    <div class="flex flex-wrap items-center gap-2 ml-auto">
                                        @foreach($thread['tags'] as $tag)
                                            <button
                                                type="button"
                                                onclick="filterByTag('{{ $tag }}')"
                                                class="px-2.5 py-1 rounded-lg bg-[#F4E6C1]/55 hover:bg-[#172B4D] hover:text-white border border-[#7BA68D]/30 text-[#2E3D1F] text-[11px] font-medium transition cursor-pointer"
                                            >
                                                #{{ $tag }}
                                            </button>
                                        @endforeach
                                        <span class="flex items-center gap-1 text-[#2E3D1F]/60 font-medium pl-1">
                                            <i class="fa-regular fa-eye text-[#7BA68D]"></i>
                                            <span>{{ number_format($thread['views_count'], 0, ',', '.') }}</span>
                                        </span>
                                    </div>
                                </div>

                            </div>

                            <!-- ==========================================
                                 KOLOM KOMENTAR & BALASAN BERSARANG (DI BAWAH DISKUSI)
                                 ========================================== -->
                            <div class="bg-[#FAF6EB]/80 border-t border-[#7BA68D]/30 px-5 sm:px-6 py-4 space-y-4">

                                <!-- Form Tambah Komentar Utama -->
                                <form onsubmit="submitCommentForm(event, {{ $thread['id'] }}, null)" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                                    @csrf
                                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-1">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-full {{ auth()->check() ? 'bg-[#172B4D] text-[#F4E6C1]' : 'bg-[#7BA68D] text-white' }} text-xs font-bold flex items-center justify-center shrink-0">
                                                @auth
                                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                                @else
                                                    P
                                                @endauth
                                            </div>
                                            @guest
                                                <input
                                                    type="text"
                                                    name="guest_nama"
                                                    required
                                                    maxlength="100"
                                                    placeholder="Nama Anda *"
                                                    class="guest-name-sync w-full sm:w-40 px-3 py-2 rounded-xl border border-[#7BA68D]/50 bg-white text-xs sm:text-sm text-[#2E3D1F] placeholder-[#2E3D1F]/45 focus:outline-hidden focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D]"
                                                >
                                            @endguest
                                        </div>
                                        <input
                                            type="text"
                                            id="comment-input-{{ $thread['id'] }}"
                                            name="body"
                                            required
                                            placeholder="Tulis komentar atau jawaban Anda di sini..."
                                            class="flex-1 px-3.5 py-2 rounded-xl border border-[#7BA68D]/50 bg-white text-xs sm:text-sm text-[#2E3D1F] placeholder-[#2E3D1F]/40 focus:outline-hidden focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D]"
                                        >
                                    </div>
                                    <button
                                        type="submit"
                                        class="px-4 py-2 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-xs font-bold shadow-2xs transition active:scale-95 shrink-0"
                                    >
                                        <i class="fa-solid fa-paper-plane mr-1 text-[#F28C28]"></i> Kirim Komentar
                                    </button>
                                </form>

                                <!-- Daftar Komentar & Balasan -->
                                <div id="comments-list-{{ $thread['id'] }}" class="space-y-3">
                                    @forelse($thread['comments'] ?? [] as $comment)
                                        @include('pages.partials.komunitas-comment', ['comment' => $comment, 'threadId' => $thread['id'], 'depth' => 0])
                                    @empty
                                        <p id="no-comment-msg-{{ $thread['id'] }}" class="text-xs text-[#2E3D1F]/60 italic">
                                            Belum ada komentar. Jadilah yang pertama menjawab atau menanggapi diskusi ini.
                                        </p>
                                    @endforelse
                                </div>

                            </div>
                        </article>
                    @empty
                        <div class="text-center py-12 px-4 bg-[#FFFDF7] rounded-2xl border border-dashed border-[#7BA68D]/60 shadow-2xs">
                            <div class="w-16 h-16 mx-auto bg-[#F4E6C1] rounded-2xl flex items-center justify-center text-[#172B4D] mb-4 text-2xl">
                                <i class="fa-regular fa-comments"></i>
                            </div>
                            <h3 class="text-lg font-bold text-[#172B4D]">Belum Ada Diskusi</h3>
                            <p class="text-sm text-[#2E3D1F]/70 max-w-md mx-auto mt-1 mb-6">
                                Belum ada topik diskusi saat ini. Klik tombol "Buat Diskusi Baru" untuk memulai diskusi pertama!
                            </p>
                        </div>
                    @endforelse
                </div>

                <!-- Empty State (Filter) -->
                <div id="threads-empty-state" class="hidden text-center py-12 px-4 bg-[#FFFDF7] rounded-2xl border border-dashed border-[#7BA68D]/60 shadow-2xs">
                    <div class="w-16 h-16 mx-auto bg-[#F4E6C1] rounded-2xl flex items-center justify-center text-[#172B4D] mb-4 text-2xl">
                        <i class="fa-regular fa-comments"></i>
                    </div>
                    <h3 class="text-lg font-bold text-[#172B4D]">Tidak ada diskusi yang cocok</h3>
                    <p class="text-sm text-[#2E3D1F]/70 max-w-md mx-auto mt-1 mb-6">
                        Belum ada topik diskusi dengan kriteria filter atau tag yang Anda pilih.
                    </p>
                    <button
                        type="button"
                        onclick="resetFilterTag()"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#172B4D] hover:bg-[#0F1E38] text-white font-bold text-xs sm:text-sm rounded-xl shadow-md transition active:scale-95"
                    >
                        <i class="fa-solid fa-arrow-rotate-left text-[#F28C28]"></i>
                        <span>Tampilkan Semua Diskusi</span>
                    </button>
                </div>

            </section>


            <!-- ==========================================
                 4. SIDEBAR KANAN: TOP KONTRIBUTOR DINAMIS
                 ========================================== -->
            <aside class="col-span-12 lg:col-span-3 space-y-6 lg:sticky lg:top-36 self-start" aria-label="Sidebar Komunitas">

                <!-- Card 1: Top Kontributor (Paling Banyak Diskusi + Komentar) -->
                <div
                    class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 shadow-xs p-5 space-y-4"
                    data-scrollcraft="fade-up"
                    data-sc="fade-up"
                    data-sc-delay="150"
                >
                    <div class="flex items-center justify-between pb-3 border-b border-[#7BA68D]/25">
                        <h3 class="text-sm font-bold text-[#172B4D] flex items-center gap-2">
                            <i class="fa-solid fa-trophy text-[#F28C28] text-base"></i>
                            <span>Top Kontributor</span>
                        </h3>
                        <span class="text-[11px] font-semibold text-[#2E3D1F]/65">Aktif Forum</span>
                    </div>

                    <p class="text-[11px] text-[#2E3D1F]/70 leading-snug">
                        Peringkat dihitung dari total diskusi dibuat dan komentar/jawaban yang diberikan.
                    </p>

                    <div class="space-y-3">
                        @forelse($topContributors as $contributor)
                            @php
                                $isFirst = ($contributor['rank'] === 1);
                                $medal = match($contributor['rank']) {
                                    1 => '🥇',
                                    2 => '🥈',
                                    3 => '🥉',
                                    default => '#' . $contributor['rank']
                                };
                            @endphp
                            <div class="flex items-center justify-between gap-2.5 p-2 rounded-xl transition {{ $isFirst ? 'bg-[#F4E6C1]/70 border border-[#F28C28]/45' : 'hover:bg-[#FAF6EB]' }}">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="text-sm font-bold {{ $isFirst ? 'text-[#172B4D]' : 'text-[#2E3D1F]/55 w-5 text-center' }}">
                                        {{ $medal }}
                                    </span>
                                    <img
                                        src="{{ $contributor['avatar'] }}"
                                        alt="{{ $contributor['name'] }}"
                                        class="w-8 h-8 rounded-full object-cover border border-[#7BA68D]/40 shrink-0"
                                        loading="lazy"
                                        onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($contributor['name']) }}&background=172B4D&color=F4E6C1';"
                                    >
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-[#172B4D] truncate">{{ $contributor['name'] }}</p>
                                        <p class="text-[10px] text-[#2E3D1F]/70 truncate">
                                            {{ $contributor['threads_count'] }} Diskusi • {{ $contributor['comments_count'] }} Komentar
                                        </p>
                                    </div>
                                </div>
                                <span class="text-xs font-black text-[#172B4D] shrink-0">
                                    {{ number_format($contributor['points'], 0, ',', '.') }} <span class="text-[10px] font-semibold text-[#F28C28]">pts</span>
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-[#2E3D1F]/60 italic text-center py-3">
                                Belum ada kontributor aktif. Mulai diskusi atau komentar untuk masuk peringkat!
                            </p>
                        @endforelse
                    </div>
                </div>

                <!-- Card 2: Kategori Populer -->
                @if(count($popularTags) > 0)
                    <div
                        class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 shadow-xs p-5 space-y-4"
                        data-scrollcraft="fade-up"
                        data-sc="fade-up"
                        data-sc-delay="250"
                    >
                        <div class="flex items-center justify-between pb-3 border-b border-[#7BA68D]/25">
                            <h3 class="text-sm font-bold text-[#172B4D] flex items-center gap-2">
                                <i class="fa-solid fa-tags text-[#F28C28] text-sm"></i>
                                <span>Kategori Populer</span>
                            </h3>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            @foreach($popularTags as $ptag)
                                <button
                                    type="button"
                                    onclick="filterByTag('{{ $ptag['name'] }}')"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#FAF6EB] hover:bg-[#F4E6C1] border border-[#7BA68D]/40 hover:border-[#172B4D]/50 text-[#2E3D1F] hover:text-[#172B4D] text-xs font-medium transition cursor-pointer"
                                >
                                    <span>#{{ $ptag['name'] }}</span>
                                    <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-[#F4E6C1] text-[#172B4D] font-semibold">{{ $ptag['count'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Card 3: Etika Berdiskusi -->
                <div
                    class="bg-[#FFFDF7] rounded-2xl border border-[#7BA68D]/40 shadow-xs p-5 space-y-3"
                    data-scrollcraft="fade-up"
                    data-sc="fade-up"
                    data-sc-delay="350"
                >
                    <h3 class="text-sm font-bold text-[#172B4D] flex items-center gap-2 pb-2 border-b border-[#7BA68D]/25">
                        <i class="fa-solid fa-shield-halved text-[#7BA68D] text-sm"></i>
                        <span>Etika Berdiskusi</span>
                    </h3>

                    <ul class="space-y-2.5 text-xs text-[#2E3D1F]/80 leading-relaxed">
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-circle-check text-[#7BA68D] mt-0.5 shrink-0"></i>
                            <span>Gunakan bahasa sopan dan hargai sesama civitas laboratorium.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-circle-check text-[#7BA68D] mt-0.5 shrink-0"></i>
                            <span>Sertakan gambar atau detail masalah yang jelas agar mudah dibantu.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-circle-check text-[#7BA68D] mt-0.5 shrink-0"></i>
                            <span>Aktif menjawab dan berdiskusi di kolom komentar akan meningkatkan peringkat Top Kontributor Anda.</span>
                        </li>
                    </ul>
                </div>

            </aside>

        </div>
    </div>


    <!-- ==========================================
         5. MODAL BUAT TOPIK DISKUSI BARU (DENGAN GAMBAR OPSIONAL)
         ========================================== -->
    <div
        id="new-thread-modal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0F1E38]/75 backdrop-blur-sm transition-opacity duration-300 opacity-0 pointer-events-none"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modal-thread-title"
    >
        <div class="absolute inset-0" onclick="closeNewThreadModal()"></div>

        <div class="relative bg-[#FFFDF7] rounded-2xl max-w-xl w-full shadow-2xl border border-[#7BA68D]/40 overflow-hidden transform scale-95 transition-all duration-300 z-10 max-h-[90vh] flex flex-col">

            <!-- Modal Header -->
            <div class="bg-[#172B4D] px-6 py-5 text-white flex items-center justify-between border-b border-[#7BA68D]/30">
                <div>
                    <span class="text-xs font-semibold text-[#F4E6C1] uppercase tracking-wider block">Forum Diskusi Lab SI</span>
                    <h3 id="modal-thread-title" class="text-lg font-bold">Ajukan Diskusi Baru</h3>
                </div>
                <button
                    type="button"
                    onclick="closeNewThreadModal()"
                    class="text-[#F4E6C1]/80 hover:text-white p-2 rounded-xl hover:bg-white/10 transition focus:outline-hidden focus:ring-2 focus:ring-white"
                    aria-label="Tutup modal pembuatan topik"
                >
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Body Form -->
            <div class="p-6 overflow-y-auto space-y-4">
                <form id="new-thread-form" method="POST" action="{{ route('komunitas.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    @guest
                        <div>
                            <label for="thread-guest-name-input" class="block text-xs font-bold text-[#172B4D] uppercase tracking-wider mb-1.5">
                                Nama Pengunjung <span class="text-rose-600">*</span>
                            </label>
                            <input
                                type="text"
                                id="thread-guest-name-input"
                                name="guest_nama"
                                required
                                maxlength="100"
                                placeholder="Masukkan nama Anda (akan diberi badge Pengunjung)"
                                class="guest-name-sync w-full px-4 py-2.5 text-sm rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] placeholder-[#2E3D1F]/40 focus:outline-hidden focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D] transition"
                            >
                        </div>
                    @endguest

                    <!-- Judul Diskusi -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="thread-title-input" class="block text-xs font-bold text-[#172B4D] uppercase tracking-wider">
                                Judul Diskusi <span class="text-rose-600">*</span>
                            </label>
                            <span id="thread-title-counter" class="text-[11px] font-medium text-[#2E3D1F]/50">0/150</span>
                        </div>
                        <input
                            type="text"
                            id="thread-title-input"
                            name="judul"
                            required
                            maxlength="150"
                            placeholder="Contoh: Cara mengatasi error koneksi PostgreSQL di Laravel 11"
                            class="w-full px-4 py-2.5 text-sm rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] placeholder-[#2E3D1F]/40 focus:outline-hidden focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D] transition"
                        >
                        <p id="title-error" class="hidden text-xs text-rose-600 mt-1 font-medium">
                            Judul diskusi minimal 5 karakter.
                        </p>
                    </div>

                    <!-- Kategori Utama -->
                    <div>
                        <label for="thread-category-input" class="block text-xs font-bold text-[#172B4D] uppercase tracking-wider mb-1.5">
                            Kategori Utama <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="thread-category-input"
                                name="kategori"
                                class="w-full py-2.5 pl-4 pr-10 bg-white text-[#2E3D1F] text-sm rounded-xl border border-[#7BA68D]/50 focus:outline-hidden focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D] appearance-none cursor-pointer"
                            >
                                <option value="Web Development">Web Development</option>
                                <option value="Laravel">Laravel</option>
                                <option value="Python">Python</option>
                                <option value="Database">Database &amp; SQL</option>
                                <option value="Jaringan">Jaringan Komputer</option>
                                <option value="Lainnya">Lainnya / Teori Riset</option>
                            </select>
                            <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-[#172B4D]">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </span>
                        </div>
                    </div>

                    <!-- Isi Diskusi -->
                    <div>
                        <label for="thread-body-input" class="block text-xs font-bold text-[#172B4D] uppercase tracking-wider mb-1.5">
                            Detail Diskusi / Pertanyaan <span class="text-rose-600">*</span>
                        </label>
                        <textarea
                            id="thread-body-input"
                            name="body"
                            rows="4"
                            required
                            placeholder="Jelaskan topik diskusi, kendala, atau pertanyaan Anda secara jelas..."
                            class="w-full px-4 py-2.5 text-sm rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] placeholder-[#2E3D1F]/40 focus:outline-hidden focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D] transition leading-relaxed font-sans"
                        ></textarea>
                        <p id="body-error" class="hidden text-xs text-rose-600 mt-1 font-medium">
                            Isi diskusi wajib diisi minimal 3 karakter.
                        </p>
                    </div>

                    <!-- Unggah Gambar (Opsional) -->
                    <div>
                        <label for="thread-image-input" class="block text-xs font-bold text-[#172B4D] uppercase tracking-wider mb-1.5">
                            Gambar Pendukung <span class="text-[#2E3D1F]/50 font-normal normal-case">(Opsional, JPG/PNG/WEBP maks 3MB)</span>
                        </label>
                        <input
                            type="file"
                            id="thread-image-input"
                            name="gambar"
                            accept=".jpg,.jpeg,.png,.webp"
                            onchange="previewThreadImage(this)"
                            class="w-full px-3.5 py-2 rounded-xl border border-[#7BA68D]/50 bg-white text-xs text-[#2E3D1F] file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#F4E6C1] file:text-[#172B4D] hover:file:bg-[#F28C28]/20 transition"
                        >
                        <div id="thread-image-preview-wrap" class="hidden mt-3 relative rounded-xl overflow-hidden border border-[#7BA68D]/40 bg-[#FAF6EB] p-2">
                            <img id="thread-image-preview" src="" alt="Preview" class="max-h-48 rounded-lg mx-auto object-contain">
                            <button type="button" onclick="clearThreadImage()" class="mt-2 text-xs text-rose-600 font-bold hover:underline">
                                Hapus Gambar
                            </button>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#7BA68D]/30">
                        <button
                            type="button"
                            onclick="closeNewThreadModal()"
                            class="px-5 py-2.5 rounded-xl border border-[#7BA68D]/50 text-[#2E3D1F] hover:bg-[#F4E6C1]/40 font-semibold text-xs sm:text-sm transition"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            id="btn-submit-thread"
                            class="px-6 py-2.5 rounded-xl bg-[#F28C28] hover:bg-[#dc7a19] text-white font-bold text-xs sm:text-sm shadow-md shadow-[#F28C28]/20 hover:shadow-lg transition active:scale-95 flex items-center gap-2"
                        >
                            <i id="submit-thread-icon" class="fa-solid fa-paper-plane text-xs"></i>
                            <i id="submit-thread-spinner" class="fa-solid fa-circle-notch fa-spin text-xs hidden"></i>
                            <span id="submit-thread-text">Terbitkan Diskusi</span>
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>


    <!-- ==========================================
         6. TOAST NOTIFIKASI
         ========================================== -->
    <div
        id="community-toast"
        class="fixed bottom-6 right-6 z-50 max-w-md w-full bg-[#172B4D] text-white p-4 rounded-2xl shadow-2xl border border-[#7BA68D]/40 flex items-start gap-3.5 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none"
        role="alert"
        aria-live="assertive"
    >
        <div class="w-9 h-9 rounded-xl bg-[#7BA68D]/20 text-[#7BA68D] border border-[#7BA68D]/40 flex items-center justify-center shrink-0">
            <i class="fa-solid fa-circle-check text-lg"></i>
        </div>
        <div class="flex-1 min-w-0">
            <h5 class="text-sm font-bold text-white">Berhasil!</h5>
            <p id="community-toast-msg" class="text-xs text-[#F4E6C1]/90 mt-0.5 leading-relaxed">
                Aksi Anda telah berhasil disimpan.
            </p>
        </div>
        <button
            type="button"
            onclick="dismissToast()"
            class="text-[#F4E6C1]/70 hover:text-white p-1 rounded-lg transition"
            aria-label="Tutup notifikasi"
        >
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>
    </div>

</main>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/scrollcraft@1.0.1/dist/scrollcraft.min.js" onerror="this.onerror=null; window.scrollCraftScriptFailed=true;"></script>

<script>
(function () {
    'use strict';

    let activeTab = 'latest';
    let activeTag = null;
    let modalTriggerBtn = null;
    let toastTimeout = null;
    const isGuestVisitor = {{ auth()->guest() ? 'true' : 'false' }};
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

    function syncGuestNameInputs(val) {
        if (!val) return;
        localStorage.setItem('komunitas_guest_nama', val);
        document.querySelectorAll('.guest-name-sync').forEach(el => {
            if (el !== document.activeElement && !el.value) {
                el.value = val;
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initCharacterCounter();
        initScrollCraft();

        if (isGuestVisitor) {
            const savedGuestName = localStorage.getItem('komunitas_guest_nama') || '';
            if (savedGuestName) {
                document.querySelectorAll('.guest-name-sync').forEach(el => { el.value = savedGuestName; });
            }
            document.addEventListener('input', function (e) {
                if (e.target && e.target.classList && e.target.classList.contains('guest-name-sync')) {
                    syncGuestNameInputs(e.target.value);
                }
            });
        }

        const threadForm = document.getElementById('new-thread-form');
        if (threadForm) {
            threadForm.addEventListener('submit', submitNewThread);
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' || e.key === 'Esc') {
                const modal = document.getElementById('new-thread-modal');
                if (modal && !modal.classList.contains('pointer-events-none')) {
                    closeNewThreadModal();
                }
            }
        });
    });

    // ---- 1. LIKE DISKUSSI ----
    async function toggleLike(button, threadId) {
        if (!button || button.dataset.loading === 'true') return;
        button.dataset.loading = 'true';

        try {
            const res = await fetch(`/komunitas/thread/${threadId}/vote`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ type: 'up' }),
            });
            const data = await res.json();

            const iconEl = button.querySelector('i');
            const countEl = button.querySelector('.like-count');
            const liked = Boolean(data.is_liked);

            button.setAttribute('aria-pressed', liked ? 'true' : 'false');
            if (liked) {
                button.className = 'like-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-bold transition active:scale-95 cursor-pointer bg-[#F28C28] text-white border-[#F28C28]';
                if (iconEl) iconEl.className = 'fa-solid fa-heart';
                if (countEl) countEl.className = 'like-count ml-0.5 px-1.5 py-0.2 rounded-full text-[10px] bg-white/25 text-white';
            } else {
                button.className = 'like-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-bold transition active:scale-95 cursor-pointer bg-[#F4E6C1]/60 hover:bg-[#F4E6C1] text-[#172B4D] border-[#7BA68D]/40';
                if (iconEl) iconEl.className = 'fa-regular fa-heart';
                if (countEl) countEl.className = 'like-count ml-0.5 px-1.5 py-0.2 rounded-full text-[10px] bg-[#172B4D] text-white';
            }

            if (countEl && data.likes_count !== undefined) {
                countEl.textContent = data.likes_count;
            }
        } catch (err) {
            console.error('Like error:', err);
        } finally {
            delete button.dataset.loading;
        }
    }

    // ---- 2. KOMENTAR & BALASAN BERSARANG ----
    function focusCommentInput(threadId) {
        const input = document.getElementById(`comment-input-${threadId}`);
        if (input) {
            input.focus();
            input.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    function toggleReplyBox(commentId) {
        const form = document.getElementById(`reply-form-${commentId}`);
        if (!form) return;
        form.classList.toggle('hidden');
        if (!form.classList.contains('hidden')) {
            const input = form.querySelector('input[name="body"]');
            if (input) input.focus();
        }
    }

    async function submitCommentForm(event, threadId, parentId) {
        event.preventDefault();
        const form = event.target;
        const input = form.querySelector('input[name="body"]');
        const guestInput = form.querySelector('input[name="guest_nama"]');
        const submitBtn = form.querySelector('button[type="submit"]');
        const bodyVal = (input?.value || '').trim();
        const guestNama = (guestInput?.value || localStorage.getItem('komunitas_guest_nama') || '').trim();
        if (!bodyVal) return;

        if (isGuestVisitor && guestNama.length < 2) {
            showToast('Silakan isi nama Anda terlebih dahulu sebelum mengirim komentar.');
            if (guestInput) guestInput.focus();
            return;
        }
        if (isGuestVisitor && guestNama) {
            syncGuestNameInputs(guestNama);
        }

        if (submitBtn) submitBtn.disabled = true;

        try {
            const res = await fetch(`/komunitas/thread/${threadId}/comment`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    guest_nama: isGuestVisitor ? guestNama : null,
                    body: bodyVal,
                    parent_id: parentId || null,
                }),
            });

            const data = await res.json();
            if (!res.ok || data.status !== 'success') {
                showToast(data.message || 'Gagal mengirim komentar.');
                return;
            }

            const c = data.comment;
            const isReply = Boolean(parentId);
            const html = buildCommentHtml(c, threadId, isReply);

            if (parentId) {
                const repliesContainer = document.getElementById(`replies-container-${parentId}`);
                if (repliesContainer) {
                    repliesContainer.insertAdjacentHTML('beforeend', html);
                }
                form.classList.add('hidden');
            } else {
                const noMsg = document.getElementById(`no-comment-msg-${threadId}`);
                if (noMsg) noMsg.remove();
                const list = document.getElementById(`comments-list-${threadId}`);
                if (list) {
                    list.insertAdjacentHTML('beforeend', html);
                }
            }

            if (input) input.value = '';

            // Update counter komentar pada thread & header
            const threadCountEl = document.getElementById(`comment-count-${threadId}`);
            if (threadCountEl && data.comments_count !== undefined) {
                threadCountEl.textContent = data.comments_count;
            }
            const statComments = document.getElementById('stat-comments-count');
            if (statComments) {
                statComments.textContent = parseInt(statComments.textContent || '0', 10) + 1;
            }

            showToast(parentId ? 'Balasan komentar Anda berhasil dikirim.' : 'Komentar Anda berhasil dikirim.');
        } catch (err) {
            console.error('Submit comment error:', err);
            showToast('Terjadi kesalahan jaringan saat mengirim komentar.');
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    }

    function buildCommentHtml(c, threadId, isReply) {
        const indent = isReply ? 'ml-4 sm:ml-6 pl-3 sm:pl-4 border-l-2 border-[#7BA68D]/40' : '';
        const usernameBadge = c.author_username ? `<span class="text-[#2E3D1F]/60 font-medium">@${escapeHTML(c.author_username)}</span>` : '';
        const roleBadgeClass = c.author_role === 'Pengunjung'
            ? 'bg-[#7BA68D]/20 text-[#2E3D1F] border-[#7BA68D]/50'
            : 'bg-[#F4E6C1] text-[#172B4D] border-[#7BA68D]/35';
        const guestReplyInput = isGuestVisitor
            ? `<input type="text" name="guest_nama" required maxlength="100" value="${escapeHTML(localStorage.getItem('komunitas_guest_nama') || '')}" placeholder="Nama Anda *" class="guest-name-sync w-32 px-2.5 py-1.5 rounded-lg border border-[#7BA68D]/50 bg-white text-xs text-[#2E3D1F]">`
            : '';
        return `
            <div class="comment-item ${indent}" id="comment-node-${c.id}" data-comment-id="${c.id}">
                <div class="bg-[#FAF6EB] rounded-xl p-3 border border-[#7BA68D]/30">
                    <div class="flex items-start gap-2.5">
                        <img src="${c.author_avatar}" alt="${escapeHTML(c.author_nama)}"
                             class="w-7 h-7 rounded-full object-cover border border-[#7BA68D]/40 shrink-0 mt-0.5">
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                                <span class="font-bold text-[#172B4D]">${escapeHTML(c.author_nama)}</span>
                                ${usernameBadge}
                                <span class="px-1.5 py-0.2 rounded border ${roleBadgeClass} text-[9px] font-bold">
                                    ${escapeHTML(c.author_role)}
                                </span>
                                <span class="text-[#7BA68D]">•</span>
                                <span class="text-[#2E3D1F]/60">${escapeHTML(c.time_relative)}</span>
                            </div>
                            <p class="text-xs text-[#2E3D1F]/90 mt-1 leading-relaxed whitespace-pre-line">${escapeHTML(c.body)}</p>
                            <div class="mt-2 flex items-center gap-3">
                                <button type="button" onclick="toggleReplyBox(${c.id})"
                                        class="inline-flex items-center gap-1 text-[11px] font-bold text-[#172B4D] hover:text-[#F28C28] transition cursor-pointer">
                                    <i class="fa-solid fa-reply text-[10px]"></i>
                                    <span>Balas</span>
                                </button>
                            </div>
                            <form id="reply-form-${c.id}" onsubmit="submitCommentForm(event, ${threadId}, ${c.id})" class="hidden mt-2.5 flex flex-wrap sm:flex-nowrap items-center gap-2">
                                ${guestReplyInput}
                                <input type="text" name="body" required placeholder="Balas komentar ${escapeHTML(c.author_nama)}..."
                                       class="flex-1 px-3 py-1.5 rounded-lg border border-[#7BA68D]/50 bg-white text-xs text-[#2E3D1F] placeholder-[#2E3D1F]/40 focus:outline-hidden focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D]">
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#F28C28] hover:bg-[#dc7a19] text-white text-[11px] font-bold transition shrink-0">Kirim</button>
                                <button type="button" onclick="toggleReplyBox(${c.id})" class="px-2 py-1.5 rounded-lg text-[11px] text-[#2E3D1F]/60 hover:text-[#172B4D]">Batal</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div id="replies-container-${c.id}" class="mt-2 space-y-2"></div>
            </div>
        `;
    }

    // ---- 3. TAB & FILTER TAG ----
    function switchThreadTab(tabName) {
        activeTab = tabName;

        const tabs = {
            'latest': document.getElementById('tab-btn-latest'),
            'popular': document.getElementById('tab-btn-popular'),
            'unsolved': document.getElementById('tab-btn-unsolved'),
        };

        const activeClass = 'flex-1 sm:flex-none px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-all duration-200 bg-[#172B4D] text-white shadow-xs focus:outline-hidden focus:ring-2 focus:ring-[#172B4D]';
        const inactiveClass = 'flex-1 sm:flex-none px-4 py-2 rounded-lg text-xs sm:text-sm font-medium transition-all duration-200 text-[#2E3D1F] hover:text-[#172B4D] hover:bg-[#FFFDF7] focus:outline-hidden focus:ring-2 focus:ring-[#172B4D]';

        Object.keys(tabs).forEach(key => {
            const btn = tabs[key];
            if (!btn) return;
            if (key === tabName) {
                btn.className = activeClass;
                btn.setAttribute('aria-selected', 'true');
            } else {
                btn.className = inactiveClass;
                btn.setAttribute('aria-selected', 'false');
            }
        });

        applyThreadFiltersAndSort();
    }

    function filterByTag(tagName) {
        const cleanTag = tagName.replace(/^#/, '');
        activeTag = cleanTag;

        const chip = document.getElementById('active-tag-chip');
        const chipName = document.getElementById('active-tag-name');
        if (chip && chipName) {
            chipName.textContent = `#${cleanTag}`;
            chip.classList.remove('hidden');
            chip.classList.add('inline-flex');
        }

        applyThreadFiltersAndSort();
    }

    function resetFilterTag() {
        activeTag = null;
        const chip = document.getElementById('active-tag-chip');
        if (chip) {
            chip.classList.add('hidden');
            chip.classList.remove('inline-flex');
        }
        applyThreadFiltersAndSort();
    }

    function applyThreadFiltersAndSort() {
        const container = document.getElementById('threads-container');
        if (!container) return;

        const cards = Array.from(container.querySelectorAll('.thread-card'));
        let visibleCount = 0;

        cards.forEach(card => {
            const isSolved = (card.getAttribute('data-solved') === 'true');
            const cardTags = (card.getAttribute('data-tags') || '').toLowerCase().split(',').map(s => s.trim());
            const cardCategory = (card.getAttribute('data-category') || '').toLowerCase();

            let matchTab = true;
            if (activeTab === 'unsolved') {
                matchTab = !isSolved;
            }

            let matchTag = true;
            if (activeTag) {
                const target = activeTag.toLowerCase();
                matchTag = cardTags.includes(target) || cardCategory === target;
            }

            if (matchTab && matchTag) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        cards.sort((a, b) => {
            if (activeTab === 'popular') {
                const scoreA = parseInt(a.getAttribute('data-score') || '0', 10);
                const viewsA = parseInt(a.getAttribute('data-views') || '0', 10);
                const scoreB = parseInt(b.getAttribute('data-score') || '0', 10);
                const viewsB = parseInt(b.getAttribute('data-views') || '0', 10);
                return (scoreB * 2 + viewsB) - (scoreA * 2 + viewsA);
            }
            const timeA = parseInt(a.getAttribute('data-timestamp') || '0', 10);
            const timeB = parseInt(b.getAttribute('data-timestamp') || '0', 10);
            return timeB - timeA;
        });

        cards.forEach(card => container.appendChild(card));

        const emptyState = document.getElementById('threads-empty-state');
        if (emptyState && cards.length > 0) {
            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }
    }

    // ---- 4. SALIN KODE ----
    function copyCode(button) {
        if (!button) return;
        const codeBlock = button.closest('.code-snippet-box')?.querySelector('code');
        if (!codeBlock) return;

        const textToCopy = codeBlock.innerText;
        const labelEl = button.querySelector('.copy-label');
        const iconEl = button.querySelector('i');

        function showSuccess() {
            if (labelEl) labelEl.textContent = 'Tersalin!';
            if (iconEl) iconEl.className = 'fa-solid fa-check text-[#7BA68D]';
            setTimeout(() => {
                if (labelEl) labelEl.textContent = 'Salin';
                if (iconEl) iconEl.className = 'fa-regular fa-copy';
            }, 2000);
        }

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(textToCopy).then(showSuccess).catch(() => {});
        }
    }

    // ---- 5. MODAL BUAT DISKUSI + PREVIEW GAMBAR ----
    function initCharacterCounter() {
        const titleInput = document.getElementById('thread-title-input');
        const counterEl = document.getElementById('thread-title-counter');
        if (titleInput && counterEl) {
            titleInput.addEventListener('input', function () {
                const len = this.value.length;
                counterEl.textContent = `${len}/150`;
                counterEl.className = len >= 135 ? 'text-[11px] font-bold text-[#F28C28]' : 'text-[11px] font-medium text-[#2E3D1F]/50';
            });
        }
    }

    function previewThreadImage(input) {
        const wrap = document.getElementById('thread-image-preview-wrap');
        const img = document.getElementById('thread-image-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                wrap.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            clearThreadImage();
        }
    }

    function clearThreadImage() {
        const input = document.getElementById('thread-image-input');
        const wrap = document.getElementById('thread-image-preview-wrap');
        const img = document.getElementById('thread-image-preview');
        if (input) input.value = '';
        if (img) img.src = '';
        if (wrap) wrap.classList.add('hidden');
    }

    function openNewThreadModal(triggerBtn) {
        modalTriggerBtn = triggerBtn || document.activeElement;
        const modal = document.getElementById('new-thread-modal');
        if (!modal) return;

        const form = document.getElementById('new-thread-form');
        if (form) form.reset();
        if (isGuestVisitor) {
            const guestNameField = document.getElementById('thread-guest-name-input');
            const saved = localStorage.getItem('komunitas_guest_nama') || '';
            if (guestNameField && saved) guestNameField.value = saved;
        }
        clearThreadImage();

        const counterEl = document.getElementById('thread-title-counter');
        if (counterEl) counterEl.textContent = '0/150';

        document.getElementById('title-error')?.classList.add('hidden');
        document.getElementById('body-error')?.classList.add('hidden');

        modal.classList.remove('opacity-0', 'pointer-events-none');
        modal.classList.add('opacity-100', 'pointer-events-auto');

        const panel = modal.querySelector('.relative');
        if (panel) {
            panel.classList.remove('scale-95');
            panel.classList.add('scale-100');
        }
        document.body.classList.add('overflow-hidden');

        setTimeout(() => {
            document.getElementById('thread-title-input')?.focus();
        }, 150);
    }

    function closeNewThreadModal() {
        const modal = document.getElementById('new-thread-modal');
        if (!modal) return;

        const panel = modal.querySelector('.relative');
        if (panel) {
            panel.classList.remove('scale-100');
            panel.classList.add('scale-95');
        }

        modal.classList.remove('opacity-100', 'pointer-events-auto');
        modal.classList.add('opacity-0', 'pointer-events-none');
        document.body.classList.remove('overflow-hidden');

        if (modalTriggerBtn && typeof modalTriggerBtn.focus === 'function') {
            modalTriggerBtn.focus();
        }
    }

    function submitNewThread(e) {
        const titleInput = document.getElementById('thread-title-input');
        const titleError = document.getElementById('title-error');
        const bodyInput = document.getElementById('thread-body-input');
        const bodyError = document.getElementById('body-error');

        const titleVal = (titleInput?.value || '').trim();
        const bodyVal = (bodyInput?.value || '').trim();

        let isValid = true;
        if (titleVal.length < 5) {
            isValid = false;
            titleError?.classList.remove('hidden');
            titleInput?.focus();
        } else {
            titleError?.classList.add('hidden');
        }

        if (bodyVal.length < 3) {
            isValid = false;
            bodyError?.classList.remove('hidden');
        } else {
            bodyError?.classList.add('hidden');
        }

        if (!isValid) {
            e.preventDefault();
            return;
        }

        const submitBtn = document.getElementById('btn-submit-thread');
        const submitIcon = document.getElementById('submit-thread-icon');
        const submitSpinner = document.getElementById('submit-thread-spinner');
        const submitText = document.getElementById('submit-thread-text');

        if (submitBtn) submitBtn.disabled = true;
        if (submitIcon) submitIcon.classList.add('hidden');
        if (submitSpinner) submitSpinner.classList.remove('hidden');
        if (submitText) submitText.textContent = 'Menerbitkan...';
    }

    function escapeHTML(str) {
        return String(str ?? '').replace(/[&<>'"]/g, tag => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            "'": '&#39;',
            '"': '&quot;',
        }[tag] || tag));
    }

    // ---- 6. TOAST & ANIMASI ----
    function showToast(message) {
        const toast = document.getElementById('community-toast');
        const msgEl = document.getElementById('community-toast-msg');
        if (!toast) return;
        if (msgEl) msgEl.textContent = message;

        toast.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
        toast.classList.add('translate-y-0', 'opacity-100', 'pointer-events-auto');

        if (toastTimeout) clearTimeout(toastTimeout);
        toastTimeout = setTimeout(() => { dismissToast(); }, 4500);
    }

    function dismissToast() {
        const toast = document.getElementById('community-toast');
        if (!toast) return;
        toast.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
        toast.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
    }

    function initScrollCraft() {
        const isReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const targets = document.querySelectorAll('[data-scrollcraft], [data-sc]');
        if (isReducedMotion) {
            targets.forEach(el => {
                el.classList.add('sc-visible');
                el.style.opacity = '1';
                el.style.transform = 'none';
            });
            return;
        }
        if (typeof window.ScrollCraft !== 'undefined' && !window.scrollCraftScriptFailed) {
            try {
                window.ScrollCraft.init({ offset: 60, duration: 650, easing: 'cubic-bezier(0.16, 1, 0.3, 1)' });
                return;
            } catch (err) {}
        }
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const delay = parseInt(entry.target.getAttribute('data-sc-delay') || '0', 10);
                        setTimeout(() => {
                            entry.target.classList.add('sc-visible');
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'none';
                        }, delay);
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
            targets.forEach(t => observer.observe(t));
        } else {
            targets.forEach(el => {
                el.classList.add('sc-visible');
                el.style.opacity = '1';
                el.style.transform = 'none';
            });
        }
    }

    window.toggleLike = toggleLike;
    window.focusCommentInput = focusCommentInput;
    window.toggleReplyBox = toggleReplyBox;
    window.submitCommentForm = submitCommentForm;
    window.switchThreadTab = switchThreadTab;
    window.filterByTag = filterByTag;
    window.resetFilterTag = resetFilterTag;
    window.copyCode = copyCode;
    window.previewThreadImage = previewThreadImage;
    window.clearThreadImage = clearThreadImage;
    window.openNewThreadModal = openNewThreadModal;
    window.closeNewThreadModal = closeNewThreadModal;
    window.dismissToast = dismissToast;
    window.showCommunityToast = showToast;
})();
</script>
@endpush
