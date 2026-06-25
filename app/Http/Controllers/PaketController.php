<?php

namespace App\Http\Controllers;

class PaketController extends Controller
{
    public function index()
    {
        return view('monitoring_paket.landingpage');
    }

    public function getStats()
    {
        return response()->json([]);
    }
}