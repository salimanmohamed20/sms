<?php

namespace App\Filament\School\Pages;

use App\Models\Tenant;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class SwitchTenant extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;

    protected string $view = 'filament.school.pages.switch-tenant';

    protected static ?string $navigationLabel = 'Switch School';

    protected static ?string $title = 'Switch School';

    protected static ?int $navigationSort = 100;

    public ?string $tenant_id = null;

    public static function canAccess(): bool
    {
        return Auth::user()?->isSuperAdmin() ?? false;
    }

    public function mount(): void
    {
        $this->tenant_id = Session::get('impersonated_tenant_id');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('tenant_id')
                    ->label('Select School')
                    ->options(Tenant::where('status', 'active')->pluck('name', 'id'))
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state) {
                        if ($state) {
                            Session::put('impersonated_tenant_id', $state);
                            $this->redirect(route('filament.school.pages.dashboard'));
                        }
                    }),
            ]);
    }

    public function getCurrentTenant(): ?Tenant
    {
        if ($this->tenant_id) {
            return Tenant::find($this->tenant_id);
        }
        return null;
    }
}
