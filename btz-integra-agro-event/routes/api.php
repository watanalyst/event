<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EventAttendeeController;

Route::get('/event-attendees', [EventAttendeeController::class, 'index']);
Route::post('/event-attendees', [EventAttendeeController::class, 'store']);
Route::post('/event-attendees/{id}/print-label', [EventAttendeeController::class, 'printLabel']);
