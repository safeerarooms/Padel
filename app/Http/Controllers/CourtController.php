<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Court; // Import model Court

class CourtController extends Controller
{
    /**
     * Menampilkan halaman Katalog Lapangan
     */
    public function index()
    {
        // Jika nanti sudah ada database, gunakan: $courts = Court::all();
        return view('courts.index');
    }

    /**
     * Menampilkan detail lapangan
     */
    public function show($id)
    {
        /* Nantinya, kita akan mengambil data spesifik berdasarkan ID:
           $court = Court::findOrFail($id);
           return view('courts.show', compact('court'));
        */

        // Untuk sekarang, kita langsung arahkan ke view detail yang sudah dibuat
        return view('courts.show');
    }
}