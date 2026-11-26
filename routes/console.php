<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('notifiche:check')->dailyAt('08:00');

Schedule::call(function () {
    \App\Models\User::whereNull('email_verified_at')
        ->where('created_at', '<', now()->subHours(24))
        ->delete();
})->daily();

Schedule::job(new \App\Jobs\ProcessImportRules)->dailyAt('06:00');
