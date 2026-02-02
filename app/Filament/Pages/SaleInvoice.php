<?php

namespace App\Filament\Pages;

use App\Enums\ModeArrival;
use App\Enums\PaymentStatus;
use App\Exports\SaleInvoiceExport;
use App\Exports\SaleInvoiceUpdatedReportExport;
use App\Exports\SalePaymentExport;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\MainInvoice;
use App\Models\Manifest;
use App\Models\PreAlert;
use App\Models\PreAlertVendor;
use App\Models\SalePayment;
use App\Models\SubInvoice;
use App\Models\SubInvoiceVendor;
use App\Models\User;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class SaleInvoice extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.sale-invoice';

    protected static ?string $navigationGroup = 'Finance';

    protected static ?int $navigationSort = 1;

    protected $listeners = ['invoiceRefresh' => '$refresh'];

    public $invoice;

    public function mount(Request $request)
    {
        $this->invoice = $request->get('invoice');
    }

    public function table(Table $table): Table
    {
        $invoice = $this->invoice;
        return $table
            ->query(function () {
                $query = MainInvoice::query();

                if(Auth::user()->hasRole('Client')){
                    $query->whereClientId(Helper::contactListId(auth()->id()))->whereStatus('Invoice Generated');
                }
//        return $query->where('invoice_type','!=','credit')->orderByDesc('id');
                return $query->orderByRaw('CAST(SUBSTRING_INDEX(main_invoice_no, "-", -1) AS UNSIGNED) DESC');
            })
            ->columns([
                TextColumn::make('main_invoice_no')->searchable()
                    ->formatStateUsing(function (MainInvoice $record){
                        if($record->invoice_type == 'credit'){
                            return $record->credit_invoice_no;
                        }
                        return $record->main_invoice_no;
                    })->label('Invoice No')
                    ->extraAttributes(function (MainInvoice $record) {
                        if ($record->invoice_type == 'extra') {
                            return [
                                'style' => 'background: lightcoral !important;',
                            ];
                        }
                        return [];
                    })
//                    ->extraAttributes(function (MainInvoice $record) {
//                        return $record->invoice_type === 'extra'
//                            ? ['class' => 'bg-red-200']
//                            : [];
//                    })
                    ->searchable()
//                    ->url(function (Invoice $record) {
//                    return route('final-invoice-pdf', [$record->id]);
//                }, true)
                ,

                TextColumn::make('invoice_date')->date('d-m-Y'),
                TextColumn::make('status')->getStateUsing(function (MainInvoice $record) {
                    $stageColor = 'bg-green-500';
                    if($record->status == PaymentStatus::Draft){
                        $stageColor = 'bg-pink-500';
                    }
                    if($record->status == PaymentStatus::Paid){
                        $stageColor = 'bg-orange-500';
                    }
                    if($record->status == PaymentStatus::PartiallyPaid){
                        $stageColor = 'bg-yellow-500';
                    }
                    $res = '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white '.$stageColor.' whitespace-pre">
            '.$record->status.'
        </span> ';

                    return $res;
                })->html(),

                TextColumn::make('clientList.name')->label('Client')
                    ->searchable(),
                TextColumn::make('customer_ref_no')->label('Client PO No')->searchable(),

                TextColumn::make('vessel_id')->label('Vessel')
                    ->getStateUsing(function (MainInvoice $record){
                        $subInvoices = SubInvoice::whereMainInvoiceId($record->id)->get();
                        $vessels = [];
                        foreach($subInvoices as $subInvoice) {
                            $res = '';
                            $bgColor = 'bg-primary-500';
                            if($record->status == PaymentStatus::InvoiceGenerated){
                                $bgColor = 'bg-green-500';
                            }
                            if($record->status == PaymentStatus::Draft){
                                $bgColor = 'bg-pink-500';
                            }
                            foreach ($subInvoice->vessel_id as $value){
                                $contact_vessel = ContactVessel::find($value);
                                $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white '.$bgColor.' whitespace-pre">
                                        '.$contact_vessel->vessel_name.'
                                    </span> ';
                            }
                            $vessels[] = $res;
                        }

                        return implode('<hr>', $vessels);
                    })->html()
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        $mainInvoice = [];
                        $vessels = ContactVessel::where('vessel_name','like', "%".$search."%")->pluck('id')->toArray();
                        foreach($vessels as $vessel){
                            $mainInvoice[] = SubInvoice::whereJsonContains('vessel_id', (string)$vessel)->pluck('main_invoice_id')->toArray();
                        }
                        $mainInvoice = array_filter($mainInvoice);
                        $mainInvoices = call_user_func_array('array_merge', $mainInvoice);
                        return $query->orWhereIn('id', $mainInvoices);
                    })
                ,


                TextColumn::make('manifest')->label('Manifest No')
                    ->getStateUsing(function (MainInvoice $record){
                        $subInvoices = SubInvoice::whereMainInvoiceId($record->id)->get();
                        $manifests = [];
                        foreach($subInvoices as $subInvoice) {
                            $res = '';
                            $res .= $subInvoice->shipment_no;
                            $manifests[] = $res;
                        }

                        return implode('<hr>', $manifests);
                    })->html()
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        $subInvoice = SubInvoice::where('shipment_no', 'like', "%{$search}%")->pluck('main_invoice_id')->toArray();
                        return $query->orWhereIn('id', $subInvoice);
                    })
                ,


                TextColumn::make('mode_arrival')->label('Mode')
                    ->getStateUsing(function (MainInvoice $record){
                        $subInvoices = SubInvoice::whereMainInvoiceId($record->id)->get();
                        $modes = [];
                        foreach($subInvoices as $subInvoice) {
                            $res = '';
                            $res .= $subInvoice->services;
                            $modes[] = $res;
                        }

                        return implode('<hr>', $modes);
                    })->html()
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        $mainInvoice = [];
                        $vessels = ContactVessel::where('vessel_name','like', "%".$search."%")->pluck('id')->toArray();
                        foreach($vessels as $vessel){
                            $mainInvoice[] = SubInvoice::whereJsonContains('vessel_id', (string)$vessel)->pluck('main_invoice_id')->toArray();
                        }
                        $mainInvoice = array_filter($mainInvoice);
                        $mainInvoices = call_user_func_array('array_merge', $mainInvoice);
                        return $query->orWhereIn('id', $mainInvoices);
                    })
                ,
                TextColumn::make('origin')
                    ->getStateUsing(function (MainInvoice $record){
                        $subInvoices = SubInvoice::whereMainInvoiceId($record->id)->get();
                        $ports = [];
                        foreach($subInvoices as $subInvoice) {
                            $res = '';
//                            $res .= optional($subInvoice->manifest->quote->originAirport)->airport_code;
                            $res .= $subInvoice->manifest?->quote?->originAirport?->airport_code;
                            $ports[] = $res;
                        }

                        return implode('<hr>', $ports);
                    })->html(),
                TextColumn::make('destination')
                    ->getStateUsing(function (MainInvoice $record){
                        $subInvoices = SubInvoice::whereMainInvoiceId($record->id)->get();
                        $ports = [];
                        foreach($subInvoices as $subInvoice) {
                            $res = '';
//                            $res .= optional($subInvoice->manifest->quote->destinationAirport)->airport_code;
                            $res .= $subInvoice->manifest?->quote?->destinationAirport?->airport_code;
                            $ports[] = $res;
                        }

                        return implode('<hr>', $ports);
                    })->html(),
                TextColumn::make('departure_date')
                    ->getStateUsing(function (MainInvoice $record){
                        $subInvoices = SubInvoice::whereMainInvoiceId($record->id)->get();
                        $departs = [];
                        foreach($subInvoices as $subInvoice) {
                            $res = '';
                            $res .= Carbon::parse($subInvoice->etd)->format('d-m-Y');
                            $departs[] = $res;
                        }

                        return implode('<hr>', $departs);
                    })->html(),
                TextColumn::make('arrival_date')
                    ->getStateUsing(function (MainInvoice $record){
                        $subInvoices = SubInvoice::whereMainInvoiceId($record->id)->get();
                        $arrivals = [];
                        foreach($subInvoices as $subInvoice) {
                            $res = '';
                            $res .= Carbon::parse($subInvoice->eta)->format('d-m-Y');
                            $arrivals[] = $res;
                        }

                        return implode('<hr>', $arrivals);
                    })->html(),

//                TextColumn::make('status'),
                TextColumn::make('invoice_amount')->label('Total Selling Amount')->formatStateUsing(function (MainInvoice $record){
                    return number_format($record->total_price,'2').' USD';
                }),
                TextColumn::make('paid_amount')->label('Received Amount')->getStateUsing(function (MainInvoice $record){
                    $paidAmount = SalePayment::whereMainInvoiceId($record->id)->sum('amount') ?? 0;
                    return $paidAmount > 0 ? number_format($paidAmount,'2').' USD' : '0.00';
                })->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Finance')),
                TextColumn::make('total_cost')->formatStateUsing(function (MainInvoice $record){
                    $creditAmount = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->whereNotNull('credit_invoice_no')->sum('total_cost');
                    return number_format(($record->total_cost + $creditAmount) ,'2').' USD';
                })->action(function (MainInvoice $record){
                    return $this->dispatch('openModal', component: 'main-invoice.vendor-detail', arguments: ['main_invoice_no' => $record->main_invoice_no]);
                })->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Finance')),
                TextColumn::make('total_price')->label('Total Selling')->formatStateUsing(function (MainInvoice $record){
                    if($record->invoice_type == 'credit'){
                        return '0.00';
                    }
                    $creditAmount = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->whereNotNull('credit_invoice_no')->sum('total_price');
                    return number_format($record->total_price + $creditAmount,'2').' USD';
                })->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Finance')),
                TextColumn::make('total_profit')->formatStateUsing(function (MainInvoice $record){
                    if($record->invoice_type == 'credit'){
                        return '0.00';
                    }
                    $totalPrice = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_price');
                    $totalCost = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_cost');
                    if($totalPrice && $totalCost) {
                        $totalProfit = $totalPrice - $totalCost;
                        return number_format($totalProfit, '2') . ' USD';
                    }
                    return '0';
                })->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Finance')),
                TextColumn::make('special_commission')->label('Special Commission')->getStateUsing(function (MainInvoice $record){
                    if($record->invoice_type == 'credit'){
                        return '0.00';
                    }
                    return number_format($record->special_commission,'2').' USD';
                })->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Finance')),
                TextColumn::make('final_profit')->getStateUsing(function (MainInvoice $record){
                    if($record->invoice_type == 'credit'){
                        return '0.00';
                    }
                    $totalPrice = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_price');
                    $totalCost = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_cost');

                    $final_profit = $record->special_commission ? ($totalPrice - $totalCost) - $record->special_commission : $totalPrice - $totalCost;
                    return number_format($final_profit,'2').' USD';
                })->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin')),
                TextColumn::make('final_profit_percentage')->getStateUsing(function (MainInvoice $record){
                    if($record->total_cost) {

                        $totalPrice = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_price');
                        $totalCost = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_cost');
                        $final_profit_percentage = $record->special_commission ? ((($totalPrice - $totalCost) - $record->special_commission) / $totalCost) * 100 : (($totalPrice - $totalCost) / $totalCost) * 100;
                        return number_format($final_profit_percentage, '2') . ' %';
                    }
                    return '0 %';
                })->extraAttributes(function (MainInvoice $record){
                    $final_profit_percentage = 0;
                    $classStatus = '';
                    if($record->total_cost) {

                        $totalPrice = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_price');
                        $totalCost = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_cost');
                        $final_profit_percentage = $record->special_commission ? ((($totalPrice - $totalCost) - $record->special_commission) / $totalCost) * 100 : (($totalPrice - $totalCost) / $totalCost) * 100;
                    }
                    if($final_profit_percentage < 20){
                        $classStatus = 'stock-dg-color';
                    }
                    return [
                        'class' => $classStatus,
                    ];
                })->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Finance')),
//                ProgressColumn::make('progress')->label('Payments')
//                    ->progress(function (MainInvoice $record) {
//                        $paidAmount = SalePayment::whereMainInvoiceId($record->id)->sum('amount');
//                        if ($record->amount) {
//                            return number_format( ($paidAmount / $record->amount) * 100,1);
//                        }
//                        return 0;
//                    })->color('success'),
//                ViewColumn::make('split_ups')->label('Split Ups')->view('tables.invoice-split-ups')
            ])
            ->filters([
                SelectFilter::make('client_id')->options(function () {
                    return ContactList::whereIn('group_id', [1])->pluck('name','id')->toArray();
                })->label('Client')->searchable()->multiple()
                    ->visible(function (MainInvoice $record){
                        if(Auth::user()->hasRole('Client')){
                            return false;
                        }
                        return true;
                    }),
                Filter::make('vessel')->label('')->form([
                    Select::make('vessel_id')->label('Vessel')->multiple()->options(function (callable $get) {
                        if(Auth::user()->hasRole('Client')){
                            $client_id = Helper::contactListId(auth()->id());
                            return ContactVessel::whereContactListId($client_id)->orderBy('vessel_name')->pluck('vessel_name','id')->toArray();
                        }

                        $filterData = $this->getTableFiltersForm()->getRawState();
                        $clientIds = (array)$filterData['client_id'];
                        if(count($clientIds) > 0){
                            return ContactVessel::whereContactListId($clientIds)->pluck('vessel_name','id')->toArray();
                        }
                        return ContactVessel::all()->pluck('vessel_detail','id')->toArray();
                    })->reactive()->searchable(),
                ])->query(function (Builder $query, array $data): Builder {
                    $vesselIds = $data['vessel_id'];
                    return $query
                        ->when(
                            $data['vessel_id'],
                            fn (Builder $query): Builder => $query->whereHas('subInvoices', function($q) use($vesselIds){
                                $q->whereJsonContains('vessel_id',$vesselIds);
                            })
                        )
                        ;
                })->columnSpan(1)->columns(1),
//
//
                Filter::make('station')->label('')->form([
                    Select::make('station_code')->label('Hub')
                        ->options(ContactList::whereIn('group_id', [2,3,4,5,6])->whereNotNull('station_code')->get()->pluck('station_detail','id'))->reactive()->searchable()->getSearchResultsUsing(function (string $search) {
                            $station_codes = ContactList::whereIn('group_id', [2,3,4,5,6])->whereNotNull('station_code')->get()->pluck('station_detail','id')->toArray();

                            if($search){
                                $station_codes = ContactList::whereIn('group_id', [2,3,4,5,6])->whereNotNull('station_code')->where('station_code', 'like', "%{$search}%")->get()->pluck('station_detail','id')->toArray();
                            }
                            return $station_codes;
                        })->reactive()
                ])->query(function (Builder $query, array $data): Builder {
                    $manifest = Manifest::where('station_code',$data['station_code'])->pluck('id')->toArray();
                    $subInvoice = SubInvoice::whereIn('manifest_id',$manifest)->pluck('main_invoice_id')->toArray();
                    return $query
                        ->when(
                            $subInvoice,
                            fn (Builder $query): Builder => $query->whereIn('id',  $subInvoice),
                        );
                })->columnSpan(1)->columns(1),
//
//
                Filter::make('awb')->label('')->form([
                    Select::make('awb_no')->label('AWB')
                        ->options(PreAlert::whereNotNull('pre_alert_number')->get()->pluck('pre_alert_number','manifest_id'))->reactive()->searchable()->getSearchResultsUsing(function (string $search) {
                            $preAlerts = PreAlert::whereNotNull('pre_alert_number')->get()->pluck('pre_alert_number','manifest_id')->toArray();

                            if($search){
                                $preAlerts = PreAlert::whereNotNull('pre_alert_number')->where('pre_alert_number', 'like', "%{$search}%")->get()->pluck('pre_alert_number','manifest_id')->toArray();
                            }
                            return $preAlerts;
                        })->reactive()
                ])->query(function (Builder $query, array $data): Builder {
                    $subInvoice = SubInvoice::where('manifest_id',$data['awb_no'])->pluck('main_invoice_id')->toArray();
//                dd($subInvoice);
                    return $query
                        ->when(
                            $subInvoice,
                            fn (Builder $query): Builder => $query->whereIn('id',  $subInvoice),
                        );
                })->columnSpan(1)->columns(1),
//
//
                Filter::make('vendor')->label('')->form([
                    Select::make('vendor_invoice')->label('Vendor Invoice')
                        ->options(function(){
                            if(Auth::user()->hasRole('Client')){
                                $invoiceNos = MainInvoice::whereClientId(Helper::contactListId(auth()->id()))->whereStatus('Invoice Generated')->pluck('invoice_no')->toArray();
                                return PreAlertVendor::whereNotNull('vendor_invoice')->whereIn('temp_inv_no', $invoiceNos)->get()->pluck('vendor_invoice', 'vendor_invoice');
                            }
                            return PreAlertVendor::whereNotNull('vendor_invoice')->get()->pluck('vendor_invoice', 'vendor_invoice');
                        })->reactive()->searchable()->getSearchResultsUsing(function (string $search) {
                            if(Auth::user()->hasRole('Client')){
                                $invoiceNos = MainInvoice::whereClientId(Helper::contactListId(auth()->id()))->whereStatus('Invoice Generated')->pluck('invoice_no')->toArray();
                                $invoice =  PreAlertVendor::whereNotNull('vendor_invoice')->whereIn('temp_inv_no', $invoiceNos)->get()->pluck('vendor_invoice', 'vendor_invoice')->toArray();
                            }else{
                                $invoice = PreAlertVendor::whereNotNull('vendor_invoice')->get()->pluck('vendor_invoice', 'vendor_invoice')->toArray();
                            }

                            if($search){

                                if(Auth::user()->hasRole('Client')) {
                                    $invoice = PreAlertVendor::whereClientId(Helper::contactListId(auth()->id()))->whereNotNull('vendor_invoice')->where('vendor_invoice', 'like', "%{$search}%")->get()->pluck('vendor_invoice', 'vendor_invoice')->toArray();
                                }else {
                                    $invoice = PreAlertVendor::whereNotNull('vendor_invoice')->where('vendor_invoice', 'like', "%{$search}%")->get()->pluck('vendor_invoice', 'vendor_invoice')->toArray();
                                }
                            }
                            return $invoice;
                        })->reactive()
                ])->query(function (Builder $query, array $data): Builder {
                    $subInvoiceVendor = SubInvoiceVendor::where('vendor_invoice',$data['vendor_invoice'])->where('vendor_final_amount','>','0')->pluck('id')->toArray();
                    $subInvoice = SubInvoice::whereIn('id',$subInvoiceVendor)->pluck('main_invoice_id')->toArray();
                    return $query
                        ->when(
                            $subInvoice,
                            fn (Builder $query): Builder => $query->whereIn('id',  $subInvoice),
                        );
                })->columnSpan(1)->columns(1),
//
//
//            SelectFilter::make('po')->label('')->form([
//                Select::make('customer_ref_no')->label('Client PO')
//                    ->options(MainInvoice::whereNotNull('customer_ref_no')->groupBy('customer_ref_no')->get()->pluck('customer_ref_no','customer_ref_no'))->reactive()->searchable()->getSearchResultsUsing(function (string $search) {
//                        $po = MainInvoice::whereNotNull('customer_ref_no')->groupBy('customer_ref_no')->get()->pluck('customer_ref_no','customer_ref_no')->toArray();
//
//                        if($search){
//                            $po = MainInvoice::whereNotNull('customer_ref_no')->where('customer_ref_no', 'like', "%{$search}%")->groupBy('customer_ref_no')->get()->pluck('customer_ref_no','customer_ref_no')->toArray();
//                        }
//                        return $po;
//                    })->reactive()
//            ])->query(function (Builder $query, array $data): Builder {
//                $mainInvoice = MainInvoice::where('customer_ref_no',$data['customer_ref_no'])->pluck('id')->toArray();
//                return $query
//                    ->when(
//                        $mainInvoice,
//                        fn (Builder $query): Builder => $query->whereIn('id',  $mainInvoice),
//                    );
//            })->columnSpan(1)->columns(1),
//
//
                SelectFilter::make('customer_ref_no')->label('Client PO')->options(function (){
                    if(Auth::user()->hasRole('Client')) {
                        return MainInvoice::whereClientId(Helper::contactListId(auth()->id()))->whereNotNull('customer_ref_no')->whereStatus('Invoice Generated')->groupBy('customer_ref_no')->get()->pluck('customer_ref_no','customer_ref_no');
                    }
                    return MainInvoice::whereNotNull('customer_ref_no')->groupBy('customer_ref_no')->get()->pluck('customer_ref_no','customer_ref_no');
                })->searchable(),
                SelectFilter::make('status')->multiple()->options(function () {
                    return collect(PaymentStatus::asSelectArray())->forget([PaymentStatus::PartiallyPaid,PaymentStatus::Paid, PaymentStatus::Overdue]);

                })->searchable()->default(function () use($invoice){
                    if($invoice){
                        return [PaymentStatus::InvoiceGenerated];
                    }
                    return [];
                }),

                Filter::make('manifest')->label('')->form([
                    Select::make('manifest_id')->label('Manifest No')->options(function (callable $get) {
                        return SubInvoice::groupBy('shipment_no')->pluck('shipment_no', 'shipment_no')->toArray();
                    })->getSearchResultsUsing(function (string $search) {
                        $manifest_codes = SubInvoice::groupBy('shipment_no')->pluck('shipment_no', 'shipment_no')->toArray();

                        if($search){
                            $manifest_codes = SubInvoice::where('shipment_no', 'like', "%{$search}%")->groupBy('shipment_no')->get()->pluck('shipment_no','shipment_no')->toArray();
                        }
                        return $manifest_codes;
                    })->reactive()->searchable(),
                ])->query(function (Builder $query, array $data): Builder {
                    $invoice = SubInvoice::where('shipment_no', $data['manifest_id'])->pluck('main_invoice_id')->toArray();
                    return $query
                        ->when(
                            $invoice,
                            fn (Builder $query): Builder => $query->whereIn('id', $invoice),
                        );
                })->columnSpan(1)->columns(1),

                SelectFilter::make('main_invoice_no')->label('Invoice No')->options(function (){
                    if(Auth::user()->hasRole('Client')){
                        return MainInvoice::whereClientId(Helper::contactListId(auth()->id()))->whereNotNull('main_invoice_no')->where('invoice_type','!=','credit')->whereStatus('Invoice Generated')->get()->pluck('main_invoice_no','main_invoice_no')->toArray();
                    }
                    return MainInvoice::whereNotNull('main_invoice_no')->where('invoice_type','!=','credit')->get()->pluck('main_invoice_no','main_invoice_no')->toArray();
                })->searchable(),


//                Filter::make('invoice')->label('as')->form([
//                    Select::make('invoice_no')->options(function () {
//                        return MainInvoice::where('invoice_type','!=','credit')->pluck('invoice_no','invoice_no')->toArray();
//                    })->label('Invoice No')->searchable(),
//                ])->query(function (Builder $query, array $data): Builder {
//                    return $query
//                        ->when(
//                            $data['invoice_no'],
//                            fn (Builder $query): Builder => $query->where('invoice_no', $data['invoice_no']),
//                        );
//                })->columnSpan(1)->columns(1),

//            SelectFilter::make('invoice_no')->options(function () {
//                return MainInvoice::where('invoice_type','!=','credit')->pluck('invoice_no','invoice_no')->toArray();
//            })->label('Invoice No')->searchable(),


                Filter::make('mode_transport')->label('')->form([
                    Select::make('mode')->label('Mode')->options(function (callable $get) {
                        return ModeArrival::asSelectArray();
                    })->reactive()->searchable(),
                ])->query(function (Builder $query, array $data): Builder {
                    $mode = $data['mode'];
                    return $query
                        ->when(
                            $mode,
                            fn (Builder $query): Builder => $query->whereHas('subInvoices', function($q) use($mode){
                                $q->where('services',$mode);
                            })
                        )
                        ;
                })->columnSpan(1)->columns(1),

                Filter::make('from_date')
                    ->form([
                        DatePicker::make('from')->label('Date From')->closeOnDateSelection()->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('invoice_date', '>=', $date),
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
                                fn (Builder $query, $date): Builder => $query->whereDate('invoice_date', '<=', $date),
                            );
                    }),

                Filter::make('contact_list')->label('')->form([
                    Select::make('key_account')->label('Key Account Manager')->options(function () {
                        return User::role(['Key Account Manager','super_admin'])->pluck('name','id')->toArray();
                    })->reactive()->searchable()->placeholder('All')->columnSpan(1),
                ])->query(function (Builder $query, array $data): Builder {
                    $temp_inv_nos = PreAlert::where('key_account_manager_id',$data['key_account'])->pluck('temp_inv_no')->toArray();
                    return $query
                        ->when(
                            $temp_inv_nos,
                            fn (Builder $query): Builder => $query->whereIn('invoice_no',  $temp_inv_nos),
                        );
                })->columnSpan(1)->columns(1)->visible(Auth::user()->hasRole('Key Account Manager') || Auth::user()->hasRole('super_admin')),


            ])
            ->filtersLayout(filtersLayout: FiltersLayout::AboveContent)
            ->paginationPageOptions([10, 15, 20, 30])
            ->persistFiltersInSession()
            ->actions([
                ActionGroup::make([

                    Action::make('download')->icon('heroicon-o-arrow-down')->label('Download')
                        ->url(function (MainInvoice $record) {
                            return route('invoice-pdf', [$record->id]);
                        }, true)
                        ->color('warning')->recordTitle('Download Invoice'),
                    Action::make('edit_invoice')->icon('heroicon-o-pencil')->label('Edit')
                        ->color('success')->size('md')->recordTitle('Edit Invoice')
                        ->action(function(MainInvoice $record){
                            $this->dispatch('openModal', component: 'main-invoice.edit', arguments: ['main_invoice_id' => $record->id]);
                        })->visible(function (MainInvoice $record){
                            if($record->status == PaymentStatus::Draft){
                                return true;
                            }
                            return false;
                        }),
                    Action::make('invoice')->icon('heroicon-o-eye')->label('View')
                        ->color('primary')->size('md')->recordTitle('View Invoice')
                        ->action(function (MainInvoice $record){
                            return $this->dispatch('openModal', component: 'invoice.main-invoice-list', arguments: ['main_invoice_id' => $record->id]);
                        }),
                    Action::make('generate_invoice')->label('Generate Invoice')
                        ->color('success')->size('md')->recordTitle('Generate Invoice')
                        ->action(function(MainInvoice $record){
                            return $this->dispatch('openModal', component: 'invoice.generate-invoice', arguments: ['main_invoice_id' => $record->id]);
                        })->visible(function (MainInvoice $record){
                            if($record->status == PaymentStatus::Draft){
                                return true;
                            }
                            return false;
                        }),
                    Action::make('credit_note')->label('Credit Note')
                        ->color('danger')->size('md')->recordTitle('Credit Note')
                        ->action(function(MainInvoice $record){
                            return $this->dispatch('openModal', component: 'main-invoice.credit-note', arguments: ['main_invoice_id' => $record->id]);
                        }),
                    Action::make('view_credit_note')->label('View Credit Note')
                        ->color('danger')->size('md')->recordTitle('Credit Note')
                        ->action(function (MainInvoice $record){
                            return $this->dispatch('openModal', component: 'main-invoice.view-credit', arguments: ['main_invoice_no' => $record->main_invoice_no]);
                        })->visible(function (MainInvoice $record){
                            $invoice = MainInvoice::whereNotNull('credit_invoice_no')->count();
                            if($invoice > 0){
                                return true;
                            }
                            return false;
                        }),
                    Action::make('commission')->label('Add Special Commission')
                        ->color('primary')->size('sm')
                        ->modalWidth('sm')
                        ->form(function (MainInvoice $record) {
                            return [
                                TextInput::make('special_commission')
                                    ->required()
                            ];
                        })->action(function (MainInvoice $record, array $data): void {

                            try {

                                DB::beginTransaction();
                                $mainInvoice = MainInvoice::find($record->id);
                                $mainInvoice->special_commission = $data['special_commission'];
                                $mainInvoice->save();
                                DB::commit();

                                Notification::make()
                                    ->title('Special Commission Updated Successfully')
                                    ->success()
                                    ->send();


                            } catch (\Exception $exception) {
                                Log::emergency("Exception while splitting Invoice " . $exception->getMessage() . " on line " . $exception->getLine());

                                Notification::make()
                                    ->title($exception->getMessage())
                                    ->warning()
                                    ->send();
                            }

                        })->visible(function (MainInvoice $record) {

                            if(empty($record->special_commission)){
                                return true;
                            }
                            return false;
                        }),
                    Action::make('edit_commission')->label('Edit Special Commission')
                        ->color('primary')->modalWidth('sm')
                        ->mountUsing(function (MainInvoice $record,$form){
                            $form->fill([
                                'special_commission' => $record->special_commission,
                            ]);
                        })
                        ->form(function (MainInvoice $record) {
                            return [
                                TextInput::make('special_commission')
                                    ->required()
                            ];
                        })->action(function (MainInvoice $record, array $data): void {

                            try {

                                DB::beginTransaction();
                                $mainInvoice = MainInvoice::find($record->id);
                                $mainInvoice->special_commission = $data['special_commission'];
                                $mainInvoice->save();
                                DB::commit();

                                Notification::make()
                                    ->title('Special Commission Updated Successfully')
                                    ->success()
                                    ->send();


                            } catch (\Exception $exception) {
                                Log::emergency("Exception while splitting Invoice " . $exception->getMessage() . " on line " . $exception->getLine());

                                Notification::make()
                                    ->title($exception->getMessage())
                                    ->warning()
                                    ->send();
                            }

                        })->visible(function (MainInvoice $record) {

                            if($record->status == PaymentStatus::InvoiceGenerated && $record->special_commission){
                                return true;
                            }
                            return false;
                        })->color('success'),
                ])->icon('heroicon-o-cog')->color('danger')->visible(auth()->user()->hasRole('Key Account Manager') || auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('Finance')),
                Action::make('download_invoice')->icon('heroicon-o-arrow-down')->label('Download')->button()
                    ->url(function (MainInvoice $record) {
                        return route('invoice-pdf', [$record->id]);
                    }, true)
                    ->color('warning')->recordTitle('Download Invoice')->visible(auth()->user()->hasRole('Client') || auth()->user()->hasRole('Client User'))
            ])
            ->bulkActions([
                BulkAction::make('export')->action(function (Collection $records){
                    $invoiceIds = $records->pluck('id')->toArray();
                    $filterData = $this->getTableFiltersForm()->getRawState();
                    $mode = $filterData['mode_transport']['mode'];
                    return Excel::download(new SaleInvoiceUpdatedReportExport($invoiceIds), 'sales-invoice-export.xlsx',);
                }),

            ])
            ;
    }

}
