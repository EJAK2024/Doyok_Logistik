<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\Api\NewsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ========== HALAMAN UTAMA ==========
Route::get('/', function () {
    return view('dashboard');
})->name('home');
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// ========== PAKET ==========
Route::get('/packages', [PaketController::class, 'index'])->name('packages');
Route::get('/packages/{id}', [PaketController::class, 'show'])->name('packages.show');
Route::get('/track/{tracking_number}', [PaketController::class, 'track'])->name('packages.track');

// ========== MONITORING ==========
Route::get('/monitoring', function () {
    return view('monitoring.dashboard');
})->name('monitoring');

// ========== RISK ==========
Route::get('/risk-analysis', function () {
    return view('risk.analysis');
})->name('risk.analysis');

// ========== PORTS ==========
Route::get('/ports', function () {
    return view('ports.index');
})->name('ports.index');

// ========== NEWS ==========
Route::get('/news', function () {
    return view('news.index');
})->name('news.index');

// ========== CURRENCY ==========
Route::get('/currency', function () {
    return view('currency.converter');
})->name('currency.converter');

Route::get('/api/news', [NewsController::class, 'getLatestNews'])->name('api.news.latest_web');