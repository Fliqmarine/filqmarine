<?php

namespace App\Http\Livewire\GeStock;

use App\Models\GeStock;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class FollowUpMail extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public function render()
    {
        return view('livewire.ge-stock.follow-up-mail');
    }

    public GeStock $ge_stock;

    public $reminder_type, $ge_stock_id;

    public function mount($geStockId)
    {
        $this->ge_stock = GeStock::find($geStockId);

        $this->form->fill([
            'ge_stock_id' => $this->ge_stock->id,
            'reminder_type' => '1'
        ]);
    }

    public static function modalMaxWidth(): string
    {
        return '2xl';
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Radio::make('reminder_type')->label('')->reactive()
                    ->options([
                        1 => 'Send Stock confirmation email',
                        2 => 'Send followup email for pending stock',
                    ]),
                Hidden::make('ge_stock_id')->reactive()->label('GE Stock ID')->required(),

            ]);
    }

    public function submit()
    {
        $data = $this->form->getState();
        $this->dispatch('openModal', component: 'ge-stock.send-follow-up-mail', arguments: ["geStockId" => $data['ge_stock_id'], "reminder_type" => $data['reminder_type']]);
    }
}
