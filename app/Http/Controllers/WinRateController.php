<?php

namespace App\Http\Controllers;

class WinRateController extends Controller
{
    public function index()
    {
        return view('winrate.calculator');
    }
}
