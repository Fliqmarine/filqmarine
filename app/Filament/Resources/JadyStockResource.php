<?php

namespace App\Filament\Resources;

use App\Filament\Pages\JadyStock\MoveStock;
use App\Filament\Resources\JadyStockResource\Pages;
use App\Filament\Resources\JadyStockResource\RelationManagers;
use App\Models\JadyStock;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class JadyStockResource extends Resource
{
    protected static ?string $model = JadyStock::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Stocks';

    protected static ?int $navigationSort = 8;

    public static function shouldRegisterNavigation(): bool
    {
        if (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Key Account Manager')) {
            return true;
        }
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('stock_id')->label('Stock ID'),
                Tables\Columns\TextColumn::make('vessel_name')->label('Vessel Name'),
                Tables\Columns\TextColumn::make('po_no')->label('PO No'),
                Tables\Columns\TextColumn::make('supplier')->label('Supplier'),
                Tables\Columns\TextColumn::make('entry_date')->label('Entry Date'),
                Tables\Columns\TextColumn::make('transit_id')->label('Transit ID')
                    ->getStateUsing(function ($record){
                        if (!empty($record->transit_id)) {
                            return $record->transit_id;
                        }
                        else {
                            return '-';
                        }
                    }),
                Tables\Columns\TextColumn::make('cargo_value')->label('Cargo Value'),
                Tables\Columns\TextColumn::make('cargo_location')->label('Cargo Location'),
                Tables\Columns\TextColumn::make('mode_of_arrival')->label('Mode of arrival'),
                Tables\Columns\TextColumn::make('stock_status')->label('Stock Status')->badge()->color('success'),
//                Tables\Columns\TextColumn::make('created_at')->label('Created at'),

            ])
            ->recordUrl(null)
            ->filters([
                Tables\Filters\SelectFilter::make('vessel_name')
                    ->searchable()
                    ->multiple()
                    ->options(JadyStock::pluck('vessel_name','vessel_name')->toArray()),
                Tables\Filters\SelectFilter::make('po_no')->label('PO No')
                    ->searchable()
                    ->options(JadyStock::pluck('po_no','po_no')->toArray()),
                Tables\Filters\SelectFilter::make('supplier')->label('Supplier')
                    ->searchable()
                    ->options(JadyStock::pluck('supplier','supplier')->toArray()),
                Tables\Filters\SelectFilter::make('stock_status')->label('stock status')
                    ->searchable()
                    ->options(JadyStock::whereNotNull('stock_status')
                        ->pluck('stock_status','stock_status')
                        ->toArray()),

            ])->filtersLayout(Tables\Enums\FiltersLayout::AboveContent)
            ->actions([
//                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('move_to_stock')->label('Move to Stock')->icon('heroicon-o-arrow-up')
                    ->color('primary')->button()
                    ->url(fn(JadyStock $record) => MoveStock::getUrl(['jady_id' => $record->id]))
                    ->visible(function (JadyStock $record) {
                        if ($record->stock_status == 'Stock Moved') {
                            return false;
                        }
                            return true;
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
//                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListJadyStocks::route('/'),
            'create' => Pages\CreateJadyStock::route('/create'),
            'edit' => Pages\EditJadyStock::route('/{record}/edit'),
        ];
    }
}
