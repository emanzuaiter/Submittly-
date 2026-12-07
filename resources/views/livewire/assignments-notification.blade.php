<div x-data="{ open: false }" @click.away="open = false" class="relative flex items-center h-full">

    {{-- 🔔 Notification Bell --}}
    <button @click="open = !open" type="button"
        class="relative p-2 text-white hover:text-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 rounded-full transition duration-150 ease-in-out">

        <x-heroicon-o-bell class="w-6 h-6" />

        @if ($count > 0)
            <span class="absolute -top-1 -right-1 inline-flex items-center justify-center 
                         px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-600 
                         rounded-full">
                {{ $count > 9 ? '9+' : $count }}
            </span>
        @endif
    </button>

    {{-- 📜 Dropdown --}}
    <div x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"

        class="absolute right-0 top-full mt-2 w-80 bg-gray-800 border border-gray-700 
               rounded-xl shadow-2xl z-50 overflow-hidden"
        style="display: none;">

        <div class="p-3 text-sm text-white font-bold border-b border-gray-700">
            Assignment Notifications ({{ $count }})
        </div>

        <div class="max-h-60 overflow-y-auto">
            @if ($count > 0)
                @foreach ($assignments as $assignment)
                    <a href="/admin/assignments/{{ $assignment->id }}/edit"
                        class="block p-3 hover:bg-gray-700 transition duration-150 
                               border-b border-gray-700/50 last:border-b-0">
                        <p class="text-sm text-yellow-400 font-semibold truncate">
                            {{ $assignment->title }}
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            Created: {{ \Carbon\Carbon::parse($assignment->created_at)->diffForHumans() }}
                        </p>
                    </a>
                @endforeach

                <a href="/admin/assignments"
                    class="block p-3 text-center text-sm text-amber-500 hover:text-amber-300 
                           transition duration-150 bg-gray-900/50 border-t border-gray-700/50">
                    View All Assignments
                </a>
            @else
                <p class="text-sm text-gray-400 p-3 text-center">No assignments found.</p>
            @endif
        </div>
    </div>

</div>
