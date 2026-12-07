<x-filament::page>
    <style>
        /* ================= Calendar container ================= */
        .calendar-wrapper {
            background: linear-gradient(180deg, #0f1115, #0b0d10);
            border-radius: 18px;
            padding: 20px;
        }

        /* ================= Day cell ================= */
        .calendar-day {
            background: #1a2838ff;
            border: 1px solid #334155;
            border-radius: 16px;
            padding: 12px;
            min-height: 120px;
            transition: all .25s ease;
            position: relative;
            box-shadow: inset 0 0 0 1px rgba(99, 102, 241, 0.08);

        }

        .calendar-day:hover {
            background: #20242d;
            border-color: #3b82f6;
            transform: translateY(-2px);
        }

        .calendar-day.outside {
            background: #13151b;
            border-color: #1f2229;
            opacity: .55;
        }

        .calendar-day.today {
            background: linear-gradient(180deg,
                    rgba(59, 130, 246, 0.18),
                    rgba(30, 64, 175, 0.25));
            border-color: #60a5fa;
            box-shadow: 0 0 0 2px rgba(96, 165, 250, .25);
        }

        .day-number {
            font-size: 13.5px;
            color: #ffffff;
            font-weight: 800;
        }

        /* ================= Headers ================= */
        .calendar-header {
            color: #ffffff;
            font-weight: 700;
            font-size: 14px;

        }

        /* ================= Link ================= */
        .title-link {
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
        }

        .title-link:hover {
            text-decoration: underline;
            color: #93c5fd;
        }

        /* ================= EVENTS ================= */
        .calendar-event {
            margin-top: 8px;
            padding: 10px 12px;
            border-radius: 14px;
            font-size: 12px;
        }

        .calendar-event.admin {
            background: rgba(99, 102, 241, .15);
            border: 1px solid rgba(99, 102, 241, .4);
            border-left: 4px solid #6366f1;
        }

        .calendar-event.teacher {
            background: rgba(14, 165, 233, .15);
            border: 1px solid rgba(14, 165, 233, .4);
            border-left: 4px solid #0ea5e9;
        }

        .calendar-event.student {
            background: rgba(59, 130, 246, .18);
            border: 1px solid rgba(59, 130, 246, .45);
            border-left: 4px solid #3b82f6;
        }

        .calendar-event .meta {
            margin-top: 4px;
            font-size: 11px;
            color: #ffffff;
            font-weight: 600;
        }

        /* ================= LIGHT MODE ================= */
        html:not(.dark) .calendar-wrapper {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 12px 32px rgba(0, 0, 0, .06);
        }

        html:not(.dark) .calendar-header {
            color: #020617;
            font-weight: 700;
        }

        html:not(.dark) .calendar-day {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .04);
        }

        html:not(.dark) .calendar-day:hover {
            background: #eef2ff;
            border-color: #6366f1;
        }

        html:not(.dark) .calendar-day.outside {
            background: #f1f5f9;
            opacity: .75;
        }

        html:not(.dark) .calendar-day.today {
            background: #e0e7ff;
            border-color: #4f46e5;
            box-shadow: 0 0 0 2px rgba(79, 70, 229, .2);
        }

        html:not(.dark) .day-number {
            color: #020617;
            font-weight: 800;
        }

        html:not(.dark) .title-link {
            color: #0f172a;
        }


        html:not(.dark) .title-link:hover {
            color: #4f46e5;
        }

        html:not(.dark) .calendar-event .title-link {
            color: #020617;
            font-weight: 900;
        }

        html:not(.dark) .calendar-event.admin,
        html:not(.dark) .calendar-event.teacher,
        html:not(.dark) .calendar-event.student {
            background: #ffffff;
            border: 1px solid #e5e7eb;
        }

        html:not(.dark) .calendar-event.admin {
            border-left: 4px solid #6366f1;
        }

        html:not(.dark) .calendar-event.teacher {
            border-left: 4px solid #0ea5e9;
        }

        html:not(.dark) .calendar-event.student {
            border-left: 4px solid #3b82f6;
        }

        html:not(.dark) .calendar-event .meta {
            color: #1e293b;
            font-size: 11px;
            font-weight: 600;

        }
    </style>

    <div class="space-y-6 calendar-wrapper">

        {{-- Header --}}
        <div class="flex justify-between items-center px-2">
            <button wire:click="goToPrevMonth" type="button"
                class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 p-2 rounded-full transition">
                <x-heroicon-s-chevron-left class="w-6 h-6" />
            </button>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white tracking-wide">
                {{ $now->format('F Y') }}
            </h2>

            <button wire:click="goToNextMonth" type="button"
                class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 p-2 rounded-full transition">
                <x-heroicon-s-chevron-right class="w-6 h-6" />
            </button>
        </div>

        {{-- Calendar Grid --}}
        <div class="grid grid-cols-7 gap-4">
            @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $dayName)
                <div class="text-center calendar-header text-sm">
                    {{ $dayName }}
                </div>
            @endforeach

            @foreach ($period as $day)
                @php
                    $date = $day->format('Y-m-d');
                    $isCurrentMonth = $day->format('m') == $now->format('m');
                    $isToday = $date === $todayDate;
                @endphp

                <div class="calendar-day {{ !$isCurrentMonth ? 'outside' : '' }} {{ $isToday ? 'today' : '' }}">
                    <div class="day-number">{{ $day->format('d') }}</div>

                    @if (!empty($eventsByDay[$date]))
                        @foreach ($eventsByDay[$date] as $event)

                            @if (auth()->user()->isAdmin())
                                <div class="calendar-event admin">
                                    <a class="title-link" href="{{ $event['admin_url'] }}">
                                        {{ $event['title'] }}
                                    </a>
                                    @if (!empty($event['instructor']))
                                        <div class="meta">👨‍🏫 {{ $event['instructor'] }}</div>
                                    @endif
                                    <div class="meta">📚 {{ $event['course'] ?? '' }}</div>
                                </div>

                            @elseif (auth()->user()->isTeacher())
                                <div class="calendar-event teacher">
                                    <a class="title-link" href="{{ $event['admin_url'] }}">
                                        {{ $event['title'] }}
                                    </a>
                                    <div class="meta">📘 {{ $event['course'] ?? '' }}</div>
                                </div>

                            @else
                                <div class="calendar-event student" wire:ignore>
                                    <a class="title-link" href="{{ $event['student_url'] }}">
                                        {{ $event['title'] }}
                                    </a>
                                    <div class="meta">📝 {{ $event['course'] ?? '' }}</div>
                                </div>
                            @endif

                        @endforeach
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</x-filament::page>