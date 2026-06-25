<?php

use App\Http\Controllers\PaketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [PaketController::class, 'index']);
Route::get('/api/monitoring-stats', [PaketController::class, 'getStats']);