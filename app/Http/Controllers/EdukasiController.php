<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EdukasiController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('edukasi.index', compact('user'));
    }
}
