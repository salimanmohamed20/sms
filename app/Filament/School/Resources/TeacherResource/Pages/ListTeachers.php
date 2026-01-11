<?php

namespace App\Filament\School\Resources\TeacherResource\Pages;

use App\Filament\School\Resources\TeacherResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListTeachers extends ListRecords
{
    protected static string $resource = TeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Teachers')
                ->icon(Heroicon::OutlinedUserGroup)
                ->badge($this->getModel()::count()),

            'with_account' => Tab::make('With Account')
                ->icon(Heroicon::OutlinedUserCircle)
                ->modifyQueryUsing(fn(Builder $query) => $query->whereNotNull('user_id'))
                ->badge($this->getModel()::whereNotNull('user_id')->count())
                ->badgeColor('success'),

            'without_account' => Tab::make('Without Account')
                ->icon(Heroicon::OutlinedUserMinus)
                ->modifyQueryUsing(fn(Builder $query) => $query->whereNull('user_id'))
                ->badge($this->getModel()::whereNull('user_id')->count())
                ->badgeColor('warning'),

            'recent' => Tab::make('Recently Hired')
                ->icon(Heroicon::OutlinedSparkles)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('hire_date', '>=', now()->subYear()))
                ->badge($this->getModel()::where('hire_date', '>=', now()->subYear())->count())
                ->badgeColor('info'),
        ];
    }
}
