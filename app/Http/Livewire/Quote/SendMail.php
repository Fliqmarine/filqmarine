<?php

namespace App\Http\Livewire\Quote;

use App\Filament\Pages\QuoteFollowup;
use App\Helpers\Helper;
use App\Models\QuoteRequest;
use App\Models\Stock;
use App\Models\StockEntry;
use Carbon\Carbon;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\RichEditor;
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

class SendMail extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public QuoteRequest $quoteRequest;

    public $send_to, $cc_mail, $subject, $content, $media, $quote_id;

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function mount($quoteId)
    {
        $this->quote_id = $quoteId;
        $this->quoteRequest = QuoteRequest::find($quoteId);
        $stocks = Stock::whereQuoteId($quoteId)->pluck('stock_id')->toArray();
        $package = StockEntry::whereIn('id',$stocks)->sum('no_of_pieces') ?? 0;
        $total_weight = StockEntry::whereIn('id',$stocks)->sum('total_weight') ?? 0;
        $this->send_to = optional($this->quoteRequest->clientName)->email;
        $this->subject = 'QUOTE REQUEST FOR '.Helper::getVesselName($this->quoteRequest->vessel_id).' / '.$this->quoteRequest->quote_ref.' / '.implode(', ', $this->quoteRequest->service_required).
            '/ From Origin('.$this->quoteRequest->originAirport->airport_code.') To '.$this->quoteRequest->destinationAirport->airport_code;

        $this->subject = strtoupper($this->subject);
        $this->content = '<span class="manifest-mail"></span>';
        $this->content .= '<b>FLIQ Quote REF No:</b> '.$this->quoteRequest->quote_ref.'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Mode of Transport:</b> '.implode(', ', $this->quoteRequest->service_required).'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Vessel NAME:</b> '.Helper::getVesselName($this->quoteRequest->vessel_id).'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Warehouse Location:</b> '.optional($this->quoteRequest->stationName)->station_code.' <br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Origin</b> : '.$this->quoteRequest->originAirport->airport_code.'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Destination:</b> '.$this->quoteRequest->destinationAirport->airport_code.'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Total of Packages:</b> '.$package.'<br>';
        $this->content .= '<span class="manifest-mail"></span>';
        $this->content .= '<b>Total Weight:</b> '.$total_weight.'<br>';
    }
    protected function getFormModel(): Model|string|null
    {
        return QuoteRequest::class;
    }

    protected function getFormSchema(): array
    {
        return [
            Group::make()->schema([
                TextInput::make('send_to')->label('Send To')->columnSpan(6),
                TextInput::make('cc_mail')->label('CC')->columnSpan(6),
                TextInput::make('subject')->label('Email Subject')->columnSpan(12),
                RichEditor::make('content')->label('Email Content')->columnSpan(12),
                View::make('forms.quote-mail-docs')->columnSpan(12),

            ])->columns(12)
        ];
    }
    public function render()
    {
        return view('livewire.quote.send-mail');
    }

    public function submit()
    {
        $dataMail = $this->form->getState();

        try {
            DB::beginTransaction();
            $quote_invoice = '';
            $quote_doc = $this->quoteRequest->getMedia('quote_invoice') ?? '';
            if($this->quoteRequest && $this->quoteRequest->getFirstMedia('quote_invoice')) {
                $quote_invoice = $quote_doc[0]->getUrl() ?? '';
            }


//            if (config('app.env') != 'local') { accounts@fliqmarine.com
            $emails = explode(',', $dataMail['send_to']);
            $emailsCC = explode(',', $dataMail['cc_mail']);
            $subject = $dataMail['subject'] ?? '';
            $content = $dataMail['content'] ?? '';
            $data = [
                'send_to' => $emails,
                'cc_mail' => $emailsCC,
                'bcc_mail' => 'accounts@fliqmarine.com',
                'subject' => $subject,
                'content' => $content,
                'quote_invoice' => $quote_invoice
            ];
            Mail::send('pages.email.invoice-mail-detail', $data, function ($message) use ($data) {
                $date = Carbon::now()->format("d-m-Y");
                $message->to($data["send_to"], config('app.name'))
//                    ->cc($data["cc_mail"])
                    ->bcc($data["bcc_mail"])
                    ->subject($data["subject"]);
                if ($data["cc_mail"][0] != "" && count($data["cc_mail"]) > 0) {
                    $message->cc($data["cc_mail"]);
                }
                if ($data['quote_invoice']){
                    $message
                        ->attach($data['quote_invoice']);
                }
            });

            DB::commit();

            Notification::make()
                ->title('Mail Sent Successfully')
                ->success()
                ->send();

            $this->closeModal();
            return redirect(QuoteFollowup::getUrl());

        } catch (\Exception $exception) {
            Log::emergency("Exception while sending invoice mail " . $exception->getMessage() . " on line " . $exception->getLine());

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
