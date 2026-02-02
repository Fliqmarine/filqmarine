<?php

namespace App\Filament\Pages\APExpense;

use App\Filament\Resources\AdHocExpenseResource;
use App\Models\APExpense;
use App\Models\APExpenseDetail;
use App\Models\ContactList;
use App\Models\Currency;
use App\Models\GLCodeChild;
use App\Models\GLCodeParent;
use App\Models\GLCodeSubChild;
use App\Models\Vendor;
use Carbon\Carbon;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use function Laravel\Prompts\textarea;

class Create extends Page implements HasForms
{
    use interactsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.a-p-expense.create';

    protected static ?string $slug = 'expense-create';

    protected static ?string $title = 'Expense';

    protected static bool $shouldRegisterNavigation = false;

    public $vendor_id, $vendor_inv_no, $vendor_inv_date, $vendor_due_date, $invoice_amount, $currency_id,
           $gl_code_parent_id, $gl_code_child_id, $gl_code_sub_child_id, $outstanding_amount, $payment_date,$invoice_amount_usd,
           $payment_ref_no, $payment_amount, $payment_bank_code, $description, $prepaid, $soa_match, $status, $attachment = [], $payment_attachment = [];

    public $expense_details = [];

    public function mount()
    {
//        $this->form->fill([
//            'expense_details' => [
//                [
//                    'payment_date' => now(),
//                    'payment_ref_no' => '',
//                    'payment_amount' => '',
//                    'payment_bank_code' => '',
//                ],
//            ],
//        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make([

                Select::make('vendor_id')->label('Vendor')
                    ->options(Vendor::pluck('name', 'id'))
                    ->reactive()
                    ->required()
                    ->searchable(),
                TextInput::make('vendor_inv_no')->label('Vendor Invoice')->required(),
                TextInput::make('invoice_amount')->label('Invoice Amount')->required()->numeric()
                    ->reactive()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $invoice_amount = $get('invoice_amount');
                        if ($invoice_amount) {
                            $set('outstanding_amount', $invoice_amount);
                        }
                    }),
                    TextInput::make('invoice_amount_usd')->label('Invoice Amount (USD)')->required(),
                DatePicker::make('vendor_inv_date')->closeOnDateSelection()->label('Vendor Invoice Date')
                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                        $vendor = Vendor::find($get('vendor_id'));
                        if ($vendor && $vendor->payment_term) {
                            $term = $vendor->payment_term;
                            $dueDate = match ($term) {
                                'COD' => $state,
                                '_15', '15 Days' => \Carbon\Carbon::parse($state)->addDays(15)->toDateString(),
                                '_30', '30 Days' => \Carbon\Carbon::parse($state)->addDays(30)->toDateString(),
                                '_60', '60 Days' => \Carbon\Carbon::parse($state)->addDays(60)->toDateString(),
                                default => $state,
                            };
                            $set('vendor_due_date', $dueDate);
                        }
                    })->reactive()->native(false)->required(),
                DatePicker::make('vendor_due_date')->closeOnDateSelection()->label('Vendor Due Date')->native(false)->required()->reactive(),
                Select::make('currency_id')->label('Currency')->required()
                    ->options(Currency::pluck('code', 'id'))
                    ->searchable(),
                Select::make('gl_code_parent_id')
                    ->label('GL Code Parent')
                    ->options(GLCodeParent::pluck('name','id'))
                    ->searchable()
                    ->required()
                    ->reactive(),
                Select::make('gl_code_child_id')
                    ->label('GL Code Child')
                    ->options(function (callable $get) {
                        $parentId = $get('gl_code_parent_id');
                        if (!$parentId) {
                            return [];
                        }
                        return GLCodeChild::where('gl_code_parent_id', $parentId)->pluck('name', 'id');
                    })
                    ->searchable()
                    ->required(),
                Select::make('gl_code_sub_child_id')
                    ->label('GL Code sub Child')
                    ->options(function (callable $get) {
                        $parentId = $get('gl_code_child_id');
                        if (!$parentId) {
                            return [];
                        }
                        return GLCodeSubChild::where('gl_code_child_id', $parentId)->pluck('name', 'id');
                    })
                    ->searchable(),
                Textarea::make('description')->label('Description')->rows(2),
                SpatieMediaLibraryFileUpload::make('attachment')->required()->collection('ap_expense')
                    ->multiple()->columnSpan(1),
                TextInput::make('outstanding_amount')->label('Outstanding Amount')->disabled()->dehydrated()->reactive(),
                ])->columns(4),
//                Card::make([
//                        DatePicker::make('payment_date')->closeOnDateSelection()->label('Payment Date')->native(false)->required(),
//                        TextInput::make('payment_ref_no')->label('Payment Ref No')->required(),
//                        TextInput::make('payment_amount')->label('Payment Amount')->reactive()->numeric()
//                            ->afterStateUpdated(function (callable $get, callable $set){
//                                $invoiceAmount = $get('invoice_amount') ?? 0;
//                                $paymentAmount = $get('payment_amount') ?? 0;
//                                $outStandingAmount = (float)$invoiceAmount - (float)$paymentAmount;
//                                $set('outstanding_amount', $outStandingAmount);
//                            })->required(),
//                        TextInput::make('payment_bank_code')->label('Payment Bank Code')->required(),
//                        FileUpload::make('payment_attachment')->required()
//
//                        ->multiple()->columnSpan(1),
//                ])->columns(4)
            ]);
    }

    public function submit()
    {
        $this->validate();
        $data = $this->form->getState();

//        dd($data);
        try {
            DB::beginTransaction();

                $invoiceAmount = floatval($data['invoice_amount'] ?? 0);
                $totalPaymentAmount = floatval($data['payment_amount'] ?? 0);
                $outstandingAmount = $invoiceAmount - $totalPaymentAmount;

                if ($outstandingAmount <= 0) {
                    $status = 'Paid';
                    $outstandingAmount = 0;
                } else {
                    $status = 'Partially Paid';
                }

                $expense = new APExpense();
                $expense->vendor_id = $data['vendor_id'];
                $expense->vendor_inv_no = $data['vendor_inv_no'];
                $expense->vendor_inv_date = $data['vendor_inv_date'];
                $expense->vendor_due_date = $data['vendor_due_date'];
                $expense->invoice_amount = $data['invoice_amount'];
                $expense->invoice_amount_usd = $data['invoice_amount_usd'];
                $expense->currency_id = $data['currency_id'];
                $expense->gl_code_parent_id = $data['gl_code_parent_id'];
                $expense->gl_code_child_id = $data['gl_code_child_id'];
                $expense->gl_code_sub_child_id = $data['gl_code_sub_child_id'];
                $expense->description = $data['description'];
                $expense->outstanding_amount  = $outstandingAmount;
                $expense->payment_status = 'Pending';
                $expense->status = 'Review Pending';
                $expense->created_by = auth()->user()->id;
                $expense->save();

                $this->form->model($expense)->saveRelationships();

//                $expenseDetail = new APExpenseDetail();
//                $expenseDetail->ap_expense_id = $expense->id;
//                $expenseDetail->payment_date = $data['payment_date'];
//                $expenseDetail->payment_ref_no = $data['payment_ref_no'];
//                $expenseDetail->payment_amount = $data['payment_amount'];
//                $expenseDetail->payment_bank_code = $data['payment_bank_code'];
//                $expenseDetail->save();
//
//                if($data['payment_attachment']){
//                    foreach ($data['payment_attachment'] as $document) {
//                        $expenseDetail->addMedia(storage_path('app/public/' . $document))->toMediaCollection('ap_expense_payment');
//                    }
//                }

                DB::commit();

                Notification::make()
                    ->title('Expense Created Successfully')
                    ->success()
                    ->send();

                return redirect(AdHocExpenseResource::getUrl());

            }
        catch (\Exception $exception) {
            Log::emergency("Exception while creating AP Expense " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage() . " on line " . $exception->getLine())
                ->warning()
                ->send();
        }

    }



}
