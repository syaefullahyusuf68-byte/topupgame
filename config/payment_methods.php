<?php
$merchantName = 'Yusuf_store, Service';

return [
    'qris' => [
        'label'       => 'QRIS',
        'description' => "Scan QRIS {$merchantName} lewat aplikasi yang mendukung QRIS.",
        'image'       => 'assets/images/qris-yusuf-store.webp',
    ],
    'ewallet' => [
        'DANA'      => ['label' => 'DANA',      'account_name' => $merchantName, 'number' => 'ISI NOMOR DANA DI SINI'],
        'OVO'       => ['label' => 'OVO',       'account_name' => $merchantName, 'number' => 'ISI NOMOR OVO DI SINI'],
        'GoPay'     => ['label' => 'GoPay',     'account_name' => $merchantName, 'number' => 'ISI NOMOR GOPAY DI SINI'],
        'ShopeePay' => ['label' => 'ShopeePay', 'account_name' => $merchantName, 'number' => 'ISI NOMOR SHOPEEPAY DI SINI'],
    ],
    'bank' => [
        'BCA'     => ['label' => 'BCA',     'account_name' => $merchantName, 'number' => 'ISI NOMOR REKENING BCA DI SINI'],
        'BRI'     => ['label' => 'BRI',     'account_name' => $merchantName, 'number' => 'ISI NOMOR REKENING BRI DI SINI'],
        'BNI'     => ['label' => 'BNI',     'account_name' => $merchantName, 'number' => 'ISI NOMOR REKENING BNI DI SINI'],
        'Mandiri' => ['label' => 'Mandiri', 'account_name' => $merchantName, 'number' => 'ISI NOMOR REKENING MANDIRI DI SINI'],
    ],
];