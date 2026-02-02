<?php

namespace App\Http\Livewire\Manifest;

use App\Helpers\Helper;
use App\Models\Manifest;
use App\Models\ManifestRevision;
use Carbon\Carbon;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\BadgeColumn;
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

    public Manifest $manifest, $manifest_revisions;

    public function mount($manifestId)
    {

        $this->manifest = Manifest::find($manifestId);
    }

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableQuery(): Builder|Relation
    {
        return ManifestRevision::whereManifestId($this->manifest->id);
    }

    public function getTableColumns(): array
    {
        return [
            TextColumn::make('created_at')->label('Date')->date($format = 'd-m-Y H:i:s'),
            TextColumn::make('revision')->label('Revision')->formatStateUsing(fn (string $state): string => __("Revision {$state}")),
            ViewColumn::make('id')->label('PDF')->view('tables.columns.manifest-revised-pdf'),
            TextColumn::make('comment')->label('COMMENTS')->html(),
        ];
    }

    public function render()
    {
        return view('livewire.manifest.revised');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
