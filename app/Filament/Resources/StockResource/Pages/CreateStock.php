<?php

namespace App\Filament\Resources\StockResource\Pages;

use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Filament\Pages\StockList;
use App\Filament\Resources\StockResource;
use App\Models\Stock;
use App\Models\StockCharge;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use Filament\Actions\Action;
use Filament\Actions\StaticAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateStock extends CreateRecord
{
    protected static string $resource = StockResource::class;

    /**
     * @return bool
     */
    public static function canCreateAnother(): bool
    {
        return false;
    }


    public function existingPoNo($id): void
    {
        $this->dispatch('openSlideover', 'client.stock-detail', ['stock_id' => $id]);

    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->user()->id;
        $data['user_id'] = auth()->id();
        if (auth()->user()->hasRole('super_admin')){
            $data['is_approved'] = 1;
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        // stock code generation
        $prefix = $this->record->stationName->station_code;
        $contact_last_id = StockEntry::whereOriginStationCode($this->record->station_code)->orderByDesc('id')->whereNotNull('stock_entry_no')->first();
        $contact_id_tmp = $contact_last_id ? substr($contact_last_id->stock_entry_no,
            strlen($prefix)) : "0000";
        $unique_code = $prefix . sprintf('%04d', intval($contact_id_tmp) + 1);

        //update extra charge
        $totalExtraCharge = StockCharge::whereStockEntryId($this->record->id)->sum('charges');
        $totalNoOfPcs = StockEntryDetail::whereStockEntryId($this->record->id)->sum('pieces');
        $totalWeight = StockEntryDetail::whereStockEntryId($this->record->id)->sum('weight');
        $charge = StockEntry::find($this->record->id);
        $charge->cargo_charges = $totalExtraCharge;
        $charge->stock_entry_no = $unique_code;
        $charge->origin_station_code = $this->record->station_code;
        $charge->no_of_pieces = $totalNoOfPcs;
        $charge->total_weight = $totalWeight;

//        if (!auth()->user()->hasRole('super_admin')){
            $charge->status = StockEntryStatus::NEW;
            $charge->active = 0;
//        }
        $charge->save();

        // stock history update
        $stock = new Stock();
        $stock->stock_id = $this->record->id;
        $stock->client_id = $this->record->client;
        $stock->vessel_id = $this->record->vessel;
        $stock->supplier_id = $this->record->supplier;
        $stock->vessel_po = $this->record->vessel_po_no;
        $stock->origin_station_id = $this->record->station_code;
        $stock->mode_of_arrival = $this->record->mode_of_arrival;
        $stock->arrival_date = $this->record->arrival_date;
        $stock->transit_no = $this->record->transit_no;
//        if (!auth()->user()->hasRole('super_admin')){
            $stock->stock_status = StockEntryStatus::NEW;
//        }else{
//            $stock->stock_status = $this->record->status;
//        }
        $stock->status = StockStatus::StockCreated;
//        if (auth()->user()->hasRole('super_admin')){
            $stock->active = 0;
//        }
        $stock->save();

        $this->redirect($this->getRedirectUrl());
    }

    protected function getRedirectUrl(): string
    {
        return StockList::getUrl();
    }

//    protected function getHeaderActions(): array
//    {
//        return [
//            Action::make('poExists')
//                ->label('PO Already Exists')
//                ->color('danger')
//                ->requiresConfirmation()
//                ->modalHeading('PO Number Already Exists')
//                ->modalDescription('This PO number already exists. Do you want to continue?')
//                ->modalSubmitActionLabel('Continue Anyway')
//                ->action(function () {
//
//                })
//                ->closeModalByClickingAway(false)
//                ->extraAttributes([
//                    'style' => 'display:none',
//                ]),
//        ];
//    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('poExists')
                ->label('PO Already Exists')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('PO Number Already Exists')
                ->modalDescription('This PO number already exists. Do you want to continue?')
                ->modalSubmitActionLabel('Continue Anyway')
                ->action(function () {
                })
                ->modalCancelAction(function (StaticAction $action) {
                    return $action
                        ->label('Cancel')
                        ->url(StockList::getUrl());
                })
                ->closeModalByClickingAway(false)
                ->extraAttributes([
                    'style' => 'display:none',
                ]),
        ];
    }
}
