<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Tenant;
use Filament\Widgets\ChartWidget;

class SchoolsOverviewChart extends ChartWidget
{
    protected static ?int $sort = 2;

    public function getHeading(): string
    {
        return 'Schools by Subscription Plan';
    }

    protected function getData(): array
    {
        $premium = Tenant::where('subscription_plan', 'premium')->count();
        $standard = Tenant::where('subscription_plan', 'standard')->count();
        $basic = Tenant::where('subscription_plan', 'basic')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Schools',
                    'data' => [$premium, $standard, $basic],
                    'backgroundColor' => [
                        'rgb(234, 179, 8)',
                        'rgb(59, 130, 246)',
                        'rgb(156, 163, 175)',
                    ],
                ],
            ],
            'labels' => ['Premium', 'Standard', 'Basic'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
