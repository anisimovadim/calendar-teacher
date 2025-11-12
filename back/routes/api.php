<?php

use App\Models\CalendarDate;
use App\Models\CalendarMark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/', function () {
    return response()->json([
        'message' => 'Backend работает!',
        'version' => 'Laravel 9',
        'status' => 'OK',
        'timestamp' => now(),
        'endpoints' => [
            'calendar-marks' => [
                'index' => 'GET /api/calendar-marks',
                'store' => 'POST /api/calendar-marks',
                'update' => 'PUT /api/calendar-marks/{id}',
                'destroy' => 'DELETE /api/calendar-marks/{id}'
            ],
            'calendar-dates' =>[
                'index' => 'GET /api/calendar-dates',
                'store' => 'POST /api/calendar-dates',
                'update' => 'PUT /api/calendar-dates/{id}',
                'destroy' => 'DELETE /api/calendar-dates/{id}'
            ]
        ]
    ]);
});


Route::apiResource('calendar-marks', CalendarMark::class);
Route::apiResource('calendar-dates', CalendarDate::class);
