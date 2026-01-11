<?php

namespace App\Filament\School\Resources\AcademicYearResource\Pages;

use App\Filament\School\Resources\AcademicYearResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListAcademicYears extends ListRecords
{
    protected static string $resource = AcademicYearResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Years')
                ->icon(Heroicon::OutlinedCalendar)
                ->badge($this->getModel()::count()),

            'current' => Tab::make('Current')
                ->icon(Heroicon::OutlinedStar)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('is_current', true))
                ->badge($this->getModel()::where('is_current', true)->count())
                ->badgeColor('success'),

            'upcoming' => Tab::make('Upcoming')
                ->icon(Heroicon::OutlinedArrowRight)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('start_date', '>', now()))
                ->badge($this->getModel()::where('start_date', '>', now())->count())
                ->badgeColor('info'),

            'past' => Tab::make('Past')
                ->icon(Heroicon::OutlinedClock)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('end_date', '<', now()))
                ->badge($this->getModel()::where('end_date', '<', now())->count())
                ->badgeColor('gray'),
        ];
    }
}
