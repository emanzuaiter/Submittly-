<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\Request;

class SubmissionReportController extends Controller
{
    public function show(Submission $submission)
    {
        $user = auth()->user();

        abort_unless(
            $user->isAdmin()
            || $user->isTeacher()
            || $user->id === $submission->student_id,
            403
        );

        return view('reports.submission', [
            'submission' => $submission,
            'assignment' => $submission->assignment,
            'rubrics' => $submission->assignment->rubrics ?? [],
            'aiReport' => $submission->ai_feedback
                ? json_decode($submission->ai_feedback, true)
                : null,
        ]);
    }
}
