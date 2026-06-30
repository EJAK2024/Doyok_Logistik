<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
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