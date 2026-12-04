<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule; // <-- Tambahkan import facade Schedule ini

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// =========================================================================
// AUTOMATED TASK SCHEDULER (LARAVEL 12)
// =========================================================================

// Mengatur auto-closing berjalan otomatis setiap akhir bulan jam 23:59
Schedule::command('stok:auto-closing')->lastDayOfMonth('23:59');