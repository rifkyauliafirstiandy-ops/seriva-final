<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('about.index', compact('user'));
    }
}