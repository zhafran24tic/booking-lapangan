<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        
        $booking = [
            ["id" => 1, "nama" => "aji", "lapangan" => "Padel A"],
            ["id" => 2, "nama" => "cole", "lapangan" => "Padel B"],
            ["id" => 3, "nama" => "palmer", "lapangan" => "Padel C"],
        ];

        return view('booking.index', compact('booking'));
    }

    public function show($id = null)
    {
        return view('booking.show', compact('id'));
    }
}
