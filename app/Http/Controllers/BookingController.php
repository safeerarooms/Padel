<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; // Tambahkan ini untuk memperbaiki error format tanggal

class BookingController extends Controller
{
    // 1. Menampilkan Form Booking
    public function create() {
        return view('bookings.create');
    }

    // 2. Menyimpan data awal ke Database
    public function store(Request $request) {
        // Hapus '|date' dari validasi sementara karena input "May 10, 2026" 
        // akan dianggap string oleh validator Laravel sebelum di-parse
        $request->validate([
            'court_name' => 'required',
            'court_image' => 'required',
            'booking_date' => 'required', 
            'time_slot' => 'required',
            'payment_method' => 'required',
        ]);

        // LOGIKA BARU: Parse format "May 10, 2026" menjadi "2026-05-10"
        try {
            $formattedDate = Carbon::parse($request->booking_date)->format('Y-m-d');
        } catch (\Exception $e) {
            return back()->withErrors(['booking_date' => 'Format tanggal tidak valid.']);
        }

        $booking = Booking::create([
            'transaction_id' => 'BA-' . strtoupper(bin2hex(random_bytes(3))),
            'user_id' => Auth::id(),
            'court_name' => $request->court_name,
            'court_image' => $request->court_image,
            'booking_date' => $formattedDate, // Masukkan tanggal yang sudah diformat
            'time_slot' => $request->time_slot,
            'payment_method' => $request->payment_method,
            'total_price' => 405000, 
            'status' => 'Waiting' 
        ]);

        return redirect()->route('bookings.payment', $booking->transaction_id);
    }

    // 3. Halaman Upload Bukti Bayar
    public function paymentConfirmation($id) {
        $booking = Booking::where('transaction_id', $id)->firstOrFail();
        return view('bookings.payment_confirmation', compact('booking'));
    }

    // 4. Proses Upload Bukti & Redirect ke Dashboard
    public function uploadProof(Request $request, $id) {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        $booking = Booking::where('transaction_id', $id)->firstOrFail();
        
        // Simpan file bukti pembayaran (opsional)
        // $path = $request->file('payment_proof')->store('proofs', 'public');

        // Status tetap 'Waiting' agar nanti bisa diubah oleh admin melalui database/panel admin
        $booking->update([
            'status' => 'Waiting' 
        ]);

        // Langsung arahkan ke dashboard setelah upload berhasil
        return redirect()->route('dashboard')->with('success', 'Bukti pembayaran telah dikirim. Mohon tunggu verifikasi admin.');
    }

    // 5. Halaman Invoice Akhir
    public function showInvoice($id) {
        $booking = Booking::where('transaction_id', $id)->firstOrFail();
        return view('bookings.invoice', compact('booking'));
    }
}