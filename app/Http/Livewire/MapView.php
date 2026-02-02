<?php

namespace App\Http\Livewire;

use Livewire\Component;

class MapView extends Component
{
    public $mapPick;
    public function render()
    {
        return view('livewire.map-view');
    }

    public function mount($mapPick)
    {
        $this->mapPick = $mapPick;
    }
}
