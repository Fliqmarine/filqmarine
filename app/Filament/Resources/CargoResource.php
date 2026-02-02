<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CargoResource\Pages;
use App\Models\Cargo;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class CargoResource extends Resource
{
    protected static ?string $model = Cargo::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'cargos';

//    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $navigationGroup = 'Master';

    protected static ?string $navigationLabel = 'Cargo';

    protected static ?int $navigationSort = 10;


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('cargo_name')
                    ->rules('required')
                    ->validationAttribute('Convertion Rate')
                    ->label(new HtmlString('Cargo Name <sup class="font-medium text-danger-700">*</sup>')),

                TextInput::make('description')
                    ->rules('required')
                    ->validationAttribute('Convertion Rate')
                    ->label(new HtmlString('Description <sup class="font-medium text-danger-700">*</sup>')),

                TextInput::make('hsn_code')
                    ->rules('required')
                    ->validationAttribute('Convertion Rate')
                    ->label(new HtmlString('HSN Code <sup class="font-medium text-danger-700">*</sup>')),

                Toggle::make('active')
                    ->hiddenOn('create')
                    ->columnSpan(2)
                    ->default(1),

            ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('cargo_name')
                    ->label('Cargo Name')
                    ->searchable(),

                TextColumn::make('description')
                    ->searchable(),

                TextColumn::make('hsn_code')
                    ->searchable(),

                BooleanColumn::make('active'),
            ])
            ->actions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCargos::route('/'),
//            'create' => Pages\CreateCargo::route('/create'),
//            'edit' => Pages\EditCargo::route('/{record}/edit'),
        ];
    }

//    public static function getGloballySearchableAttributes(): array
//    {
//        return [];
//    }
}
