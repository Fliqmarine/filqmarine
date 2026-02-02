<?php

namespace App\Filament\Resources;

use App\Enums\QuoteRequestStatus;
use App\Filament\Resources\AdHocQuoteResource\Pages;
use App\Models\AdHocQuote;
use App\Models\AdHocQuoteDetail;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TagsColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;

class AdHocQuoteResource extends Resource
{
    protected static ?string $model = AdHocQuote::class;

    protected static ?string $navigationIcon = 'heroicon-o-plus-circle';

    protected static ?string $slug = 'ad-hoc-quotes';

//    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $navigationGroup = 'Quotes';

    protected static ?string $navigationLabel = 'Ad HOC';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('quote_ref'),

                TextInput::make('link_ref_no'),

                DatePicker::make('request_date'),

                TextInput::make('client_id')
                    ->integer(),

                TextInput::make('vessel_id'),

                TextInput::make('station_id')
                    ->integer(),

                TextInput::make('origin_airport_code'),

                TextInput::make('destination_airport_code'),

                DatePicker::make('vessel_eta'),

                DatePicker::make('vessel_etd'),

                TextInput::make('service_required'),

                TextInput::make('comment'),

                Checkbox::make('status'),

                TextInput::make('created_by')
                    ->integer(),

                TextInput::make('updated_by')
                    ->integer(),

                Placeholder::make('created_at')
                    ->label('Created Date')
                    ->content(fn(?AdHocQuote $record): string => $record?->created_at?->diffForHumans() ?? '-'),

                Placeholder::make('updated_at')
                    ->label('Last Modified Date')
                    ->content(fn(?AdHocQuote $record): string => $record?->updated_at?->diffForHumans() ?? '-'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
//                TextColumn::make('link_ref_no')->label('Temporary INV NO.'),

                TextColumn::make('quote_ref')->label('Quote No.'),

                ViewColumn::make('id')->label('')->view('tables.columns.ad-hoc-quote-pdf'),

                TextColumn::make('request_date')->label('Date')->date('d-m-Y'),

                TextColumn::make('originAirport.airport_code')->label('Origin'),

                TextColumn::make('destinationAirport.airport_code')->label('Destination'),

                TextColumn::make('vessel_eta')->label('Vessel ETA')->date('d-m-Y'),

                TagsColumn::make('service_required')->label('Mode of Transport'),

                BadgeColumn::make('status')
                    ->enum([
                        QuoteRequestStatus::HubPending => 'Manifest Created',
                        '0' => 'Quote Pending',
                    ])
                    ->colors([
                        'success',
                        'danger' => fn ($state): bool => $state === QuoteRequestStatus::HubTariffRejected,
                        'warning' => fn ($state): bool => $state === 0,
                    ]),
                ])->defaultSort('id','desc')
            ->actions([
                Action::make('send_mail')->label('Send Mail')->action('emitSendMail')->icon('heroicon-o-envelope')->iconButton()->size('lg'),
                Action::make('edit')->iconButton()->icon('heroicon-o-pencil')
                    ->visible(function (AdHocQuote $record) {
                        $count = AdHocQuoteDetail::whereAdHocQuoteId($record->id)->whereStatus(1)->count();
                        if ($count > 0) {
                            return false;
                        }
                        return true;
                    })
                    ->action('emitEditAdHocQuoteModal'),
//                Action::make('link_new_adHoc_quote')->label('Link New Ad Hoc Quote')->button()->action('emitAdHocQuoteLinkModal')->icon('heroicon-o-link')
                Action::make('new_manifest')->label('Create Manifest')
                    ->button()
                    ->visible(function (AdHocQuote $record) {
                        $count = AdHocQuoteDetail::whereAdHocQuoteId($record->id)->whereStatus(0)->count();
                        if ($count > 0 or $record->status == 1) {
                            return false;
                        }
                        return true;
                    })
                    ->action('emitCreateManifestModal')
            ])
            ->filters([
                    SelectFilter::make('client_id')
                                ->label('Client')
                                ->searchable()
                                ->relationship('clientName','name',function (Builder $query){
                                            return $query->whereGroupId(1);
                                }),

            ],layout:\Filament\Tables\Enums\FiltersLayout::AboveContent);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdHocQuotes::route('/'),
            'create' => Pages\CreateAdHocQuote::route('/create'),
//            'edit' => Pages\EditAdHocQuote::route('/{record}/edit'),
        ];
    }



//    public static function getGloballySearchableAttributes(): array
//    {
//        return [];
//    }
}
