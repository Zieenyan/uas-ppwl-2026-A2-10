<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// /dashboard mengarahkan user ke dashboard sesuai perannya
class BerandaController extends Controller{
    public function index(Request $request)
    {
        return view('partials.beranda');
    }
}