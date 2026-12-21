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
    'moto' => 'Ramah dalam pelayanan, peduli terhadap sesama, profesional dalam berkarya.',

    'layanan' => [
        ['icon' => 'stetho', 'judul' => 'Pemeriksaan Umum / Rawat Jalan', 'isi' => 'Termasuk alur pelayanan ILP.'],
        ['icon' => 'smile',  'judul' => 'Klinik Kesehatan Gigi & Mulut', 'isi' => 'Pelayanan kesehatan gigi dan mulut.'],
        ['icon' => 'users',  'judul' => 'Klinik KIA / KB', 'isi' => 'Kesehatan Ibu dan Anak / Keluarga Berencana, termasuk kelas ibu hamil.'],
        ['icon' => 'syringe', 'judul' => 'Imunisasi', 'isi' => 'Termasuk kegiatan seperti BIAS.'],
        ['icon' => 'plus',   'judul' => 'Tindakan Medik Umum', 'isi' => 'Perawatan luka ringan/berat, perawatan luka jahitan, dan khitanan.'],
        ['icon' => 'shield', 'judul' => 'Layanan JKN / BPJS Kesehatan', 'isi' => 'Cek kanal resmi BPJS: PANDAWA 08118165165 atau Care Center 165.'],
    ],

    'nilai' => [
        ['judul' => 'Empati', 'isi' => 'Mendengar dengan sepenuh hati', 'warna' => 'green'],
        ['judul' => 'Kejelasan', 'isi' => 'Informasi yang mudah dimengerti', 'warna' => 'amber'],
        ['judul' => 'Kebersamaan', 'isi' => 'Sehat tumbuh bersama warga', 'warna' => 'coral'],
    ],
];
