@extends('admin.layout')

@section('title', 'Log & Database')

@section('content')
<!-- HERO BANNER HIJAU (Khusus Halaman Log & Database) -->
<section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0F8A3C] to-[#16A34A] text-white p-6 sm:p-8 shadow-sm">
    <svg class="hidden sm:block absolute right-6 top-1/2 -translate-y-1/2 w-44 h-44 text-white/10 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
        <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66l.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8Z"/>
    </svg>

    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="space-y-2 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-xs font-medium">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                </svg>
                Pemeliharaan & Pencadangan Sistem
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Log Sistem & Basis Data 🗄️</h1>
            <p class="text-sm text-emerald-50 leading-relaxed">
                Pantau konektivitas penyimpanan data, unduh cadangan database (.SQL), dan kelola pembersihan data simulasi sistem.
            </p>
        </div>

        <div class="self-start md:self-center bg-white/10 border border-white/20 rounded-xl px-4 py-3 shrink-0">
            <p class="text-[10px] uppercase tracking-wider text-emerald-100 font-semibold">Status Database</p>
            <div class="flex items-center gap-2 mt-1">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse"></span>
                <span class="text-sm font-semibold">Sinkronisasi Aktif</span>
            </div>
        </div>
    </div>
</section>

<!-- KARTU PEMELIHARAAN DATABASE -->
<section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 sm:p-7">
    
    <div class="pb-5 border-b border-slate-100">
        <div class="flex items-center gap-2.5">
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Pemeliharaan Basis Data & Log Sistem</h2>
            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200/70 text-emerald-700 text-[11px] font-semibold">
                Terhubung
            </span>
        </div>
        <p class="text-xs text-slate-500 mt-1">
            Cadangkan seluruh data pendataan petani, log sensor, dan reset data simulasi sistem.
        </p>
    </div>

    <div class="mt-6 rounded-xl bg-slate-50 border border-slate-200/80 divide-y divide-slate-200/70 px-4">
        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
            <span class="text-slate-600 font-medium">Status Basis Data:</span>
            <span class="font-bold text-emerald-600">Terhubung (LocalStorage Sync Aktif)</span>
        </div>

        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
            <span class="text-slate-600 font-medium">Versi Aplikasi:</span>
            <span class="font-bold text-slate-800">Petani Cerdas v2.2 (RPL SMKN 1 Kawali)</span>
        </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-3">
        <button type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition shadow-2xs cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            Unduh Backup Database (.SQL)
        </button>

        <button
            type="button"
            onclick="alert('Fitur reset belum dihubungkan ke database.')"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 hover:border-red-600 text-xs font-semibold transition shadow-2xs cursor-pointer"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Reset Seluruh Data Simulasi
        </button>
    </div>

</section>
@endsection