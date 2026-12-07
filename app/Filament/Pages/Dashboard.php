<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

use App\Filament\Widgets\AdminInsights;
use App\Filament\Widgets\AdminSystemBarChart;
use App\Filament\Widgets\AdminSystemDonutChart;

use App\Filament\Widgets\TeacherInsights;
use App\Filament\Widgets\TeacherActivityChart;

use App\Filament\Widgets\StudentInsights;
use App\Filament\Widgets\StudentSubmissionsChart;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        $user = auth()->user();

        if ($user && $user->role_id === 1) {
            return [
                AdminInsights::class,
                AdminSystemBarChart::class,
                AdminSystemDonutChart::class,
            ];
        }

        if ($user && $user->role_id === 2) {
            return [
                TeacherInsights::class,
                TeacherActivityChart::class,
            ];
        }

        return [
            StudentInsights::class,
            StudentSubmissionsChart::class,
        ];
    }
    public function getHeading(): string
    {
        return match (auth()->user()->role->name) {
            'admin' => 'Administrative Overview',
            'teacher' => 'Instructor Dashboard',
            'student' => 'Student Dashboard',
            default => 'System Overview',
        };
    }

}
