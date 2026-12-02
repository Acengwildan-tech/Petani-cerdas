@extends('penyuluh.layout')

@section('title', 'Riwayat Anjuran')

@section('content')
  @php
    $daftarRekomendasi = $rekomendasiList ?? [
      [
        'id' => 1,
        'target' => 'Budi Santoso (Blok A - Cabai Merah)',
        'waktu' => 'Hari ini, 08:30',
        'kategori' => 'Anjuran Dosis Pemupukan',
        'pesan' => 'Kelembapan tanah sempat turun ke 45%. Pastikan penyiraman otomatis mencapai 70% terlebih dahulu sebelum aplikasi pupuk NPK 16-16-16 dengan dosis 10 gram/tanaman pada jadwal 25 Maret.',
      ],
      [
        'id' => 2,
        'target' => 'Budi Santoso (Blok B - Tomat)',
        'waktu' => 'Kemarin',
        'kategori' => 'Saran Penanganan Hama & Pestisida',
        'pesan' => 'Tanaman sudah masuk fase berbuah. Lakukan penyemprotan pestisida organik melalui Jalur 2 (Manual) pada sore hari dan pastikan area lahan steril dari warga sebelum menekan saklar.',
      ],
    ];

    $defaultTarget = request('petani')
      ? request('petani') . ' (' . request('lahan') . ')'
      : 'Budi Santoso (Blok A - Cabai Merah)';
  @endphp

  <!-- RIWAYAT ANJURAN PENYULUH -->
  <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
    <div class="mb-5">
      <h1 class="text-lg font-bold text-slate-900">Riwayat Anjuran</h1>
      <p class="text-xs text-slate-500 mt-0.5">Daftar catatan, anjuran dosis pemupukan, dan saran perawatan yang telah dikirim ke petani binaan.</p>
    </div>

    <div id="listRekomendasi" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @forelse ($daftarRekomendasi as $rek)
        <div id="card-rek-{{ $rek['id'] }}" class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col justify-between gap-3">
          <div>
            <div class="flex items-center justify-between text-xs mb-1.5">
              <span class="font-semibold text-emerald-700 rek-target">Untuk: {{ $rek['target'] }}</span>
              <span class="text-slate-400">{{ $rek['waktu'] }}</span>
            </div>
            <p class="text-xs font-semibold text-slate-800 mb-1 rek-kategori">{{ $rek['kategori'] }}</p>
            <p class="text-xs text-slate-600 leading-relaxed rek-pesan">{{ $rek['pesan'] }}</p>
          </div>

          <!-- AKSI CRUD (EDIT & HAPUS) PER ITEM ANJURAN -->
          <div class="pt-2.5 border-t border-slate-200/70 flex items-center justify-end gap-2">
            <button
              type="button"
              onclick="bukaModalEdit('{{ $rek['id'] }}', '{{ addslashes($rek['target']) }}', '{{ addslashes($rek['kategori']) }}', '{{ addslashes($rek['pesan']) }}')"
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 text-[11px] font-semibold transition"
            >
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
              </svg>
              Edit
            </button>

            <form
              method="POST"
              action="{{ Route::has('rekomendasi.destroy') ? route('rekomendasi.destroy', $rek['id']) : '#' }}"
              onsubmit="return hapusAnjuran(event, '{{ $rek['id'] }}')"
              class="inline"
            >
              @csrf
              @method('DELETE')
              <button
                type="submit"
                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-[11px] font-semibold transition"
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
          Belum ada riwayat anjuran yang dikirim. Klik "+ Beri Catatan" pada halaman Petani Binaan untuk menambahkan.
        </div>
      @endforelse
    </div>
  </section>

  <!-- MODAL CREATE (DARI HALAMAN PETANI BINAAN) & EDIT ANJURAN -->
  <div id="modalRekomendasi" class="{{ request('petani') ? 'flex' : 'hidden' }} fixed inset-0 z-50 items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
      <div class="flex items-center justify-between mb-4">
        <h3 id="modalTitle" class="text-base font-bold text-slate-900">
          {{ request('petani') ? 'Kirim Catatan & Anjuran Baru' : 'Edit Riwayat Anjuran' }}
        </h3>
        <button type="button" onclick="tutupModal()" class="text-slate-400 hover:text-slate-600 text-lg font-bold">×</button>
      </div>

      <form id="formRekomendasi" method="POST" action="{{ Route::has('rekomendasi.store') ? route('rekomendasi.store') : '#' }}" class="space-y-4">
        @csrf
        <input type="hidden" id="formMethod" name="_method" value="POST">
        <input type="hidden" id="editId" value="">

        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Petani & Lahan Tujuan</label>
          <select id="inputTarget" name="target" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-emerald-500">
            <option value="Budi Santoso (Blok A - Cabai Merah)" {{ $defaultTarget === 'Budi Santoso (Blok A - Cabai Merah)' ? 'selected' : '' }}>Budi Santoso (Blok A - Cabai Merah)</option>
            <option value="Budi Santoso (Blok B - Tomat)" {{ $defaultTarget === 'Budi Santoso (Blok B - Tomat)' ? 'selected' : '' }}>Budi Santoso (Blok B - Tomat)</option>
            <option value="Dedi Supriadi (Blok C - Cabai Rawit)" {{ $defaultTarget === 'Dedi Supriadi (Blok C - Cabai Rawit)' ? 'selected' : '' }}>Dedi Supriadi (Blok C - Cabai Rawit)</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Anjuran</label>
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
          <button type="submit" id="btnSubmitModal" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
            {{ request('petani') ? 'Kirim ke Petani' : 'Simpan Perubahan' }}
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const modal = document.getElementById('modalRekomendasi');
  const form = document.getElementById('formRekomendasi');
  const hasUpdateRoute = {{ Route::has('rekomendasi.update') ? 'true' : 'false' }};
  const hasDestroyRoute = {{ Route::has('rekomendasi.destroy') ? 'true' : 'false' }};
  const hasStoreRoute = {{ Route::has('rekomendasi.store') ? 'true' : 'false' }};

  function bukaModalEdit(id, target, kategori, pesan) {
    document.getElementById('modalTitle').innerText = 'Edit Riwayat Anjuran';
    document.getElementById('btnSubmitModal').innerText = 'Simpan Perubahan';
    document.getElementById('editId').value = id;
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('inputTarget').value = target;
    document.getElementById('inputKategori').value = kategori;
    document.getElementById('inputPesan').value = pesan;

    if (hasUpdateRoute) {
      form.action = `/penyuluh/rekomendasi/${id}`;
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function tutupModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  // Simulasi update langsung di tampilan jika route PUT belum dihubungkan ke database
  form.addEventListener('submit', function(e) {
    const mode = document.getElementById('formMethod').value;
    const id = document.getElementById('editId').value;

    if (mode === 'PUT' && !hasUpdateRoute) {
      e.preventDefault();
      const card = document.getElementById(`card-rek-${id}`);
      if (card) {
        card.querySelector('.rek-target').innerText = 'Untuk: ' + document.getElementById('inputTarget').value;
        card.querySelector('.rek-kategori').innerText = document.getElementById('inputKategori').value;
        card.querySelector('.rek-pesan').innerText = document.getElementById('inputPesan').value;
      }
      tutupModal();
    } else if (mode === 'POST' && !hasStoreRoute) {
      e.preventDefault();
      tutupModal();
    }
  });

  // Hapus item anjuran dengan konfirmasi
  function hapusAnjuran(e, id) {
    if (!confirm('Yakin ingin menghapus riwayat anjuran ini?')) {
      e.preventDefault();
      return false;
    }

    if (!hasDestroyRoute) {
      e.preventDefault();
      const card = document.getElementById(`card-rek-${id}`);
      if (card) card.remove();
      return false;
    }

    return true;
  }
</script>
@endpush