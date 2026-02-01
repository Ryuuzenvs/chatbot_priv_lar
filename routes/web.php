<?php

use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

// Halaman utama chat (pilih waifu)
Route::get('/', [ChatController::class, 'index'])->name('chat.index');

// Halaman chat spesifik per waifu - TAMBAHKAN NAME DI SINI
Route::get('/chat/{bot}', function (App\Models\Bot $bot) {
    return view('chat.show', compact('bot'));
})->name('chat.show');

// Action kirim pesan (opsional kalau pakai Livewire, tapi biarkan saja buat backup)
Route::post('/chat/{bot}/send', [ChatController::class, 'send'])->name('chat.send');
