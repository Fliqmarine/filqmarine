<?php

namespace App\Http\Livewire\PreAlert;

use App\Models\PreAlert;
use App\Models\PreAlertRevision;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class Revised extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public PreAlert $preAlert;

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function mount($preAlertId)
    {
        $this->preAlert = PreAlert::find($preAlertId);
    }

    public function render()
    {
        return view('livewire.pre-alert.revised');
    }

    protected function getTableQuery(): Builder|Relation
    {
        return PreAlertRevision::wherePreAlertId($this->preAlert->id);
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('created_at')->label('Date')->date('d-m-Y'),
            TextColumn::make('revision')->label('Revision')->prefix('Revision '),
            ViewColumn::make('pre_alert_id')->label('PDF')->view('tables.columns.pre-alert-revised-pdf'),
            TextColumn::make('comment')->label('Comments')->html()
        ];
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
