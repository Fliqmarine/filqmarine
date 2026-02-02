<?php

namespace App\Exports;

use App\Models\APExpense;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ApExpenseExport implements FromView, ShouldAutoSize
{
    public $expenses;

    public function __construct($expenseIds)
    {
        $this->expenses = APExpense::whereIn('id',$expenseIds)->get();
    }

    public function view(): View
    {
        $data = [
            'expenses' => $this->expenses,
        ];

        return view('exports.ap-expense-export', $data);
    }
}
