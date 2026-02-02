<?php

namespace App\Filament\Resources;

use _PHPStan_62c6a0a8b\React\Socket\TcpConnector;
use App\Enums\PaymentTerm;
use App\Filament\Resources\VendorResource\Pages;
use App\Models\Currency;
use App\Models\Vendor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VendorResource extends Resource
{
    protected static ?string $model = Vendor::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Master';
    public static function shouldRegisterNavigation(): bool
    {
        if (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Finance') || auth()->user()->hasRole('Finance Manager')) {
            return true;
        }
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')->unique()->required()->label('Name'),
                Forms\Components\Select::make('currency_id')->label('Currency')->options(Currency::pluck('code', 'id')),
                Forms\Components\Select::make('payment_term')->label('Payment Term')->options(PaymentTerm::asArray()),
                Forms\Components\Toggle::make('status')->label('Status')->default(1)->columnSpan(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Name'),
                TextColumn::make('currency_id')->label('Currency'),
                TextColumn::make('payment_term')->label('Payment Term'),
                Tables\Columns\IconColumn::make('status')->boolean()->label('Status'),
            ])->emptyStateHeading('No Data Found')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->visible(function (){
                        if (auth()->user()->hasRole('super_admin')) {
                            return true;
                        }
                        return false;
                    }),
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
            'index' => Pages\ListVendors::route('/'),
//            'create' => Pages\CreateVendor::route('/create'),
//            'edit' => Pages\EditVendor::route('/{record}/edit'),
        ];
    }
}
