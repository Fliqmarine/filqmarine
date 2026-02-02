<?php

namespace App\Http\Livewire\Client;

//use Livewire\Component;
//use LivewireUI\Modal\ModalComponent;
use LivewireUI\Slideover\SlideoverComponent;

class StockDetail extends SlideoverComponent
{
    public $stock_id;

    public function mount($stock_id)
    {
        $this->stock_id = $stock_id;
    }

    public function render()
    {
        return view('livewire.client.stock-detail');
    }
}
