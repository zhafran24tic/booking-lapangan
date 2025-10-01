<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LapanganController extends Controller
{
    public function index()
    {
        return "Menampilkan daftar lapangan padel";
    }

    public function show($nama = null)
    {
        if ($nama) {
            return "Anda mengakses lapangan $nama";
        } else {
            return "Masukkan nama lapangan!";
        }
    }
}
