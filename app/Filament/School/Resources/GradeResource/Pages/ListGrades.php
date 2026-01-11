<?php

namespace App\Filament\School\Resources\GradeResource\Pages;

use App\Filament\School\Resources\GradeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListGrades extends ListRecords
{
    protected static string $resource = GradeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Grades')
                ->icon(Heroicon::OutlinedAcademicCap)
                ->badge($this->getModel()::count()),

            'with_classes' => Tab::make('With Classes')
                ->icon(Heroicon::OutlinedBuildingLibrary)
                ->modifyQueryUsing(fn(Builder $query) => $query->has('classRooms'))
                ->badge($this->getModel()::has('classRooms')->count())
                ->badgeColor('success'),

            'without_classes' => Tab::make('Without Classes')
                ->icon(Heroicon::OutlinedInbox)
                ->modifyQueryUsing(fn(Builder $query) => $query->doesntHave('classRooms'))
                ->badge($this->getModel()::doesntHave('classRooms')->count())
                ->badgeColor('warning'),
        ];
    }
}
