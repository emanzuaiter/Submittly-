<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    public function show(Assignment $assignment)
    {
        return view('student.submit-assignment', compact('assignment'));
    }

    /**
     * Student submits assignment file
     */
    public function store(Request $request, Assignment $assignment)
    {
        if (!Auth::user()->hasRole('student')) {
            abort(403, 'Unauthorized action.');
        }

        if (now()->greaterThan($assignment->due_date)) {
            return back()->withErrors([
                'file' => 'The submission deadline has passed.',
            ]);
        }

        $request->validate([
            'file' => 'required|max:51200', // 50MB
        ]);

        $allowedExtensions = [
            'pdf', 'doc', 'docx',
            'zip', 'rar',
            'html', 'htm',
            'jpg', 'jpeg', 'png', 'gif', 'webp',
            'txt', 'csv',
        ];

        $ext = strtolower($request->file('file')->getClientOriginalExtension());

        if (!in_array($ext, $allowedExtensions)) {
            return back()->withErrors([
                'file' => "Unsupported file extension: .$ext",
            ]);
        }

        $alreadySubmitted = Submission::where('assignment_id', $assignment->id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($alreadySubmitted) {
            return back()->withErrors([
                'file' => 'You have already submitted this assignment.',
            ]);
        }

        $path = $request->file('file')->store('submissions');

        Submission::create([
            'assignment_id' => $assignment->id,
            'user_id' => Auth::id(),
            'file_path' => $path,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Assignment submitted successfully.');
    }

    /**
     * ✅ AI grading result (called from n8n / AI service)
     * This function does NOT affect student submission logic
     */
    public function storeAiResult(Request $request, Submission $submission)
    {
        // 🔐 optional: protect with token or middleware later
        $request->validate([
            'ai_score' => 'required|integer|min:0',
            'ai_feedback' => 'required|string',
        ]);

        // Save AI result
        $submission->ai_score = (int) $request->ai_score;
        $submission->ai_feedback = $request->ai_feedback;

        // Default final score = AI score (can be changed later by teacher)
        $submission->final_score = (int) $request->ai_score;

        $submission->status = 'graded';
        $submission->save();

        return response()->json([
            'message' => 'AI grading saved successfully',
        ]);
    }
}