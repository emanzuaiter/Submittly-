<div 
    x-data="{ open: false }"
    class="relative flex items-center"
>
    {{-- زر الجرس --}}
    <button 
        @click="open = !open" 
        class="relative p-2 text-gray-300 hover:text-yellow-400 transition"
    >
        <x-heroicon-o-bell class="w-6 h-6"/>

        {{-- عداد التنبيهات --}}
        @php
            $count = \App\Models\Assignment::count();
        @endphp

        @if ($count > 0)
            <span 
                class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] 
                       w-4 h-4 rounded-full flex items-center justify-center"
            >
                {{ $count }}
            </span>
        @endif
    </button>

    {{-- قائمة التنبيهات --}}
    <div 
        x-show="open"
        @click.away="open = false"
        x-transition
        class="absolute right-0 mt-3 w-72 bg-gray-800 border border-gray-700 
               rounded-lg shadow-xl p-3 text-white z-50"
    >
        <h3 class="font-bold mb-2">Notifications</h3>

        @php
            $notifications = \App\Models\Assignment::latest()->take(5)->get();
        @endphp

        @forelse ($notifications as $note)
            <div class="p-2 mb-1 rounded-lg bg-gray-700/40 hover:bg-gray-700 transition">
                <p class="text-sm text-yellow-300 font-semibold">
                    {{ $note->title }}
                </p>
                <p class="text-xs text-gray-400">
                    Added: {{ $note->created_at->diffForHumans() }}
                </p>
            </div>
        @empty
            <p class="text-gray-400 text-sm text-center py-2">
                No notifications.
            </p>
        @endforelse
    </div>
</div>
