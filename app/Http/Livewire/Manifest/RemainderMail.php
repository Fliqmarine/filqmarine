<?php

namespace App\Http\Livewire\Manifest;

use App\Filament\Pages\ManifestList;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\EmailAlert;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\StockEntry;
use Carbon\Carbon;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\RichEditor;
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
use Illuminate\Support\Facades\Mail;
use LivewireUI\Modal\ModalComponent;

class RemainderMail extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public Manifest $manifest;

    public $client, $vessel_name, $subject, $send_to, $content, $stock, $manifest_details;

    public function mount($manifestId)
    {

        $this->manifest = Manifest::find($manifestId);
        $this->stock = ManifestDetail::whereManifestId($this->manifest->id)->pluck('stock_entry_id')->toArray();
        $this->client = ContactList::find($this->manifest->client_id);
        $this->eta = Carbon::parse($this->manifest->deadline)->format('d-m-Y');
        $this->vessel_name = Helper::getVesselName($this->manifest->vessel_id) ?? '-';
        $po_number = StockEntry::whereIn('id', $this->stock)->pluck('vessel_po_no')->toArray();
        $stock_number = StockEntry::whereIn('id', $this->stock)->pluck('stock_entry_no')->toArray();

        $this->send_to = $this->manifest->stationCode->email;
        $this->subject = 'Pre-Alert is missing for '.$this->manifest->manifest_code;
        $this->content = 'Dear Sir/ Madam,'.'<br>';
        $this->content .= '<br>';
        $this->content .= 'This Remainder email to noƟfy you that<br>';
        $this->content .= 'We were working to a deadline of ('.$this->eta.') . To ensure there are no further delays,<br>';
        $this->content .= 'We need documents of Pre alert copy to enable our destination agents clearance ASAP.<br>';
        $this->content .= '<br>';
        $this->content .= 'Please reply to this email with the document or details right away. <br>';
        $this->content .= '<br>';
        $this->content .= '<br>';
        $this->content .= 'If so, documents already sent, Please discard this remainder email.<br>';
    }

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    protected function getFormModel(): Model|string|null
    {
        return EmailAlert::class;
    }

    protected function getFormSchema(): array
    {
        return [
            Group::make()->schema([
                TextInput::make('send_to')->label('Send To')->columnSpan(6),
                TextInput::make('subject')->label('Email Subject')->columnSpan(12),
                RichEditor::make('content')->label('Email Content')->columnSpan(12),

            ])->columns(12)
        ];
    }

    public function render()
    {
        return view('livewire.manifest.remainder-mail');
    }

    public function submit()
    {
        try {
            DB::beginTransaction();


            $manifest_mail = new EmailAlert();
            $manifest_mail->manifest_id = $this->manifest->id;
            $manifest_mail->send_to = $this->send_to;
            $manifest_mail->subject = $this->subject;
            $manifest_mail->content = $this->content;
            $manifest_mail->is_from_manifest = 1;
            $manifest_mail->is_from_manifest_remainder = 1;
            $manifest_mail->created_by = 1;
            $manifest_mail->save();


            if (config('app.env') != 'local') {
                $data = [
                    'id' => $this->manifest->id,
                    'send_to' => $this->send_to,
                    'subject' => $this->subject,
                    'content' => $this->content,
                ];
                Mail::send('pages.email.mainfest-remainder-detail', $data, function ($message) use ($data) {
                    $date = Carbon::now()->format("d-m-Y");
                    $message
                        ->to($data["send_to"], config('app.name'))
//                    ->from('syed.fahim222@gmail.com', config('app.name'))
                        ->subject($data["subject"]);

                });

            }
            //update remainder status in manifest table
            $manifest_remainder = Manifest::find($this->manifest->id);
            $manifest_remainder->is_remainder_mail_sent = 1;
            $manifest_remainder->remainder_count = $manifest_remainder->remainder_count + 1;
            $manifest_remainder->save();


            DB::commit();

            Notification::make()
                ->title('Mail Sent Successfully')
                ->success()
                ->send();

            $this->closeModal();
            return redirect(ManifestList::getUrl());

        } catch (\Exception $exception) {
            Log::emergency("Exception while Send Manifest Remainder Mail " . $exception->getMessage() . " on line " . $exception->getLine());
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
