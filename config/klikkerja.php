<?php

return [

    // Akun Admin di hosting, dibaca AdminSeeder. Di komputer sendiri tidak dipakai.
    'admin_email' => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),

    // Kata sandi akun contoh saat DemoSeeder dijalankan di hosting. Di komputer sendiri tidak dipakai.
    'demo_password' => env('DEMO_PASSWORD'),

    // Server perantara yang dipercaya memberi tahu bahwa pengunjung memakai https. '*' = semua.
    'trusted_proxies' => env('TRUSTED_PROXIES') ?: null,

];
