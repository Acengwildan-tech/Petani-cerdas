@extends('admin.layout')

@section('title', 'Hardware IoT')

@section('content')
<!-- HERO BANNER HIJAU (Khusus Halaman Hardware IoT) -->
<section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0F8A3C] to-[#16A34A] text-white p-6 sm:p-8 shadow-sm">
    <svg class="hidden sm:block absolute right-6 top-1/2 -translate-y-1/2 w-44 h-44 text-white/10 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
        <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66l.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8Z"/>
    </svg>

    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="space-y-2 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-xs font-medium">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                </svg>
                Modul Mikrokontroler & Sensor
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Konfigurasi Hardware IoT ⚙️</h1>
            <p class="text-sm text-emerald-50 leading-relaxed">
                Registrasi ID mikrokontroler Arduino Uno + ESP8266, pengaturan alamat IP lokal, serta kalibrasi ambang batas sensor kelembapan tanah FC-28.
            </p>
        </div>

        <div class="self-start md:self-center bg-white/10 border border-white/20 rounded-xl px-4 py-3 shrink-0">
            <p class="text-[10px] uppercase tracking-wider text-emerald-100 font-semibold">Koneksi Node IoT</p>
            <div class="flex items-center gap-2 mt-1">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse"></span>
                <span class="text-sm font-semibold">Arduino Uno + ESP8266</span>
            </div>
        </div>
    </div>
</section>

<!-- FORM KONFIGURASI HARDWARE -->
<section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 sm:p-7">
    
    <div class="pb-5 border-b border-slate-100">
        <div class="flex items-center gap-2.5">
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Konfigurasi Perangkat & Kalibrasi Sensor IoT</h2>
            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200/70 text-emerald-700 text-[11px] font-semibold">
                Node Aktif
            </span>
        </div>
        <p class="text-xs text-slate-500 mt-1">
            Registrasi ID perangkat Arduino Uno + ESP8266 dan kalibrasi batas nilai sensor FC-28.
        </p>
    </div>

    <form action="#" method="POST" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="device_id" class="block text-xs font-semibold text-slate-700 mb-2">
                ID Perangkat Mikrokontroler
            </label>
            <input
                type="text"
                id="device_id"
                name="device_id"
                value="IOT-MIL-001"
                placeholder="Masukkan ID perangkat"
                class="w-full h-11 px-3.5 rounded-xl border border-slate-200 text-xs text-slate-800 bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
            >
        </div>

        <div>
            <label for="ip_address" class="block text-xs font-semibold text-slate-700 mb-2">
                Alamat IP Lokal Modul Wi-Fi (ESP8266)
            </label>
            <input
                type="text"
                id="ip_address"
                name="ip_address"
                value="192.168.1.105"
                placeholder="Contoh: 192.168.1.105"
                class="w-full h-11 px-3.5 rounded-xl border border-slate-200 text-xs text-slate-800 bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
            >
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="dry_value" class="block text-xs font-semibold text-slate-700 mb-2">
                    Kalibrasi Kering (%)
                </label>
                <input
                    type="number"
                    id="dry_value"
                    name="dry_value"
                    value="50"
                    class="w-full h-11 px-3.5 rounded-xl border border-slate-200 text-xs text-slate-800 bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
                >
            </div>

            <div>
                <label for="ideal_value" class="block text-xs font-semibold text-slate-700 mb-2">
                    Kalibrasi Ideal (%)
                </label>
                <input
                    type="number"
                    id="ideal_value"
                    name="ideal_value"
                    value="75"
                    class="w-full h-11 px-3.5 rounded-xl border border-slate-200 text-xs text-slate-800 bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
                >
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full h-11 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition shadow-2xs cursor-pointer">
                Simpan Konfigurasi Perangkat
            </button>
        </div>

    </form>

</section>
@endsection