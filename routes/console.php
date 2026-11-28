<?php

use App\Jobs\PurgeOldTrashedItemsJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Jadwalkan pembersihan otomatis data soft-delete > 30 hari setiap hari
Schedule::job(new PurgeOldTrashedItemsJob)->daily();
