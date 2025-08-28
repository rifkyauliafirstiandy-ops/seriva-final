<?php

namespace App\Http\Controllers;

use App\Models\Mood;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class StatsController extends Controller
{
    public function index()
    {
        $moods = Mood::where('user_id', Auth::id())
                    ->where('date', '>=', now()->subDays(6))
                    ->orderBy('date')
                    ->get();

        $labels = [];
        $data = [
            'senang' => [], 'sedih' => [], 'stres' => [],
            'tenang' => [], 'gugup' => [], 'semangat' => []
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('D');

            foreach ($data as $key => $values) {
                $data[$key][] = 0;
            }
        }

        foreach ($moods as $mood) {
            $index = array_search(Carbon::parse($mood->date)->format('D'), $labels);
            if ($index !== false) {
                $type = strtolower(trim(str_replace(['😊', '😢', '😣', '😌', '🫣', '💪'], '', $mood->mood)));
                if (isset($data[$type])) {
                    $data[$type][$index] = 1;
                }
            }
        }

        return view('stats.index', compact('labels', 'data'));
    }
}