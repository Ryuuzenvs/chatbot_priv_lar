<?php

namespace App\Http\Controllers;

use App\Models\Bot;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function index() {
        return view('chat.index', ['bots' => Bot::all()]);
    }

    public function show(Bot $bot) {
        $messages = Message::where('bot_id', $bot->id)->orderBy('created_at', 'asc')->get();
        return view('chat.show', compact('bot', 'messages'));
    }

    public function send(Request $request, Bot $bot) {
    // 1. Simpan pesan User
    Message::create([
        'bot_id' => $bot->id,
        'message' => $request->message,
        'is_from_bot' => false
    ]);

    // 2. AMBIL PESAN TERAKHIR BOT (Context Memory)
    $lastBotMessage = Message::where('bot_id', $bot->id)
        ->where('is_from_bot', true)
        ->latest()
        ->first();

    $context = "";
    if ($lastBotMessage) {
        $context = "Jawaban terakhir dari kamu: " . $lastBotMessage->message . "\n";
    }

    // 3. Gabungkan System Prompt + Context + Pesan Baru
    $fullPrompt = $bot->system_prompt . "\n" . $context . "User: " . $request->message;

    // 4. Tembak ke Endpoint Public
    $response = Http::timeout(60)->post($bot->source_url, [
        'prompt' => $fullPrompt,
    ]);

    if ($response->successful()) {
        $data = $response->json();
        Message::create([
            'bot_id' => $bot->id,
            'message' => $data['reply'] ?? $data['text'],
            'is_from_bot' => true
        ]);
    }

    return back();
}
}
