<?php

namespace App\Exports;

use App\Enums\StageStatus;
use App\Models\PreAlert;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class JoblistExport implements FromView, ShouldAutoSize
{
    public $jobs, $stage;

    public function __construct($jobIds, $stage = null, $temp_invoices = [])
    {
        if($stage == StageStatus::Stage4 || $stage == StageStatus::Stage3){
            $this->jobs = PreAlert::whereIn('id', $jobIds)->whereIn('temp_inv_no', $temp_invoices)->orderByDesc('id')->get();
        }else {
            $this->jobs = PreAlert::whereIn('id', $jobIds)->orderByDesc('id')->get();
        }
        $this->stage = $this->jobs[0]->stage_status;
    }

    public function view(): View
    {
        $data = [
            'jobs' => $this->jobs,
            'stage' => $this->stage,
        ];

        return view('exports.joblist-export', $data);
    }
}
