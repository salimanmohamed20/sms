<?php

namespace App\Filament\School\Resources\GuardianResource\Pages;

use App\Filament\School\Resources\GuardianResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListGuardians extends ListRecords
{
    protected static string $resource = GuardianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Parents')
                ->icon(Heroicon::OutlinedUsers)
                ->badge($this->getModel()::count()),

            'with_children' => Tab::make('With Children')
                ->icon(Heroicon::OutlinedUserGroup)
                ->modifyQueryUsing(fn(Builder $query) => $query->has('students'))
                ->badge($this->getModel()::has('students')->count())
                ->badgeColor('success'),

            'without_children' => Tab::make('Without Children')
                ->icon(Heroicon::OutlinedUserMinus)
                ->modifyQueryUsing(fn(Builder $query) => $query->doesntHave('students'))
                ->badge($this->getModel()::doesntHave('students')->count())
                ->badgeColor('warning'),

            'multiple_children' => Tab::make('Multiple Children')
                ->icon(Heroicon::OutlinedUserPlus)
                ->modifyQueryUsing(fn(Builder $query) => $query->has('students', '>=', 2))
                ->badge($this->getModel()::has('students', '>=', 2)->count())
                ->badgeColor('info'),
        ];
    }
}
