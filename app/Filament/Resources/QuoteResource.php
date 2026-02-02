<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuoteResource\Pages;
use App\Helpers\Helper;
use App\Models\QuoteRequest;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class QuoteResource extends Resource
{
    protected static ?string $model = QuoteRequest::class;

    protected static ?string $slug = 'quotes';

//    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $navigationGroup = 'Quotes';

    protected static ?string $navigationLabel = 'All Requests';

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('quote_ref'),

                TextInput::make('link_ref_no')
                    ->required(),

                TextInput::make('vendor_name'),

                TextInput::make('currency'),

                TextInput::make('purchase_amount'),

                TextInput::make('usd_amount'),

                TextInput::make('vendor_po'),

                TextInput::make('request_date'),

                TextInput::make('client_id')
                    ->integer(),

                TextInput::make('vessel_id'),

                TextInput::make('station_id')
                    ->integer(),

                TextInput::make('tariff_template_id'),

                TextInput::make('origin_country'),

                TextInput::make('origin_airport_code'),

                TextInput::make('destination_country'),

                TextInput::make('destination_airport_code'),

                TextInput::make('vessel_eta'),

                TextInput::make('vessel_etd'),

                TextInput::make('service_required'),

                TextInput::make('comment'),

                TextInput::make('status')
                    ->integer(),

                TextInput::make('created_by')
                    ->integer(),

                TextInput::make('updated_by')
                    ->integer(),

                Placeholder::make('created_at')
                    ->label('Created Date')
                    ->content(fn(?QuoteRequest $record): string => $record?->created_at?->diffForHumans() ?? '-'),

                Placeholder::make('updated_at')
                    ->label('Last Modified Date')
                    ->content(fn(?QuoteRequest $record): string => $record?->updated_at?->diffForHumans() ?? '-'),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        if (auth()->user()->hasRole('Client')) {
            $query->where('client_id', Helper::contactListId(auth()->id()));
        }
        return $query;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([


                TextColumn::make('request_date'),

                TextColumn::make('link_ref_no')->label('Temp Invoice No'),

                TextColumn::make('quote_ref'),

                TextColumn::make('vendor_name'),

                TextColumn::make('vendor_po'),

                TextColumn::make('originAirport.code'),

                TextColumn::make('destinationAirport.code'),

                TextColumn::make('vessel_eta')->date('d-m-Y'),

                TextColumn::make('vessel_etd')->date('d-m-Y'),

                TextColumn::make('service_required')->label('Mode of Transport'),
            ])
            ->filters([
                Filter::make('from_date')
                    ->form([
                        DatePicker::make('from')->label('Request Date From')->default(Carbon::now()->startOfMonth())->closeOnDateSelection(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('request_date', '>=', $date),
                            );
                    }),
                Filter::make('to_date')
                    ->form([
                        DatePicker::make('to')->label('Request Date To')->default(Carbon::now()->endOfMonth())->closeOnDateSelection(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['to'],
                                fn(Builder $query, $date): Builder => $query->whereDate('request_date', '<=', $date),
                            );
                    }),

                Filter::make('custom_search_invoice')
                    ->form([
                        TextInput::make('link_ref_no')->label('Invoice No'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['link_ref_no'],
                                fn (Builder $query, $link_ref_no): Builder => $query->where('link_ref_no', 'like', '%'. $link_ref_no .'%'))
                            ;
                    }),

                Filter::make('custom_search')
                    ->form([
                        TextInput::make('quote_ref')->label('Quote No'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['quote_ref'],
                                fn (Builder $query, $quote_ref): Builder => $query->where('quote_ref', 'like', '%'. $quote_ref .'%'))
                            ;
                    }),

            ],\Filament\Tables\Enums\FiltersLayout::AboveContent);
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuotes::route('/'),
            'create' => Pages\CreateQuote::route('/create'),
//            'edit' => Pages\EditQuote::route('/{record}/edit'),
        ];
    }

//    public static function getGloballySearchableAttributes(): array
//    {
//        return [];
//    }
}
