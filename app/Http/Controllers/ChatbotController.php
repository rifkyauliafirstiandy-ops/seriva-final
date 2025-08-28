<?php

namespace App\Http\Controllers;

use App\Models\ChatLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class ChatbotController extends Controller
{
    public function index()
    {
        $chats = ChatLog::where('user_id', auth()->id())
            ->orderBy('created_at', 'asc')
            ->get();
        return view('chatbot.index', compact('chats'));
    }

    public function chat(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['reply' => 'Pesan tidak valid.'], 422);
        }

        $userMessage = $request->message;

        // Simpan pesan user
        $chat = ChatLog::create([
            'user_id' => auth()->id(),
            'user_message' => $userMessage,
            'ai_reply' => '...'
        ]);

        // Tentukan model
        $model = 'gemini-2.5-flash'; // atau 'gemini-pro'
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . env('GOOGLE_AI_API_KEY');

        try {
            $response = Http::withOptions(['verify' => false])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->timeout(10)
                ->post($url, [
                    'contents' => [
                        [
                            'parts' => [
                                [
                                    'text' => "
                                    Kamu adalah seriva AI, asisten kesehatan mental yang empatik.
                                    Jawab dengan hangat, maksimal 2 paragraf.
                                    Gunakan bahasa Indonesia yang lembut.
                                    Jangan pernah menyarankan hal berbahaya.
                                    Kamu memiliki pengetahuan tentang kesehatan mental, teknik relaksasi, dan sumber daya dukungan.
                                    Kamu tidak menghakimi dan penuh empati 
                                    Kamu memiliki pengetahuan psikologi dasar dan teknik terapi kognitif-perilaku.
                                    Jika ada pertanyaan di luar keahlianmu, sarankan untuk berkonsultasi dengan profesional.
                                    Jangan Terlalu formal cobalah lebih santai dan friendly kecuali pembahicaraan serius atau user memintanya.
                                    User: $userMessage
                                    "
                                ]
                            ]
                        ]
                    ]
                ]);

            if ($response->successful()) {
                $aiReply = $response->json()['candidates'][0]['content']['parts'][0]['text'];
            } else {
                $error = $response->json()['error']['message'] ?? 'Unknown error';
                $aiReply = "Maaf, terjadi kesalahan: $error";
            }
        } catch (\Exception $e) {
            $aiReply = 'Ups! Koneksi ke AI terputus. Tapi aku tetap di sini mendengarkanmu.';
        }

        // Simpan balasan AI
        $chat->ai_reply = $aiReply;
        $chat->save();

        return response()->json(['reply' => $aiReply]);
    }

    public function clear()
    {
        ChatLog::where('user_id', auth()->id())->delete();
        return back()->with('success', 'Riwayat obrolan dibersihkan.');
    }
}
