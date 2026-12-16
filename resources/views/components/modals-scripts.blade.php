    <!-- FLASH MESSAGE NOTIFIKASI SUCCESS -->
    @if(session('success'))
    <div id="flashSuccess" class="fixed top-24 right-5 z-50 bg-[#172B4D] border border-[#7BA68D]/60 text-white px-5 py-4 rounded-xl shadow-xl flex items-center gap-3 animate-fade-in">
        <svg class="w-6 h-6 shrink-0 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span class="text-sm font-semibold">{{ session('success') }}</span>
        <button onclick="document.getElementById('flashSuccess').remove()" class="text-white/80 hover:text-white ml-2 text-lg font-bold">&times;</button>
    </div>
    @endif

    @php
        $daftarRuangLab = \App\Models\RuangLab::forLab($activeLab ?? null)->where('is_active', true)->orderBy('kode')->get();
    @endphp

    <!-- MODAL: KHUSUS PENGUNJUNG BELUM LOGIN (GUEST) SAAT KLIK PINJAM -->
    <div id="guestLockModal" class="fixed inset-0 z-50 bg-[#172B4D]/75 backdrop-blur-sm items-center justify-center p-4" style="display:none;">
        <div class="bg-[#FFFDF7] rounded-2xl max-w-md w-full shadow-2xl overflow-hidden border border-[#7BA68D]/40 p-6 text-center space-y-4">
            <div class="w-12 h-12 rounded-2xl bg-[#F4E6C1] text-[#F28C28] flex items-center justify-center mx-auto border border-[#7BA68D]/40">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <div class="space-y-1.5">
                <h3 class="text-lg font-extrabold text-[#172B4D]">Akses Peminjaman Terbatas</h3>
                <p class="text-xs sm:text-sm text-[#2E3D1F]/80 leading-relaxed" id="guestLockDesc">
                    Pengunjung belum login hanya dapat melihat informasi laboratorium dan berinteraksi di forum Komunitas. Silakan masuk menggunakan akun Mahasiswa UTM untuk mengajukan peminjaman.
                </p>
            </div>
            <div class="flex items-center gap-2.5 pt-2">
                <button type="button" onclick="closeGuestLockModal()" class="flex-1 py-2.5 px-4 rounded-xl border border-[#7BA68D]/50 text-[#2E3D1F] font-semibold text-xs hover:bg-[#F4E6C1]/50 transition cursor-pointer">
                    Tutup
                </button>
                <a href="{{ route('login') }}" class="flex-1 py-2.5 px-4 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white font-bold text-xs shadow-sm transition">
                    Masuk Sekarang
                </a>
            </div>
        </div>
    </div>

    <!-- MODAL: FORM PEMINJAMAN ALAT & RUANG LAB (ANTI-BENTROK JADWAL KELAS) -->
    <div id="pinjamModal" class="fixed inset-0 z-50 bg-[#172B4D]/75 backdrop-blur-sm items-center justify-center p-4" style="display:none;">
        <div class="bg-[#FFFDF7] rounded-2xl max-w-xl w-full shadow-2xl overflow-hidden border border-[#7BA68D]/40 flex flex-col max-h-[92vh]">
            <div class="bg-[#172B4D] p-5 text-white flex items-center justify-between shrink-0">
                <div>
                    <h3 class="text-base sm:text-lg font-bold">Formulir Peminjaman Fasilitas & Ruang Lab</h3>
                    <p class="text-xs text-[#F4E6C1]/90 mt-0.5" id="pinjamToolName">Pilih Ruang / Fasilitas Laboratorium</p>
                </div>
                <button onclick="closePinjamModal()" class="text-white/80 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('peminjaman.store') }}" method="POST" id="formPeminjaman" class="p-6 space-y-4 text-xs sm:text-sm overflow-y-auto flex-1">
                @csrf
                <input type="hidden" name="nama_alat_ruang" id="inputNamaAlat" value="" />

                <!-- Pilihan Ruang Lab (Untuk Validasi Jadwal Kelas) -->
                <div>
                    <label class="block font-semibold text-[#172B4D] mb-1">
                        Pilih Ruang Laboratorium <span class="text-xs text-[#2E3D1F]/65 font-normal">(Wajib jika meminjam ruangan)</span>
                    </label>
                    <select name="ruang_lab_id" id="inputRuangLabId" onchange="cekKetersediaanJadwal()" class="w-full px-3.5 py-2 rounded-xl border border-[#7BA68D]/50 focus:ring-2 focus:ring-[#172B4D] focus:outline-none bg-white text-[#2E3D1F]">
                        <option value="">-- Peminjaman Alat / Fasilitas Non-Ruang --</option>
                        @foreach($daftarRuangLab as $rl)
                            <option value="{{ $rl->id }}" data-kode="{{ $rl->kode }}" data-nama="{{ $rl->nama_ruang }}">
                                {{ $rl->nama_ruang }} ({{ $rl->lokasi }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tanggal & Sesi Peminjaman -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-[#172B4D] mb-1">Tanggal Peminjaman <span class="text-rose-500">*</span></label>
                        <input type="date" name="tanggal_mulai" id="inputTanggalPinjam" required
                               value="{{ now()->addDay()->format('Y-m-d') }}"
                               min="{{ now()->format('Y-m-d') }}"
                               onchange="cekKetersediaanJadwal()"
                               class="w-full px-3.5 py-2 rounded-xl border border-[#7BA68D]/50 bg-white focus:ring-2 focus:ring-[#172B4D] focus:outline-none text-[#2E3D1F]" />
                    </div>
                    <div>
                        <label class="block font-semibold text-[#172B4D] mb-1">Sesi Waktu <span class="text-rose-500">*</span></label>
                        <select name="sesi" id="inputSesiPinjam" onchange="cekKetersediaanJadwal()" class="w-full px-3.5 py-2 rounded-xl border border-[#7BA68D]/50 focus:ring-2 focus:ring-[#172B4D] focus:outline-none bg-white text-[#2E3D1F]">
                            <option value="Pagi (07:00 - 09:30)">Pagi (07:00 - 09:30 WIB)</option>
                            <option value="Pagi ke Siang (09:30 - 12:00)">Pagi ke Siang (09:30 - 12:00 WIB)</option>
                            <option value="Siang (12:35 - 15:05)">Siang (12:35 - 15:05 WIB)</option>
                            <option value="Sore (15:05 - 17:35)">Sore (15:05 - 17:35 WIB)</option>
                            <option value="Weekend Full Day (07:00 - 17:35)">Weekend Full Day (07:00 - 17:35 WIB)</option>
                        </select>
                    </div>
                </div>

                <!-- BOX STATUS KETERSEDIAAN JADWAL (LIVE AVAILABILITY CHECKER) -->
                <div id="availabilityBox" class="p-3.5 rounded-xl border transition-all text-xs flex flex-col gap-2 bg-[#F4E6C1]/45 border-[#7BA68D]/40 text-[#2E3D1F]">
                    <div class="flex items-center justify-between">
                        <span class="font-bold flex items-center gap-1.5 text-[#172B4D]" id="availabilityTitle">
                            <span class="w-2 h-2 rounded-full bg-[#7BA68D]"></span> Status Ketersediaan: Menunggu Pilihan
                        </span>
                        <button type="button" onclick="toggleJadwalDetail()" id="btnToggleJadwal" class="text-[11px] font-semibold text-[#172B4D] hover:text-[#F28C28] hover:underline hidden">
                            Lihat Agenda Hari Ini ▾
                        </button>
                    </div>
                    <p id="availabilityDesc" class="text-[#2E3D1F]/80 leading-relaxed">
                        Pilih ruangan lab, tanggal, dan sesi untuk memverifikasi ketersediaan jadwal agar tidak bentrok dengan jadwal kelas praktikum.
                    </p>
                    <!-- Detail Jadwal Kegiatan Hari Tersebut -->
                    <div id="jadwalDetailList" class="mt-2 pt-2 border-t border-[#7BA68D]/30 space-y-1.5 hidden">
                        <!-- Populated by JS -->
                    </div>
                </div>

                <!-- Data Peminjam -->
                <div>
                    <label class="block font-semibold text-[#172B4D] mb-1">Nama Mahasiswa / Dosen Peminjam <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_peminjam" required value="{{ auth()->user()?->name }}" placeholder="Nama Lengkap" class="w-full px-3.5 py-2 rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] focus:ring-2 focus:ring-[#172B4D] focus:outline-none" />
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-[#172B4D] mb-1">NIM / NIP <span class="text-rose-500">*</span></label>
                        <input type="text" name="nim_nip" required value="{{ auth()->user()?->nim_nip }}" placeholder="Contoh: 230411100..." class="w-full px-3.5 py-2 rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] focus:ring-2 focus:ring-[#172B4D] focus:outline-none" />
                    </div>
                    <div>
                        <label class="block font-semibold text-[#172B4D] mb-1">No. WhatsApp <span class="text-rose-500">*</span></label>
                        <input type="text" name="no_telp" required value="{{ auth()->user()?->no_telp }}" placeholder="08xxxxxxxxxx" class="w-full px-3.5 py-2 rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] focus:ring-2 focus:ring-[#172B4D] focus:outline-none" />
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-[#172B4D] mb-1">Email Pengguna (Untuk Notifikasi Status) <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" required value="{{ auth()->user()?->email }}" placeholder="nama@student.trunojoyo.ac.id" class="w-full px-3.5 py-2 rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] focus:ring-2 focus:ring-[#172B4D] focus:outline-none" />
                </div>

                <div>
                    <label class="block font-semibold text-[#172B4D] mb-1">Keperluan Peminjaman & Keterangan <span class="text-rose-500">*</span></label>
                    <textarea name="keperluan" rows="3" required placeholder="Jelaskan tujuan peminjaman (misal: Praktikum mandiri tugas besar Web, kegiatan UKM, riset skripsi, dll)..." class="w-full px-3.5 py-2 rounded-xl border border-[#7BA68D]/50 bg-white text-[#2E3D1F] focus:ring-2 focus:ring-[#172B4D] focus:outline-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#7BA68D]/30 shrink-0">
                    <button type="button" onclick="closePinjamModal()" class="px-4 py-2 rounded-xl border border-[#7BA68D]/50 text-[#2E3D1F] hover:bg-[#F4E6C1]/50 font-medium">Batal</button>
                    <button type="submit" id="btnSubmitPeminjaman" class="px-5 py-2 rounded-xl bg-[#F28C28] text-white font-bold hover:bg-[#dc7a19] shadow-md transition flex items-center gap-2">
                        <span>Kirim Permohonan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC (Interactivity & State Management) -->
    <script>
        // Toggle Mobile Menu
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const hamburger = document.getElementById('hamburgerIcon');
            const close = document.getElementById('closeIcon');
            menu.classList.toggle('hidden');
            hamburger.classList.toggle('hidden');
            close.classList.toggle('hidden');
        }

        // Sinkronkan pilihan sesi modal dengan weekday (4 sesi) vs weekend (1 hari full)
        function syncSesiPinjamByDate(tanggalStr) {
            const sesiSelect = document.getElementById('inputSesiPinjam');
            if (!sesiSelect || !tanggalStr) return;

            const d = new Date(tanggalStr + 'T00:00:00');
            const isWeekend = d.getDay() === 0 || d.getDay() === 6;
            const currentVal = sesiSelect.value;

            if (isWeekend) {
                sesiSelect.innerHTML = '<option value="Weekend Full Day (07:00 - 17:35)">Weekend Full Day (07:00 - 17:35 WIB)</option>';
            } else {
                const weekdayOptions = [
                    ['Pagi (07:00 - 09:30)', 'Pagi (07:00 - 09:30 WIB)'],
                    ['Pagi ke Siang (09:30 - 12:00)', 'Pagi ke Siang (09:30 - 12:00 WIB)'],
                    ['Siang (12:35 - 15:05)', 'Siang (12:35 - 15:05 WIB)'],
                    ['Sore (15:05 - 17:35)', 'Sore (15:05 - 17:35 WIB)'],
                ];
                sesiSelect.innerHTML = weekdayOptions.map(([val, lbl]) => `<option value="${val}">${lbl}</option>`).join('');
                if (weekdayOptions.some(([val]) => val === currentVal)) {
                    sesiSelect.value = currentVal;
                }
            }
        }

        const isAuthenticatedUser = {{ auth()->check() ? 'true' : 'false' }};

        function openGuestLockModal(itemName) {
            const modal = document.getElementById('guestLockModal');
            const desc = document.getElementById('guestLockDesc');
            if (desc && itemName) {
                desc.textContent = `Pengunjung belum login tidak dapat mengajukan peminjaman "${itemName}". Silakan masuk dengan akun Mahasiswa UTM terlebih dahulu.`;
            }
            if (modal) modal.style.display = 'flex';
        }

        function closeGuestLockModal() {
            const modal = document.getElementById('guestLockModal');
            if (modal) modal.style.display = 'none';
        }

        // Modal Peminjaman Alat & Ruang
        function openPeminjamanModalWithItem(itemName) {
            handlePinjam(itemName, 'Tersedia');
        }

        function handlePinjam(toolName, status) {
            if (!isAuthenticatedUser) {
                openGuestLockModal(toolName);
                return;
            }
            if (status === 'Sedang Dipinjam') {
                alert(`Perangkat/Ruangan "${toolName}" saat ini sedang dipinjam. Anda dapat mengajukan permohonan reservasi tanggal berikutnya.`);
            }
            document.getElementById('pinjamToolName').innerText = `${toolName} • Status: ${status}`;
            const inputAlat = document.getElementById('inputNamaAlat');
            if (inputAlat) {
                inputAlat.value = toolName;
            }

            // Auto-select ruang lab jika nama alat mengandung nama Lab
            const selectRuang = document.getElementById('inputRuangLabId');
            if (selectRuang) {
                const lowerName = toolName.toLowerCase();
                let matched = false;
                for (let i = 0; i < selectRuang.options.length; i++) {
                    const opt = selectRuang.options[i];
                    const optText = opt.text.toLowerCase();
                    const optKode = (opt.getAttribute('data-kode') || '').toLowerCase();
                    if (optKode && (lowerName.includes('lab ' + optKode) || optText.includes(lowerName))) {
                        selectRuang.selectedIndex = i;
                        matched = true;
                        break;
                    }
                }
                if (!matched && lowerName.includes('ruang')) {
                    selectRuang.selectedIndex = 1; // Default ke ruang pertama jika umum
                }
            }

            document.getElementById('pinjamModal').style.display = 'flex';
            cekKetersediaanJadwal();
        }

        function closePinjamModal() {
            document.getElementById('pinjamModal').style.display = 'none';
        }

        // Live Availability Checker Function (Anti-Bentrok Jadwal Kelas)
        let debounceCheckTimer = null;
        function cekKetersediaanJadwal() {
            clearTimeout(debounceCheckTimer);
            debounceCheckTimer = setTimeout(() => {
                const ruangSelect = document.getElementById('inputRuangLabId');
                const tanggalInput = document.getElementById('inputTanggalPinjam');
                const sesiSelect = document.getElementById('inputSesiPinjam');
                syncSesiPinjamByDate(tanggalInput ? tanggalInput.value : '');
                const box = document.getElementById('availabilityBox');
                const title = document.getElementById('availabilityTitle');
                const desc = document.getElementById('availabilityDesc');
                const btnSubmit = document.getElementById('btnSubmitPeminjaman');
                const btnToggle = document.getElementById('btnToggleJadwal');
                const listDetail = document.getElementById('jadwalDetailList');

                const ruangId = ruangSelect ? ruangSelect.value : '';
                const tanggal = tanggalInput ? tanggalInput.value : '';
                const sesi = sesiSelect ? sesiSelect.value : 'Pagi (07:00 - 09:30)';

                if (!ruangId) {
                    box.className = 'p-3.5 rounded-xl border transition-all text-xs flex flex-col gap-2 bg-[#F4E6C1]/50 border-[#7BA68D]/50 text-[#172B4D]';
                    title.innerHTML = '<span class="w-2.5 h-2.5 rounded-full bg-[#172B4D]"></span> Mode Peminjaman Alat / Fasilitas Non-Ruang';
                    desc.textContent = 'Peminjaman alat atau hardware portabel dapat diajukan tanpa reservasi ruangan khusus. Silakan lanjutkan.';
                    btnSubmit.disabled = false;
                    btnSubmit.className = 'px-5 py-2 rounded-xl bg-[#F28C28] text-white font-bold hover:bg-[#dc7a19] shadow-md transition cursor-pointer';
                    btnSubmit.innerHTML = '<span>Kirim Permohonan</span>';
                    btnToggle.classList.add('hidden');
                    listDetail.classList.add('hidden');
                    return;
                }

                if (!tanggal) {
                    box.className = 'p-3.5 rounded-xl border transition-all text-xs flex flex-col gap-2 bg-[#F4E6C1]/40 border-[#7BA68D]/40 text-[#2E3D1F]';
                    title.innerHTML = '<span class="w-2.5 h-2.5 rounded-full bg-[#7BA68D]"></span> Silakan Pilih Tanggal Peminjaman';
                    desc.textContent = 'Tentukan tanggal penggunaan untuk memverifikasi ketersediaan ruang laboratorium.';
                    btnToggle.classList.add('hidden');
                    return;
                }

                // Show loading status
                title.innerHTML = '<svg class="animate-spin h-3.5 w-3.5 text-[#172B4D] inline mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> Memverifikasi Ketersediaan Jadwal...';
                desc.textContent = 'Memeriksa sinkronisasi jadwal praktikum perkuliahan & peminjaman lain...';

                fetch(`/api/cek-ketersediaan-lab?ruang_lab_id=${ruangId}&tanggal=${encodeURIComponent(tanggal)}&sesi=${encodeURIComponent(sesi)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.available) {
                            box.className = 'p-3.5 rounded-xl border transition-all text-xs flex flex-col gap-2 bg-[#7BA68D]/15 border-[#7BA68D] text-[#2E3D1F] shadow-xs';
                            title.innerHTML = '<span class="w-2.5 h-2.5 rounded-full bg-[#7BA68D] shrink-0"></span> <span class="font-bold text-[#172B4D]">Jadwal TERSEDIA (AVAILABLE)</span>';
                            desc.innerHTML = `<span class="font-medium">${data.message}</span>`;
                            btnSubmit.disabled = false;
                            btnSubmit.className = 'px-5 py-2 rounded-xl bg-[#172B4D] text-white font-bold hover:bg-[#0F1E38] shadow-md transition cursor-pointer flex items-center gap-1.5';
                            btnSubmit.innerHTML = '<svg class="w-4 h-4 text-[#F28C28]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> <span>Kirim Permohonan (Aman)</span>';
                        } else {
                            box.className = 'p-3.5 rounded-xl border transition-all text-xs flex flex-col gap-2 bg-rose-50 border-rose-300 text-rose-950 shadow-xs';
                            title.innerHTML = `<span class="w-2.5 h-2.5 rounded-full bg-rose-500 shrink-0"></span> <span class="font-bold text-rose-800">${data.conflict_title || 'TIDAK TERSEDIA (BENTROK)'}</span>`;
                            desc.innerHTML = `<span class="font-medium">${data.message}</span>`;
                            btnSubmit.disabled = true;
                            btnSubmit.className = 'px-5 py-2 rounded-xl bg-slate-300 text-slate-500 font-bold cursor-not-allowed transition flex items-center gap-1.5 opacity-80';
                            btnSubmit.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg> <span>Jadwal Bentrok - Pilih Sesi Lain</span>';
                        }

                        // Render jadwal hari ini jika ada
                        if (data.jadwal_hari_ini && data.jadwal_hari_ini.length > 0) {
                            btnToggle.classList.remove('hidden');
                            btnToggle.textContent = `Agenda Ruangan Hari ${data.hari} (${data.jadwal_hari_ini.length}) ▾`;
                            let html = '<div class="text-[11px] font-bold text-slate-700 mb-1">Daftar Penggunaan Ruangan Pada Tanggal Terpilih:</div>';
                            data.jadwal_hari_ini.forEach(j => {
                                html += `
                                    <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-slate-200 shadow-2xs text-[11px]">
                                        <div>
                                            <p class="font-bold text-slate-800">${escapeHtml(j.judul)}</p>
                                            <p class="text-slate-500 text-[10px]">${j.dosen ? 'Dosen: ' + escapeHtml(j.dosen) : (j.peminjam ? 'Peminjam: ' + escapeHtml(j.peminjam) : '')}</p>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold border ${j.badge}">${j.jam}</span>
                                        </div>
                                    </div>
                                `;
                            });
                            listDetail.innerHTML = html;
                        } else {
                            btnToggle.classList.add('hidden');
                            listDetail.classList.add('hidden');
                        }
                    })
                    .catch(err => {
                        console.error('Gagal mengecek ketersediaan lab:', err);
                        title.innerHTML = '<span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Gagal Menghubungi Server';
                        desc.textContent = 'Tidak dapat memverifikasi jadwal saat ini. Anda tetap dapat mengirim permohonan untuk ditinjau manual oleh Laboran.';
                        btnSubmit.disabled = false;
                    });
            }, 250);
        }

        function toggleJadwalDetail() {
            const list = document.getElementById('jadwalDetailList');
            if (list) {
                list.classList.toggle('hidden');
            }
        }

        function escapeHtml(text) {
            if (!text) return '';
            const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
            return text.replace(/[&<>"']/g, m => map[m]);
        }

        // Action Handlers
        function handleDownloadModul() {
            window.location.href = "{{ route('modul.index') }}";
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closePinjamModal();
                closeGuestLockModal();
            }
        });
    </script>
