<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class CurrencyController extends Controller
{
    /**
     * Convert currency
     */
    public function convertCurrency(Request $request)
    {
        $request->validate([
            'from' => 'required|string|size:3|upper',
            'to' => 'required|string|size:3|upper',
            'amount' => 'required|numeric|min:0.01'
        ]);

        $from = strtoupper($request->from);
        $to = strtoupper($request->to);
        $amount = $request->amount;

        if ($from === $to) {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'from' => $from,
                    'to' => $to,
                    'amount' => $amount,
                    'result' => $amount,
                    'rate' => 1
                ]
            ]);
        }

        $rate = $this->getRate($from, $to);
        
        if (!$rate) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get exchange rate'
            ], 500);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'from' => $from,
                'to' => $to,
                'amount' => $amount,
                'result' => round($amount * $rate, 2),
                'rate' => $rate,
                'timestamp' => now()->toIso8601String()
            ]
        ]);
    }

    /**
     * Get specific rate
     */
    public function getRate($from, $to)
    {
        $cacheKey = "rate_{$from}_{$to}";
        
        return Cache::remember($cacheKey, 1800, function () use ($from, $to) {
            return $this->fetchRate($from, $to);
        });
    }

    /**
     * Get all rates
     */
    public function getAllRates(Request $request)
    {
        $base = strtoupper($request->get('base', 'USD'));
        
        $cacheKey = "all_rates_{$base}";
        $rates = Cache::remember($cacheKey, 1800, function () use ($base) {
            return $this->fetchAllRates($base);
        });

        if (!$rates) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get rates'
            ], 500);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'base' => $base,
                'rates' => $rates,
                'timestamp' => now()->toIso8601String()
            ]
        ]);
    }

    /**
     * Fetch a single currency conversion rate
     */
    protected function fetchRate($from, $to)
    {
        $response = Http::get('https://api.exchangerate.host/convert', [
            'from' => $from,
            'to' => $to,
            'amount' => 1
        ]);

        if (!$response->successful() || !isset($response['info']['rate'])) {
            return null;
        }

        return $response['info']['rate'];
    }

    /**
     * Fetch all rates for the given base currency
     */
    protected function fetchAllRates($base)
    {
        $response = Http::get('https://api.exchangerate.host/latest', [
            'base' => $base
        ]);

        if (!$response->successful() || !isset($response['rates'])) {
            return null;
        }

        return $response['rates'];
    }

    /**
     * Get supported currencies
     */
    public function getSupportedCurrencies()
    {
        return response()->json([
            'status' => 'success',
            'data' => [
                ['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$'],
                ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€'],
                ['code' => 'IDR', 'name' => 'Indonesian Rupiah', 'symbol' => 'Rp'],
                ['code' => 'JPY', 'name' => 'Japanese Yen', 'symbol' => '¥'],
                ['code' => 'GBP', 'name' => 'British Pound', 'symbol' => '£'],
                ['code' => 'SGD', 'name' => 'Singapore Dollar', 'symbol' => 'S$'],
                ['code' => 'AUD', 'name' => 'Australian Dollar', 'symbol' => 'A$'],
                ['code' => 'CAD', 'name' => 'Canadian Dollar', 'symbol' => 'C$'],
                ['code' => 'CHF', 'name' => 'Swiss Franc', 'symbol' => 'CHF'],
                ['code' => 'CNY', 'name' => 'Chinese Yuan', 'symbol' => '¥'],
            ]
        ]);
    }
}