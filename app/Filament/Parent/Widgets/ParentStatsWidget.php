<?php

namespace App\Filament\Parent\Widgets;

use App\Models\Attendance;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class ParentStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $guardian = Auth::user()->guardian;

        if (!$guardian) {
            return [
                Stat::make('Status', 'No guardian profile')
                    ->description('Contact school admin')
                    ->color('danger'),
            ];
        }

        $children = $guardian->students;
        $childrenCount = $children->count();

        // Calculate attendance for this month
        $studentIds = $children->pluck('id');
        $totalAttendance = Attendance::query()
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->join('attendance_student', 'attendances.id', '=', 'attendance_student.attendance_id')
            ->whereIn('attendance_student.student_id', $studentIds)
            ->count();

        $presentCount = Attendance::query()
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->join('attendance_student', 'attendances.id', '=', 'attendance_student.attendance_id')
            ->whereIn('attendance_student.student_id', $studentIds)
            ->where('attendance_student.is_present', true)
            ->count();

        $attendanceRate = $totalAttendance > 0 ? round(($presentCount / $totalAttendance) * 100) : 0;

        return [
            Stat::make('My Children', $childrenCount)
                ->description('Enrolled students')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),

            Stat::make('Attendance Rate', $attendanceRate . '%')
                ->description('This month')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color($attendanceRate >= 80 ? 'success' : ($attendanceRate >= 60 ? 'warning' : 'danger')),

            Stat::make('Present Days', $presentCount)
                ->description('This month')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Absent Days', $totalAttendance - $presentCount)
                ->description('This month')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),
        ];
    }
}
