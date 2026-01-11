<?php

namespace App\Filament\Parent\Resources\AttendanceResource\Pages;

use App\Filament\Parent\Resources\AttendanceResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ListAttendances extends ListRecords
{
    protected static string $resource = AttendanceResource::class;

    public function getTabs(): array
    {
        $guardian = Auth::user()->guardian;
        $studentIds = $guardian?->students()->pluck('students.id') ?? collect();

        $baseQuery = fn() => $this->getModel()::whereHas('students', fn($q) => $q->whereIn('students.id', $studentIds));

        return [
            'all' => Tab::make('All Records')
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->badge($baseQuery()->count()),

            'this_week' => Tab::make('This Week')
                ->icon(Heroicon::OutlinedCalendarDays)
                ->modifyQueryUsing(fn(Builder $query) => $query->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]))
                ->badge($baseQuery()->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()])->count())
                ->badgeColor('info'),

            'this_month' => Tab::make('This Month')
                ->icon(Heroicon::OutlinedCalendar)
                ->modifyQueryUsing(fn(Builder $query) => $query->whereMonth('date', now()->month)->whereYear('date', now()->year))
                ->badge($baseQuery()->whereMonth('date', now()->month)->whereYear('date', now()->year)->count())
                ->badgeColor('warning'),
        ];
    }
}
