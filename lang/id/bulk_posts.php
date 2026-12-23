<?php

declare(strict_types=1);

return [
    'title' => 'Posting massal',
    'more_options' => 'Cara lain membuat postingan',
    'channels' => [
        'title' => 'Saluran',
        'description' => 'Setiap postingan dikirim ke semua saluran yang kamu pilih.',
        'empty' => 'Hubungkan saluran untuk membuat postingan massal',
    ],
    'files' => [
        'title' => 'File',
        'description' => 'Setiap file menjadi satu postingan. Terbit sesuai urutan di sini.',
        'drop' => 'Letakkan gambar, video, atau PDF di sini',
        'add' => 'Pilih file',
        'limit' => 'Kamu bisa menambahkan hingga :max file sekaligus.',
    ],
    'post' => [
        'title' => 'Judul',
        'description' => 'Deskripsi',
        'move_up' => 'Pindah ke atas',
        'move_down' => 'Pindah ke bawah',
        'remove' => 'Hapus',
        'saved' => 'Tersimpan',
    ],
    'options' => [
        'title' => 'Opsi saluran',
        'description' => 'Opsi ini berlaku untuk semua postingan.',
    ],
    'trial_reel' => [
        'description' => 'Setiap video diposting sebagai tes reel di semua saluran Instagram yang kamu pilih.',
    ],
    'schedule' => [
        'title' => 'Jadwal',
        'spread' => 'Sebar ke beberapa hari',
        'spread_hint' => 'Pilih jumlah postingan per hari, dan TryPost mengatur jaraknya secara merata.',
        'queue' => 'Gunakan antrean',
        'queue_hint' => 'Setiap postingan mengisi waktu kosong berikutnya di saluran.',
        'queue_unavailable' => 'Untuk memakai antrean, atur waktu posting untuk: :channels.',
        'start' => 'Mulai pada',
        'per_day' => 'Postingan per hari',
        'first_time' => 'Postingan pertama',
        'last_time' => 'Postingan terakhir',
        'days' => 'Hari',
        'timezone' => 'Waktu dalam :timezone',
        'invalid' => 'Pilih minimal satu hari dan waktu terakhir setelah waktu pertama.',
    ],
    'blockers' => [
        'channels' => 'Pilih minimal satu saluran.',
        'files' => 'Tambahkan minimal satu file.',
        'uploads' => 'Tunggu unggahan selesai dan hapus yang gagal.',
        'issues' => 'Beberapa file tidak cocok untuk suatu saluran. Periksa peringatan di postingan.',
    ],
    'actions' => [
        'save_drafts' => 'Simpan sebagai draf',
        'schedule' => 'Jadwalkan (:count)',
        'request_approval' => 'Minta persetujuan (:count)',
    ],
    'progress' => 'Menyimpan postingan: :saved dari :total',
    'result' => [
        'saved' => 'Postingan tersimpan: :count',
        'partial' => 'Postingan tersimpan: :saved dari :total. Periksa pesan di postingan lainnya lalu coba lagi.',
    ],
    'errors' => [
        'save_failed' => 'Postingan ini tidak dapat disimpan. Periksa koneksimu lalu coba lagi.',
    ],
    'discard' => [
        'title' => 'Keluar tanpa menyimpan?',
        'description' => 'Postingan yang belum disimpan akan hilang.',
        'action' => 'Keluar',
    ],
];
