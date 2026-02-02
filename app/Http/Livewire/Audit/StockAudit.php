<?php

namespace App\Http\Livewire\Audit;

use Livewire\Component;
use LivewireUI\Slideover\SlideoverComponent;

class StockAudit extends SlideoverComponent
{
    public $stock_id;

    public function mount($stock_id)
    {
        $this->stock_id = $stock_id;
    }

    public function render()
    {
        return view('livewire.audit.stock-audit');
    }
}
