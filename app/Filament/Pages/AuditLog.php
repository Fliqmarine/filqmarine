<?php

namespace App\Filament\Pages;

use App\Models\Audit;
use App\Models\KeyAccountManager;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;

class AuditLog extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.audit-log';

    protected static ?string $title = 'Stocks Audit Log';

    protected static ?string $navigationGroup = 'Audit Logs';

    public static function shouldRegisterNavigation(): bool
    {

        if(auth()->user()->hasRole('super_admin')) {
            return false;
        }
        return false;
    }


    public function table(Table $table): Table
    {
        return $table
            ->query(Audit::query())
            ->columns([
                TextColumn::make('event')->badge()
                    ->colors([
                        'success' => 'created',
                        'warning' => 'updated',
                        'danger'  => 'deleted',
                    ])
                    ->label('Action'),

//                TextColumn::make('auditable_type')
//                    ->label('Model')
//                    ->formatStateUsing(fn ($state) => class_basename($state)),
//
//                TextColumn::make('auditable_id')
//                    ->label('Record ID'),

                TextColumn::make('user_id')->label('User')
                    ->getStateUsing(function ($record){
                       if ($record->user_id) {
                           $user = User::where('id', $record->user_id)->first();
                           if ($user) {
                               return $user->name ?? null;
                           }
                       }
                    }),

                TextColumn::make('stock_id')->label('Stock ID')
                    ->getStateUsing(function ($record) {
                    if($record->auditable_id){
                        $stock = StockEntry::find($record->auditable_id);
                        if($stock){
                            return $stock->stock_entry_no ?? null;
                        }
                    }
                })
                    ->action(function (Audit $record) {
                    return $this->dispatch('openSlideover','audit.stock-audit',['audit_id' => $record->id]);
                }),

                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d M Y'),
            ])
            ->emptyStateHeading('No data found')
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('event')->searchable()
                    ->options([
                    'created' => 'created',
                    'updated' => 'updated',
//                    'deleted' => 'deleted',
                    ]),

                SelectFilter::make('user_id')->label('Key Account Manager')->options(function () {
                    return User::role(['Key Account Manager','super_admin'])->pluck('name','id')->toArray();
                })->searchable()->placeholder('All')->multiple(),

                Filter::make('from_date')
                    ->form([
                        DatePicker::make('from')->label('Date From')->closeOnDateSelection()->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            );
                    }),
                Filter::make('to_date')
                    ->form([
                        DatePicker::make('to')->label('Date To')->closeOnDateSelection()->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['to'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->filtersLayout(FiltersLayout::AboveContent);
    }





}
