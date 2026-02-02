<?php

namespace App\Filament\Resources;

use App\Enums\ModeArrival;
use App\Filament\Resources\TariffTemplateResource\Pages;
use App\Filament\Resources\TariffTemplateResource\RelationManagers\Template_detailsRelationManager;
use App\Models\Currency;
use App\Models\TariffTemplate;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TariffTemplateResource extends Resource
{
    protected static ?string $model = TariffTemplate::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'tariff-templates';

//    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationGroup = 'Master';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name'),

                Select::make('mode_of_transport')
                    ->searchable()
                    ->options(ModeArrival::asSelectArray()),

                Select::make('currency')->searchable()->label('Currency')->preload()->required()
                    ->relationship('currencyName', 'name', fn (Builder $query) => $query)
                    ->getOptionLabelFromRecordUsing(fn (Currency $record) => $record->currency_detail)
                    ->placeholder('Select'),

                Select::make('template_details')
                    ->relationship('template_details', 'name', fn (Builder $query) => $query)
                    ->preload()
//                    ->options(TariffMaster::all()->pluck('name', 'id'))
                    ->multiple(),

//               BelongsToManyMultiSelect::make('template_details')
//                   ->relationship('')
//                    ->multiple()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('mode_of_transport'),
            ])
            ->actions([
                EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            Template_detailsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTariffTemplates::route('/'),
//            'create' => Pages\CreateTariffTemplate::route('/create'),
//            'edit' => Pages\EditTariffTemplate::route('/{record}/edit'),
        ];
    }

//    public static function getGloballySearchableAttributes(): array
//    {
//        return ['name'];
//    }
}
