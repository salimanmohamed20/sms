<?php

namespace App\Filament\School\Resources\SubjectTeacherResource\Pages;

use App\Filament\School\Resources\SubjectTeacherResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListSubjectTeachers extends ListRecords
{
    protected static string $resource = SubjectTeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Assignments')
                ->icon(Heroicon::OutlinedLink)
                ->badge($this->getModel()::count()),

            'recent' => Tab::make('Recent')
                ->icon(Heroicon::OutlinedSparkles)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('created_at', '>=', now()->subMonth()))
                ->badge($this->getModel()::where('created_at', '>=', now()->subMonth())->count())
                ->badgeColor('success'),
        ];
    }
}
