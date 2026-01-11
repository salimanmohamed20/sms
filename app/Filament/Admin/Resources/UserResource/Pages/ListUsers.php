<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Users')
                ->icon(Heroicon::OutlinedUsers)
                ->badge(User::count()),

            'super_admins' => Tab::make('Super Admins')
                ->icon(Heroicon::OutlinedShieldCheck)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('role', User::ROLE_SUPER_ADMIN))
                ->badge(User::where('role', User::ROLE_SUPER_ADMIN)->count())
                ->badgeColor('danger'),

            'school_admins' => Tab::make('School Admins')
                ->icon(Heroicon::OutlinedBuildingOffice)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('role', User::ROLE_SCHOOL_ADMIN))
                ->badge(User::where('role', User::ROLE_SCHOOL_ADMIN)->count())
                ->badgeColor('success'),

            'teachers' => Tab::make('Teachers')
                ->icon(Heroicon::OutlinedUserGroup)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('role', User::ROLE_TEACHER))
                ->badge(User::where('role', User::ROLE_TEACHER)->count())
                ->badgeColor('info'),

            'parents' => Tab::make('Parents')
                ->icon(Heroicon::OutlinedUserCircle)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('role', User::ROLE_PARENT))
                ->badge(User::where('role', User::ROLE_PARENT)->count())
                ->badgeColor('warning'),

            'accountants' => Tab::make('Accountants')
                ->icon(Heroicon::OutlinedCalculator)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('role', User::ROLE_ACCOUNTANT))
                ->badge(User::where('role', User::ROLE_ACCOUNTANT)->count())
                ->badgeColor('gray'),

            'active' => Tab::make('Active')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'active'))
                ->badge(User::where('status', 'active')->count())
                ->badgeColor('success'),

            'inactive' => Tab::make('Inactive')
                ->icon(Heroicon::OutlinedXCircle)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'inactive'))
                ->badge(User::where('status', 'inactive')->count())
                ->badgeColor('danger'),
        ];
    }
}
