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
use Awcodes\TableRepeater\Components\TableRepeater;
use Carbon\Carbon;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentEdit extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.a-p-expense.payment-edit';

    protected static ?string $slug = 'payment-expense-edit';

    protected static ?string $title = 'Expense';

    protected static bool $shouldRegisterNavigation = false;

    public $vendor_id, $vendor_inv_no, $vendor_inv_date, $vendor_due_date, $invoice_amount, $currency_id,
        $gl_code_parent_id, $gl_code_child_id, $gl_code_sub_child_id, $outstanding_amount, $payment_date,
        $payment_ref_no, $payment_amount, $payment_bank_code, $description, $prepaid, $soa_match, $status, $attachment = [], $payment_attachment=[];

    public  $expense_id, $expense, $expenseDetails, $invoice_amount_usd;

    public $expense_details = [];

    public function mount(Request $request): void
    {
        $this->expense_id = $request->get('expense_id');
        $this->expense = APExpense::find($this->expense_id);

        $this->expenseDetails = APExpenseDetail::where('ap_expense_id', $this->expense_id)->get();

        $this->vendor_id = $this->expense->vendor_id;
        $this->vendor_inv_no = $this->expense->vendor_inv_no ?? '';
        $this->vendor_inv_date = $this->expense->vendor_inv_date ?? '';
        $this->vendor_due_date = $this->expense->vendor_due_date ?? '';
        $this->invoice_amount = (float)($this->expense->invoice_amount ?? 0.00);
        $this->invoice_amount_usd = (float)($this->expense->invoice_amount_usd ?? 0.00);
        $this->outstanding_amount = (float)($this->expense->outstanding_amount ?? 0.00);
        $this->currency_id = $this->expense->currency_id ?? '';
        $this->gl_code_parent_id = $this->expense->gl_code_parent_id ?? '';
        $this->gl_code_child_id = $this->expense->gl_code_child_id ?? '';
        $this->gl_code_sub_child_id = $this->expense->gl_code_sub_child_id ?? '';
        $this->description = $this->expense->description ?? '';
        $this->attachment = $this->expense->attachment ?? '';

        foreach ($this->expenseDetails as  $expense_detail){
            $this->expense_details[] = [
                'id' => $expense_detail->id,
                'payment_date' => $expense_detail->payment_date ?? now(),
                'payment_ref_no' => $expense_detail->payment_ref_no ?? '',
                'payment_bank_code' => $expense_detail->payment_bank_code ?? '',
                'payment_amount' => $expense_detail->payment_amount ?? '',
            ];
        }

    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make([
                    // 🔹 Vendor & Invoice Info
                    Select::make('vendor_id')
                        ->label('Vendor')
                        ->options(Vendor::pluck('name', 'id'))
                        ->reactive()
                        ->required()
                        ->searchable(),

                    TextInput::make('vendor_inv_no')
                        ->label('Vendor Invoice No')
                        ->required(),

                    TextInput::make('invoice_amount')
                        ->label('Invoice Amount')
                        ->numeric()
                        ->required()
                        ->reactive(),

                    TextInput::make('invoice_amount_usd')
                        ->label('Invoice Amount (USD)')
                        ->numeric()
                        ->required(),

                    DatePicker::make('vendor_inv_date')
                        ->label('Vendor Invoice Date')
                        ->native(false)
                        ->closeOnDateSelection()
                        ->required(),

                    DatePicker::make('vendor_due_date')
                        ->label('Vendor Due Date')
                        ->native(false)
                        ->closeOnDateSelection()
                        ->required(),

                    Select::make('currency_id')
                        ->label('Currency')
                        ->options(Currency::pluck('code', 'id'))
                        ->searchable()
                        ->required(),

                    // 🔹 GL Code selections
                    Select::make('gl_code_parent_id')
                        ->label('GL Code Parent')
                        ->options(GLCodeParent::pluck('name', 'id'))
                        ->searchable()
                        ->required()
                        ->reactive(),

                    Select::make('gl_code_child_id')
                        ->label('GL Code Child')
                        ->options(function (callable $get) {
                            $parentId = $get('gl_code_parent_id');
                            return $parentId
                                ? GLCodeChild::where('gl_code_parent_id', $parentId)->pluck('name', 'id')
                                : [];
                        })
                        ->searchable()
                        ->required(),

                    Select::make('gl_code_sub_child_id')
                        ->label('GL Code Sub Child')
                        ->options(function (callable $get) {
                            $childId = $get('gl_code_child_id');
                            return $childId ? GLCodeSubChild::where('gl_code_child_id', $childId)->pluck('name', 'id') : [];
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
                    \Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater::make('expense_details')
                    ->label('Payment Details')
                    ->schema([
                        Hidden::make('id'),
                        DatePicker::make('payment_date')
                            ->label('Payment Date')
                            ->required()->native(false)
                            ->closeOnDateSelection(),
                        TextInput::make('payment_ref_no')
                            ->label('Payment Ref No')
                            ->required(),
                        TextInput::make('payment_amount')
                            ->label('Payment Amount')
                            ->numeric()
                            ->required(),
                        TextInput::make('payment_bank_code')
                            ->label('Payment Bank Code')
                            ->required(),
                        FileUpload::make('payment_attachment')
                            ->label('Payment File')->multiple()
                            ->multiple()
                    ])->addable(false)->deletable(false)
                ])
            ]);
    }

    public function submit()
    {
        $this->validate();
        $data = $this->form->getState();

        try {
            DB::beginTransaction();

            $invoiceAmount = floatval($this->outstanding_amount ?? 0);
            $totalPaymentAmount = floatval($data['payment_amount'] ?? 0);
            $outstandingAmount = $invoiceAmount - $totalPaymentAmount;

            $status = $outstandingAmount <= 0 ? 'Paid' : 'Partially Paid';

            if ($outstandingAmount <= 0) {
                $outstandingAmount = 0;
            }

            $expense = APExpense::findOrFail($this->expense_id);

            $expense->fill([
                'vendor_id' => $data['vendor_id'],
                'vendor_inv_no' => $data['vendor_inv_no'],
                'invoice_amount' => $data['invoice_amount'],
                'invoice_amount_usd' => $data['invoice_amount_usd'],
                'vendor_inv_date' => $data['vendor_inv_date'],
                'vendor_due_date' => $data['vendor_due_date'],
                'currency_id' => $data['currency_id'],
                'gl_code_parent_id' => $data['gl_code_parent_id'],
                'gl_code_child_id' => $data['gl_code_child_id'],
                'gl_code_sub_child_id' => $data['gl_code_sub_child_id'],
                'description' => $data['description'],
                'outstanding_amount' => $outstandingAmount,
                'payment_status' => $status,
                'status' => 'Review Pending',
                'reopen_task' => 0,
                'updated_by' => auth()->user()->id,
            ]);

            $expense->save();

            $currentIds = collect($this->expense_details)
                ->pluck('id')
                ->filter()
                ->toArray();

            APExpenseDetail::where('ap_expense_id', $this->expense_id)
                ->whereNotIn('id', $currentIds)
                ->delete();

            foreach ($this->expense_details as $detail) {

                if (!empty($detail['id'])) {
                    $expenseDetail = APExpenseDetail::find($detail['id']);
                    if ($expenseDetail) {
                        $expenseDetail->update([
                            'payment_date' => $detail['payment_date'],
                            'payment_ref_no' => $detail['payment_ref_no'],
                            'payment_amount' => $detail['payment_amount'],
                            'payment_bank_code' => $detail['payment_bank_code'],
                        ]);

                        if (!empty($detail['payment_attachment']) && is_array($detail['payment_attachment'])) {
                            $expenseDetail->clearMediaCollection('ap_expense_payment');

                            foreach ($detail['payment_attachment'] as $document) {
                                $filePath = storage_path('app/public/' . ltrim($document, '/'));
                                if (file_exists($filePath)) {
                                    $expenseDetail
                                        ->addMedia($filePath)
                                        ->toMediaCollection('ap_expense_payment');
                                } else {
                                    Log::warning("File not found while attaching: " . $filePath);
                                }
                            }
                        }

                    }
                } else {
                    $expenseDetail = new APExpenseDetail([
                        'ap_expense_id' => $this->expense_id,
                        'payment_date' => $detail['payment_date'],
                        'payment_ref_no' => $detail['payment_ref_no'],
                        'payment_amount' => $detail['payment_amount'],
                        'payment_bank_code' => $detail['payment_bank_code'],
                    ]);
                    $expenseDetail->save();

                    if (!empty($detail['payment_attachment'])) {
                        foreach ($detail['payment_attachment'] as $document) {
                            $expenseDetail
                                ->addMedia(storage_path('app/public/' . $document))
                                ->toMediaCollection('ap_expense_payment');
                        }
                    }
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
            Log::emergency("Exception while updating AP Expense " . $exception->getMessage() . " on line " . $exception->getLine());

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
//            if ($outstandingAmount <= 0) {
//                $status = 'Paid';
//                $outstandingAmount = 0;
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
//            APExpenseDetail::where('ap_expense_id', $this->expense_id)->delete();
//
//
//            foreach ($this->expense_details as $detail) {
//                $expenseDetail = new APExpenseDetail();
//                $expenseDetail->ap_expense_id = $this->expense_id;
//                $expenseDetail->payment_date = $detail['payment_date'];
//                $expenseDetail->payment_ref_no = $detail['payment_ref_no'];
//                $expenseDetail->payment_amount = $detail['payment_amount'];
//                $expenseDetail->payment_bank_code = $detail['payment_bank_code'];
//                $expenseDetail->save();
//
//                if(!empty($data['payment_attachment'])){
//                    foreach ($data['payment_attachment'] as $document) {
//                        $expenseDetail->addMedia(storage_path('app/public/' . $document))->toMediaCollection('ap_expense_payment');
//                    }
//                }
//            }
//
//            DB::commit();
//
//            Notification::make()
//                ->title('Expense Edited Successfully')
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
}
