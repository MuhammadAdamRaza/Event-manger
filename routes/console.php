<?php

use App\Jobs\SendEventRemindersJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('events:send-reminders {--hours=24}', function () {
    $hours = max(1, (int) $this->option('hours'));
    SendEventRemindersJob::dispatch($hours);
    $this->info("Dispatched event reminders job for events starting within {$hours} hour(s).");
})->purpose('Queue reminder emails for upcoming events');

Schedule::job(new SendEventRemindersJob(24))->hourly();
