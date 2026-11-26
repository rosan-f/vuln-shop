<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

Route::post('/import', [ApiController::class, 'import']);
Route::get('/prefs', [ApiController::class, 'getPrefs']);
Route::post('/prefs', [ApiController::class, 'setPrefs']);
