<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Dashboard;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\MaxWidth;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Leandrocfe\FilamentApexCharts\FilamentApexChartsPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('admin')
            ->path('/admin')
            ->colors([
                'primary' => [
                    50  => '232, 240, 251',
                    100 => '205, 223, 245',
                    200 => '167, 199, 236',
                    300 => '130, 175, 227',
                    400 => '100, 152, 219',
                    500 => '66, 113, 181',
                    600 => '59, 102, 164',
                    700 => '50, 87, 141',
                    800 => '42, 72, 116',
                    900 => '33, 57, 93',
                    950 => '24, 40, 68',
                ],
            ])
            ->login(Login::class)
            ->darkMode(false)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->discoverLivewireComponents(in: app_path('Http/Livewire'), for: 'App\\Http\\Livewire')
            ->pages([
                Dashboard::class,
            ])
            ->homeUrl('/')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
//                Widgets\AccountWidget::class,
//                Widgets\FilamentInfoWidget::class,
            ])
            ->maxContentWidth(MaxWidth::Full)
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
            ->navigationItems([
                NavigationItem::make('Dashboard')
                    ->url('/')
                    ->icon('heroicon-o-home')
                    ->isActiveWhen(fn(): bool => request()->routeIs('dashboard'))
                    ->sort(0),
                NavigationItem::make('Create')
                    ->url('/admin/stocks/create')
                    ->visible(fn(): bool => auth()->user() and auth()->user()->can('create_stock'))
                    ->group('Stocks')
                    ->icon('heroicon-o-plus-circle')
                    ->isActiveWhen(fn(): bool => request()->routeIs('create'))
                    ->sort(0),
//                NavigationItem::make('Create')
//                    ->url('admin/dashboard')
//                    ->group('Dashboard')
//                    ->sort(0),
            ])
            ->navigationGroups([
                //  'Stocks',
                //                'Quotes',
                //                'Manifest',
                //                'Fliq Jobs',
                //                'Finance',
                //                'Payments',
                //                'Master',

                NavigationGroup::make()
                    ->label('Dashboard'),

                NavigationGroup::make()
                    ->label('Stocks'),

                NavigationGroup::make()
                    ->label('Quotes'),

                NavigationGroup::make()
                    ->label('Manifest'),

                NavigationGroup::make()
                    ->label('Fliq Jobs'),

                NavigationGroup::make()
                    ->label('Finance'),

                NavigationGroup::make()
                    ->label('Payments'),

                NavigationGroup::make()
                    ->label('Master'),
            ])
            ->plugins([
                FilamentShieldPlugin::make()
                    ->gridColumns([
                        'default' => 1,
                        'sm' => 2,
                        'lg' => 3
                    ])
                    ->sectionColumnSpan(1)
                    ->checkboxListColumns([
                        'default' => 1,
                        'sm' => 2,
                        'lg' => 4,
                    ])
                    ->resourceCheckboxListColumns([
                        'default' => 1,
                        'sm' => 2,
                    ]),
                FilamentApexChartsPlugin::make()
            ])
            ->topNavigation()
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
