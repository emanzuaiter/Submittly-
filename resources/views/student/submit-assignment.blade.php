@extends('layouts.app')

@section('content')

<style>
    body {
        background: #000000;
    }

    .card-box {
        background: #020202;
        border-radius: 22px;
        padding: 34px;
        border: 1px solid #1f2933;
        box-shadow: 0 25px 60px rgba(0,0,0,0.85);
    }

    .success-box {
        background: rgba(16,185,129,0.12);
        border: 1px solid rgba(16,185,129,0.45);
        border-radius: 16px;
        padding: 18px;
    }

    .danger-box {
        background: rgba(239,68,68,0.12);
        border: 1px solid rgba(239,68,68,0.45);
        border-radius: 16px;
        padding: 18px;
    }

    input[type="file"] {
        width: 100%;
        padding: 14px;
        border-radius: 14px;
        background: #000;
        border: 1px dashed #374151;
        color: #e5e7eb;
        cursor: pointer;
    }

    input[type="file"]::file-selector-button {
        background: #111827;
        color: #e5e7eb;
        border: none;
        padding: 10px 16px;
        border-radius: 10px;
        margin-right: 12px;
        cursor: pointer;
    }

    .primary-btn {
        background: #2563eb;
        transition: .25s ease;
    }

    .primary-btn:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    .warning-btn {
        background: #d97706;
        transition: .25s ease;
    }

    .warning-btn:hover {
        background: #b45309;
        transform: translateY(-1px);
    }
</style>

<div class="min-h-screen flex justify-center items-start pt-28">

    <div class="w-full max-w-xl card-box text-gray-200">

        {{-- Title --}}
        <h1 class="text-3xl font-bold text-blue-500 tracking-wide">
            {{ $assignment->title }}
        </h1>

        <p class="mt-2 text-sm text-gray-400">
            📅 Due date: {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') }}
        </p>

        @php
            $submission = \App\Models\Submission::where('assignment_id', $assignment->id)
                ->where('student_id', auth()->id())
                ->first();

            $now = now();
            $deadline = \Carbon\Carbon::parse($assignment->due_date);
        @endphp

        {{-- Submitted --}}
        @if($submission)

            <div class="success-box mt-6">
                <p class="text-lg font-semibold text-emerald-400 flex items-center gap-2">
                    ✔ Assignment Submitted
                </p>

                <p class="text-sm text-gray-300 mt-1">
                    Submitted at: {{ $submission->submitted_at }}
                </p>

                <a href="{{ asset('storage/' . $submission->file) }}"
                   class="text-blue-400 underline mt-3 inline-block">
                    Download submitted file
                </a>
            </div>

            @if($now->lt($deadline))
                <form action="{{ route('submit.assignment.post', $assignment->id) }}"
                      method="POST" enctype="multipart/form-data"
                      class="mt-6 space-y-4">
                    @csrf

                    <input type="file" name="file" accept="*/*" required>

                    <button type="submit"
                            class="w-full py-3 rounded-xl font-bold warning-btn">
                        Update Submission
                    </button>
                </form>
            @endif

        {{-- Not submitted --}}
        @else

            @if($now->gt($deadline))
                <div class="danger-box mt-6 text-red-400 font-semibold">
                    ⛔ Submission deadline has passed.
                </div>
            @else
                <form action="{{ route('submit.assignment.post', $assignment->id) }}"
                      method="POST" enctype="multipart/form-data"
                      class="mt-6 space-y-4">
                    @csrf

                    <input type="file" name="file" accept="*/*" required>

                    <button type="submit"
                            class="w-full py-3 rounded-xl font-bold primary-btn">
                        Submit Assignment
                    </button>
                </form>
            @endif

        @endif

    </div>

</div>

@endsection
