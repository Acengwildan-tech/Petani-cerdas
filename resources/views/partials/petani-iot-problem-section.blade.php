@php
    $problemHistory = $myIotProblems ?? collect();
@endphp

<section id="riwayat-problem-iot" class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5 pb-4 border-b border-slate-100">
        <div>
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                <h2 class="text-base font-bold text-slate-900">Laporkan Masalah Perangkat IoT ke Admin</h2>
            </div>
            <p class="text-xs text-slate-500 mt-0.5">
                Mengalami sensor tidak terbaca, perangkat offline, atau pompa relay bermasalah? Kirim pesan langsung ke Administrator sistem.
            </p>
        </div>
        @if ($problemHistory->where('status', '!=', 'Selesai')->count() > 0)
            <span class="px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-bold self-start sm:self-auto shrink-0">
                {{ $problemHistory->where('status', '!=', 'Selesai')->count() }} Laporan Aktif
            </span>
        @endif
    </div>

    @if ($errors->hasAny(['perangkat', 'lokasi_lahan', 'kategori', 'pesan']))
        <div class="mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Form Kirim Pesan Masalah IoT -->
        <form method="POST" action="{{ route('petani.iot-problem.store') }}" class="lg:col-span-6 space-y-4 bg-slate-50/70 border border-slate-200/80 rounded-2xl p-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="iot_perangkat" class="block text-xs font-semibold text-slate-700 mb-1">Perangkat Bermasalah</label>
                    <select id="iot_perangkat" name="perangkat" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                        <option value="Arduino Uno + ESP8266" {{ old('perangkat') === 'Arduino Uno + ESP8266' ? 'selected' : '' }}>Arduino Uno + ESP8266</option>
                        <option value="Sensor Kelembapan FC-28" {{ old('perangkat') === 'Sensor Kelembapan FC-28' ? 'selected' : '' }}>Sensor Kelembapan FC-28</option>
                        <option value="Modul Relay 2-Channel" {{ old('perangkat') === 'Modul Relay 2-Channel' ? 'selected' : '' }}>Modul Relay 2-Channel</option>
                        <option value="Pompa Air / Pestisida" {{ old('perangkat') === 'Pompa Air / Pestisida' ? 'selected' : '' }}>Pompa Air / Pestisida</option>
                        <option value="Koneksi Wi-Fi / Jaringan" {{ old('perangkat') === 'Koneksi Wi-Fi / Jaringan' ? 'selected' : '' }}>Koneksi Wi-Fi / Jaringan</option>
                        <option value="Lainnya" {{ old('perangkat') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div>
                    <label for="iot_lokasi_lahan" class="block text-xs font-semibold text-slate-700 mb-1">Lokasi / Blok Lahan</label>
                    <input
                        type="text"
                        id="iot_lokasi_lahan"
                        name="lokasi_lahan"
                        value="{{ old('lokasi_lahan', 'Blok A (Cabai Merah)') }}"
                        placeholder="Contoh: Blok A (Cabai Merah)"
                        class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500"
                    >
                </div>
            </div>

            <div>
                <label for="iot_kategori" class="block text-xs font-semibold text-slate-700 mb-1">Kategori Masalah <span class="text-red-500">*</span></label>
                <select id="iot_kategori" name="kategori" required class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                    <option value="">-- Pilih Kategori Masalah --</option>
                    <option value="Perangkat Offline / Tidak Merespons" {{ old('kategori') === 'Perangkat Offline / Tidak Merespons' ? 'selected' : '' }}>Perangkat Offline / Tidak Merespons</option>
                    <option value="Pembacaan Sensor Tidak Akurat" {{ old('kategori') === 'Pembacaan Sensor Tidak Akurat' ? 'selected' : '' }}>Pembacaan Sensor Tidak Akurat</option>
                    <option value="Relay / Pompa Gagal Menyala" {{ old('kategori') === 'Relay / Pompa Gagal Menyala' ? 'selected' : '' }}>Relay / Pompa Gagal Menyala</option>
                    <option value="Gangguan Koneksi Wi-Fi" {{ old('kategori') === 'Gangguan Koneksi Wi-Fi' ? 'selected' : '' }}>Gangguan Koneksi Wi-Fi</option>
                    <option value="Kerusakan Fisik / Kabel" {{ old('kategori') === 'Kerusakan Fisik / Kabel' ? 'selected' : '' }}>Kerusakan Fisik / Kabel</option>
                    <option value="Lainnya" {{ old('kategori') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>

            <div>
                <label for="iot_pesan" class="block text-xs font-semibold text-slate-700 mb-1">Detail Masalah IoT <span class="text-red-500">*</span></label>
                <textarea
                    id="iot_pesan"
                    name="pesan"
                    rows="3"
                    required
                    minlength="5"
                    placeholder="Jelaskan kendala yang dialami (misal: nilai kelembapan tetap 0% atau pompa jalur 1 tidak menyala saat tombol ditekan)..."
                    class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500"
                >{{ old('pesan') }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0b9444] hover:bg-[#097a38] text-white text-xs font-bold transition shadow-2xs cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Kirim Pesan Masalah ke Admin
                </button>
            </div>
        </form>

        <!-- Riwayat Laporan Masalah Saya -->
        <div class="lg:col-span-6 space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Riwayat Laporan Masalah IoT Anda</h3>
                <span class="text-[11px] text-slate-400">{{ $problemHistory->count() }} terbaru</span>
            </div>

            @forelse ($problemHistory as $prob)
                @php
                    $statusBadge = match ($prob->status) {
                        'Selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'Diproses' => 'bg-sky-50 text-sky-700 border-sky-200',
                        default => 'bg-amber-50 text-amber-700 border-amber-200',
                    };
                @endphp
                <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-slate-900">{{ $prob->kategori }}</span>
                        <span class="px-2 py-0.5 rounded-full border {{ $statusBadge }} text-[10px] font-bold shrink-0">
                            {{ $prob->status }}
                        </span>
                    </div>
                    <p class="text-[11px] font-medium text-slate-500">
                        {{ $prob->perangkat ?? 'Perangkat IoT' }} &bull; {{ $prob->lokasi_lahan ?? '-' }} &bull; {{ $prob->created_at?->diffForHumans() }}
                    </p>
                    <p class="text-xs text-slate-700 leading-relaxed">{{ $prob->pesan }}</p>

                    @if ($prob->catatan_admin)
                        <div class="mt-2 p-2.5 rounded-lg bg-emerald-50/80 border border-emerald-200/70 text-[11px] text-emerald-900">
                            <strong class="font-bold">Tanggapan Admin:</strong> {{ $prob->catatan_admin }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-6 rounded-xl border border-dashed border-slate-200 text-center text-xs text-slate-400">
                    Belum ada laporan masalah IoT yang Anda kirimkan. Gunakan formulir di samping bila perangkat mengalami kendala.
                </div>
            @endforelse
        </div>
    </div>
</section>
