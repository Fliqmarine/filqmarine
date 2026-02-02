<?php

namespace App\Filament\Pages;

use App\Models\ContactList;
use App\Models\Currency;
use App\Models\PreAlert;
use App\Models\PreAlertVendor;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VendorPaymentCreate extends Page implements HasForms
{
    use InteractsWithForms, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.vendor-payment-create';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $title = 'AP Update';

    protected static ?string $slug = 'create-vendor-payment';

    public $temp_inv_no, $vendor_invoice_detail, $client_id, $gst, $currency, $invoice_date, $accrual_date, $overdue_date, $gst_amount, $vendor_invoice, $purchase_amount, $final_amount, $usd_amount, $pre_alert_id, $vendor_invoice_media, $vendor_name;

    protected function getFormModel(): Model|string|null
    {
        return PreAlertVendor::class;
    }

    protected function getFormSchema(): array
    {
        return [
            Card::make()->schema([
                Fieldset::make('vendor_details')->label('Vendor Details')->schema([
                            Select::make('vendor_name')
                                ->options(ContactList::where('group_id','!=',8)->pluck('name','id'))
                                ->placeholder('Select')
                                ->searchable()->label('Vendor Name')->columnSpan(3)->required(),
                            TextInput::make('vendor_invoice')->label('Invoice No')->columnSpan(3),
                            DatePicker::make('invoice_date')->columnSpan(3)->closeOnDateSelection()->required()
                                ->reactive()
                                ->live(onBlur: true)
                                ->native(false)
                                ->afterStateUpdated(function (Callable $get, Callable $set){
                                    $invoice_date = $get('invoice_date') ?? '';
                                    if($invoice_date){
                                        $payment_terms = 30;
                                        $due_date = Carbon::parse($invoice_date)->addDays($payment_terms);
                                        $set('overdue_date', $due_date);
                                    }else{
                                        $set('overdue_date', '');
                                    }
                                }),
                            DatePicker::make('overdue_date')->columnSpan(3)->closeOnDateSelection()->required()->native(false),
                            TextInput::make('purchase_amount')->label('Purchase Amount')->columnSpan(3)->reactive()
                                ->afterStateUpdated(function (callable $get, callable $set){
                                    $set('purchase_amount',str_replace(',','',$get('purchase_amount')));
                                })
                                ->required(),
                            Select::make('currency')->options(Currency::pluck('name','name'))->preload()->searchable()
                                ->placeholder('Select')
                                ->label('Currency')->columnSpan(3)
                                ->reactive()
                                ->required(),
                            TextInput::make('gst')->label('Gst(%)')->columnSpan(2)->reactive()->numeric(),
                            TextInput::make('gst_amount')->label('GST Amount')->columnSpan(3)->reactive()
                                ->numeric(),
                            TextInput::make('final_amount')->label('Final Amount (USD)')
                                ->required()
                                ->afterStateUpdated(function (callable $get, callable $set){
                                    $set('final_amount',str_replace(',','',$get('final_amount')));
                                })
                                ->columnSpan(3)->reactive(),
                            Select::make('pre_alert_id')->label('Manifest No')->searchable()->options(function(){
                                return PreAlert::pluck('pre_alert_code','id');
                            })->columnSpan(3),
//                            FileUpload::make('vendor_invoice_media')->label('Invoice Upload')
//                                ->columnSpan(3)
//                                ->placeholder('Upload'),
                            Hidden::make('usd_amount')->label('Amount (USD)')->columnSpan(1),


                ])->columns(12)->columnSpan(12),
            ])->columns(12)
        ];
    }

    public function submit(){

        $data = $this->form->getState();
        try {
            DB::beginTransaction();
            $vendor_payment = new PreAlertVendor();
            $vendor_payment->vendor_name = $data['vendor_name'];
            $vendor_payment->vendor_invoice = $data['vendor_invoice'];
            $vendor_payment->invoice_date = $data['invoice_date'];
            $vendor_payment->overdue_date = $data['overdue_date'];
            $vendor_payment->purchase_amount = $data['purchase_amount'];
            $vendor_payment->currency = $data['currency'];
            $vendor_payment->gst = $data['gst'];
            $vendor_payment->gst_amount = $data['gst_amount'];
            $vendor_payment->final_amount = $data['final_amount'];
            $vendor_payment->pre_alert_id = $data['pre_alert_id'] ?? '';
            $vendor_payment->usd_amount = $data['usd_amount'];
            $vendor_payment->created_by = auth()->id();
            $vendor_payment->save();
//            if($data['vendor_invoice_media']) {
//                $vendor_payment->addMedia(storage_path('app/public/' . $data['vendor_invoice_media']))->toMediaCollection('vendor_invoice');
//            }

            DB::commit();

            Notification::make()
                ->title('Vendor payment created successfully')
                ->success()
                ->send();

            return redirect(EditVendorPayment::getUrl());

        } catch (\Exception $exception) {
            DB::rollBack();
            Log::emergency("Exception while generating Invoice Bulk Payment: " . $exception->getMessage() . " on line " . $exception->getLine());
        }
    }
}
