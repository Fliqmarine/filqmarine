<?php

namespace App\Filament\Pages;

use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\View;
use Filament\Pages\Page;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;

class TransitList extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.transit-list';

    protected static bool $shouldRegisterNavigation = false;

    protected function getFormSchema(): array
    {
        return [
            Tabs::make('Pre Alerts')->schema([
                Tabs\Tab::make('All Stages')->schema([
                    View::make('forms.pre-alert-allstage')
                ]),
                Tabs\Tab::make('Stage 1')->schema([
                    View::make('forms.transit-stage1')
                ]),
                Tabs\Tab::make('Stage 2')->schema([
                    View::make('forms.transit-stage2')
                ]),
            ])
        ];
    }
}
