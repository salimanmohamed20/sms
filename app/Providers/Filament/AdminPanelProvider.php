<?php

namespace App\Providers\Filament;

use App\Models\Tenant;
use Filament\Enums\GlobalSearchPosition;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationBuilder;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->spa()
            ->globalSearch(position:GlobalSearchPosition::Sidebar)
            ->brandName('School Management - Super Admin')

            ->colors([
                'primary' => Color::Indigo,
            ])
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\Filament\Admin\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\Filament\Admin\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\Filament\Admin\Widgets')
            ->widgets([
                \App\Filament\Admin\Widgets\CurrentUserWidget::class,
                \App\Filament\Admin\Widgets\SchoolsOverviewChart::class,
                \App\Filament\Admin\Widgets\UsersPerRoleChart::class,
                \App\Filament\Admin\Widgets\LatestSchoolsTable::class,
            ])
            ->navigation(function (NavigationBuilder $builder): NavigationBuilder {
                return $builder
                    ->items([
                        NavigationItem::make('Dashboard')
                            ->icon(Heroicon::OutlinedHome)
                            ->isActiveWhen(fn(): bool => request()->routeIs('filament.admin.pages.dashboard'))
                            ->url(fn(): string => Dashboard::getUrl()),
                    ])
                    ->groups([
                        NavigationGroup::make('System Management')
                            ->items([
                                NavigationItem::make('Schools')
                                    ->icon(Heroicon::OutlinedBuildingOffice2)
                                    ->isActiveWhen(fn(): bool => request()->routeIs('filament.admin.resources.tenants.*'))
                                    ->url(fn(): string => route('filament.admin.resources.tenants.index')),
                                NavigationItem::make('Users')
                                    ->icon(Heroicon::OutlinedUsers)
                                    ->isActiveWhen(fn(): bool => request()->routeIs('filament.admin.resources.users.*'))
                                    ->url(fn(): string => route('filament.admin.resources.users.index')),
                            ]),
                        NavigationGroup::make('School Panels')
                            ->items(static::getSchoolNavigationItems())
                            ->collapsible(),
                    ]);
            })
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }

    protected static function getSchoolNavigationItems(): array
    {
        $items = [];

        try {
            $tenants = Tenant::where('status', 'active')->orderBy('name')->get();

            foreach ($tenants as $tenant) {
                $items[] = NavigationItem::make($tenant->name)
                    ->url('/school?tenant=' . $tenant->id)
                    ->openUrlInNewTab()
                    ->badge($tenant->subscription_plan, match ($tenant->subscription_plan) {
                        'premium' => 'success',
                        'standard' => 'warning',
                        default => 'gray',
                    });
            }
        } catch (\Exception $e) {
            // Table might not exist during migrations
        }

        if (empty($items)) {
            $items[] = NavigationItem::make('No schools found')
                ->url('#');
        }

        return $items;
    }
}
