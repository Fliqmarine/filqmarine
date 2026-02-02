<?php

namespace App\Http\Livewire\PreAlert;

use App\Models\PreAlert;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use LivewireUI\Modal\ModalComponent;

class PodUpload extends  ModalComponent implements HasTable
{
    use InteractsWithTable;

    public PreAlert $preAlert;

    public $media;

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function mount($preAlertId)
    {
        $this->preAlert = PreAlert::find($preAlertId);

    }

    protected function getFormModel(): Model|string|null
    {
        return PreAlert::class;
    }

    protected function getFormSchema(): array
    {
        return [
            Group::make()->schema([
                FileUpload::make('media')->label('Upload POD')->required()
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
//                     foreach ($data['media'] as $media ) {
                         $this->preAlert->addMedia(storage_path('app/public/' . $data['media'] ))->toMediaCollection('stage2_pod');
//                     }


            DB::commit();

            Notification::make()
                ->title('POD Uploaded Successfully')
                ->success()
                ->send();

            $this->closeModal();
            $this->dispatch('preAlertRefresh');
//            return redirect(PreAlertList::getUrl());

        } catch (\Exception $exception) {
            Log::emergency("Exception while sending pre alert mail " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage())
                ->warning()
                ->send();
        }
    }

    public function render()
    {
        return view('livewire.pre-alert.pod-upload');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
    }
}
