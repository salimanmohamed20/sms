<?php

namespace App\Filament\School\Widgets;

use App\Models\ClassRoom;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\Teacher;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SchoolStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Students', Student::count())
                ->description('Active: ' . Student::where('status', 'active')->count())
                ->descriptionIcon('heroicon-m-academic-cap')
                ->chart($this->getStudentsChart())
                ->color('primary'),

            Stat::make('Total Teachers', Teacher::count())
                ->description('Teaching staff')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),

            Stat::make('Total Classes', ClassRoom::count())
                ->description('Active classrooms')
                ->descriptionIcon('heroicon-m-building-library')
                ->color('warning'),

            Stat::make('Total Guardians', Guardian::count())
                ->description('Parents/Guardians')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
        ];
    }

    protected function getStudentsChart(): array
    {
        return Student::query()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count')
            ->toArray();
    }
}
