<?php

namespace App\Http\Controllers;

use App\Models\Mood;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MoodController extends Controller
{
    public function index()
    {
        $moods = Mood::where('user_id', Auth::id())
            ->whereDate('date', today())
            ->first();

        $user = Auth::user(); // Tambahkan ini untuk mendapatkan data user

        return view('mood.index', compact('moods', 'user')); // Kirim user ke view
    }

    public function store(Request $request)
    {
        $request->validate([
            'mood' => 'required|in:1,2,3,4',
            'note' => 'nullable|string|max:500',
        ]);

        Mood::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'date' => now()->format('Y-m-d'),
            ],
            [
                'mood' => $request->mood,
                'note' => $request->note,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Mood berhasil dicatat!'
        ]);
    }

    public function calendar(Request $request)
    {
        $year = $request->input('year', date('Y'));
        $month = $request->input('month', date('m'));

        $moods = Mood::where('user_id', Auth::id())
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get()
            ->keyBy(function ($item) {
                return (int)date('j', strtotime($item->date));
            })
            ->map(function ($item) {
                return $item->mood;
            });

        return response()->json($moods);
    }

    public function details(Request $request)
    {
        $date = $request->input('date');

        $mood = Mood::where('user_id', Auth::id())
            ->whereDate('date', $date)
            ->first();

        if ($mood) {
            return response()->json([
                'mood' => $mood->mood,
                'note' => $mood->note
            ]);
        }

        return response()->json(null);
    }

    public function detailsPage()
    {
        $user = Auth::user(); // Tambahkan ini
        return view('mood.index', compact('user')); // Kirim user ke view
    }

    public function monthlyData(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        $moods = Mood::where('user_id', Auth::id())
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get();

        $moodCounts = [
            '1' => 0,
            '2' => 0,
            '3' => 0,
            '4' => 0
        ];

        foreach ($moods as $mood) {
            if (isset($moodCounts[$mood->mood])) {
                $moodCounts[$mood->mood]++;
            }
        }

        $data = [
            'labels' => ['Senang', 'Sedih', 'Stres', 'Tenang'],
            'values' => array_values($moodCounts),
            'colors' => ['#C6F6D5', '#BEE3F8', '#FED7D7', '#E9D8FD'],
            'keys' => ['1', '2', '3', '4'],
            'history' => $moods->map(function ($item) {
                return [
                    'date' => $item->date,
                    'mood' => $item->mood,
                    'note' => $item->note
                ];
            })->toArray()
        ];

        return response()->json($data);
    }
}
