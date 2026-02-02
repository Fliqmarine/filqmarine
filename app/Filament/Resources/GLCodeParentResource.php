<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GLCodeParentResource\Pages;
use App\Filament\Resources\GLCodeParentResource\RelationManagers;
use App\Models\GLCodeParent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GLCodeParentResource extends Resource
{
    protected static ?string $model = GLCodeParent::class;

    protected static ?string $navigationGroup = 'Master';

    protected static ?string $navigationLabel = 'GL Code Parent';

    protected static ?string $label = 'GL Code Parent';

    protected static ?int $navigationSort = 15;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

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
                Forms\Components\TextInput::make('name')->label('Name')->unique()->required(),
                Forms\Components\TextInput::make('code')->label('Code')->required(),
                Forms\Components\Select::make('type')->label('Type')->options([
                    'Income' => 'Income',
                    'Expense' => 'Expense',
                ]),
                Forms\Components\Toggle::make('status')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Name')->searchable(),
                Tables\Columns\TextColumn::make('code')->label('Code')->searchable(),
                Tables\Columns\TextColumn::make('type')->label('Type')->searchable(),
                IconColumn::make('status')->boolean()->label('Status')->searchable(),
            ])->emptyStateHeading('No Data Found')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->visible(auth()->user()->hasRole('super_admin'))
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
            'index' => Pages\ListGLCodeParents::route('/'),
//            'create' => Pages\CreateGLCodeParent::route('/create'),
//            'edit' => Pages\EditGLCodeParent::route('/{record}/edit'),
        ];
    }
}
