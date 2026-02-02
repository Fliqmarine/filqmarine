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
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class Stage2 extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public PreAlert $preAlert;

    public $media, $pre_alert_code;

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function mount($preAlertId)
    {
        $this->preAlert = PreAlert::find($preAlertId);
        $this->form->fill([
            'pre_alert_code' => $this->preAlert->pre_alert_code
        ]);
    }

    protected function getFormModel(): Model|string|null
    {
        return PreAlert::class;
    }

    protected function getFormSchema(): array
    {
        return [
            Group::make()->schema([
                SpatieMediaLibraryFileUpload::make('media')->collection('stage2_pod')->label('Upload POD')
                    ->placeholder('Upload')->required()->model($this->preAlert)->columnSpan(4),
                Hidden::make('pre_alert_code')->columnSpan(4),
            ])->columns(12)
        ];
    }

    public function submit()
    {
        $data = $this->form->getState();
        try {
            DB::beginTransaction();

            $data['stage_status'] = StageStatus::Stage3; // From Stage 2
            $data['previous_stage'] = StageStatus::Stage2; // From Stage 2

            $this->preAlert->update($data);
            $preAlert = $this->preAlert->find($this->preAlert->id);
            $this->form->model($preAlert)->saveRelationships();


            //update manifest status to prealert created
            $manifest = Manifest::find($this->preAlert->manifest_id);
            $manifest->status = ManifestStatus::PreAlertStage3; // From PreAlertCreated
            $manifest->save();

            //update stock status
            $stock = Stock::wherePreAlertId($this->preAlert->id)->update([
               'stock_status' => StockEntryStatus::Finished,
               'status' => StockEntryStatus::Finished,
            ]);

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

    public function render()
    {
        return view('livewire.pre-alert.stage2');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
