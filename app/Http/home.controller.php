<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $nama = "Budi"; // bisa kamu ganti
        return view('home', compact('nama'));
    }
}
