<?php

namespace App\Http\Livewire\Client;

use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\View;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Livewire\Component;

class Index extends Component implements HasForms
{
    use InteractsWithForms;

    protected function getFormSchema(): array
    {
        return [
            Tabs::make('Pre Alerts')->schema([
                Tabs\Tab::make('SHIPMENT IN PROCESS')->schema([
                    View::make('forms.stage-manifest')
                ]),
                Tabs\Tab::make('RECENTLY DELIVERED')->schema([
                    View::make('forms.stage-prealert')
                ]),
            ])
        ];
    }

    public function render()
    {
        return view('livewire.client.index');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
