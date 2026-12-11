@extends('penyuluh.layout')

@section('title', 'Riwayat Anjuran')

@section('content')
  @php
    $daftarRekomendasi = $rekomendasiList ?? [];
    $daftarTarget = $targetOptions ?? [
      'Budi Santoso (Blok A - Cabai Merah)',
      'Budi Santoso (Blok B - Tomat)',
      'Dedi Supriadi (Blok C - Cabai Rawit)',
    ];
    $daftarKategori = $kategoriOptions ?? [
      'Anjuran Dosis Pemupukan',
      'Saran Penanganan Hama & Pestisida',
      'Evaluasi Kelembapan & Penyiraman',
    ];

    $defaultTarget = request('petani')
      ? request('petani') . (request('lahan') ? ' (' . request('lahan') . ')' : '')
      : ($daftarTarget[0] ?? 'Budi Santoso (Blok A - Cabai Merah)');

    if ($defaultTarget && ! in_array($defaultTarget, $daftarTarget, true)) {
      array_unshift($daftarTarget, $defaultTarget);
    }

    $selectedTarget = old('target', $defaultTarget);
    $selectedKategori = old('kategori', $daftarKategori[0] ?? 'Anjuran Dosis Pemupukan');
    $openCreateOnLoad = request()->filled('petani') || request()->boolean('buat') || $errors->any();
    $totalAnjuran = count($daftarRekomendasi);
  @endphp

  <!-- HERO BANNER HIJAU (Khusus Halaman Riwayat Anjuran) -->
  <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0F8A3C] to-[#16A34A] text-white p-6 sm:p-8 shadow-sm">
    <svg class="hidden sm:block absolute right-6 top-1/2 -translate-y-1/2 w-44 h-44 text-white/10 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
      <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66l.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8Z"/>
    </svg>

    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div class="space-y-2 max-w-2xl">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-xs font-medium">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          Arsip Rekomendasi & Pendampingan Lapangan
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Catatan &amp; Riwayat Anjuran Penyuluh 📋</h1>
        <p class="text-sm text-emerald-50 leading-relaxed">
          Kelola catatan anjuran dosis pemupukan, penanganan hama, dan evaluasi kelembapan lahan yang telah dikirimkan kepada petani binaan.
        </p>
      </div>

      <div class="self-start md:self-center bg-white/10 border border-white/20 rounded-xl px-4 py-3 shrink-0">
        <p class="text-[10px] uppercase tracking-wider text-emerald-100 font-semibold">Total Rekomendasi</p>
        <div class="flex items-center gap-2 mt-1">
          <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse"></span>
          <span class="text-sm font-semibold">{{ $totalAnjuran }} Catatan Terkirim</span>
        </div>
      </div>
    </div>
  </section>

  <!-- RIWAYAT ANJURAN PENYULUH -->
  <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
      <div>
        <h2 class="text-lg font-bold text-slate-900">Daftar Catatan & Rekomendasi Terkirim</h2>
        <p class="text-xs text-slate-500 mt-0.5">Perbarui isi dosis perawatan atau kirimkan catatan baru langsung ke blok lahan petani.</p>
      </div>
      <button
        type="button"
        onclick="bukaModalTambah()"
        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition shadow-2xs shrink-0 cursor-pointer"
      >
        + Buat Catatan Baru
      </button>
    </div>

    <div id="listRekomendasi" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @forelse ($daftarRekomendasi as $rek)
        @php
          $sudahDiterapkan = (bool) ($rek['sudah_diterapkan'] ?? false);
        @endphp
        <div id="card-rek-{{ $rek['id'] }}" class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col justify-between gap-3">
          <div>
            <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
              <span class="font-semibold text-emerald-700 rek-target">Untuk: {{ $rek['target'] }}</span>
              <span class="text-slate-400 shrink-0">{{ $rek['waktu'] }}</span>
            </div>
            <div class="flex flex-wrap items-center gap-2 mb-1.5">
              <p class="text-xs font-semibold text-slate-800 rek-kategori">{{ $rek['kategori'] }}</p>
              @if ($sudahDiterapkan)
                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-semibold">
                  &#10003; Sudah Diterapkan
                </span>
              @else
                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10px] font-semibold">
                  Menunggu Diterapkan
                </span>
              @endif
            </div>
            <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line rek-pesan">{{ $rek['pesan'] }}</p>
          </div>

          <!-- AKSI CRUD (EDIT & HAPUS) PER ITEM ANJURAN -->
          <div class="pt-2.5 border-t border-slate-200/70 flex items-center justify-end gap-2">
            <button
              type="button"
              data-id="{{ $rek['id'] }}"
              data-target="{{ $rek['target'] }}"
              data-kategori="{{ $rek['kategori'] }}"
              data-pesan="{{ $rek['pesan'] }}"
              onclick="bukaModalEdit(this)"
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 text-[11px] font-semibold transition cursor-pointer"
            >
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
              </svg>
              Edit
            </button>

            <form
              method="POST"
              action="{{ route('rekomendasi.destroy', $rek['id']) }}"
              onsubmit="return confirm('Yakin ingin menghapus catatan anjuran ini?')"
              class="inline"
            >
              @csrf
              @method('DELETE')
              <button
                type="submit"
                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-[11px] font-semibold transition cursor-pointer"
              >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Hapus
              </button>
            </form>
          </div>
        </div>
      @empty
        <div id="emptyState" class="col-span-full text-center py-8 text-xs text-slate-400">
          Belum ada catatan anjuran yang dikirim. Klik "+ Buat Catatan Baru" atau "+ Beri Catatan" pada halaman Petani Binaan untuk menambahkan.
        </div>
      @endforelse
    </div>
  </section>
@endsection

@push('scripts')
  <!-- MODAL CREATE & EDIT ANJURAN (Diletakkan di luar <main> agar backdrop full-screen tanpa pinggiran putih) -->
  <div id="modalRekomendasi" onclick="if (event.target === this) tutupModal()" class="{{ $openCreateOnLoad ? 'flex' : 'hidden' }} fixed inset-0 z-[999] items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
      <div class="flex items-center justify-between mb-4">
        <h3 id="modalTitle" class="text-base font-bold text-slate-900">
          Kirim Catatan &amp; Anjuran Baru
        </h3>
        <button type="button" onclick="tutupModal()" class="text-slate-400 hover:text-slate-600 text-lg font-bold cursor-pointer">×</button>
      </div>

      <form id="formRekomendasi" method="POST" action="{{ route('rekomendasi.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" id="formMethod" name="_method" value="POST">
        <input type="hidden" id="editId" value="">

        <div>
          <label for="inputTarget" class="block text-xs font-semibold text-slate-700 mb-1">Petani &amp; Lahan Tujuan</label>
          <select id="inputTarget" name="target" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-500">
            @foreach ($daftarTarget as $targetOption)
              <option value="{{ $targetOption }}" {{ $selectedTarget === $targetOption ? 'selected' : '' }}>
                {{ $targetOption }}
              </option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="inputKategori" class="block text-xs font-semibold text-slate-700 mb-1">Kategori Anjuran</label>
          <select id="inputKategori" name="kategori" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-500">
            @foreach ($daftarKategori as $kategoriOption)
              <option value="{{ $kategoriOption }}" {{ $selectedKategori === $kategoriOption ? 'selected' : '' }}>
                {{ $kategoriOption }}
              </option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="inputPesan" class="block text-xs font-semibold text-slate-700 mb-1">Isi Catatan / Dosis Perawatan</label>
          <textarea id="inputPesan" name="pesan" rows="4" required placeholder="Tuliskan rekomendasi dosis pupuk, saran penyiraman, atau penanganan hama..." class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-500">{{ old('pesan') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-2 pt-2">
          <button type="button" onclick="tutupModal()" class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">
            Batal
          </button>
          <button type="submit" id="btnSubmitModal" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">
            Kirim ke Petani
          </button>
        </div>
      </form>
    </div>
  </div>

<script>
  const modal = document.getElementById('modalRekomendasi');
  const form = document.getElementById('formRekomendasi');
  const storeUrl = "{{ route('rekomendasi.store') }}";
  const updateUrlTemplate = "{{ route('rekomendasi.update', ['id' => '__ID__']) }}";
  const defaultTarget = @json($defaultTarget);

  function ensureSelectOption(selectEl, value) {
    if (!value) return;
    const exists = Array.from(selectEl.options).some((opt) => opt.value === value);
    if (!exists) {
      const option = document.createElement('option');
      option.value = value;
      option.textContent = value;
      selectEl.appendChild(option);
    }
    selectEl.value = value;
  }

  function bukaModalTambah() {
    document.getElementById('modalTitle').innerText = 'Kirim Catatan & Anjuran Baru';
    document.getElementById('btnSubmitModal').innerText = 'Kirim ke Petani';
    document.getElementById('editId').value = '';
    document.getElementById('formMethod').value = 'POST';
    ensureSelectOption(document.getElementById('inputTarget'), defaultTarget);
    document.getElementById('inputKategori').selectedIndex = 0;
    document.getElementById('inputPesan').value = '';
    form.action = storeUrl;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function bukaModalEdit(button) {
    const { id, target, kategori, pesan } = button.dataset;

    document.getElementById('modalTitle').innerText = 'Edit Catatan Penyuluh';
    document.getElementById('btnSubmitModal').innerText = 'Simpan Perubahan';
    document.getElementById('editId').value = id;
    document.getElementById('formMethod').value = 'PUT';

    ensureSelectOption(document.getElementById('inputTarget'), target);
    ensureSelectOption(document.getElementById('inputKategori'), kategori);
    document.getElementById('inputPesan').value = pesan || '';
    form.action = updateUrlTemplate.replace('__ID__', encodeURIComponent(id));

    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function tutupModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }
</script>
@endpush