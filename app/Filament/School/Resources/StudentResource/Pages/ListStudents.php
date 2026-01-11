<?php

namespace App\Filament\School\Resources\StudentResource\Pages;

use App\Filament\School\Resources\StudentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListStudents extends ListRecords
{
    protected static string $resource = StudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Students')
                ->icon(Heroicon::OutlinedUsers)
                ->badge($this->getModel()::count()),

            'active' => Tab::make('Active')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'active'))
                ->badge($this->getModel()::where('status', 'active')->count())
                ->badgeColor('success'),

            'inactive' => Tab::make('Inactive')
                ->icon(Heroicon::OutlinedXCircle)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'inactive'))
                ->badge($this->getModel()::where('status', 'inactive')->count())
                ->badgeColor('gray'),

            'graduated' => Tab::make('Graduated')
                ->icon(Heroicon::OutlinedAcademicCap)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'graduated'))
                ->badge($this->getModel()::where('status', 'graduated')->count())
                ->badgeColor('info'),

            'transferred' => Tab::make('Transferred')
                ->icon(Heroicon::OutlinedArrowRightOnRectangle)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'transferred'))
                ->badge($this->getModel()::where('status', 'transferred')->count())
                ->badgeColor('warning'),
        ];
    }
}
