<?php

namespace App\Filament\Pages;

use App\Exports\GEStockExport;
use App\Exports\VendorPaymentExport;
use App\Models\ContactList;
use App\Models\GeStock;
use App\Models\GeStockDetail;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Services\SAPSyncService;
use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\HtmlString;
use Maatwebsite\Excel\Facades\Excel;

class GeStocks extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static string $view = 'filament.pages.ge-stocks';
    protected static ?string $title = 'GE Stocks';
    protected static ?string $navigationLabel = 'GE Stocks';

    protected static ?string $navigationGroup = 'Stocks';

    protected static ?int $navigationSort = 7;

    public static function shouldRegisterNavigation(): bool
    {
        if (auth()->user()->hasRole('Client') || auth()->user()->hasRole('Client User')|| auth()->user()->hasRole('Agent')) {
            return false;
        }
        return true;
    }

    protected function getHeaderActions(): array
    {
        return [
//            Action::make('pullFromSAP')
//                ->label('Pull data from SAP')
//                ->icon('heroicon-o-arrow-down-tray')
//                ->color('success')
//                ->action('pullDataFromSAP'),
//            Action::make('create')
//                ->label('Create new')
//                ->icon('heroicon-o-plus')
//                ->color('primary')
//                ->modalWidth(MaxWidth::FiveExtraLarge)
//                ->form([
//
//                    Section::make('SAP Details')
//                        ->schema([
//                            TextInput::make('purchase_order_number')
//                                ->label('Purchase Order Number')
//                                ->readOnly(),
//                            TextInput::make('external_reference')
//                                ->label('External Reference')
//                                ->readOnly(),
//                            TextInput::make('currency')
//                                ->label('Currency')
//                                ->readOnly(),
//                            TextInput::make('customs_value')
//                                ->label('Customs Value')
//                                ->readOnly()
//                                ->numeric(),
//                            DatePicker::make('expected_delivery_date')
//                                ->format('Y-m-d')
//                                ->readOnly()
//                                ->label('Expected Delivery Date'),
//                            Select::make('priority')
//                                ->label('Priority')
//                                ->options([
//                                    'H' => 'Urgent',
//                                    'N' => 'Normal',
//                                    'V' => 'Vetting/ Pre-Vetting Observation',
//                                    'P' => 'PSC',
//                                    'T' => 'Trading'
//                                ]),
//                            Textarea::make('description')
//                                ->readOnly()
//                                ->label('Description'),
//
//                            Repeater::make('vessel')
//                                ->columnSpan(3)
//                                ->schema([
//                                    TextInput::make('NAME')
//                                        ->label('Name')
//                                        ->readOnly(),
//                                    TextInput::make('IMO_NUMBER')
//                                        ->label('IMO Number')
//                                        ->readOnly(),
//                                ])
//                                ->columns(2)
//                                ->defaultItems(1)
//                                ->addable(false)
//                                ->reorderableWithButtons()
//                                ->collapsible(),
//                            Repeater::make('expected_warehouse')
//                                ->schema([
//                                    TextInput::make('ID')
//                                        ->label('ID')
//                                        ->readOnly(),
//                                    TextInput::make('NAME')
//                                        ->label('NAME')
//                                        ->readOnly(),
//                                ])
//                                ->columnSpan(3)
//                                ->columns(2)
//                                ->defaultItems(1)
//                                ->addable(false)
//                                ->reorderableWithButtons()
//                                ->collapsible(),
//                            Repeater::make('supplier')
//                                ->columnSpan(3)
//                                ->schema([
//                                    TextInput::make('ID')
//                                        ->label('ID')
//                                        ->readOnly(),
//                                    TextInput::make('NAME')
//                                        ->label('NAME')
//                                        ->readOnly(),
//                                    TextInput::make('EMAIL')
//                                        ->label('EMAIL')
//                                        ->readOnly(),
//                                    TextInput::make('COUNTRY_CODE')
//                                        ->label('COUNTRY CODE')
//                                        ->readOnly(),
//                                    TextInput::make('CITY')
//                                        ->label('CITY')
//                                        ->readOnly(),
//                                    TextInput::make('ADDRESS')
//                                        ->label('ADDRESS')
//                                        ->readOnly(),
//                                    TextInput::make('ORDER_REFERENCE')
//                                        ->label('ORDER REFERENCE')
//                                        ->readOnly(),
//                                ])
//                                ->columns(2)
//                                ->defaultItems(1)
//                                ->addable(false)
//                                ->reorderableWithButtons()
//                                ->collapsible()
//                        ])->columns(3),
//
//                    Section::make('PO Details')
//                        ->schema([
//                            TextInput::make('forwarder_name')
//                                ->required()
//                                ->label('Forwarder Name'),
//                            TextInput::make('po_request_number')
//                                ->required()
//                                ->label('PO Request Number'),
//                            TextInput::make('po_sap_number')
//                                ->helperText('Comma-separated for multiple POs, e.g., 2610029334,2610029335')
//                                ->required()
//                                ->label('PO SAP Number'),
//                            Select::make('order_status')
//                                ->required()
//                                ->label('Order Status')
//                                ->options([
//                                    'PENDING' => 'Pending',
//                                    'IN_STOCK' => 'In Stock',
//                                    'IN_TRANSIT' => 'In Transit',
//                                    'DELIVERED' => 'Delivered',
//                                ]),
//                            Textarea::make('order_description')
//                                ->label('Order Description'),
//                            Checkbox::make('is_heavy_weight')
//                                ->label('Is Heavy Weight'),
//                            Checkbox::make('is_odd_size')
//                                ->label('Is Odd Size'),
//                            Checkbox::make('is_dangerous_goods')
//                                ->label('Is Dangerous Goods'),
//                            TextInput::make('weight')
//                                ->helperText('Comma-separated values if multiple boxes, e.g., 2.4,5,1')
//                                ->label('Weight'),
//                            TextInput::make('dimension')
//                                ->helperText('Comma-separated dimensions, e.g., 20x30x40,60x60x30')
//                                ->label('Dimension'),
//                            TextInput::make('transport_mode')
//                                ->label('Transport Mode'),
//                            DatePicker::make('stock_date')
//                                ->native(false)
//                                ->label('Stock Date'),
//                            TextInput::make('pack_status')
//                                ->label('Pack Status'),
//                            TextInput::make('gesco_order_no')
//                                ->label('Gesco Order No'),
//                            TextInput::make('current_location')
//                                ->label('Current Location'),
//                            DatePicker::make('delivery_date')
//                                ->native(false)
//                                ->label('Delivery Date'),
//                        ])->columns(3)
//                ])
//                ->action(function (array $data): void {
//                    GeStock::create($data);
//                    Notification::make()
//                        ->title('GE Stock created successfully')
//                        ->success()
//                        ->send();
//                }),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
//            ->query(GeStock::query()->whereStockStatus('stock_status', '!=', 'Stock Moved')->orderByDesc('created_at'))
            ->query(
                GeStock::query()
//                    ->where(function ($q) {
//                        $q->where('stock_status', '!=', 'Stock Moved')
//                            ->orWhereNull('stock_status');
//                    })
                    ->orderByDesc('created_at')
            )
            ->columns([
                TextColumn::make('purchase_order_number')
                    ->label('PO Number')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vessel')
                    ->label('Vessel')->searchable()
                    ->formatStateUsing(function ($state) {
                        $data = json_decode($state, true);
                        return $data['NAME'] ?? '-';
                    }),
                TextColumn::make('supplier')
                    ->label('Supplier')->searchable()
                    ->formatStateUsing(function ($state) {
                        $data = json_decode($state, true);
                        return $data['NAME'] ?? '-';
                    }),
                TextColumn::make('external_reference')
                    ->label('External Reference')
                    ->searchable(),
                TextColumn::make('currency')
                    ->label('Currency'),
                TextColumn::make('customs_value')
                    ->searchable()
                    ->label('Customs Value'),
                TextColumn::make('expected_delivery_date')
                    ->label('Expected Delivery')
                    ->searchable()
                    ->date(),
                TextColumn::make('stationName.station_code')
                    ->searchable()
                    ->label('Station'),
                TextColumn::make('order_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'PENDING' => 'warning',
                        'IN_STOCK' => 'info',
                        'IN_TRANSIT' => 'primary',
                        'DELIVERED' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('forwarder_name')
                    ->label('Forwarder'),
                TextColumn::make('sync_status')
                    ->label('Sync Status')
                    ->badge()
                    ->color(fn(?string $state): string => match ($state) {
                        'S' => 'success',
                        'E' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('stock_status')->label('Stock Status')
                    ->badge()
                    ->color(fn(?string $state): string => match ($state) {
                        default => 'success',
                    }),
                TextColumn::make('synced_at')
                    ->label('Synced At')
                    ->dateTime(),
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable(),
            ])

            ->filters([
                Filter::make('vessel_name')
                    ->label('Vessel Name')
                    ->form([
                        \Filament\Forms\Components\Select::make('vessel_name')
                            ->label('Vessel Name')
                            ->options(fn () =>
                            \App\Models\GeStock::query()
                                ->selectRaw('DISTINCT JSON_UNQUOTE(JSON_EXTRACT(vessel, "$[0].NAME")) as name')
                                ->whereRaw('JSON_VALID(vessel)')
                                ->pluck('name', 'name')
                                ->filter(fn ($v) => filled($v))
                            )
                            ->searchable()
                            ->placeholder('All Vessels'),
                    ])
                    ->query(function ($query, $data) {
                        if (!empty($data['vessel_name'])) {
                            $query->whereRaw('JSON_UNQUOTE(JSON_EXTRACT(vessel, "$[0].NAME")) = ?', [$data['vessel_name']]);
                        }
                        // if nothing selected → do nothing → show all
                    }),
                Filter::make('po_no')
                    ->label('PO Number')
                    ->form([
                        \Filament\Forms\Components\Select::make('po_no')
                            ->label('PO Number')
                            ->options(fn () =>
                            \App\Models\GeStock::query()
                                ->pluck('purchase_order_number', 'purchase_order_number')
                                ->filter(fn ($v) => filled($v))
                            )
                            ->searchable()
                            ->placeholder('All'),
                    ])
                    ->query(function ($query, $data) {
                        if (!empty($data['po_no'])) {
                            $query->where('purchase_order_number', [$data['po_no']]);
                        }
                    }),
                SelectFilter::make('order_status')
                    ->label('Status')->searchable()
                    ->options([
                        'PENDING' => 'Pending',
                        'IN_STOCK' => 'InStock',
                        'IN_TRANSIT' => 'InTransit',
                        'DELIVERED' => 'Delivered',
                    ]),
                SelectFilter::make('external_reference')
                ->label('External Reference')->searchable()
                ->options(GeStock::pluck('external_reference', 'external_reference')),
                SelectFilter::make('stock_status')
                ->label('Stock Status')->searchable()
                ->options([
                    'Stock Moved' => 'Stock Moved',
                ])
            ])

            ->filtersLayout(FiltersLayout::AboveContent)
            ->actions([

                \Filament\Tables\Actions\Action::make('email')->label('')->icon('heroicon-o-envelope')->tooltip('Send Mail')->size('lg')
                    ->action(function (GeStock $record) {
                        $this->dispatch('openModal', component: 'ge-stock.follow-up-mail', arguments: ["geStockId" => $record->id]);
                    })
                    ->visible(function (){
                        if (auth()->user()->hasRole(['super_admin','Key Account Manager'])){
                            return true;
                        }
                        return false;
                    }),

                \Filament\Tables\Actions\Action::make('move_to_stock_list')
                    ->label('Move to Stock')->color('info')->button()
                    ->url(fn (GeStock $record): string => StockEdit::getUrl(['ge_stock_id' => $record->id]))
                    ->visible(function (GeStock $record){
                        if (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager')) {
                            if ($record->stock_status != 'Stock Moved') {
                                return true;
                            }
                        }
                        return false;
                    }),

                EditAction::make()
                    ->modalWidth(MaxWidth::FiveExtraLarge)
                    ->form([
                        Section::make('SAP Details')
                            ->schema([
                                Placeholder::make('purchase_order_number')
                                    ->label('Purchase Order Number')
                                    ->content(fn($record) => $record->purchase_order_number ?? '-'),

                                Placeholder::make('external_reference')
                                    ->label('External Reference')
                                    ->content(fn($record) => $record->external_reference ?? '-'),

                                Placeholder::make('currency')
                                    ->label('Currency')
                                    ->content(fn($record) => $record->currency ?? '-'),

                                Placeholder::make('customs_value')
                                    ->label('Customs Value')
                                    ->content(fn($record) => number_format($record->customs_value ?? 0, 2)),

                                Placeholder::make('expected_delivery_date')
                                    ->label('Expected Delivery Date')
                                    ->content(fn($record) => optional($record->expected_delivery_date)?->format('Y-m-d') ?? '-'),

                                Placeholder::make('priority')
                                    ->label('Priority')
                                    ->content(fn($record) => match ($record->priority ?? null) {
                                        'H' => 'Urgent',
                                        'N' => 'Normal',
                                        'V' => 'Vetting / Pre-Vetting Observation',
                                        'P' => 'PSC',
                                        'T' => 'Trading',
                                        default => '-',
                                    }),

                                Placeholder::make('description')
                                    ->label('Description')
                                    ->content(fn($record) => $record->description ?? '-'),

                                Placeholder::make('vessel')
                                    ->label('Vessel(s)')
                                    ->content(function ($record) {
                                        $vessels = $record->vessel ?? [];
                                        if (empty($vessels)) {
                                            return new HtmlString('<em>No vessel data</em>');
                                        }

                                        $html = collect($vessels)->map(function ($v) {
                                            return sprintf(
                                                '<div><strong>Name:</strong> %s<br><strong>IMO Number:</strong> %s</div>',
                                                e($v['NAME'] ?? '-'),
                                                e($v['IMO_NUMBER'] ?? '-')
                                            );
                                        })->implode('<hr style="margin: 6px 0;">');

                                        return new HtmlString($html);
                                    }),

                                Placeholder::make('expected_warehouse')
                                    ->label('Expected Warehouse(s)')
                                    ->content(function ($record) {
                                        $warehouses = $record->expected_warehouse ?? [];
                                        if (empty($warehouses)) {
                                            return new HtmlString('<em>No warehouse data</em>');
                                        }

                                        $html = collect($warehouses)->map(function ($w) {
                                            return sprintf(
                                                '<div><strong>ID:</strong> %s<br><strong>Name:</strong> %s</div>',
                                                e($w['ID'] ?? '-'),
                                                e($w['NAME'] ?? '-')
                                            );
                                        })->implode('<hr style="margin: 6px 0;">');

                                        return new HtmlString($html);
                                    }),

                                Placeholder::make('supplier')
                                    ->label('Supplier(s)')
                                    ->content(function ($record) {
                                        $suppliers = $record->supplier ?? [];
                                        if (empty($suppliers)) {
                                            return new HtmlString('<em>No supplier data</em>');
                                        }

                                        $html = collect($suppliers)->map(function ($s) {
                                            return sprintf(
                                                '<div>
                            <strong>ID:</strong> %s<br>
                            <strong>Name:</strong> %s<br>
                            <strong>Email:</strong> %s<br>
                            <strong>Country Code:</strong> %s<br>
                            <strong>City:</strong> %s<br>
                            <strong>Address:</strong> %s<br>
                            <strong>Order Ref:</strong> %s
                        </div>',
                                                e($s['ID'] ?? '-'),
                                                e($s['NAME'] ?? '-'),
                                                e($s['EMAIL'] ?? '-'),
                                                e($s['COUNTRY_CODE'] ?? '-'),
                                                e($s['CITY'] ?? '-'),
                                                e($s['ADDRESS'] ?? '-'),
                                                e($s['ORDER_REFERENCE'] ?? '-'),
                                            );
                                        })->implode('<hr style="margin: 6px 0;">');

                                        return new HtmlString($html);
                                    }),
                            ])
                            ->columns(3)
                            ->compact(),

                        Section::make('PO Details')
                            ->schema([
                                Select::make('station_code')
                                    ->placeholder('Select')
                                    ->label('Station')
                                    ->required()
                                    ->reactive()
                                    ->options(function () {
                                        if (auth()->user()->hasRole('Agent')) {
                                            return ContactList::whereUserId(auth()->id())
                                                ->get()
                                                ->mapWithKeys(function ($contact) {
                                                    return [$contact->id => $contact->station_detail];
                                                })
                                                ->toArray();
                                        }

                                        return ContactList::whereIn('group_id', [2, 3, 4, 5, 6])
                                            ->whereNotNull('station_code')
                                            ->whereIn('station_code', ['SIN 7','DXB-STEADFAST','AMS1','IAH-MFS','ICN','FLIQ-PVG'])
                                            ->get()
                                            ->mapWithKeys(function ($contact) {
                                                return [$contact->id => $contact->station_detail];
                                            })
                                            ->toArray();
                                    })
                                    ->getOptionLabelFromRecordUsing(fn (ContactList $record) => $record->station_detail)
                                    ->getSearchResultsUsing(function (string $search) {
                                        return ContactList::where('station_code', 'like', '%' . $search . '%')
                                            ->whereNotNull('station_code')
                                            ->get()
                                            ->mapWithKeys(function ($contact) {
                                                return [$contact->id => $contact->station_detail];
                                            })
                                            ->toArray();
                                    })
                                    ->default(function () {
                                        if (auth()->user()->hasRole('Agent')) {
                                            $contact = ContactList::whereUserId(auth()->id())->first();
                                            return $contact ? $contact->id : null;
                                        }
                                    })
                                    ->disabled(function () {
                                        return request()->route()->getName() == 'filament.resources.stocks.edit';
                                    })
                                    ->preload()
                                    ->searchable(),

                                TextInput::make('po_request_number')
                                    ->required()
                                    ->afterStateHydrated(function ($set, ?Model $record, $state) {
                                        if (blank($state) && $record) {
                                            $set('po_request_number', $record->external_reference);
                                        }
                                    })
                                    ->readOnly()
                                    ->label('PO Request Number'),
                                TextInput::make('po_sap_number')
                                    ->afterStateHydrated(function ($set, ?Model $record, $state) {
                                        if (blank($state) && $record) {
                                            $set('po_sap_number', $record->purchase_order_number);
                                        }
                                    })
                                    ->readOnly()
                                    ->required()
                                    ->label('PO SAP Number'),
                                Select::make('order_status')
                                    ->required()
                                    ->label('Order Status')
                                    ->reactive()
                                    ->options([
                                        'PENDING' => 'Pending',
                                        'IN_STOCK' => 'In Stock',
                                        'IN_TRANSIT' => 'In Transit',
                                        'DELIVERED' => 'Delivered',
                                    ]),
                                Textarea::make('order_description')
                                    ->afterStateHydrated(function ($set, ?Model $record, $state) {
                                        if (blank($state) && $record) {
                                            $set('order_description', $record->description);
                                        }
                                    })
                                    ->readOnly()
                                    ->label('Order Description'),

                                Select::make('transport_mode')
                                    ->required()
                                    ->label('Transport Mode')
                                    ->options([
                                        'AIR' => 'AIR',
                                        'SEA' => 'SEA',
                                        'LAND' => 'LAND',
                                        'ROAD' => 'ROAD',
                                        'RAIL' => 'RAIL',
                                        'COURIER' => 'COURIER',
                                        'HAND CARRY' => 'HAND CARRY',
                                    ]),

                                Select::make('pack_status')
                                    ->required()
                                    ->label('Packing Status')
                                    ->options([
                                        'FULL' => 'FULL',
                                        'PARTIAL' => 'PARTIAL',
                                    ]),

                                TextInput::make('gesco_order_no')
                                    ->label('Gesco Order No'),
                                TextInput::make('current_location')
                                    ->label('Current Location'),
                                DatePicker::make('stock_date')
                                    ->native(false)
                                    ->label('Stock Date'),
                                DatePicker::make('delivery_date')
                                    ->native(false)
                                    ->visible(fn(Get $get) => $get('order_status') === 'DELIVERED')
                                    ->label('Delivery Date'),
                                Section::make('Add Stocks')
                                    ->schema([
                                        TableRepeater::make('geStockDetails')
                                            ->relationship('geStockDetails')
                                            ->label('')
                                            ->headers([
                                                Header::make('Length (in CM)')
                                                    ->markAsRequired(),
                                                Header::make('Width (in CM)')
                                                    ->markAsRequired(),
                                                Header::make('Height (in CM)')
                                                    ->markAsRequired(),
                                                Header::make('Weight (in KG)')
                                                    ->markAsRequired(),
                                                Header::make('Is Heavy Weight'),
                                                Header::make('Is Odd Size'),
                                                Header::make('Is Dangerous Goods'),
                                            ])
                                            ->schema([
                                                TextInput::make('length')
                                                    ->numeric()
                                                    ->formatStateUsing(fn($state) => $state !== null ? rtrim(rtrim((string)$state, '0'), '.') : null)
                                                    ->step(1),
                                                TextInput::make('width')
                                                    ->numeric()
                                                    ->formatStateUsing(fn($state) => $state !== null ? rtrim(rtrim((string)$state, '0'), '.') : null)
                                                    ->step(1),
                                                TextInput::make('height')
                                                    ->numeric()
                                                    ->formatStateUsing(fn($state) => $state !== null ? rtrim(rtrim((string)$state, '0'), '.') : null)
                                                    ->step(1),
                                                TextInput::make('weight')
                                                    ->numeric(),
                                                Checkbox::make('is_heavy_weight')
                                                    ->reactive(),
//                                                    ->afterStateUpdated(function ($state, $set, $get) {
//                                                        if ($state) {
//                                                            $items = $get('../../geStockDetails') ?? [];
//                                                            foreach ($items as $index => $item) {
//                                                                $set("../../geStockDetails.{$index}.is_heavy_weight", true);
//                                                            }
//                                                        }
//                                                    }),
                                                Checkbox::make('is_odd_size')
                                                    ->reactive(),
//                                                    ->afterStateUpdated(function ($state, $set, $get) {
//                                                        if ($state) {
//                                                            $items = $get('../../geStockDetails') ?? [];
//                                                            foreach ($items as $index => $item) {
//                                                                $set("../../geStockDetails.{$index}.is_odd_size", true);
//                                                            }
//                                                        }
//                                                    }),
                                                Checkbox::make('is_dangerous_goods')
                                                    ->reactive(),
//                                                    ->afterStateUpdated(function ($state, $set, $get) {
//                                                        if ($state) {
//                                                            $items = $get('../../geStockDetails') ?? [];
//                                                            foreach ($items as $index => $item) {
//                                                                $set("../../geStockDetails.{$index}.is_dangerous_goods", true);
//                                                            }
//                                                        }
//                                                    }),
                                            ])
                                            ->columnSpan(4)
                                            ->columns(3)
                                            ->addActionLabel('Add New Stock')
                                            ->defaultItems(0)
                                            ->collapsible(),
                                    ])->compact()


//                                Checkbox::make('is_heavy_weight')
//                                    ->label('Is Heavy Weight'),
//                                Checkbox::make('is_odd_size')
//                                    ->label('Is Odd Size'),
//                                Checkbox::make('is_dangerous_goods')
//                                    ->label('Is Dangerous Goods'),
//                                TextInput::make('weight')
//                                    ->helperText('Comma-separated values if multiple boxes, e.g., 2.4,5,1')
//                                    ->label('Weight'),
//                                TextInput::make('dimension')
//                                    ->helperText('Comma-separated dimensions, e.g., 20x30x40,60x60x30')
//                                    ->label('Dimension'),
//                                TextInput::make('transport_mode')
//                                    ->label('Transport Mode'),
//                                DatePicker::make('stock_date')
//                                    ->native(false)
//                                    ->label('Stock Date'),
                            ])->columns(3)
                    ])
                    ->action(function (array $data, $record): void {
                        $record->update($data);
                        $sapSyncService = new SAPSyncService();
                        $sapSyncService->syncRecordsToSAP(collect([$record]));
                    }),

            ])
            ->bulkActions([
//                DeleteBulkAction::make(),
                BulkAction::make('export')->label('Export')
                    ->action(function (Collection $records)  {
                        return Excel::download(new GEStockExport($records), 'ge-stock-report.xlsx');
                    }),
                BulkAction::make('merge')
                    ->label('Merge Stocks')
                    ->action(function (Collection $records, BulkAction $action): void {
                        $ge_stocks = $records->pluck('id')->toArray();
                        $vessels = collect($records->pluck('vessel'))
                            ->map(function ($vessel) {
                                if (is_string($vessel)) {
                                    $vessel = json_decode($vessel, true);
                                }
                                return $vessel[0]['NAME'] ?? null;
                            })
                            ->filter()
                            ->unique()
                            ->values();
                        if ($vessels->count() > 1) {
                            Notification::make()
                                ->title('Select same vessel')
                                ->danger()
                                ->send();
                            return;
                        }

                        $currencies = collect($records->pluck('currency'))
                            ->filter()
                            ->unique()
                            ->values();
                        if ($currencies->count() > 1) {
                            Notification::make()
                                ->title('Select same currency')
                                ->danger()
                                ->send();

                            return; // stop action
                        }

                        if ($records->isNotEmpty()) {
                            $action->redirect(
                                GeStockMergeStock::getUrl([
                                    'ge_stocks' => implode(',', $ge_stocks),
                                ])
                            );
                        }
                    }),

                BulkAction::make('syncToSAP')
                    ->label('Sync to SAP')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->action(function (Collection $records): void {
                        $this->syncRecordsToSAP($records);
                    }),
            ]);
    }


    private function syncRecordsToSAP(Collection $records): void
    {
//        $filteredRecords = $records->filter(function ($record) {
//            $record->where('sync_status','!=', 'success');
//        });
//        dd($records,$filteredRecords);

//        if($filteredRecords->isEmpty()) {
//            Notification::make()
//                ->title('SAP Sync Failed')
//                ->body("Selected records already synced to SAP.")
//                ->danger()
//                ->send();
//            return;
//        }

        $sapSyncService = new SAPSyncService();
        $result = $sapSyncService->syncRecordsToSAP($records);

        // Handle the result as needed
        if (!$result['success']) {
            \Log::error('SAP Sync completed with errors', $result);
        }

    }


}
