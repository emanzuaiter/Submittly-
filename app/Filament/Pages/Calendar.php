<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Carbon\Carbon;
use DateInterval;
use DatePeriod;
use App\Models\Assignment;
use App\Filament\Resources\AssignmentResource;
use App\Http\Controllers\StudentAssignmentController;
use Illuminate\Support\Facades\Auth;

class Calendar extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static string $view = 'filament.pages.calendar';

    public $currentDate;

    /* =======================
        INITIAL LOAD
    ======================= */
    public function mount(): void
    {
        $this->currentDate ??= Carbon::now()
            ->startOfMonth()
            ->toDateString();
    }

    /* =======================
        NAVIGATION
    ======================= */
    public function goToNextMonth(): void
    {
        $this->currentDate = Carbon::parse($this->currentDate)
            ->addMonth()
            ->startOfMonth()
            ->toDateString();
    }

    public function goToPrevMonth(): void
    {
        $this->currentDate = Carbon::parse($this->currentDate)
            ->subMonth()
            ->startOfMonth()
            ->toDateString();
    }

    public function goToToday(): void
    {
        $this->currentDate = Carbon::now()
            ->startOfMonth()
            ->toDateString();
    }

    /* =======================
        DATA FOR VIEW
    ======================= */
    protected function getViewData(): array
    {
        $now = Carbon::parse($this->currentDate);
        $todayDate = Carbon::now()->format('Y-m-d');

        $startOfMonth = $now->copy()
            ->startOfMonth()
            ->startOfWeek();

        $endOfMonth = $now->copy()
            ->endOfMonth()
            ->endOfWeek();

        $period = new DatePeriod(
            $startOfMonth,
            new DateInterval('P1D'),
            $endOfMonth->copy()->addDay()
        );

        $eventsByDay = [];

        /* =======================
            ROLE-BASED ASSIGNMENTS
        ======================= */
        $user = Auth::user();
        $roleName = $user->role?->name; // Admin | Doctor | Student

        $assignmentsQuery = Assignment::query()
            ->with(['course.instructor'])
            ->whereNotNull('due_date');

        // 👩‍🎓 Student → only enrolled courses
        if ($roleName === 'Student') {
            $assignmentsQuery->whereHas('course.students', function ($q) use ($user) {
                $q->where('users.id', $user->id);
            });
        }

        // 👨‍⚕️ Doctor → only his assignments
        if ($roleName === 'Doctor') {
            $assignmentsQuery->whereHas('course', function ($q) use ($user) {
                $q->where('instructor_id', $user->id);
            });

        }

        // 🧑‍💼 Admin → no filter (see all)

        $assignments = $assignmentsQuery->get();

        foreach ($assignments as $assignment) {
            $date = Carbon::parse($assignment->due_date)->format('Y-m-d');

            $eventsByDay[$date][] = [
                'id' => $assignment->id,
                'title' => $assignment->title,
                'course' => $assignment->course?->course_name,
                'instructor' => $assignment->course?->instructor
                    ? $assignment->course->instructor->name . ' ' . $assignment->course->instructor->last_name
                    : null,

                'admin_url' => AssignmentResource::getUrl('submissions', [
                    'record' => $assignment,
                ]),

                'teacher_url' => AssignmentResource::getUrl('edit', [
                    'record' => $assignment,
                ]),

                'student_url' => action(
                    [StudentAssignmentController::class, 'show'],
                    $assignment->id
                ),
            ];
        }

        return [
            'now' => $now,
            'todayDate' => $todayDate,
            'period' => $period,
            'eventsByDay' => $eventsByDay,
        ];
    }
}