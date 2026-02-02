<?php

namespace App\Filament\Pages;

use App\Enums\QuoteRequestStatus;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Helpers\Helper;
use App\Models\QuoteRequest;
use App\Models\QuoteRequestDetail;
use App\Models\Stock;
use App\Models\StockEntry;
use BezhanSalleh\FilamentShield\Traits\HasFilamentShield;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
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
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class QuoteFollowup extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.quote-followup';

    protected static ?string $navigationGroup = 'Quotes';

    protected static ?string $navigationLabel = 'Followup';

    public function table(Table $table): Table
    {
        return $table
            ->query(function (){
                if (auth()->user()->hasRole('Client')) {
                    return QuoteRequest::query()->where('client_id', Helper::contactListId(auth()->id()))->whereNotIn('status', [QuoteRequestStatus::ClientTariffApproved, QuoteRequestStatus::ManifestCreated, QuoteRequestStatus::QuoteCancelled, QuoteRequestStatus::ClientTariffRejected])->orderByDesc('id');
                }
                return QuoteRequest::query()->whereNotIn('status', [QuoteRequestStatus::ClientTariffApproved, QuoteRequestStatus::ManifestCreated, QuoteRequestStatus::QuoteCancelled, QuoteRequestStatus::ClientTariffRejected])->orderByDesc('id');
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
//                ->enum([
//                    QuoteRequestStatus::HubPending => 'Hub Tariff Pending',
//                    QuoteRequestStatus::HubTariff => 'Hub Tariff Updated',
//                    QuoteRequestStatus::HubTariffApproved => 'Hub Tariff Approved',
//                    QuoteRequestStatus::HubTariffRejected => 'Hub Tariff Rejected',
//                    QuoteRequestStatus::ClientPending => 'Client Tariff Pending',
//                    QuoteRequestStatus::ClientTariff => 'Client Tariff Updated',
//                    QuoteRequestStatus::ClientTariffApproved => 'Client Tariff Approved',
//                    QuoteRequestStatus::ClientTariffRejected => 'Client Tariff Rejected',
//                    QuoteRequestStatus::ClientCancelled => 'Client Cancelled',
//                    QuoteRequestStatus::ManifestCreated => 'Manifest Created',
//                    QuoteRequestStatus::ManifestDeleted => 'Manifest Deleted',
//                ])
                    ->colors([
                        'success',
                        'danger' => fn ($state): bool => $state === QuoteRequestStatus::HubTariffRejected,
                        'warning' => fn ($state): bool => $state === [QuoteRequestStatus::HubTariff, QuoteRequestStatus::ClientPending],
                        'primary' => fn ($state): bool => $state === QuoteRequestStatus::HubPending,
                    ]),

            ])
            ->filters([

                Filter::make('from_date')
                    ->form([
                        DatePicker::make('from')->label('Date From')
//                        ->default(Carbon::now()->startOfMonth())
                            ->closeOnDateSelection(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('request_date', '>=', $date),
                            );
                    }),
                Filter::make('to_date')
                    ->form([
                        DatePicker::make('to')->label('Date To')
//                        ->default(Carbon::now()->endOfMonth())
                            ->closeOnDateSelection(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['to'],
                                fn (Builder $query, $date): Builder => $query->whereDate('request_date', '<=', $date),
                            );
                    }),


                Filter::make('custom_search')
                    ->form([
                        TextInput::make('quote_ref')->label('Quote No'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {

                        return $query
                            ->when(
                                $data['quote_ref'],
                                fn (Builder $query, $quote_ref): Builder => $query->where('quote_ref', 'like', '%'. trim($quote_ref) .'%')->whereNotIn('status', [QuoteRequestStatus::ClientTariffApproved, QuoteRequestStatus::ManifestCreated]),
                            )
                            ;
                    }),

                Filter::make('custom_search_invoice')
                    ->form([
                        TextInput::make('link_ref_no')->label('Invoice No'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['link_ref_no'],
                                fn (Builder $query, $link_ref_no): Builder => $query->where('link_ref_no', 'like', '%'. $link_ref_no .'%')->whereNotIn('status', [QuoteRequestStatus::ClientTariffApproved, QuoteRequestStatus::ManifestCreated]),
                            )
                            ;
                    }),

            ])
            ->filtersLayout(filtersLayout: FiltersLayout::AboveContent)
            ->persistFiltersInSession()
            ->actions([
                Action::make('send_mail')->iconButton()->icon('heroicon-o-envelope')->label('Send Mail')
                    ->color('primary')->size('lg')->recordTitle('Send Mail')->tooltip('Send Mail')
                    ->action(function (QuoteRequest $record) {
                        $this->dispatch('openModal', component: 'quote.send-mail', arguments: ["quoteId" => $record->id]);
                    }),
                Action::make('update')->button()
                    ->action(function (QuoteRequest $record) {
                        $this->dispatch('openModal', component: 'quote.edit', arguments: ["quotationId" => $record->id]);
                    })->visible(function(QuoteRequest $record){
                        if ($record->status == \App\Enums\QuoteRequestStatus::HubPending && (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Agent'))) {
                            return 'Update Hub Tariff';
                        }elseif ($record->status == \App\Enums\QuoteRequestStatus::HubTariff && auth()->user()->hasRole('super_admin')) {
                            return 'Approve Hub Tariff';
                        }elseif ($record->status == \App\Enums\QuoteRequestStatus::HubTariffApproved){
                            return 'Update Client Tariff';
                        }elseif($record->status == \App\Enums\QuoteRequestStatus::ClientPending && (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Client'))) {
                            return 'Update Client Tariff';
                        }elseif($record->status == \App\Enums\QuoteRequestStatus::ClientTariff) {
                            return 'Approve Quote';
                        }
                        if (auth()->user()->hasRole('Client')) {
                            return false;
                        }

                        return true;
                    })->label(function(QuoteRequest $record) {
                        if ($record->status == \App\Enums\QuoteRequestStatus::HubPending) {
                            return 'Update Hub Tariff';
                        }elseif ($record->status == \App\Enums\QuoteRequestStatus::HubTariff) {
                            return 'Approve Hub Tariff';
                        }elseif ($record->status == \App\Enums\QuoteRequestStatus::HubTariffApproved){
                            return 'Update Client Tariff';
                        }elseif($record->status == \App\Enums\QuoteRequestStatus::ClientPending) {
                            return 'Update Client Tariff';
                        }elseif($record->status == \App\Enums\QuoteRequestStatus::ClientTariff) {
                            return 'Approve Quote';
                        }

                    }),
                Action::make('reject_quote')
                    ->form([
                        Textarea::make('reject_reason')->required()->rows(2)
                    ])->requiresConfirmation()->size('sm')->button()->action(function(QuoteRequest $record,array $data){
                        $record->status = QuoteRequestStatus::ClientTariffRejected;
                        $record->reject_reason = $data['reject_reason'];
                        $record->save();

                        StockEntry::whereId($record->stock_id)->update([
                            'status' => StockEntryStatus::ONSTOCK,
                            'active' => 1
                        ]);

                        Notification::make()
                            ->title('Quote Rejected Successfully')
                            ->success()
                            ->send();
                        return redirect(QuoteFollowup::getUrl());
                    })->visible(function(QuoteRequest $record){

                        if($record->status == \App\Enums\QuoteRequestStatus::ClientTariff) {
                            return true;
                        }
                        if (auth()->user()->hasRole('Client')) {
                            return false;
                        }
                        return false;
                    })->label('Quote Reject')->color('danger'),
                ActionGroup::make([
                    Action::make('cancel')->button()->icon('heroicon-o-x-circle')->label('Cancel Quote')
                        ->color('danger')->requiresConfirmation()->action(function (QuoteRequest $record) {
                            try {
                                DB::beginTransaction();
                                $quoteDetails = QuoteRequestDetail::whereQuoteRequestId($record->id)->get();
                                foreach ($quoteDetails as $quoteDetail) {
                                    // status update
                                    $stock_entry = StockEntry::find($quoteDetail->stock_entry_id);
                                    $stock_entry->status = StockEntryStatus::ONSTOCK;
                                    $stock_entry->save();


                                    // Stock History update
                                    $stockExist = Stock::whereStockId($stock_entry->id)->whereQuoteId($record->id)->first();
                                    if ($stockExist) {
                                        $stock = Stock::find($stockExist->id);
                                        $stock->quote_id = null;
                                        $stock->stock_status = $stock_entry->status;
                                        $stock->status = StockStatus::StockCreated;
                                        $stock->save();
                                    }

                                    QuoteRequestDetail::whereId($quoteDetail->id)->delete();

                                }

                                $record->delete();
                                DB::commit();
                            } catch (\Exception $exception) {
                                Log::emergency("Exception while completing quote " . $exception->getMessage() . " on line " . $exception->getLine());

                                Notification::make()
                                    ->title($exception->getMessage() . " on line " . $exception->getLine())
                                    ->warning()
                                    ->send();
                            }
                        })
                        ->modalHeading('Cancel Quote'),
                    Action::make('Link New Quote')->button()->action(function (QuoteRequest $record) {
                        $this->dispatch('openModal', component: 'quote.create', arguments: ["linkRef" => $record->link_ref_no]);
                    })->icon('heroicon-o-link')
                ])->icon('heroicon-o-cog')->visible(function(){
                    if (auth()->user()->hasRole('Client')) {
                        return false;
                    }
                    return true;
                }),
            ]);
    }
}
