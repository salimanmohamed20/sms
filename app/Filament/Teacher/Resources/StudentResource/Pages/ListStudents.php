<?php

namespace App\Filament\Teacher\Resources\StudentResource\Pages;

use App\Filament\Teacher\Resources\StudentResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ListStudents extends ListRecords
{
    protected static string $resource = StudentResource::class;

    public function getTabs(): array
    {
        $teacher = Auth::user()->teacher;

        return [
            'all' => Tab::make('All Students')
                ->icon(Heroicon::OutlinedUsers)
                ->badge($teacher ? $this->getModel()::where('teacher_id', $teacher->id)->count() : 0),

            'active' => Tab::make('Active')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'active'))
                ->badge($teacher ? $this->getModel()::where('teacher_id', $teacher->id)->where('status', 'active')->count() : 0)
                ->badgeColor('success'),

            'male' => Tab::make('Male')
                ->icon(Heroicon::OutlinedUser)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('gender', 'male'))
                ->badge($teacher ? $this->getModel()::where('teacher_id', $teacher->id)->where('gender', 'male')->count() : 0)
                ->badgeColor('info'),

            'female' => Tab::make('Female')
                ->icon(Heroicon::OutlinedUser)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('gender', 'female'))
                ->badge($teacher ? $this->getModel()::where('teacher_id', $teacher->id)->where('gender', 'female')->count() : 0)
                ->badgeColor('pink'),
        ];
    }
}
