<?php

namespace App\Http\Livewire\PreAlert;

use App\Enums\ManifestStatus;
use App\Enums\StageStatus;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\PreAlert;
use App\Models\Stock;
use App\Models\StockEntry;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use LivewireUI\Modal\ModalComponent;

class Transit extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public PreAlert $preAlert;

    public $media = [];

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function mount($preAlertId)
    {
        $this->preAlert = PreAlert::find($preAlertId);
    }

    public function render()
    {
        return view('livewire.pre-alert.transit');
    }

    protected function getFormModel(): Model|string|null
    {
        return PreAlert::class;
    }

    protected function getFormSchema(): array
    {
        return [
            Group::make()->schema([
                SpatieMediaLibraryFileUpload::make('media')->label('Upload POD')
                    ->collection('stage2_pod')
                    ->placeholder('Upload')
                    ->multiple()
                    ->columnSpan(4),
            ])->columns(12)
        ];
    }

    protected function getTableQuery(): Builder|Relation
    {
        return ManifestDetail::whereManifestId($this->preAlert->manifest_id);
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('stockEntry.vesselName.vessel_name')->label('Vessel Name'),

            TextColumn::make('stockEntry.stock_entry_no')->label('Stock ID'),

            TextColumn::make('stockEntry.stationName.station_code')->label('Station'),

            TextColumn::make('stockEntry.arrival_date')->date('d-m-Y')->label('Date'),

            TextColumn::make('stockEntry.supplierName.name')->label('Supplier'),

            TextColumn::make('stockEntry.vessel_po_no')->label('PO NO'),

            TextColumn::make('stockEntry.no_of_pieces')->label('PKGS'),

            TextColumn::make('stockEntry.total_weight')->label('Weight (KGS)'),

            TextColumn::make('stockEntry.cargo_value')->suffix(function (ManifestDetail $record){
                $code = $record->stockEntry->currencyName->code ?? ' ';
                return ' '.$code;
            })->label('Value')->default(0),

            BadgeColumn::make('stockEntry.status')->color('primary')->label('Status')
        ];
    }

    public function submit()
    {
        try {
            DB::beginTransaction();

            $data = $this->form->getState();
            $data['status'] = StockEntryStatus::TRANSIT; // From Pre Alert Created
            $data['stage_status'] = StageStatus::Stage2; // From Stage 1
            $data['is_new'] = 1;

            $this->preAlert->update($data);
            $preAlert = $this->preAlert->find($this->preAlert->id);
            $this->form->model($preAlert)->saveRelationships();

            $manifestDetails = ManifestDetail::whereManifestId($this->preAlert->manifest_id)->pluck('stock_entry_id')->toArray();

            //update manifest status to PreAlertStage2
            $manifest = Manifest::find($this->preAlert->manifest_id);
            $manifest->status = ManifestStatus::PreAlertStage2; // from PreAlert created
            $manifest->save();

            foreach ($manifestDetails as $stockId) {
                $stock_entry = StockEntry::find($stockId);

                // Stock History update
                $stockExist = Stock::whereStockId($stock_entry->id)->wherePreAlertId($this->preAlert->id)->first();
                if ($stockExist) {
                    $stock = Stock::find($stockExist->id);
                    $stock->stock_status = StockStatus::CustomClearance; // From Transit
                    $stock->status = StockStatus::CustomClearance; // From PreAlertCreated
//                    $stock->stock_status = StockStatus::Completed; // From Received
//                    $stock->status = StockStatus::Completed; // From Received
                    $stock->save();
                }

                $stockNew = new Stock();
                $stockNew->stock_id = $stock_entry->id;
                $stockNew->child_id = $stockExist->id;
                $stockNew->client_id = $stock_entry->client;
                $stockNew->vessel_id = $stock_entry->vessel;
                $stockNew->supplier_id = $stock_entry->supplier;
                $stockNew->vessel_po = $stock_entry->vessel_po_no;
                $stockNew->origin_station_id = $this->preAlert->manifest->consignee_details->id;
                $stockNew->mode_of_arrival = $this->preAlert->manifest->mode_of_arrival[0]; //TODO: check
                $stockNew->arrival_date = $this->preAlert->pre_alert_eta;
                $stockNew->transit_no = $this->preAlert->pre_alert_number;
                $stockNew->stock_status = StockStatus::CustomClearance;
                $stockNew->status = StockStatus::CustomClearance; // From Stage 1
                $stockNew->active = 1;
                $stockNew->save();

                //update origin station code
//                $stock_entry->origin_station_code = $stock_entry->station_code;
                $stock_entry->station_code = $manifest->consignee_details->id;
                $stock_entry->mode_of_arrival = $this->preAlert->manifest->mode_of_arrival[0];
                $stock_entry->transit_no = (optional($this->preAlert)->pre_alert_number_2) ? optional($this->preAlert)->pre_alert_number_2 : optional($this->preAlert)->pre_alert_number;
                $stock_entry->save();
            }

            DB::commit();

            Notification::make()
                ->title('Transit Successfully')
                ->success()
                ->send();

            $this->closeModal();
            $this->dispatch('preAlertRefresh');
//            return redirect(PreAlertList::getUrl());

        } catch (\Exception $exception) {
            Log::emergency("Exception while transit pre alert " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage() . " on line " . $exception->getLine())
                ->warning()
                ->send();
        }
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
