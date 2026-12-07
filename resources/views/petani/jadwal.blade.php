@extends('petani.layout')

@section('title', 'Jadwal Tani & Komoditas')

@section('content')
<div class="space-y-6">

    <!-- 1. Hero Banner (Struktur, Siluet Daun & Kotak Status Sama Persis dengan Dashboard) -->
    <div class="relative overflow-hidden bg-gradient-to-r from-[#0b9444] to-[#12a150] rounded-2xl p-6 sm:p-8 text-white shadow-xs">
        <!-- Siluet Daun di Sisi Kanan -->
        <svg class="pointer-events-none absolute right-6 -bottom-6 w-48 h-48 text-white/10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 21c.5-4.5 2.5-8 7-10M9 18c6.218 0 10.5-3.288 11-12V4h-4.014c-9 0-11.986 4-12 9 0 1 0 3 2 5h3z"/>
        </svg>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-5">
            <div class="space-y-2.5 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-white/15 text-white border border-white/25">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Lokasi Lahan: Blok A (Cabai Merah)
                </span>

                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Jadwal Tani &amp; Pemupukan Lahan 🌱
                </h1>

                <p class="text-sm text-emerald-50 leading-relaxed">
                    Kelola tanggal mulai tanam, pantau fase pertumbuhan tanaman, jadwalkan pemberian pupuk susulan, serta perkirakan masa panen setiap blok lahan Anda.
                </p>
            </div>

            <!-- Kanan: Tombol Upgrade Paket & Status Perangkat IoT -->
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ Route::has('petani.paket') ? route('petani.paket') : '#' }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-bold shadow-xs transition">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    Upgrade Paket
                </a>

                <div class="bg-white/15 backdrop-blur-xs border border-white/25 rounded-xl px-4 py-2.5">
                    <span class="block text-[10px] uppercase tracking-wider text-emerald-100 font-bold">Status Perangkat IoT</span>
                    <div class="flex items-center gap-2 mt-0.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                        <span class="text-xs font-bold text-white">Arduino Uno + ESP8266</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Kartu Utama: Agendakan Pemeliharaan Lahan -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-2xs">
        
        <!-- Header Kartu -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-100">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Agendakan Pemeliharaan Lahan</h2>
                    <span id="badgeKuota" class="px-2.5 py-0.5 rounded-full bg-amber-100/80 text-amber-800 text-[11px] font-bold">
                        Kuota Gratis: Maks. 2 Jadwal
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Catat jadwal tanam, jadwal pemupukan, jenis pupuk, hingga target estimasi panen komoditas Anda.
                </p>
            </div>

            <button type="button" onclick="cekDanBukaModalTambah()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#0b9444] hover:bg-[#097a38] text-white text-xs font-bold transition shadow-2xs shrink-0 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Jadwal Tanam
            </button>
        </div>

        <!-- Tabel Jadwal Tani (6 Kolom persis seperti Figma) -->
        <div class="overflow-x-auto mt-2">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3.5 px-3">Komoditas &amp; Lahan</th>
                        <th class="py-3.5 px-3">Tgl Tanam</th>
                        <th class="py-3.5 px-3">Jadwal &amp; Jenis Pupuk</th>
                        <th class="py-3.5 px-3">Estimasi Panen</th>
                        <th class="py-3.5 px-3">Fase Pertumbuhan</th>
                        <th class="py-3.5 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelJadwalBody" class="divide-y divide-slate-100 text-xs">
                    <!-- Diisi via JavaScript -->
                </tbody>
            </table>
        </div>

    </div>

</div>

<!-- Modal Tambah / Ubah Jadwal Tanam -->
<div id="modalJadwal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-200">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 id="modalTitle" class="text-base font-bold text-slate-900">Tambah Jadwal Tanam Baru</h3>
            <button type="button" onclick="tutupModal()" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="formJadwal" onsubmit="simpanJadwal(event)" class="space-y-4">
            <input type="hidden" id="editId" value="">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Komoditas</label>
                    <input type="text" id="inputKomoditas" required placeholder="Contoh: Cabai Merah" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Blok Lahan</label>
                    <input type="text" id="inputBlok" required placeholder="Contoh: Blok A" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Tanam</label>
                    <input type="date" id="inputTglTanam" required class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Estimasi Panen</label>
                    <input type="date" id="inputTglPanen" required class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Pemupukan</label>
                    <input type="date" id="inputTglPupuk" required class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Pupuk</label>
                    <input type="text" id="inputJenisPupuk" required placeholder="Contoh: NPK 16-16-16" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Label Fase Pertumbuhan</label>
                <input type="text" id="inputFaseLabel" required placeholder="Contoh: Fase Vegetatif (12 Hari) atau Fase Generatif / Buah" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="tutupModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-semibold bg-[#0b9444] hover:bg-[#097a38] text-white transition shadow-2xs cursor-pointer">
                    Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Peringatan Kuota Paket Gratis (Maks. 2 Jadwal) -->
<div id="modalKuota" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200 text-center">
        <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
            </svg>
        </div>
        <h3 class="text-base font-bold text-slate-900">Batas Kuota Paket Gratis Tercapai</h3>
        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
            Paket <strong>Gratis (Trial Dasar)</strong> hanya mendukung maksimal <strong>2 jadwal tanam</strong> aktif. Hapus salah satu jadwal yang ada atau <em>upgrade</em> ke paket berlangganan untuk menambah jadwal tanpa batas.
        </p>
        <div class="mt-5 flex items-center justify-center gap-2.5">
            <button type="button" onclick="tutupModalKuota()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                Tutup
            </button>
            <a href="{{ Route::has('petani.paket') ? route('petani.paket') : '#' }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-[#0b9444] hover:bg-[#097a38] text-white transition shadow-2xs">
                Lihat Paket Langganan
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let dataJadwal = [
        {
            id: 1,
            komoditas: 'Cabai Merah',
            blok: 'Blok A',
            tglTanam: '2026-03-10',
            tglPupuk: '2026-03-25',
            jenisPupuk: 'NPK 16-16-16',
            tglPanen: '2026-06-10',
            faseLabel: 'Fase Vegetatif (12 Hari)'
        },
        {
            id: 2,
            komoditas: 'Tomat',
            blok: 'Blok B',
            tglTanam: '2026-02-01',
            tglPupuk: '2026-03-15',
            jenisPupuk: 'Pupuk Kandang & Urea',
            tglPanen: '2026-04-20',
            faseLabel: 'Fase Generatif / Buah'
        }
    ];

    function renderTabel() {
        const tbody = document.getElementById('tabelJadwalBody');

        if (dataJadwal.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="py-8 text-center text-xs text-slate-400">
                        Belum ada jadwal tanam yang dicatat. Klik "+ Tambah Jadwal Tanam" untuk memulai.
                    </td>
                </tr>`;
            return;
        }

        tbody.innerHTML = dataJadwal.map(item => `
            <tr class="hover:bg-slate-50/70 transition">
                <td class="py-4 px-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-[#0b9444] shrink-0"></span>
                        <span class="font-bold text-slate-800">${item.komoditas} (${item.blok})</span>
                    </div>
                </td>
                <td class="py-4 px-3 font-medium text-slate-600">
                    ${item.tglTanam}
                </td>
                <td class="py-4 px-3">
                    <span class="inline-block px-3 py-1 rounded-md bg-amber-100/75 text-amber-900 font-semibold text-[11px]">
                        ${item.tglPupuk} (${item.jenisPupuk})
                    </span>
                </td>
                <td class="py-4 px-3 font-medium text-slate-600">
                    ${item.tglPanen}
                </td>
                <td class="py-4 px-3">
                    <span class="inline-block px-3 py-1 rounded-full border border-emerald-300 bg-emerald-50/50 text-[#0b9444] font-semibold text-[11px]">
                        ${item.faseLabel}
                    </span>
                </td>
                <td class="py-4 px-3 text-right">
                    <div class="inline-flex items-center gap-2 text-slate-400">
                        <button type="button" onclick="bukaModalEdit(${item.id})" title="Ubah Jadwal" class="p-1.5 rounded-lg hover:bg-slate-100 hover:text-emerald-700 transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>
                        <button type="button" onclick="hapusJadwal(${item.id})" title="Hapus Jadwal" class="p-1.5 rounded-lg hover:bg-red-50 hover:text-red-600 transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    function cekDanBukaModalTambah() {
        if (dataJadwal.length >= 2) {
            const modalKuota = document.getElementById('modalKuota');
            modalKuota.classList.remove('hidden');
            modalKuota.classList.add('flex');
            return;
        }
        bukaModalTambah();
    }

    function tutupModalKuota() {
        const modalKuota = document.getElementById('modalKuota');
        modalKuota.classList.add('hidden');
        modalKuota.classList.remove('flex');
    }

    function bukaModalTambah() {
        document.getElementById('modalTitle').textContent = 'Tambah Jadwal Tanam Baru';
        document.getElementById('editId').value = '';
        document.getElementById('formJadwal').reset();
        const modal = document.getElementById('modalJadwal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function bukaModalEdit(id) {
        const item = dataJadwal.find(d => d.id === id);
        if (!item) return;

        document.getElementById('modalTitle').textContent = 'Ubah Jadwal Tanam';
        document.getElementById('editId').value = item.id;
        document.getElementById('inputKomoditas').value = item.komoditas;
        document.getElementById('inputBlok').value = item.blok;
        document.getElementById('inputTglTanam').value = item.tglTanam;
        document.getElementById('inputTglPupuk').value = item.tglPupuk;
        document.getElementById('inputJenisPupuk').value = item.jenisPupuk;
        document.getElementById('inputTglPanen').value = item.tglPanen;
        document.getElementById('inputFaseLabel').value = item.faseLabel;

        const modal = document.getElementById('modalJadwal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModal() {
        const modal = document.getElementById('modalJadwal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function simpanJadwal(e) {
        e.preventDefault();
        const editId = document.getElementById('editId').value;

        const payload = {
            komoditas: document.getElementById('inputKomoditas').value,
            blok: document.getElementById('inputBlok').value,
            tglTanam: document.getElementById('inputTglTanam').value,
            tglPupuk: document.getElementById('inputTglPupuk').value,
            jenisPupuk: document.getElementById('inputJenisPupuk').value,
            tglPanen: document.getElementById('inputTglPanen').value,
            faseLabel: document.getElementById('inputFaseLabel').value
        };

        if (editId) {
            const idx = dataJadwal.findIndex(d => d.id === parseInt(editId, 10));
            if (idx !== -1) {
                dataJadwal[idx] = { ...dataJadwal[idx], ...payload };
            }
        } else {
            dataJadwal.push({ id: Date.now(), ...payload });
        }

        tutupModal();
        renderTabel();
    }

    function hapusJadwal(id) {
        if (confirm('Hapus jadwal tanam ini?')) {
            dataJadwal = dataJadwal.filter(d => d.id !== id);
            renderTabel();
        }
    }

    renderTabel();
</script>
@endpush 