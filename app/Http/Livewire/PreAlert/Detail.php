<?php

namespace App\Http\Livewire\PreAlert;

use App\Filament\Resources\StockResource;
use App\Models\ManifestDetail;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Livewire\Component;

class Detail extends Component implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public $manifestId;

    public function mount($manifestId)
    {
        $this->manifestId = $manifestId;
    }

    public function render()
    {
        return view('livewire.pre-alert.detail');
    }

    protected function getTableQuery(): Builder|Relation
    {
        return ManifestDetail::whereManifestId($this->manifestId);
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('stockEntry.supplierName.name')->label('Supplier'),

            TextColumn::make('stockEntry.vessel_po_no')->label('PO NO')
                ->url(fn(ManifestDetail $record) => StockResource::getUrl('view',[$record->stock_entry_id]))->openUrlInNewTab(),

            TextColumn::make('stockEntry.cargoDesc.description')->label('Description'),

            TextColumn::make('stockEntry.stock_entry_no')->label('Stock ID'),

            TextColumn::make('stockEntry.no_of_pieces')->label('PKGS'),

            TextColumn::make('stockEntry.total_weight')->label('Weight (KGS)'),

            TextColumn::make('stockEntry.cargo_value')->suffix(function (ManifestDetail $record){
                $code = $record->stockEntry->currencyName->code ?? ' ';
                return ' '.$code;
            })->formatStateUsing(function (ManifestDetail $record){
                $cargo_value = $record->stockEntry->cargo_value ? number_format((int)$record->stockEntry->cargo_value,'2') : 0;
                return $cargo_value;
            })->label('Value')->default(0),
        ];
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
