<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;    

class CountryController extends Controller
{
    public function getCountryData($code)
    {
        // Menyinkronkan kode negara menjadi huruf besar (misal: id -> ID)
        $countryCode = strtoupper($code);

        try {
            // 1. Integrasi REST Countries API (Nama, Mata Uang, Ibu Kota, Koordinat)
            $responseCountries = Http::get("https://restcountries.com/v3.1/alpha/{$countryCode}");
            
            if ($responseCountries->failed()) {
                return response()->json(['error' => 'Negara tidak ditemukan di REST Countries API'], 404);
            }

            $countryData = $responseCountries->json()[0];
            
            // Ambil Ibukota dan Koordinatnya untuk keperluan API Cuaca nanti
            $capital = $countryData['capital'][0] ?? 'Unknown';
            $lat = $countryData['capitalInfo']['latlng'][0] ?? 0;
            $lon = $countryData['capitalInfo']['latlng'][1] ?? 0;

            // 2. Integrasi World Bank API (Data Ekonomi & Populasi)
            // Kita ambil data indikator GDP (NY.GDP.MKTP.CD), Inflasi (FP.CPI.TOTL.ZG), dan Populasi (SP.POP.TOTL)
            $gdpResponse = Http::get("https://api.worldbank.org/v2/country/{$countryCode}/indicator/NY.GDP.MKTP.CD?format=json&per_page=1");
            $inflationResponse = Http::get("https://api.worldbank.org/v2/country/{$countryCode}/indicator/FP.CPI.TOTL.ZG?format=json&per_page=1");
            $populationResponse = Http::get("https://api.worldbank.org/v2/country/{$countryCode}/indicator/SP.POP.TOTL?format=json&per_page=1");

            $gdp = $gdpResponse->json()[1][0]['value'] ?? null;
            $inflation = $inflationResponse->json()[1][0]['value'] ?? null;
            $population = $populationResponse->json()[1][0]['value'] ?? null;

            // 3. Integrasi Open-Meteo API (Cuaca Terkini di Ibu Kota Negara Terpilih)
            $weatherResponse = Http::get("https://api.open-meteo.com/v1/forecast?latitude={$lat}&longitude={$lon}&current=temperature_2m,relative_humidity_2m,rain,wind_speed_10m");
            $weatherData = $weatherResponse->json()['current'] ?? null;

            // 4. Gabungkan Semua Data Menjadi Satu Response JSON Terpadu
            return response()->json([
                'status' => 'success',
                'country_info' => [
                    'name' => $countryData['name']['common'] ?? null,
                    'official_name' => $countryData['name']['official'] ?? null,
                    'capital' => $capital,
                    'region' => $countryData['region'] ?? null,
                    'subregion' => $countryData['subregion'] ?? null,
                    'currency' => array_keys($countryData['currencies'] ?? [])[0] ?? null,
                    'currency_name' => array_values($countryData['currencies'] ?? [])[0]['name'] ?? null,
                    'flag_emoji' => $countryData['flag'] ?? null,
                ],
                'economic_indicators' => [
                    'gdp_usd' => $gdp,
                    'inflation_rate_percent' => $inflation,
                    'total_population' => $population,
                ],
                'live_weather_at_capital' => [
                    'temperature_celsius' => $weatherData['temperature_2m'] ?? null,
                    'humidity_percent' => $weatherData['relative_humidity_2m'] ?? null,
                    'rain_mm' => $weatherData['rain'] ?? null,
                    'wind_speed_kmh' => $weatherData['wind_speed_10m'] ?? null,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem saat mengambil data.',
                'debug' => $e->getMessage()
            ], 500);
        }
    }
}