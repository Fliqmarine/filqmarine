<?php

namespace App\Http\Livewire\Invoice;

use App\Enums\PaymentStatus;
use App\Filament\Pages\SaleInvoice;
use App\Filament\Resources\InvoiceResource;
use App\Models\ContactVessel;
use App\Models\Currency;
use App\Models\Invoice;
use App\Models\MainInvoice;
use App\Models\PreAlert;
use App\Models\PreAlertVendor;
use App\Models\SubInvoice;
use App\Models\SubInvoiceDetail;
use App\Models\SubInvoiceVendor;
use App\Models\TariffMaster;
use Carbon\Carbon;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\View;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\App;
use LivewireUI\Modal\ModalComponent;

class GenerateInvoice extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public Invoice $invoice;

    public $temp_inv_no, $main_invoice, $main_invoice_id, $vesselNames, $sub_invoice_detail = [], $price_charges = [];

    public  $manifest_vessels = [], $manifest_vessel = [],
        $recipient, $payment_terms, $invoice_date, $due_date, $customer_ref_no, $notes, $invoice_currency,
        $manifest_vessel_count, $job_completion_date, $vendor_total_cost;

    public $vendor_detail = [], $vendor_status, $vendor_invoice_details = [];

    public $preAlert, $packages, $total_weight, $total_cos, $vendor_id, $vendor_name, $vendor_invoice, $vendor_purchase_amount, $vendor_currency, $vendor_total_amount, $vendor_final_amount;


    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function mount($main_invoice_id)
    {
        $this->main_invoice_id = $main_invoice_id;
//        $this->invoice = Invoice::whereTempInvoiceNo($this->temp_inv_no)->first();
        $this->main_invoice = MainInvoice::find($main_invoice_id);
//        $vesselIds = \App\Models\SubInvoice::whereMainInvoiceId($main_invoice_id)->pluck('vessel_id')->toArray();
//        $vesselIds = collect($vesselIds)->flatten()->toArray();
//        $vesselName = \App\Models\ContactVessel::whereIn('id',$vesselIds)->pluck('vessel_name')->toArray();
//        $this->vesselNames = implode(',',$vesselName);
        $this->main_invoice->setRelation('sub_invoice_detail', $this->main_invoice->subInvoices);
        $this->manifest_vessel_count = \App\Models\SubInvoice::whereMainInvoiceId($main_invoice_id)->count();
//        $this->main_invoice->setRelation('price_charges', $this->main_invoice->subInvoices->subInvoiceDetails);
        $this->recipient = $this->main_invoice->recipient;
        $this->invoice_date = $this->main_invoice->invoice_date;
        $this->due_date = $this->main_invoice->due_date;
        $this->payment_terms = $this->main_invoice->payment_terms;
        $this->invoice_currency = $this->main_invoice->invoice_currency;
        $this->customer_ref_no = $this->main_invoice->customer_ref_no;
        $this->notes = $this->main_invoice->notes;
        $this->vendor_detail = PreAlertVendor::whereTempInvNo($this->main_invoice->invoice_no)->get();

        $this->vendor_total_cost = (float)$this->vendor_detail->sum('final_amount');
        $subInvoiceDetails = \App\Models\SubInvoice::whereMainInvoiceId($main_invoice_id)->get();
        $this->preAlert = PreAlert::whereTempInvNo($this->main_invoice->invoice_no)->first();
        if($this->manifest_vessel_count > 1){
            foreach($subInvoiceDetails as $subInvoiceDetail){
                $subInvoiceDescriptions = SubInvoiceDetail::whereSubInvoiceId($subInvoiceDetail->id)->get();
                $preAlertVendors = SubInvoiceVendor::whereSubInvoiceId($subInvoiceDetail->id)->get();
                $this->price_charges = [];
                $this->vendor_invoice_details = [];
                foreach($preAlertVendors as $preAlertVendor) {

                    $this->vendor_invoice_details[] = [
                        'sub_invoice_vendor_id' => optional($preAlertVendor)->vendor_id,
                        'vendor_id' => optional($preAlertVendor)->vendor_id,
                        'vendor_name' => optional($preAlertVendor->vendor)->name,
                        'vendor_invoice' => optional($preAlertVendor)->vendor_invoice,
                        'vendor_purchase_amount' => optional($preAlertVendor)->vendor_purchase_amount,
                        'vendor_currency' => optional($preAlertVendor)->vendor_currency,
                        'vendor_gst' => optional($preAlertVendor)->vendor_gst,
                        'vendor_total_amount' => optional($preAlertVendor)->vendor_total_amount,
                        'vendor_final_amount' => optional($preAlertVendor)->vendor_final_amount,

                    ];
                }
                foreach ($subInvoiceDescriptions as $subInvoiceDescription){
                    $this->price_charges[] = [
                        'sub_invoice_detail_id' => $subInvoiceDescription->id,
                        'description' => $subInvoiceDescription->description,
                        'additional_description' => $subInvoiceDescription->additional_description,
                        'currency' => $subInvoiceDescription->currency,
                        'unit_price' => $subInvoiceDescription->unit_price,
                        'quantity' => $subInvoiceDescription->quantity,
                        'total_price' => $subInvoiceDescription->total_price,
                        'gst' => $subInvoiceDescription->gst,
                        'total_amount' => $subInvoiceDescription->total_amount,
                    ];
                }
                $this->sub_invoice_detail[] = [
                    'manifest' => $subInvoiceDetail->manifest_id,
                    'sub_invoice_id' => $subInvoiceDetail->id,
                    'main_invoice_id' => $subInvoiceDetail->main_invoice_id,
                    'vessel' => $subInvoiceDetail->vessel_id,
                    'temp_invoice_no' => $subInvoiceDetail->sub_invoice_no,
                    'shipment_ref' => $subInvoiceDetail->shipment_no,
                    'client_ref' => $subInvoiceDetail->customer_ref_no,
                    'services' => $subInvoiceDetail->services,
                    'transport_doc_ref' => $subInvoiceDetail->transport_doc_ref,
                    'origin' => $subInvoiceDetail->origin_port,
                    'destination' => $subInvoiceDetail->destination_port,
                    'eta' => $subInvoiceDetail->eta,
                    'etd' => $subInvoiceDetail->etd,
                    'job_completion_date' => $subInvoiceDetail->job_completion_date,
                    'packages'=> optional($subInvoiceDetail)->packages,
                    'total_weight'=> optional($subInvoiceDetail)->total_weight,
                    'total_cost'=> optional($subInvoiceDetail)->total_cost,
                    'total_price'=> optional($subInvoiceDetail)->total_price,
                    'total_profit'=> optional($subInvoiceDetail)->total_profit,
                    'price_charges' => $this->price_charges,
                    'vendor_invoice_details' => $this->vendor_invoice_details,
                ];
            }

        }else{
            $subInvoiceDescriptions = SubInvoiceDetail::whereSubInvoiceId($subInvoiceDetails[0]->id)->get();
            $preAlertVendors = SubInvoiceVendor::whereSubInvoiceId($subInvoiceDetails[0]->id)->get();
            $this->price_charges = [];
            $this->vendor_invoice_details = [];
            foreach($preAlertVendors as $preAlertVendor) {
                $this->vendor_invoice_details[] = [
                    'sub_invoice_vendor_id' => optional($preAlertVendor)->vendor_id,
                    'vendor_id' => optional($preAlertVendor)->vendor_id,
                    'vendor_name' => optional($preAlertVendor->vendor)->name,
                    'vendor_invoice' => optional($preAlertVendor)->vendor_invoice,
                    'vendor_purchase_amount' => optional($preAlertVendor)->vendor_purchase_amount,
                    'vendor_currency' => optional($preAlertVendor)->vendor_currency,
                    'vendor_gst' => optional($preAlertVendor)->vendor_gst,
                    'vendor_total_amount' => optional($preAlertVendor)->vendor_total_amount,
                    'vendor_final_amount' => optional($preAlertVendor)->vendor_final_amount,

                ];
            }
            foreach ($subInvoiceDescriptions as $subInvoiceDescription){
                $this->price_charges[] = [
                    'sub_invoice_detail_id' => $subInvoiceDescription->id,
                    'description' => $subInvoiceDescription->description,
                    'additional_description' => $subInvoiceDescription->additional_description,
                    'currency' => $subInvoiceDescription->currency,
                    'unit_price' => $subInvoiceDescription->unit_price,
                    'quantity' => $subInvoiceDescription->quantity,
                    'total_price' => $subInvoiceDescription->total_price,
                    'gst' => $subInvoiceDescription->gst,
                    'total_amount' => $subInvoiceDescription->total_amount,
                ];
            }
            $this->sub_invoice_detail[] = [
                'manifest' => $subInvoiceDetails[0]->manifest_id,
                'sub_invoice_id' => $subInvoiceDetails[0]->id,
                'main_invoice_id' => $subInvoiceDetails[0]->main_invoice_id,
                'vessel' => $subInvoiceDetails[0]->vessel_id,
                'temp_invoice_no' => $subInvoiceDetails[0]->sub_invoice_no,
                'shipment_ref' => $subInvoiceDetails[0]->shipment_no,
                'client_ref' => $subInvoiceDetails[0]->customer_ref_no,
                'services' => $subInvoiceDetails[0]->services,
                'transport_doc_ref' => $subInvoiceDetails[0]->transport_doc_ref,
                'origin' => $subInvoiceDetails[0]->origin_port,
                'destination' => $subInvoiceDetails[0]->destination_port,
                'eta' => $subInvoiceDetails[0]->eta,
                'etd' => $subInvoiceDetails[0]->etd,
                'packages'=> optional($subInvoiceDetails[0])->packages,
                'total_weight'=> optional($subInvoiceDetails[0])->total_weight,
                'total_cost'=> optional($subInvoiceDetails[0])->total_cost,
                'total_price'=> optional($subInvoiceDetails[0])->total_price,
                'total_profit'=> optional($subInvoiceDetails[0])->total_profit,
                'job_completion_date' => $subInvoiceDetails[0]->job_completion_date,
                'price_charges' => $this->price_charges,
                'vendor_invoice_details' => $this->vendor_invoice_details,
            ];
        }


    }

    protected function getTableQuery(): Builder|Relation
    {
        return \App\Models\SubInvoice::whereMainInvoiceId($this->main_invoice_id);
    }

    protected function getFormSchema(): array
    {
        return [
            Card::make()->schema([
                Fieldset::make('main_invoice_details')->label('Main Invoice Details')
                    ->schema([
                        Group::make()->schema([
                            Textarea::make('recipient')->columnSpan(2)->disabled()
                        ])->columns(2)->columnSpan(2),
                        Group::make()->schema([
                            DatePicker::make('invoice_date')->columnSpan(2)->disabled()
                                ->reactive()
                                ->closeOnDateSelection()
                                ->afterStateUpdated(function (Callable $get, Callable $set){
                                    $invoice_date = $get('invoice_date');
                                    $payment_terms = $get('payment_terms') ?? 0;
                                    $due_date = Carbon::parse($invoice_date)->addDays($payment_terms)   ;
                                    $set('due_date',$due_date);
                                }),
                            DatePicker::make('due_date')->columnSpan(2)->disabled()
                                ->closeOnDateSelection()
                                ->reactive(),
                        ])->columns(2)->columnSpan(2),
                        Group::make()->schema([
                            TextInput::make('payment_terms')->columnSpan(2)
                                ->reactive()->disabled()
                                ->afterStateUpdated(function (Callable $get, Callable $set){
                                    $invoice_date = $get('invoice_date') ?? Carbon::now();
                                    $payment_terms = $get('payment_terms') ?? 0;
                                    $due_date = Carbon::parse($invoice_date)->addDays($payment_terms);
                                    $set('due_date',$due_date);
                                }),
                            Select::make('invoice_currency')->label('Invoice Currency')
                                ->options(Currency::pluck('name','name'))->disabled()
                                ->searchable()->columnSpan(2),
                        ])->columns(2)->columnSpan(2),
                        Group::make()->schema([
                            TextInput::make('customer_ref_no')->label('Client PO Number')->columnSpan(2)->disabled(),
                        ])->columns(2)->columnSpan(2),
                        Group::make()->schema([
                            Textarea::make('notes')->columnSpan(2)->disabled(),
                        ])->columns(2)->columnSpan(2),

                    ])
                    ->columns(12)->columnSpan(12),

                View::make('filament.pages.fetchVendor')
                    ->columns(12)->columnSpan(12),

                Fieldset::make('sub_invoice_details')->label('Sub Invoice Details')
                    ->schema([
                        Repeater::make('sub_invoice_detail')->disableLabel()->schema([
                            Group::make()->schema([
                                Placeholder::make('cost')->label('')
                                    ->content('Total Cost : '.number_format($this->vendor_total_cost,2).' USD')
                                    ->columnSpan(6),
                                Placeholder::make('vendor_status')->label('')
                                    ->columnSpan(6)
                                    ->content('Status : '.optional($this->preAlert)->payment_status),
                                TextInput::make('manifest')->columnSpan(3)->disabled(),

                                Select::make('vessel')->label('Vessels')->disabled()
                                    ->options(ContactVessel::pluck('vessel_name','id'))->searchable()->multiple()->reactive()->columnSpan(6)->visible(function (callable $get) {
                                        if ($get('manifest') != null) {
                                            return true;
                                        }
                                        return false;
                                    })
                            ])->columns(12)->columnSpan(12),

                            Group::make()->schema([
                                TextInput::make('shipment_ref')->columnSpan(2)->disabled(),
                                TextInput::make('client_ref')->columnSpan(2)->disabled(),
                                TextInput::make('services')->columnSpan(2)->disabled(),
                                TextInput::make('transport_doc_ref')->columnSpan(2)->disabled(),
                                TextInput::make('origin')->columnSpan(2)->disabled(),
                                TextInput::make('destination')->columnSpan(2)->disabled(),
                                DatePicker::make('eta')->columnSpan(2)->disabled(),
                                DatePicker::make('etd')->columnSpan(2)->disabled(),
                                DatePicker::make('job_completion_date')->columnSpan(2)->disabled(),
                                TextInput::make('packages')->required()->columnSpan(2)->disabled(),
                                TextInput::make('total_weight')->required()->columnSpan(2)->disabled(),
                            ])->columns(12)->columnSpan(12)->visible(function (callable $get) {
                                if ($get('manifest') != null) {
                                    return true;
                                }
                                return false;
                            }),

                            TableRepeater::make('vendor_invoice_details')->label('')
                                ->schema([
                                    Hidden::make('vendor_id'),
                                    TextInput::make('vendor_name')->label('Vendor Name')->disabled()->reactive()->columnSpan(2),
                                    TextInput::make('vendor_invoice')->label('Invoice No')->disabled()->reactive()->columnSpan(1),
                                    TextInput::make('vendor_purchase_amount')->label('Purchase Amount')->disabled()->reactive()->columnSpan(1)->reactive(),
                                    Select::make('vendor_currency')->options(Currency::pluck('name','name'))->disabled()->reactive()->preload()->searchable()
                                        ->label('Currency')->columnSpan(1)
                                        ->reactive()->afterStateUpdated(function (callable $get, callable $set){
//                                self::calculate($get, $set);
                                        }),
                                    TextInput::make('vendor_gst')->label('Gst(%)')->disabled()->reactive()->columnSpan(1),
                                    TextInput::make('vendor_total_amount')->label('Amount')->disabled()->columnSpan(1)->reactive(),
                                    TextInput::make('vendor_final_amount')->label('Final Amount (USD)')->disabled()->columnSpan(1)->reactive()
                                        ->columnSpan(1)
                                        ->required()
                                ])->columnSpan(12)
                                ->disableItemDeletion()
                                ->disableItemCreation()
                                ->disableItemMovement()
                                ->reactive()
                                ->visible(function (callable $get) {
                                    if ($get('manifest') != null && $get('vessel') != null) {
                                        if(count($get('vessel')) > 0) {
                                            return true;
                                        }
                                        return false;
                                    }
                                    return false;
                                })->orderable(false),

                            TableRepeater::make('price_charges')->label('')
                                ->schema([
                                    Select::make('description')->disabled()->searchable()->preload()->options(TariffMaster::pluck('name','id'))->label('Description'),
                                    TextInput::make('additional_description')->disabled()->label('Additional Description'),
                                    Select::make('currency')->label('Currency')
                                        ->options(Currency::pluck('name','name'))->disabled()
                                        ->searchable(),
                                    TextInput::make('unit_price')->label('Unit Price')
                                        ->reactive()->disabled()
                                        ->afterStateUpdated(function (Callable $get,Callable $set){
                                            $unit_price = $get('unit_price');
                                            $quantity = $get('quantity');
                                            $gst = $get('gst');
                                            if($unit_price && $quantity && $gst) {
                                                $total_price = $quantity * $unit_price;
                                                $gst_amount = $total_price * ($gst / 100);
                                                $total_amount = $gst_amount + $total_price;
                                                $set('total_price',$total_price);
                                                $set('total_amount',$total_amount);
                                            }
                                        }),
                                    TextInput::make('quantity')->label('Qty')
                                        ->reactive()->disabled()
                                        ->afterStateUpdated(function (Callable $get,Callable $set){
                                            $unit_price = $get('unit_price');
                                            $quantity = $get('quantity');
                                            $gst = $get('gst');
                                            if($unit_price && $quantity && $gst) {
                                                $total_price = $quantity * $unit_price;
                                                $gst_amount = $total_price * ($gst / 100);
                                                $total_amount = $gst_amount + $total_price;
                                                $set('total_price',$total_price);
                                                $set('total_amount',$total_amount);
                                            }
                                        }),
                                    TextInput::make('total_price')->label('Total Price')->disabled(),
                                    TextInput::make('gst')->label('GST')->disabled()
                                        ->reactive()
                                        ->afterStateUpdated(function (Callable $get,Callable $set){
                                            $unit_price = $get('unit_price');
                                            $quantity = $get('quantity');
                                            $gst = $get('gst');
                                            if($unit_price && $quantity && $gst) {
                                                $total_price = $quantity * $unit_price;
                                                $gst_amount = $total_price * ($gst / 100);
                                                $total_amount = $gst_amount + $total_price;
                                                $set('total_price',$total_price);
                                                $set('total_amount',$total_amount);
                                            }
                                        }),
                                    TextInput::make('total_amount')->label('Gross Value')->disabled(),
                                ])->disableItemDeletion()->disableItemCreation()
                                ->columnSpan(12)->orderable(false),

                            Group::make()->schema([
                                Group::make()->columnSpan(10),
                                Placeholder::make('total_prices')->label('Total Price USD')
                                    ->content(function ($get) {
                                        return number_format(collect($get('price_charges'))
                                            ->pluck('total_amount')
                                            ->sum(),'2');
                                    })
                                    ->inlineLabel()->disabled()->columnSpan(2),

                                Hidden::make('total_price')->default(function ($get) {
                                    return collect($get('price_charges'))
                                        ->pluck('total_amount')
                                        ->sum();
                                })

                            ])->columnSpan(12)->columns(12),

                            Group::make()->schema([
                                Group::make()->columnSpan(10),
                                Placeholder::make('total_costs')->label('Total Cost USD')
                                    ->reactive()
                                    ->content(function ($get) {
                                        return number_format($get('total_cost'),'2');
                                    })
                                    ->inlineLabel()->disabled()->columnSpan(2),

                            ])->columnSpan(12)->columns(12),

                            Group::make()->schema([
                                Group::make()->columnSpan(10),
                                Placeholder::make('total_profits')->label('Total Profit USD')
                                    ->reactive()
                                    ->content(function ($get, $set) {
                                        $total_price = (int)collect($get('price_charges'))
                                            ->pluck('total_amount')
                                            ->sum() ?? 0;
                                        $total_cost = (float)$get('total_cost') ?? 0;
                                        if($total_price > 0 && $total_cost){
                                            $profit = $total_price - $total_cost;
                                            $profit_percentage = (($total_price - $total_cost) / $total_cost) * 100;
                                            $set('total_profit', $profit);
                                            return number_format($profit,2) . '(' . number_format($profit_percentage, 2) . '%)';
                                        }
                                    })
                                    ->inlineLabel()->disabled()->columnSpan(2),

                                Hidden::make('total_profit')->reactive()

                            ])->columnSpan(12)->columns(12)

                        ])->columnSpan(12)->columns(12)->orderable(false)
                            ->disableItemDeletion()
                            ->disableItemCreation()
                    ])->columns(12)->columnSpan(12),

            ])->columns(12)
        ];
    }


    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    public function render()
    {
        return view('livewire.invoice.generate-invoice');
    }

    public function submit()
    {
        $this->main_invoice->update(['status' => PaymentStatus::InvoiceGenerated]);
        if($this->manifest_vessel_count > 1) {
            $this->storeMainInvoicePdf($this->main_invoice->id);
        }else{
            $this->storeMainSingleInvoicePdf($this->main_invoice->id);
        }
        Notification::make()
            ->title('Invoice Generated Successfully')
            ->success()
            ->send();
        $this->closeModal();
        return redirect(SaleInvoice::getUrl());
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
        $footer = view('pages.invoice.pdf-footer',$data);
        $header = view('pages.invoice.pdf-header',$data);
        $pdf->loadView('pages.invoice.invoice',$data)
            ->setOption('margin-top', '30mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer)
            ->save($path . $fileName);



        $main_invoice->addMedia($path . $fileName)->toMediaCollection('mainInvoice');
    }

    function storeMainSingleInvoicePdf($id)
    {
        $main_invoice = \App\Models\MainInvoice::find($id);
        $sub_invoice = SubInvoice::whereMainInvoiceId($id)->first();
        $data = [
            'page_title' => 'Main Invoice ' . $main_invoice->invoice_no,
            'sub_invoice' => $sub_invoice,
            'main_invoice' => $main_invoice
        ];
        $fileName = $main_invoice->invoice_no.'-'.time().'.pdf';
        $path = public_path('uploads/main_invoice');


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.invoice.pdf-footer',$data);
        $header = view('pages.invoice.pdf-header',$data);
        $pdf->loadView('pages.invoice.invoice_single',$data)
            ->setOption('margin-top', '30mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer)
            ->save($path . $fileName);



        $main_invoice->addMedia($path . $fileName)->toMediaCollection('mainInvoice');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
