<div class="space-y-4">
    <div class="text-lg font-bold">
        Final Score: {{ $submission->ai_score }} / 100
    </div>

    <div class="text-sm text-gray-500">
        Evaluated at: {{ $submission->graded_at?->format('Y-m-d H:i') }}
    </div>

    <hr>

    @foreach ($submission->ai_feedback as $rubric)
        <div class="p-3 rounded bg-gray-50 dark:bg-gray-800">
            <div class="font-semibold">
                {{ $rubric['criterion'] }}
            </div>

            <div class="text-sm mt-1">
                Score: {{ $rubric['score'] }} / {{ $rubric['max'] }}
            </div>

            <div class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                {{ $rubric['feedback'] }}
            </div>
        </div>
    @endforeach
</div>
