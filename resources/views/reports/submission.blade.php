<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submission Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background: #f3f4f6;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 800px;
            margin: auto;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h1 {
            margin-bottom: 20px;
        }
        .section {
            margin-top: 20px;
        }
        .score {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
        }
        pre {
            background: #f9fafb;
            padding: 15px;
            border-radius: 6px;
            overflow-x: auto;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>Submission Report</h1>

    <p><strong>Submission ID:</strong> {{ $submission->id }}</p>
    <p><strong>Student ID:</strong> {{ $submission->student_id }}</p>
    <p><strong>Assignment ID:</strong> {{ $submission->assignment_id }}</p>

    {{-- 🧠 AI SCORE --}}
    <div class="section">
        <h3>AI Score</h3>
        @if($submission->ai_score !== null)
            <div class="score">{{ $submission->ai_score }} / 100</div>
        @else
            <p>No AI score available.</p>
        @endif
    </div>

    {{-- 🤖 AI FEEDBACK --}}
    <div class="section">
       <h3>AI Feedback</h3>
<pre style="white-space: pre-wrap;">{{ $submission->ai_feedback }}</pre></div>
</div>

</body>
</html>