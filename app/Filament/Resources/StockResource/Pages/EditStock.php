<?php

namespace App\Filament\Resources\StockResource\Pages;

use App\Enums\StockStatus;
use App\Filament\Pages\StockList;
use App\Filament\Resources\StockResource;
use App\Models\Manifest;
use App\Models\QuoteRequest;
use App\Models\Stock;
use App\Models\StockCharge;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use Filament\Notifications\Notification;
use Filament\Pages\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStock extends EditRecord
{
    protected static string $resource = StockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->requiresConfirmation()
                ->action(function (StockEntry $record){
                    $stockCheck = Stock::whereStockId($record->id)->orderByDesc('id')->first();
                    $quoteIds = optional($stockCheck)->quote_id;
                    $manifestIds = optional($stockCheck)->manifest_id;
                    if($quoteIds || $manifestIds){
                        if($manifestIds){
                           $manifests = Manifest::where('id',$manifestIds)->pluck('manifest_code')->toArray();
                            $quotes = QuoteRequest::where('id',$quoteIds)->pluck('quote_ref')->toArray();
                            Notification::make()
                                ->title('Remove manifest '.implode(',',$manifests).'  and then remove quote '.implode(',',$quotes) )
                                ->persistent()
                                ->warning()
                                ->send();
                        }else{
                            $quotes = QuoteRequest::where('id',$quoteIds)->pluck('quote_ref')->toArray();
                            Notification::make()
                                ->title('Remove quote '.implode(',',$quotes) )
                                ->persistent()
                                ->warning()
                                ->send();
                        }
                    }else{
                        $stock = Stock::whereStockId($record->id)->count();
                        Stock::whereStockId($record->id)->delete();
                        if($stock == 1){
                            StockEntryDetail::whereStockEntryId($record->id)->delete();
                            StockEntry::whereId($record->id)->delete();
                        }
//                        QuoteRequestDetail::whereStockEntryId($record->id)->delete();
//                        ManifestDetail::whereStockEntryId($record->id)->delete();
                        Notification::make()
                            ->success()
                            ->title('Stock deleted successfully');
                        return redirect(StockList::getUrl());
                    }
            })
                ->visible(function (){
                    if (auth()->user()->hasRole('super_admin')) {
                        return true;
                    }
                        return false;
                }),
        ];
    }


    protected function afterSave(): void
    {
        $stockEntry = $this->record->find($this->record->id);

        if($stockEntry->stock_entry_no == null){
            $prefix = $this->record->stationName->station_code;
            $contact_last_id = StockEntry::whereOriginStationCode($this->record->station_code)->orderByDesc('id')->whereNotNull('stock_entry_no')->first();
            $contact_id_tmp = $contact_last_id ? substr($contact_last_id->stock_entry_no,
                strlen($prefix)) : "0000";
            $unique_code = $prefix . sprintf('%04d', intval($contact_id_tmp) + 1);
        }

        //update extra charge
        $totalExtraCharge = StockCharge::whereStockEntryId($stockEntry->id)->sum('charges');
        $totalNoOfPcs = StockEntryDetail::whereStockEntryId($stockEntry->id)->sum('pieces');
        $totalWeight = StockEntryDetail::whereStockEntryId($stockEntry->id)->sum('weight');
        $charge = StockEntry::find($stockEntry->id);
        $charge->cargo_charges = $totalExtraCharge;
        $charge->no_of_pieces = $totalNoOfPcs;
        $charge->total_weight = $totalWeight;
        if($stockEntry->stock_entry_no == null){
            $charge->stock_entry_no = $unique_code;
        }
//        if (!auth()->user()->hasRole('super_admin')){
//            $charge->status = StockEntryStatus::NEW;
//            $charge->active = 0;
//        }
        $charge->save();

        // stock history update
        $existStock = Stock::whereStockId($stockEntry->id)->orderByDesc('id')->first();
        if ($existStock){
            $stock = Stock::find($existStock->id);
            $stock->client_id = $stockEntry->client;
            $stock->vessel_id = $stockEntry->vessel;
            $stock->supplier_id = $stockEntry->supplier;
            $stock->vessel_po = $stockEntry->vessel_po_no;
            $stock->origin_station_id = $stockEntry->station_code;
            $stock->mode_of_arrival = $stockEntry->mode_of_arrival;
            $stock->arrival_date = $stockEntry->arrival_date;
//            if (!auth()->user()->hasRole('super_admin')){
//                $stock->stock_status = StockEntryStatus::NEW;
//            }else{
                $stock->stock_status = $this->record->status;
//            }
            $stock->transit_no = $stockEntry->transit_no;
            $stock->save();
        } else {
            $stock = new Stock();
            $stock->stock_id = $stockEntry->id;
            $stock->client_id = $stockEntry->client;
            $stock->vessel_id = $stockEntry->vessel;
            $stock->supplier_id = $stockEntry->supplier;
            $stock->vessel_po = $stockEntry->vessel_po_no;
            $stock->origin_station_id = $stockEntry->station_code;
            $stock->mode_of_arrival = $stockEntry->mode_of_arrival;
            $stock->arrival_date = $stockEntry->entry_date;
            $stock->transit_no = $stockEntry->transit_no;
//            if (!auth()->user()->hasRole('super_admin')){
//                $stock->stock_status = StockEntryStatus::NEW;
//            }else{
                $stock->stock_status = $this->record->status;
//            }
            $stock->status = StockStatus::StockCreated;
            $stock->save();
        }
    }
}
