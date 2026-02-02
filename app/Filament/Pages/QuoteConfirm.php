<?php

namespace App\Filament\Pages;

use App\Enums\QuoteRequestStatus;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\QuoteRequest;
use App\Models\QuoteRequestDetail;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\User;
use BezhanSalleh\FilamentShield\Traits\HasFilamentShield;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TagsColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class QuoteConfirm extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.quote-confirm';

    protected static ?string $navigationGroup = 'Quotes';

    protected static ?string $navigationLabel = 'Confirmed';

    public function table(Table $table): Table
    {
        return $table
            ->query(function () {
                    return QuoteRequest::query()->whereIn('status', [QuoteRequestStatus::ClientTariffApproved, QuoteRequestStatus::ManifestCreated])->orderByDesc('id');
            })
            ->columns([
                TextColumn::make('link_ref_no')->label('Temporary INV NO.'),

                TextColumn::make('quote_ref')->label('Quote No.'),

                ViewColumn::make('id')->label('')->view('tables.columns.quote-pdf'),


                TextColumn::make('request_date')->label('Date')->date('d-m-Y'),

                TextColumn::make('originAirport.airport_code')->label('Origin'),

                TextColumn::make('destinationAirport.airport_code')->label('Destination'),

                TextColumn::make('vessel_eta')->label('Vessel ETA')->date('d-m-Y'),

                TextColumn::make('service_required')->label('Mode of Transport')->badge(),

                TextColumn::make('status')
                    ->badge()
                    ->getStateUsing(function (QuoteRequest $record) {
                        return QuoteRequestStatus::getKey($record->status);
                    })
//                    ->enum([
//                        QuoteRequestStatus::HubPending => 'Hub Tariff Pending',
//                        QuoteRequestStatus::HubTariff => 'Hub Tariff Updated',
//                        QuoteRequestStatus::HubTariffApproved => 'Hub Tariff Approved',
//                        QuoteRequestStatus::HubTariffRejected => 'Hub Tariff Rejected',
//                        QuoteRequestStatus::ClientPending => 'Client Tariff Pending',
//                        QuoteRequestStatus::ClientTariff => 'Client Tariff Updated',
//                        QuoteRequestStatus::ClientTariffApproved => 'Client Tariff Approved',
//                        QuoteRequestStatus::ClientTariffRejected => 'Client Tariff Rejected',
//                        QuoteRequestStatus::ClientCancelled => 'Client Cancelled',
//                        QuoteRequestStatus::ManifestCreated => 'Manifest Created',
//                    ])
                    ->colors([
                        'success',
                        'danger' => fn ($state): bool => $state === QuoteRequestStatus::HubTariffRejected,
                        'warning' => fn ($state): bool => $state === [QuoteRequestStatus::HubTariff, QuoteRequestStatus::ClientPending],
                        'primary' => fn ($state): bool => $state === QuoteRequestStatus::HubPending,
                    ]),

            ])
            ->filters([
                SelectFilter::make('client_id')->searchable()->label('Client')->relationship('clientName','name'),
                Filter::make('vessel')->label('')->form([
                    Select::make('vessel_id')->label('Vessel')->multiple()->options(function (callable $get) {
                        return ContactVessel::all()->pluck('vessel_detail','id')->toArray();
                    })->reactive()->searchable(),
                ])->query(function (Builder $query, array $data): Builder {

                    return $query
                        ->when(
                            $data['vessel_id'],
                            fn (Builder $query): Builder => $query->whereIn('vessel_id',  $data['vessel_id']),
                        )
                        ;
                })->columnSpan(1)->columns(1),


                SelectFilter::make('station_id')->label('Hub')->searchable()
                    ->options(ContactList::whereIn('group_id', [2,3,4,5,6])->whereNotNull('station_code')->get()->pluck('station_detail','id')),

                Filter::make('custom_search')
                    ->form([
                        TextInput::make('quote_ref')->label('Quote No'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['quote_ref'],
                                fn (Builder $query, $quote_ref): Builder => $query->where('quote_ref', 'like', '%'. $quote_ref .'%')->whereIn('status', [QuoteRequestStatus::ClientTariffApproved, QuoteRequestStatus::ManifestCreated]),
                            )
                            ;
                    }),

                Filter::make('po')->label('')->form([
                    Select::make('po_no')->label('PO Number')->options(function () {

                        return Stock::with('stock')->whereNotNull('quote_id')->groupBy('stock_id')->get()->pluck('stock.vessel_po_no','quote_id')->toArray();
                    })->reactive()->searchable()->placeholder('All')->columnSpan(1),
                ])->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['po_no'],
                            fn (Builder $query): Builder => $query->where('id',  $data['po_no']),
                        )
                        ;
                })->columnSpan(1)->columns(1),

                Filter::make('contact_list')->label('')->form([
                    Select::make('key_account')->label('Key Account Manager')->options(function () {
                        return User::role(['Key Account Manager','super_admin'])->pluck('name','id')->toArray();
                    })->reactive()->searchable()->placeholder('All')->columnSpan(1),
                ])->query(function (Builder $query, array $data): Builder {
                    $clientIds = ContactList::whereJsonContains('opp_manager_id',$data['key_account'])->pluck('id')->toArray();
                    return $query
                        ->when(
                            $clientIds,
                            fn (Builder $query): Builder => $query->whereIn('client_id',  $clientIds),
                        );
                })->columnSpan(1)->columns(1),


//                Filter::make('stock')->label('')->form([
//                    Select::make('consignee_id')->label('Consignee')->options(function () {
//
//                        return Stock::with('consignee')->whereNotNull('quote_id')->groupBy('consignee_id')->get()->pluck('consignee.name','quote_id')->toArray();
//                    })->reactive()->searchable()->placeholder('All')->columnSpan(1),
//                ])->query(function (Builder $query, array $data): Builder {
//                    return $query
//                        ->when(
//                            $data['consignee_id'],
//                            fn (Builder $query): Builder => $query->where('id',  $data['consignee_id']),
//                        )
//                        ;
//                })->columnSpan(1)->columns(1),

                Filter::make('from_date')
                    ->form([
                        DatePicker::make('from_date')->label('Departure')->closeOnDateSelection()->format('Y-m-d'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from_date'],
                                fn (Builder $query, $date): Builder => $query->whereDate('vessel_etd',  $date),
                            );
                    }),

                SelectFilter::make('destination_airport_code')
                    ->searchable()->placeholder('Select')->label('Destination')->relationship('destinationAirport','airport_code'),


            ])
            ->filtersLayout(filtersLayout: FiltersLayout::AboveContent)
            ->persistFiltersInSession()
            ->actions([
//            Action::make('send_mail')->iconButton()->icon('heroicon-o-mail')->label('Send Mail')
//                ->color('primary')->size('lg')->recordTitle('Send Mail')->tooltip('Send Mail')
//                ->action(function (QuoteRequest $record) {
//                    $this->dispatch('openModal', component: 'quote.send-mail', arguments: ["quoteId" => $record->id]);
//                }),
                Action::make('update')->label('Create Manifest')->button()->action(function (QuoteRequest $record) {
                    $this->dispatch('openModal', component: 'quote.edit', arguments: ["quotationId" => $record->id]);
                })->visible(function (QuoteRequest $record) {
                    if ($record->status == QuoteRequestStatus::ClientTariffApproved){
                        return true;
                    }
                    return false;
                }),
                ActionGroup::make([
                    Action::make('cancel')->icon('heroicon-o-x-circle')->label('Cancel Quote')
                        ->color('danger')->requiresConfirmation()->action(function (QuoteRequest $record) {
                            $quoteDetails = QuoteRequestDetail::whereQuoteRequestId($record->id)->get();
                            foreach ($quoteDetails as $quoteDetail) {
                                // status update
                                $stock_entry = StockEntry::find($quoteDetail->stock_entry_id);
                                $stock_entry->status = StockEntryStatus::ONSTOCK;
                                $stock_entry->save();

                                QuoteRequestDetail::find($quoteDetail->id)->delete();

                                // Stock History update
                                $stockExist = Stock::whereStockId($stock_entry->id)->whereStatus(StockStatus::QuoteRequestCreated)->first();
                                if ($stockExist) {
                                    $stock = Stock::find($stockExist->id);
                                    $stock->quote_id = null;
                                    $stock->stock_status = $stock_entry->status;
                                    $stock->status = StockStatus::StockCreated;
                                    $stock->save();
                                }

                            }

                            $record->delete();
                        })->visible(function (QuoteRequest $record) {
                            if ($record->status == QuoteRequestStatus::ClientTariffApproved){
                                return true;
                            }
                            return false;
                        })
                        ->modalHeading('Cancel Quote'),
                    Action::make('Link New Quote')->action(function (QuoteRequest $record) {
                        $this->dispatch('openModal', component: 'quote.create', arguments: ["linkRef" => $record->link_ref_no]);
                    })->icon('heroicon-o-link')
                ])->icon('heroicon-o-cog'),
            ]);
    }
}
