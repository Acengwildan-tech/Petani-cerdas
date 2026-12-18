@extends('admin.layout')

@section('title', 'Pengguna & Langganan')

@section('content')
<!-- HERO BANNER HIJAU (Khusus Halaman Pengguna & Langganan) -->
<section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0F8A3C] to-[#16A34A] text-white p-6 sm:p-8 shadow-sm">
    <svg class="hidden sm:block absolute right-6 top-1/2 -translate-y-1/2 w-44 h-44 text-white/10 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
        <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66l.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8Z"/>
    </svg>

    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="space-y-2 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-xs font-medium">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Hak Akses: Administrator Sistem
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Manajemen Akun & Langganan 👋</h1>
            <p class="text-sm text-emerald-50 leading-relaxed">
                Kelola registrasi akun Petani dan Penyuluh Pertanian, atur hak akses peran, serta verifikasi status paket berlangganan aktif.
            </p>
        </div>

        <div class="self-start md:self-center bg-white/10 border border-white/20 rounded-xl px-4 py-3 shrink-0">
            <p class="text-[10px] uppercase tracking-wider text-emerald-100 font-semibold">Total Akun Sistem</p>
            <div class="flex items-center gap-2 mt-1">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse"></span>
                <span class="text-sm font-semibold">3 Pengguna Aktif</span>
            </div>
        </div>
    </div>
</section>

<!-- KARTU TABEL PENGGUNA -->
<section class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-6 sm:p-7">
    
    <!-- Header Konten -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Manajemen Akun Pengguna & Verifikasi Langganan</h2>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200/70 text-emerald-700 text-[11px] font-semibold">
                    3 Akun Terdaftar
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Kelola hak akses akun Petani, Penyuluh Pertanian, serta atur paket langganan aktif petani.
            </p>
        </div>

        <button type="button" onclick="document.getElementById('modalTambahAkun').classList.remove('hidden')" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition shadow-2xs shrink-0 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            Tambah Akun Baru
        </button>
    </div>

    <!-- Pencarian Pengguna -->
    <div class="mt-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="relative w-full sm:max-w-sm">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z"/>
            </svg>
            <input
                id="adminUserSearch"
                type="search"
                autocomplete="off"
                aria-label="Cari nama, username, peran, paket, atau status pengguna"
                placeholder="Cari nama, username, peran, paket..."
                class="w-full pl-9 pr-9 py-2 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition"
            >
            <button
                id="adminUserSearchClear"
                type="button"
                aria-label="Hapus kata kunci pencarian"
                class="hidden absolute right-2 top-1/2 -translate-y-1/2 p-0.5 rounded-full text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="flex items-center justify-between sm:justify-end gap-3">
            <button
                id="adminUserSearchReset"
                type="button"
                class="hidden px-3 py-2 text-xs font-medium text-slate-600 hover:text-slate-900 bg-white hover:bg-slate-100 border border-slate-200 rounded-lg transition"
            >
                Reset
            </button>
            <p class="text-xs text-slate-500 shrink-0" aria-live="polite">
                Menampilkan <span id="adminUserVisibleCount" class="font-semibold text-slate-800">3</span> dari 3 akun
            </p>
        </div>
    </div>

    <!-- Tabel Pengguna -->
    <div class="overflow-x-auto mt-5">
        <table class="w-full text-left border-collapse min-w-[650px]">
            <thead>
                <tr class="bg-slate-50/80 border-y border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="py-3.5 px-4">Nama & Username</th>
                    <th class="py-3.5 px-4">Peran (Role)</th>
                    <th class="py-3.5 px-4">Paket Langganan</th>
                    <th class="py-3.5 px-4">Status Akun</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>

            <tbody id="adminUserTableBody" class="divide-y divide-slate-100 text-xs">
                <!-- Baris 1: Admin Utama -->
                <tr
                    class="hover:bg-slate-50/70 transition"
                    data-search="{{ strtolower((Auth::user()->name ?? '') . ' ' . (Auth::user()->username ?? Auth::user()->email ?? '') . ' admin administrator akses internal aktif') }}"
                >
                    <td class="py-4 px-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                            <div>
                                <p class="font-bold text-slate-800">{{ Auth::user()->name }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">user: {{ Auth::user()->username ?? Auth::user()->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-4">
                        <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-semibold capitalize">
                            {{ Auth::user()->role }}
                        </span>
                    </td>
                    <td class="py-4 px-4">
                        <span class="text-slate-400 font-medium">Akses Internal</span>
                    </td>
                    <td class="py-4 px-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-[11px] font-semibold">
                            Aktif
                        </span>
                    </td>
                    <td class="py-4 px-4 text-right">
                        <span class="text-slate-400 font-medium">Utama</span>
                    </td>
                </tr>

                <!-- Baris 2: Petani -->
                <tr class="hover:bg-slate-50/70 transition" data-search="budi santoso petani petani mandiri premium iot aktif">
                    <td class="py-4 px-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                            <div>
                                <p class="font-bold text-slate-800">Budi Santoso</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">user: petani</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-4">
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                            Petani Mandiri
                        </span>
                    </td>
                    <td class="py-4 px-4">
                        <select class="border border-slate-200 rounded-lg px-3 py-1.5 text-xs font-medium text-slate-700 bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 cursor-pointer">
                            <option>Gratis (Trial)</option>
                            <option>Premium Basic</option>
                            <option selected>Premium IoT</option>
                        </select>
                    </td>
                    <td class="py-4 px-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-[11px] font-semibold">
                            Aktif
                        </span>
                    </td>
                    <td class="py-4 px-4 text-right">
                        <button type="button" onclick="confirm('Hapus akun Budi Santoso?')" class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition cursor-pointer" title="Hapus Akun">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </td>
                </tr>

                <!-- Baris 3: Penyuluh -->
                <tr class="hover:bg-slate-50/70 transition" data-search="ir. siti aminah m.p. siti aminah penyuluh penyuluh pertanian akses internal aktif">
                    <td class="py-4 px-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                            <div>
                                <p class="font-bold text-slate-800">Ir. Siti Aminah, M.P.</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">user: penyuluh</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-4">
                        <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-[11px] font-semibold">
                            Penyuluh Pertanian
                        </span>
                    </td>
                    <td class="py-4 px-4">
                        <span class="text-slate-400 font-medium">Akses Internal</span>
                    </td>
                    <td class="py-4 px-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-[11px] font-semibold">
                            Aktif
                        </span>
                    </td>
                    <td class="py-4 px-4 text-right">
                        <button type="button" onclick="confirm('Hapus akun Ir. Siti Aminah, M.P.?')" class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition cursor-pointer" title="Hapus Akun">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </td>
                </tr>

                <tr id="adminUserEmptyRow" class="hidden">
                    <td colspan="5" class="py-10 px-4 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-2.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z"/>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-700">Pengguna tidak ditemukan.</p>
                            <p class="text-xs text-slate-500 mt-1">Coba ubah kata kunci pencarian.</p>
                            <button
                                id="adminUserEmptyReset"
                                type="button"
                                class="mt-3 px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition"
                            >
                                Reset Pencarian
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</section>

<!-- Modal Tambah Akun Baru -->
<div id="modalTambahAkun" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-900">Tambah Akun Pengguna Baru</h3>
            <button type="button" onclick="document.getElementById('modalTambahAkun').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 font-bold text-lg cursor-pointer">&times;</button>
        </div>

        <form action="#" method="POST" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                <input type="text" placeholder="Contoh: Ahmad Fauzi" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Username / Email</label>
                <input type="text" placeholder="Contoh: ahmad_tani" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Peran (Role)</label>
                <select class="w-full h-10 px-3 rounded-xl border border-slate-200 text-xs bg-white focus:outline-none focus:border-emerald-500">
                    <option value="petani">Petani Mandiri</option>
                    <option value="penyuluh">Penyuluh Pertanian</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Password Awal</label>
                <input type="password" placeholder="Minimal 8 karakter" class="w-full h-10 px-3 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-emerald-500">
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambahAkun').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                    Batal
                </button>
                <button type="button" onclick="document.getElementById('modalTambahAkun').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">
                    Simpan Akun
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    @vite(['resources/js/admin-pengguna.js'])
@endpush