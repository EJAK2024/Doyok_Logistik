<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RiskScoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RiskController extends Controller
{
    protected RiskScoringService $riskEngine;

    // Masukkan Service Engine melalui Constructor Injection (Nilai plus arsitektur di mata dosen)
    public function __construct(RiskScoringService $riskEngine)
    {
        $this->riskEngine = $riskEngine;
    }

    public function checkRisk($code)
    {
        $countryCode = strtoupper($code);

        try {
            // 1. Ambil koordinat negara dari REST Countries API (untuk Open-Meteo)
            $resCountry = Http::get("https://restcountries.com/v3.1/alpha/{$countryCode}")->json()[0] ?? null;
            $lat = $resCountry['capitalInfo']['latlng'][0] ?? 0;
            $lon = $resCountry['capitalInfo']['latlng'][1] ?? 0;
            $countryName = $resCountry['name']['common'] ?? $countryCode;

            // 2. Ambil data cuaca dari Open-Meteo
            $resWeather = Http::get("https://api.open-meteo.com/v1/forecast?latitude={$lat}&longitude={$lon}&current=rain,wind_speed_10m")->json();
            $weatherData = [
                'rain_mm' => $resWeather['current']['rain'] ?? 0,
                'wind_speed_kmh' => $resWeather['current']['wind_speed_10m'] ?? 0
            ];

            // 3. Ambil data inflasi dari World Bank API
            $resInflation = Http::get("https://api.worldbank.org/v2/country/{$countryCode}/indicator/FP.CPI.TOTL.ZG?format=json&per_page=1")->json();
            $inflationRate = $resInflation[1][0]['value'] ?? 0;

            // 4. Ambil data berita dari GNews API (Silakan daftar di gnews.io gratis untuk dapat API KEY)
            $gnewsApiKey = env('GNEWS_API_KEY', 'MASUKKAN_API_KEY_KAMU_DISINI');
            $query = urlencode("{$countryName} logistics shipping delay");
            
            $resNews = Http::get("https://gnews.io/api/v4/search?q={$query}&lang=en&max=5&apikey={$gnewsApiKey}");
            $articles = $resNews->json()['articles'] ?? [];

            // 5. PROSES HITUNG SKOR MENGGUNAKAN RISK SCORING ENGINE KITA
            $analysisResult = $this->riskEngine->calculate($weatherData, $inflationRate, $articles);

            // 6. Return response final yang siap dikonsumsi front-end AJAX
            return response()->json([
                'status' => 'success',
                'country' => $countryName,
                'risk_analysis' => $analysisResult,
                'raw_metrics' => [
                    'weather' => $weatherData,
                    'inflation_rate' => $inflationRate,
                    'total_news_analyzed' => count($articles)
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memproses kalkulasi risiko.',
                'debug' => $e->getMessage()
            ], 500);
        }
    }
}