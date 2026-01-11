<?php

namespace App\Filament\School\Resources\UserResource\Pages;

use App\Filament\School\Resources\UserResource;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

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
        $tenantId = Auth::user()->tenant_id;

        return [
            'all' => Tab::make('All Users')
                ->icon(Heroicon::OutlinedUsers)
                ->badge(User::where('tenant_id', $tenantId)->where('role', '!=', User::ROLE_SUPER_ADMIN)->count()),

            'school_admin' => Tab::make('School Admins')
                ->icon(Heroicon::OutlinedShieldCheck)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('role', User::ROLE_SCHOOL_ADMIN))
                ->badge(User::where('tenant_id', $tenantId)->where('role', User::ROLE_SCHOOL_ADMIN)->count())
                ->badgeColor('success'),

            'teachers' => Tab::make('Teachers')
                ->icon(Heroicon::OutlinedUserGroup)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('role', User::ROLE_TEACHER))
                ->badge(User::where('tenant_id', $tenantId)->where('role', User::ROLE_TEACHER)->count())
                ->badgeColor('info'),

            'parents' => Tab::make('Parents')
                ->icon(Heroicon::OutlinedUserCircle)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('role', User::ROLE_PARENT))
                ->badge(User::where('tenant_id', $tenantId)->where('role', User::ROLE_PARENT)->count())
                ->badgeColor('warning'),

            'accountants' => Tab::make('Accountants')
                ->icon(Heroicon::OutlinedCalculator)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('role', User::ROLE_ACCOUNTANT))
                ->badge(User::where('tenant_id', $tenantId)->where('role', User::ROLE_ACCOUNTANT)->count())
                ->badgeColor('gray'),

            'active' => Tab::make('Active')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'active'))
                ->badge(User::where('tenant_id', $tenantId)->where('status', 'active')->where('role', '!=', User::ROLE_SUPER_ADMIN)->count())
                ->badgeColor('success'),

            'inactive' => Tab::make('Inactive')
                ->icon(Heroicon::OutlinedXCircle)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'inactive'))
                ->badge(User::where('tenant_id', $tenantId)->where('status', 'inactive')->where('role', '!=', User::ROLE_SUPER_ADMIN)->count())
                ->badgeColor('danger'),
        ];
    }
}
