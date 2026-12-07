<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assignment;
use App\Models\Submission;

class StudentAssignmentController extends Controller
{
    /**
     * عرض صفحة تسليم الواجب
     */
    public function show($id)
    {
        $assignment = Assignment::findOrFail($id);

        return view('student.submit-assignment', compact('assignment'));
    }

    /**
     * تسليم أو تعديل الواجب
     */
    public function submit(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|mimes:pdf,doc,docx,zip,png,jpg,jpeg|max:50000',
        ]);

        $assignment = Assignment::findOrFail($id);

        // تحقق هل يوجد تسليم سابق
        $submission = Submission::where('assignment_id', $id)
            ->where('student_id', auth()->id())
            ->first();

        $filePath = $request->file('file')->store('submissions', 'public');

        if ($submission) {
            // تحديث التسليم
            $submission->update([
                'file' => $filePath,
                'submitted_at' => now(),
            ]);
        } else {
            // إنشاء تسليم جديد
            Submission::create([
                'assignment_id' => $id,
                'student_id' => auth()->id(),
                'file' => $filePath,
                'submitted_at' => now(),
            ]);
        }

        return back()->with('success', 'Submission saved successfully!');
    }

    /**
     * 👨‍🎓 عرض تقرير الطالب (Read Only)
     */
    public function viewSubmission(Submission $submission)
    {
        abort_if(
            auth()->id() !== $submission->student_id,
            403
        );

        return view('student.submissions.view', compact('submission'));
    }
}
