<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JournalController extends Controller
{
    /**
     * Mengambil semua journal user yang login.
     */
    public function index()
    {
        $journals = Journal::where('user_id', Auth::id())
                          ->orderBy('date', 'desc')
                          ->get();

        return response()->json($journals);
    }

    /**
     * Menyimpan journal baru (atau update jika sudah ada untuk hari ini).
     */
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        Journal::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'date' => now()->format('Y-m-d'),
            ],
            [
                'content' => $request->content,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Journal berhasil disimpan!'
        ]);
    }

    /**
     * Menampilkan satu journal untuk diedit.
     */
    public function edit(Journal $journal)
    {
        if ($journal->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($journal);
    }

    /**
     * Mengupdate isi journal.
     */
    public function update(Request $request, Journal $journal)
    {
        if ($journal->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $journal->update([
            'content' => $request->content,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Journal berhasil diupdate!'
        ]);
    }

    /**
     * Menghapus journal.
     */
    public function destroy(Journal $journal)
    {
        if ($journal->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $journal->delete();

        return response()->json([
            'success' => true,
            'message' => 'Journal berhasil dihapus!'
        ]);
    }
}