<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangan = [
            ['id' => 1, 'nama' => 'Lapangan Futsal', 'harga' => 150000],
            ['id' => 2, 'nama' => 'Lapangan Basket', 'harga' => 200000],
        ];

        return view('lapangan.index', ['lapangan' => $lapangan]);
    }
}
