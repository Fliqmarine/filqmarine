<?php

namespace App\Http\Livewire\Vessel;

use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Http\Request;
use Livewire\Component;

class VesselView extends Component implements HasTable
{
    use InteractsWithTable;

    public function mount($vessel_id)
    {
        dd($vessel_id);
    }

    public function render()
    {
        return view('livewire.vessel.vessel-view');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
    }
}
