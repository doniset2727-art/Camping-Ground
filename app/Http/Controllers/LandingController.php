<?php

namespace App\Http\Controllers;

use App\Models\CampingGround;
use App\Models\Review;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Menampilkan Halaman Utama (Landing Page) Skyline Healing Ground
     */
    public function index()
    {
        // 1. Mengambil data master lokasi kemah (Skyline Royal Camp, dll)
        $featuredCampsites = CampingGround::all();

        // 2. Mengambil ulasan pengunjung (Rating 4 ke atas)
        // Menggunakan Eager Loading (with) untuk mencegah N+1 Query Problem
        $latestReviews = Review::with(['user', 'campingGround'])
            ->where('rating', '>=', 4)
            ->latest()
            ->take(6)
            ->get();

        // 3. Mengirimkan data (parsing) ke resources/views/frontend/landing.blade.php
        return view('frontend.landing', compact('featuredCampsites', 'latestReviews'));
    }
}