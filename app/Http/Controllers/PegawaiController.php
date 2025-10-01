<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        $data = [
            "name" => "Budi Santoso",
            "my_age" => 23,
            "hobbies" => ["Membaca buku", "Olahraga", "Main musik", "Menulis", "Traveling"],
            "tgl_harus_wisuda" => "2026-07-01",
            "time_to_study_left" => 278.3320711283565,
            "current_semester" => 4,
            "semester_info" => "Jangan main-main, kurang-kurangi main game!",
            "future_goal" => "Menjadi Software Engineer handal"
        ];

        return view('pegawai', $data);
    }
}
