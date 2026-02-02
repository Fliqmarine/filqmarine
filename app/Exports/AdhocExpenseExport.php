<?php

namespace App\Exports;

use App\Models\AdHocExpense;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class AdhocExpenseExport implements FromView, ShouldAutoSize
{
    public $expenses;

    public function __construct($expenseIds)
    {
        $this->expenses = AdHocExpense::whereIn('id',$expenseIds)->get();
    }

    public function view(): View
    {
        $data = [
            'expenses' => $this->expenses,
        ];

        return view('exports.adhoc-expense-export', $data);
    }
}
