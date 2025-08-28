<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Kirim data user ke view
        return view('dashboard', [
            'user' => Auth::user()
        ]);
    }
}