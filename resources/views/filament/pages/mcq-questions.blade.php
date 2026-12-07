<x-filament::page>

    <div class="max-w-3xl space-y-8">

        <h1 class="text-2xl font-bold">
            MCQ Questions – {{ $assignment->title }}
        </h1>

        {{-- Add Question --}}
        <form wire:submit.prevent="addQuestion" class="space-y-4">

            <x-filament::textarea wire:model.defer="question_text" label="Question" required />

            @foreach($options as $index => $option)
                <div class="flex items-center gap-3">
                    <input type="radio" wire:model="correct_option" value="{{ $index }}" />
                    <x-filament::input wire:model.defer="options.{{ $index }}" label="Option {{ chr(65 + $index) }}"
                        required />
                </div>
            @endforeach

            <x-filament::button type="submit">
                Add Question
            </x-filament::button>

        </form>

        {{-- Existing Questions --}}
        <div class="space-y-4">
            @foreach($assignment->mcqQuestions as $q)
                <div class="p-4 border rounded-lg">
                    <p class="font-semibold">{{ $q->question_text }}</p>
                    <ul class="ml-4 mt-2 list-disc">
                        @foreach($q->options as $opt)
                            <li class="{{ $opt->is_correct ? 'text-green-600 font-bold' : '' }}">
                                {{ $opt->option_text }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

    </div>

</x-filament::page>