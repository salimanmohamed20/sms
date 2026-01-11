<?php

namespace App\Filament\Admin\Resources\TenantResource\Pages;

use App\Filament\Admin\Resources\TenantResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListTenants extends ListRecords
{
    protected static string $resource = TenantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Schools')
                ->icon(Heroicon::OutlinedBuildingOffice2)
                ->badge($this->getModel()::count()),

            'active' => Tab::make('Active')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'active'))
                ->badge($this->getModel()::where('status', 'active')->count())
                ->badgeColor('success'),

            'inactive' => Tab::make('Inactive')
                ->icon(Heroicon::OutlinedPauseCircle)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'inactive'))
                ->badge($this->getModel()::where('status', 'inactive')->count())
                ->badgeColor('gray'),

            'suspended' => Tab::make('Suspended')
                ->icon(Heroicon::OutlinedNoSymbol)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'suspended'))
                ->badge($this->getModel()::where('status', 'suspended')->count())
                ->badgeColor('danger'),

            'premium' => Tab::make('Premium')
                ->icon(Heroicon::OutlinedStar)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('subscription_plan', 'premium'))
                ->badge($this->getModel()::where('subscription_plan', 'premium')->count())
                ->badgeColor('warning'),

            'expiring' => Tab::make('Expiring Soon')
                ->icon(Heroicon::OutlinedExclamationTriangle)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('subscription_ends_at', '<=', now()->addDays(30))->where('subscription_ends_at', '>', now()))
                ->badge($this->getModel()::where('subscription_ends_at', '<=', now()->addDays(30))->where('subscription_ends_at', '>', now())->count())
                ->badgeColor('danger'),
        ];
    }
}
