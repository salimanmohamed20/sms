<?php

namespace App\Filament\School\Resources\ClassRoomResource\Pages;

use App\Filament\School\Resources\ClassRoomResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListClassRooms extends ListRecords
{
    protected static string $resource = ClassRoomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Classes')
                ->icon(Heroicon::OutlinedBuildingLibrary)
                ->badge($this->getModel()::count()),

            'with_students' => Tab::make('With Students')
                ->icon(Heroicon::OutlinedUserGroup)
                ->modifyQueryUsing(fn(Builder $query) => $query->has('students'))
                ->badge($this->getModel()::has('students')->count())
                ->badgeColor('success'),

            'empty' => Tab::make('Empty Classes')
                ->icon(Heroicon::OutlinedInbox)
                ->modifyQueryUsing(fn(Builder $query) => $query->doesntHave('students'))
                ->badge($this->getModel()::doesntHave('students')->count())
                ->badgeColor('warning'),
        ];
    }
}
