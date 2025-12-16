<?php

namespace App\Http\Controllers;

use App\Models\Setting;

class HomeController extends Controller
{
  public function index()
  {
    $setting = Setting::first(); // ambil data pertama
    return view('Home.index', compact('setting'));
  }
}


