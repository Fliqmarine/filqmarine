<?php

namespace App\Http\Livewire;

use Livewire\Component;
use LivewireUI\Slideover\Slideover;
use LivewireUI\Slideover\SlideoverComponent;

class ManifestDetail extends SlideoverComponent
{
    public $manifest_id, $vessel_id;


    public function mount($manifest_id, $vessel_id = null)
    {
        $this->manifest_id = $manifest_id;
        $this->vessel_id = $vessel_id;
    }

    public function render()
    {
        return view('livewire.manifest-detail');
    }
}
