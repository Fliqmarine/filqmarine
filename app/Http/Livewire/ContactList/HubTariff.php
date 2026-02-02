<?php

namespace App\Http\Livewire\ContactList;

use App\Models\ContactList;
use App\Models\TariffHub;
use App\Models\TariffTemplate;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;
use Filament\Support\Contracts\TranslatableContentDriver;

class HubTariff extends ModalComponent implements HasTable
{
    use InteractsWithTable;
    public $contactList, $tariffTemplateList, $tariff_amount = [],$tariff_rate = [], $activeTemplate;

    public function mount($contactListId)
    {
        $this->contactList = ContactList::find($contactListId);
        $this->tariffTemplateList = TariffTemplate::all();
        $this->activeTemplate = TariffTemplate::first()->id;

        foreach ($this->tariffTemplateList as $template) {
            foreach ($template->template_detail as $tariff_template_detail) {
                $tariffHub = TariffHub::whereStationId($this->contactList->id)
                    ->whereTariffTemplateId($template->id)
                    ->whereTariffId($tariff_template_detail->tariff_id)
                    ->first();
                $this->tariff_amount[$template->id][$tariff_template_detail->tariff_id] = $tariffHub->amount ?? null;
                $this->tariff_rate[$template->id][$tariff_template_detail->tariff_id] = $tariffHub->rate ?? null;
            }
        }
    }

    public function updateTariffAmount($tariffTemplateId, $tariffId)
    {
        $this->activeTemplate = $tariffTemplateId;
        $tariffAmount = $this->tariff_amount[$tariffTemplateId][$tariffId];
        $tariffHubCheck = TariffHub::whereStationId($this->contactList->id)
            ->whereTariffTemplateId($tariffTemplateId)
            ->whereTariffId($tariffId)
            ->first();
        if ($tariffHubCheck) {
            $tariffHubCheck->update([
                'amount' => $tariffAmount,
            ]);
        } else {
            TariffHub::create([
                'station_id' => $this->contactList->id,
                'tariff_template_id' => $tariffTemplateId,
                'tariff_id' => $tariffId,
                'amount' => $tariffAmount,
            ]);
        }
    }

    public function updateTariffRate($tariffTemplateId, $tariffId)
    {
        $this->activeTemplate = $tariffTemplateId;
        $tariffRate = $this->tariff_rate[$tariffTemplateId][$tariffId];
        $tariffHubCheck = TariffHub::whereStationId($this->contactList->id)
            ->whereTariffTemplateId($tariffTemplateId)
            ->whereTariffId($tariffId)
            ->first();
        if ($tariffHubCheck) {
            $tariffHubCheck->update([
                'rate' => $tariffRate,
            ]);
        } else {
            TariffHub::create([
                'station_id' => $this->contactList->id,
                'tariff_template_id' => $tariffTemplateId,
                'tariff_id' => $tariffId,
                'rate' => $tariffRate,
            ]);
        }
    }

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public static function closeModalOnClickAway(): bool
    {
        return false;
    }

    public function render()
    {
        return view('livewire.contact-list.hub-tariff');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
    }
}
