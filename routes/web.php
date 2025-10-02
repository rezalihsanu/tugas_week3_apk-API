<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;  

// GANTI route default
Route::get('/', [WeatherController::class, 'index'])->name('weather.index');
Route::post('/weather/search', [WeatherController::class, 'search'])->name('weather.search');