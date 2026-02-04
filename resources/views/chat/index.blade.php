@extends('layouts.app')

@section('content')
<div class="min-h-screen py-12 px-4">
    <div class="max-w-6xl mx-auto">
        
        @if($latestMessages->count() > 0)
        <div class="mb-12">
        <h1 class="text-4xl font-extrabold text-white mb-8 text-center italic">
            Ryuu GAM <span class="text-pink-500">Waifu</span> chatbot
        </h1>
            <h3 class="text-gray-400 text-sm font-bold uppercase tracking-widest mb-4 flex items-center">
                latest Messages
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach($latestMessages as $lastMsg)
                <a href="{{ route('chat.show', $lastMsg->bot->id) }}" 
                   class="bg-gray-800/50 border border-gray-700 p-3 rounded-xl flex items-center gap-3 hover:bg-gray-700 transition group">
                    
                    <div class="relative flex-shrink-0">
                        <div class="w-10 h-10 rounded-full overflow-hidden border border-pink-500/50">
                            @if($lastMsg->bot->avatar)
                                <img src="{{ $lastMsg->bot->avatar }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gray-600 flex items-center justify-center text-xs uppercase">
                                    {{ substr($lastMsg->bot->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <span class="absolute -bottom-1 -right-1 flex h-3 w-3">
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-pink-500"></span>
                        </span>
                    </div>

                    <div class="overflow-hidden">
                        <h4 class="text-xs font-bold text-pink-500 truncate">{{ $lastMsg->bot->name }}</h4>
                        <p class="text-[11px] text-gray-300 truncate italic">
                            "{{ $lastMsg->message }}"
                        </p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif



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
                            {Desc}
                        </p>
                        
                        <a href="{{ route('chat.show', $bot->id) }}" 
                           class="block w-full text-center bg-pink-600 hover:bg-pink-700 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-pink-900/20">
                            Chat
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
