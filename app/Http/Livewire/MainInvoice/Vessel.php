<?php

namespace App\Http\Livewire\MainInvoice;

use App\Models\ManifestVessel;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Livewire\Component;

class Vessel extends Component implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public $temp_inv_no, $manifest_id, $manifest_vessels;

    public function mount($tempInvNo, $manifestId)
    {
        $this->temp_inv_no = $tempInvNo;
        $this->manifest_id = $manifestId;
//        $this->manifest_vessels = ManifestVessel::whereTempInvoiceNo($this->temp_inv_no)
//            ->whereManifestId($this->manifest_id)

    }

    public function render()
    {
        return view('livewire.main-invoice.vessel');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
