<?php

namespace App\Exports;

use App\Models\Manifest;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ManifestlistExport implements  FromView, ShouldAutoSize
{
    public $manifests;

    public function __construct($manifestIds)
    {
        $this->manifests = Manifest::whereIn('id',$manifestIds)->orderByDesc('id')->get();
    }

    public function view(): View
    {
        $data = [
            'manifests' => $this->manifests,
        ];

        return view('exports.manifestlist-export', $data);
    }
}
