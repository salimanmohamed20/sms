<?php

namespace App\Filament\Teacher\Resources\AttendanceResource\Pages;

use App\Filament\Teacher\Resources\AttendanceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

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
        $teacher = Auth::user()->teacher;
        $classRoomIds = $teacher?->subjectTeachers()->pluck('class_room_id')->unique() ?? collect();

        return [
            'all' => Tab::make('All Records')
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->badge($this->getModel()::whereIn('class_room_id', $classRoomIds)->count()),

            'today' => Tab::make('Today')
                ->icon(Heroicon::OutlinedCalendar)
                ->modifyQueryUsing(fn(Builder $query) => $query->whereDate('date', today()))
                ->badge($this->getModel()::whereIn('class_room_id', $classRoomIds)->whereDate('date', today())->count())
                ->badgeColor('success'),

            'this_week' => Tab::make('This Week')
                ->icon(Heroicon::OutlinedCalendarDays)
                ->modifyQueryUsing(fn(Builder $query) => $query->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]))
                ->badge($this->getModel()::whereIn('class_room_id', $classRoomIds)->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()])->count())
                ->badgeColor('info'),

            'this_month' => Tab::make('This Month')
                ->icon(Heroicon::OutlinedCalendar)
                ->modifyQueryUsing(fn(Builder $query) => $query->whereMonth('date', now()->month)->whereYear('date', now()->year))
                ->badge($this->getModel()::whereIn('class_room_id', $classRoomIds)->whereMonth('date', now()->month)->whereYear('date', now()->year)->count())
                ->badgeColor('warning'),
        ];
    }
}
