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
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use LivewireUI\Modal\ModalComponent;

class Stage1 extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public PreAlert $preAlert;

    public $media = [];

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
        return view('livewire.pre-alert.stage1');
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
                    ->collection('stage2_pod')->required()
                    ->placeholder('Upload')
                    ->columnSpan(4),
            ])->columns(12)
        ];
    }

    public function submit()
    {
        $data = $this->form->getState();
        try {
            DB::beginTransaction();

            $data = $this->form->getState();
            $data['stage_status'] = StageStatus::Stage3; // From Stage 1
            $data['previous_stage'] = StageStatus::Stage1; // From Stage 1
            $data['is_new'] = 1;

            $this->preAlert->update($data);
            $preAlert = $this->preAlert->find($this->preAlert->id);
            $this->form->model($preAlert)->saveRelationships();


            //update manifest status to prealert created
            $manifest = Manifest::find($this->preAlert->manifest_id);
            $manifest->status = ManifestStatus::PreAlertStage3; // From PreAlertCreated
            $manifest->save();

            //update stock entry status to Finished
            $manifestDetails = ManifestDetail::whereManifestId($this->preAlert->manifest_id)->pluck('stock_entry_id')->toArray();

            foreach ($manifestDetails as $stockId){
                $stock_entry = StockEntry::find($stockId);
                $stock_entry->status = StockEntryStatus::Finished; // From In process to Finished
                $stock_entry->save();

                // Stock History update
                $stockExist = Stock::whereStockId($stock_entry->id)->whereStatus(StockStatus::PreAlertCreated)->first();
                if ($stockExist) {
                    $stock = Stock::find($stockExist->id);
                    $stock->stock_status = $stock_entry->status; //From Transit
                    $stock->status = StockStatus::Finished; // From PreAlertCreated to Finished
                    $stock->save();
                }
            }



            DB::commit();

            Notification::make()
                ->title('Moved to stage 3!')
                ->success()
                ->send();

            $this->closeModal();
//            return redirect(PreAlertList::getUrl());
            $this->dispatch('preAlertRefresh');

        } catch (\Exception $exception) {
            Log::emergency("Exception while completing pre alert " . $exception->getMessage() . " on line " . $exception->getLine());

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
