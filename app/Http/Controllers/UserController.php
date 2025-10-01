<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
 
        $users = [
            ["username" => "aji", "nama" => "Muhammad aji", "role" => "Admin"],
            ["username" => "udin", "nama" => "udin Saputra", "role" => "Pelanggan"],
            ["username" => "yahya", "nama" => "yahya Santoso", "role" => "Pelanggan"],
        ];

        return view('user.index', compact('users'));
    }

    public function show($username = null)
    {
        return view('user.show', compact('username'));
    }
}
