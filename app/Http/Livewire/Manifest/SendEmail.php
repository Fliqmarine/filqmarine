<?php

namespace App\Http\Livewire\Manifest;

use App\Enums\ManifestStatus;
use App\Filament\Pages\ManifestList;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\EmailAlert;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\ManifestRevision;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\User;
use Carbon\Carbon;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\View;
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

class SendEmail extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public Manifest $manifest;

    public $manifest_details, $manifest_detail_single, $stock, $contact_vessel, $client, $template, $media = [];

    public $eta, $vessel_name, $subject, $manifest_revision, $revision_doc, $send_to, $cc_mail, $content;

    public function mount($manifestId)
    {

        $this->manifest = Manifest::find($manifestId);
        $this->manifest_details = ManifestDetail::whereManifestId($this->manifest->id)->get();
        $this->manifest_detail_single = ManifestDetail::whereManifestId($this->manifest->id)->first();
        $this->stock = StockEntry::find($this->manifest_detail_single->stock_entry_id);
        $this->contact_vessel = ContactVessel::find($this->stock->vessel);
        $this->client = ContactList::find($this->contact_vessel->contact_list_id);
        $this->eta = Carbon::parse($this->manifest->deadline)->format('d-m-Y');
        $this->vessel_name = Helper::getVesselName($this->manifest->vessel_id) ?? '-';
        $stocks = Stock::whereManifestId($manifestId)->pluck('stock_id')->toArray();
        $package = StockEntry::whereIn('id',$stocks)->sum('no_of_pieces') ?? 0;
        $total_weight = StockEntry::whereIn('id',$stocks)->sum('total_weight') ?? 0;
        $this->manifest_revision = ManifestRevision::whereManifestId($this->manifest->id)->orderBy('id','desc')->first();
        $notifyParty = $this->manifest->notify_party;
        $stock = Stock::whereManifestId($this->manifest->id)->first();
        $revision = $this->manifest_revision->revision > 0 ? 'Revision '.$this->manifest_revision->revision.' : ' : '';
        $this->send_to = $this->manifest->stationCode->email;
        $this->cc_mail = $this->manifest->createdBy->email;
        $agent_instruction = 'Manifest For MV ';
        $this->subject = $revision.$agent_instruction.' '.$this->vessel_name.' / '.$this->manifest->manifest_code.' / '.implode(', ', $this->manifest->mode_of_arrival).
            '/ From Origin('.$this->manifest->stationCode->station_code.') To '.$this->manifest->consigneeAirport->airport_name_code;
        $this->subject = strtoupper($this->subject);
        $this->content = '<span class="manifest-mail"></span>';
        $this->content .= '<b>FLIQ REF:</b> '.$this->manifest->manifest_code.'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Mode of Transport:</b> '.implode(', ', $this->manifest->mode_of_arrival).'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Vessel NAME:</b> '.$this->vessel_name.'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
//        $this->content .= '<b>Warehouse Location:</b> '.optional($this->manifest->consignee_details)->name.'('.optional($this->manifest->consignee_details)->station_code.') <br>';
//        $this->content .= '<b>Warehouse Location:</b> '.optional($stock->originStation)->name.'('.optional($stock->originStation)->station_code.') <br>';
        $this->content .= '<b>Warehouse Location:</b> '
            . ($stock?->originStation?->name ?? '')
            . ' ('
            . ($stock?->originStation?->station_code ?? '')
            . ')<br>';

        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Origin</b> : '.$this->manifest->stationCode->station_code.'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Destination:</b> '.$this->manifest->consigneeAirport->airport_code.'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Total of Packages:</b> '.$package.'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Total Weight:</b> '.$total_weight.'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Consignee Address:</b> <br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= 'MV '.$this->vessel_name.'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= 'C/O '.optional($this->manifest->consignee_details)->name.'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= $this->manifest->consignee_address ?? $this->manifest->consignee_details->address.'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Phone:</b> '.optional($this->manifest->consignee_details)->telephone_no.'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Email:</b> '.optional($this->manifest->consignee_details)->email.'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= $notifyParty ? '<b>Notify Party:</b> '.$notifyParty.'<br>' : '';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= $this->manifest->agent_instruction ? '<b>Instruction:</b><br>' : '';
        $this->content .= $this->manifest->agent_instruction
            ? '<b><mark style="background-color: yellow; display: inline; padding: 2px;">' . $this->manifest->agent_instruction . '</mark></b><br>'
            : '';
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
                    TextInput::make('send_to')->label('Send To')->autocomplete(true)->columnSpan(6),
                    TextInput::make('cc_mail')->label('CC')->columnSpan(6),
                    TextInput::make('subject')->label('Email Subject')->columnSpan(12),
                    RichEditor::make('content')->label('Email Content')->columnSpan(12)
                        ->toolbarButtons([
                            'attachFiles',
                            'blockquote',
                            'bold',
                            'bulletList',
                            'codeBlock',
                            'h2',
                            'h3',
                            'italic',
                            'link',
                            'orderedList',
                            'redo',
                            'strike',
                            'underline',
                            'undo',
                        ])
                        ->enableToolbarButtons([
                            'bold',
                            'bulletList',
                            'italic',
                            'strike',
                            'underline',
                        ]),
                    View::make('forms.manifest-mail-docs')->columnSpan(12),
                    SpatieMediaLibraryFileUpload::make('media')->label('Attachment')
                        ->collection('manifest_mail_doc')
                        ->placeholder('Upload')
                        ->columnSpan(8),

                ])->columns(12)
        ];
    }

    public function render()
    {
        return view('livewire.manifest.send-email');
    }

    public function submit()
    {
        try {
            DB::beginTransaction();

            $data = $this->form->getState();
            $data['manifest_id'] = $this->manifest->id;
            $data['is_from_manifest'] = 1;
            $data['created_by'] = auth()->id();

            $email_alert = EmailAlert::create($data);
            $this->form->model($email_alert)->saveRelationships();

            //update manifest status in manifest table
            $manifest_status = Manifest::find($this->manifest->id);
            $manifestStatus = ($manifest_status->status == ManifestStatus::ManifestCreated || $manifest_status->status == ManifestStatus::ManifestSent)
                ? ManifestStatus::ManifestSent :  $manifest_status->status;
            $manifest_status->status = $manifestStatus;
            $manifest_status->save();

            $manifest_mail = EmailAlert::find($email_alert->id);

            $manifest = $this->manifest;
            $manifestRevision = ManifestRevision::whereManifestId($this->manifest->id)->orderBy('id','desc')->first();
            $manifest_document = $manifestRevision->getMedia('manifest_revision');

            $image = $manifest_mail->getMedia('manifest_mail_doc');


            if($image->count() > '0')
            {
                $awb_doc = $image[0]->getUrl();
            }
            else{
                $awb_doc = null;
            }
            $manifest_invoice = $manifest_document[0]->getUrl();

//            if (config('app.env') != 'local') {

            $emails = explode(',', $manifest_mail->send_to);
            $emailsCC = explode(',', $manifest_mail->cc_mail);
            if(count($emailsCC) > 1) {
                array_push($emailsCC, $manifest_status->createdBy->email);
            }else{
                $emailsCC = (array)$manifest_status->createdBy->email;
            }
            $keyAccIds = ContactList::find($this->manifest->client_id)->opp_manager_id;
            $emailsBCC = User::whereIn('id', $keyAccIds)->pluck('email')->toArray();
            $data = [
                'id' => $this->manifest->id,
                'reply_to' => null,
                'send_to' => $emails,
                'cc_mail' => $emailsCC,
                'bcc_mail' => $emailsBCC,
                'subject' => $manifest_mail->subject,
                'content' => $manifest_mail->content,
                'token' => $manifest->mail_pdf_token,
                'awb_doc' => $awb_doc,
                'manifest_invoice' => $manifest_invoice
            ];
//                dd($data);
//            return view('pages.email.manifest-detail',$data);
            Mail::send('pages.email.manifest-detail', $data, function ($message) use ($data) {
                $date = Carbon::now()->format("d-m-Y");
                $message->to($data["send_to"], config('app.name'))
//                    ->cc($data["cc_mail"])
//                    ->bcc($data["bcc_mail"])
                    ->subject($data["subject"]);
                if ($data["cc_mail"][0] != "" && count($data["cc_mail"]) > 0) {
                    $message->cc($data["cc_mail"]);
                }
                if (count($data["bcc_mail"]) > 0) {
                    $message->bcc($data["bcc_mail"]);
                }

                if ($data['manifest_invoice']){
                    $message
                        ->attach($data['manifest_invoice']);
                }

                if ($data['awb_doc']){
                    $message
                        ->attach($data['awb_doc']);
                }

            });

            DB::commit();

            Notification::make()
                ->title('Mail Sent Successfully')
                ->success()
                ->send();

            return redirect(ManifestList::getUrl());


        } catch (\Exception $exception) {
            Log::emergency("Exception while sending manifest mail " . $exception->getMessage() . " on line " . $exception->getLine());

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
