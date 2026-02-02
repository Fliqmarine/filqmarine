<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GLCodeChildResource\Pages;
use App\Filament\Resources\GLCodeChildResource\RelationManagers;
use App\Models\GLCodeChild;
use App\Models\GLCodeParent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GLCodeChildResource extends Resource
{
    protected static ?string $model = GLCodeChild::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Master';

    protected static ?string $navigationLabel = 'GL Code Child';

    protected static ?string $label = 'GL Code Child';
    protected static ?string $pluralLabel = 'GL Code Child';

    protected static ?int $navigationSort = 16;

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
                Forms\Components\Select::make('gl_code_parent_id')->label('GL Code Parent')
                    ->options(GLCodeParent::pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                Forms\Components\TextInput::make('name')->label('Name')->unique()
                    ->required(),
                Forms\Components\TextInput::make('code')->label('Code')
                    ->required(),
                Forms\Components\Toggle::make('status')->label('Status')->default(true)->columnSpan(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('glCodeParent.name')->label('GL Code Parent'),
                Tables\Columns\TextColumn::make('name')->label('Name'),
                Tables\Columns\TextColumn::make('code')->label('Code'),
                Tables\Columns\IconColumn::make('status')->label('Status')->boolean(),
            ])->emptyStateHeading('No Data Found')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->visible(auth()->user()->hasRole('super_admin')),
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
            'index' => Pages\ListGLCodeChildren::route('/'),
//            'create' => Pages\CreateGLCodeChild::route('/create'),
//            'edit' => Pages\EditGLCodeChild::route('/{record}/edit'),
        ];
    }
}
