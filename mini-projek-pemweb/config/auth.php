<?php

return [

    // ... (bagian atas file) ...

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
            // --- MODIFIKASI BARIS DI BAWAH INI ---
            // Durasi dalam menit. 60 menit * 24 jam * 7 hari = 10080
            'remember' => 60 * 24 * 7, // 7 Days
            // --- AKHIR MODIFIKASI ---
        ],

        'sanctum' => [
            'driver' => 'sanctum',
            'provider' => null,
        ],
    ],

    // ... (sisa file) ...

];
