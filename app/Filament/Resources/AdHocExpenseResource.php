<?php

namespace App\Filament\Resources;

use App\Exports\AdhocExpenseExport;
use App\Exports\ApExpenseExport;
use App\Exports\ContactlistExport;
use App\Filament\Pages\APExpense\Edit;
use App\Filament\Pages\APExpense\PaymentEdit;
use App\Filament\Pages\APExpense\View;
use App\Filament\Resources\AdHocExpenseResource\Pages;
use App\Filament\Resources\AdHocExpenseResource\RelationManagers;
use App\Models\AdHocExpense;
use App\Models\APExpense;
use App\Models\ContactList;
use App\Models\Currency;
use App\Models\GLCodeChild;
use App\Models\GLCodeParent;
use App\Models\GLCodeSubChild;
use App\Models\Vendor;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Facades\Excel;

class AdHocExpenseResource extends Resource
{
    protected static ?string $model = APExpense::class;

    protected static ?string $navigationIcon = 'heroicon-o-plus-circle';

    protected static ?string $navigationGroup = 'Finance';

    protected static ?string $label = 'Expenses';

    protected static ?string $slug = 'Expenses';

    protected static ?int $navigationSort = 5;

    protected function shouldPersistTableFiltersInSession(): bool
    {
        return true;
    }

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
                Forms\Components\Group::make()->schema([
                Forms\Components\DatePicker::make('expense_date')
                    ->required()
                    ->label('Date')
                    ->default(now())
                    ->columnSpan(4),
                Forms\Components\Select::make('vendor_name')
                    ->label('Vendor Name')
                    ->options(ContactList::where('group_id','!=',8)->pluck('name','id'))
                    ->searchable()
                    ->required()
                    ->columnSpan(4),
                Forms\Components\TextInput::make('amount')
                    ->required()
                    ->maxLength(255)
                    ->columnSpan(4),
                Forms\Components\Select::make('currency_id')
                    ->label('Currency')
                    ->relationship('currency','name')
                    ->preload()
                    ->searchable()
                    ->required()
                    ->columnSpan(4),
                Forms\Components\TextInput::make('purchase')
                    ->required()
                    ->maxLength(255)
                    ->columnSpan(4),
                SpatieMediaLibraryFileUpload::make('media')->label('Attach Document')->collection('adhoc_expense_documents')
                    ->multiple()
                    ->placeholder('Upload')
                    ->columnSpan(4)
                ])->columnSpan(8)->columns(8)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(APExpense::query())
            ->columns([
                Tables\Columns\TextColumn::make('vendorName.name')->label('Vendor')->searchable(),
                Tables\Columns\TextColumn::make('vendor_inv_no')->label('Vendor Inv no')->searchable(),
                Tables\Columns\TextColumn::make('invoice_amount')->label('Invoice Amount'),
                Tables\Columns\TextColumn::make('currencyName.code')->label('Currency'),
                Tables\Columns\TextColumn::make('glParent.name')->label('GL Code Parent')->searchable(),
                Tables\Columns\TextColumn::make('glChild.name')->label('GL Code Child')->searchable(),
                Tables\Columns\TextColumn::make('outstanding_amount')->label('Outstanding Amount')->searchable(),
                Tables\Columns\TextColumn::make('vendor_inv_date')->label('Vendor Invoice Date')->searchable(),
                Tables\Columns\TextColumn::make('vendor_due_date')->label('Invoice Due Date')->searchable(),
                Tables\Columns\TextColumn::make('payment_status')->label('Payment Status')->searchable()
                    ->color(function (APExpense $record){
                        if ($record->payment_status == 'Partially Paid') {
                            return 'warning';
                        }
                        if ($record->payment_status == 'Paid') {
                            return 'success';
                        }
                        else{
                            return 'danger';
                        }
                    })->badge(),
                Tables\Columns\TextColumn::make('status')->label('Status')->badge()->searchable()
                    ->color(function (APExpense $record){
                        if ($record->status == 'Review Pending') {
                            return 'primary';
                        }
                        if ($record->status == 'Approval Pending') {
                            return 'warning';
                        }
                        if ($record->status == 'Approved') {
                            return 'success';
                        }
                        if ($record->status == 'Reopen Request Approved') {
                            return 'success';
                        }
                        else{
                            return 'danger';
                        }
                    }),
                ViewColumn::make('docs')->view('pages.ap-expense.pdf-view'),
//                Tables\Columns\TextColumn::make('expense_date')
//                    ->date()
//                    ->label('Date'),
//                Tables\Columns\ViewColumn::make('Docs')->view('tables.columns.ad-hoc-expense-pdf'),
//                Tables\Columns\TextColumn::make('vendor.name')
//                    ->label('Vendor Name')
//                ->searchable(),
//                Tables\Columns\TextColumn::make('amount')->formatStateUsing(function (AdHocExpense $record){
//                    return number_format($record->amount,2).' '.$record->currency->name;
//                }),
//                Tables\Columns\TextColumn::make('purchase')
//                    ->searchable(),
            ])
            ->defaultSort('id','desc')
            ->filters([
                Tables\Filters\SelectFilter::make('vendor_id')->label('Vendor')
                    ->options(Vendor::pluck('name','id'))->searchable(),
                Tables\Filters\SelectFilter::make('gl_code_parent_id')->label('GL Code Parent')
                    ->options(GLCodeParent::pluck('name','id'))->searchable(),
                Tables\Filters\SelectFilter::make('gl_code_child_id')->label('GL Code Child')
                    ->options(GLCodeChild::pluck('name','id'))->searchable(),
                Tables\Filters\SelectFilter::make('gl_code_sub_child_id')->label('GL Code Sub Child')
                    ->options(GLCodeSubChild::pluck('name','id'))->searchable(),

                Tables\Filters\SelectFilter::make('currency_id')->label('Currency')
                    ->options(Currency::pluck('code','id'))->searchable(),

                Tables\Filters\SelectFilter::make('payment_status')->label('Payment Status')
                    ->options([
                        'Partially Paid' => 'Partially Paid',
                        'Paid' => 'Paid',
                    ])->searchable(),
                Tables\Filters\SelectFilter::make('status')->label('Status')
                    ->options([
                        'Review Pending' => 'Review Pending',
                        'Approval Pending' => 'Approval Pending',
                        'Approved' => 'Approved',
                    ])->searchable(),

                Filter::make('from_date')
                    ->form([
                        DatePicker::make('from')->label('Date From (Invoice)')->closeOnDateSelection(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('vendor_inv_date', '>=', $date),
                            );
                    }),
                Filter::make('to_date')
                    ->form([
                        DatePicker::make('to')->label('Date To (Invoice)')->closeOnDateSelection(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['to'],
                                fn (Builder $query, $date): Builder => $query->whereDate('vendor_inv_date', '<=', $date),
                            );
                    }),

                Filter::make('from_due_date')
                    ->form([
                        DatePicker::make('from')->label('Date From (Invoice Due)')->closeOnDateSelection(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('vendor_due_date', '>=', $date),
                            );
                    }),
                Filter::make('to_due_date')
                    ->form([
                        DatePicker::make('to')->label('Date To (Invoice Due)')->closeOnDateSelection(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['to'],
                                fn (Builder $query, $date): Builder => $query->whereDate('vendor_due_date', '<=', $date),
                            );
                    }),
                Filter::make('Vendor')
                    ->form([
                        Select::make('vendor_inv_no')
                            ->label('Vendor Inv No')
                            ->reactive()
                            ->options(function (callable $get) {
                                return APExpense::pluck('vendor_inv_no', 'vendor_inv_no');
                            })
                            ->searchable()
                            ->multiple(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['vendor_inv_no'],
                                fn (Builder $query): Builder => $query->whereIn('vendor_inv_no', array_map('trim', (array) $data['vendor_inv_no']))
                            );
                    }),

            ],\Filament\Tables\Enums\FiltersLayout::AboveContent)
            ->actions([
                Tables\Actions\Action::make('review')->label('Review')
                    ->requiresConfirmation()->button()
                    ->action(function (APExpense $record) {
                        $record->update(['status' => 'Approval Pending']);
                        Notification::make('Reviewed')->title('Reviewed Successfully')->success()->color('green')->send();
                    })
                    ->visible(function (APExpense $record){
                        if (auth()->user()->hasRole('Finance Manager') || auth()->user()->hasRole('super_admin')) {
                            if ($record->status == 'Review Pending') {
                                return true;
                            }
                            return false;
                        }
                        return false;
                    }),
                Tables\Actions\Action::make('approve')->label('Approve')
                    ->requiresConfirmation()->button()->color('success')
                    ->action(function (APExpense $record) {
                        $record->update(['status' => 'Approved']);
                        Notification::make()->title('Approved Successfully')->success()->color('green')->send();
                    })
                    ->visible(function (APExpense $record){
                        if (auth()->user()->hasRole('super_admin')) {
                            if ($record->status == 'Approval Pending') {
                                return true;
                            }
                            return false;
                        }
                        return false;
                    }),
                Tables\Actions\Action::make('re_open')->label('Reopen Task')
                    ->requiresConfirmation()->button()->color('warning')
                    ->action(function (APExpense $record) {
                        $record->update([
                            'reopen_task' => 1,
                            'status' => "Reopen Requested"
                        ]);
                        Notification::make()->title('Re-opened Successfully')->success()->color('green')->send();
                    })
                    ->visible(function (APExpense $record){
                        if (auth()->user()->hasRole('super_admin')) {
                            if ($record->reopen_task == 0) {
                                return true;
                            }
                            return false;
                        }
                        return false;
                    }),
                Tables\Actions\Action::make('re_open_approve')->label('Approve Reopen Request')
                    ->requiresConfirmation()->button()->color('success')
                    ->action(function (APExpense $record) {
                        $record->update([
                            'reopen_task' => 2,
                            'status' => "Reopen Request Approved"
                        ]);
                        Notification::make()->title('Re-open Request Approved Successfully')->success()->color('green')->send();
                    })
                    ->visible(function (APExpense $record){
                        if (auth()->user()->hasRole('super_admin')) {
                            if ($record->reopen_task == 1) {
                                return true;
                            }
                            return false;
                        }
                        return false;
                    }),
                Tables\Actions\Action::make('edit')->label('Payment')->icon('heroicon-o-banknotes')
                    ->url(fn (APExpense $record): string => Edit::getUrl(['expense_id' => $record->id]))
                    ->visible(function (APExpense $record) {
                        if (auth()->user()->hasRole('Finance') || auth()->user()->hasRole('Finance Manager') || auth()->user()->hasRole('super_admin')) {
                            if ($record->payment_status == 'Paid') {
                                return false;
                            }
                            return true;
                        }
                        return false;
                    }),
                Tables\Actions\Action::make('payment_edit')->label('Edit')->icon('heroicon-o-pencil')->button()->color('warning')
                    ->url(fn (APExpense $record): string => PaymentEdit::getUrl(['expense_id' => $record->id]))
                    ->visible(function (APExpense $record) {
                        if (auth()->user()->hasRole('Finance') || auth()->user()->hasRole('super_admin')) {
                            if ($record->reopen_task == 2) {
                                return true;
                            }
                                return false;
                        }
                        return false;
                    }),
                Tables\Actions\Action::make('view')->label('View')->icon('heroicon-o-eye')
                    ->url(fn (APExpense $record): string => View::getUrl(['expense_id' => $record->id])),
            ])
            ->groupedBulkActions([
//                Tables\Actions\DeleteBulkAction::make(),
                    BulkAction::make('export')->action(function (Collection $records){
                        $expenseIds = $records->pluck('id')->toArray();
                        return Excel::download(new ApExpenseExport($expenseIds), 'expense-report.xlsx',);
                    })
                    ->visible(function (){
                        if (auth()->user()->hasRole('super_admin')) {
                            return true;
                        }
                        return false;
                    }),
//                BulkAction::make('export')->action(function (Collection $records){
//                    $expenseIds = $records->pluck('id')->toArray();
//                    return Excel::download(new AdhocExpenseExport($expenseIds), 'adhoc-expense.xlsx',);
//                }),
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
            'index' => Pages\ListAdHocExpenses::route('/'),
//            'create' => Pages\CreateAdHocExpense::route('/create'),
//            'edit' => Pages\EditAdHocExpense::route('/{record}/edit'),
        ];
    }
}
