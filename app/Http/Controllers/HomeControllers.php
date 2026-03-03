<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeControllers extends Controller
{
    public function Tas()
    {
        return view('Tas');
    }

    public function Aksesoris()
    {
        return view('Aksesoris');
    }
    public function Pakaian()
    {
        return view('Pakaian');
    }
}