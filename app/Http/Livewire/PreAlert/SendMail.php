<?php

namespace App\Http\Livewire\PreAlert;

use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\CurrencyRate;
use App\Models\EmailAlert;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\PreAlert;
use App\Models\PreAlertDetail;
use App\Models\PreAlertRevision;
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
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use LivewireUI\Modal\ModalComponent;

class SendMail extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public PreAlert $preAlert;

    public $send_to, $cc_mail, $subject, $content, $media = [], $preAlertDetails;
    public bool $isSending = false;


    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function mount($preAlertId)
    {
        $this->preAlert = PreAlert::find($preAlertId);
        $this->preAlertDetails = PreAlertDetail::where('pre_alert_id', $preAlertId)
            ->with(['departureAirport', 'destinationAirport'])
            ->get();
        $user = User::find($this->preAlert->created_by);
        $this->send_to = $this->preAlert->manifest->consignee_details->email;
        $eta = Carbon::parse($this->preAlert->pre_alert_eta)->format('d-m-Y');
        $etd_time = $this->preAlert->etd_time ?? '';
        $eta_time = $this->preAlert->eta_time ?? '';


        $totalPcs= 0;
        $totalWeight= 0;
        $totalCargoValue = 0;
        $totalCBM = 0;
        $manifest_details = ManifestDetail::whereManifestId($this->preAlert->manifest_id)->get();
        foreach ($manifest_details as $manifest_detail){
            $stocks = StockEntry::whereId($manifest_detail->stock_entry_id)->first();
            $totalPcs += $stocks->no_of_pieces;
            $totalWeight += $stocks->total_weight;
            $currencyRate = CurrencyRate::whereQuoteCurrency($stocks->currency)->first();
            $convertionRate = $currencyRate->convertion_rate ?? 1;
            $totalCargoValue += (int)$stocks->cargo_value * $convertionRate;
            $totalCBM += $stocks->stockDetails->sum('cbm');
        }

        $this->subject = "PreAlert - ".optional($this->preAlert->manifest)->manifest_code.' / '.implode(', ', $this->preAlert->manifest->mode_of_arrival).
            ' / MV '.Helper::getVesselName($this->preAlert->vessel_id).
            ' / AWB NUMBER: '.$this->preAlert->pre_alert_number.
            '/ From '.optional($this->preAlert->quote)->originAirport->airport_name_code.' To '.optional($this->preAlert->manifest)->consigneeAirport->airport_name_code.
            '/ ETA : ' .Carbon::parse($this->preAlert->pre_alert_eta)->format('d-m-Y');

        $this->subject = strtoupper($this->subject);
        $this->content = '<span class="manifest-mail">';
        if($this->preAlert->comment){
            $this->content .= '<b>Comment: </b><br>';
            $this->content .= '<p>'.$this->preAlert->comment.'</p>';
        }
        $this->content .= '<b>MODE OF TRANSPORT: '.implode(', ', $this->preAlert->manifest->mode_of_arrival).'</b><br>';
        $this->content .= '<b>VESSEL NAME: '.Helper::getVesselName($this->preAlert->vessel_id).'</b><br>';
        $this->content .= '<b>AWB/BL NUMBER: '.$this->preAlert->pre_alert_number.'</b><br>';
        $this->content .= '<b>FLIGHT NUMBER: '.optional($this->preAlert)->pre_alert_name.'</b><br>';
//        $this->content .= '<b>ORIGIN: '.optional($this->preAlert->manifest->quote->originAirport)->airport_code.'</b><br>';
//        $this->content .= '<b>DESTINATION: '.optional($this->preAlert->manifest->consigneeAirport)->airport_code.'</b><br>';
//        $this->content .= '<b>ETD: '.Carbon::parse($this->preAlert->pre_alert_etd)->format('d-m-Y').' '.$etd_time.'</b><br>';
//        $this->content .= '<b>ETA: '.Carbon::parse($this->preAlert->pre_alert_eta)->format('d-m-Y').' '.$eta_time.'</b><br>';
        if ($this->preAlertDetails->count() > 0) {
            $this->content .= '<h3><b>TRANSIT INFORMATION</b></h3>';

            foreach ($this->preAlertDetails as $index => $transit) {
//                $this->content .= '<b>Leg ' . ($index + 1) . '</b><br>';
                $this->content .= '<b>ORIGIN:</b> '
                    . optional($transit->departureAirport)->airport_code_name . '<br>';
                $this->content .= '<b>DESTINATION:</b> '
                    . optional($transit->destinationAirport)->airport_code_name . '<br>';
                if ($transit->reference_no) {
                    $this->content .= '<b>Reference No:</b> '
                        . $transit->reference_no . '<br>';
                }
                if ($transit->departure_date) {
                    $this->content .= '<b>ETD:</b> '
                        . Carbon::parse($transit->departure_date)->format('d-m-Y') . '<br>';
                }
                if ($transit->transit_eta) {
                    $this->content .= '<b>ETA:</b> '
                        . Carbon::parse($transit->transit_eta)->format('d-m-Y') . '<br>';
                }
                if ($transit->revised_schedule) {
                    $this->content .= '<b>Revised Schedule:</b> '
                        . $transit->revised_schedule . '<br>';
                }
                if ($transit->shipment_delay_remark) {
                    $this->content .= '<b>Delay Remark:</b> '
                        . $transit->shipment_delay_remark . '<br>';
                }
            }
        }

        else{
            $this->content .= '<b>ORIGIN: '.optional($this->preAlert->manifest->quote->originAirport)->airport_code.'</b><br>';
            $this->content .= '<b>DESTINATION: '.optional($this->preAlert->manifest->consigneeAirport)->airport_code.'</b><br>';
            $this->content .= '<b>ETD: '.Carbon::parse($this->preAlert->pre_alert_etd)->format('d-m-Y').' '.$etd_time.'</b><br>';
            $this->content .= '<b>ETA: '.Carbon::parse($this->preAlert->pre_alert_eta)->format('d-m-Y').' '.$eta_time.'</b><br>';
        }

        $this->content .= '<br><b>TOTAL WEIGHT: '.$totalWeight.' KGS</b><br>';
        $this->content .= '<b>NO OF PCS: '.$totalPcs.'</b><br>';
        $this->content .= '<b>Cargo Value: '.number_format($totalCargoValue,'2').' USD</b><br><br>';
        $this->content .= '<b>Generated By,</b><br>';
        $this->content .= $user ? '<b>'.$user->name.'</b>,<br>':'<br>';
        $this->content .= $user ? '<b>'.$user->email.'</b>':' ';
        $this->content .= '</span>';

    }

    public function render()
    {
        return view('livewire.pre-alert.send-mail');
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
                TextInput::make('cc_mail')->label('CC')->columnSpan(6),
                TextInput::make('subject')->label('Email Subject')->columnSpan(12),
                RichEditor::make('content')->label('Email Content')->columnSpan(12),
                View::make('forms.pre-alert-mail-docs')->columnSpan(12),
                SpatieMediaLibraryFileUpload::make('media')->label('Attachment')->multiple()
                    ->collection('pre_alert_mail_doc')
                    ->placeholder('Upload')
                    ->saveUploadedFileUsing(function (TemporaryUploadedFile $file, $record) {
                        $extension = $file->getClientOriginalExtension();
                        return $record
                            ->addMedia($file->getRealPath())
                            ->usingFileName('pre-alert-doc.' . $extension)   // 🔹 static filename
                            ->usingName('pre-alert-doc')                     // 🔹 media name
                            ->toMediaCollection('awb_bill');
                    })
                    ->columnSpan(8),

            ])->columns(12)
        ];
    }

    public function submit()
    {
        if ($this->isSending) return;

        $this->isSending = true;
        try {
            DB::beginTransaction();

            $data = $this->form->getState();
            $data['is_from_pre_alert'] = 1;
            $data['pre_alert_id'] = $this->preAlert->id;
            $data['created_by'] = auth()->id();

            $email_alert = EmailAlert::create($data);
            $this->form->model($email_alert)->saveRelationships();

            $pre_alert_mail = EmailAlert::find($email_alert->id);
            $manifest = Manifest::find($this->preAlert->manifest_id);
            $image = $pre_alert_mail->getMedia('pre_alert_mail_doc');
            $preAlertRevision = PreAlertRevision::wherePreAlertId($this->preAlert->id)->orderByDesc('id')->first();

            $shipping_invoice = '';
            $transit_invoice = '';
            $awb_invoice = '';

            $shipping_document = $preAlertRevision->getMedia('pre_alert_shipping');
            $transit_document = $preAlertRevision->getMedia('pre_alert_advice');
            $awb_document = $this->preAlert->getMedia('awb_bill');

            if($image->count() > '0')
            {
                $awb_doc = $image;
            }
            else{
                $awb_doc = null;
            }
            if($preAlertRevision && $preAlertRevision->getFirstMedia('pre_alert_shipping')) {
                $shipping_invoice = $shipping_document[0]->getUrl();
            }
            if($preAlertRevision && $preAlertRevision->getFirstMedia('pre_alert_advice')){
                $transit_invoice = $transit_document[0]->getUrl();
            }
            if($this->preAlert && $this->preAlert->getFirstMedia('awb_bill')){
                $awb_invoice = $awb_document[0]->getUrl();
            }

            $manifest_details = ManifestDetail::whereManifestId($this->preAlert->manifest_id)->get();

//            if (config('app.env') != 'local') {
            $emails = explode(',', $pre_alert_mail->send_to);
            $emailsCC = explode(',', $pre_alert_mail->cc_mail);
            $keyAccIds = ContactList::find($this->preAlert->client_id)->opp_manager_id;
            $emailsBCC = User::whereIn('id', $keyAccIds)->pluck('email')->toArray();
            $data = [
                'id' => $this->preAlert->id,
                'reply_to' => null,
                'send_to' => $emails,
                'cc_mail' => $emailsCC,
                'bcc_mail' => $emailsBCC,
                'subject' => $pre_alert_mail->subject,
                'content' => $pre_alert_mail->content,
                'token' => $manifest->mail_pdf_token,
                'awb_doc' => $awb_doc,
                'shipping_invoice' => $shipping_invoice,
                'transit_invoice' => $transit_invoice,
                'manifest_details' => $manifest_details,
                'awb_document' => $awb_invoice,
                'preAlertDetails' => $this->preAlert->preAlertDetails,
            ];
//                dd($data);
//            return view('pages.email.pre-alert-detail',$data);
            Mail::send('pages.email.pre-alert-detail', $data, function ($message) use ($data) {
                $date = Carbon::now()->format("d-m-Y");
                $message->to('itdevelopment@fliqmarine.com', config('app.name'))
//                    ->cc($data["cc_mail"])
//                    ->bcc($data["bcc_mail"])
                    ->subject($data["subject"]);
                if ($data["cc_mail"][0] != "" && count($data["cc_mail"]) > 0) {
                    $message->cc($data["cc_mail"]);
                }
                if (count($data["bcc_mail"]) > 0) {
                    $message->bcc($data["bcc_mail"]);
                }
                if ($data['awb_doc']){
                    foreach ($data['awb_doc'] as $awbDoc) {
                        $message
                            ->attach($awbDoc->getUrl());
                    }
                }
                if ($data['shipping_invoice']){
                    $message
                        ->attach($data['shipping_invoice']);
                }
                if ($data['transit_invoice']){
                    $message
                        ->attach($data['transit_invoice']);
                }
                if ($data['awb_document']){
                    $message
                        ->attach($data['awb_document']);
                }
            });

            DB::commit();
            Log::info("Pre Alert Mail Sent Successfully",[ 'to' => $data["send_to"], 'cc' => $data["cc_mail"], 'bcc' => $data["bcc_mail"]]);

            Notification::make()
                ->title('Mail Sent Successfully')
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

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
