<?php

namespace App\Filament\School\Widgets;

use App\Models\ClassRoom;
use Filament\Widgets\ChartWidget;

class StudentsPerClassChart extends ChartWidget
{
    protected static ?int $sort = 3;

    public function getHeading(): string
    {
        return 'Students per Class';
    }

    protected function getData(): array
    {
        $classRooms = ClassRoom::withCount('students')
            ->orderBy('name')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Students',
                    'data' => $classRooms->pluck('students_count')->toArray(),
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                    'borderColor' => 'rgb(59, 130, 246)',
                ],
            ],
            'labels' => $classRooms->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
