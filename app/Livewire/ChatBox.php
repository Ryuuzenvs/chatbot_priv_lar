<?php
namespace App\Livewire;

use App\Models\Bot;
use App\Models\Message;
use Livewire\Component;
use Illuminate\Support\Facades\Http;



class ChatBox extends Component
{
    public Bot $bot;
    public $newMessage = '';

    public function sendMessage()
{
    if (empty($this->newMessage)) return;

    Message::create([
        'bot_id' => $this->bot->id,
        'message' => $this->newMessage,
        'is_from_bot' => false
    ]);

    try {
        // Gunakan URL langsung untuk memastikan tidak ada typo di database
        $url = "https://api.gimita.id/api/ai/gpt4";
        
        $fullPrompt = $this->newMessage;
    if (!empty($this->bot->system_prompt)) {
        $fullPrompt = "Instructions: " . $this->bot->system_prompt . "\n\nUser: " . $this->newMessage;
    }

    $response = Http::withHeaders([
        'Accept' => 'application/json',
        'User-Agent' => 'Mozilla/5.0...',
    ])->get($url, [
        'prompt' => $fullPrompt, // Mengirim prompt yang sudah digabung
    ]);

        if ($response->successful()) {
            $result = $response->json();
            
            // Debugging: Jika masih gagal, kita simpan pesan error dari JSON-nya
            $botReply = data_get($result, 'data.answer', 'Gagal: Path data.answer tidak ditemukan di JSON');
        } else {
            // Jika status code bukan 200 (misal 404 atau 500)
            $botReply = "Server Error: " . $response->status();
        }

    } catch (\Exception $e) {
        $botReply = "Koneksi Terputus: " . $e->getMessage();
    }

    Message::create([
        'bot_id' => $this->bot->id,
        'message' => $botReply,
        'is_from_bot' => true
    ]);

    $this->newMessage = '';
    $this->dispatch('messages-updated');
}

    public function render()
    {
        $this->dispatch('messages-updated'); // Agar saat poll juga scroll
        return view('components.chat-box', [
            'messages' => Message::where('bot_id', $this->bot->id)->orderBy('created_at', 'asc')->get()
        ]);
    }
}
