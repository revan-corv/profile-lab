@extends('admin.layout')

@section('title', 'Peminjaman Ruang Lab')
@section('page_title', 'Kelola Peminjaman Ruang Laboratorium')

@section('admin_content')
<div class="space-y-6">

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-4">
            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Booking</div>
            <div class="text-2xl font-extrabold text-[#1E3A8A] mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-amber-200 dark:border-amber-800 p-4">
            <div class="text-[11px] font-bold text-amber-600 uppercase tracking-wider">Menunggu Review</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['pending'] }}</div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-emerald-200 dark:border-emerald-800 p-4">
            <div class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Disetujui</div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['approved'] }}</div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-rose-200 dark:border-rose-800 p-4">
            <div class="text-[11px] font-bold text-rose-600 uppercase tracking-wider">Ditolak</div>
            <div class="text-2xl font-extrabold text-rose-600 mt-1">{{ $stats['rejected'] }}</div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200 dark:border-slate-800">
        <div class="flex items-center gap-2 flex-wrap">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Status:</span>
            <a href="{{ route('admin.peminjamanLab') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium {{ !request('status') ? 'bg-blue-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">Semua</a>
            <a href="{{ route('admin.peminjamanLab', ['status' => 'Pending']) }}" class="px-3 py-1.5 rounded-lg text-xs font-medium {{ request('status') === 'Pending' ? 'bg-amber-500 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">Pending</a>
            <a href="{{ route('admin.peminjamanLab', ['status' => 'Approved']) }}" class="px-3 py-1.5 rounded-lg text-xs font-medium {{ request('status') === 'Approved' ? 'bg-emerald-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">Approved</a>
            <a href="{{ route('admin.peminjamanLab', ['status' => 'Rejected']) }}" class="px-3 py-1.5 rounded-lg text-xs font-medium {{ request('status') === 'Rejected' ? 'bg-red-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">Rejected</a>
            <a href="{{ route('admin.peminjamanLab', ['status' => 'Completed']) }}" class="px-3 py-1.5 rounded-lg text-xs font-medium {{ request('status') === 'Completed' ? 'bg-blue-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">Completed</a>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Lab:</span>
            <a href="{{ route('admin.peminjamanLab', request()->except('ruang_lab_id')) }}" class="px-3 py-1.5 rounded-lg text-xs font-medium {{ !request('ruang_lab_id') ? 'bg-[#1E3A8A] text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">Semua</a>
            @foreach($ruangLabs as $lab)
                <a href="{{ route('admin.peminjamanLab', array_merge(request()->all(), ['ruang_lab_id' => $lab->id])) }}" class="px-3 py-1.5 rounded-lg text-xs font-medium {{ request('ruang_lab_id') == $lab->id ? 'bg-[#1E3A8A] text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">Lab {{ $lab->kode }}</a>
            @endforeach
        </div>
    </div>

    <!-- Bookings Table -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/40 text-xs font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-4 px-5">Kode Booking</th>
                        <th class="py-4 px-5">Peminjam</th>
                        <th class="py-4 px-5">Ruang Lab</th>
                        <th class="py-4 px-5">Jadwal</th>
                        <th class="py-4 px-5">Keperluan</th>
                        <th class="py-4 px-5">Status</th>
                        <th class="py-4 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-sm">
                    @forelse($bookings as $b)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition">
                            <td class="py-3.5 px-5">
                                <span class="font-mono text-xs font-bold text-[#1E3A8A]">{{ $b->kode_booking }}</span>
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $b->created_at->format('d/m/Y H:i') }}</div>
                            </td>
                            <td class="py-3.5 px-5">
                                <p class="font-bold text-slate-900 dark:text-white text-xs">{{ $b->nama_peminjam }}</p>
                                <p class="text-[11px] text-slate-500 font-mono">{{ $b->nim_nip }}</p>
                                <div class="flex items-center gap-1.5 mt-0.5">
                                    <span class="text-[11px] text-slate-400 font-mono">{{ $b->no_whatsapp }}</span>
                                    @php
                                        $rawPhone = preg_replace('/[^0-9]/', '', $b->no_whatsapp);
                                        $cleanPhone = str_starts_with($rawPhone, '0') ? '62' . substr($rawPhone, 1) : (str_starts_with($rawPhone, '62') ? $rawPhone : '62' . $rawPhone);
                                        $waText = urlencode("Halo {$b->nama_peminjam}, kami dari Laboran Lab SI UTM terkait peminjaman lab {$b->kode_booking}...");
                                    @endphp
                                    <a href="https://api.whatsapp.com/send?phone={{ $cleanPhone }}&text={{ $waText }}" target="_blank" title="Hubungi via WhatsApp" class="inline-flex items-center gap-0.5 text-[10px] font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-1.5 py-0.5 rounded border border-emerald-200 transition">
                                        <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                        WA
                                    </a>
                                </div>
                                <p class="text-[10px] text-slate-400">{{ $b->email }}</p>
                            </td>
                            <td class="py-3.5 px-5">
                                <span class="font-bold text-slate-800 dark:text-slate-200 text-xs">Lab {{ $b->ruangLab?->kode ?? '-' }}</span>
                                <div class="text-[11px] text-slate-500">{{ $b->ruangLab?->nama_ruang ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-700">
                                    <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $b->tanggal_peminjaman->format('d/m/Y') }}
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    {{ substr($b->jam_mulai, 0, 5) }} - {{ substr($b->jam_selesai, 0, 5) }} WIB
                                </div>
                                @if($b->sesi_label)
                                    <div class="text-[10px] text-blue-600 mt-0.5">{{ $b->sesi_label }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 max-w-[180px]">
                                <p class="text-xs text-slate-700 dark:text-slate-300 truncate" title="{{ $b->keperluan }}">{{ $b->keperluan }}</p>
                                @if($b->organisasi_kegiatan)
                                    <p class="text-[10px] text-slate-400 mt-0.5">{{ $b->organisasi_kegiatan }} • {{ $b->estimasi_peserta }} peserta</p>
                                @endif
                                @if($b->catatan_admin)
                                    <p class="text-[10px] text-amber-600 dark:text-amber-400 mt-1 italic">Admin: {{ $b->catatan_admin }}</p>
                                @endif
                                @if($b->file_surat_path)
                                    @php
                                        $suratUrl = str_starts_with($b->file_surat_path, 'http')
                                            ? $b->file_surat_path
                                            : asset('storage/' . ltrim(preg_replace('#^storage/#', '', $b->file_surat_path), '/'));
                                    @endphp
                                    <a href="{{ $suratUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 mt-1.5 text-[10px] font-bold text-[#1E3A8A] bg-blue-50 hover:bg-blue-100 px-2 py-0.5 rounded border border-blue-200 transition">
                                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                        <span>Lihat Surat</span>
                                    </a>
                                @endif
                            </td>
                            <td class="py-3.5 px-5">
                                <span class="px-2.5 py-1 text-xs font-bold rounded-lg inline-block
                                    {{ $b->status === 'Pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                    {{ $b->status === 'Approved' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                    {{ $b->status === 'Rejected' ? 'bg-red-100 text-red-800' : '' }}
                                    {{ $b->status === 'Completed' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $b->status === 'Cancelled' ? 'bg-slate-100 text-slate-600' : '' }}">
                                    {{ $b->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                @if($b->status === 'Pending')
                                    <div class="inline-flex items-center gap-1.5">
                                        <form action="{{ route('admin.peminjamanLab.updateStatus', $b->id) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="Approved">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white transition shadow-sm">
                                                Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.peminjamanLab.updateStatus', $b->id) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="Rejected">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-600 hover:bg-red-700 text-white transition shadow-sm">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @elseif($b->status === 'Approved')
                                    <form action="{{ route('admin.peminjamanLab.updateStatus', $b->id) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="Completed">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-600 hover:bg-blue-700 text-white transition shadow-sm">
                                            Selesai
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 text-sm">
                                Belum ada data peminjaman ruang laboratorium.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($bookings->hasPages())
            <div class="p-4 border-t border-slate-200 dark:border-slate-800">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>

    <!-- Blackout Dates Management -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Add Blackout Form -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
            <h3 class="text-sm font-bold text-[#1E3A8A] mb-4 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                Tambah Blackout / Maintenance
            </h3>
            <form action="{{ route('admin.peminjamanLab.storeBlackout') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Ruang Lab (Kosongkan = Semua Lab)</label>
                    <select name="ruang_lab_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#1E3A8A]/30 focus:border-[#1E3A8A]">
                        <option value="">— Semua Lab —</option>
                        @foreach($ruangLabs as $lab)
                            <option value="{{ $lab->id }}">Lab {{ $lab->kode }} — {{ $lab->nama_ruang }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#1E3A8A]/30 focus:border-[#1E3A8A]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#1E3A8A]/30 focus:border-[#1E3A8A]">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Keterangan</label>
                    <input type="text" name="keterangan" required placeholder="Contoh: Maintenance Jaringan, UTS, Libur" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#1E3A8A]/30 focus:border-[#1E3A8A] placeholder:text-slate-400">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#1E3A8A] hover:bg-[#172554] text-white text-xs font-bold shadow-sm transition active:scale-95">
                    Tambah Blackout Date
                </button>
            </form>
        </div>

        <!-- Existing Blackouts List -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
            <h3 class="text-sm font-bold text-[#1E3A8A] mb-4 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Blackout Dates Aktif
            </h3>
            <div class="space-y-2 max-h-64 overflow-y-auto">
                @forelse($blackouts as $bo)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                        <div>
                            <p class="text-xs font-bold text-slate-800 dark:text-slate-200">{{ $bo->keterangan }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                {{ $bo->ruangLab ? 'Lab ' . $bo->ruangLab->kode : 'Semua Lab' }}
                                •
                                {{ $bo->tanggal_mulai->format('d/m/Y') }} - {{ $bo->tanggal_selesai->format('d/m/Y') }}
                            </p>
                        </div>
                        <form action="{{ route('admin.peminjamanLab.destroyBlackout', $bo) }}" method="POST" onsubmit="return confirm('Hapus blackout date ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-1.5 rounded-lg hover:bg-red-100 text-red-500 hover:text-red-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic text-center py-6">Belum ada blackout date yang aktif.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Modal WhatsApp Automation Triggered -->
    @if(session('whatsapp_url'))
        <div id="waModal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-md w-full p-6 shadow-2xl border border-emerald-200 dark:border-emerald-800 text-center animate-fade-in">
                <div class="w-16 h-16 bg-emerald-100 dark:bg-emerald-950 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-sm">
                    <svg class="w-9 h-9" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                </div>
                <h3 class="text-base font-extrabold text-slate-800 dark:text-white">Peminjaman Berhasil Disetujui!</h3>
                <p class="text-xs text-slate-500 mt-1">Membuka WhatsApp secara otomatis untuk mengirim pesan konfirmasi ke peminjam:</p>
                <div class="my-4 p-3 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-2xl text-left">
                    <div class="text-xs font-bold text-emerald-800 dark:text-emerald-300">{{ session('whatsapp_peminjam') }}</div>
                    <div class="text-[11px] text-emerald-600 font-mono mt-0.5">{{ session('whatsapp_nomor') }}</div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="document.getElementById('waModal').remove()" class="w-1/2 py-2.5 px-3 rounded-xl border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                        Tutup
                    </button>
                    <a href="{{ session('whatsapp_url') }}" target="_blank" class="w-1/2 py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white shadow-sm flex items-center justify-center gap-1.5 transition">
                        <span>Buka Chat WA</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </div>
        </div>
        <script>
            // Buka tab WhatsApp otomatis
            window.open("{{ session('whatsapp_url') }}", "_blank");
        </script>
    @endif

    <!-- Success Alert -->
    @if(session('success'))
        <div class="fixed bottom-6 right-6 z-50 max-w-sm bg-emerald-50 border border-emerald-200 rounded-xl p-4 shadow-lg flex items-start gap-3" id="adminSuccessToast">
            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <div>
                <p class="text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
            </div>
        </div>
        <script>setTimeout(() => { const t = document.getElementById('adminSuccessToast'); if(t) t.style.display='none'; }, 5000);</script>
    @endif

</div>
@endsection

