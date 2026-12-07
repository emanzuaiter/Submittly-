<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Assignment;
use App\Models\McqQuestion;
use App\Models\McqOption;

class McqQuestions extends Page
{
    protected static string $view = 'filament.pages.mcq-questions';

    protected static bool $shouldRegisterNavigation = false;

    public Assignment $assignment;

    public string $question_text = '';
    public array $options = ['', '', '', ''];
    public int $correct_option = 0;

    public function mount($record)
    {
        $this->assignment = Assignment::findOrFail($record);
    }

    public function addQuestion()
    {
        $question = McqQuestion::create([
            'assignment_id' => $this->assignment->id,
            'question_text' => $this->question_text,
            'points' => 1,
        ]);

        foreach ($this->options as $index => $optionText) {
            McqOption::create([
                'mcq_question_id' => $question->id,
                'option_text' => $optionText,
                'is_correct' => $index === $this->correct_option,
            ]);
        }

        // reset
        $this->reset(['question_text', 'options', 'correct_option']);
    }
}
