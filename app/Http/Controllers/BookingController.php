<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Court;
// use App\Models\Booking;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $courtId = $request->query('court');
        return view('bookings.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'booking_date' => 'required',
            'time_slot' => 'required',
            'payment_method' => 'required',
        ]);

        // Simulasi ID booking yang baru dibuat (nanti diambil dari database)
        $mockBookingId = 'BA-' . strtoupper(bin2hex(random_bytes(3)));

        // Redirect ke halaman invoice dengan membawa ID (sementara pakai ID dummy)
        return redirect()->route('bookings.invoice', ['id' => $mockBookingId])
                         ->with('success', 'Booking berhasil!');
    }

    /**
     * Menampilkan Invoice / E-Receipt
     */
    public function showInvoice($id)
    {
        // Di sini kita menyiapkan data dummy yang seolah-olah diambil dari DB
        // agar sesuai dengan screenshot invoice yang kamu mau
        $booking = [
            'transaction_id' => $id,
            'court_name' => 'Emerald Court',
            'location' => 'Botanical District, Jakarta',
            'date' => 'Saturday, 24 May 2026', // Contoh dinamis
            'time_slot' => '16:00 – 18:00 (2h)',
            'payment_method' => 'Virtual Account BCA',
            'court_rental' => 350000,
            'equipment_kit' => 50000,
            'service_fee' => 5000,
            'total' => 405000,
            'status' => 'Lunas'
        ];

        return view('bookings.invoice', compact('booking'));
    }
}