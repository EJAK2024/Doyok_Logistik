<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PaketController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\RiskController;
use App\Http\Controllers\Api\PortController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\CurrencyController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ========== API DASHBOARD (DOKUMENTASI) ==========
Route::get('/dashboard', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Global Package Monitoring System API',
        'version' => '1.0.0',
        'timestamp' => now()->toIso8601String(),
    ]);
})->name('api.dashboard');

// ========== PAKET / DASHBOARD ==========
Route::get('/packages', [PaketController::class, 'getAllPackages'])->name('api.packages.index');
Route::get('/packages/stats', [PaketController::class, 'getStats'])->name('api.packages.stats');
Route::get('/packages/track/{tracking_number}', [PaketController::class, 'trackPackage'])->name('api.packages.track');
Route::get('/packages/{id}', [PaketController::class, 'getPackageDetail'])->name('api.packages.detail');

// ========== NEWS / BERITA (Ditaruh di atas rute dynamic agar aman) ==========
Route::get('/news/categories', [NewsController::class, 'getCategories'])->name('api.news.categories');
Route::get('/news/search', [NewsController::class, 'searchNews'])->name('api.news.search');
Route::get('/news', [NewsController::class, 'getLatestNews'])->name('api.news.latest');
Route::get('/news/{id}', [NewsController::class, 'getNewsById'])->name('api.news.detail');

// ========== COUNTRY ==========
Route::get('/countries', [CountryController::class, 'getAllCountries'])->name('api.countries.all');
Route::get('/countries/{code}/cities', [CountryController::class, 'getCities'])->name('api.countries.cities');
Route::get('/countries/{code}', [CountryController::class, 'getCountryData'])->name('api.countries.detail');

// ========== RISK ANALISIS ==========
Route::get('/risk/multi', [RiskController::class, 'checkMultiRisk'])->name('api.risk.multi');
Route::get('/risk/countries', [RiskController::class, 'getAvailableCountries'])->name('api.risk.countries');
Route::get('/risk/{code}', [RiskController::class, 'checkRisk'])->name('api.risk.check');

// ========== PORTS / PELABUHAN ==========
Route::get('/ports/detail/{id}', [PortController::class, 'getPortDetails'])->name('api.ports.detail');
Route::get('/ports/search', [PortController::class, 'searchPorts'])->name('api.ports.search');
Route::get('/ports/types', [PortController::class, 'getPortTypes'])->name('api.ports.types');
Route::get('/ports/{code}', [PortController::class, 'getPorts'])->name('api.ports.by-country');

// ========== CURRENCY / MATA UANG ==========
Route::post('/currency/convert', [CurrencyController::class, 'convertCurrency'])->name('api.currency.convert');
Route::get('/currency/rates', [CurrencyController::class, 'getAllRates'])->name('api.currency.rates');
Route::get('/currency/supported', [CurrencyController::class, 'getSupportedCurrencies'])->name('api.currency.supported');
Route::get('/currency/rate/{from}/{to}', [CurrencyController::class, 'getRate'])->name('api.currency.rate');