<?php

/*
|--------------------------------------------------------------------------
| Vercel Fix: Read-Only Filesystem
|--------------------------------------------------------------------------
|
| Script ini memaksa Laravel menggunakan folder /tmp (temporary)
| untuk semua aktivitas tulis-menulis (Log, Cache, Session, View).
|
*/

// 1. Tentukan folder sementara di Vercel
$tmpDir = '/tmp/laravel-fix';

// 2. Buat struktur folder di /tmp jika belum ada
if (!is_dir($tmpDir)) {
    // Folder utama
    mkdir($tmpDir, 0777, true);
    
    // Folder untuk Storage & Views
    mkdir($tmpDir . '/storage/app', 0777, true);
    mkdir($tmpDir . '/storage/framework/cache', 0777, true);
    mkdir($tmpDir . '/storage/framework/views', 0777, true);
    mkdir($tmpDir . '/storage/framework/sessions', 0777, true);
    mkdir($tmpDir . '/storage/logs', 0777, true);
    
    // Folder KHUSUS untuk Bootstrap Cache (Solusi error kamu)
    mkdir($tmpDir . '/bootstrap/cache', 0777, true);
}

// 3. Set Environment Variable untuk mengalihkan Laravel ke folder /tmp
// Ini jurus kuncinya:
putenv('APP_STORAGE=' . $tmpDir . '/storage');
putenv('VIEW_COMPILED_PATH=' . $tmpDir . '/storage/framework/views');
putenv('APP_PACKAGES_CACHE=' . $tmpDir . '/bootstrap/cache/packages.php');
putenv('APP_SERVICES_CACHE=' . $tmpDir . '/bootstrap/cache/services.php');
putenv('APP_ROUTES_CACHE=' . $tmpDir . '/bootstrap/cache/routes-v7.php');
putenv('APP_EVENTS_CACHE=' . $tmpDir . '/bootstrap/cache/events-v7.php');
putenv('APP_CONFIG_CACHE=' . $tmpDir . '/bootstrap/cache/config.php');

// 4. Jalankan Laravel seperti biasa
require __DIR__ . '/../public/index.php';