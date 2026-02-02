<?php

namespace App\Filament\Pages;

use App\Enums\ManifestStatus;
use App\Enums\ModeArrival;
use App\Enums\QuoteRequestStatus;
use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Exports\ManifestlistExport;
use App\Helpers\Helper;
use App\Models\AdHocQuote;
use App\Models\AirportCode;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\EmailAlert;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\ManifestRevision;
use App\Models\ManifestVessel;
use App\Models\QuoteRequest;
use App\Models\Stock;
use App\Models\StockEntry;
use App\Models\StockEntryDetail;
use App\Models\User;
use BezhanSalleh\FilamentShield\Traits\HasFilamentShield;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ManifestList extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    public $manifest, $manifest_revisions, $slugs = null;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.manifest-list';

    protected static ?string $navigationGroup = 'Manifest';

    protected static ?string $title = 'Manifested';

    protected static ?string $slug = 'manifest';

    protected static ?string $navigationLabel = 'Manifested';

    public $isActive;

    protected $listeners = ['refreshingTable' => 'triggerJavaScript'];

    public function mount(Request $request)
    {
        $this->isActive = $request->get('isActive');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(function () {
                if ($this->slugs) {
                    $manifest = \App\Models\Manifest::query()->whereClientId($this->slugs);
                    return $manifest;
                }

//        if (auth()->user()->hasRole('Key Account Manager')) {
//            return Manifest::whereIn('client_id', Helper::keyAccClientIds())->orderByDesc('id');
//        }

                if (auth()->user()->hasRole('Client')) {
                    return Manifest::where('client_id', Helper::contactListId(auth()->id()))->whereIn('status',[ManifestStatus::ManifestSent,ManifestStatus::ManifestCreated])->orderByDesc('id');
                }
                if (auth()->user()->hasRole('Agent')) {
                    return Manifest::where('station_code',Helper::contactListId(auth()->id()))->orderByDesc('id');
                }
                return Manifest::query()->orderByDesc('id');
            })
            ->columns([
                TextColumn::make('created_at')->label('Date')->date($format = 'd-m-Y'),
                TextColumn::make('quote')->label('Quote No')->searchable(query: function (Builder $query, string $search): Builder {
                    $quote = QuoteRequest::where('quote_ref','like', "%".$search."%")->pluck('id')->toArray();
                    return $query->whereIn('quote_id', $quote);
                })->getStateUsing(function (Manifest $record) {
                    if($record->quote && $record->quote->quote_ref) {
                        $adHocQuote = AdHocQuote::whereLinkRefNo($record->quote->quote_ref)->first();
                        if ($adHocQuote) {
                            return $adHocQuote->quote_ref . '<br>' . $record->quote->quote_ref;
                        } else {
                            return $record->quote->quote_ref;
                        }
                    }
                })->html(),
                TextColumn::make('status')->getStateUsing(function (Manifest $record) {
                    $preAlert = \App\Models\PreAlert::wherePreAlertCode($record->manifest_code)->first();
                    $status = $record->status;
                    $bgColor = 'text-white bg-primary-500';
                    if($record->status == ManifestStatus::PreAlertCreated){
                        $bgColor = 'text-white bg-yellow-500';
                    }
                    if($record->status == ManifestStatus::PreAlertStage2){
                        $bgColor = 'text-white bg-orange-500';
                    }
                    if($record->status == ManifestStatus::PreAlertStage3){
                        $bgColor = 'text-white bg-red-500';
                    }
                    if($record->status == ManifestStatus::ManifestSent){
                        $bgColor = 'text-white bg-gray-500';
                    }
                    if($record->status == ManifestStatus::PreAlertStage4){
                        $bgColor = 'text-white bg-green-500';
                    }
//                if($preAlert && $preAlert->stage_status == "Stage 3"){
//                    $status = "PreAlert Stage 3";
//                    $bgColor = 'text-white bg-red-500';
//                }
                    $res = '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl '.$bgColor.' whitespace-pre">
            '.$status.'
        </span> ';

                    return $res;
                })->html()->searchable()
                    ->extraAttributes(function (Manifest $record){
                        $classStatus = '';
                        $preAlert = \App\Models\PreAlert::wherePreAlertCode($record->manifest_code)->first();
                        $status = $record->status;
                        if($preAlert && $preAlert->stage_status == "Stage 3" && $preAlert->is_mail > 0 ){
                            $classStatus = 'dg-color';
                        }
                        return [
                            'class' => $classStatus,
                        ];
                    }),
                TextColumn::make('manifest_code')->label('Manifest No')
                    ->action(function (Manifest $record) {
                        if((auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin'))) {
                            return $this->dispatch('openModal', component: 'manifest.view', arguments: ['manifestId' => $record->id]);
                        }
                        if (auth()->user()->hasRole('Agent')) {
                            return ;
                        }
                        else{
                            return $this->dispatch('openSlideover', 'client.manifest-detail', ['manifest_id' => $record->id]);
                        }
                    }),
                TextColumn::make('vessel_id')->label('Vessel Name')->formatStateUsing(function (\App\Models\Manifest $record) {
                    $vessalName = \App\Helpers\Helper::getVesselName($record->vessel_id) ?? '-';
                    return $vessalName;
                })->searchable(),
                TextColumn::make('mode_of_arrival')->label('Mode'),
                TextColumn::make('origin')->label('Origin')->getStateUsing(function (Manifest $record){
                    $airportCode = $record->stationCode->station_code ?? ' ';
                    $country = $record->stationCode->country ?? ' ';
                    return $airportCode.' ('.$country.')';
                }),
                TextColumn::make('destination')->getStateUsing(function (Manifest $record){
                    $airportCode = $record->consigneeAirport->airport_code ?? ' ';
                    $country = $record->consigneeAirport->country_name ?? ' ';
                    return $airportCode.' ('.$country.')';
                })->label('Destination'),
                TextColumn::make('package')->getStateUsing(function (Manifest $record){
                    $stock = ManifestDetail::whereManifestId($record->id)->pluck('stock_entry_id')->toArray();
                    $stock = array_unique($stock);
                    $package = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('pieces');
                    return $package;
                })->label('No of packages'),
                TextColumn::make('weight')->getStateUsing(function (Manifest $record){
                    $stock = ManifestDetail::whereManifestId($record->id)->pluck('stock_entry_id')->toArray();
                    $stock = array_unique($stock);
                    $weight = StockEntryDetail::whereIn('stock_entry_id',$stock)->sum('weight');
                    return $weight;
                })->label('Total Weight'),
                TextColumn::make('activation')->label('Activation')->date($format = 'd-m-Y'),
                TextColumn::make('deadline')->label('Deadline')->date($format = 'd-m-Y'),
                TextColumn::make('created_by')->label('Key Account Manager')->formatStateUsing(fn (Manifest $record) => $record->createdBy->name)->searchable(),
                ViewColumn::make('id')->label('PDF')->view('tables.columns.manifest-pdf')->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Agent')),
            ])
            ->actions([
                Action::make('edit')->label('Edit')->action(function (Manifest $record) {
                    $this->dispatch('openModal', component: 'manifest.edit', arguments: ["manifestId" => $record->id]);
                })->icon('heroicon-o-pencil')->visible(function (Manifest $record) {

                    $stockCheck = Stock::whereManifestId($record->id)->get();
                    $prealert = collect($stockCheck)->pluck('pre_alert_id')->toArray();
//                if(count(array_filter($prealert)) > 0){
//                    return false;
//                }
//                if ($record->status == ManifestStatus::ManifestSent || $record->status == ManifestStatus::ManifestCreated) {
//                    return true;
//                }
                    if(($record->status == ManifestStatus::ManifestSent || $record->status == ManifestStatus::ManifestCreated) && (auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin'))) {
                        return true;
                    }
                    return false;
                })->iconButton()->tooltip('Edit Manifest')->size('lg'),
                Action::make('revised_manifest')->label('Revised')->action(function (Manifest $record) {
                    $this->dispatch('openModal', component: 'manifest.revised', arguments: ["manifestId" => $record->id]);
                })->icon('heroicon-o-clipboard-document-list')->iconButton()->tooltip('Revised Manifest')->size('lg')->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin')),
                Action::make('send_mail')->label('Send Mail')->action(function (Manifest $record) {
                    $this->dispatch('openModal', component: 'manifest.send-email', arguments: ["manifestId" => $record->id]);
                })->icon('heroicon-o-envelope')->visible(function (Manifest $record) {
                    $mailAlert = EmailAlert::whereManifestId($record->id)->first();
                    if (auth()->user()->hasRole('Client') || auth()->user()->hasRole('Client User') || auth()->user()->hasRole('Agent')) {
                        return false;
//                    return true;
                    }
                    return true;
                })->iconButton()->tooltip('Send Mail')->size('lg'),
                Action::make('delete')->action(function (array $data, Manifest $record): void {
                    $manifestId = $record->id;
                    $manifestDetails = ManifestDetail::whereManifestId($manifestId)->get();
                    QuoteRequest::whereId($record->quote_id)->update([
                        'status' => QuoteRequestStatus::ManifestDeleted
                    ]);
                    foreach ($manifestDetails as $manifestDetail) {
                        // status update
                        $stock_entry = StockEntry::find($manifestDetail->stock_entry_id);
                        $stock_entry->status = StockEntryStatus::ONSTOCK;
                        $stock_entry->save();

                        ManifestDetail::find($manifestDetail->id)->delete();

                        // Stock History update
                        $stockExist = Stock::whereStockId($stock_entry->id)->whereManifestId($manifestId)->first();
                        if ($stockExist) {
                            $stock = Stock::find($stockExist->id);
                            $stock->manifest_id = null;
                            $stock->stock_status = $stock_entry->status;
                            $stock->consignee_id = null;
                            $stock->destination_station_id = null;
                            $stock->status = StockStatus::StockCreated;
                            $stock->save();
                        }
                    }
                    ManifestRevision::whereManifestId($manifestId)->delete();
                    ManifestVessel::whereManifestId($manifestId)->delete();
                    $record->delete($data);
                })->requiresConfirmation()->color('danger')->icon('heroicon-o-trash')->iconButton()->tooltip('Delete Manifest')->size('lg')->visible(function (Manifest $record){

                    if($record->status == ManifestStatus::PreAlertStage2 || $record->status == ManifestStatus::PreAlertStage4 || $record->status == ManifestStatus::PreAlertCreated ||  $record->status == ManifestStatus::PreAlertStage3){
                        return false;
                    }

                    if(auth()->user()->hasRole('super_admin')) {
                        return true;
                    }
                    return false;
                }),
                Action::make('create_pre_alert')->label('Create PreAlert')->button()->action(function (Manifest $record) {
                    $stocks = Stock::whereManifestId($record->id)->pluck('stock_id')->toArray();
                    $stock_entry = StockEntry::whereIn('id',$stocks)->whereActive(0)->count();
                    if($stock_entry > 0){
                        Notification::make()->title('Stock not approved')->send();
                    }else {
                        $this->dispatch('openModal', component: 'pre-alert.create', arguments: ["manifestId" => $record->id]);
                    }
                })->visible(function (Manifest $record) {
                    $mailAlert = EmailAlert::whereManifestId($record->id)->first();
                    if ($record->status == ManifestStatus::ManifestSent and $mailAlert and (auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin'))) {
                        return true;
                    }
                    return false;
                }),
                Action::make('mail_manifest')->label('Reminder Email')->action(function (Manifest $record) {
                    $this->dispatch('openModal', component: 'manifest.remainder-mail', arguments: ["manifestId" => $record->id]);
                })->icon('heroicon-o-envelope')->iconButton()->tooltip('Reminder Email')->size('lg')->color('success')->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin')),
//                Action::make('copy_consignee')->label('Copy Consignee')->action(function (Manifest $record) {
//                    $consignee = ContactList::find($record->consignee_id);
//                    $html = '<h5 class="text-2xl font-bold tracking-tight text-black-900 dark:text-white"><b>CONSIGNEE:</b><br>';
//                    $html .= '<span class="text-2xl font-bold tracking-tight text-black-900 dark:text-white">'. $consignee->name .'<br>'.
//                        optional($consignee)->address.'<br><br><b>Email Address: </b>'. $consignee->email .'<br><b>Phone: </b>'. $consignee->telephone_no .'</span></h5>';
//
//
//                    $this->dispatchBrowserEvent('copyClipBoardSelected',['newName' => $html]);
//                })->icon('heroicon-o-document-duplicate')->iconButton()->tooltip('Copy')->size('lg')->color('warning')->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin')),

            ])
            ->filters([
                SelectFilter::make('client_id')->options(function () {
                    return ContactList::whereIn('group_id', [1])->pluck('name','id')->toArray();
                })->label('Client')->searchable()->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin')),
                SelectFilter::make('vessel')->label('')->form([
                    Select::make('vessel_id')->label('Vessel')->multiple()
                        ->options(function (callable $get) {
                        if(auth()->user()->hasRole('Client')){
                            return ContactVessel::whereContactListId(Helper::contactListId(auth()->id()))->orderBy('vessel_name')->pluck('vessel_name', 'id')->toArray();
                        }
                        return ContactVessel::all()->pluck('vessel_detail','id')->toArray();
                    })->reactive()
                        ->getSearchResultsUsing(function (string $search) {
                            $excludedClientIds = [2233,56,1096,1044,2278,2950,2272,2019,2662,955,1765,2350,2684,2617,2079,1316];
                            $query = ContactVessel::where('vessel_name', 'like', '%' . $search . '%');
                            if (auth()->user()->hasRole('Agent')) {
                                $query->whereNotIn('contact_list_id', $excludedClientIds);
                            }
                            return $query
                                ->get()
                                ->mapWithKeys(function ($vessel) {
                                    return [$vessel->id => $vessel->vessel_detail];
                                })
                                ->toArray();
                        })
                ])->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when($data['vessel_id'], function (Builder $query) use ($data) {
                            foreach ($data['vessel_id'] as $id) {
                                $query->orWhereJsonContains('vessel_id', $id);
                            }
                        })
                        ;
                })->columnSpan(1)->columns(1),
                SelectFilter::make('station')->label('')->form([
                    Select::make('station_code')->label('Hub')
                        ->options(ContactList::whereIn('group_id', [2,3,4,5,6])->whereNotNull('station_code')->get()->pluck('station_detail','id'))->reactive()->searchable()->getSearchResultsUsing(function (string $search) {
                            $station_codes = ContactList::whereIn('group_id', [2,3,4,5,6])->whereNotNull('station_code')->get()->pluck('station_detail','id')->toArray();

                            if($search){
                                $station_codes = ContactList::whereIn('group_id', [2,3,4,5,6])->whereNotNull('station_code')->where('station_code', 'like', "%{$search}%")->get()->pluck('station_detail','id')->toArray();
                            }
                            return $station_codes;
                        })->reactive()
                        ->visible(function (){
                            if (auth()->user()->hasRole('Agent')) {
                                return false;
                            }
                            return true;
                        })
                ])->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['station_code'],
                            fn (Builder $query): Builder => $query->where('station_code',  $data['station_code']),
                        );
                })->columnSpan(1)->columns(1),
                SelectFilter::make('status')->options(function () {
                    return ManifestStatus::asSelectArray();
                })->multiple()->label('Status')->searchable()
//                ->query(function (Builder $query, array $data): Builder {
////                    dd($data);
//                    $status = $data['value'];
////                    if($status === 'PreAlert Stage 2') {
//////                        $manifestIds = Manifest::whereStatus($status)->pluck('id')->toArray();
////                        $manifestId = PreAlert::whereStageStatus('Stage 2')->pluck('manifest_id')->toArray();
////                    return $query
////                        ->when(
////                            $manifestId,
////                            fn(Builder $query): Builder => $query->whereIn('id', $manifestId),
////                        );
////                    }
////                    elseif($status === 'PreAlert Stage 3') {
//////                        $manifestIds = Manifest::whereStatus($status)->pluck('id')->toArray();
////                        $manifestId = PreAlert::whereStageStatus('Stage 3')->pluck('manifest_id')->toArray();
////                        return $query
////                            ->when(
////                                $manifestId,
////                                fn(Builder $query): Builder => $query->whereIn('id', $manifestId),
////                            );
////                    }else{
//                        return $query
//                            ->when(
//                                $status,
//                                fn(Builder $query): Builder => $query->where('status', $status),
//                            );
////                    }
//                })
                    ->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('Finance') || auth()->user()->hasRole('super_admin')),
                SelectFilter::make('vessel_po')->label('')->form([
                    Select::make('vessel_po')->label('Vessel PO')->options(function () {
                        return Stock::where('client_id', Helper::contactListId(auth()->id()))->whereIn('status',[ManifestStatus::ManifestSent,ManifestStatus::ManifestCreated])->whereNotNull('manifest_id')->pluck('vessel_po','manifest_id')->toArray();
                    })->reactive()->getSearchResultsUsing(function (string $search) {
                        $pos = Stock::whereNotNull('manifest_id')->pluck('vessel_po','manifest_id')->toArray();

                        if($search){
                            $pos = Stock::whereNotNull('manifest_id')->where('vessel_po', 'like', "%{$search}%")->pluck('vessel_po','manifest_id')->toArray();
                        }
                        return $pos;
                    })->searchable()->placeholder('All')->columnSpan(1),
                ])->query(function (Builder $query, array $data): Builder {
                    $manifestId = $data['vessel_po'];
                    return $query
                        ->when(
                            $manifestId,
                            fn (Builder $query): Builder => $query->where('id',  $manifestId),
                        );
                })->columnSpan(1)->columns(1),


                SelectFilter::make('created_by')->label('Key Account Manager')->options(function () {
                    return User::role(['Key Account Manager','super_admin'])->pluck('name','id')->toArray();
                })->searchable()->multiple()->placeholder('All')->columnSpan(1)->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin')),
                SelectFilter::make('consignee_id')->label('Consignee')->relationship('consignee_details', 'name')->searchable(),
                SelectFilter::make('destination')->label('')->form([
                    Select::make('destination_station_id')->label('Port Of Destination')->options(function () {
                        return AirportCode::get()->pluck('airport_name_code','id')->toArray();
                    })->reactive()->searchable()->placeholder('All')->columnSpan(1),
                ])->query(function (Builder $query, array $data): Builder {
                    $destination_station_id = $data['destination_station_id'];
//                dd($manifestIds);
                    return $query
                        ->when(
                            $destination_station_id,
                            fn (Builder $query): Builder => $query->whereRelation('quote','destination_airport_code',  $destination_station_id),
                        );
                })->columnSpan(1)->columns(1),
                SelectFilter::make('mode')->label('')->form([
                    Select::make('mode_of_arrival')->label('Mode')->options(function () {
                        return ModeArrival::asSelectArray();
                    })->reactive()->searchable()->placeholder('All')->columnSpan(1),
                ])->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['mode_of_arrival'],
                            fn (Builder $query): Builder => $query->whereJsonContains('mode_of_arrival',  $data['mode_of_arrival']),
                        );
                })->columnSpan(1)->columns(1),
                Filter::make('custom_search')
                    ->form([
                        TextInput::make('transit_no')->label('Transit No'),
                    ])->columnSpan(1)
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['transit_no'],
//                            fn (Builder $query, $transit_no): Builder => $query->where('transit_no', 'like', '%'. $transit_no .'%'),
                                function (Builder $query, $transit_no){
                                    $trimmed_transit = preg_replace('/[^a-zA-Z0-9]+/', '', $transit_no);
//                                $stock = Stock::where(str_replace('-','','transit_no'),$transit_no)->pluck('id')->toArray();
                                    $stock = DB::table('stocks')->whereNotNull('manifest_id')->select(DB::Raw("REPLACE(REPLACE(transit_no,' ',''),'-','') as transit"), 'stocks.manifest_id')->get();
                                    $manifestSearch = collect($stock)->filter(function($value, $key) use($trimmed_transit) {
                                        if ((str_contains($value->transit,$trimmed_transit)) && !empty($trimmed_transit)) {
                                            return true;
                                        }
                                    })->pluck('manifest_id')->toArray();
                                    return $query->whereIn('id', $manifestSearch);

                                } ,
                            )
                            ;
                    }),
//            Filter::make('is_active')->label('Active Manifest')->query(function (Builder $query, array $data): Builder {
//                return $query->whereIn('status', [ManifestStatus::ManifestCreated, ManifestStatus::ManifestSent]);
//            })->default($this->isActive),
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
            ->filtersLayout(filtersLayout: FiltersLayout::AboveContent)
            ->bulkActions([
                BulkAction::make('export')->action(function (Collection $records){
                    $manifestIds = $records->pluck('id')->toArray();
                    return Excel::download(new ManifestlistExport($manifestIds), 'manifestlist-export.xlsx',);
                })->visible(function (){
                    if (auth()->user()->hasRole('Agent')) {
                        return false;
                    }
                    return true;
                })
            ])
            ->paginationPageOptions([10, 15, 20])
            ;
    }

    public function triggerJavaScript(): void
    {
        // Your logic to trigger JavaScript goes here
        $this->dispatchBrowserEvent('customEvent');
    }

    protected function applySearchToTableQuery(Builder $query): Builder
    {
        if (filled($searchQuery = $this->getTableSearch())) {

            $quote = QuoteRequest::where('quote_ref','like', "%".$searchQuery."%")->pluck('id')->toArray();
            $vessel = ContactVessel::where('vessel_name','like', "%".$searchQuery."%")->pluck('id')->toArray();
            $hub = ContactList::whereIn('group_id', [2,3,4,5,6])->where('station_code','like', "%".$searchQuery."%")->get()->pluck('id')->toArray();
            $airport = AirportCode::where('airport_code','like', "%".$searchQuery."%")->pluck('id')->toArray();
            $stock = Stock::whereNotNull('manifest_id')
                ->where('vessel_po','like', "%".$searchQuery."%")
                ->orWhere('transit_no','like', "%".$searchQuery."%")
                ->pluck('manifest_id')->toArray();
            $consignee = ContactList::where('name','like', "%".$searchQuery."%")->pluck('id')->toArray();
            $user = User::where('name','like', "%".$searchQuery."%")->pluck('id')->toArray();
            if(count($user) > 0){
                $query->orWhereIn('created_by', $user);
            }if(count($consignee) > 0){
                $query->orWhereIn('consignee_id', $consignee);
            }
            if(count($quote) > 0){
                $query->orWhereIn('quote_id', $quote);
            }
            if(count($hub) > 0){
                $query->orWhereIn('station_code', $hub);
            }
            if(count($stock) > 0){
                $query->orWhereIn('id', $stock);
            }
            if(count($airport) > 0){
                $query->orWhereRelation('quote', function($q) use($airport){
                    return $q->whereIn('destination_airport_code',$airport);
                });
            }
            if(count($vessel) > 0){
                $query->where(function ($query) use ($vessel) {
                    foreach ($vessel as $id) {
                            $query->orWhereJsonContains('vessel_id', (string)$id);
                        }

                });
            }
                $query->orWhere('manifest_code', 'like', '%' . $searchQuery . '%');
                $query->orWhere('status', 'like', '%' . $searchQuery . '%');
                $query->orWhereJsonContains('mode_of_arrival',  $searchQuery);

//            $query->dd();
        }

        return $query;
    }

//    protected function shouldPersistTableFiltersInSession(): bool
//    {
//        return true;
//    }


//    protected function paginateTableQuery(Builder $query): Paginator
//    {
//        return $query->fastPaginate(($this->getTableRecordsPerPage() === 'all') ? $query->count() : $this->getTableRecordsPerPage());
//    }
}
