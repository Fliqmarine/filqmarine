<?php

namespace App\Http\Livewire\Stock;

use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\StockFollowUpMail;
use Carbon\Carbon;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\View;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use LivewireUI\Modal\ModalComponent;

class SendFollowUpMail extends ModalComponent implements HasForms
{
    use InteractsWithForms;

    public $eta, $vessel_name, $subject, $manifest_revision, $revision_doc, $send_to, $cc_mail, $content;

    public $stockId,$reminder_type, $stock;

    public function mount($stockId, $reminder_type)
    {
        $this->stockId = $stockId;
        $this->reminder_type = $reminder_type;
        $this->stock = Stock::find($stockId);

        $this->send_to = $this->stock?->vessel?->email;
        $this->cc_mail = $this->stock?->client?->email;

        $user = \App\Models\User::find(auth()->id());

        $this->cc_mail = collect([
            $this->stock?->client?->email,
            $user?->email,
        ])
            ->filter() // remove null values
            ->implode(',');

        if ($this->reminder_type == '1') {

            $vesselName     = optional($this->stock->vessel)->vessel_name ?? 'N/A';
            $poNumber       = optional($this->stock->stock)->vessel_po_no ?? 'N/A';
            $stationName    = optional(optional($this->stock->stock)->stationName)->name ?? 'N/A';
            $arrivalDateRaw = optional($this->stock->stock)->arrival_date;

            $arrivalDate = $arrivalDateRaw ? Carbon::parse($arrivalDateRaw)->format('d-m-Y') : 'N/A';

            $supplierName   = optional(optional($this->stock->stock)->supplierName)->name ?? 'N/A';
            $noOfPieces     = optional($this->stock->stock)->no_of_pieces ?? 'N/A';
            $totalWeight    = optional($this->stock->stock)->total_weight ?? 'N/A';
            $stockEntryNo   = optional($this->stock->stock)->stock_entry_no ?? 'N/A';

            $stockDetails = collect();
            $isDangerousGoods = 'No';

            $mainStock = Stock::whereId($this->stock->id)->first();
            if ($mainStock) {
                $stockEntry = StockEntry::whereId($this->stock->stock_id)->first();
                if ($stockEntry) {
                    $stockDetails = StockEntryDetail::whereStockEntryId($stockEntry->id)->get();

                    $dgCount = $stockDetails->sum('dg');
                    if ($dgCount > 0) {
                        $isDangerousGoods = 'Yes';
                    }
                }
            }

            $this->subject = strtoupper("MV-{$vesselName}/ {$poNumber} / {$stationName}");

            $this->content  = "<p>Dear Customer,</p>";
            $this->content .= "<p>Stock received on <b>{$arrivalDate}</b> in <b>{$stationName}</b> with the below details:</p>";
            $this->content .= "<p>";
            $this->content .= "<b>Vessel: </b> {$vesselName}<br>";
            $this->content .= "<b>Supplier: </b> {$supplierName}<br>";
            $this->content .= "<b>PO Number: </b> {$poNumber}<br>";
            $this->content .= "<b>Content: </b> Ship Spares In Transit<br>";
            $this->content .= "<b>Number of Pieces: </b> {$noOfPieces}<br>";
            $this->content .= "<b>Weight: </b> {$totalWeight}<br>";
            $this->content .= "<b>Stock No: </b> {$stockEntryNo}<br>";

            $this->content .= "<b>Dimensions:</b><br>";
            if ($stockDetails->count()) {
                foreach ($stockDetails as $detail) {
                    $length = $detail->length ?? '-';
                    $width  = $detail->width ?? '-';
                    $height = $detail->height ?? '-';
                    $this->content .= "{$length} x {$width} x {$height}<br>";
                }
            } else {
                $this->content .= "-<br>";
            }

            $this->content .= "<b>Dangerous Goods: </b> {$isDangerousGoods}<br>";
            $this->content .= "<b>Oversized: </b> No<br>";
            $this->content .= "<b>Non-stackable: </b> No<br>";
            $this->content .= "</p>";
            $this->content .= "<br>";
            $this->content .= "Please do not reply to this email, as your response will not be seen.";
        }

        if ($this->reminder_type == '2') {

            $existingFollowUp = StockFollowUpMail::where('stock_id', $this->stockId)->first();
            if ($existingFollowUp && preg_match('/Reminder (\d+)/', $existingFollowUp->reminder, $matches)) {
                $reminderCount = (int)$matches[1] + 1;
            } else {
                $reminderCount = 1;
            }

            $reminderText = "Reminder {$reminderCount}";

            $vesselName     = optional($this->stock->vessel)->vessel_name ?? 'N/A';
            $clientName = optional($this->stock->client)->name ?? 'N/A';
            $stockEntryNo   = optional($this->stock->stock)->stock_entry_no ?? 'N/A';
            $poNumber       = optional($this->stock->stock)->vessel_po_no ?? 'N/A';
            $arrivalDateRaw = optional($this->stock->stock)->arrival_date;
            $entryDateRaw = optional($this->stock->stock)->entry_date;
            $arrivalDate = $arrivalDateRaw ? Carbon::parse($arrivalDateRaw)->format('d-m-Y') : 'N/A';
            $entryDate = $entryDateRaw ? Carbon::parse($entryDateRaw)->format('d-m-Y') : 'N/A';
            $stationName    = optional(optional($this->stock->stock)->stationName)->name ?? 'N/A';
            $stationAddress    = optional(optional($this->stock->stock)->stationName)->address ?? 'N/A';
            $stationCity    = optional(optional($this->stock->stock)->stationName)->city ?? 'N/A';
            $stationCountry    = optional(optional($this->stock->stock)->stationName)->country ?? 'N/A';


            $this->subject = "** {$reminderText} ** Follow-up for {$clientName}, {$poNumber} for MV-{$vesselName} - {$stockEntryNo}";

            $this->content  = "<p>Dear Supplier,</p>";
            $this->content .= "<p>";
            $this->content .= "<b>Purchase Order Details:</b><br>";
            $this->content .= "<b>Client Name: </b>{$clientName}<br>";
            $this->content .= "<b>Vessel Name: </b>{$vesselName}<br>";
            $this->content .= "<b>Purchase Order No: </b>{$poNumber}<br>";
            $this->content .= "<b>Purchase Order Priority: </b><br>";
            $this->content .= "<b>Stock No: </b>{$stockEntryNo}<br>";
            $this->content .= "<b>Order Readiness Date: </b>{$entryDate}<br>";
            $this->content .= "<b>Delivery date: </b>{$arrivalDate}<br>";
            $this->content .= "<b>Hub Location: </b> {$stationName}<br>";
            $this->content .= "</p>";

            $this->content .= "<p><b>Delivery Address:</b><br>
                                {$stationName}<br>
                                {$stationAddress}<br>
                                {$stationCity}<br>
                                {$stationCountry}<br></p>";

            $this->content .= "<p>Kindly reply to this message and confirm:<br>
                                • Estimated readiness date of the shipment<br>
                                • Delivery date to the Fliq warehouse<br>
                                • Tracking details (once available)<br>
                                • Package details – number of packages, weight, dimensions, and customs value</p>";

            $this->content .= "<p><b>Delivery Instructions:</b><br>
                                • All deliveries must be accompanied by the commercial invoice and packing list.<br>
                                • Each package must be clearly labeled with the vessel name and PO number.<br>
                                • For Dangerous Goods, the shipment must be accompanied by the MSDS, and prior approval must be obtained from Fliqmarine before arranging delivery to our hub.</p>";

        }
    }


    protected function getFormSchema(): array
    {
        return [
            Group::make()->schema([
//                TextInput::make('stockId')->label('ETA'),
//                TextInput::make('reminder_type')->label('Reminder Type'),
                TextInput::make('send_to')->label('Send To')->autocomplete(true)->columnSpan(6),
                TextInput::make('cc_mail')->label('CC')->columnSpan(6),
                TextInput::make('subject')->label('Email Subject')->columnSpan(12)->reactive(),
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
//                SpatieMediaLibraryFileUpload::make('media')->label('Attachment')
//                    ->collection('manifest_mail_doc')
//                    ->placeholder('Upload')
//                    ->columnSpan(8),

            ])->columns(12)
        ];
    }

    public function submit()
    {
        $data = $this->form->getState();

        if ($this->reminder_type == '2') {

            $followUp = StockFollowUpMail::where('stock_id', $this->stockId)->first();

            if ($followUp) {

                preg_match('/Reminder (\d+)/', $followUp->reminder, $matches);
                $currentReminder = isset($matches[1]) ? (int)$matches[1] : 1;
                $newReminder = 'Reminder ' . ($currentReminder + 1);

                $followUp->reminder = $newReminder;
                $followUp->reminder_date = Carbon::now();
                $followUp->send_to = $data['send_to'];
                $followUp->cc_mail = $data['cc_mail'];
                $followUp->subject = $data['subject'];
                $followUp->content = $data['content'];
                $followUp->user_id = auth()->user()->id;
                $followUp->save();
            } else {
                StockFollowUpMail::create([
                    'stock_id' => $this->stockId,
                    'reminder' => 'Reminder 1',
                    'reminder_date' => Carbon::now(),
                    'send_to' => $data['send_to'],
                    'cc_mail' => $data['cc_mail'],
                    'subject' => $data['subject'],
                    'content' => $data['content'],
                    'user_id' => auth()->user()->id,
                ]);
            }
        }

        $toEmails = array_map('trim', explode(',', $data['send_to'] ?? ''));
        $ccEmails = array_map('trim', explode(',', $data['cc_mail'] ?? ''));

        Mail::send('pages.email.stock.follow-up-mail-1', $data, function ($message)
//        use ($data)
        use ($data, $toEmails, $ccEmails)
        {
//            $message->to(['itdevelopment@fliqmarine.com','Jayapriya@fliqmarine.com','rj@fliqmarine.com'], config('app.name'))
            $message->to($toEmails, config('app.name'))
                    ->cc($ccEmails)
                ->subject($this->subject);
        });

        Notification::make()->title('Mail Sent Successfully')->color('success')->send();
    }

    public function render()
    {
        return view('livewire.stock.send-follow-up-mail');
    }

    public static function modalMaxWidth(): string
    {
        return '2xl';
    }
}
