@extends('admin.layout')

@section('title', 'Pesan Problem IoT')

@section('content')
@php
    $problems = $iotProblems ?? collect();
    $menungguCount = $problems->where('status', 'Menunggu')->count();
    $diprosesCount = $problems->where('status', 'Diproses')->count();
    $selesaiCount = $problems->where('status', 'Selesai')->count();
@endphp

<!-- HERO BANNER HIJAU (Khusus Halaman Pesan Problem IoT) -->
<section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0F8A3C] to-[#16A34A] text-white p-6 sm:p-8 shadow-sm">
    <svg class="hidden sm:block absolute right-6 top-1/2 -translate-y-1/2 w-44 h-44 text-white/10 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
        <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66l.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8Z"/>
    </svg>

    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="space-y-2 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-xs font-medium">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
                Kotak Masuk Kendala Perangkat
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Pesan Problem IoT dari Petani 🛠️</h1>
            <p class="text-sm text-emerald-50 leading-relaxed">
                Terima laporan kendala sensor, mikrokontroler, relay, maupun koneksi jaringan dari petani, lalu perbarui status penanganan dan kirim tanggapan.
            </p>
        </div>

        <div class="self-start md:self-center bg-white/10 border border-white/20 rounded-xl px-4 py-3 shrink-0">
            <p class="text-[10px] uppercase tracking-wider text-emerald-100 font-semibold">Laporan Menunggu</p>
            <div class="flex items-center gap-2 mt-1">
                <span class="w-2.5 h-2.5 rounded-full {{ $menungguCount > 0 ? 'bg-amber-300 animate-pulse' : 'bg-emerald-300' }}"></span>
                <span class="text-sm font-semibold">{{ $menungguCount }} Pesan Menunggu</span>
            </div>
        </div>
    </div>
</section>

<!-- KARTU KOTAK MASUK PROBLEM IOT -->
<section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 sm:p-7 space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Daftar Pesan Problem IoT</h2>
                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[11px] font-semibold">
                    Total: {{ $problems->count() }}
                </span>
                <span class="px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-semibold">
                    Menunggu: {{ $menungguCount }}
                </span>
                <span class="px-2.5 py-0.5 rounded-full bg-sky-50 border border-sky-200 text-sky-700 text-[11px] font-semibold">
                    Diproses: {{ $diprosesCount }}
                </span>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold">
                    Selesai: {{ $selesaiCount }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Kelola laporan masalah perangkat keras dan jaringan IoT yang dikirimkan petani.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-1.5">
            <button type="button" onclick="filterAdminProblems('Semua', this)" class="problem-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 text-white cursor-pointer">Semua</button>
            <button type="button" onclick="filterAdminProblems('Menunggu', this)" class="problem-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 cursor-pointer">Menunggu</button>
            <button type="button" onclick="filterAdminProblems('Diproses', this)" class="problem-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 cursor-pointer">Diproses</button>
            <button type="button" onclick="filterAdminProblems('Selesai', this)" class="problem-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 cursor-pointer">Selesai</button>
        </div>
    </div>

    <div id="adminProblemList" class="space-y-4">
        @forelse ($problems as $problem)
            @php
                $badgeClass = match ($problem->status) {
                    'Selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'Diproses' => 'bg-sky-50 text-sky-700 border-sky-200',
                    default => 'bg-amber-50 text-amber-700 border-amber-200',
                };
            @endphp
            <div class="problem-card rounded-2xl border border-slate-200/80 bg-slate-50/50 p-5 space-y-4" data-status="{{ $problem->status }}">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full border {{ $badgeClass }} text-[11px] font-bold">
                                {{ $problem->status }}
                            </span>
                            <span class="text-xs font-bold text-slate-900">{{ $problem->kategori }}</span>
                        </div>
                        <p class="text-xs text-slate-600">
                            Dari: <strong class="text-slate-900">{{ $problem->user->name ?? 'Petani' }}</strong>
                            ({{ $problem->user->email ?? $problem->user->username ?? '-' }})
                            &bull; Perangkat: <strong>{{ $problem->perangkat ?? '-' }}</strong>
                            &bull; Lahan: <strong>{{ $problem->lokasi_lahan ?? '-' }}</strong>
                        </p>
                    </div>
                    <span class="text-[11px] text-slate-400 shrink-0">
                        {{ $problem->created_at?->format('d M Y, H:i') }} ({{ $problem->created_at?->diffForHumans() }})
                    </span>
                </div>

                <div class="p-3.5 rounded-xl bg-white border border-slate-200/80 text-xs text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $problem->pesan }}
                </div>

                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-3 pt-2 border-t border-slate-200/70">
                    <form method="POST" action="{{ route('admin.iot-problems.update', $problem) }}" class="flex-1 grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end">
                        @csrf
                        @method('PATCH')

                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Status Penanganan</label>
                            <select name="status" class="w-full h-9 px-2.5 rounded-lg border border-slate-200 bg-white text-xs text-slate-800 focus:outline-none focus:border-emerald-500">
                                <option value="Menunggu" {{ $problem->status === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="Diproses" {{ $problem->status === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="Selesai" {{ $problem->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>

                        <div class="sm:col-span-7">
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Catatan / Tanggapan Admin</label>
                            <input
                                type="text"
                                name="catatan_admin"
                                value="{{ $problem->catatan_admin }}"
                                placeholder="Tulis catatan perbaikan atau instruksi untuk petani..."
                                class="w-full h-9 px-3 rounded-lg border border-slate-200 bg-white text-xs text-slate-800 focus:outline-none focus:border-emerald-500"
                            >
                        </div>

                        <div class="sm:col-span-2">
                            <button type="submit" class="w-full h-9 px-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition cursor-pointer">
                                Simpan
                            </button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('admin.iot-problems.destroy', $problem) }}" onsubmit="return confirm('Hapus laporan masalah IoT ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="h-9 px-3.5 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 text-xs font-semibold transition cursor-pointer">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="py-10 text-center text-xs text-slate-400">
                Belum ada pesan masalah IoT yang dikirim oleh petani.
            </div>
        @endforelse
    </div>
</section>
@endsection

@push('scripts')
<script>
    function filterAdminProblems(status, btn) {
        document.querySelectorAll('.problem-filter-btn').forEach(el => {
            el.classList.remove('bg-emerald-600', 'text-white');
            el.classList.add('bg-slate-100', 'text-slate-600');
        });
        if (btn) {
            btn.classList.add('bg-emerald-600', 'text-white');
            btn.classList.remove('bg-slate-100', 'text-slate-600');
        }
        document.querySelectorAll('#adminProblemList .problem-card').forEach(card => {
            const match = status === 'Semua' || card.dataset.status === status;
            card.classList.toggle('hidden', !match);
        });
    }
</script>
@endpush
