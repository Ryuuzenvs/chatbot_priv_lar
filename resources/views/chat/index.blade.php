@extends('layouts.app')

@section('content')
<div class="min-h-screen py-12 px-4">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-4xl font-extrabold text-white mb-8 text-center italic">
            Pilih <span class="text-pink-500">Waifu</span> Kamu
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($bots as $bot)
                <div class="bg-gray-800 rounded-2xl overflow-hidden shadow-2xl border border-gray-700 hover:border-pink-500 transition-all duration-300 group">
                    <div class="h-48 bg-gray-700 relative flex items-center justify-center">
                        @if($bot->avatar)
                            <img src="{{ $bot->avatar }}" alt="{{ $bot->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-6xl font-bold text-gray-600 group-hover:text-pink-500 transition-colors uppercase">
                                {{ substr($bot->name, 0, 1) }}
                            </span>
                        @endif
                        <div class="absolute bottom-0 left-0 bg-gradient-to-t from-gray-900 p-4 w-full">
                            <span class="bg-pink-600 text-xs font-bold px-2 py-1 rounded uppercase tracking-wider">
                                {{ $bot->type }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        <h2 class="text-2xl font-bold text-white mb-2">{{ $bot->name }}</h2>
                        <p class="text-gray-400 text-sm line-clamp-2 mb-4">
                            {{ $bot->system_prompt ?? 'Waifu misterius yang siap menemanimu coding.' }}
                        </p>
                        
                        <a href="{{ route('chat.show', $bot->id) }}" 
                           class="block w-full text-center bg-pink-600 hover:bg-pink-700 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-pink-900/20">
                            Mulai Chat
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
