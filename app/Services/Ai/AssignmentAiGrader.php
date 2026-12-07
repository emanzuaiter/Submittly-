<?php

namespace App\Services\Ai;

use App\Models\Assignment;
use App\Models\Submission;

class AssignmentAiGrader
{
    public function grade(Assignment $assignment, Submission $submission): array
    {
        /**
         * 🔒 Prevent re-grading:
         * - If submission already graded
         * - AND feedback is not related to missing content
         */
        if (
            $submission->final_score !== null &&
            $submission->ai_feedback !== null &&
            !in_array($submission->ai_feedback, [
                'Submission content missing',
                'No content submitted.'
            ])
        ) {
            return [
                'final_score' => $submission->final_score,
                'details' => json_decode($submission->ai_feedback, true) ?? [],
            ];
        }

        $results = [];
        $finalScore = 0;

        foreach ($assignment->rubrics as $rubric) {

            $maxPoints = $rubric['points'];

            // Skeleton logic (مؤقت)
            $length = strlen(strip_tags($submission->content ?? ''));

            if ($length === 0) {
                $score = 0;
                $feedback = 'No content submitted.';
            } elseif ($length < 200) {
                $score = intval($maxPoints * 0.5);
                $feedback = 'Answer is brief and lacks detail.';
            } else {
                $score = intval($maxPoints * 0.9);
                $feedback = 'Good answer with sufficient detail.';
            }

            $results[] = [
                'criterion' => $rubric['criterion'],
                'score' => $score,
                'max' => $maxPoints,
                'feedback' => $feedback,
            ];

            $finalScore += $score;
        }

        return [
            'final_score' => $finalScore,
            'details' => $results,
        ];
    }
}