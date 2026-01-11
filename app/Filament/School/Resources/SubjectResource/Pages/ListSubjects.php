<?php

namespace App\Filament\School\Resources\SubjectResource\Pages;

use App\Filament\School\Resources\SubjectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListSubjects extends ListRecords
{
    protected static string $resource = SubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Subjects')
                ->icon(Heroicon::OutlinedBookOpen)
                ->badge($this->getModel()::count()),

            'assigned' => Tab::make('Assigned')
                ->icon(Heroicon::OutlinedCheckBadge)
                ->modifyQueryUsing(fn(Builder $query) => $query->has('subjectTeachers'))
                ->badge($this->getModel()::has('subjectTeachers')->count())
                ->badgeColor('success'),

            'unassigned' => Tab::make('Unassigned')
                ->icon(Heroicon::OutlinedExclamationCircle)
                ->modifyQueryUsing(fn(Builder $query) => $query->doesntHave('subjectTeachers'))
                ->badge($this->getModel()::doesntHave('subjectTeachers')->count())
                ->badgeColor('warning'),
        ];
    }
}
