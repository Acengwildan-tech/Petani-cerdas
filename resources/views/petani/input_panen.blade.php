@extends('petani.layout')

@section('title', 'Input Hasil Panen')

@php
    $komoditasNama = config('komoditas.komoditas.' . $jadwal->komoditas . '.nama')
        ?? ucwords(str_replace('_', ' ', $jadwal->komoditas));
@endphp

@section('content')
<div class="space-y-6">
    <!-- Hero Banner -->
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0F8A3C] to-[#16A34A] text-white p-6 sm:p-8 shadow-sm">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="space-y-2 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-xs font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    {{ $komoditasNama }} ({{ $jadwal->blok }})
                </span>

                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">
                    Input Hasil Panen 🌾
                </h1>

                <p class="text-sm text-emerald-50 leading-relaxed">
                    Estimasi panen: {{ \Carbon\Carbon::parse($jadwal->tgl_panen)->translatedFormat('d F Y') }}. 
                    Masukkan hasil panen aktual untuk memindahkan data ke riwayat panen.
                </p>
            </div>

            <div class="bg-white/10 border border-white/20 rounded-xl px-4 py-3 shrink-0">
                <p class="text-[10px] uppercase tracking-wider text-emerald-100 font-semibold">Status Tanaman</p>
                <div class="flex items-center gap-2 mt-1">
                    @if($jadwal->status === 'siap_panen')
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-300 animate-pulse"></span>
                        <span class="text-sm font-semibold text-amber-100">Siap Panen</span>
                    @elseif($jadwal->status === 'dipanen')
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-300"></span>
                        <span class="text-sm font-semibold text-emerald-100">Sudah Dipanen</span>
                    @else
                        <span class="w-2.5 h-2.5 rounded-full bg-sky-300"></span>
                        <span class="text-sm font-semibold text-sky-100">Belum Waktunya</span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Form Input Panen -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-2xs max-w-2xl mx-auto">
        <div class="mb-6">
            <h2 class="text-base font-bold text-slate-900">Detail Tanaman</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 text-sm">
                <div>
                    <p class="text-slate-500">Komoditas</p>
                    <p class="font-semibold text-slate-900">{{ $komoditasNama }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Blok Lahan</p>
                    <p class="font-semibold text-slate-900">{{ $jadwal->blok }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Tanggal Tanam</p>
                    <p class="font-semibold text-slate-900">{{ \Carbon\Carbon::parse($jadwal->tgl_tanam)->translatedFormat('d F Y') }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Estimasi Panen</p>
                    <p class="font-semibold text-slate-900">{{ \Carbon\Carbon::parse($jadwal->tgl_panen)->translatedFormat('d F Y') }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Fase Pertumbuhan</p>
                    <p class="font-semibold text-slate-900">{{ $jadwal->fase_label }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Jadwal Pemupukan Terakhir</p>
                    <p class="font-semibold text-slate-900">{{ \Carbon\Carbon::parse($jadwal->tgl_pupuk)->translatedFormat('d F Y') }} ({{ $jadwal->jenis_pupuk }})</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('petani.jadwal.panen.store', $jadwal->id) }}" class="space-y-4">
            @csrf

            <div>
                <label for="hasil_kg" class="block text-xs font-semibold text-slate-700 mb-1">Hasil Panen (kg) <span class="text-red-500">*</span></label>
                <input type="number" id="hasil_kg" name="hasil_kg" step="0.01" min="0" required 
                       placeholder="Contoh: 420.5" 
                       class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                @error('hasil_kg')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kualitas" class="block text-xs font-semibold text-slate-700 mb-1">Kualitas</label>
                <select id="kualitas" name="kualitas" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                    <option value="">Pilih kualitas (opsional)</option>
                    <option value="Grade A">Grade A (Premium)</option>
                    <option value="Grade B">Grade B (Standar)</option>
                    <option value="Grade C">Grade C (Ekonomis)</option>
                </select>
            </div>

            <div>
                <label for="catatan" class="block text-xs font-semibold text-slate-700 mb-1">Catatan (Opsional)</label>
                <textarea id="catatan" name="catatan" rows="3" placeholder="Contoh: Kelembapan terjaga stabil, buah seragam, bebas hama..."
                          class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <a href="{{ route('petani.jadwal') }}" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-semibold bg-[#0b9444] hover:bg-[#097a38] text-white transition shadow-2xs cursor-pointer">
                    Simpan Hasil Panen
                </button>
            </div>
        </form>
    </div>
</div>
@endsection