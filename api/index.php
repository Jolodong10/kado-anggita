<?php

// Trik untuk Vercel (Serverless)
// Membuat folder penyimpanan sementara di /tmp (satu-satunya folder yang boleh ditulis)
$storage = '/tmp/storage';
if (!is_dir($storage)) {
    mkdir($storage . '/framework/views', 0777, true);
    mkdir($storage . '/framework/cache', 0777, true);
    mkdir($storage . '/framework/sessions', 0777, true);
    mkdir($storage . '/logs', 0777, true);
    mkdir($storage . '/app', 0777, true);
}

// Redirect log Laravel ke /tmp
putenv('APP_STORAGE=' . $storage);

require __DIR__ . '/../public/index.php';