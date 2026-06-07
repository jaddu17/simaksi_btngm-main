<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $settings = \App\Models\Setting::where('key', 'like', 'harga_%')->get()->pluck('value', 'key');
        return view('home', compact('settings'));
    }
}