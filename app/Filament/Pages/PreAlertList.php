<?php

namespace App\Filament\Pages;

use BezhanSalleh\FilamentShield\Traits\HasFilamentShield;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\View;
use Filament\Pages\Page;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;

class PreAlertList extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

//    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function getNavigationIcon(): ?string
    {
        return false;
    }

    protected static string $view = 'filament.pages.pre-alert-list';

    protected static ?string $navigationLabel = 'Pre Alert';

    protected static ?string $title = 'Pre Alerts';

    protected static ?string $navigationGroup = 'Fliq Jobs';

    protected static bool $shouldRegisterNavigation = false;

    protected function getFormSchema(): array
    {
        return [
            Tabs::make('Pre Alerts')->schema([
                Tabs\Tab::make('All Stages')->schema([
                    View::make('forms.pre-alert-table')
                ]),
                Tabs\Tab::make('Stage 1')->schema([
                    View::make('forms.pre-alert-stage1')
                ])->visible(auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager')),
                Tabs\Tab::make('Stage 2')->schema([
                    View::make('forms.pre-alert-stage2')
                ])->visible(auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager')),
                Tabs\Tab::make('Stage 3')->schema([
                    View::make('forms.pre-alert-stage3')
                ])->visible(auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager')),
                Tabs\Tab::make('Stage 4')->schema([
                    View::make('forms.pre-alert-stage4')
                ])->visible(auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager')),
            ])
        ];
    }

}
