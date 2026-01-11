<?php

namespace App\Filament\Parent\Resources\ChildResource\Pages;

use App\Filament\Parent\Resources\ChildResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ListChildren extends ListRecords
{
    protected static string $resource = ChildResource::class;

    public function getTabs(): array
    {
        $guardian = Auth::user()->guardian;
        $studentIds = $guardian?->students()->pluck('students.id') ?? collect();

        return [
            'all' => Tab::make('All Children')
                ->icon(Heroicon::OutlinedUsers)
                ->badge($studentIds->count()),

            'active' => Tab::make('Active')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'active'))
                ->badge($guardian ? $guardian->students()->where('status', 'active')->count() : 0)
                ->badgeColor('success'),
        ];
    }
}
