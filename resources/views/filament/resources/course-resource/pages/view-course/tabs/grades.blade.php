@php
    $user = filament()->auth()->user();
@endphp

<h2 class="text-xl font-bold text-gray-100 mb-4">
    Grades & AI Report
</h2>

{{-- STUDENT VIEW --}}
@if($user->isStudent())

    @forelse($record->assignments as $assignment)

        @php
            $submission = \App\Models\Submission::where('assignment_id', $assignment->id)
                ->where('student_id', $user->id)
                ->first();
        @endphp

        <div class="p-4 mb-4 bg-gray-800 border border-gray-700 rounded-xl">

            <p class="text-lg font-semibold text-white">
                {{ $assignment->title }}
            </p>

            @if($submission)

                <p class="text-gray-300 mt-2">
                    <strong>Final Grade:</strong>
                    {{ $submission->final_score ?? 'Not graded yet' }}
                </p>

                <p class="text-gray-300">
                    <strong>AI Score:</strong>
                    {{ $submission->ai_score ?? 'N/A' }}
                </p>

                <div class="mt-3">
                    <p class="font-semibold text-gray-200">
                        AI Evaluation Report:
                    </p>
                    <div class="text-sm text-gray-400 whitespace-pre-line mt-1">
                        {{ $submission->ai_feedback ?? 'No AI report available yet.' }}
                    </div>
                </div>

                @if($submission->teacher_note)
                    <p class="text-gray-300 mt-3">
                        <strong>Teacher Note:</strong>
                        {{ $submission->teacher_note }}
                    </p>
                @endif

            @else
                <p class="text-sm text-gray-400 mt-2">
                    No submission yet.
                </p>
            @endif

        </div>

    @empty
        <p class="text-gray-400 italic">
            No assignments available.
        </p>
    @endforelse

@endif
