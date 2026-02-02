<?php

namespace App\Http\Livewire\AdHocQuote;

use App\Filament\Resources\AdHocQuoteResource;
use App\Models\AdHocQuote;
use Carbon\Carbon;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\View;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use LivewireUI\Modal\ModalComponent;

class SendMail extends ModalComponent implements HasTable
{
    use InteractsWithTable;

    public AdHocQuote $adHocQuote;

    public $send_to, $subject, $content, $media;

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function mount($adHocQouteId)
    {
        $this->adHocQuote = AdHocQuote::find($adHocQouteId);
        $this->send_to = $this->adHocQuote->stationName->email;
        $this->subject = 'This are Ad Hoc Quote documents for / '.$this->adHocQuote->quote_ref;
        $this->content = 'Can you please provide us with the documents?'.'<br>';
        $this->content .= '<br>';
        $this->content .= 'With kind regards,'.'<br>';
    }

    protected function getFormSchema(): array
    {
        return [
            Group::make()->schema([
                TextInput::make('send_to')->label('Send To')->columnSpan(6),
                TextInput::make('subject')->label('Email Subject')->columnSpan(12),
                RichEditor::make('content')->label('Email Content')->columnSpan(12),
                View::make('forms.ad-hoc-quote-mail-docs')->columnSpan(12),

            ])->columns(12)
        ];
    }

    public function render()
    {
        return view('livewire.ad-hoc-quote.send-mail');
    }

    public function submit()
    {
        try {
            DB::beginTransaction();

            $data = $this->form->getState();
            $sendTo = $data['send_to'];
            $subject = $data['subject'];
            $content = $data['content'];

            $adhoc_document = $this->adHocQuote->getMedia('adHocQuoteMedia');

            $adHocQuoteDocument = $adhoc_document[0]->getUrl();

            $data = [
                'id' => $this->adHocQuote->id,
                'reply_to' => null,
                'send_to' => $sendTo,
                'subject' => $subject,
                'content' => $content,
                'adHocQuoteDocument' => $adHocQuoteDocument
            ];
            Mail::send('pages.email.adhoc-quote', $data, function ($message) use ($data) {
                $date = Carbon::now()->format("d-m-Y");
                $message->to($data["send_to"], config('app.name'))
                    ->subject($data["subject"]);
                if ($data['adHocQuoteDocument']){
                    $message
                        ->attach($data['adHocQuoteDocument']);
                }
            });

            DB::commit();

            Notification::make()
                ->title('Mail Sent Successfully')
                ->success()
                ->send();

            return redirect(AdHocQuoteResource::getUrl());


        } catch (\Exception $exception) {
            Log::emergency("Exception while sending ad hc quote mail " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage())
                ->warning()
                ->send();
        }
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        // TODO: Implement makeFilamentTranslatableContentDriver() method.
    }
}
