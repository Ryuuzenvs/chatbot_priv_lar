<?php

use Livewire\Component;

?>

<div class="flex flex-col h-screen bg-gray-900 text-white" wire:poll.3s>
    <div class="p-4 bg-gray-800 border-b border-gray-700 flex items-center">
<a href="{{ url('/') }}" class="mr-4 text-gray-400 hover:text-pink-500 transition-colors">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
</a>
        <div class="w-12 h-12 rounded-full bg-pink-500 flex items-center justify-center font-bold overflow-hidden border-2 border-pink-400">
            @if($bot->avatar)
                <img src="{{ $bot->avatar }}" alt="{{ $bot->name }}" class="w-full h-full object-cover">
            @else
                <span class="text-xl uppercase">{{ substr($bot->name, 0, 1) }}</span>
            @endif
        </div>
        <div class="ml-3">
            <h2 class="font-bold">{{ $bot->name }}</h2>
            <p class="text-xs text-green-400">Online | Waifu Bot</p>
        </div>
    </div>

    <div class="flex-1 overflow-y-auto p-4 space-y-4">
        @foreach($messages as $msg)
            <div class="flex {{ $msg->is_from_bot ? 'justify-start' : 'justify-end' }}">
                <div class="max-w-[70%] p-3 rounded-lg {{ $msg->is_from_bot ? 'bg-gray-700 text-gray-100' : 'bg-pink-600 text-white' }}">
                    <p class="text-sm">{{ $msg->message }}</p>
                    <span class="text-[10px] opacity-50 block mt-1">{{ $msg->created_at->format('H:i') }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="p-4 bg-gray-800 border-t border-gray-700">
        <form wire:submit.prevent="sendMessage" class="flex gap-2">
            <input type="text" wire:model="newMessage" 
                class="flex-1 bg-gray-700 border-none rounded-lg p-2 text-white focus:ring-2 focus:ring-pink-500" 
                placeholder="Ketik pesan untuk {{ $bot->name }}...">
            <button type="submit" class="bg-pink-600 hover:bg-pink-700 px-4 py-2 rounded-lg transition">
                Kirim
            </button>
        </form>
    </div>
</div>
