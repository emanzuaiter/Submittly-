<x-filament-panels::page>
    <style>
        .tab-content {
            opacity: 0;
            transform: rotateX(6deg) translateY(6px);
            transition: all 350ms ease;
            transform-origin: top;
        }
        .tab-active {
            opacity: 1;
            transform: rotateX(0deg) translateY(0);
        }
    </style>

    <div x-data="{ tab: 'course' }" class="space-y-8">

        <nav class="flex justify-start items-center gap-12 text-base font-semibold text-gray-500 dark:text-gray-300">

            <button @click="tab = 'course'"
                    class="flex items-center gap-2 px-3 py-2 border-b-2 transition-all duration-200"
                    :class="tab === 'course'
                        ? 'border-primary-500 text-primary-600 dark:text-primary-400'
                        : 'border-transparent hover:text-primary-500 dark:hover:text-primary-400'">
                <x-heroicon-o-book-open class="w-5 h-5"/>
                Course
            </button>

            <button @click="tab = 'participants'"
                    class="flex items-center gap-2 px-3 py-2 border-b-2 transition-all duration-200"
                    :class="tab === 'participants'
                        ? 'border-primary-500 text-primary-600 dark:text-primary-400'
                        : 'border-transparent hover:text-primary-500 dark:hover:text-primary-400'">
                <x-heroicon-o-users class="w-5 h-5"/>
                Participants
            </button>

            <button @click="tab = 'grades'"
                    class="flex items-center gap-2 px-3 py-2 border-b-2 transition-all duration-200"
                    :class="tab === 'grades'
                        ? 'border-primary-500 text-primary-600 dark:text-primary-400'
                        : 'border-transparent hover:text-primary-500 dark:hover:text-primary-400'">
                <x-heroicon-o-clipboard-document-list class="w-5 h-5"/>
                Grades
            </button>

        </nav>

        {{-- COURSE TAB --}}
        <div x-show="tab === 'course'" x-bind:class="tab === 'course' ? 'tab-content tab-active' : 'tab-content'">

            <h1 class="text-2xl font-bold text-gray-100">{{ $record->course_name }}</h1>

            <p class="text-gray-400"><strong>Semester:</strong> {{ $record->semester }}</p>
            <p class="text-gray-400"><strong>Instructor:</strong> {{ $record->instructor?->name }}</p>

            @php $user = auth()->user(); @endphp

            @if($user->isTeacher())
                <div class="mt-4">
                    <a href="{{ route('filament.admin.resources.assignments.create', ['course_id' => $record->id]) }}"
                       class="inline-flex items-center gap-2 text-primary-400 hover:text-primary-300 transition">
                        <x-heroicon-o-plus class="w-5 h-5"/>
                        Add Assignment
                    </a>
                </div>
            @endif

            <div class="mt-6 space-y-3">
                <h2 class="text-lg font-semibold text-gray-200">Your Assignments</h2>

                @forelse($record->assignments as $assignment)

                    <a href="{{ route('submit.assignment', $assignment->id) }}"
                       class="block p-4 bg-gray-800 border border-gray-700 rounded-xl shadow hover:bg-gray-700 transition">

                        <p class="font-semibold text-white text-lg">
                            {{ $assignment->title }}
                        </p>

                        <p class="text-sm text-gray-400 mt-1">
                            <span class="font-medium">Due:</span>
                            {{ $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') : '-' }}
                        </p>

                        @if($assignment->attachment)
                            <span class="text-primary-400 text-sm underline mt-2 inline-block">
                                📄 View Attachment
                            </span>
                        @endif

                    </a>

                @empty
                    <p class="text-gray-400 italic">No assignments added yet.</p>
                @endforelse
            </div>

        </div>

    </div>
</x-filament-panels::page>
