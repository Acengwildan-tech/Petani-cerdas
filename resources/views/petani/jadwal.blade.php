@extends('petani.layout')

@section('title', 'Jadwal Tani & Komoditas')

@section('content')
<div class="space-y-6">

    <!-- Header Halaman -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-lg font-bold text-slate-900">Pencatatan Komoditas & Jadwal Tani</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola data blok lahan, tanggal mulai tanam, jadwal pemupukan susulan, fase pertumbuhan, serta estimasi masa panen.</p>
        </div>
        <button type="button" onclick="bukaModalTambah()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition shadow-xs shrink-0 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Jadwal Tanam
        </button>
    </div>

    <!-- Ringkasan Kartu Status Budidaya -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Blok Aktif</span>
            <p id="stat-total-blok" class="text-2xl font-extrabold text-slate-900 mt-1">2 Blok Lahan</p>
            <p class="text-xs text-slate-500 mt-0.5">Terdaftar dalam sistem monitoring</p>
        </div>

        <div class="bg-white rounded-2xl border border-emerald-200/80 p-5 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Pemupukan Terdekat</span>
            <p id="stat-pupuk-terdekat" class="text-lg font-bold text-slate-900 mt-1">25 Mar 2026 (NPK)</p>
            <p class="text-xs text-emerald-700 font-medium mt-0.5">Blok A - Cabai Merah</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Estimasi Panen Terdekat</span>
            <p id="stat-panen-terdekat" class="text-lg font-bold text-slate-900 mt-1">20 Apr 2026</p>
            <p class="text-xs text-slate-500 mt-0.5">Blok B - Tomat</p>
        </div>
    </div>

    <!-- Tabel Agenda Komoditas & Jadwal Tani -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
            <div class="flex items-center gap-2">
                <input id="cariJadwal" type="text" onkeyup="filterTabel()" placeholder="Cari blok lahan / komoditas / pupuk..." class="w-full sm:w-72 px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="text-slate-500">Filter Fase:</span>
                <select id="filterFase" onchange="filterTabel()" class="px-3 py-2 border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:border-emerald-500">
                    <option value="">Semua Fase</option>
                    <option value="Vegetatif">Fase Vegetatif</option>
                    <option value="Generatif">Fase Generatif</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-3">Blok Lahan</th>
                        <th class="py-3 px-3">Komoditas</th>
                        <th class="py-3 px-3">Tanggal Tanam</th>
                        <th class="py-3 px-3">Fase Pertumbuhan</th>
                        <th class="py-3 px-3">Jadwal & Jenis Pupuk</th>
                        <th class="py-3 px-3">Estimasi Panen</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelJadwalBody" class="divide-y divide-slate-100 text-sm">
                    <!-- Baris diisi otomatis via JS (mendukung CRUD lengkap di tampilan) -->
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Tambah / Ubah Jadwal Tani -->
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
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Blok Lahan</label>
                    <input type="text" id="inputBlok" required placeholder="Contoh: Blok A" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Komoditas</label>
                    <input type="text" id="inputKomoditas" required placeholder="Contoh: Cabai Merah" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Mulai Tanam</label>
                    <input type="date" id="inputTglTanam" required class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Fase Pertumbuhan</label>
                    <select id="inputFase" required class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                        <option value="Vegetatif">Fase Vegetatif (Pertumbuhan Daun/Batang)</option>
                        <option value="Generatif">Fase Generatif (Pembungaan/Berbuah)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Pemupukan Susulan</label>
                    <input type="date" id="inputTglPupuk" required class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Pupuk</label>
                    <input type="text" id="inputJenisPupuk" required placeholder="Contoh: NPK Mutiara 16-16-16" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status Pemupukan</label>
                    <select id="inputStatusPupuk" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                        <option value="Terjadwal">Terjadwal</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Estimasi Tanggal Panen</label>
                    <input type="date" id="inputTglPanen" required class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="tutupModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white transition shadow-xs cursor-pointer">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Data awal disesuaikan konsisten dengan data lahan Budi Santoso di halaman Penyuluh
    let dataJadwal = [
        {
            id: 1,
            blok: 'Blok A',
            perangkat: 'Arduino #01',
            komoditas: 'Cabai Merah',
            tglTanam: '2026-03-10',
            fase: 'Vegetatif',
            tglPupuk: '2026-03-25',
            jenisPupuk: 'NPK Susulan',
            statusPupuk: 'Terjadwal',
            tglPanen: '2026-06-10'
        },
        {
            id: 2,
            blok: 'Blok B',
            perangkat: 'Arduino #02',
            komoditas: 'Tomat',
            tglTanam: '2026-02-01',
            fase: 'Generatif',
            tglPupuk: '2026-03-15',
            jenisPupuk: 'KCL & Boron',
            statusPupuk: 'Selesai',
            tglPanen: '2026-04-20'
        }
    ];

    function formatTanggalIndo(isoDate) {
        if (!isoDate) return '-';
        const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const [tahun, bln, tgl] = isoDate.split('-');
        return `${tgl} ${bulan[parseInt(bln, 10) - 1]} ${tahun}`;
    }

    function renderTabel() {
        const tbody = document.getElementById('tabelJadwalBody');
        const keyword = document.getElementById('cariJadwal').value.toLowerCase();
        const filterFase = document.getElementById('filterFase').value;

        const hasilFilter = dataJadwal.filter(item => {
            const cocokText = `${item.blok} ${item.komoditas} ${item.jenisPupuk}`.toLowerCase().includes(keyword);
            const cocokFase = filterFase === '' || item.fase === filterFase;
            return cocokText && cocokFase;
        });

        document.getElementById('stat-total-blok').textContent = `${dataJadwal.length} Blok Lahan`;

        if (hasilFilter.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="py-8 text-center text-xs text-slate-400">
                        Tidak ada data jadwal tanam yang ditemukan.
                    </td>
                </tr>`;
            return;
        }

        tbody.innerHTML = hasilFilter.map(item => {
            const isVegetatif = item.fase === 'Vegetatif';
            const badgeFase = isVegetatif
                ? 'bg-emerald-50 text-emerald-700'
                : 'bg-blue-50 text-blue-700';
            const dotColor = isVegetatif ? 'bg-emerald-500' : 'bg-blue-500';
            const badgePupuk = item.statusPupuk === 'Selesai'
                ? 'bg-slate-100 text-slate-600'
                : 'bg-amber-50 text-amber-800 border border-amber-200/70';

            return `
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-3.5 px-3">
                        <p class="font-semibold text-slate-800">${item.blok}</p>
                        <p class="text-[11px] text-slate-400">${item.perangkat || 'Terhubung IoT'}</p>
                    </td>
                    <td class="py-3.5 px-3">
                        <span class="inline-flex items-center gap-1.5 font-medium text-slate-700">
                            <span class="w-2 h-2 rounded-full ${dotColor}"></span>
                            ${item.komoditas}
                        </span>
                    </td>
                    <td class="py-3.5 px-3 text-xs font-medium text-slate-700">
                        ${formatTanggalIndo(item.tglTanam)}
                    </td>
                    <td class="py-3.5 px-3">
                        <span class="inline-block px-2.5 py-0.5 rounded-md ${badgeFase} text-[11px] font-semibold">
                            Fase ${item.fase}
                        </span>
                    </td>
                    <td class="py-3.5 px-3">
                        <div class="inline-flex flex-col gap-0.5 px-2.5 py-1 rounded-md ${badgePupuk} text-xs">
                            <span class="font-semibold">${formatTanggalIndo(item.tglPupuk)} (${item.jenisPupuk})</span>
                            <span class="text-[10px] uppercase tracking-wide opacity-80">Status: ${item.statusPupuk}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-3 text-xs font-semibold text-slate-800">
                        ${formatTanggalIndo(item.tglPanen)}
                    </td>
                    <td class="py-3.5 px-3 text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <button type="button" onclick="bukaModalEdit(${item.id})" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-600 hover:text-emerald-700 text-xs font-medium transition cursor-pointer">
                                Ubah
                            </button>
                            <button type="button" onclick="hapusJadwal(${item.id})" class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white text-xs font-medium transition cursor-pointer">
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function filterTabel() {
        renderTabel();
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

        document.getElementById('modalTitle').textContent = 'Ubah Data Komoditas & Jadwal';
        document.getElementById('editId').value = item.id;
        document.getElementById('inputBlok').value = item.blok;
        document.getElementById('inputKomoditas').value = item.komoditas;
        document.getElementById('inputTglTanam').value = item.tglTanam;
        document.getElementById('inputFase').value = item.fase;
        document.getElementById('inputTglPupuk').value = item.tglPupuk;
        document.getElementById('inputJenisPupuk').value = item.jenisPupuk;
        document.getElementById('inputStatusPupuk').value = item.statusPupuk;
        document.getElementById('inputTglPanen').value = item.tglPanen;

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
            blok: document.getElementById('inputBlok').value,
            komoditas: document.getElementById('inputKomoditas').value,
            tglTanam: document.getElementById('inputTglTanam').value,
            fase: document.getElementById('inputFase').value,
            tglPupuk: document.getElementById('inputTglPupuk').value,
            jenisPupuk: document.getElementById('inputJenisPupuk').value,
            statusPupuk: document.getElementById('inputStatusPupuk').value,
            tglPanen: document.getElementById('inputTglPanen').value
        };

        if (editId) {
            const index = dataJadwal.findIndex(d => d.id === parseInt(editId, 10));
            if (index !== -1) {
                dataJadwal[index] = { ...dataJadwal[index], ...payload };
            }
        } else {
            dataJadwal.push({
                id: Date.now(),
                perangkat: `Arduino #0${dataJadwal.length + 1}`,
                ...payload
            });
        }

        tutupModal();
        renderTabel();
    }

    function hapusJadwal(id) {
        if (confirm('Hapus catatan jadwal komoditas ini?')) {
            dataJadwal = dataJadwal.filter(d => d.id !== id);
            renderTabel();
        }
    }

    // Render data awal saat halaman dimuat
    document.addEventListener('DOMContentLoaded', renderTabel);
</script>
@endpush