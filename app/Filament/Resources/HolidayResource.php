<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HolidayResource\Pages;
use App\Filament\Resources\HolidayResource\RelationManagers;
use App\Models\Holiday;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use PragmaRX\Countries\Package\Countries;

class HolidayResource extends Resource
{
    protected static ?string $model = Holiday::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Master';

    protected static ?int $navigationSort = 12;

    public static function shouldRegisterNavigation(): bool
    {
        if (auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin')) {
            return true;
        }
        return false;
    }

    public static function form(Form $form): Form
    {
        $country = new Countries();
        return $form
            ->schema([
                Select::make('country')->searchable()->required()
                    ->options(function () use ($country) {
                        $all = ['All' => 'All'];
                        $countryList = $country->all()->pluck('name.common', 'name.common')->toArray();
                        return array_merge($all,$countryList);
                    })->multiple(),
                Forms\Components\TextInput::make('description')->required(),
                Forms\Components\DatePicker::make('holiday_from')->required()->closeOnDateSelection(),
                Forms\Components\DatePicker::make('holiday_to')->required()->closeOnDateSelection(),
                Forms\Components\DatePicker::make('visible_from')->required()->closeOnDateSelection(),
                Forms\Components\DatePicker::make('visible_to')->required()->closeOnDateSelection(),
                Forms\Components\DatePicker::make('booking_cutoff')->required()->closeOnDateSelection(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('country')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('description')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('holiday_from')->date('d-m-Y')->sortable(),
                Tables\Columns\TextColumn::make('holiday_to')->date('d-m-Y')->sortable(),
                Tables\Columns\TextColumn::make('visible_from')->date('d-m-Y')->sortable(),
                Tables\Columns\TextColumn::make('visible_to')->date('d-m-Y')->sortable(),
                Tables\Columns\TextColumn::make('booking_cutoff')->date('d-m-Y')->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
            ])
            ->groupedBulkActions([
//                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHolidays::route('/'),
//            'create' => Pages\CreateHoliday::route('/create'),
//            'edit' => Pages\EditHoliday::route('/{record}/edit'),
        ];
    }
}
