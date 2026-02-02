<?php

namespace App\Http\Livewire\ContactList;

use App\Models\ContactList;
use App\Models\TariffClient;
use App\Models\TariffTemplate;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class ClientTariff extends ModalComponent implements HasTable
{
    use InteractsWithTable;

    public $stationCodeList;
    public $contactList, $tariffTemplateList, $tariff_amount = [], $tariff_rate = [], $activeTemplate, $activeStation;

    public function mount($contactListId)
    {
        $this->contactList = ContactList::find($contactListId);
        $this->tariffTemplateList = TariffTemplate::all();
        $this->activeTemplate = TariffTemplate::first()->id;
        $this->activeStation = ContactList::whereIn('group_id', [2, 3, 4, 5, 6])->first()->id;
        $this->stationCodeList = ContactList::whereIn('group_id', [2, 3, 4, 5, 6])->get(['name', 'station_code', 'id']);

        foreach ($this->stationCodeList as $station) {
            foreach ($this->tariffTemplateList as $template) {
                foreach ($template->template_detail as $tariff_template_detail) {
                    $tariffClient = TariffClient::whereClientId($this->contactList->id)
                        ->whereStationId($station->id)
                        ->whereTariffTemplateId($template->id)
                        ->whereTariffId($tariff_template_detail->tariff_id)
                        ->first();
                    $this->tariff_amount[$station->id][$template->id][$tariff_template_detail->tariff_id] = $tariffClient->amount ?? null;
                    $this->tariff_rate[$station->id][$template->id][$tariff_template_detail->tariff_id] = $tariffClient->rate ?? null;
                }
            }
        }
    }

    public function render()
    {
        return view('livewire.contact-list.client-tariff');
    }

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public static function closeModalOnClickAway(): bool
    {
        return false;
    }

    public function updateTariffRate($stationId, $tariffTemplateId, $tariffId)
    {
        $this->activeStation = $stationId;
        $this->activeTemplate = $tariffTemplateId;
        $tariffRate = $this->tariff_rate[$stationId][$tariffTemplateId][$tariffId];
        $tariffClientCheck = TariffClient::whereClientId($this->contactList->id)
            ->whereStationId($stationId)
            ->whereTariffTemplateId($tariffTemplateId)
            ->whereTariffId($tariffId)
            ->first();

        if ($tariffClientCheck) {
            $tariffClientCheck->update([
                'rate' => $tariffRate,
            ]);
        } else {
            TariffClient::create([
                'client_id' => $this->contactList->id,
                'station_id' => $stationId,
                'tariff_template_id' => $tariffTemplateId,
                'tariff_id' => $tariffId,
                'rate' => $tariffRate,
            ]);
        }
    }
    public function updateTariffAmount($stationId, $tariffTemplateId, $tariffId)
    {
        $this->activeStation = $stationId;
        $this->activeTemplate = $tariffTemplateId;
        $tariffAmount = $this->tariff_amount[$stationId][$tariffTemplateId][$tariffId];
        $tariffClientCheck = TariffClient::whereClientId($this->contactList->id)
            ->whereStationId($stationId)
            ->whereTariffTemplateId($tariffTemplateId)
            ->whereTariffId($tariffId)
            ->first();
        if ($tariffClientCheck) {
            $tariffClientCheck->update([
                'amount' => $tariffAmount,
            ]);
        } else {
            TariffClient::create([
                'client_id' => $this->contactList->id,
                'station_id' => $stationId,
                'tariff_template_id' => $tariffTemplateId,
                'tariff_id' => $tariffId,
                'amount' => $tariffAmount,
            ]);
        }
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
    }
}
