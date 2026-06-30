<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Paket;

class PaketController extends Controller
{
    /**
     * Tampilkan halaman landingpphp artisan migrateage monitoring paket
     */
    public function index()
    {
        // Ambil data paket terbaru untuk ditampilkan di dashboard
        $packages = Paket::latest()->take(10)->get();
        $stats = [
            'total' => $packages->count(),
            'transit' => $packages->where('status', 'transit')->count(),
            'delivered' => $packages->where('status', 'delivered')->count(),
            'issue' => $packages->where('status', 'issue')->count(),
        ];

        return view('monitoring_paket.landingpage', compact('packages', 'stats'));
    }

    /**
     * API endpoint untuk mendapatkan statistik paket (JSON)
     */
    public function getStats()
    {
        return response()->json([
            'total' => 1250,
            'transit' => 450,
            'delivered' => 700,
            'issue' => 100,
        ]);
    }

    public function dashboard()
    {
        $response = Http::get('https://gnews.io/api/v4/search', [
            'q' => 'logistics OR supply chain',
            'lang' => 'en',
            'max' => 5,
            'apikey' => env('GNEWS_API_KEY'),
        ]);

        $news = $response->json()['articles'] ?? [];

        return view('dashboard', compact('news'));
    }
}