<?php

/*
 * Web services between modules, prefix /api/v1 (IFA format, X-API-KEY required).
 * Each member adds their provider routes in their own group below.
 */

use App\Support\ApiResponse;
use Illuminate\Support\Facades\Route;

Route::middleware('api.key')->group(function () {

    // Health check used to prove the IFA envelope works end to end.
    Route::get('/ping', fn () => ApiResponse::success(['service' => 'Campus Hub']));

    // Member A: Ng Shao Kang (users, restrictions, clubs)
    // Member B: Tan Jin Zhen (facilities, bookings)
    // Member C: Tang Jun Ping (events, merit)
    // Member D: Ng Wei Hong (equipment, loans)
});
