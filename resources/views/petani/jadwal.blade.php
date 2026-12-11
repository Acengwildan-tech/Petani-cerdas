@extends('petani.layout')

@section('title', 'Jadwal Tani & Komoditas')

@section('content')
<div class="space-y-6">

@php
    $user = Auth::user();
    $paketUser = strtolower(trim($user->plan ?? $user->paket ?? 'free'));
    $isFreeTrial = in_array($paketUser, ['', 'free', 'gratis', 'trial']);
@endphp

    <!-- 1. Hero Banner -->
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0F8A3C] to-[#16A34A] text-white p-6 sm:p-8 shadow-sm">
        <svg class="hidden sm:block absolute right-6 top-1/2 -translate-y-1/2 w-44 h-44 text-white/10 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66l.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8Z"/>
        </svg>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="space-y-2 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-xs font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Lokasi Lahan: Blok A (Cabai Merah)
                </span>

                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">
                    Jadwal Tani &amp; Pemupukan Lahan 🌱
                </h1>

                <p class="text-sm text-emerald-50 leading-relaxed">
                    Kelola tanggal mulai tanam, pantau fase pertumbuhan tanaman, jadwalkan pemberian pupuk susulan, serta perkirakan masa panen setiap blok lahan Anda.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 self-start md:self-center shrink-0">
                @if ($isFreeTrial)
                    <a href="{{ Route::has('petani.paket') ? route('petani.paket') : '#' }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-bold shadow-xs transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        Upgrade Paket
                    </a>
                @endif

                <div class="bg-white/10 border border-white/20 rounded-xl px-4 py-3">
                    <p class="text-[10px] uppercase tracking-wider text-emerald-100 font-semibold">Status Perangkat IoT</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse"></span>
                        <span class="text-sm font-semibold">Arduino Uno</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Kartu Utama: Agendakan Pemeliharaan Lahan -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-2xs">
        
        <!-- Header Kartu -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-100">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Agendakan Pemeliharaan Lahan</h2>
                    @if ($isFreeTrial)
                        <span id="badgeKuota" class="px-2.5 py-0.5 rounded-full bg-amber-100/80 text-amber-800 text-[11px] font-bold">
                            Kuota Gratis: Maks. 2 Jadwal
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Pilih komoditas &amp; tanggal tanam → sistem isi otomatis estimasi panen, jadwal pupuk &amp; penyemprotan.
                </p>
            </div>

            <button type="button" onclick="cekDanBukaModalTambah()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#0b9444] hover:bg-[#097a38] text-white text-xs font-bold transition shadow-2xs shrink-0 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Jadwal Tanam
            </button>
        </div>

        <!-- Tabel Jadwal Tani -->
        <div class="overflow-x-auto mt-2">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3.5 px-3">Komoditas &amp; Lahan</th>
                        <th class="py-3.5 px-3">Tgl Tanam</th>
                        <th class="py-3.5 px-3">Jadwal &amp; Jenis Pupuk</th>
                        <th class="py-3.5 px-3">Estimasi Panen</th>
                        <th class="py-3.5 px-3">Fase Pertumbuhan</th>
                        <th class="py-3.5 px-3">Status</th>
                        <th class="py-3.5 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelJadwalBody" class="divide-y divide-slate-100 text-xs">
                    @forelse ($jadwalList as $jadwal)
                        <tr class="hover:bg-slate-50/70 transition" data-id="{{ $jadwal->id }}" data-status="{{ $jadwal->status }}" data-tgl-panen="{{ $jadwal->tgl_panen }}">
                            <td class="py-4 px-3">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-[#0b9444] shrink-0"></span>
                                    <span class="font-bold text-slate-800">{{ $jadwal->komoditas }} ({{ $jadwal->blok }})</span>
                                </div>
                            </td>
                            <td class="py-4 px-3 font-medium text-slate-600">
                                {{ \Carbon\Carbon::parse($jadwal->tgl_tanam)->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-4 px-3">
                                <span class="inline-block px-3 py-1 rounded-md bg-amber-100/75 text-amber-900 font-semibold text-[11px]">
                                    {{ \Carbon\Carbon::parse($jadwal->tgl_pupuk)->translatedFormat('d M Y') }} ({{ $jadwal->jenis_pupuk }})
                                </span>
                            </td>
                            <td class="py-4 px-3 font-medium text-slate-600">
                                {{ \Carbon\Carbon::parse($jadwal->tgl_panen)->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-4 px-3">
                                <span class="inline-block px-3 py-1 rounded-full border border-emerald-300 bg-emerald-50/50 text-[#0b9444] font-semibold text-[11px]">
                                    {{ $jadwal->fase_label }}
                                </span>
                            </td>
                            <td class="py-4 px-3">
                                @if($jadwal->status === 'aktif')
                                    <span class="inline-block px-3 py-1 rounded-full border border-sky-300 bg-sky-50/50 text-sky-700 font-semibold text-[11px]">
                                        Aktif
                                    </span>
                                @elseif($jadwal->status === 'siap_panen')
                                    <span class="inline-block px-3 py-1 rounded-full border border-amber-300 bg-amber-50/50 text-amber-700 font-semibold text-[11px] animate-pulse">
                                        Siap Panen
                                    </span>
                                @elseif($jadwal->status === 'dipanen')
                                    <span class="inline-block px-3 py-1 rounded-full border border-emerald-300 bg-emerald-50/50 text-emerald-700 font-semibold text-[11px]">
                                        Dipanen
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-3 text-right">
                                <div class="inline-flex items-center gap-2 text-slate-400">
                                    @if($jadwal->status === 'siap_panen')
                                        <a href="{{ route('petani.jadwal.panen', $jadwal->id) }}" title="Input Hasil Panen" class="p-1.5 rounded-lg bg-amber-100 text-amber-700 hover:bg-amber-200 transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                                            </svg>
                                        </a>
                                    @elseif($jadwal->status === 'dipanen')
                                        <span class="p-1.5 rounded-lg bg-emerald-100 text-emerald-700 cursor-default" title="Sudah dipanen">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </span>
                                    @else
                                        <button type="button" onclick="bukaModalEdit({{ $jadwal->id }})" title="Ubah Jadwal" class="p-1.5 rounded-lg hover:bg-slate-100 hover:text-emerald-700 transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                    @endif
                                    @if($jadwal->status !== 'dipanen')
                                        <button type="button" onclick="hapusJadwal({{ $jadwal->id }})" title="Hapus Jadwal" class="p-1.5 rounded-lg hover:bg-red-50 hover:text-red-600 transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-xs text-slate-400">
                                Belum ada jadwal tanam yang dicatat. Klik "+ Tambah Jadwal Tanam" untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

<!-- Modal Tambah / Ubah Jadwal Tanam -->
<div id="modalJadwal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl border-0 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4 sticky top-0 bg-white z-10">
            <h3 id="modalTitle" class="text-base font-bold text-slate-900">Tambah Jadwal Tanam Baru</h3>
            <button type="button" onclick="tutupModal()" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="formJadwal" onsubmit="simpanJadwal(event)" class="space-y-4">
            <input type="hidden" id="editId" value="">
            <input type="hidden" id="formAction" value="">

            <!-- Step 1: Komoditas & Blok -->
            <div class="border-b border-slate-100 pb-4">
                <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">1. Pilih Komoditas & Blok</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Komoditas <span class="text-red-500">*</span></label>
                        <select id="inputKomoditas" required onchange="isiOtomatisJadwal()" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 bg-white">
                            <option value="">-- Pilih Komoditas --</option>
                            @foreach ($komoditasConfig as $key => $komoditas)
                                <option value="{{ $key }}" data-durasi="{{ $komoditas['durasi_panen_hari'] }}" data-ikon="{{ $komoditas['ikon'] }}">
                                    {{ $komoditas['ikon'] }} {{ $komoditas['nama'] }} ({{ $komoditas['durasi_panen_hari'] }} hari)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Blok Lahan <span class="text-red-500">*</span></label>
                        <input type="text" id="inputBlok" required placeholder="Contoh: Blok A" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                    </div>
                </div>
            </div>

            <!-- Step 2: Tanggal Tanam (Trigger Auto-fill) -->
            <div class="border-b border-slate-100 pb-4">
                <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">2. Tanggal Tanam (Otomatis Isi Jadwal)</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Tanam <span class="text-red-500">*</span></label>
                        <input type="date" id="inputTglTanam" required onchange="isiOtomatisJadwal()" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Estimasi Panen (Otomatis)</label>
                        <input type="date" id="inputTglPanen" required readonly class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg bg-slate-50 text-emerald-700 font-semibold cursor-not-allowed">
                        <p class="text-[10px] text-slate-400 mt-1" id="infoPanen">Pilih komoditas & tanggal tanam terlebih dahulu</p>
                    </div>
                </div>
            </div>

            <!-- Step 3: Jadwal Pemupukan (Multiple) -->
            <div class="border-b border-slate-100 pb-4" id="sectionPemupukan" style="display: none;">
                <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">3. Jadwal Pemupukan (Otomatis dari Komoditas)</h4>
                <div id="daftarPemupukan" class="space-y-2"></div>
                <p class="text-[10px] text-slate-500 mt-2">Tanggal & jenis pupuk diisi otomatis. Bisa diedit manual jika perlu.</p>
            </div>

            <!-- Step 4: Jadwal Penyemprotan (Multiple) -->
            <div class="border-b border-slate-100 pb-4" id="sectionPenyemprotan" style="display: none;">
                <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">4. Jadwal Penyemprotan Pestisida (Otomatis dari Komoditas)</h4>
                <div id="daftarPenyemprotan" class="space-y-2"></div>
                <p class="text-[10px] text-slate-500 mt-2">Jadwal penyemprotan hama/penyakit otomatis. Bisa diedit manual jika perlu.</p>
            </div>

            <!-- Step 5: Fase Pertumbuhan (Multiple) -->
            <div class="border-b border-slate-100 pb-4" id="sectionFase" style="display: none;">
                <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">5. Fase Pertumbuhan (Otomatis dari Komoditas)</h4>
                <div id="daftarFase" class="space-y-2"></div>
                <p class="text-[10px] text-slate-500 mt-2">Fase pertumbuhan otomatis. Pilih fase utama untuk ditampilkan di tabel.</p>
            </div>

            <!-- Hidden fields for submit -->
            <input type="hidden" id="inputTglPupuk" name="tgl_pupuk" value="">
            <input type="hidden" id="inputJenisPupuk" name="jenis_pupuk" value="">
            <input type="hidden" id="inputFaseLabel" name="fase_label" value="">
            <input type="hidden" id="inputPemupukanDetail" name="pemupukan_detail" value="">
            <input type="hidden" id="inputPenyemprotanDetail" name="penyemprotan_detail" value="">
            <input type="hidden" id="inputFaseDetail" name="fase_detail" value="">

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100 sticky bottom-0 bg-white py-3">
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

<!-- Modal Peringatan Kuota Paket Gratis -->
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

@php
    $formattedJadwal = $jadwalList->map(function ($item) {
        return [
            'id' => $item->id,
            'komoditas' => $item->komoditas,
            'blok' => $item->blok,
            'tgl_tanam' => $item->tgl_tanam,
            'tgl_pupuk' => $item->tgl_pupuk,
            'jenis_pupuk' => $item->jenis_pupuk,
            'tgl_panen' => $item->tgl_panen,
            'fase_label' => $item->fase_label,
            'status' => $item->status,
        ];
    })->values();
    
    $komoditasJson = json_encode($komoditasConfig);
@endphp

@push('scripts')
<script>
    const jadwalData = @json($formattedJadwal);
    const komoditasConfig = @json($komoditasConfig);

    function cekDanBukaModalTambah() {
        const aktifCount = jadwalData.filter(d => d.status !== 'dipanen').length;
        if (aktifCount >= 2) {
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
        document.getElementById('formAction').value = 'store';
        document.getElementById('formJadwal').reset();
        
        // Hide auto-filled sections
        document.getElementById('sectionPemupukan').style.display = 'none';
        document.getElementById('sectionPenyemprotan').style.display = 'none';
        document.getElementById('sectionFase').style.display = 'none';
        
        const modal = document.getElementById('modalJadwal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function bukaModalEdit(id) {
        const item = jadwalData.find(d => d.id === id);
        if (!item) return;

        document.getElementById('modalTitle').textContent = 'Ubah Jadwal Tanam';
        document.getElementById('editId').value = item.id;
        document.getElementById('formAction').value = 'update';
        document.getElementById('inputKomoditas').value = item.komoditas;
        document.getElementById('inputBlok').value = item.blok;
        document.getElementById('inputTglTanam').value = item.tgl_tanam;
        document.getElementById('inputTglPupuk').value = item.tgl_pupuk;
        document.getElementById('inputJenisPupuk').value = item.jenis_pupuk;
        document.getElementById('inputTglPanen').value = item.tgl_panen;
        document.getElementById('inputFaseLabel').value = item.fase_label;
        document.getElementById('inputFaseLabel').value = item.fase_label;

        const modal = document.getElementById('modalJadwal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModal() {
        const modal = document.getElementById('modalJadwal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // ============ AUTO-FILL LOGIC ============
    function isiOtomatisJadwal() {
        const komoditasKey = document.getElementById('inputKomoditas').value;
        const tglTanam = document.getElementById('inputTglTanam').value;
        
        if (!komoditasKey || !tglTanam) {
            // Reset fields
            document.getElementById('inputTglPanen').value = '';
            document.getElementById('infoPanen').textContent = 'Pilih komoditas & tanggal tanam terlebih dahulu';
            document.getElementById('sectionPemupukan').style.display = 'none';
            document.getElementById('sectionPenyemprotan').style.display = 'none';
            document.getElementById('sectionFase').style.display = 'none';
            return;
        }

        const config = komoditasConfig[komoditasKey];
        if (!config) return;

        const tglTanamDate = new Date(tglTanam);
        
        // 1. Hitung Estimasi Panen
        const tglPanenDate = new Date(tglTanamDate);
        tglPanenDate.setDate(tglTanamDate.getDate() + config.durasi_panen_hari);
        document.getElementById('inputTglPanen').value = formatDateInput(tglPanenDate);
        document.getElementById('infoPanen').textContent = `${config.ikon} ${config.nama}: Panen ~${config.durasi_panen_hari} hari setelah tanam`;

        // 2. Generate Pemupukan
        generatePemupukan(config.pemupukan, tglTanamDate);
        document.getElementById('sectionPemupukan').style.display = 'block';

        // 3. Generate Penyemprotan
        generatePenyemprotan(config.penyemprotan, tglTanamDate);
        document.getElementById('sectionPenyemprotan').style.display = 'block';

        // 4. Generate Fase
        generateFase(config.fase, tglTanamDate);
        document.getElementById('sectionFase').style.display = 'block';

        // 5. Set default values for hidden fields (first fertilization as main)
        if (config.pemupukan.length > 0) {
            const firstPupuk = config.pemupukan[0];
            const firstPupukDate = new Date(tglTanamDate);
            firstPupukDate.setDate(tglTanamDate.getDate() + firstPupuk.hst);
            document.getElementById('inputTglPupuk').value = formatDateInput(firstPupukDate);
            document.getElementById('inputJenisPupuk').value = firstPupuk.jenis;
        }

        // Set first fase as default
        if (config.fase) {
            const firstFaseKey = Object.keys(config.fase)[0];
            document.getElementById('inputFaseLabel').value = config.fase[firstFaseKey].label;
        }
    }

    function generatePemupukan(pemupukanList, tglTanamDate) {
        const container = document.getElementById('daftarPemupukan');
        container.innerHTML = '';
        
        const pemupukanDetail = [];
        
        pemupukanList.forEach((pupuk, index) => {
            const tglPupuk = new Date(tglTanamDate);
            tglPupuk.setDate(tglTanamDate.getDate() + pupuk.hst);
            
            const div = document.createElement('div');
            div.className = 'bg-amber-50/50 border border-amber-200 rounded-lg p-3';
            div.innerHTML = `
                <div class="flex items-start gap-2">
                    <span class="w-5 h-5 flex-shrink-0 mt-0.5 text-amber-700 font-bold text-xs">${index + 1}</span>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <input type="date" class="pupuk-tgl px-2 py-1 text-xs border border-amber-300 rounded bg-white" value="${formatDateInput(tglPupuk)}" data-index="${index}">
                            <input type="text" class="pupuk-jenis px-2 py-1 text-xs border border-amber-300 rounded bg-white flex-1 min-w-[120px]" value="${pupuk.jenis}" data-index="${index}">
                            <input type="text" class="pupuk-dosis px-2 py-1 text-xs border border-amber-300 rounded bg-white w-[80px]" value="${pupuk.dosis}" data-index="${index}">
                        </div>
                        <p class="text-[10px] text-amber-700 mt-1">${pupuk.catatan}</p>
                    </div>
                </div>
            `;
            container.appendChild(div);
            
            pemupukanDetail.push({
                hst: pupuk.hst,
                tgl: formatDateInput(tglPupuk),
                jenis: pupuk.jenis,
                dosis: pupuk.dosis,
                catatan: pupuk.catatan
            });
        });
        
        document.getElementById('inputPemupukanDetail').value = JSON.stringify(pemupukanDetail);
        
        // Add event listeners for changes
        container.querySelectorAll('input').forEach(input => {
            input.addEventListener('change', updatePemupukanDetail);
        });
    }

    function updatePemupukanDetail() {
        const pemupukanDetail = [];
        document.querySelectorAll('#daftarPemupukan > div').forEach((div, index) => {
            const tgl = div.querySelector('.pupuk-tgl').value;
            const jenis = div.querySelector('.pupuk-jenis').value;
            const dosis = div.querySelector('.pupuk-dosis').value;
            pemupukanDetail.push({ tgl, jenis, dosis, index });
        });
        document.getElementById('inputPemupukanDetail').value = JSON.stringify(pemupukanDetail);
        
        // Update main hidden fields with first entry
        if (pemupukanDetail.length > 0) {
            document.getElementById('inputTglPupuk').value = pemupukanDetail[0].tgl;
            document.getElementById('inputJenisPupuk').value = pemupukanDetail[0].jenis;
        }
    }

    function generatePenyemprotan(penyemprotanList, tglTanamDate) {
        const container = document.getElementById('daftarPenyemprotan');
        container.innerHTML = '';
        
        const penyemprotanDetail = [];
        
        penyemprotanList.forEach((semprot, index) => {
            const tglSemprot = new Date(tglTanamDate);
            tglSemprot.setDate(tglTanamDate.getDate() + semprot.hst);
            
            const div = document.createElement('div');
            div.className = 'bg-red-50/50 border border-red-200 rounded-lg p-3';
            div.innerHTML = `
                <div class="flex items-start gap-2">
                    <span class="w-5 h-5 flex-shrink-0 mt-0.5 text-red-700 font-bold text-xs">${index + 1}</span>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <input type="date" class="semprot-tgl px-2 py-1 text-xs border border-red-300 rounded bg-white" value="${formatDateInput(tglSemprot)}" data-index="${index}">
                            <input type="text" class="semprot-jenis px-2 py-1 text-xs border border-red-300 rounded bg-white flex-1 min-w-[130px]" value="${semprot.jenis}" data-index="${index}">
                        </div>
                        <div class="flex items-center gap-2 flex-wrap mt-1">
                            <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded text-[10px]">${semprot.target}</span>
                            <span class="text-[10px] text-red-700">${semprot.catatan}</span>
                        </div>
                    </div>
                </div>
            `;
            container.appendChild(div);
            
            penyemprotanDetail.push({
                hst: semprot.hst,
                tgl: formatDateInput(tglSemprot),
                jenis: semprot.jenis,
                target: semprot.target,
                catatan: semprot.catatan
            });
        });
        
        document.getElementById('inputPenyemprotanDetail').value = JSON.stringify(penyemprotanDetail);
    }

    function generateFase(faseObj, tglTanamDate) {
        const container = document.getElementById('daftarFase');
        container.innerHTML = '';
        
        const faseDetail = [];
        let faseIndex = 0;
        
        Object.entries(faseObj).forEach(([key, fase]) => {
            const tglMulai = new Date(tglTanamDate);
            tglMulai.setDate(tglTanamDate.getDate() + fase.mulai_hst - 1);
            
            const tglSelesai = new Date(tglTanamDate);
            tglSelesai.setDate(tglTanamDate.getDate() + fase.selesai_hst - 1);
            
            const div = document.createElement('div');
            div.className = 'bg-emerald-50/50 border border-emerald-200 rounded-lg p-3';
            div.innerHTML = `
                <div class="flex items-center gap-2">
                    <input type="radio" name="fase_utama" value="${key}" class="fase-radio text-emerald-600" ${faseIndex === 0 ? 'checked' : ''} data-index="${faseIndex}">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-semibold text-emerald-800 text-xs">${fase.label}</span>
                            <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 rounded text-[10px]">${formatDateInput(tglMulai)} - ${formatDateInput(tglSelesai)}</span>
                        </div>
                        <p class="text-[10px] text-emerald-700 mt-0.5">HST ${fase.mulai_hst} - ${fase.selesai_hst}</p>
                    </div>
                </div>
            `;
            container.appendChild(div);
            
            faseDetail.push({
                key: key,
                label: fase.label,
                mulai_hst: fase.mulai_hst,
                selesai_hst: fase.selesai_hst,
                tgl_mulai: formatDateInput(tglMulai),
                tgl_selesai: formatDateInput(tglSelesai)
            });
            
            faseIndex++;
        });
        
        document.getElementById('inputFaseDetail').value = JSON.stringify(faseDetail);
        
        // Update hidden field when radio changes
        container.querySelectorAll('.fase-radio').forEach(radio => {
            radio.addEventListener('change', function() {
                const selectedFase = faseDetail.find(f => f.key === this.value);
                if (selectedFase) {
                    document.getElementById('inputFaseLabel').value = selectedFase.label;
                }
            });
        });
    }

    function formatDateInput(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    async function simpanJadwal(e) {
        e.preventDefault();
        const editId = document.getElementById('editId').value;
        const action = document.getElementById('formAction').value;

        const payload = {
            komoditas: document.getElementById('inputKomoditas').value,
            blok: document.getElementById('inputBlok').value,
            tgl_tanam: document.getElementById('inputTglTanam').value,
            tgl_pupuk: document.getElementById('inputTglPupuk').value,
            jenis_pupuk: document.getElementById('inputJenisPupuk').value,
            tgl_panen: document.getElementById('inputTglPanen').value,
            fase_label: document.getElementById('inputFaseLabel').value,
            pemupukan_detail: document.getElementById('inputPemupukanDetail').value,
            penyemprotan_detail: document.getElementById('inputPenyemprotanDetail').value,
            fase_detail: document.getElementById('inputFaseDetail').value
        };

        // Validate required fields
        if (!payload.komoditas || !payload.blok || !payload.tgl_tanam || !payload.tgl_panen) {
            alert('Harap isi komoditas, blok, tanggal tanam, dan estimasi panen');
            return;
        }

        const url = action === 'update' 
            ? '{{ route('petani.jadwal.update', ':id') }}'.replace(':id', editId)
            : '{{ route('petani.jadwal.store') }}';
        
        const method = action === 'update' ? 'PUT' : 'POST';

        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const data = await response.json();

            if (response.ok) {
                tutupModal();
                window.location.reload();
            } else {
                alert(data.message || 'Terjadi kesalahan saat menyimpan jadwal');
            }
        } catch (error) {
            console.error(error);
            alert('Terjadi kesalahan jaringan');
        }
    }

    async function hapusJadwal(id) {
        if (!confirm('Hapus jadwal tanam ini?')) return;

        try {
            const response = await fetch('{{ route('petani.jadwal.destroy', ':id') }}'.replace(':id', id), {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (response.ok) {
                window.location.reload();
            } else {
                alert(data.message || 'Terjadi kesalahan saat menghapus jadwal');
            }
        } catch (error) {
            console.error(error);
            alert('Terjadi kesalahan jaringan');
        }
    }
</script>
@endpush