<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = [
            ['id' => 1, 'nama' => 'Andi', 'lapangan' => 'Futsal', 'tanggal' => '2025-09-30'],
            ['id' => 2, 'nama' => 'Budi', 'lapangan' => 'Basket', 'tanggal' => '2025-10-01'],
        ];

        return view('booking.index', compact('bookings'));
    }
}
