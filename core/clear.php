<?php

// روشن کردن گزارش خطا برای جلوگیری از صفحه سفید
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Autoload لاراول
require __DIR__ . '/vendor/autoload.php';

// بوت لاراول
$app = require_once __DIR__ . '/bootstrap/app.php';

// اجرای Artisan از طریق Kernel
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

// پاک کردن کش
$kernel->call('optimize:clear');

echo "Cache Cleared ✅";
