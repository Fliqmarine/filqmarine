<?php

namespace App\Filament\Widgets\Client;

use App\Helpers\Helper;
use App\Models\ContactVessel;
use Filament\Widgets\Widget;

class VesselStock extends Widget
{
    public $vessels;

    protected static string $view = 'filament.widgets.client.vessel-stock';

    public function mount()
    {
        $client_id = auth()->id();
        $this->vessels = ContactVessel::whereContactListId(Helper::contactListId(auth()->id()))->get();

    }
}
