<x-filament::page>

    @php
        $activeTab = $this->activeTab;
        $user = filament()->auth()->user();
    @endphp

    {{-- Cource tab  --}}
    @if($activeTab === 'course')

        <h1 class="text-2xl font-bold text-gray-100">
            {{ $record->course_name }}
        </h1>

        <p class="text-gray-400 mt-1">
            <strong>Semester:</strong> {{ $record->semester }}
        </p>

        <p class="text-gray-400">
            <strong>Instructor:</strong> {{ $record->instructor?->name }}
        </p>

        {{-- Teacher Button --}}
        @if($user->isTeacher())
            <div class="mt-4">
                <a href="{{ route('filament.admin.resources.assignments.create', ['course_id' => $record->id]) }}"
                   class="inline-flex items-center gap-2 text-primary-400 hover:text-primary-300 transition">
                    <x-heroicon-o-plus class="w-5 h-5" />
                    Add Assignment
                </a>
            </div>
        @endif

        {{-- Assignments List --}}
        <div class="mt-6 space-y-3">
            <h2 class="text-lg font-semibold text-gray-200">
                Assignments
            </h2>

            @forelse($record->assignments as $assignment)

                @php
                    $submission = \App\Models\Submission::where('assignment_id', $assignment->id)
                        ->where('student_id', $user->id)
                        ->first();
                @endphp

                <div class="p-4 bg-gray-800 border border-gray-700 rounded-xl">
                   <p class="font-semibold text-orange-400 text-lg">
    {{ $assignment->title }}
</p>


                    <p class="text-sm text-gray-400">
                        Due:
                        {{ $assignment->due_date
                            ? \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y')
                            : '-' }}
                    </p>

                    @if($submission)
                        <span class="text-green-400 text-sm">✔ Submitted</span>
                    @endif
                </div>

            @empty
                <p class="text-gray-400 italic">
                    No assignments added yet.
                </p>
            @endforelse
        </div>

    @endif

    {{--Grades & AI report tab  --}}
    @if($activeTab === 'grades')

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

        {{-- DOCTOR / ADMIN VIEW (نضيفه بالخطوة الجاية) --}}

    @endif
    

</x-filament::page>
