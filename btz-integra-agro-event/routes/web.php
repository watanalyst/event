<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrintLabelController;

Route::get('/', function () {
    return view('app');
});

Route::get('/print/attendee-label/{id}', [PrintLabelController::class, 'attendeeLabel'])
    ->name('print.attendee-label');
