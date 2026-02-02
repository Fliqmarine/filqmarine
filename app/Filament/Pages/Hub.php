<?php

namespace App\Filament\Pages;

use App\Helpers\Helper;
use App\Models\ContactList;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class Hub extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.hub';

    protected static ?string $navigationGroup = 'Master';

    protected static ?int $navigationSort = 11;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                function(){
                    $query = ContactList::query();
                    if(Auth::user()->hasRole('Client') || Auth::user()->hasRole('Client User')){
                        $contact = ContactList::find(Helper::contactListId(auth()->id()));
                        $hubIds = (array)$contact->hub_id;
                        if(count($hubIds) > 0) {
                            return $query->whereIn('id', $hubIds)->orderBy('country');
                        }
                    }

                    return $query->whereGroupId(2)->orderBy('country');

                }
            )
            ->columns([

                TextColumn::make('unique_id')->label('Contact Code'),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('station_code'),

                TextColumn::make('email')->formatStateUsing(function (ContactList $record) {

                    if(Auth::user()->hasRole('Client') || Auth::user()->hasRole('Client User')){
                        return 'operations@fliqmarine.com';
                    }
                    return $record->email;
                })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('telephone_no'),

                TextColumn::make('country'),

//                TextColumn::make('oppManager.name')
//                    ->searchable()
//                    ->sortable(),

                BooleanColumn::make('active'),
            ])
//            ->filters([
//                SelectFilter::make('country')->options(function () {
//                    return ContactList::orderBy('country')->groupBy('country')->pluck('country', 'country')->toArray();
//                })->label('Country')->searchable()->multiple()
//            ])
            ->filtersLayout(filtersLayout: FiltersLayout::AboveContent)
            ->actions([
                Action::make('copy_hub')->label('Copy Hub')->action(function (ContactList $record) {
                    $consignee = ContactList::find($record->id);
                    $html = '<h5 class="text-2xl font-bold tracking-tight text-black-900 dark:text-white"><b>'.$consignee->country.'</b><br>';
                    $html .= '<span class="text-2xl font-bold tracking-tight text-black-900 dark:text-white">'. $consignee->name .'<br>'.
                        optional($consignee)->address.'<br><br><b>Email Address: </b>operations@fliqmarine.com<br><b>Phone: </b>'. $consignee->telephone_no .'</span></h5>';


                    $this->dispatch('copyClipBoardSelected',['newName' => $html]);
                })->icon('heroicon-o-document-duplicate')->iconButton()->tooltip('Copy')->size('lg')->color('warning'),
            ]);
    }
}
