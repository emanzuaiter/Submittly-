<x-filament::page>

    <style>
        .soft-card {
            background: #1c1c1c;
            border-radius: 14px;
            padding: 18px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow:
                3px 3px 8px rgba(0, 0, 0, 0.45),
                -3px -3px 8px rgba(255, 255, 255, 0.05);
            transition: .25s ease;
        }

        .soft-card:hover {
            transform: translateY(-3px);
            box-shadow:
                5px 5px 12px rgba(0, 0, 0, 0.55),
                -4px -4px 10px rgba(255, 255, 255, 0.06);
        }

        /* LIGHT MODE ONLY: change card color (does NOT affect dark mode) */
        html:not(.dark) .soft-card {
            background: #f6f3ee !important;
            border: 1px solid #e2ddd6 !important;
            box-shadow:
                3px 3px 8px rgba(0, 0, 0, 0.08),
                -3px -3px 8px rgba(255, 255, 255, 0.6) !important;
        }

        html:not(.dark) .soft-card:hover {
            box-shadow:
                5px 5px 12px rgba(0, 0, 0, 0.12),
                -4px -4px 10px rgba(255, 255, 255, 0.7) !important;
        }

        /* LIGHT MODE ONLY – DARKER TEXT */
        html:not(.dark) .soft-card {
            color: #1f2937;
            /* gray-800 */
        }

        html:not(.dark) .soft-card p {
            color: #374151;
            /* gray-700 */
        }

        html:not(.dark) .soft-card strong {
            color: #111827;
            /* gray-900 */
        }

        html:not(.dark) .soft-card a {
            color: #1f2937;
            /* links darker */
        }

        /* =========================
   LIGHT MODE – DARKER TEXT
========================= */

        /* العنوان (Assignment 1) */
        html:not(.dark) .soft-card p.text-lg,
        html:not(.dark) .soft-card .text-lg {
            color: #111827 !important;
            /* gray-900 */
            font-weight: 600;
        }

        /* Due + النصوص العادية */
        html:not(.dark) .soft-card p,
        html:not(.dark) .soft-card span {
            color: #374151 !important;
            /* gray-700 */
        }

        /* Submitted */
        html:not(.dark) .soft-card .text-green-400 {
            color: #166534 !important;
            /* green-800 */
        }

        /* Time Ended */
        html:not(.dark) .soft-card .text-red-400 {
            color: #991b1b !important;
            /* red-800 */
        }

        /* =========================
   LIGHT MODE – EXTRA DARK TEXT
========================= */

        /* اسم المادة + العناوين الكبيرة */
        html:not(.dark) h1,
        html:not(.dark) h2,
        html:not(.dark) h3 {
            color: #0f172a !important;
            /* slate-900 */
        }

        /* العنوان داخل الكارد (Assignment 1) */
        html:not(.dark) .soft-card .text-lg {
            color: #0f172a !important;
            font-weight: 700;
        }

        /* كل النصوص داخل الكارد */
        html:not(.dark) .soft-card p,
        html:not(.dark) .soft-card span {
            color: #1f2937 !important;
            /* gray-800 */
        }

        /* Semester / Instructor */
        html:not(.dark) strong {
            color: #020617 !important;
            /* almost black */
        }

        /* Submitted */
        html:not(.dark) .text-green-400 {
            color: #14532d !important;
            /* green-900 */
        }

        /* Time Ended */
        html:not(.dark) .text-red-400 {
            color: #7f1d1d !important;
            /* red-900 */
        }



        .tab-btn {
            padding-bottom: 12px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }
    </style>

    <div x-data="{ tab: 'course' }" class="space-y-10">

        {{-- ==================== TABS ==================== --}}
        <nav class="flex w-full items-center gap-14 font-semibold text-gray-400">

            <button @click="tab = 'course'" :class="tab === 'course'
                    ? 'text-primary-400 border-b-2 border-primary-500'
                    : 'hover:text-primary-300'" class="tab-btn">
                <x-heroicon-o-book-open class="w-5 h-5" />
                <span>Course</span>
            </button>

            <button @click="tab = 'participants'" :class="tab === 'participants'
                    ? 'text-primary-400 border-b-2 border-primary-500'
                    : 'hover:text-primary-300'" class="tab-btn">
                <x-heroicon-o-users class="w-5 h-5" />
                <span>Participants</span>
            </button>

            <button @click="tab = 'grades'" :class="tab === 'grades'
                    ? 'text-primary-400 border-b-2 border-primary-500'
                    : 'hover:text-primary-300'" class="tab-btn">
                <x-heroicon-o-clipboard-document-list class="w-5 h-5" />
                <span>Grades</span>
            </button>

        </nav>

        {{-- ==================== COURSE TAB ==================== --}}
        <div x-show="tab === 'course'" class="space-y-6">

            <h1 class="text-3xl font-bold text-white">{{ $record->course_name }}</h1>

            <p class="text-gray-400">
                <strong>Semester:</strong> {{ $record->semester }}
            </p>

            <p class="text-gray-400">
                <strong>Instructor:</strong> {{ $record->instructor?->full_name }}
            </p>

            @php $user = auth()->user(); @endphp

            {{-- ==================== TEACHER VIEW ==================== --}}
            @if($user->isTeacher())

                <a href="{{ \App\Filament\Resources\CourseResource::getUrl('select-assignment-type', ['record' => $record->id]) }}"
                    class="text-primary-400 hover:text-primary-300 flex items-center gap-2 mt-2">
                    <x-heroicon-o-plus class="w-5 h-5" /> Add Assignment
                </a>



                <h2 class="text-xl font-bold text-gray-200 mt-6">Assignments You Created</h2>

                <div class="space-y-4">
                    @foreach($record->assignments as $assignment)
                        <div class="soft-card flex justify-between items-center">

                            <div>
                                <a href="{{ route('filament.admin.resources.assignments.edit', $assignment->id) }}"
                                    class="text-primary-400 text-lg font-semibold hover:text-primary-300">
                                    {{ $assignment->title }}
                                </a>
                                <p class="text-gray-400 text-sm">
                                    Due: {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') }}
                                </p>
                            </div>

                            <a href="{{ url('/admin/assignments/' . $assignment->id . '/submissions') }}"
                                class="text-yellow-400 hover:text-yellow-300 font-semibold">
                                View Submissions
                            </a>

                        </div>
                    @endforeach
                </div>

                {{-- ==================== ADMIN VIEW ==================== --}}
            @elseif($user->isAdmin())

                <h2 class="text-xl font-bold text-gray-200 mt-6">Assignments</h2>

                <div class="space-y-4">
                    @foreach($record->assignments as $assignment)
                        <div class="soft-card flex justify-between items-center">

                            <div>
                                <p class="text-lg font-semibold text-primary-400">
                                    {{ $assignment->title }}
                                </p>
                                <p class="text-gray-400 text-sm">
                                    Due: {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') }}
                                </p>
                            </div>

                            <a href="{{ url('/admin/assignments/' . $assignment->id . '/submissions') }}"
                                class="text-yellow-400 hover:text-yellow-300 font-semibold">
                                View Submissions
                            </a>

                        </div>
                    @endforeach
                </div>

                {{-- ==================== STUDENT VIEW ==================== --}}
            @else

                <h2 class="text-xl font-bold text-gray-200 mt-6">Your Assignments</h2>

                <div class="space-y-4">
                    @foreach($record->assignments as $assignment)
                        <a href="{{ url('/submit-assignment/' . $assignment->id) }}" class="soft-card block">

                            <p class="text-lg font-semibold text-white">{{ $assignment->title }}</p>

                            <p class="text-sm text-gray-400 mt-1">
                                <b>Due:</b> {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') }}
                            </p>

                            @php
                                $submission = \App\Models\Submission::where('assignment_id', $assignment->id)
                                    ->where('student_id', auth()->id())
                                    ->first();
                                $deadline = \Carbon\Carbon::parse($assignment->due_date);
                            @endphp

                            @if($submission)
                                <span class="text-green-400 text-sm">✔ Submitted</span>
                            @elseif(now()->gt($deadline))
                                <span class="text-red-400 text-sm">❌ Time Ended</span>
                            @endif

                        </a>
                    @endforeach
                </div>

            @endif
        </div>

        {{-- ==================== PARTICIPANTS TAB ==================== --}}
        <div x-show="tab === 'participants'" class="space-y-10">

            <h2 class="text-3xl font-bold text-white">Participants</h2>

            <div class="space-y-3">
                <h3 class="text-lg font-semibold text-gray-300">Instructor</h3>
                <div class="soft-card">
                    <p class="text-white text-lg font-semibold">
                        {{ $record->instructor?->full_name }}
                    </p>
                    <p class="text-gray-400 text-sm">
                        {{ $record->instructor?->email }}
                    </p>
                </div>
            </div>

            <div class="space-y-3">
                <h3 class="text-lg font-semibold text-gray-300">Students</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($record->students as $student)
                        <div class="soft-card">
                            <p class="text-white text-lg font-semibold">
                                {{ $student->full_name }}
                            </p>
                            <p class="text-gray-400 text-sm">
                                {{ $student->email }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- ==================== GRADES TAB ==================== --}}
        {{-- ==================== GRADES & AI REPORT TAB ==================== --}}
        <div x-show="tab === 'grades'" class="space-y-6">

            @php
                $user = auth()->user();
            @endphp

            <h2 class="text-2xl font-bold text-white">
                Grades & AI Report
            </h2>

            {{-- ==================== STUDENT VIEW ==================== --}}
            @if($user->isStudent())

                @forelse($record->assignments as $assignment)

                    @php
                        $submission = \App\Models\Submission::where('assignment_id', $assignment->id)
                            ->where('student_id', $user->id)
                            ->first();
                    @endphp

                    <div class="soft-card space-y-2">

                        <p class="text-lg font-semibold text-white">
                            {{ $assignment->title }}
                        </p>

                        @if($submission)

                            <p class="text-gray-300">
                                <strong>Final Grade:</strong>
                                {{ $submission->final_score ?? 'Not graded yet' }}
                            </p>

                            <p class="text-gray-300">
                                <strong>AI Score:</strong>
                                {{ $submission->ai_score ?? 'N/A' }}
                            </p>

                            <div>
                                <p class="font-semibold text-gray-200">
                                    AI Evaluation Report:
                                </p>
                                <div class="text-sm text-gray-400 whitespace-pre-line mt-1">
                                    {{ $submission->ai_feedback ?? 'No AI report available yet.' }}
                                </div>
                            </div>

                            @if($submission->teacher_note)
                                <p class="text-gray-300">
                                    <strong>Teacher Note:</strong>
                                    {{ $submission->teacher_note }}
                                </p>
                            @endif

                        @else
                            <p class="text-sm text-gray-400">
                                No submission yet.
                            </p>
                        @endif

                    </div>

                @empty
                    <p class="text-gray-400 italic">
                        No assignments available.
                    </p>
                @endforelse

                {{-- ==================== TEACHER / ADMIN VIEW ==================== --}}
            @else

                @forelse($record->assignments as $assignment)

                    <div class="soft-card">

                        <p class="text-lg font-semibold text-primary-400">
                            {{ $assignment->title }}
                        </p>

                        <a href="{{ url('/admin/assignments/' . $assignment->id . '/submissions') }}"
                            class="text-yellow-400 hover:text-yellow-300 font-semibold mt-2 inline-block">
                            View All Submissions & Reports
                        </a>

                    </div>

                @empty
                    <p class="text-gray-400 italic">
                        No assignments available.
                    </p>
                @endforelse

            @endif

        </div>


</x-filament::page>