<?php

namespace App\Filament\Parent\Widgets;

use App\Models\Attendance;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class ChildrenAttendanceChart extends ChartWidget
{
    protected static ?int $sort = 2;

    public function getHeading(): string
    {
        return 'Children Attendance This Week';
    }

    protected function getData(): array
    {
        $guardian = Auth::user()->guardian;

        if (!$guardian) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        $studentIds = $guardian->students->pluck('id');

        $attendanceData = Attendance::query()
            ->where('date', '>=', now()->startOfWeek())
            ->where('date', '<=', now()->endOfWeek())
            ->join('attendance_student', 'attendances.id', '=', 'attendance_student.attendance_id')
            ->whereIn('attendance_student.student_id', $studentIds)
            ->selectRaw('DATE(date) as date, 
                SUM(CASE WHEN is_present = 1 THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN is_present = 0 THEN 1 ELSE 0 END) as absent')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $labels = [];
        $presentData = [];
        $absentData = [];

        foreach ($attendanceData as $record) {
            $labels[] = \Carbon\Carbon::parse($record->date)->format('D');
            $presentData[] = $record->present;
            $absentData[] = $record->absent;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Present',
                    'data' => $presentData,
                    'backgroundColor' => 'rgba(34, 197, 94, 0.5)',
                    'borderColor' => 'rgb(34, 197, 94)',
                ],
                [
                    'label' => 'Absent',
                    'data' => $absentData,
                    'backgroundColor' => 'rgba(239, 68, 68, 0.5)',
                    'borderColor' => 'rgb(239, 68, 68)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
