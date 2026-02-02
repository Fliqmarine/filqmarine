<?php

namespace App\Http\Livewire\Client;

use Livewire\Component;
use LivewireUI\Slideover\SlideoverComponent;

class Holiday extends SlideoverComponent
{
    public function render()
    {
        return view('livewire.client.holiday');
    }
}
