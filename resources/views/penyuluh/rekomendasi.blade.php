@extends('penyuluh.layout')

@section('title', 'Rekomendasi & Dosis')

@section('content')
  @php
    $daftarRekomendasi = $rekomendasiList ?? [
      [
        'target' => 'Budi Santoso (Blok A - Cabai Merah)',
        'waktu' => 'Hari ini, 08:30',
        'kategori' => 'Anjuran Dosis Pemupukan NPK Susulan',
        'pesan' => 'Kelembapan tanah sempat turun ke 45%. Pastikan penyiraman otomatis mencapai 70% terlebih dahulu sebelum aplikasi pupuk NPK 16-16-16 dengan dosis 10 gram/tanaman pada jadwal 25 Maret.',
      ],
      [
        'target' => 'Budi Santoso (Blok B - Tomat)',
        'waktu' => 'Kemarin',
        'kategori' => 'Saran Pencegahan Hama Fase Generatif',
        'pesan' => 'Tanaman sudah masuk fase berbuah. Lakukan penyemprotan pestisida organik melalui Jalur 2 (Manual) pada sore hari dan pastikan area lahan steril dari warga sebelum menekan saklar.',
      ],
    ];

    $defaultTarget = request('petani')
      ? request('petani') . ' (' . request('lahan') . ')'
      : 'Budi Santoso (Blok A - Cabai Merah)';
  @endphp

  <!-- RIWAYAT CATATAN & REKOMENDASI PENYULUH -->
  <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
      <div>
        <h1 class="text-lg font-bold text-slate-900">Catatan & Anjuran Dosis Pemupukan</h1>
        <p class="text-xs text-slate-500 mt-0.5">Catatan ini langsung tampil pada halaman Laporan milik masing-masing petani.</p>
      </div>
      <button
        type="button"
        onclick="bukaModalRekomendasi('{{ $defaultTarget }}')"
        class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition self-start"
      >
        + Tulis Rekomendasi Baru
      </button>
    </div>

    <div id="listRekomendasi" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @foreach ($daftarRekomendasi as $rek)
        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50">
          <div class="flex items-center justify-between text-xs mb-1.5">
            <span class="font-semibold text-emerald-700">Untuk: {{ $rek['target'] }}</span>
            <span class="text-slate-400">{{ $rek['waktu'] }}</span>
          </div>
          <p class="text-xs font-semibold text-slate-800 mb-1">{{ $rek['kategori'] }}</p>
          <p class="text-xs text-slate-600 leading-relaxed">{{ $rek['pesan'] }}</p>
        </div>
      @endforeach
    </div>
  </section>

  <!-- MODAL INPUT CATATAN & ANJURAN DOSIS -->
  <div id="modalRekomendasi" class="{{ request('petani') ? 'flex' : 'hidden' }} fixed inset-0 z-50 items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-base font-bold text-slate-900">Kirim Catatan & Rekomendasi</h3>
        <button type="button" onclick="tutupModal()" class="text-slate-400 hover:text-slate-600 text-lg font-bold">×</button>
      </div>

      <form id="formRekomendasi" method="POST" action="{{ Route::has('rekomendasi.store') ? route('rekomendasi.store') : '#' }}" class="space-y-4">
        @csrf
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Petani & Lahan Tujuan</label>
          <select id="inputTarget" name="target" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-500">
            <option value="Budi Santoso (Blok A - Cabai Merah)" {{ $defaultTarget === 'Budi Santoso (Blok A - Cabai Merah)' ? 'selected' : '' }}>Budi Santoso (Blok A - Cabai Merah)</option>
            <option value="Budi Santoso (Blok B - Tomat)" {{ $defaultTarget === 'Budi Santoso (Blok B - Tomat)' ? 'selected' : '' }}>Budi Santoso (Blok B - Tomat)</option>
            <option value="Dedi Supriadi (Blok C - Cabai Rawit)" {{ $defaultTarget === 'Dedi Supriadi (Blok C - Cabai Rawit)' ? 'selected' : '' }}>Dedi Supriadi (Blok C - Cabai Rawit)</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Rekomendasi</label>
          <select id="inputKategori" name="kategori" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-500">
            <option value="Anjuran Dosis Pemupukan">Anjuran Dosis Pemupukan</option>
            <option value="Saran Penanganan Hama & Pestisida">Saran Penanganan Hama & Pestisida</option>
            <option value="Evaluasi Kelembapan & Penyiraman">Evaluasi Kelembapan & Penyiraman</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Isi Catatan / Dosis Perawatan</label>
          <textarea id="inputPesan" name="pesan" rows="4" required placeholder="Tuliskan rekomendasi dosis pupuk, saran penyiraman, atau penanganan hama..." class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-500"></textarea>
        </div>

        <div class="flex items-center justify-end gap-2 pt-2">
          <button type="button" onclick="tutupModal()" class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-medium text-slate-600 hover:bg-slate-50">
            Batal
          </button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
            Kirim ke Petani
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const modal = document.getElementById('modalRekomendasi');

  function bukaModalRekomendasi(targetDefault) {
    if (targetDefault) {
      document.getElementById('inputTarget').value = targetDefault;
    }
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function tutupModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }
</script>
@endpush