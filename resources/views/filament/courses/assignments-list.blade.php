
@if($assignments->isEmpty())
    <div class="mt-6 text-gray-400">
        No assignments yet.
    </div>
@else
    <div class="mt-8 grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($assignments as $assignment)
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700 hover:scale-[1.02] transition">
                <h3 class="text-xl font-bold text-white">{{ $assignment->title }}</h3>

                <p class="text-gray-300 mt-2">
                    <strong>Due:</strong> {{ $assignment->due_date ?? '-' }}
                </p>

                <p class="text-gray-400 text-sm mt-1">
                    {{ $assignment->description ?? '' }}
                </p>
            </div>
        @endforeach
    </div>
@endif
