<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Tenant;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CurrentUserWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Schools', Tenant::count())
                ->description('Active: ' . Tenant::where('status', 'active')->count())
                ->descriptionIcon('heroicon-m-building-office-2')
                ->chart($this->getSchoolsChart())
                ->color('primary'),

            Stat::make('Total Users', User::count())
                ->description('By role across all schools')
                ->descriptionIcon('heroicon-m-users')
                ->chart($this->getUsersChart())
                ->color('success'),

            Stat::make('Premium Schools', Tenant::where('subscription_plan', 'premium')->count())
                ->description('Standard: ' . Tenant::where('subscription_plan', 'standard')->count())
                ->descriptionIcon('heroicon-m-star')
                ->color('warning'),

            Stat::make('Expiring Soon', Tenant::where('subscription_ends_at', '<=', now()->addDays(30))->where('subscription_ends_at', '>', now())->count())
                ->description('Within 30 days')
                ->descriptionIcon('heroicon-m-clock')
                ->color('danger'),
        ];
    }

    protected function getSchoolsChart(): array
    {
        return Tenant::query()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count')
            ->toArray();
    }

    protected function getUsersChart(): array
    {
        return User::query()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count')
            ->toArray();
    }
}
