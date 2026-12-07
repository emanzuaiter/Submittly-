<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentAssignmentController;
use App\Http\Controllers\N8nController;
use App\Http\Controllers\StudentSubmissionController;
use App\Http\Controllers\SubmissionReportController;


   Route::get('/send-n8n', [N8nController::class, 'sendToN8n'])->name('send.n8n');

   
Route::middleware(['auth'])->group(function () {
 


   
    Route::get('/submit-assignment/{id}', [StudentAssignmentController::class, 'show'])
        ->name('submit.assignment');

    Route::post('/submit-assignment/{id}', [StudentAssignmentController::class, 'submit'])
        ->name('submit.assignment.post');

  
    Route::get(
        '/student/submissions/{submission}',
        [StudentSubmissionController::class, 'show']
    )->name('student.submission.view');

    
    Route::get(
        '/submissions/{submission}/report',
        [SubmissionReportController::class, 'show']
    )->name('submissions.report');
});
