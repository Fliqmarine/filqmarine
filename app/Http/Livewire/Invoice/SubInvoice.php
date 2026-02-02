<?php

namespace App\Http\Livewire\Invoice;

use App\Models\Invoice;
use App\Models\MainInvoice;
use App\Models\SubInvoiceDetail;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class SubInvoice extends Component implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public \App\Models\SubInvoice $sub_invoice;

    public $price_charges, $recipient, $payment_terms, $invoice_date, $due_date, $customer_ref_no, $notes, $invoice_currency, $shipment_no, $chargeable_weight, $main_invoice_id;

    public $sub_invoice_total, $total_amount = [];

    protected $listeners = ['subInvRefresh' => '$refresh'];

    public function mount($subInvoiceId)
    {
        $this->sub_invoice = \App\Models\SubInvoice::find($subInvoiceId);
        $this->sub_invoice->setRelation('price_charges', $this->sub_invoice->subInvoiceDetails);
        $this->form->fill($this->sub_invoice->toArray());

    }

    protected function getFormModel(): Model|string|null
    {
        return \App\Models\SubInvoice::class;
    }

    protected function getFormSchema(): array
    {
        return [
            Fieldset::make('sub_invoice_details')->label('Sub Invoice Details')->schema([

                Group::make()->schema([
                    TextInput::make('shipment_no')->columnSpan(2),
                    ])->columns(2)->columnSpan(2),
                Group::make()->schema([
                    TextInput::make('invoice_currency')->columnSpan(2),
                ])->columns(2)->columnSpan(2),
                Group::make()->schema([
                    TextInput::make('chargeable_weight')->columnSpan(2),
                ])->columns(2)->columnSpan(2),

            ])->columns(12)->columnSpan(12),
            TableRepeater::make('price_charges')->label('')
                ->relationship('subInvoiceDetails')
                ->schema([
                    Hidden::make('main_invoice_id'),
                    TextInput::make('description')->label('Description'),
                    TextInput::make('unit_price')->label('Unit Price')
                            ->reactive()
                            ->afterStateUpdated(function (Callable $get,Callable $set){
                                    $unit_price = $get('unit_price');
                                    $quantity = $get('quantity');
                                    if($unit_price && $quantity) {
                                        $total_price = $quantity * $unit_price;
                                        $set('total_price',$total_price);
                                        $set('total_amount',$total_price);
                                    }
                            }),
                    TextInput::make('currency')->label('Currency'),
                    TextInput::make('quantity')->label('Qty')
                        ->reactive()
                        ->afterStateUpdated(function (Callable $get,Callable $set){
                            $unit_price = $get('unit_price');
                            $quantity = $get('quantity');
                            if($unit_price && $quantity) {
                                $total_price = $quantity * $unit_price;
                                $set('total_price',$total_price);
                                $set('total_amount',$total_price);
                            }
                        }),
                    TextInput::make('total_price')->label('Total Price'),
                    TextInput::make('gst')->label('GST'),
                    TextInput::make('total_amount')->label('Gross Value'),
                ])->columnSpan(12),


            Group::make()->schema([
                Group::make()->columnSpan(10),
                Placeholder::make('sub_invoice_total')->label('Subinvoice Total')
                    ->content(function ($get) {
                        return collect($get('price_charges'))
                                ->pluck('total_amount')
                                ->sum();
                    })
                    ->inlineLabel()->disabled()->columnSpan(2),
            ])->columnSpan(12)->columns(12)
        ];
    }

    public function render()
    {
        return view('livewire.invoice.sub-invoice');
    }

    public function submit()
    {

        try {
            DB::beginTransaction();

                $data = $this->form->getState();
                $this->sub_invoice->update($data);
                $subInvoice = $this->sub_invoice->find($this->sub_invoice->id);
                $mainInvoice = $subInvoice->main_invoice_id;
                SubInvoiceDetail::whereSubInvoiceId($subInvoice->id)->delete();
                $this->form->model($subInvoice)->saveRelationships();
                SubInvoiceDetail::whereSubInvoiceId($subInvoice->id)->update(['main_invoice_id' => $subInvoice->main_invoice_id]);
                $subInvoiceDetailTotal = SubInvoiceDetail::whereSubInvoiceId($subInvoice->id)->sum('total_amount');
                $this->sub_invoice->whereId($this->sub_invoice->id)->update(['invoice_amount'=>$subInvoiceDetailTotal]);
                $subInvoiceTotal = \App\Models\SubInvoice::whereMainInvoiceId($mainInvoice)->sum('invoice_amount');
                $main_invoice = \App\Models\MainInvoice::whereId($mainInvoice)->first();
                $invoiceId = $main_invoice->invoice_id;
                $main_invoice->update(['invoice_amount' => $subInvoiceTotal]);
                $mainInvoiceTotal = \App\Models\MainInvoice::whereInvoiceId($invoiceId)->sum('invoice_amount');
                Invoice::find($invoiceId)->update(['amount' => $mainInvoiceTotal]);


                $this->storeSubInvoicePdf($this->sub_invoice->id);
                $this->storeMainInvoicePdf($mainInvoice);

            DB::commit();

            $this->dispatch('subInvRefresh');
            $this->dispatch('mainInvRefresh');
            $this->dispatch('preAlertRefresh');

            Notification::make()
                ->title('Sub Invoice Updated Successfully')
                ->success()
                ->send();
        } catch (\Exception $exception) {
            Log::emergency("Exception while updating Sub Invoice " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage())
                ->warning()
                ->send();
        }
    }

    function storeSubInvoicePdf($id)
    {
        $sub_invoice = \App\Models\SubInvoice::find($id);
        $main_invoice = MainInvoice::find($sub_invoice->main_invoice_id);
        $data = [
            'page_title' => 'Sub Invoice ' . $main_invoice->invoice_no,
            'main_invoice' => $main_invoice,
            'sub_invoice' => $sub_invoice,
        ];
        $fileName = $main_invoice->invoice_no.'-'.time().'.pdf';
        $path = public_path('uploads/sub_invoice');

        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.sub-invoice.pdf-footer');
        $header = view('pages.sub-invoice.pdf-header');
        $pdf->loadView('pages.sub-invoice.sub-invoice',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->save($path . $fileName);



        $sub_invoice->addMedia($path . $fileName)->toMediaCollection('subInvoice');
    }

    function storeMainInvoicePdf($id)
    {
        $main_invoice = \App\Models\MainInvoice::find($id);
        $data = [
            'page_title' => 'Main Invoice ' . $main_invoice->invoice_no,
            'main_invoice' => $main_invoice
        ];
        $fileName = $main_invoice->invoice_no.'-'.time().'.pdf';
        $path = public_path('uploads/main_invoice');


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.invoice.pdf-footer');
        $header = view('pages.invoice.pdf-header');
        $pdf->loadView('pages.invoice.invoice',$data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->save($path . $fileName);



        $main_invoice->addMedia($path . $fileName)->toMediaCollection('mainInvoice');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
