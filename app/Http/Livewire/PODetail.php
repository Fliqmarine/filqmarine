<?php

namespace App\Http\Livewire;

use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;
use LivewireUI\Slideover\SlideoverComponent;

class PODetail extends SlideoverComponent
{
    public $stock_id;
    public static function slideoverWidth(): string
    {
        return 'w-11/12';
    }

    public function mount($stock_id)
    {
        $this->stock_id = $stock_id;
    }


    public function render()
    {
        return view('livewire.p-o-detail');
    }
}
