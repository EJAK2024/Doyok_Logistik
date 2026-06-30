<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PortController extends Controller
{
    /**
     * Mendapatkan daftar pelabuhan berdasarkan kode negara
     * 
     * @param string $code Kode negara
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPorts($code)
    {
        // 1. Coba ambil dari database
        $ports = $this->getPortsFromDatabase($code);
        
        if ($ports->isNotEmpty()) {
            return response()->json([
                'status' => 'success',
                'data' => $ports
            ]);
        }

        // 2. Jika tidak ada, ambil dari API eksternal (World Port Index)
        $externalPorts = $this->fetchPortsFromApi($code);
        
        if ($externalPorts) {
            // Simpan ke database untuk request berikutnya
            $this->savePortsToDatabase($externalPorts, $code);
            
            return response()->json([
                'status' => 'success',
                'data' => $externalPorts
            ]);
        }

        // 3. Fallback: Data statis
        $staticPorts = $this->getStaticPorts($code);
        
        return response()->json([
            'status' => 'success',
            'data' => $staticPorts
        ]);
    }

    /**
     * Ambil pelabuhan dari database
     */
    private function getPortsFromDatabase($code)
    {
        // Asumsi: ada table 'ports' dengan field:
        // id, country_code, port_name, city, type (sea/air), latitude, longitude, status
        return DB::table('ports')
                 ->where('country_code', strtoupper($code))
                 ->where('status', 'active')
                 ->get();
    }

    /**
     * Fetch pelabuhan dari API eksternal
     */
    private function fetchPortsFromApi($code)
    {
        // Cache hasil per kode negara selama 1 hari supaya tidak
        // memanggil API eksternal berulang kali untuk request yang sama
        $cacheKey = "ports_api_{$code}";

        return Cache::remember($cacheKey, now()->addDay(), function () use ($code) {
            try {
                // OpenFlights API (free)
                $response = Http::get("https://raw.githubusercontent.com/jpatokal/openflights/master/data/airports.dat");

                if ($response->failed()) {
                    return null;
                }

                $lines = explode("\n", $response->body());
                $airports = [];

                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '') {
                        continue;
                    }

                    $data = str_getcsv($line);

                    // Pastikan semua index yang dibutuhkan (sampai index 9) tersedia
                    if (count($data) < 10) {
                        continue;
                    }

                    if (strtoupper($data[3]) !== strtoupper($code)) {
                        continue;
                    }

                    $airports[] = [
                        'id' => $data[0],
                        'name' => $data[1],
                        'city' => $data[2],
                        'country_code' => $data[3],
                        'iata' => $data[4],
                        'icao' => $data[5],
                        'latitude' => floatval($data[6]),
                        'longitude' => floatval($data[7]),
                        'altitude' => floatval($data[8]),
                        'timezone' => $data[9],
                        'type' => 'air',
                        'status' => 'active'
                    ];
                }

                return array_slice($airports, 0, 10); // Batasi 10 hasil
            } catch (\Exception $e) {
                Log::error("Error fetching ports: " . $e->getMessage());
                return null;
            }
        });
    }

    /**
     * Simpan pelabuhan ke database
     */
    private function savePortsToDatabase($ports, $code)
    {
        foreach ($ports as $port) {
            $identifier = $port['iata'] ?? $port['id'] ?? null;

            if (!$identifier) {
                continue;
            }

            DB::table('ports')->updateOrInsert(
                ['iata' => $identifier],
                [
                    'country_code' => strtoupper($code),
                    'port_name' => $port['name'] ?? null,
                    'city' => $port['city'] ?? null,
                    'type' => $port['type'] ?? 'air',
                    'latitude' => $port['latitude'] ?? null,
                    'longitude' => $port['longitude'] ?? null,
                    'status' => 'active'
                ]
            );
        }
    }

    /**
     * Data pelabuhan statis (fallback)
     */
    private function getStaticPorts($code)
    {
        $staticPorts = [
            'ID' => [
                ['name' => 'Soekarno-Hatta International Airport', 'city' => 'Jakarta', 'type' => 'air', 'code' => 'CGK'],
                ['name' => 'Port of Tanjung Priok', 'city' => 'Jakarta', 'type' => 'sea', 'code' => 'TPP'],
                ['name' => 'Juanda International Airport', 'city' => 'Surabaya', 'type' => 'air', 'code' => 'SUB'],
                ['name' => 'Port of Surabaya', 'city' => 'Surabaya', 'type' => 'sea', 'code' => 'SUB-S'],
                ['name' => 'Ngurah Rai International Airport', 'city' => 'Denpasar', 'type' => 'air', 'code' => 'DPS'],
            ],
            'US' => [
                ['name' => 'John F. Kennedy International Airport', 'city' => 'New York', 'type' => 'air', 'code' => 'JFK'],
                ['name' => 'Port of Los Angeles', 'city' => 'Los Angeles', 'type' => 'sea', 'code' => 'LAX-S'],
                ['name' => 'Los Angeles International Airport', 'city' => 'Los Angeles', 'type' => 'air', 'code' => 'LAX'],
            ],
            'SG' => [
                ['name' => 'Singapore Changi Airport', 'city' => 'Singapore', 'type' => 'air', 'code' => 'SIN'],
                ['name' => 'Port of Singapore', 'city' => 'Singapore', 'type' => 'sea', 'code' => 'SIN-S'],
            ],
        ];

        return $staticPorts[strtoupper($code)] ?? [
            ['name' => 'International Airport', 'city' => 'Capital City', 'type' => 'air', 'code' => 'XXX'],
        ];
    }

    /**
     * Get port details by ID
     */
    public function getPortDetails($id)
    {
        $port = DB::table('ports')->find($id);
        
        if (!$port) {
            return response()->json([
                'status' => 'error',
                'message' => 'Port tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $port
        ]);
    }
}