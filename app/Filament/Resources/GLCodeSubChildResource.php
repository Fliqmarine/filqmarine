<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GLCodeSubChildResource\Pages;
use App\Filament\Resources\GLCodeSubChildResource\RelationManagers;
use App\Models\GLCodeChild;
use App\Models\GLCodeParent;
use App\Models\GLCodeSubChild;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GLCodeSubChildResource extends Resource
{
    protected static ?string $model = GLCodeSubChild::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Master';

    protected static ?string $navigationLabel = 'GL Code Sub Child';

    protected static ?string $label = 'GL Code Sub Child';
    protected static ?string $pluralLabel = 'GL Code Sub Child';

    protected static ?int $navigationSort = 17;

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
                Forms\Components\Select::make('gl_code_parent_id')
                    ->label('GL Code Parent')
                    ->options(GLCodeParent::pluck('name','id'))
                    ->searchable()
                    ->required()
                    ->reactive(),

                Forms\Components\Select::make('gl_code_child_id')
                    ->label('GL Code Child')
//                    ->options(GLCodeChild::pluck('name','id'))
                    ->options(function (callable $get) {
                        $parentId = $get('gl_code_parent_id');

                        if (!$parentId) {
                            return [];
                        }
                        return GLCodeChild::where('gl_code_parent_id', $parentId)->pluck('name', 'id');
                    })
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('name')->label('Name')->unique()->required(),
                Forms\Components\TextInput::make('code')->label('Code')->required(),
                Forms\Components\Toggle::make('status')->label('Status')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('glCodeParent.name')->label('GL Code Parent'),
                Tables\Columns\TextColumn::make('glCodeChild.name')->label('GL Code Child'),
                Tables\Columns\TextColumn::make('name')->label('Name')->searchable(),
                Tables\Columns\TextColumn::make('code')->label('Code')->searchable(),
                Tables\Columns\IconColumn::make('status')->label('Status')->boolean(),
            ])->emptyStateHeading('No Data Found')->defaultSort('id','desc')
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
            'index' => Pages\ListGLCodeSubChildren::route('/'),
//            'create' => Pages\CreateGLCodeSubChild::route('/create'),
//            'edit' => Pages\EditGLCodeSubChild::route('/{record}/edit'),
        ];
    }
}
