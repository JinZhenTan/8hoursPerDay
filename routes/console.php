<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Member B: release unchecked bookings as no-shows (and ban repeat offenders) every minute.
// On XAMPP run `php artisan schedule:work`, or `php artisan bookings:sweep` once.
Artisan::command('bookings:sweep', function (App\Services\BookingService $bookings) {
    $this->info($bookings->sweepNoShows().' booking(s) marked as no-shows.');
})->purpose('Mark confirmed bookings past their check-in window as no-shows');
Illuminate\Support\Facades\Schedule::command('bookings:sweep')->everyMinute();
