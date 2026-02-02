<?php

namespace App\Http\Livewire\Stock;

use App\Models\Stock;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class FollowUpMail extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public Stock $stock;

    public $reminder_type, $stock_id;

    public function mount($stockId)
    {
        $this->stock = Stock::find($stockId);

        $this->form->fill([
            'stock_id' => $this->stock->id,
            'reminder_type' => '1'
        ]);
    }

    public static function modalMaxWidth(): string
    {
        return '2xl';
    }

    public function render()
    {
        return view('livewire.stock.follow-up-mail');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
               Radio::make('reminder_type')->label('')->reactive()
                   ->options([
                        1 => 'Send Stock confirmation email',
                        2 => 'Send followup email for pending stock',
//                        3 => 'Send email for supplier documents',
//                        4 => 'Send documents via email',
                   ]),
               Hidden::make('stock_id')->reactive()->label('Stock ID')->required(),

            ]);
    }

    public function submit()
    {
        $data = $this->form->getState();
        $this->dispatch('openModal', component: 'stock.send-follow-up-mail', arguments: ["stockId" => $data['stock_id'], "reminder_type" => $data['reminder_type']]);
    }
}
