<?php

namespace App\Filament\School\Resources\AttendanceResource\Pages;

use App\Filament\School\Resources\AttendanceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListAttendances extends ListRecords
{
    protected static string $resource = AttendanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Records')
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->badge($this->getModel()::count()),

            'today' => Tab::make('Today')
                ->icon(Heroicon::OutlinedCalendar)
                ->modifyQueryUsing(fn(Builder $query) => $query->whereDate('date', today()))
                ->badge($this->getModel()::whereDate('date', today())->count())
                ->badgeColor('success'),

            'this_week' => Tab::make('This Week')
                ->icon(Heroicon::OutlinedCalendarDays)
                ->modifyQueryUsing(fn(Builder $query) => $query->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]))
                ->badge($this->getModel()::whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()])->count())
                ->badgeColor('info'),

            'this_month' => Tab::make('This Month')
                ->icon(Heroicon::OutlinedCalendar)
                ->modifyQueryUsing(fn(Builder $query) => $query->whereMonth('date', now()->month)->whereYear('date', now()->year))
                ->badge($this->getModel()::whereMonth('date', now()->month)->whereYear('date', now()->year)->count())
                ->badgeColor('warning'),
        ];
    }
}
