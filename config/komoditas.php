<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Komoditas Tanaman & Parameter Pertumbuhan
    |--------------------------------------------------------------------------
    | Konfigurasi untuk mengisi otomatis jadwal tanam berdasarkan komoditas.
    | Semua hari dihitung dari tanggal tanam (HST = Hari Setelah Tanam).
    */

    'komoditas' => [
        'cabai_merah' => [
            'nama' => 'Cabai Merah',
            'ikon' => '🌶️',
            'durasi_panen_hari' => 75, // ~2.5 bulan
            'fase' => [
                'vegetatif' => ['mulai_hst' => 1, 'selesai_hst' => 30, 'label' => 'Fase Vegetatif (1-30 HST)'],
                'generatif_awal' => ['mulai_hst' => 31, 'selesai_hst' => 50, 'label' => 'Fase Generatif Awal (31-50 HST)'],
                'generatif_buah' => ['mulai_hst' => 51, 'selesai_hst' => 75, 'label' => 'Fase Buah & Panen (51-75 HST)'],
            ],
            'pemupukan' => [
                ['hst' => 7, 'jenis' => 'Urea (N)', 'dosis' => '50 kg/ha', 'catatan' => 'Pupuk dasar N'],
                ['hst' => 14, 'jenis' => 'NPK 16-16-16', 'dosis' => '100 kg/ha', 'catatan' => 'Pemupukan susulan 1'],
                ['hst' => 21, 'jenis' => 'KCL (K)', 'dosis' => '50 kg/ha', 'catatan' => 'Untuk perkembangan akar'],
                ['hst' => 35, 'jenis' => 'NPK 16-16-16', 'dosis' => '100 kg/ha', 'catatan' => 'Pemupukan susulan 2 - pre flowering'],
                ['hst' => 50, 'jenis' => 'KCL + Boron', 'dosis' => '75 kg/ha', 'catatan' => 'Pengisian buah & kualitas'],
                ['hst' => 60, 'jenis' => 'NPK 10-30-10', 'dosis' => '75 kg/ha', 'catatan' => 'Pertahankan hasil panen'],
            ],
            'penyemprotan' => [
                ['hst' => 10, 'jenis' => 'Insektisida Sistemic', 'target' => 'Trips & Kutu Kebul', 'catatan' => 'Pencegahan awal'],
                ['hst' => 20, 'jenis' => 'Fungisida', 'target' => 'Layu Fusarium & Antraknosa', 'catatan' => 'Proteksi daun muda'],
                ['hst' => 30, 'jenis' => 'Insektisida Kontak', 'target' => 'Ulat Buah & Armyworm', 'catatan' => 'Masa berbunga'],
                ['hst' => 40, 'jenis' => 'Fungisida + Insektisida', 'target' => 'Hama & Penyakit Buah', 'catatan' => 'Masa pembentukan buah'],
                ['hst' => 55, 'jenis' => 'Insektisida', 'target' => 'Bercak Coklat & Thrips', 'catatan' => 'Sebelum panen'],
                ['hst' => 65, 'jenis' => 'Fungisida', 'target' => 'Busuk Buah', 'catatan' => 'Masa panen'],
            ],
        ],
        'tomat' => [
            'nama' => 'Tomat',
            'ikon' => '🍅',
            'durasi_panen_hari' => 90, // ~3 bulan
            'fase' => [
                'vegetatif' => ['mulai_hst' => 1, 'selesai_hst' => 35, 'label' => 'Fase Vegetatif (1-35 HST)'],
                'generatif_awal' => ['mulai_hst' => 36, 'selesai_hst' => 60, 'label' => 'Fase Berbunga & Set Buah (36-60 HST)'],
                'generatif_buah' => ['mulai_hst' => 61, 'selesai_hst' => 90, 'label' => 'Fase Perkembangan & Panen Buah (61-90 HST)'],
            ],
            'pemupukan' => [
                ['hst' => 7, 'jenis' => 'Urea', 'dosis' => '50 kg/ha', 'catatan' => 'Pertumbuhan daun awal'],
                ['hst' => 14, 'jenis' => 'NPK 16-16-16', 'dosis' => '150 kg/ha', 'catatan' => 'Pemupukan susulan 1'],
                ['hst' => 21, 'jenis' => 'KCL', 'dosis' => '50 kg/ha', 'catatan' => 'Penguatan batang'],
                ['hst' => 30, 'jenis' => 'NPK 16-16-16', 'dosis' => '150 kg/ha', 'catatan' => 'Pre-flowering'],
                ['hst' => 45, 'jenis' => 'KCL + Boron + Kalsium', 'dosis' => '100 kg/ha', 'catatan' => 'Kualitas buah & mencegah BER'],
                ['hst' => 60, 'jenis' => 'NPK 10-30-10', 'dosis' => '100 kg/ha', 'catatan' => 'Pengisian buah'],
                ['hst' => 75, 'jenis' => 'KCL', 'dosis' => '50 kg/ha', 'catatan' => 'Pertahankan kualitas panen'],
            ],
            'penyemprotan' => [
                ['hst' => 10, 'jenis' => 'Insektisida Sistemic', 'target' => 'Kutu Putih & Trips', 'catatan' => 'Pencegahan virus'],
                ['hst' => 20, 'jenis' => 'Fungisida', 'target' => 'Layu Bakteri & Blight', 'catatan' => 'Proteksi tanaman muda'],
                ['hst' => 30, 'jenis' => 'Insektisida', 'target' => 'Ulat Buah & Laron', 'catatan' => 'Masa berbunga'],
                ['hst' => 40, 'jenis' => 'Fungisida + Insektisida', 'target' => 'Embun Tepung & Hama Buah', 'catatan' => 'Masa set buah'],
                ['hst' => 55, 'jenis' => 'Insektisida', 'target' => 'Bercak Coklat & Thrips', 'catatan' => 'Perkembangan buah'],
                ['hst' => 70, 'jenis' => 'Fungisida', 'target' => 'Busuk Buah & Antraknosa', 'catatan' => 'Pra panen'],
                ['hst' => 80, 'jenis' => 'Fungisida', 'target' => 'Busuk Akhir', 'catatan' => 'Masa panen'],
            ],
        ],
        'bawang_merah' => [
            'nama' => 'Bawang Merah',
            'ikon' => '🧅',
            'durasi_panen_hari' => 70,
            'fase' => [
                'vegetatif' => ['mulai_hst' => 1, 'selesai_hst' => 30, 'label' => 'Fase Vegetatif & Pembentukan Umbi (1-30 HST)'],
                'pembesaran_umbi' => ['mulai_hst' => 31, 'selesai_hst' => 55, 'label' => 'Fase Pembesaran Umbi (31-55 HST)'],
                'pematangan' => ['mulai_hst' => 56, 'selesai_hst' => 70, 'label' => 'Fase Pematangan & Panen (56-70 HST)'],
            ],
            'pemupukan' => [
                ['hst' => 7, 'jenis' => 'Urea', 'dosis' => '50 kg/ha', 'catatan' => 'Pertumbuhan daun'],
                ['hst' => 14, 'jenis' => 'NPK 16-16-16', 'dosis' => '100 kg/ha', 'catatan' => 'Susulan 1'],
                ['hst' => 21, 'jenis' => 'KCL', 'dosis' => '50 kg/ha', 'catatan' => 'Pembentukan umbi'],
                ['hst' => 35, 'jenis' => 'NPK 16-16-16', 'dosis' => '100 kg/ha', 'catatan' => 'Pembesaran umbi'],
                ['hst' => 50, 'jenis' => 'KCL + Sulfur', 'dosis' => '75 kg/ha', 'catatan' => 'Kualitas & aroma bawang'],
            ],
            'penyemprotan' => [
                ['hst' => 10, 'jenis' => 'Insektisida', 'target' => 'Trips & Laron', 'catatan' => 'Daun muda'],
                ['hst' => 20, 'jenis' => 'Fungisida', 'target' => 'Layu Fusarium & Bercak Daun', 'catatan' => 'Proteksi akar & daun'],
                ['hst' => 30, 'jenis' => 'Insektisida', 'target' => 'Ulat Daun', 'catatan' => 'Masa vegetatif'],
                ['hst' => 40, 'jenis' => 'Fungisida', 'target' => 'Antraknosa & Busuk Umbi', 'catatan' => 'Masa pembesaran umbi'],
                ['hst' => 55, 'jenis' => 'Fungisida', 'target' => 'Busuk Umbi', 'catatan' => 'Pra panen'],
            ],
        ],
        'cabai_rawit' => [
            'nama' => 'Cabai Rawit',
            'ikon' => '🌶️',
            'durasi_panen_hari' => 70,
            'fase' => [
                'vegetatif' => ['mulai_hst' => 1, 'selesai_hst' => 25, 'label' => 'Fase Vegetatif (1-25 HST)'],
                'generatif_awal' => ['mulai_hst' => 26, 'selesai_hst' => 45, 'label' => 'Fase Berbunga (26-45 HST)'],
                'generatif_buah' => ['mulai_hst' => 46, 'selesai_hst' => 70, 'label' => 'Fase Buah & Panen (46-70 HST)'],
            ],
            'pemupukan' => [
                ['hst' => 7, 'jenis' => 'Urea', 'dosis' => '40 kg/ha', 'catatan' => 'Pertumbuhan awal'],
                ['hst' => 14, 'jenis' => 'NPK 16-16-16', 'dosis' => '80 kg/ha', 'catatan' => 'Susulan 1'],
                ['hst' => 21, 'jenis' => 'KCL', 'dosis' => '40 kg/ha', 'catatan' => 'Penguatan tanaman'],
                ['hst' => 30, 'jenis' => 'NPK 16-16-16', 'dosis' => '80 kg/ha', 'catatan' => 'Pre-flowering'],
                ['hst' => 45, 'jenis' => 'KCL + Boron', 'dosis' => '60 kg/ha', 'catatan' => 'Pengisian buah kecil'],
                ['hst' => 55, 'jenis' => 'NPK 10-30-10', 'dosis' => '60 kg/ha', 'catatan' => 'Kualitas rasa pedas'],
            ],
            'penyemprotan' => [
                ['hst' => 10, 'jenis' => 'Insektisida Sistemic', 'target' => 'Trips & Kutu', 'catatan' => 'Pencegahan virus'],
                ['hst' => 20, 'jenis' => 'Fungisida', 'target' => 'Antraknosa & Layu', 'catatan' => 'Proteksi daun'],
                ['hst' => 30, 'jenis' => 'Insektisida', 'target' => 'Ulat Buah', 'catatan' => 'Masa berbunga'],
                ['hst' => 40, 'jenis' => 'Fungisida + Insektisida', 'target' => 'Hama Buah', 'catatan' => 'Masa buah muda'],
                ['hst' => 50, 'jenis' => 'Insektisida', 'target' => 'Thrips & Kutu', 'catatan' => 'Masa panen'],
                ['hst' => 60, 'jenis' => 'Fungisida', 'target' => 'Busuk Buah', 'catatan' => 'Pra panen'],
            ],
        ],
        'melon' => [
            'nama' => 'Melon',
            'ikon' => '🍈',
            'durasi_panen_hari' => 80,
            'fase' => [
                'vegetatif' => ['mulai_hst' => 1, 'selesai_hst' => 25, 'label' => 'Fase Vegetatif & Rambat (1-25 HST)'],
                'generatif_awal' => ['mulai_hst' => 26, 'selesai_hst' => 45, 'label' => 'Fase Berbunga & Set Buah (26-45 HST)'],
                'generatif_buah' => ['mulai_hst' => 46, 'selesai_hst' => 80, 'label' => 'Fase Perkembangan & Pematangan Buah (46-80 HST)'],
            ],
            'pemupukan' => [
                ['hst' => 7, 'jenis' => 'Urea', 'dosis' => '50 kg/ha', 'catatan' => 'Pertumbuhan rambat'],
                ['hst' => 14, 'jenis' => 'NPK 16-16-16', 'dosis' => '100 kg/ha', 'catatan' => 'Susulan 1'],
                ['hst' => 21, 'jenis' => 'KCL', 'dosis' => '50 kg/ha', 'catatan' => 'Pembentukan bunga'],
                ['hst' => 30, 'jenis' => 'NPK 16-16-16', 'dosis' => '100 kg/ha', 'catatan' => 'Set buah'],
                ['hst' => 45, 'jenis' => 'KCL + Kalsium + Boron', 'dosis' => '100 kg/ha', 'catatan' => 'Kualitas & manis buah'],
                ['hst' => 60, 'jenis' => 'KCL', 'dosis' => '50 kg/ha', 'catatan' => 'Pematangan buah'],
            ],
            'penyemprotan' => [
                ['hst' => 10, 'jenis' => 'Insektisida', 'target' => 'Kutu Kebul & Trips', 'catatan' => 'Daun muda'],
                ['hst' => 20, 'jenis' => 'Fungisida', 'target' => 'Embun Tepung & Layu', 'catatan' => 'Proteksi daun'],
                ['hst' => 30, 'jenis' => 'Insektisida', 'target' => 'Ulat Buah & Belatung', 'catatan' => 'Masa berbunga'],
                ['hst' => 40, 'jenis' => 'Fungisida + Insektisida', 'target' => 'Hama & Penyakit Buah', 'catatan' => 'Buah setengah matang'],
                ['hst' => 55, 'jenis' => 'Fungisida', 'target' => 'Antraknosa & Busuk Buah', 'catatan' => 'Pra panen'],
                ['hst' => 70, 'jenis' => 'Fungisida', 'target' => 'Busuk Akhir', 'catatan' => 'Masa panen'],
            ],
        ],
        'timun' => [
            'nama' => 'Timun',
            'ikon' => '🥒',
            'durasi_panen_hari' => 60,
            'fase' => [
                'vegetatif' => ['mulai_hst' => 1, 'selesai_hst' => 20, 'label' => 'Fase Vegetatif (1-20 HST)'],
                'generatif_awal' => ['mulai_hst' => 21, 'selesai_hst' => 35, 'label' => 'Fase Berbunga & Set Buah (21-35 HST)'],
                'generatif_buah' => ['mulai_hst' => 36, 'selesai_hst' => 60, 'label' => 'Fase Buah & Panen Berkala (36-60 HST)'],
            ],
            'pemupukan' => [
                ['hst' => 7, 'jenis' => 'Urea', 'dosis' => '50 kg/ha', 'catatan' => 'Pertumbuhan rambat'],
                ['hst' => 14, 'jenis' => 'NPK 16-16-16', 'dosis' => '100 kg/ha', 'catatan' => 'Susulan 1'],
                ['hst' => 21, 'jenis' => 'KCL', 'dosis' => '50 kg/ha', 'catatan' => 'Pembentukan bunga'],
                ['hst' => 30, 'jenis' => 'NPK 16-16-16', 'dosis' => '100 kg/ha', 'catatan' => 'Set buah pertama'],
                ['hst' => 40, 'jenis' => 'KCL + Boron', 'dosis' => '75 kg/ha', 'catatan' => 'Kualitas buah'],
                ['hst' => 50, 'jenis' => 'NPK 10-30-10', 'dosis' => '75 kg/ha', 'catatan' => 'Pertahankan produksi'],
            ],
            'penyemprotan' => [
                ['hst' => 10, 'jenis' => 'Insektisida', 'target' => 'Kutu & Trips', 'catatan' => 'Daun muda'],
                ['hst' => 18, 'jenis' => 'Fungisida', 'target' => 'Embun Tepung & Anggur', 'catatan' => 'Proteksi daun'],
                ['hst' => 25, 'jenis' => 'Insektisida', 'target' => 'Ulat Buah', 'catatan' => 'Masa berbunga'],
                ['hst' => 35, 'jenis' => 'Fungisida + Insektisida', 'target' => 'Hama Buah', 'catatan' => 'Buah muda'],
                ['hst' => 45, 'jenis' => 'Fungisida', 'target' => 'Busuk Buah', 'catatan' => 'Masa panen'],
            ],
        ],
        'terong' => [
            'nama' => 'Terong',
            'ikon' => '🍆',
            'durasi_panen_hari' => 85,
            'fase' => [
                'vegetatif' => ['mulai_hst' => 1, 'selesai_hst' => 30, 'label' => 'Fase Vegetatif (1-30 HST)'],
                'generatif_awal' => ['mulai_hst' => 31, 'selesai_hst' => 55, 'label' => 'Fase Berbunga & Set Buah (31-55 HST)'],
                'generatif_buah' => ['mulai_hst' => 56, 'selesai_hst' => 85, 'label' => 'Fase Panen Berkelanjutan (56-85 HST)'],
            ],
            'pemupukan' => [
                ['hst' => 7, 'jenis' => 'Urea', 'dosis' => '50 kg/ha', 'catatan' => 'Pertumbuhan daun'],
                ['hst' => 14, 'jenis' => 'NPK 16-16-16', 'dosis' => '150 kg/ha', 'catatan' => 'Susulan 1'],
                ['hst' => 21, 'jenis' => 'KCL', 'dosis' => '50 kg/ha', 'catatan' => 'Penguatan batang'],
                ['hst' => 30, 'jenis' => 'NPK 16-16-16', 'dosis' => '150 kg/ha', 'catatan' => 'Pre-flowering'],
                ['hst' => 45, 'jenis' => 'KCL + Boron + Kalsium', 'dosis' => '100 kg/ha', 'catatan' => 'Kualitas buah'],
                ['hst' => 60, 'jenis' => 'NPK 10-30-10', 'dosis' => '100 kg/ha', 'catatan' => 'Produksi berkelanjutan'],
                ['hst' => 75, 'jenis' => 'KCL', 'dosis' => '50 kg/ha', 'catatan' => 'Akhir musim'],
            ],
            'penyemprotan' => [
                ['hst' => 10, 'jenis' => 'Insektisida', 'target' => 'Kutu & Trips', 'catatan' => 'Daun muda'],
                ['hst' => 20, 'jenis' => 'Fungisida', 'target' => 'Layu & Embun Tepung', 'catatan' => 'Proteksi tanaman'],
                ['hst' => 30, 'jenis' => 'Insektisida', 'target' => 'Ulat Buah & Laron', 'catatan' => 'Masa berbunga'],
                ['hst' => 40, 'jenis' => 'Fungisida + Insektisida', 'target' => 'Hama Buah', 'catatan' => 'Set buah'],
                ['hst' => 55, 'jenis' => 'Insektisida', 'target' => 'Bercak & Thrips', 'catatan' => 'Produksi'],
                ['hst' => 70, 'jenis' => 'Fungisida', 'target' => 'Busuk Buah', 'catatan' => 'Pra panen'],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Helper Functions
    |--------------------------------------------------------------------------
    */

    'default_komoditas' => 'cabai_merah',

];