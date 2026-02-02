<?php

namespace App\Http\Livewire\Client;


use LivewireUI\Slideover\SlideoverComponent;

class ManifestDetail extends SlideoverComponent
{
    public $manifest_id, $vessel_id;


    public function mount($manifest_id)
    {
        $this->manifest_id = $manifest_id;
    }
    public function render()
    {
        return view('livewire.client.manifest-detail');
    }
}
