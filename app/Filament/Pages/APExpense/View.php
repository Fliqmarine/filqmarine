<?php

namespace App\Filament\Pages\APExpense;

use App\Models\APExpense;
use App\Models\APExpenseDetail;
use Filament\Pages\Page;
use Illuminate\Http\Request;

class View extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.a-p-expense.view';

    protected static bool $shouldRegisterNavigation = false;

    public $expense_id,$expense,$expenseDetails;

    public function mount(Request $request): void
    {
        $this->expense_id = $request->get('expense_id');
        $this->expense = APExpense::find($this->expense_id);
        $this->expenseDetails = APExpenseDetail::where('ap_expense_id',$this->expense_id)->get();
    }
}
