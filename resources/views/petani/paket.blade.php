@extends('petani.layout')

@section('title', 'Paket Langganan & Layanan Tambahan')

@php
    $user = Auth::user();
    $planRaw = strtolower(trim($user->plan ?? $user->paket ?? ''));
    $planLabelRaw = strtolower(trim(method_exists($user, 'planLabel') ? $user->planLabel() : $planRaw));

    $isBasicActive = str_contains($planRaw, 'basic') || str_contains($planLabelRaw, 'basic');
    $isLengkapActive = str_contains($planRaw, 'lengkap') || str_contains($planLabelRaw, 'lengkap');
    $isIoTActive = !$isLengkapActive && ($planRaw === 'iot' || str_contains($planRaw, 'premium iot') || str_contains($planLabelRaw, 'premium iot'));
@endphp

@section('content')
<div class="space-y-6">

    <!-- 1. Hero Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-[#0b9444] to-[#12a150] rounded-2xl p-6 sm:p-8 text-white shadow-xs">
        <svg class="pointer-events-none absolute right-6 -bottom-4 w-44 h-44 text-white/10" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8Z"/>
        </svg>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-5">
            <div class="space-y-2.5 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-white/15 text-white border border-white/25">
                    <svg class="w-3.5 h-3.5 text-amber-300" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    Manajemen Paket &amp; Fitur Layanan
                </span>

                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Paket Langganan &amp; Layanan Tambahan 👑
                </h1>

                <p class="text-sm text-emerald-50 leading-relaxed">
                    Tingkatkan kapasitas pencatatan lahan, akses grafik analisis kelembapan, serta kendali perangkat IoT terintegrasi sesuai skala pertanian Anda.
                </p>
            </div>

            <!-- Kanan: Status Paket Akun & Status Perangkat IoT -->
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <div class="bg-amber-400 text-slate-900 rounded-xl px-4 py-2.5 shadow-xs">
                    <span class="block text-[10px] uppercase tracking-wider text-amber-950/80 font-extrabold">Paket Aktif Saat Ini</span>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <span id="banner-paket-aktif" class="text-xs font-extrabold">{{ $user->planLabel() }}</span>
                    </div>
                </div>

                <div class="bg-white/15 backdrop-blur-xs border border-white/25 rounded-xl px-4 py-2.5">
                    <span class="block text-[10px] uppercase tracking-wider text-emerald-100 font-bold">Status Perangkat IoT</span>
                    <div class="flex items-center gap-2 mt-0.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                        <span class="text-xs font-bold text-white">Arduino Uno</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Kartu Utama: Pilih Paket Sesuai Kebutuhan Lahan Anda -->
    <div id="pilihan-paket" class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-2xs">
        
        <!-- Header Tengah -->
        <div class="text-center max-w-2xl mx-auto space-y-2.5">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100/80 text-amber-800 text-[11px] font-bold">
                <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                Paket Layanan Petani Cerdas
            </span>

            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                Pilih Paket Sesuai Kebutuhan Lahan Anda
            </h2>

            <p class="text-xs sm:text-sm text-slate-500">
                Mulai dari peningkatan laporan hingga pemantauan IoT dan paket perangkat lengkap sekali bayar. Setiap paket mencakup seluruh fitur paket di bawahnya.
            </p>

            <div class="pt-1">
                <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-slate-100 border border-slate-200/80 text-xs text-slate-600">
                    Status Langganan Anda Saat Ini: <strong id="status-paket-aktif" class="text-slate-900">{{ $user->planLabel() }}</strong>
                </span>
            </div>
        </div>

        <!-- Grid 3 Kartu Paket -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-9 items-stretch">

            <!-- Paket 1: Premium Basic -->
            <div class="rounded-2xl border {{ $isBasicActive ? 'border-emerald-400 bg-emerald-50/20' : 'border-slate-200/90 bg-white hover:border-emerald-300' }} p-6 flex flex-col justify-between shadow-2xs transition">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Premium Basic</h3>
                    <div class="mt-2 flex items-baseline gap-1">
                        <span class="text-2xl sm:text-3xl font-extrabold text-slate-900">Rp49.000</span>
                        <span class="text-xs text-slate-400 font-medium">/ bulan</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Untuk pengguna yang membutuhkan fitur laporan dan pengelolaan data lebih lengkap.
                    </p>

                    <hr class="my-5 border-slate-100">

                    <ul class="space-y-3 text-xs text-slate-700">
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-[#0b9444] flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Seluruh fitur dasar website</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-[#0b9444] flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Laporan perkembangan lahan</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-[#0b9444] flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Riwayat data pertanian hingga 6 bulan</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-[#0b9444] flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Ringkasan informasi pertanian</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-[#0b9444] flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Dukungan bantuan standar</span>
                        </li>
                    </ul>
                </div>

                <div class="mt-7 space-y-2.5">
                    @if ($isBasicActive)
                        <div class="w-full py-2.5 px-4 rounded-xl bg-emerald-100/90 border border-emerald-300 text-[#0b9444] text-xs font-extrabold flex items-center justify-center gap-1.5">
                            <span>&#10003;</span>
                            <span>Paket Aktif</span>
                        </div>
                    @else
                        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Petani%20Cerdas%2C%20saya%20ingin%20memesan%20paket%20Premium%20Basic%20(Rp49.000%2Fbulan)." target="_blank" class="w-full py-2.5 px-4 rounded-xl bg-[#0b9444] hover:bg-[#097a38] text-white text-xs font-bold flex items-center justify-center gap-2 transition shadow-2xs">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/></svg>
                            Pesan via WhatsApp
                        </a>
                    @endif
                </div>
            </div>

            <!-- Paket 2: Premium IoT (Paling Direkomendasikan - Warna Kuning) -->
            <div class="relative rounded-2xl border-2 border-amber-400 bg-amber-50/20 p-6 flex flex-col justify-between shadow-md">
                <!-- Badge Rekomendasi Atas (Kuning) -->
                <div class="absolute -top-3.5 left-1/2 -translate-x-1/2">
                    <span class="inline-flex items-center gap-1 px-3.5 py-1 rounded-full bg-amber-400 text-slate-900 text-[10px] font-extrabold uppercase tracking-wider shadow-xs whitespace-nowrap">
                        &#9733; Paling Direkomendasikan
                    </span>
                </div>

                <div class="pt-1">
                    <h3 class="text-sm font-bold text-slate-900">Premium IoT</h3>
                    <div class="mt-2 flex items-baseline gap-1">
                        <span class="text-2xl sm:text-3xl font-extrabold text-amber-600">Rp199.000</span>
                        <span class="text-xs text-slate-400 font-medium">/ bulan</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Untuk petani aktif dan kelompok tani yang ingin analisis, riwayat data lebih panjang, dan pemantauan sensor IoT terintegrasi.
                    </p>

                    <hr class="my-5 border-amber-200/70">

                    <ul class="space-y-3 text-xs text-slate-700">
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Seluruh fitur Premium Basic</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Riwayat data hingga 12 bulan</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Grafik dan analisis tren kelembapan</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Notifikasi kondisi lahan</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Ekspor laporan berkala</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Prioritas bantuan teknis</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Dashboard pemantauan sensor IoT</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Riwayat pembacaan sensor</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Informasi kelembapan tanah dan status perangkat</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Laporan pemantauan berkala</span>
                        </li>
                    </ul>

                    <p class="text-[11px] text-slate-400 mt-4 leading-relaxed">
                        Perangkat IoT tidak termasuk langganan (sudah termasuk di Paket Lengkap IoT).
                    </p>
                </div>

                <div class="mt-7 space-y-2.5">
                    @if ($isIoTActive)
                        <div class="w-full py-2.5 px-4 rounded-xl bg-emerald-100/90 border border-emerald-300 text-[#0b9444] text-xs font-extrabold flex items-center justify-center gap-1.5">
                            <span>&#10003;</span>
                            <span>Paket Aktif</span>
                        </div>
                    @else
                        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Petani%20Cerdas%2C%20saya%20ingin%20memesan%20paket%20Premium%20IoT%20(Rp199.000%2Fbulan)." target="_blank" class="w-full py-2.5 px-4 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-extrabold flex items-center justify-center gap-2 transition shadow-2xs">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/></svg>
                            Pesan via WhatsApp
                        </a>
                    @endif
                </div>
            </div>

            <!-- Paket 3: Paket Lengkap IoT -->
            <div class="rounded-2xl border {{ $isLengkapActive ? 'border-emerald-400 bg-emerald-50/20' : 'border-slate-200/90 bg-white hover:border-emerald-300' }} p-6 flex flex-col justify-between shadow-2xs transition">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Paket Lengkap IoT</h3>
                    <div class="mt-2 flex items-baseline gap-1">
                        <span class="text-2xl sm:text-3xl font-extrabold text-slate-900">Rp2.350.000</span>
                    </div>
                    <span class="block text-[11px] font-semibold text-slate-400 mt-0.5">sekali bayar</span>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Untuk yang belum punya perangkat: sudah termasuk perangkat IoT, pemasangan, dan seluruh fitur website.
                    </p>

                    <hr class="my-5 border-slate-100">

                    <ul class="space-y-3 text-xs text-slate-700">
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-[#0b9444] flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Perangkat IoT lengkap (Arduino Uno, sensor FC-28, relay 2-channel, dua pompa, adaptor 12V, step-down LM2596)</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-[#0b9444] flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Pemasangan dan konfigurasi IoT</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-[#0b9444] flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">&#10003;</span>
                            <span>Seluruh fitur website, dasar maupun Premium IoT</span>
                        </li>
                    </ul>
                </div>

                <div class="mt-7 space-y-2.5">
                    @if ($isLengkapActive)
                        <div class="w-full py-2.5 px-4 rounded-xl bg-emerald-100/90 border border-emerald-300 text-[#0b9444] text-xs font-extrabold flex items-center justify-center gap-1.5">
                            <span>&#10003;</span>
                            <span>Paket Aktif</span>
                        </div>
                    @else
                        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Petani%20Cerdas%2C%20saya%20ingin%20memesan%20Paket%20Lengkap%20IoT%20(Rp2.350.000%20sekali%20bayar)." target="_blank" class="w-full py-2.5 px-4 rounded-xl bg-[#0b9444] hover:bg-[#097a38] text-white text-xs font-bold flex items-center justify-center gap-2 transition shadow-2xs">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/></svg>
                            Pesan via WhatsApp
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <!-- 3. Kartu Layanan Tambahan (Add-On) & Ajakan WhatsApp -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-2xs space-y-6">
        
        <div class="text-center max-w-xl mx-auto">
            <span class="block text-[10px] font-extrabold uppercase tracking-widest text-[#0b9444]">
                FITUR SESUAI KEBUTUHAN
            </span>
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-1">
                Layanan tambahan yang bisa dipilih terpisah.
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Tambahkan dukungan tertentu tanpa harus mengambil seluruh layanan sekaligus.
            </p>
        </div>

        <!-- Grid 6 Kartu Layanan Tambahan (2 Kolom) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            
            <!-- Item 1 -->
            <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-4 sm:p-5 flex justify-between items-start gap-4">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Penambahan penyimpanan riwayat</h3>
                    <p class="text-[11px] sm:text-xs text-slate-500 mt-1">Perpanjangan masa penyimpanan data pemantauan.</p>
                </div>
                <div class="text-right shrink-0">
                    <span class="text-xs sm:text-sm font-extrabold text-[#0b9444]">Rp29.000</span>
                    <span class="text-[10px] text-slate-400">/bulan</span>
                </div>
            </div>

            <!-- Item 2 -->
            <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-4 sm:p-5 flex justify-between items-start gap-4">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Laporan analisis khusus</h3>
                    <p class="text-[11px] sm:text-xs text-slate-500 mt-1">Rekap dan ringkasan data lahan sesuai periode pilihan.</p>
                </div>
                <div class="text-right shrink-0">
                    <span class="text-xs sm:text-sm font-extrabold text-[#0b9444]">Rp75.000</span>
                    <span class="text-[10px] text-slate-400">/laporan</span>
                </div>
            </div>

            <!-- Item 3 -->
            <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-4 sm:p-5 flex justify-between items-start gap-4">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Pelatihan penggunaan sistem</h3>
                    <p class="text-[11px] sm:text-xs text-slate-500 mt-1">Sesi pengenalan fitur untuk petani atau admin kelompok.</p>
                </div>
                <div class="text-right shrink-0">
                    <span class="text-xs sm:text-sm font-extrabold text-[#0b9444]">Rp150.000</span>
                    <span class="text-[10px] text-slate-400">/sesi</span>
                </div>
            </div>

            <!-- Item 4 -->
            <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-4 sm:p-5 flex justify-between items-start gap-4">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Pemasangan dan konfigurasi IoT</h3>
                    <p class="text-[11px] sm:text-xs text-slate-500 mt-1">Penyesuaian integrasi perangkat dan website, perangkat dihitung terpisah.</p>
                </div>
                <div class="text-right shrink-0">
                    <span class="text-[10px] text-slate-400 mr-0.5">mulai</span>
                    <span class="text-xs sm:text-sm font-extrabold text-[#0b9444]">Rp350.000</span>
                </div>
            </div>

            <!-- Item 5 -->
            <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-4 sm:p-5 flex justify-between items-start gap-4">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Maintenance website</h3>
                    <p class="text-[11px] sm:text-xs text-slate-500 mt-1">Pemantauan dan pemeliharaan teknis berkala.</p>
                </div>
                <div class="text-right shrink-0">
                    <span class="text-xs sm:text-sm font-extrabold text-[#0b9444]">Rp100.000</span>
                    <span class="text-[10px] text-slate-400">/bulan</span>
                </div>
            </div>

            <!-- Item 6 -->
            <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-4 sm:p-5 flex justify-between items-start gap-4">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Konsultasi dan pendampingan</h3>
                    <p class="text-[11px] sm:text-xs text-slate-500 mt-1">Pendampingan penggunaan fitur dan pembacaan laporan.</p>
                </div>
                <div class="text-right shrink-0">
                    <span class="text-xs sm:text-sm font-extrabold text-[#0b9444]">Rp100.000</span>
                    <span class="text-[10px] text-slate-400">/sesi</span>
                </div>
            </div>

        </div>

        <p class="text-center text-[11px] text-slate-400 max-w-xl mx-auto">
            Biaya layanan tambahan merupakan estimasi dan dapat berubah berdasarkan jumlah akun pengguna, lokasi, kompleksitas pekerjaan, serta kebutuhan perangkat.
        </p>

        <!-- Banner Ajakan Hijau Bawah -->
        <div class="bg-gradient-to-r from-[#0b9444] to-[#12a150] rounded-2xl p-6 sm:px-8 sm:py-6 text-white flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-base sm:text-lg font-extrabold">Siap mengelola pertanian dengan lebih cerdas?</h3>
                <p class="text-xs text-emerald-50 mt-0.5">Pilih layanan premium yang paling sesuai dengan kebutuhanmu.</p>
            </div>
            <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Petani%20Cerdas%2C%20saya%20ingin%20berkonsultasi%20mengenai%20paket%20langganan%20dan%20layanan%20tambahan." target="_blank" class="px-5 py-2.5 rounded-xl bg-white hover:bg-emerald-50 text-[#0b9444] text-xs font-extrabold transition shadow-2xs shrink-0">
                Hubungi via WhatsApp
            </a>
        </div>

        <p class="text-center text-[11px] text-slate-400">
            Pemesanan dan konfirmasi pembayaran dilakukan melalui WhatsApp resmi. Admin akan memberikan instruksi pembayaran dan aktivasi fitur akun Anda.
        </p>

    </div>

</div>
@endsection