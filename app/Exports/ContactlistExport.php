<?php

namespace App\Exports;

use App\Models\ContactList;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ContactlistExport implements FromView, ShouldAutoSize
{
    public $contact_list;

    public function __construct($contactIds)
    {
        $this->contact_list = ContactList::whereIn('id',$contactIds)->orderByDesc('id')->get();
    }

    public function view(): View
    {
        $data = [
            'contacts' => $this->contact_list,
        ];

        return view('exports.contactlist-export', $data);
    }
}
