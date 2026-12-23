<?php

// Semua isi halaman diatur di sini atau lewat .env (PKM_*).
return [
    'nama'    => env('PKM_NAMA', 'UPT Puskesmas Bagendit'),
    'alamat'  => env('PKM_ALAMAT', 'Jl. K.H. Hasan Arif No. 10, Desa Banyuresmi, Kec. Banyuresmi, Kab. Garut'),
    'telepon' => env('PKM_TELEPON', '(0262) 2443001'),
    'email'   => env('PKM_EMAIL', 'pkm-bagendit@garutkab.go.id'),
    'jam'     => env('PKM_JAM', 'Silakan cek pengumuman resmi puskesmas.'),

    'visi' => 'Terwujudnya masyarakat Bagendit yang sehat, mandiri, dan berdaya melalui pelayanan kesehatan yang bermutu.',
    'misi' => [
        'Memberikan pelayanan kesehatan yang ramah, bermutu, dan mudah dijangkau.',
        'Mendorong masyarakat untuk hidup sehat dan melakukan pencegahan penyakit.',
        'Membangun kerja sama dengan warga dan lintas sektor demi kesehatan bersama.',
    ],
    'moto' => 'Ramah dalam pelayanan, peduli terhadap sesama, professional dalam berkarya.',

    'berita' => [
        [
            'kategori' => 'Kegiatan',
            'tanggal' => '22 Desember 2026',
            'tanggal_iso' => '2026-12-22',
            'judul' => 'Pemeriksaan Kesehatan untuk Warga',
            'ringkasan' => 'Informasi kegiatan pemeriksaan kesehatan dan pelayanan puskesmas untuk masyarakat.',
            'gambar' => 'pemeriksaan-kesehatan-anak.png',
        ],
        [
            'kategori' => 'Imunisasi',
            'tanggal' => '18 Desember 2026',
            'tanggal_iso' => '2026-12-18',
            'judul' => 'Pelayanan Imunisasi Rutin',
            'ringkasan' => 'Informasi jadwal dan layanan imunisasi bagi anak serta kebutuhan kesehatan keluarga.',
            'gambar' => 'puskesmas-bagendit.png',
        ],
        [
            'kategori' => 'Edukasi',
            'tanggal' => '12 Desember 2026',
            'tanggal_iso' => '2026-12-12',
            'judul' => 'Edukasi Hidup Sehat Bersama',
            'ringkasan' => 'Kegiatan edukasi untuk meningkatkan kebiasaan hidup sehat dan pencegahan penyakit.',
            'gambar' => 'puskesmas-bagendit.png',
        ],
    ],

    'layanan' => [
        ['icon' => 'stetho', 'variant' => 'general', 'visual_label' => 'Pemeriksaan', 'judul' => 'Pemeriksaan Umum / Rawat Jalan', 'isi' => 'Termasuk alur pelayanan ILP.'],
        ['icon' => 'tooth', 'variant' => 'dental', 'judul' => 'Klinik Kesehatan Gigi & Mulut', 'isi' => 'Pelayanan kesehatan gigi dan mulut.'],
        ['icon' => 'users', 'variant' => 'family', 'visual_label' => 'KIA & KB', 'judul' => 'Klinik KIA / KB', 'isi' => 'Kesehatan Ibu dan Anak / Keluarga Berencana, termasuk kelas ibu hamil.'],
        ['icon' => 'syringe', 'variant' => 'immunization', 'visual_label' => 'Imunisasi', 'judul' => 'Imunisasi', 'isi' => 'Termasuk kegiatan seperti BIAS.'],
        ['icon' => 'plus', 'variant' => 'medical', 'visual_label' => 'Tindakan', 'judul' => 'Tindakan Medik Umum', 'isi' => 'Perawatan luka ringan/berat, perawatan luka jahitan, dan khitanan.'],
        ['icon' => 'shield', 'variant' => 'jkn', 'visual_label' => 'JKN', 'judul' => 'Layanan JKN / BPJS Kesehatan', 'isi' => 'Cek kanal resmi BPJS: PANDAWA 08118165165 atau Care Center 165.'],
    ],

    'nilai' => [
        ['judul' => 'Empati', 'isi' => 'Mendengar dengan sepenuh hati', 'warna' => 'green'],
        ['judul' => 'Kejelasan', 'isi' => 'Informasi yang mudah dimengerti', 'warna' => 'amber'],
        ['judul' => 'Kebersamaan', 'isi' => 'Sehat tumbuh bersama warga', 'warna' => 'coral'],
    ],
];
