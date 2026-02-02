<?php

namespace App\Http\Livewire\Quote;

use App\Enums\ManifestStatus;
use App\Enums\ModeArrival;
use App\Enums\QuoteRequestStatus;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Filament\Pages\ManifestList;
use App\Filament\Pages\QuoteConfirm;
use App\Filament\Pages\QuoteFollowup;
use App\Helpers\Helper;
use App\Models\AirportCode;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Currency;
use App\Models\CurrencyRate;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\ManifestRevision;
use App\Models\QuoteRequest;
use App\Models\QuoteRequestDetail;
use App\Models\QuoteTariff;
use App\Models\QuoteTariffCharge;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\TariffTemplate;
use App\Models\TariffTemplateDetail;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Support\Contracts\TranslatableContentDriver;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use LivewireUI\Modal\ModalComponent;

class Edit extends ModalComponent implements HasTable, HasForms
{
    use InteractsWithForms;
    use InteractsWithTable;

    public QuoteRequest $quoteRequest;
    public $client_id, $vessel_id, $station_id, $service_required, $origin_airport_code, $destination_airport_code,
        $vessel_eta, $vessel_etd, $comment, $linkRef;

    public $tariff_template, $total_kg, $total_orders, $total_hub_price, $total_hub_rate, $quoteCharge, $total_client_rate, $total_client_price, $quote_tariff_profit;

    public $isShowHubPrice = false, $isShowClientPrice = false, $isHubPriceDisabled = false, $isClientPriceDisabled = false, $isTariffNameDisabled = false;

    public $tariff_details = [], $calculation_rule, $hub_rate, $hub_price;

    public $consignee, $address, $email, $telephone, $notify_party, $country, $airport_code, $agent_instruction, $customer_po_ref;

    public $vendor_name, $vendor_currency, $purchase_amount, $vendor_usd_amount, $vendor_po;

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function mount($quotationId)
    {

        $this->quoteRequest = QuoteRequest::find($quotationId);
        $this->client_id = $this->quoteRequest->client_id;
        $this->vessel_id = $this->quoteRequest->vessel_id;
        $this->station_id = $this->quoteRequest->station_id;
        $this->service_required = $this->quoteRequest->service_required;
        $this->vessel_eta = $this->quoteRequest->vessel_eta;
        $this->vessel_etd = $this->quoteRequest->vessel_etd;
        $this->origin_airport_code = $this->quoteRequest->origin_airport_code;
        $this->destination_airport_code = $this->quoteRequest->destination_airport_code;
        $this->comment = $this->quoteRequest->comment;
        $this->tariff_template = $this->quoteRequest->tariff_template_id;

        $this->quoteCharge = QuoteTariffCharge::whereQuoteId($this->quoteRequest->id)->first();
        $quoteTariffs = QuoteTariff::whereQuoteId($this->quoteRequest->id)->get();
        $this->total_kg = $this->quoteCharge->hub_total_kg ?? null;
        $this->total_orders = $this->quoteCharge->hub_no_of_orders ?? null;

        $quoteStockIds = QuoteRequestDetail::whereQuoteRequestId($this->quoteRequest->id)->pluck('stock_entry_id')->toArray();
        if (!$this->total_kg) {
            $this->total_kg = StockEntry::whereIn('id', $quoteStockIds)->sum('total_weight');
        }

        if (!$this->total_orders) {
            $this->total_orders = StockEntry::whereIn('id', $quoteStockIds)->count();
        }

        if ($this->quoteRequest->status == QuoteRequestStatus::HubPending) {
            $this->isShowHubPrice = true;
        } elseif ($this->quoteRequest->status == QuoteRequestStatus::HubTariff) {
            $this->isShowHubPrice = true;
            $this->isHubPriceDisabled = true;
        } elseif ($this->quoteRequest->status == QuoteRequestStatus::HubTariffApproved) {
            $this->isShowHubPrice = true;
            $this->isHubPriceDisabled = true;
            $this->isShowClientPrice = true;
        } elseif ($this->quoteRequest->status == QuoteRequestStatus::ClientTariff) {
            $this->isShowHubPrice = false;
            $this->isShowClientPrice = true;
            $this->isClientPriceDisabled = true;
            $this->isHubPriceDisabled = true;
        } elseif ($this->quoteRequest->status == QuoteRequestStatus::ClientTariffApproved) {
            $this->isShowHubPrice = true;
            $this->isShowClientPrice = true;
            $this->isClientPriceDisabled = true;
            $this->isHubPriceDisabled = true;
        }

        if ($this->quoteRequest->status != QuoteRequestStatus::HubPending) {
            foreach ($quoteTariffs as $quoteTariff) {
//            $this->quoteTariffId[] = $quoteTariff->id;
//            $this->tariffList[] =  $quoteTariff->id;

                $this->tariff_details[] = [
                    'quote_tariff_id' => $quoteTariff->id,
                    'tariff_id' => $quoteTariff->tariff_id,
                    'calculation_rule' => $quoteTariff->tariff->calculation_rule ?? null,
                    'tariff_name' => $quoteTariff->tariff_name,
                    'hub_rate' => $quoteTariff->hub_rate,
                    'hub_price' => $quoteTariff->hub_amount,
                    'client_rate' => $quoteTariff->client_rate,
                    'client_price' => $quoteTariff->client_amount
                ];
            }

            $this->total_hub_price = $this->quoteCharge->total_hub_price ?? 0;
            $this->total_client_price = $this->quoteCharge->total_client_price ?? 0;
            $profit = $this->total_client_price - $this->total_hub_price;
            $this->quote_tariff_profit = $this->total_hub_price ? ($profit * 100) / $this->total_hub_price .' %' : 0 .' %';
            $this->isTariffNameDisabled = true;
        }
        $this->tariffCalculation();

    }

    public function render()
    {
        return view('livewire.quote.edit');
    }

    public function updated($value)
    {
        if ($value == 'tariff_template') {
            $this->tariff_details = [];

            $tariffListDetails = TariffTemplateDetail::whereTariffTemplateId($this->tariff_template)->get();
            foreach ($tariffListDetails as $tariffListDetail) {
                $this->tariff_details[] = [
                    'quote_tariff_id' => null,
                    'tariff_id' => $tariffListDetail->tariff->id,
                    'calculation_rule' => $tariffListDetail->tariff->calculation_rule,
                    'tariff_name' => $tariffListDetail->tariff->name,
                    'hub_rate' => Helper::getHubTariffRate($this->station_id, $this->tariff_template, $tariffListDetail->tariff->id),
                    'hub_price' => Helper::getHubTariffPrice($this->station_id, $this->tariff_template, $tariffListDetail->tariff->id),
                    'client_rate' => Helper::getClientTariffRate($this->station_id, $this->tariff_template, $tariffListDetail->tariff->id, $this->client_id),
                    'client_price' => Helper::getClientTariffPrice($this->station_id, $this->tariff_template, $tariffListDetail->tariff->id, $this->client_id)
                ];
            }
            $this->tariffCalculation();
        }

        if (in_array($value, ['total_kg', 'total_orders'])) {
            $this->tariffCalculation();
        }

        if (str_contains($value, 'hub_rate') or str_contains($value, 'client_rate') or str_contains($value, 'hub_price') or str_contains($value, 'client_price')) {
            $this->tariffCalculation();
        }

        if ($value === 'purchase_amount' or $value === 'vendor_currency') {
            $purchase_amount = $this->purchase_amount;
            $vendor_currency = $this->vendor_currency;
            if ($purchase_amount and $vendor_currency) {
                $currencyRate = CurrencyRate::whereQuoteCurrency($vendor_currency)->first();
                $convertionRate = $currencyRate->convertion_rate ?? 1;
                $this->vendor_usd_amount = $purchase_amount * $convertionRate;
            } else {
                $this->vendor_usd_amount = null;
            }
        }

    }

    public function tariffCalculation()
    {
        $this->total_hub_rate = 0;
        $this->total_hub_price = 0;
        $this->total_client_rate = 0;
        $this->total_client_price = 0;

        foreach ($this->tariff_details as $key => $tariff_detail) {
            $rule = $tariff_detail['calculation_rule'];
            $hub_rate = $tariff_detail['hub_rate'];
            $client_rate = $tariff_detail['client_rate'];
            $hub_price = $tariff_detail['hub_price'];
            $client_price = $tariff_detail['client_price'];
            if (!$hub_rate){
                $hub_rate = 0;
            }
            if (!$client_rate){
                $client_rate = 0;
            }

            if ($rule == 1) {
                if ($this->total_kg) {
                    $this->tariff_details[$key]['hub_price'] = $hub_rate * $this->total_kg;
                    $this->tariff_details[$key]['client_price'] = $client_rate * $this->total_kg;
                }
            }
            elseif ($rule == 2) {
                if ($this->total_orders) {
                    $this->tariff_details[$key]['hub_price'] = $hub_rate * $this->total_orders;
                    $this->tariff_details[$key]['client_price'] = $client_rate * $this->total_orders;
                }
            } else {
                $this->tariff_details[$key]['hub_price'] = $hub_price;
                $this->tariff_details[$key]['client_price'] = $client_price;
            }
//            dd($this->tariff_details);
            $this->total_hub_rate += $this->tariff_details[$key]['hub_rate'] ?: 0;
            $this->total_hub_price += $this->tariff_details[$key]['hub_price'];
            $this->total_client_rate += $this->tariff_details[$key]['client_rate'] ?: 0;
            $this->total_client_price += $this->tariff_details[$key]['client_price'];

            $profit = $this->total_client_price - $this->total_hub_price;
            if ($this->total_hub_price > 0) {
                $this->quote_tariff_profit = round(($profit * 100) / $this->total_hub_price, 2) .' % ( '.$profit.' )';
            }

        }

    }

    protected function getQuoteFormModel(): string
    {
        return QuoteRequest::class;
    }

    protected function getQuoteFormSchema(): array
    {
        return [
            Fieldset::make('quote_request_details')->label('Quote Request Details')->schema([
                Select::make('client_id')->reactive()
                    ->relationship('clientName', 'name', fn(Builder $query) => $query->where('group_id', 1))
                    ->searchable()
                    ->preload()->disabled()
                    ->required()->columnSpan(2),
                Select::make('vessel_id')->multiple()->reactive()->placeholder('Search')->disabled()
                    ->options(ContactVessel::all()->pluck('vessel_detail', 'id'))->label('Vessel')
                    ->searchable()->columnSpan(2)->required(),
                Select::make('station_id')->label('Station')->required()->reactive()->disabled()
                    ->relationship('stationName', 'station_code',
                        fn(Builder $query) => $query->whereIn('group_id', [2, 3, 4, 5, 6])->whereNotNull('station_code'))
                    ->preload()->placeholder('Select')
                    ->searchable()
                    ->columnSpan(2),
                Select::make('service_required')->multiple()->label('Mode of Transport')->disabled()->required()
                    ->options(ModeArrival::asSelectArray())->searchable()->columnSpan(2),
                DatePicker::make('vessel_eta')->label('Activation Date')->columnSpan(2)->closeOnDateSelection()->disabled(),
                DatePicker::make('vessel_etd')->label('Deadline Date')->columnSpan(2)->closeOnDateSelection()->required()->disabled(),
                Select::make('origin_airport_code')->disabled()
                    ->relationship('originAirport', 'airport_code', fn(Builder $query) => $query)
                    ->searchable()
                    ->getOptionLabelFromRecordUsing(fn(AirportCode $record) => $record->airport_code_name)
                    ->columnSpan(2),
                Select::make('destination_airport_code')->disabled()
                    ->relationship('destinationAirport', 'airport_code', fn(Builder $query) => $query)
                    ->searchable()
                    ->getOptionLabelFromRecordUsing(fn(AirportCode $record) => $record->airport_code_name)
                    ->required()->columnSpan(2),
                Textarea::make('comment')->label('Comments / Remarks')->columnSpan(6)->rows(2)->disabled()
            ])->columns(12),
            Group::make()->schema([
                Fieldset::make('consignee_details')->label('Consignee Details')->schema([

                    Group::make()->schema([
                        Select::make('consignee')->label('Consignee')->required()->reactive()
                            ->relationship('consigneeName', 'name', fn(Builder $query) => $query)
                            ->preload()->placeholder('Select')
                            ->searchable()
                            ->afterStateUpdated(function (callable $get, callable $set) {
                                $consignee = $get('consignee');
                                if ($consignee) {
                                    $contactList = ContactList::find($consignee);
                                    $set('country', $contactList->country);
                                    $set('airport_code', $contactList->airport_code);
                                    $set('address', $contactList->address);
                                    $set('email', $contactList->email);
                                    $set('telephone', $contactList->telephone_no);
                                    $set('notify_party', $contactList->notify_party);
                                } else {
                                    $set('country', null);
                                    $set('airport_code', null);
                                    $set('address', null);
                                    $set('email', null);
                                    $set('telephone', null);
                                    $set('notify_party', null);
                                }
                            })
                            ->getOptionLabelFromRecordUsing(function (ContactList $record) {
                                $airport_code = '';
                                if ($record->airport_code) {
                                    $airport_code = $record->airPortCodeList->airport_code ?? '';
                                }
                                $result = $record->name . ' - ' . $record->email . ' <span style="float: right">' . $airport_code . '</span>';
                                $result .= '<br><small>' . $record->address . '</small>';
                                return $result;
                            })->allowHtml()
                            ->columnSpan(4),
                        TextInput::make('country')->disabled()->columnSpan(2),
                        Select::make('airport_code')
                            ->relationship('destinationAirport', 'airport_code', function (Builder $query, callable $get) {
                                if ($get('country')) {
                                    return $query->whereCountryName($get('country'));
                                }
                                return $query;
                            })->preload()
                            ->searchable()
                            ->getOptionLabelFromRecordUsing(fn(AirportCode $record) => $record->airport_code_name)
                            ->required()->columnSpan(2)
                    ])->columnSpan(8)->columns(8),

                    Group::make()->schema([
                        Textarea::make('address')->rows(5)
                    ])->columnSpan(3),

                    Group::make()->schema([
                        TextInput::make('email'),
                        TextInput::make('telephone'),
                    ])->columnSpan(2),

                    Group::make()->schema([
                        Textarea::make('notify_party')->rows(5)
                    ])->columnSpan(3),


                ])->columnSpan(8)->columns(8),

                Fieldset::make('vendor_details')->label('Vendor Details')->schema([
                    TextInput::make('vendor_name')->columnSpan(6),
                    TextInput::make('vendor_po')->columnSpan(4),
                    TextInput::make('purchase_amount')->columnSpan(2)->reactive(),
                    Select::make('vendor_currency')->searchable()->label('Currency')->preload()->required()->reactive()
                        ->relationship('currencyName', 'name', fn(Builder $query) => $query)
                        ->getOptionLabelFromRecordUsing(fn(Currency $record) => $record->currency_detail)
                        ->placeholder('Select')
                        ->columnSpan(4),
                    TextInput::make('vendor_usd_amount')->disabled()->columnSpan(2)->reactive(),
                ])->columnSpan(4)->columns(6),

                Fieldset::make('instructions')->label('Instructions')->schema([
                    Textarea::make('agent_instruction')->rows(2)->columnSpan(4),
                    TextInput::make('customer_po_ref')->columnSpan(2),
                ])->columnSpan(8)->columns(6),

            ])->columns(12)->visible(function () {
                if ($this->quoteRequest->status == QuoteRequestStatus::ClientTariffApproved) {
                    return true;
                }
                return false;
            })
        ];
    }

    protected function getTariffFormSchema(): array
    {
        return [
            Group::make()->schema([
                Fieldset::make('quote_tariff_details')->label('Quote Tariff Details')->schema([
                    Select::make('tariff_template')->label('Tariff Template')->searchable()->reactive()
                        ->options(TariffTemplate::whereIn('mode_of_transport', $this->service_required)->pluck('name', 'id'))
                        ->columnSpan(2)->disabled(function () {
                            if ($this->quoteRequest->status == QuoteRequestStatus::HubPending) {
                                return false;
                            }
                            return true;
                        }),
                    TextInput::make('total_kg')->columnSpan(2)->reactive()->disabled(function () {
                        if ($this->quoteRequest->status == QuoteRequestStatus::HubPending) {
                            return false;
                        }
                        return true;
                    }),
                    TextInput::make('total_orders')->columnSpan(2)->reactive()->disabled(function () {
                        if ($this->quoteRequest->status == QuoteRequestStatus::HubPending) {
                            return false;
                        }
                        return true;
                    }),
                    TableRepeater::make('tariff_details')->schema([
                        Hidden::make('quote_tariff_id'),
                        Hidden::make('tariff_id'),
                        Hidden::make('calculation_rule'),
                        TextInput::make('tariff_name')->label('Tariff')->disabled($this->isTariffNameDisabled),
                        TextInput::make('hub_rate')->label('Buying')
                            ->disabled($this->isHubPriceDisabled)->visible($this->isShowHubPrice),
                        TextInput::make('hub_price')->label('Hub Price')->disabled($this->isHubPriceDisabled)->visible($this->isShowHubPrice),
                        TextInput::make('client_rate')->label('Selling')->disabled($this->isClientPriceDisabled)->visible($this->isShowClientPrice),
                        TextInput::make('client_price')->label('Client Price')->disabled($this->isClientPriceDisabled)->visible($this->isShowClientPrice),
                    ])->orderable(false)->columnSpan(6)->reactive()->disableItemCreation(function () {
                        if ($this->quoteRequest->status == QuoteRequestStatus::HubPending) {
                            return false;
                        }
                        return true;
                    })->disableItemDeletion(function () {
                        if ($this->quoteRequest->status == QuoteRequestStatus::HubPending) {
                            return false;
                        }
                        return true;
                    }),
                    Group::make()->schema([
                        Group::make()->columnSpan(3),
                        TextInput::make('total_hub_price')->label('Total Hub Price')->visible($this->isShowHubPrice)
                            ->inlineLabel()->disabled()->columnSpan(3)->mask(fn (TextInput\Mask $mask) => $mask
                                ->numeric() // Append or remove zeros at the end of the number.
                                ->padFractionalZeros() // Pad zeros at the end of the number to always maintain the maximum number of decimal places.
                                ->thousandsSeparator(',') // Add a separator for thousands.
                            ),
                        Group::make()->columnSpan(3),
                        TextInput::make('total_client_price')->label('Total Client Price')->visible($this->isShowClientPrice)
                            ->inlineLabel()->disabled()->columnSpan(3)->mask(fn (TextInput\Mask $mask) => $mask
                                ->numeric() // Append or remove zeros at the end of the number.
                                ->padFractionalZeros() // Pad zeros at the end of the number to always maintain the maximum number of decimal places.
                                ->thousandsSeparator(',') // Add a separator for thousands.
                            ),
                        Group::make()->columnSpan(3),
                        TextInput::make('quote_tariff_profit')->label('Profit (%)')->visible($this->isShowHubPrice)
                            ->inlineLabel()->disabled()->columnSpan(3),
                    ])->columnSpan(6)->columns(6)
                ])->columns(6)->columnSpan(6),
            ])->columns(12)
        ];
    }

    protected function getForms(): array
    {
        return [
            'quoteForm' => $this->makeForm()
                ->schema($this->getQuoteFormSchema())
                ->model($this->quoteRequest),
            'tariffForm' => $this->makeForm()
                ->schema($this->getTariffFormSchema())
                ->model($this->quoteRequest),
        ];
    }

    protected function getTableQuery(): Builder|Relation
    {
        return QuoteRequestDetail::whereQuoteRequestId($this->quoteRequest->id);
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('stock.vesselName.vessel_name')->label('Vessel'),

            TextColumn::make('stock.stock_entry_no')->label('Stock ID'),

            TextColumn::make('stock.stationName.station_code')->label('Station'),

            TextColumn::make('stock.arrival_date')->label('Date')->date('d-m-Y'),

            TextColumn::make('stock.supplierName.name')->label('Supplier'),

            TextColumn::make('stock.vessel_po_no')->label('PO NO'),

            TextColumn::make('stock.no_of_pieces')->label('PKGS'),

            TextColumn::make('stock.total_weight')->label('Weight (KGS)'),

            TextColumn::make('stock.cargo_value')->suffix(function (QuoteRequestDetail $record) {
                $code = $record->stock->currencyName->code ?? ' ';
                return ' ' . $code;
            })->formatStateUsing(function (QuoteRequestDetail $record) {
                $cargoValue = number_format($record->stock->cargo_value,'2') ?? ' ';
                return $cargoValue;
            })->label('Value')->default(0),

            BadgeColumn::make('stock.status')->label('Stock Status')
                ->colors([
                    'success',
                    'danger' => fn($state): bool => $state === StockEntryStatus::SHIPPED,
                    'warning' => fn($state): bool => $state === [StockEntryStatus::TRANSIT, StockEntryStatus::InProcess, StockStatus::CustomClearance],
                    'primary' => fn($state): bool => $state === StockEntryStatus::QuoteRequested,
                ]),
        ];
    }

    public function submit()
    {
        try {
            DB::beginTransaction();

            $quoteRequest = QuoteRequest::find($this->quoteRequest->id);
            if ($this->quoteCharge) {
                $quote_charge = QuoteTariffCharge::find($this->quoteCharge->id);
                $quote_charge->total_client_price = $this->total_client_price;
                $quote_charge->total_client_rate = $this->total_client_rate;

            } else {
                $quote_charge = new QuoteTariffCharge();
                $quote_charge->quote_id = $quoteRequest->id;
                $quote_charge->hub_total_kg = $this->total_kg;
                $quote_charge->hub_no_of_orders = $this->total_orders;
                $quote_charge->total_hub_price = $this->total_hub_price;
                $quote_charge->total_hub_rate = $this->total_hub_rate;
                $quote_charge->client_total_kg = $this->total_kg;
                $quote_charge->client_no_of_orders = $this->total_orders;
            }
            $quote_charge->save();

            if ($quoteRequest->status === QuoteRequestStatus::HubPending) {
                // Adding Quote Tariff Details
                foreach ($this->tariff_details as $key => $tariff) {
                    $quoteTariff = new QuoteTariff();
                    $quoteTariff->quote_id = $quoteRequest->id;
                    $quoteTariff->tariff_id = $this->tariff_details[$key]['tariff_id'] ?? null;
                    $quoteTariff->quote_tariff_charge_id = $quote_charge->id;
                    $quoteTariff->tariff_name = $this->tariff_details[$key]['tariff_name'];
                    $quoteTariff->hub_rate = $this->tariff_details[$key]['hub_rate'];
                    $quoteTariff->hub_amount = $this->tariff_details[$key]['hub_price'];
                    $quoteTariff->client_rate = $this->tariff_details[$key]['client_rate'];
                    $quoteTariff->client_amount = $this->tariff_details[$key]['client_price'];
                    $quoteRequest->tariff_template_id = $this->tariff_template;
                    $quoteTariff->save();
                }
            }
            elseif ($quoteRequest->status === QuoteRequestStatus::HubTariffApproved) {
                // updating Quote Tariff Details
                foreach ($this->tariff_details as $key => $tariff) {

                    $quoteTariff = QuoteTariff::find($this->tariff_details[$key]['quote_tariff_id']);
                    $quoteTariff->client_rate = $this->tariff_details[$key]['client_rate'];
                    $quoteTariff->client_amount = $this->tariff_details[$key]['client_price'];
                    $quoteTariff->save();
                }
            }
            elseif ($quoteRequest->status === QuoteRequestStatus::ClientTariffApproved) {

                $quoteRequest->vendor_name = $this->vendor_name;
                $quoteRequest->currency = $this->vendor_currency;
                $quoteRequest->purchase_amount = $this->purchase_amount;
                $quoteRequest->usd_amount = $this->vendor_usd_amount;
                $quoteRequest->vendor_po = $this->vendor_po;

                // Manifest Creation
                $unique_code = Helper::getManifestNumber();
                $mailToken = Str::random(60);

                $manifest = new Manifest();
                $manifest->manifest_code = $unique_code;
                $manifest->client_id = $quoteRequest->client_id;
                $manifest->vessel_id = $quoteRequest->vessel_id;
                $manifest->quote_id = $quoteRequest->id;
                $manifest->station_code = $quoteRequest->station_id;
                $manifest->consignee_id = $this->consignee;
                $manifest->consignee_airport_code = $this->destination_airport_code;
                $manifest->activation = $quoteRequest->vessel_eta;
                $manifest->deadline = $quoteRequest->vessel_etd;
                $manifest->mode_of_arrival = (array)$quoteRequest->service_required[0];
                $manifest->is_quote_request = 1;
                $manifest->agent_instruction = $this->agent_instruction;
                $manifest->customer_po_ref = $this->customer_po_ref;
                $manifest->status = ManifestStatus::ManifestCreated;
                $manifest->notify_party = $this->notify_party;
                $manifest->mail_pdf_token = $mailToken;
                $manifest->created_by = auth()->id();
                $manifest->save();

                $quoteRequestDetails = QuoteRequestDetail::whereQuoteRequestId($this->quoteRequest->id)->get();

                foreach ($quoteRequestDetails as $quoteRequestDetail) {
                    $val = $quoteRequestDetail->stock_entry_id;
                    $vessel = StockEntry::find($val);

                    $manifest_details = new ManifestDetail();
                    $manifest_details->manifest_id = $manifest->id;
                    $manifest_details->contact_vessel_id = $vessel->vessel ?? null;
                    $manifest_details->contact_list_id = $quoteRequest->client_id;
                    $manifest_details->stock_entry_id = $val;
                    $manifest_details->save();

                    // status update
                    $stock_entry = StockEntry::find($val);
                    $stock_entry->status = StockEntryStatus::InProcess;
                    $stock_entry->save();
                    // Stock History update
                    $stockExist = Stock::whereStockId($val)->whereStatus(StockStatus::QuoteRequestCreated)->first();

                    if ($stockExist) {
                        $stock = Stock::find($stockExist->id);
                        $stock->manifest_id = $manifest->id;
                        $stock->stock_status = $stock_entry->status;
                        $stock->consignee_id = $manifest->consignee_id;
                        $stock->destination_station_id = $manifest->consignee_details->id;
                        $stock->status = StockStatus::ManifestCreated;
                        $stock->save();
                    }
                }
                $this->storeManifestPdf($manifest->id);

            }

            $message = 'Quote Updated Successfully';

            if ($quoteRequest->status === QuoteRequestStatus::HubPending) {
                if (auth()->user()->hasRole('Agent')) {
                    $quoteRequest->status = QuoteRequestStatus::HubTariff;
                    $message = 'Hub Tariff Updated Successfully';
                } else {
                    $quoteRequest->status = QuoteRequestStatus::HubTariffApproved;
                    $message = 'Hub Tariff Approved Successfully';
                }
            } elseif ($quoteRequest->status === QuoteRequestStatus::HubTariff) {
                $quoteRequest->status = QuoteRequestStatus::HubTariffApproved;
                $message = 'Hub Tariff Approved Successfully';
            } elseif ($quoteRequest->status === QuoteRequestStatus::HubTariffApproved) {
                $quoteRequest->status = QuoteRequestStatus::ClientTariff;
                $message = 'Client Tariff Updated Successfully';
            } elseif ($quoteRequest->status === QuoteRequestStatus::ClientTariff) {

                $existingStockIds = QuoteRequestDetail::whereQuoteRequestId($this->quoteRequest->id)->pluck('stock_entry_id')->toArray();
                $existingQuoteIds = QuoteRequestDetail::whereIn('stock_entry_id', $existingStockIds)->pluck('quote_request_id')->toArray();
                QuoteRequest::whereNotIn('status', [QuoteRequestStatus::ClientTariffApproved, QuoteRequestStatus::ManifestCreated, QuoteRequestStatus::QuoteCancelled])
                    ->where('id', '!=', $this->quoteRequest->id)
                    ->whereIn('id', $existingQuoteIds)
                    ->update([
                        'status' => QuoteRequestStatus::QuoteCancelled
                    ]);
                foreach ($existingStockIds as $existingStockId) {

                    // status update
                    $stock_entry = StockEntry::find($existingStockId);
                    $stock_entry->status = StockEntryStatus::QuoteRequested;
                    $stock_entry->save();

                    // Stock History update
                    $stockExist = Stock::whereStockId($existingStockId)->whereStatus(StockStatus::StockCreated)->first();

                    if ($stockExist) {
                        $stock = Stock::find($stockExist->id);
                        $stock->quote_id = $this->quoteRequest->id;
                        $stock->stock_status = $stock_entry->status;
                        $stock->status = StockStatus::QuoteRequestCreated;
                        $stock->save();
                    }
                }

                $quoteRequest->status = QuoteRequestStatus::ClientTariffApproved;
                $message = 'Quote Approved Successfully';
            } elseif ($quoteRequest->status === QuoteRequestStatus::ClientTariffApproved) {
                $quoteRequest->status = QuoteRequestStatus::ManifestCreated;
                $message = 'Manifest Created Successfully';
            }

            $quoteRequest->save();
            DB::commit();

            Notification::make()
                ->title($message)
                ->success()
                ->send();

            $this->closeModal();

            if ($quoteRequest->status === QuoteRequestStatus::ClientTariffApproved) {
                return redirect(QuoteConfirm::getUrl());
            }elseif ($quoteRequest->status === QuoteRequestStatus::ManifestCreated) {
                return redirect(ManifestList::getUrl());
            } else {
                return redirect(QuoteFollowup::getUrl());
            }
        } catch (\Exception $exception) {
            Log::emergency("Exception while updating Tariff " . $exception->getMessage() . " on line " . $exception->getLine());

            Notification::make()
                ->title($exception->getMessage() . " on line " . $exception->getLine())
                ->warning()
                ->send();
        }


    }

    function storeManifestPdf($id)
    {
        $manifest = Manifest::find($id);
        $manifest_details = ManifestDetail::whereManifestId($id)->get();
        $manifest_detail_stock = ManifestDetail::whereManifestId($id)->first();
        $stock = StockEntry::whereId($manifest_detail_stock->stock_entry_id)->first();
        $stock_details = StockEntryDetail::whereStockEntryId($stock->id)->get();
        $totalPcs = 0;
        $totalWeight = 0;
        $totalCargoValue = 0;
        foreach ($manifest_details as $manifest_detail) {
            $stocks = StockEntry::whereId($manifest_detail->stock_entry_id)->first();
            $totalPcs += $stocks->no_of_pieces;
            $totalWeight += $stocks->total_weight;
            $totalCargoValue += (int)$stocks->cargo_value;
        }
        $getStockId = ManifestDetail::whereManifestId($id)->pluck('stock_entry_id')->toArray();
        $sD = StockEntryDetail::whereIn('stock_entry_id', $getStockId)->get();
        if (count($sD) > 0 and count($sD) <= 10) {
            $pageSizePackage = 1 * 1200;
        } elseif (count($sD) > 10 and count($sD) <= 25) {
            $pageSizePackage = 2 * 1200;
        } elseif (count($sD) > 25 and count($sD) <= 40) {
            $pageSizePackage = 3 * 1200;
        } else {
            $pageSizePackage = 1 * 1200;
        }
        $manifest_revisions = ManifestRevision::whereManifestId($id)->get();

        $data = [
            'page_tile' => 'Manifest',
            'manifest' => $manifest,
            'manifest_details' => $manifest_details,
            'stock' => $stock,
            'stock_details' => $stock_details,
            'totalPcs' => $totalPcs,
            'totalWeight' => $totalWeight,
            'totalCargoValue' => $totalCargoValue,
            'sDs' => $sD,
            'pageSizePackage' => $pageSizePackage,
            'manifest_revisions' => $manifest_revisions,
            'revised' => null,
            'header_date' => $manifest->updated_at,
        ];
        $fileName = $manifest->manifest_code . '-' . time() . '.pdf';
        $path = public_path('uploads/manifest');


        $pdf = App::make('snappy.pdf.wrapper');
        $footer = view('pages.manifest.pdf-footer', $data);
        $header = view('pages.manifest.pdf-header', $data);
        $pdf->loadView('pages.manifest.pdf-sample', $data)
            ->setOption('margin-top', '20mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('minimum-font-size', 14)
            ->setOption('orientation', 'portrait')
            ->setOption('header-html', $header)
            ->setOption('footer-html', $footer)
            ->save($path . $fileName);


        $manifest_revision = new ManifestRevision();
        $manifest_revision->manifest_id = $id;
        $manifest_revision->revision = 0;
        $manifest_revision->comment = 'Manifest Created';
        $manifest_revision->save();
        $manifest_revision->addMedia($path . $fileName)->toMediaCollection('manifest_revision');
    }

    public function makeFilamentTranslatableContentDriver(): ?TranslatableContentDriver
    {
        return null;
    }
}
