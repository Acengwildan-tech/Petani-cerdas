@extends('admin.layout')

@section('title', 'Pemeliharaan Sistem')

@section('content')
@php
    $problems = $iotProblems ?? collect();
    $summary = $databaseSummary ?? [];
    $maintenanceLogs = $maintenanceLogs ?? collect();
    $menungguCount = $problems->where('status', 'Menunggu')->count();
    $diprosesCount = $problems->where('status', 'Diproses')->count();
    $selesaiCount = $problems->where('status', 'Selesai')->count();
@endphp

<section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-5 sm:p-7 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                Pemeliharaan Sistem
            </span>
            <h2 class="mt-2 text-xl sm:text-2xl font-bold tracking-tight text-slate-900">Pemeliharaan Basis Data</h2>
            <p class="mt-1 text-sm text-slate-500">Pantau kapasitas, buat cadangan SQL, dan kelola data lama dengan aman.</p>
        </div>
        <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-bold {{ ($summary['connected'] ?? false) ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
            <span class="h-2 w-2 rounded-full {{ ($summary['connected'] ?? false) ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
            {{ ($summary['connected'] ?? false) ? 'Database Terhubung' : 'Database Bermasalah' }}
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Nama Database</p>
            <p class="mt-1 text-sm font-bold text-slate-900 break-all">{{ $summary['database'] ?? 'Tidak tersedia' }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Jumlah Tabel</p>
            <p class="mt-1 text-sm font-bold text-slate-900">{{ isset($summary['table_count']) ? number_format($summary['table_count']) : 'Tidak tersedia' }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Estimasi Ukuran Database</p>
            <p class="mt-1 text-sm font-bold text-slate-900">{{ isset($summary['size_mb']) ? number_format($summary['size_mb'], 2, ',', '.') . ' MB' : 'Tidak tersedia' }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">{{ $summary['data_rows_label'] ?? 'Data' }}</p>
            <p class="mt-1 text-sm font-bold text-slate-900">{{ isset($summary['data_rows']) ? number_format($summary['data_rows']) . ' baris' : 'Tidak tersedia' }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 sm:col-span-2">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Cadangan Terakhir</p>
            <p class="mt-1 text-sm font-bold text-slate-900">
                {{ !empty($summary['latest_backup']) ? now()->setTimestamp($summary['latest_backup'])->format('d M Y, H:i') : 'Belum pernah dibuat' }}
            </p>
        </div>
    </div>

    @unless (($summary['connected'] ?? false))
        <p class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800">
            Ringkasan database tidak dapat dimuat. Periksa koneksi database dan log aplikasi.
        </p>
    @endunless

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-4 sm:p-5 lg:col-span-1">
            <h3 class="text-sm font-bold text-slate-900">Cadangan Basis Data</h3>
            <p class="mt-1 text-xs leading-relaxed text-slate-600">Buat berkas SQL seluruh tabel dan datanya. Berkas disimpan di penyimpanan privat aplikasi dan langsung diunduh.</p>
            <form method="POST" action="{{ route('admin.maintenance.backup') }}" class="mt-4">
                @csrf
                <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-emerald-700">
                    Backup &amp; Unduh SQL
                </button>
            </form>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
            <h3 class="text-sm font-bold text-slate-900">Pembersihan Log Lama</h3>
            @if (($summary['cleanup_targets'] ?? []) !== [])
                <p class="mt-1 text-xs leading-relaxed text-slate-600">Menghapus data lama hanya dari tabel log yang dikenali dan memiliki kolom tanggal.</p>
                <form method="POST" action="{{ route('admin.maintenance.logs.clean') }}" class="mt-4 space-y-3" onsubmit="return confirm('Yakin ingin menghapus log yang lebih lama dari rentang hari terpilih? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf
                    <label for="cleanupDays" class="block text-xs font-semibold text-slate-700">Hapus data lebih lama dari</label>
                    <div class="flex gap-2">
                        <select id="cleanupDays" name="days" class="min-w-0 flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs">
                            <option value="30">30 hari</option>
                            <option value="60">60 hari</option>
                            <option value="90">90 hari</option>
                        </select>
                        <button type="submit" class="rounded-lg bg-amber-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-amber-700">Bersihkan Log Lama</button>
                    </div>
                </form>
            @else
                <p class="mt-1 text-xs leading-relaxed text-slate-600">Pembersihan dinonaktifkan karena tabel log monitoring/aktivitas yang didukung belum tersedia.</p>
                <button type="button" disabled class="mt-4 w-full cursor-not-allowed rounded-lg bg-slate-200 px-4 py-2.5 text-xs font-bold text-slate-500">Bersihkan Log Lama</button>
            @endif
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
            <h3 class="text-sm font-bold text-slate-900">Cache Sistem</h3>
            <p class="mt-1 text-xs leading-relaxed text-slate-600">Bersihkan cache tampilan, route, dan konfigurasi. Cache data IoT tidak ikut dihapus.</p>
            <form method="POST" action="{{ route('admin.maintenance.cache.clear') }}" class="mt-4">
                @csrf
                <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg border border-emerald-200 bg-white px-4 py-2.5 text-xs font-bold text-emerald-700 transition hover:bg-emerald-50">
                    Bersihkan Cache Sistem
                </button>
            </form>
        </div>
    </div>

    <div class="border-t border-slate-100 pt-5">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Riwayat Pemeliharaan</h3>
                <p class="mt-1 text-xs text-slate-500">Delapan aktivitas terbaru yang dilakukan administrator.</p>
            </div>
        </div>
        <div class="mt-3 overflow-x-auto">
            <table class="w-full min-w-[620px] text-left text-xs">
                <thead class="border-b border-slate-200 text-[10px] uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-3 py-2 font-semibold">Waktu</th>
                        <th class="px-3 py-2 font-semibold">Aksi</th>
                        <th class="px-3 py-2 font-semibold">Keterangan</th>
                        <th class="px-3 py-2 font-semibold">Administrator</th>
                        <th class="px-3 py-2 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($maintenanceLogs as $maintenanceLog)
                        <tr>
                            <td class="whitespace-nowrap px-3 py-3 text-slate-500">{{ $maintenanceLog->created_at?->format('d M Y, H:i') }}</td>
                            <td class="px-3 py-3 font-semibold text-slate-800">{{ $maintenanceLog->jenis_aksi }}</td>
                            <td class="px-3 py-3 text-slate-600">{{ $maintenanceLog->keterangan }}</td>
                            <td class="px-3 py-3 text-slate-600">{{ $maintenanceLog->admin->name ?? 'Akun tidak tersedia' }}</td>
                            <td class="px-3 py-3">
                                <span class="rounded-full px-2 py-1 text-[10px] font-bold {{ $maintenanceLog->status === 'Berhasil' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $maintenanceLog->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-6 text-center text-slate-400">Belum ada riwayat pemeliharaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- HERO BANNER HIJAU (Pemeliharaan Sistem & IoT) -->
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
                Pemeliharaan Sistem &amp; IoT
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Pemeliharaan Sistem</h1>
            <p class="text-sm text-emerald-50 leading-relaxed">
                Pesan Problem IoT dari Petani tetap ditampilkan di bawah ini, bersama alat pemeliharaan basis data dan sistem.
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
@vite(['resources/js/admin-log.js'])
@endpush
