<?php

use App\Http\Controllers\ResolutionTypeController;
use Illuminate\Support\Facades\Route;

//Just use this here. There's no requirements for any other URLs
// or any authorisation so for now just be very simple.
// If there was more, I might use Laravel Sanctum because it
// will do API token checking for me.
Route::get('/api/reports/work-tasks/resolutions', [ResolutionTypeController::class, 'index']);
