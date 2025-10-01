<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = [
            ['id' => 1, 'nama' => 'Andi', 'role' => 'Pelanggan'],
            ['id' => 2, 'nama' => 'Budi', 'role' => 'Admin'],
        ];

        return view('user.index')->with('users', $users);
    }
}
