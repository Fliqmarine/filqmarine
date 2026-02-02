<?php

namespace App\Http\Livewire\Invoice;

use App\Filament\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Models\InvoiceSplitUp;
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

class SendMail extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public InvoiceSplitUp $invoiceSplitUp;

    public $send_to, $cc_mail, $subject, $content, $media, $split_id;

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function mount($invoiceId)
    {
        $invoice = Invoice::find($invoiceId);
        $this->split_id = $invoiceId;
        $this->invoiceSplitUp = InvoiceSplitUp::find($invoiceId);
        $this->subject = 'Fliqmarine Invoice - '.$invoice->temp_invoice_no;
        $this->send_to = $invoice->client->email ?? '';
        $this->content = 'Dear Client,<br>';
        $this->content .= '     Thanks for awarding the job to Fliq Marine Singapore Pte,<br>';
        $this->content .= '     Please see attached Invoice for the subject Job , Looking forward for your settlement in time.';
    }
    protected function getFormModel(): Model|string|null
    {
        return InvoiceSplitUp::class;
    }

    protected function getFormSchema(): array
    {
        return [
            Group::make()->schema([
                TextInput::make('send_to')->label('Send To')->columnSpan(6),
                TextInput::make('cc_mail')->label('CC')->columnSpan(6),
                TextInput::make('subject')->label('Email Subject')->columnSpan(12),
                RichEditor::make('content')->label('Email Content')->columnSpan(12),
                View::make('forms.invoice-mail-docs')->columnSpan(12),

            ])->columns(12)
        ];
    }
    public function render()
    {
        return view('livewire.invoice.send-mail');
    }

    public function submit()
    {
        $dataMail = $this->form->getState();

        try {
            DB::beginTransaction();
            $invoice_doc = $this->invoiceSplitUp->getMedia('invoice');
            $invoice = $invoice_doc[0]->getUrl();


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
                'invoice' => $invoice,
                'invoice_doc' => $invoice_doc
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
                if ($data['invoice']){
                    $message
                        ->attach($data['invoice']);
                }
            });

            DB::commit();

            Notification::make()
                ->title('Mail Sent Successfully')
                ->success()
                ->send();

            $this->closeModal();
            return redirect(InvoiceResource::getUrl());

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
