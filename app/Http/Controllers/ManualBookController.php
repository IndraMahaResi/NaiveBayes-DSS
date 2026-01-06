<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManualBookController extends Controller
{
    public function index()
    {
        return view('manual.index');
    }
    
    public function penggunaan()
    {
        return view('manual.penggunaan');
    }
    
    public function perhitungan()
    {
        return view('manual.perhitungan');
    }
    
    public function contoh()
    {
        return view('manual.contoh');
    }
    
    public function api()
    {
        return view('manual.api');
    }
}