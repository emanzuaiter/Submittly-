<x-filament::page>
    <div class="space-y-6">

        <h1 class="text-2xl font-bold text-white">
            {{ $assignment->title }}
        </h1>

        <p class="text-gray-300">
            <strong>Description:</strong><br>
            {{ $assignment->description ?? 'No description available.' }}
        </p>

        <p class="text-gray-300">
            <strong>Due Date:</strong>
            {{ $assignment->due_date ?? 'No deadline' }}
        </p>

        @if ($assignment->attachment)
            <a
                href="{{ asset('storage/' . $assignment->attachment) }}"
                target="_blank"
                class="text-primary-400 underline"
            >
                📄 Download Assignment File
            </a>
        @endif

        <hr class="border-gray-700 my-4">

        {{-- هنا لاحقاً نعمل فورم تسليم --}}
        <p class="text-gray-400 italic">
            هنا رح نضيف فورم تسليم الحل (Upload) بعد ما نضمن إن التنقل شغّال.
        </p>

    </div>
</x-filament::page>
