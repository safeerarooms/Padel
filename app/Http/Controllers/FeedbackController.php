<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    /**
     * Menampilkan halaman feedback dengan daftar testimoni.
     */
    public function index()
    {
        // Mengambil 6 feedback terbaru dari database untuk ditampilkan
        $feedbacks = Feedback::with('user')->latest()->take(6)->get();
        
        return view('feedback', compact('feedbacks'));
    }

    /**
     * Menyimpan feedback baru dari user ke database.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'comment' => 'required|string|max:500',
            'rating' => 'required|integer|min:1|max:5', // Rating disesuaikan maksimal 5 bintang
        ]);

        // Simpan data ke tabel feedback
        Feedback::create([
            'user_id' => Auth::id(),
            'comment' => $request->comment,
            'rating' => $request->rating,
        ]);

        /**
         * Menggunakan with('showSuccessModal', true) agar di halaman Blade 
         * kita bisa mendeteksi kapan harus memunculkan pop-up terimakasih.
         */
        return back()->with('showSuccessModal', true);
    }
}