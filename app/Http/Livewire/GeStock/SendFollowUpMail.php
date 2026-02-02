<?php

namespace App\Http\Livewire\GeStock;

use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\GeStock;
use App\Models\GeStockDetail;
use App\Models\GeStockFollowUpMail;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\StockFollowUpMail;
use Carbon\Carbon;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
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

    public $geStockId,$reminder_type, $stock;

    public function mount($geStockId, $reminder_type)
    {
        $this->geStockId = $geStockId;
        $this->reminder_type = $reminder_type;
        $this->stock = GeStock::find($geStockId);

        $supplier = $this->stock?->supplier;
        if (is_string($supplier)) {
            $supplier = json_decode($supplier, true);
        }
        $this->send_to = $supplier[0]['EMAIL'] ?? null;

        $vesselRaw = $this->stock?->vessel;
        if (is_string($vesselRaw)) {
            $vesselRaw = json_decode($vesselRaw, true);
        }
        $vesselName = $vesselRaw[0]['NAME'] ?? null;

        if ($vesselName) {

            $vessel = ContactVessel::whereRaw(
                'LOWER(REPLACE(vessel_name, " ", "")) = ?',
                [strtolower(str_replace(' ', '', $vesselName))]
            )->first();

            if ($vessel) {
                $clientId = $vessel->client_id;
                $email = ContactList::where('id', $clientId)->value('email');

                $this->cc_mail = collect([$email, auth()->user()->email])
                    ->filter()
                    ->unique()
                    ->implode(',');
            }
            else {
                $this->cc_mail = auth()->user()->email;
            }
        } else {
            $this->cc_mail = auth()->user()->email;
        }


        if ($this->reminder_type == '1') {

            $vesselRaw = $this->stock?->vessel;

            if (is_string($vesselRaw)) {
                $vesselRaw = json_decode($vesselRaw, true);
            }

            $vesselName = $vesselRaw[0]['NAME'] ?? 'N/A';
            $poNumber       = optional($this->stock)->purchase_order_number ?? 'N/A';
            $stationName    = optional(optional($this->stock)->stationName)->station_code ?? 'N/A';
            $arrivalDateRaw = optional($this->stock)->expected_delivery_date ?? 'N/A';

            $arrivalDate = $arrivalDateRaw ? Carbon::parse($arrivalDateRaw)->format('d-m-Y') : 'N/A';
//
            $supplierRaw = $this->stock?->supplier;

            if (is_string($supplierRaw)) {
                $supplierRaw = json_decode($supplierRaw, true);
            }
            $supplierName = $supplierRaw[0]['NAME'] ?? 'N/A';

//            $noOfPieces     = optional($this->stock->stock)->no_of_pieces ?? 'N/A';
//            $totalWeight    = optional($this->stock->stock)->total_weight ?? 'N/A';
//            $stockEntryNo   = optional($this->stock->stock)->stock_entry_no ?? 'N/A';
//
            $stockDetails = collect();
            $isDangerousGoods = 'No';

            $mainStock = GeStock::whereId($this->stock->id)->first();
            if ($mainStock) {
                $stockEntry = GeStock::whereId($this->stock->id)->first();
                if ($stockEntry) {
                    $stockDetails = GeStockDetail::whereGeStockId($stockEntry->id)->get();

                    $dgCount = $stockDetails->sum('is_dangerous_goods');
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
            $this->content .= "<b>Number of Pieces: </b> 1<br>";
//            $this->content .= "<b>Weight: </b> {$totalWeight}<br>";
//            $this->content .= "<b>Stock No: </b> {$stockEntryNo}<br>";

            $this->content .= "<b>Dimensions:</b><br>";
            if ($stockDetails->count()) {
                foreach ($stockDetails as $detail) {
                    $length = (int)$detail->length ?? '-';
                    $width  = (int)$detail->width ?? '-';
                    $height = (int)$detail->height ?? '-';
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

            $existingFollowUp = GeStockFollowUpMail::where('ge_stock_id', $this->geStockId)->first();
            if ($existingFollowUp && preg_match('/Reminder (\d+)/', $existingFollowUp->reminder, $matches)) {
                $reminderCount = (int)$matches[1] + 1;
            } else {
                $reminderCount = 1;
            }

            $reminderText = "Reminder {$reminderCount}";


            $vesselRaw = $this->stock?->vessel;

            if (is_string($vesselRaw)) {
                $vesselRaw = json_decode($vesselRaw, true);
            }

            $vesselName = $vesselRaw[0]['NAME'] ?? 'N/A';

            if ($vesselName) {
                $vessel = ContactVessel::whereRaw(
                    'LOWER(REPLACE(vessel_name, " ", "")) = ?',
                    [strtolower(str_replace(' ', '', $vesselName))]
                )->first();

                if ($vessel) {
                    $clientId = $vessel->contact_list_id;
                    $client_name = ContactList::where('id', $clientId)->value('name');

                }
            }
            $clientName = $client_name ?? ' ';
//            $stockEntryNo   = optional($this->stock->stock)->stock_entry_no ?? 'N/A';
            $poNumber       = optional($this->stock)->purchase_order_number ?? 'N/A';
            $arrivalDateRaw = optional($this->stock)->expected_delivery_date ?? 'N/A';
//            $entryDateRaw = optional($this->stock->stock)->entry_date;
            $arrivalDate = $arrivalDateRaw ? Carbon::parse($arrivalDateRaw)->format('d-m-Y') : 'N/A';
//            $entryDate = $entryDateRaw ? Carbon::parse($entryDateRaw)->format('d-m-Y') : 'N/A';
            $stationName    = optional(optional($this->stock)->stationName)->station_code ?? 'N/A';
            $stationAddress    = optional(optional($this->stock)->stationName)->address ?? 'N/A';
            $stationCity    = optional(optional($this->stock)->stationName)->city ?? 'N/A';
            $stationCountry    = optional(optional($this->stock)->stationName)->country ?? 'N/A';


            $this->subject = "** {$reminderText} ** Follow-up for {$clientName}, {$poNumber} for MV-{$vesselName}";

            $this->content  = "<p>Dear Supplier,</p>";
            $this->content .= "<p>";
            $this->content .= "<b>Purchase Order Details:</b><br>";
            $this->content .= "<b>Client Name: </b>{$clientName}<br>";
            $this->content .= "<b>Vessel Name: </b>{$vesselName}<br>";
            $this->content .= "<b>Purchase Order No: </b>{$poNumber}<br>";
            $this->content .= "<b>Purchase Order Priority: </b><br>";
//            $this->content .= "<b>Stock No: </b>{$stockEntryNo}<br>";
            $this->content .= "<b>Order Readiness Date: </b><br>";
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

            ])->columns(12)
        ];
    }

    public function submit()
    {
        $data = $this->form->getState();

        if ($this->reminder_type == '2') {

            $followUp = GeStockFollowUpMail::where('ge_stock_id', $this->geStockId)->first();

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
                GeStockFollowUpMail::create([
                    'ge_stock_id' => $this->geStockId,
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
        return view('livewire.ge-stock.send-follow-up-mail');
    }
}
