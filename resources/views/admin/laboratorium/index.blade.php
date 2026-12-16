@extends('admin.layout')

@section('title', 'Manajemen Laboratorium')
@section('page_title', 'Manajemen Laboratorium Dinamis (Superadmin)')

@section('admin_content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs">
        <div>
            <h3 class="text-base font-bold text-[#1E3A8A]">Daftar Laboratorium Program Studi Sistem Informasi</h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Tambah atau kelola laboratorium secara dinamis. Setiap lab memiliki fasilitas, layanan, aktivitas, profil, dan statistik tersendiri.
            </p>
        </div>
        <button type="button" onclick="document.getElementById('modalTambahLab').classList.remove('hidden')"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1E3A8A] hover:bg-[#1E40AF] text-white font-semibold text-xs transition shadow-xs shrink-0">
            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Laboratorium
        </button>
    </div>

    <!-- Grid Kartu Laboratorium -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($laboratoriumList as $lab)
            <div class="bg-white rounded-2xl border {{ $lab->is_default ? 'border-amber-400 ring-2 ring-amber-200/60' : 'border-slate-200/90' }} p-5 shadow-xs flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            @if($lab->logo_path)
                                <img src="{{ str_starts_with($lab->logo_path, 'http') ? $lab->logo_path : asset('storage/' . $lab->logo_path) }}" alt="{{ $lab->nama }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                            @else
                                <span class="w-10 h-10 rounded-xl bg-[#1E3A8A] text-amber-300 font-extrabold text-xs flex items-center justify-center shrink-0">
                                    {{ $lab->kode }}
                                </span>
                            @endif
                            <div class="min-w-0">
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ $lab->singkatan }}</span>
                                <h4 class="text-sm font-bold text-[#1E3A8A] leading-snug">{{ $lab->nama }}</h4>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        @if($lab->is_default)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                ★ Default Landing Page
                            </span>
                        @endif
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $lab->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ $lab->is_active ? 'Aktif di Menu' : 'Nonaktif' }}
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600">
                            Urutan: {{ $lab->urutan }}
                        </span>
                    </div>

                    @if($lab->tagline)
                        <p class="text-xs font-semibold text-slate-700">{{ $lab->tagline }}</p>
                    @endif
                    <p class="text-xs text-slate-500 line-clamp-2">{{ $lab->deskripsi ?? 'Belum ada deskripsi.' }}</p>

                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100 text-[11px] text-slate-600">
                        <div class="bg-slate-50 rounded-lg px-2.5 py-1.5">
                            <span class="font-bold text-[#1E3A8A]">{{ $lab->fasilitas_count }}</span> Fasilitas
                        </div>
                        <div class="bg-slate-50 rounded-lg px-2.5 py-1.5">
                            <span class="font-bold text-[#1E3A8A]">{{ $lab->layanan_count }}</span> Layanan
                        </div>
                        <div class="bg-slate-50 rounded-lg px-2.5 py-1.5">
                            <span class="font-bold text-[#1E3A8A]">{{ $lab->events_count }}</span> Aktivitas
                        </div>
                        <div class="bg-slate-50 rounded-lg px-2.5 py-1.5">
                            <span class="font-bold text-[#1E3A8A]">{{ $lab->ruang_lab_count }}</span> Ruang Lab
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        @if(!$lab->is_default)
                            <form action="{{ route('admin.laboratorium.setDefault', $lab->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-[11px] font-bold transition">
                                    Jadikan Default
                                </button>
                            </form>
                        @endif
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick='bukaModalEditLab(@json($lab))' class="text-xs text-[#1E3A8A] hover:underline font-semibold">
                            Edit
                        </button>
                        @if(!$lab->is_default && $laboratoriumList->count() > 1)
                            <span class="text-slate-200">•</span>
                            <form action="{{ route('admin.laboratorium.destroy', $lab->id) }}" method="POST" onsubmit="return confirm('Hapus laboratorium {{ addslashes($lab->nama) }}? Data terkait akan terlepas dari lab ini.')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-rose-500 hover:text-rose-700 font-semibold">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-slate-400 text-sm">
                Belum ada laboratorium terdaftar.
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Tambah Laboratorium -->
<div id="modalTambahLab" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm">
    <div class="bg-white rounded-2xl max-w-lg w-full border border-slate-200 shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
        <div class="px-6 py-4 bg-[#1E3A8A] text-white flex justify-between items-center shrink-0">
            <h3 class="font-bold text-sm">Tambah Laboratorium Baru</h3>
            <button type="button" onclick="document.getElementById('modalTambahLab').classList.add('hidden')" class="text-white/80 hover:text-white">✕</button>
        </div>

        <form action="{{ route('admin.laboratorium.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 overflow-y-auto">
            @csrf

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Kode Lab <span class="text-rose-500">*</span></label>
                    <input type="text" name="kode" required maxlength="20" placeholder="Misal: BIS / TI / AI"
                        class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Singkatan <span class="text-rose-500">*</span></label>
                    <input type="text" name="singkatan" required maxlength="60" placeholder="Misal: Lab AI"
                        class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Nama Lengkap Laboratorium <span class="text-rose-500">*</span></label>
                <input type="text" name="nama" required maxlength="150" placeholder="Contoh: Laboratorium Kecerdasan Buatan"
                    class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Tagline Singkat</label>
                <input type="text" name="tagline" maxlength="255" placeholder="Contoh: Pusat Riset Machine Learning & Data Terapan"
                    class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Lokasi</label>
                    <input type="text" name="lokasi" maxlength="150" placeholder="Gedung Lab SI — Ruang ..."
                        class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Urutan Tampil</label>
                    <input type="number" name="urutan" value="3" min="0"
                        class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Deskripsi Hero Landing Page</label>
                <textarea name="deskripsi" rows="3" placeholder="Deskripsi yang tampil pada Hero saat laboratorium ini dipilih..."
                    class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Logo Lab (Opsional)</label>
                <input type="file" name="logo" accept="image/*"
                    class="w-full px-3 py-1.5 text-xs rounded-xl border border-slate-300 text-slate-700">
            </div>

            <div class="grid grid-cols-2 gap-3 pt-1">
                <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-[#1E3A8A]">
                    <span>Aktif di Mega-Dropdown</span>
                </label>
                <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_default" value="1" class="w-4 h-4 rounded text-[#1E3A8A]">
                    <span>Jadikan Default Home</span>
                </label>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambahLab').classList.add('hidden')"
                    class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#1E3A8A] hover:bg-[#1E40AF] text-white font-semibold text-xs shadow-xs">
                    Simpan Laboratorium
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Laboratorium -->
<div id="modalEditLab" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm">
    <div class="bg-white rounded-2xl max-w-lg w-full border border-slate-200 shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
        <div class="px-6 py-4 bg-[#1E3A8A] text-white flex justify-between items-center shrink-0">
            <h3 class="font-bold text-sm">Edit Data Laboratorium</h3>
            <button type="button" onclick="document.getElementById('modalEditLab').classList.add('hidden')" class="text-white/80 hover:text-white">✕</button>
        </div>

        <form id="formEditLab" action="" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 overflow-y-auto">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Kode Lab <span class="text-rose-500">*</span></label>
                    <input type="text" id="editLabKode" name="kode" required maxlength="20"
                        class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Singkatan <span class="text-rose-500">*</span></label>
                    <input type="text" id="editLabSingkatan" name="singkatan" required maxlength="60"
                        class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Nama Lengkap Laboratorium <span class="text-rose-500">*</span></label>
                <input type="text" id="editLabNama" name="nama" required maxlength="150"
                    class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Tagline Singkat</label>
                <input type="text" id="editLabTagline" name="tagline" maxlength="255"
                    class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Lokasi</label>
                    <input type="text" id="editLabLokasi" name="lokasi" maxlength="150"
                        class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Urutan Tampil</label>
                    <input type="number" id="editLabUrutan" name="urutan" min="0"
                        class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Deskripsi Hero Landing Page</label>
                <textarea id="editLabDeskripsi" name="deskripsi" rows="3"
                    class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-300"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Ganti Logo Lab (Opsional)</label>
                <input type="file" name="logo" accept="image/*"
                    class="w-full px-3 py-1.5 text-xs rounded-xl border border-slate-300 text-slate-700">
            </div>

            <div class="grid grid-cols-2 gap-3 pt-1">
                <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" id="editLabActive" name="is_active" value="1" class="w-4 h-4 rounded text-[#1E3A8A]">
                    <span>Aktif di Mega-Dropdown</span>
                </label>
                <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" id="editLabDefault" name="is_default" value="1" class="w-4 h-4 rounded text-[#1E3A8A]">
                    <span>Jadikan Default Home</span>
                </label>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalEditLab').classList.add('hidden')"
                    class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#1E3A8A] hover:bg-[#1E40AF] text-white font-semibold text-xs shadow-xs">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaModalEditLab(lab) {
    document.getElementById('formEditLab').action = `/admin/laboratorium/${lab.id}`;
    document.getElementById('editLabKode').value = lab.kode || '';
    document.getElementById('editLabSingkatan').value = lab.singkatan || '';
    document.getElementById('editLabNama').value = lab.nama || '';
    document.getElementById('editLabTagline').value = lab.tagline || '';
    document.getElementById('editLabLokasi').value = lab.lokasi || '';
    document.getElementById('editLabUrutan').value = lab.urutan ?? 0;
    document.getElementById('editLabDeskripsi').value = lab.deskripsi || '';
    document.getElementById('editLabActive').checked = !!lab.is_active;
    document.getElementById('editLabDefault').checked = !!lab.is_default;
    document.getElementById('modalEditLab').classList.remove('hidden');
}
</script>
@endsection
