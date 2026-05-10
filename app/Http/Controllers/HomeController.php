<?php

namespace App\Http\Controllers;

use App\Models\Court;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama (Landing Page) 
     * dengan data lapangan dari database.
     */
    public function index(): View
    {
        // Mengambil semua data lapangan dari database
        // Kita gunakan orderBy agar lapangan terbaru muncul di awal
        $courts = Court::orderBy('created_at', 'desc')->get();

        // Mengirimkan data ke view 'home'
        return view('home', compact('courts'));
    }

    /**
     * Method tambahan jika kamu ingin memisahkan logika pencarian 
     * atau filter lapangan di halaman depan.
     */
    public function search(Request $request): View
    {
        $query = $request->input('query');

        $courts = Court::where('name', 'LIKE', "%{$query}%")
            ->orWhere('type', 'LIKE', "%{$query}%")
            ->get();

        return view('home', compact('courts'));
    }
}