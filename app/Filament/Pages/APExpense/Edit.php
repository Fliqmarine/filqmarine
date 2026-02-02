<?php

namespace App\Filament\Pages\APExpense;

use App\Filament\Resources\AdHocExpenseResource;
use App\Models\APExpense;
use App\Models\APExpenseDetail;
use App\Models\Currency;
use App\Models\GLCodeChild;
use App\Models\GLCodeParent;
use App\Models\GLCodeSubChild;
use App\Models\Vendor;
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
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Edit extends Page implements HasTable , HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.a-p-expense.edit';

    protected static ?string $slug = 'expense-edit';

    protected static ?string $title = 'Expense';

    protected static bool $shouldRegisterNavigation = false;

    public $vendor_id, $vendor_inv_no, $vendor_inv_date, $vendor_due_date, $invoice_amount, $currency_id,
        $gl_code_parent_id, $gl_code_child_id, $gl_code_sub_child_id, $outstanding_amount, $payment_date,
        $payment_ref_no, $payment_amount, $payment_bank_code, $description, $prepaid, $soa_match, $status, $attachment = [], $payment_attachment=[];

    public  $expense_id, $expense, $expenseDetails, $invoice_amount_usd;

    public $expense_details = [];

    public function mount(Request $request) :void
    {
        $this->expense_id = $request->get('expense_id');
        $this->expense = APExpense::find($this->expense_id);
        $this->expenseDetails = APExpenseDetail::where('ap_expense_id',$this->expense)->get();

        $this->vendor_id = $this->expense->vendor_id;
        $this->vendor_inv_no = $this->expense->vendor_inv_no ?? '';
        $this->vendor_inv_date = $this->expense->vendor_inv_date ?? '';
        $this->vendor_due_date = $this->expense->vendor_due_date ?? '';
        $this->invoice_amount = $this->expense->invoice_amount ?? '';
        $this->currency_id = $this->expense->currency_id ?? '';
        $this->gl_code_parent_id = $this->expense->gl_code_parent_id ?? '';
        $this->gl_code_child_id = $this->expense->gl_code_child_id ?? '';
        $this->gl_code_sub_child_id = $this->expense->gl_code_sub_child_id ?? '';
        $this->outstanding_amount = $this->expense->outstanding_amount ?? '';
        $this->description = $this->expense->description ?? '';
        $this->attachment = $this->expense->attachment ?? '';
        $this->invoice_amount_usd = $this->expense->invoice_amount_usd ?? '';

    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make([
                    Select::make('vendor_id')
                        ->label('Vendor')
                        ->options(Vendor::pluck('name', 'id'))
                        ->reactive()
                        ->required()
                        ->searchable(),

                    TextInput::make('vendor_inv_no')
                        ->label('Vendor Invoice')
                        ->required(),

                    TextInput::make('invoice_amount')
                        ->label('Invoice Amount')
                        ->numeric()
                        ->reactive()
                        ->required()
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                            $set('outstanding_amount', round((float) ($state ?? 0), 2));
                        }),

                    TextInput::make('invoice_amount_usd')
                        ->label('Invoice Amount (USD)')
                        ->required(),

                    DatePicker::make('vendor_inv_date')
                        ->closeOnDateSelection()
                        ->label('Vendor Invoice Date')
                        ->native(false)
                        ->required(),

                    DatePicker::make('vendor_due_date')
                        ->closeOnDateSelection()
                        ->label('Vendor Due Date')
                        ->native(false)
                        ->required(),

                    Select::make('currency_id')
                        ->label('Currency')
                        ->options(Currency::pluck('code', 'id'))
                        ->required()
                        ->searchable(),

                    Select::make('gl_code_parent_id')
                        ->label('GL Code Parent')
                        ->options(GLCodeParent::pluck('name', 'id'))
                        ->required()
                        ->searchable()
                        ->reactive(),

                    Select::make('gl_code_child_id')
                        ->label('GL Code Child')
                        ->options(function (callable $get) {
                            $parentId = $get('gl_code_parent_id');
                            return $parentId
                                ? GLCodeChild::where('gl_code_parent_id', $parentId)->pluck('name', 'id')
                                : [];
                        })
                        ->required()
                        ->searchable(),

                    Select::make('gl_code_sub_child_id')
                        ->label('GL Code Sub Child')
                        ->options(function (callable $get) {
                            $parentId = $get('gl_code_child_id');
                            return $parentId
                                ? GLCodeSubChild::where('gl_code_child_id', $parentId)->pluck('name', 'id')
                                : [];
                        })
                        ->searchable(),

                    Textarea::make('description')
                        ->label('Description')
                        ->rows(2),

                    TextInput::make('outstanding_amount')
                        ->label('Outstanding Amount')
                        ->disabled()
                        ->dehydrated()
                        ->reactive(),
                ])->columns(4),

                Card::make([
                    DatePicker::make('payment_date')
                        ->closeOnDateSelection()
                        ->label('Payment Date')
                        ->native(false)
                        ->required(),

                    TextInput::make('payment_ref_no')
                        ->label('Payment Ref No')
                        ->required(),

                    TextInput::make('payment_amount')
                        ->label('Payment Amount')
                        ->numeric()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                            $currentOutstanding = (float) ($this->expense->outstanding_amount ?? 0);
                            $paymentAmount = (float) ($state ?? 0);
                            $newOutstanding = round($currentOutstanding - $paymentAmount, 2);
                            $set('outstanding_amount', $newOutstanding);
                        })
                        ->required(),

                    TextInput::make('payment_bank_code')
                        ->label('Payment Bank Code')
                        ->required(),

                    FileUpload::make('payment_attachment')
                        ->label('Payment Attachment')
                        ->multiple()
                        ->required()
                        ->columnSpan(1),
                ])->columns(5),
            ]);
    }


    public function submit()
    {
        $this->validate();
        $data = $this->form->getState();

        try {
            DB::beginTransaction();

            // Fetch the expense with latest outstanding
            $expense = APExpense::find($this->expense_id);

            $currentOutstanding = (float) ($expense->outstanding_amount ?? 0);
            $paymentAmount = (float) ($data['payment_amount'] ?? 0);

            $outstandingAmount = $currentOutstanding - $paymentAmount;
            $outstandingAmount = max($outstandingAmount, 0);

            // Set payment status
            $status = abs($outstandingAmount) < 0.01 ? 'Paid' : 'Partially Paid';

            // Update main expense
            $expense->vendor_id = $data['vendor_id'];
            $expense->vendor_inv_no = $data['vendor_inv_no'];
            $expense->invoice_amount = $data['invoice_amount'];
            $expense->invoice_amount_usd = $data['invoice_amount_usd'];
            $expense->vendor_inv_date = $data['vendor_inv_date'];
            $expense->vendor_due_date = $data['vendor_due_date'];
            $expense->currency_id = $data['currency_id'];
            $expense->gl_code_parent_id = $data['gl_code_parent_id'];
            $expense->gl_code_child_id = $data['gl_code_child_id'];
            $expense->gl_code_sub_child_id = $data['gl_code_sub_child_id'];
            $expense->description = $data['description'];
            $expense->outstanding_amount = $outstandingAmount;
            $expense->payment_status = $status;
            $expense->status = 'Review Pending';
            $expense->reopen_task = 0;
            $expense->updated_by = auth()->user()->id;
            $expense->save();

            // Save payment detail
            $expenseDetail = new APExpenseDetail();
            $expenseDetail->ap_expense_id = $this->expense_id;
            $expenseDetail->payment_date = $data['payment_date'];
            $expenseDetail->payment_ref_no = $data['payment_ref_no'];
            $expenseDetail->payment_amount = $paymentAmount;
            $expenseDetail->payment_bank_code = $data['payment_bank_code'];
            $expenseDetail->save();

            // Attach uploaded files
            if (!empty($data['payment_attachment'])) {
                foreach ($data['payment_attachment'] as $document) {
                    $expenseDetail
                        ->addMedia(storage_path('app/public/' . $document))
                        ->toMediaCollection('ap_expense_payment');
                }
            }

            DB::commit();

            Notification::make()
                ->title('Expense Updated Successfully')
                ->success()
                ->send();

            return redirect(AdHocExpenseResource::getUrl());

        } catch (\Exception $exception) {
            DB::rollBack();

            Log::emergency("Exception while creating AP Expense " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage() . " on line " . $exception->getLine())
                ->warning()
                ->send();
        }
    }



//    public function submit()
//    {
//        $this->validate();
//        $data = $this->form->getState();
//        try {
//            DB::beginTransaction();
//
//            $invoiceAmount = floatval($this->outstanding_amount ?? 0);
//            $totalPaymentAmount = floatval($data['payment_amount'] ?? 0);
//            $outstandingAmount = $invoiceAmount - $totalPaymentAmount;
//
//            if ($outstandingAmount = 0) {
//                $status = 'Paid';
//            } else {
//                $status = 'Partially Paid';
//            }
//
//            $expense = APExpense::find($this->expense_id);
//            $expense->vendor_id = $data['vendor_id'];
//            $expense->vendor_inv_no = $data['vendor_inv_no'];
//            $expense->invoice_amount = $data['invoice_amount'];
//            $expense->invoice_amount_usd = $data['invoice_amount_usd'];
//            $expense->vendor_inv_date = $data['vendor_inv_date'];
//            $expense->vendor_due_date = $data['vendor_due_date'];
//            $expense->currency_id = $data['currency_id'];
//            $expense->gl_code_parent_id = $data['gl_code_parent_id'];
//            $expense->gl_code_child_id = $data['gl_code_child_id'];
//            $expense->gl_code_sub_child_id = $data['gl_code_sub_child_id'];
//            $expense->description = $data['description'];
//            $expense->outstanding_amount = $outstandingAmount;
//            $expense->payment_status = $status;
//            $expense->status = 'Review Pending';
//            $expense->reopen_task = 0;
//            $expense->save();
//
////            $this->form->model($expense)->saveRelationships();
//
//            $expenseDetail = new APExpenseDetail();
//            $expenseDetail->ap_expense_id = $this->expense_id;
//            $expenseDetail->payment_date = $data['payment_date'];
//            $expenseDetail->payment_ref_no = $data['payment_ref_no'];
//            $expenseDetail->payment_amount = $data['payment_amount'];
//            $expenseDetail->payment_bank_code = $data['payment_bank_code'];
//            $expenseDetail->save();
//
//            if($data['payment_attachment']){
//                foreach ($data['payment_attachment'] as $document) {
//                    $expenseDetail->addMedia(storage_path('app/public/' . $document))->toMediaCollection('ap_expense_payment');
//                }
//            }
//
//            DB::commit();
//
//            Notification::make()
//                ->title('Expense Created Successfully')
//                ->success()
//                ->send();
//
//            return redirect(AdHocExpenseResource::getUrl());
//
//        }
//        catch (\Exception $exception) {
//            Log::emergency("Exception while creating AP Expense " . $exception->getMessage() . " on line " . $exception->getLine());
//
//            Notification::make()
//                ->title($exception->getMessage() . " on line " . $exception->getLine())
//                ->warning()
//                ->send();
//        }
//
//    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                APExpenseDetail::query()
                    ->where('ap_expense_id', $this->expense->id)
            )
            ->columns([
                TextColumn::make('payment_date')
                    ->label('Payment Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('payment_ref_no')
                    ->label('Payment Ref No'),

                TextColumn::make('payment_amount')
                    ->label('Amount'),

                TextColumn::make('payment_bank_code')
                    ->label('Bank Code'),
            ]);
    }

}
