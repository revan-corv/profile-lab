    <!-- 1. HEADER & NAVIGASI (Sticky with Dynamic Lab Mega-Dropdown & Role-Based Access) -->
    <header class="sticky top-0 z-40 bg-[#FFFDF7]/95 backdrop-blur-md border-b border-[#7BA68D]/35 transition-all duration-200 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="flex items-center justify-between gap-3 lg:gap-6 h-16 sm:h-17">
                
                <!-- Logo & Brand Identity -->
                <a href="{{ route('home') }}#beranda" class="flex items-center gap-2.5 sm:gap-3 group shrink-0">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center text-[#F4E6C1] font-extrabold text-xs shadow-xs p-0.5 shrink-0 ring-1 ring-[#7BA68D]/40 bg-[#172B4D] overflow-hidden">
                        @if(!empty($activeLab?->logo_path))
                            <img src="{{ str_starts_with($activeLab->logo_path, 'http') ? $activeLab->logo_path : asset('storage/' . $activeLab->logo_path) }}" alt="{{ $activeLab->nama }}" class="w-full h-full rounded-lg object-cover" onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
                            <span class="hidden">{{ $activeLab->kode ?? 'SI' }}</span>
                        @else
                            <img src="{{ asset('logo_si_ai.jpg') }}" alt="Logo SI UTM" class="w-full h-full rounded-lg object-cover" onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
                            <span class="hidden">{{ $activeLab?->kode ?? 'SI' }}</span>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <span class="block text-sm sm:text-base font-extrabold tracking-tight text-[#172B4D] leading-tight whitespace-nowrap">
                            {{ $activeLab?->singkatan ?? 'Laboratorium SI' }}
                        </span>
                        <p class="text-[11px] text-[#2E3D1F]/75 font-normal leading-tight truncate max-w-[155px] xl:max-w-[210px]">
                            {{ $activeLab?->nama ?? 'Sistem Informasi • UTM' }}
                        </p>
                    </div>
                </a>

                <!-- Desktop Navigation Menu (Ganti Lab di kiri, Home di kanannya) -->
                <nav class="hidden md:flex items-center gap-3 lg:gap-5 text-xs lg:text-sm font-medium shrink-0">
                    <!-- Mega-Dropdown 2 Kolom: Laboratorium Dinamis -->
                    @if(isset($activeLabs) && $activeLabs->isNotEmpty())
                        <div class="relative" id="labMegaDropdownWrap">
                            <button
                                type="button"
                                id="labMegaDropdownBtn"
                                onclick="toggleLabMegaDropdown(event)"
                                aria-expanded="false"
                                aria-controls="labMegaDropdownPanel"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 active:bg-slate-200/70 text-slate-800 border border-slate-200 hover:border-slate-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 font-semibold text-xs lg:text-sm transition-all cursor-pointer whitespace-nowrap shadow-2xs"
                            >
                                <span>Laboratorium</span>
                                @if(!empty($activeLab?->kode))
                                    <span class="px-1.5 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200 text-[10px] font-extrabold uppercase tracking-wider">
                                        {{ $activeLab->kode }}
                                    </span>
                                @endif
                                <svg id="labMegaChevron" class="w-3.5 h-3.5 text-slate-500 transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Panel Mega-Dropdown 2 Kolom -->
                            <div
                                id="labMegaDropdownPanel"
                                class="hidden absolute left-0 mt-3 w-[520px] lg:w-[580px] max-w-[90vw] bg-white border border-slate-200 rounded-2xl shadow-xl p-4 z-50"
                            >
                                <div class="flex items-center justify-between gap-2 pb-2.5 mb-3 border-b border-slate-200">
                                    <div>
                                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-800">Pilih Laboratorium</span>
                                        <p class="text-[11px] text-slate-500">Berpindah antar laboratorium akan menyesuaikan fasilitas, layanan, dan aktivitas</p>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-200 text-[10px] font-bold shrink-0">
                                        {{ $activeLabs->count() }} Lab Aktif
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-[65vh] overflow-y-auto pr-1">
                                    @foreach($activeLabs as $labItem)
                                        @php $isCurrentLab = $activeLab && $activeLab->id === $labItem->id; @endphp
                                        <a
                                            href="{{ route('lab.switch', $labItem->slug) }}"
                                            class="group flex items-start gap-3 p-3 rounded-xl border transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 {{ $isCurrentLab ? 'bg-slate-100 text-slate-900 border-slate-300 shadow-2xs' : 'bg-white hover:bg-slate-50 active:bg-slate-100 text-slate-800 border-slate-200 hover:border-slate-300' }}"
                                        >
                                            <span class="w-9 h-9 rounded-xl shrink-0 font-extrabold text-xs flex items-center justify-center transition-colors {{ $isCurrentLab ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-700 group-hover:bg-slate-200 group-hover:text-slate-900' }}">
                                                {{ $labItem->kode }}
                                            </span>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center justify-between gap-1.5">
                                                    <span class="text-xs font-bold truncate">{{ $labItem->singkatan }}</span>
                                                    @if($isCurrentLab)
                                                        <span class="px-1.5 py-0.5 rounded bg-slate-200 text-slate-700 text-[10px] font-bold shrink-0">Aktif</span>
                                                    @endif
                                                </div>
                                                <div class="text-[11px] font-medium truncate {{ $isCurrentLab ? 'text-slate-700' : 'text-slate-600' }}">
                                                    {{ $labItem->nama }}
                                                </div>
                                                @if($labItem->tagline)
                                                    <p class="text-[10px] mt-0.5 line-clamp-1 text-slate-500">
                                                        {{ $labItem->tagline }}
                                                    </p>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-[#F28C28] font-bold' : 'text-[#172B4D] hover:text-[#F28C28]' }} transition-colors whitespace-nowrap">Home</a>
                    <a href="{{ route('fasilitas') }}" class="{{ request()->routeIs('fasilitas') ? 'text-[#F28C28] font-bold' : 'text-[#172B4D] hover:text-[#F28C28]' }} transition-colors whitespace-nowrap">Fasilitas</a>
                    <a href="{{ route('layanan') }}" class="{{ request()->routeIs('layanan') ? 'text-[#F28C28] font-bold' : 'text-[#172B4D] hover:text-[#F28C28]' }} transition-colors whitespace-nowrap">Layanan</a>
                    <a href="{{ route('riset') }}" class="{{ request()->routeIs('riset') ? 'text-[#F28C28] font-bold' : 'text-[#172B4D] hover:text-[#F28C28]' }} transition-colors whitespace-nowrap">Riset</a>
                    <a href="{{ route('aktifitas') }}" class="{{ request()->routeIs('aktifitas') ? 'text-[#F28C28] font-bold' : 'text-[#172B4D] hover:text-[#F28C28]' }} transition-colors whitespace-nowrap">Aktifitas</a>
                    <a href="{{ route('komunitas') }}" class="{{ request()->routeIs('komunitas') ? 'text-[#F28C28] font-bold' : 'text-[#172B4D] hover:text-[#F28C28]' }} transition-colors whitespace-nowrap">Komunitas</a>
                </nav>

                <!-- Action Button: Login Mahasiswa UTM / Pengaturan Akun User -->
                <div class="hidden md:flex items-center gap-2 shrink-0">
                    @auth
                        <div class="flex items-center gap-1.5 lg:gap-2 bg-[#F4E6C1]/70 border border-[#7BA68D]/45 py-1 px-2 rounded-full shadow-2xs">
                            @if(auth()->user()->avatar)
                                <img src="{{ str_starts_with(auth()->user()->avatar, 'http') ? auth()->user()->avatar : asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-7 h-7 rounded-full object-cover border border-[#172B4D]/30 shrink-0" onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
                                <div class="hidden w-7 h-7 rounded-full bg-[#172B4D] text-[#F4E6C1] flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            @else
                                <div class="w-7 h-7 rounded-full bg-[#172B4D] text-[#F4E6C1] flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="hidden xl:flex flex-col text-left pr-1">
                                <span class="text-xs font-bold text-[#172B4D] leading-tight truncate max-w-[110px]">{{ auth()->user()->name }}</span>
                                <span class="text-[10px] text-[#2E3D1F]/75 font-semibold leading-tight">
                                    {{ auth()->user()->username ? '@' . auth()->user()->username : (auth()->user()->role === 'superadmin' ? 'Superadmin' : (auth()->user()->role === 'admin' ? 'Laboran' : 'Mahasiswa')) }}
                                </span>
                            </div>

                            <!-- Pengaturan User -->
                            <a href="{{ route('profile.edit') }}" title="Pengaturan Akun User"
                               class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-[#FFFDF7] hover:bg-[#172B4D] text-[#172B4D] hover:text-white border border-[#7BA68D]/40 text-[11px] font-semibold shadow-2xs transition active:scale-95 whitespace-nowrap">
                                <svg class="w-3.5 h-3.5 text-[#F28C28] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Pengaturan</span>
                            </a>

                            @if(in_array(auth()->user()->role, ['admin', 'superadmin']))
                                <a href="{{ route('admin.dashboard') }}" title="Ke Panel Dashboard Laboran/Superadmin"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#172B4D] hover:bg-[#0F1E38] text-white text-[11px] font-semibold shadow-xs transition active:scale-95 whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5 text-[#F28C28] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                                    <span>Panel {{ auth()->user()->role === 'superadmin' ? 'Super' : 'Lab' }}</span>
                                </a>
                            @endif

                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" title="Keluar Akun" class="p-1.5 rounded-full text-[#2E3D1F]/70 hover:text-rose-600 transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-[#172B4D] hover:bg-[#0F1E38] text-white font-semibold text-xs sm:text-sm px-4 py-2 rounded-xl shadow-xs transition active:scale-95 whitespace-nowrap">
                            <svg class="w-4 h-4 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            <span>Masuk</span>
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex md:hidden">
                    <button type="button" onclick="toggleMobileMenu()" class="p-2 rounded-lg text-[#172B4D] hover:text-[#F28C28] hover:bg-[#F4E6C1]/50 focus:outline-none" aria-label="Buka Menu">
                        <svg id="hamburgerIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg id="closeIcon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div id="mobileMenu" class="hidden md:hidden pb-6 pt-2 border-t border-[#7BA68D]/30">
                <div class="flex flex-col space-y-3 font-medium text-sm">
                    @if(isset($activeLabs) && $activeLabs->isNotEmpty())
                        <div class="pb-2 border-b border-[#7BA68D]/25">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-[#2E3D1F]/70 mb-2">
                                Pilih Laboratorium
                            </div>
                            <div class="grid grid-cols-2 gap-2 max-h-56 overflow-y-auto">
                                @foreach($activeLabs as $labItem)
                                    @php $isCurrentLab = $activeLab && $activeLab->id === $labItem->id; @endphp
                                    <a href="{{ route('lab.switch', $labItem->slug) }}"
                                       class="flex items-center gap-2 p-2 rounded-xl border text-xs font-bold transition {{ $isCurrentLab ? 'bg-slate-100 text-slate-900 border-slate-300' : 'bg-white hover:bg-slate-50 text-slate-700 border-slate-200' }}">
                                        <span class="px-1.5 py-0.5 rounded text-[10px] {{ $isCurrentLab ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $labItem->kode }}</span>
                                        <span class="truncate">{{ $labItem->singkatan }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <a href="{{ route('home') }}" onclick="toggleMobileMenu()" class="text-[#172B4D] hover:text-[#F28C28] py-1">Home</a>
                    <a href="{{ route('fasilitas')}}" onclick="toggleMobileMenu()" class="text-[#172B4D] hover:text-[#F28C28] py-1">Fasilitas</a>
                    <a href="{{ route('layanan')}}" onclick="toggleMobileMenu()" class="text-[#172B4D] hover:text-[#F28C28] py-1">Layanan</a>
                    <a href="{{ route('riset') }}" onclick="toggleMobileMenu()" class="text-[#172B4D] hover:text-[#F28C28] py-1">Riset</a>
                    <a href="{{ route('aktifitas') }}" onclick="toggleMobileMenu()" class="text-[#172B4D] hover:text-[#F28C28] py-1">Aktifitas</a>
                    <a href="{{ route('komunitas') }}" onclick="toggleMobileMenu()" class="text-[#172B4D] hover:text-[#F28C28] py-1">Komunitas</a>

                    @auth
                        <div class="pt-3 mt-1 border-t border-[#7BA68D]/30 flex flex-col gap-2.5">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-[#172B4D] text-[#F4E6C1] text-xs font-bold flex items-center justify-center">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="block text-xs font-bold text-[#172B4D]">{{ auth()->user()->name }}</span>
                                        <span class="block text-[10px] text-[#2E3D1F]/70">{{ auth()->user()->username ? '@' . auth()->user()->username : auth()->user()->role }}</span>
                                    </div>
                                </div>
                                <form action="{{ route('logout') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs text-rose-600 font-semibold px-2 py-1">Keluar</button>
                                </form>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('profile.edit') }}" onclick="toggleMobileMenu()" class="flex-1 text-center text-xs px-3 py-1.5 bg-[#F4E6C1] text-[#172B4D] rounded-lg font-semibold border border-[#7BA68D]/40">
                                    Pengaturan Akun
                                </a>
                                @if(in_array(auth()->user()->role, ['admin', 'superadmin']))
                                    <a href="{{ route('admin.dashboard') }}" class="flex-1 text-center text-xs px-3 py-1.5 bg-[#172B4D] text-white rounded-lg font-semibold">Panel Admin</a>
                                @endif
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" onclick="toggleMobileMenu()" class="w-full mt-2 inline-flex items-center justify-center gap-2 bg-[#172B4D] hover:bg-[#0F1E38] text-white font-semibold py-2.5 rounded-xl shadow-sm text-xs">
                            <svg class="w-4 h-4 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            <span>Masuk</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <script>
        function toggleLabMegaDropdown(event) {
            if (event) event.stopPropagation();
            const panel = document.getElementById('labMegaDropdownPanel');
            const btn = document.getElementById('labMegaDropdownBtn');
            const chevron = document.getElementById('labMegaChevron');
            if (!panel || !btn) return;

            const willOpen = panel.classList.contains('hidden');
            panel.classList.toggle('hidden', !willOpen);
            btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            if (chevron) {
                chevron.classList.toggle('rotate-180', willOpen);
            }
        }

        document.addEventListener('click', function (e) {
            const wrap = document.getElementById('labMegaDropdownWrap');
            const panel = document.getElementById('labMegaDropdownPanel');
            const btn = document.getElementById('labMegaDropdownBtn');
            const chevron = document.getElementById('labMegaChevron');
            if (!wrap || !panel || panel.classList.contains('hidden')) return;
            if (!wrap.contains(e.target)) {
                panel.classList.add('hidden');
                if (btn) btn.setAttribute('aria-expanded', 'false');
                if (chevron) chevron.classList.remove('rotate-180');
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                const panel = document.getElementById('labMegaDropdownPanel');
                const btn = document.getElementById('labMegaDropdownBtn');
                const chevron = document.getElementById('labMegaChevron');
                if (panel && !panel.classList.contains('hidden')) {
                    panel.classList.add('hidden');
                    if (btn) btn.setAttribute('aria-expanded', 'false');
                    if (chevron) chevron.classList.remove('rotate-180');
                }
            }
        });
    </script>