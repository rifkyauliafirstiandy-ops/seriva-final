<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class QuotesController extends Controller
{
    public function index()
    {
        // Mengambil user yang sedang login (asumsi sudah ada auth)
        $user = auth()->user();
        
        // Tidak perlu mengambil quote dari API karena view sudah memiliki sistem quotes sendiri
        // View menggunakan JavaScript untuk menampilkan multiple quotes dari database lokal
        
        return view('quotes.index', compact('user'));
    }
    
    // Jika ingin membuat API endpoint untuk quotes (opsional)
    public function getQuotesApi()
    {
        try {
            $response = Http::timeout(3)->get('https://api.quotable.io/quotes/random?limit=10');
            
            if ($response->successful()) {
                $quotes = $response->json();
                return response()->json([
                    'success' => true,
                    'quotes' => $quotes
                ]);
            }
        } catch (\Exception $e) {
            // Fallback ke quotes lokal jika API gagal
            $internalQuotes = [
                [
                    'content' => 'You are not alone. Your feelings are valid, and healing is possible.',
                    'author' => 'MindEase Team',
                    'category' => 'motivation'
                ],
                [
                    'content' => 'Breathe. It\'s okay to have a bad day. Tomorrow is a new chance.',
                    'author' => 'Unknown',
                    'category' => 'life'
                ],
                [
                    'content' => 'Healing is not linear, but every small step counts.',
                    'author' => 'Anonymous',
                    'category' => 'wisdom'
                ],
                [
                    'content' => 'Your mental health is more important than productivity.',
                    'author' => 'You deserve rest',
                    'category' => 'wisdom'
                ],
            ];
            
            return response()->json([
                'success' => true,
                'quotes' => $internalQuotes
            ]);
        }
    }
}