<?php
/*
 * PENGATURAN TUJUAN PEMBAYARAN NEXORA
 * Ganti nomor rekening dan nomor e-wallet di bawah dengan milik penerima yang benar.
 * QRIS memakai gambar assets/images/qris-yusuf-store.webp yang diberikan pemilik website.
 */
return [
    'qris' => [
        'label' => 'QRIS',
        'description' => 'Scan QRIS Yusuf_store, Service melalui aplikasi pembayaran yang mendukung QRIS.',
        'image' => 'assets/images/qris-yusuf-store.webp',
    ],
    'ewallet' => [
        'DANA' => ['label' => 'DANA', 'account_name' => 'Yusuf_store, Service', 'number' => 'ISI NOMOR DANA DI SINI'],
        'OVO' => ['label' => 'OVO', 'account_name' => 'Yusuf_store, Service', 'number' => 'ISI NOMOR OVO DI SINI'],
        'GoPay' => ['label' => 'GoPay', 'account_name' => 'Yusuf_store, Service', 'number' => 'ISI NOMOR GOPAY DI SINI'],
        'ShopeePay' => ['label' => 'ShopeePay', 'account_name' => 'Yusuf_store, Service', 'number' => 'ISI NOMOR SHOPEEPAY DI SINI'],
    ],
    'bank' => [
        'BCA' => ['label' => 'BCA', 'account_name' => 'Yusuf_store, Service', 'number' => 'ISI NOMOR REKENING BCA DI SINI'],
        'BRI' => ['label' => 'BRI', 'account_name' => 'Yusuf_store, Service', 'number' => 'ISI NOMOR REKENING BRI DI SINI'],
        'BNI' => ['label' => 'BNI', 'account_name' => 'Yusuf_store, Service', 'number' => 'ISI NOMOR REKENING BNI DI SINI'],
        'Mandiri' => ['label' => 'Mandiri', 'account_name' => 'Yusuf_store, Service', 'number' => 'ISI NOMOR REKENING MANDIRI DI SINI'],
    ],
];
