<?php

namespace App\Filament\Pages;

use App\Enums\ModeArrival;
use App\Enums\PaymentStatus;
use App\Exports\ClientFinancialExport;
use App\Exports\GSTExport;
use App\Exports\PerformanceExport;
use App\Exports\RebateExport;
use App\Exports\SOAExport;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\MainInvoice;
use App\Models\PreAlert;
use App\Models\SalePayment;
use App\Models\SubInvoice;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Layout;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class InvoiceReport extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.invoice-report';

    protected static ?string $navigationGroup = 'Finance';

    protected static ?string $label = 'Report';

    protected static ?int $navigationSort = 6;

    public $client_id, $vessel_id, $status, $manifest_id, $invoice_no, $mode, $from, $to;

//    protected function getTableFiltersLayout(): ?string
//    {
//        return Layout::AboveContent;
//    }

    protected function getFormModel(): Model|string|null
    {
        return MainInvoice::class;
    }

    protected function shouldPersistTableFiltersInSession(): bool
    {
        return true;
    }

    protected function getFormSchema(): array
    {
        return [
            Card::make()->schema([
                Group::make()->schema([
                    Select::make('client_id')->options(function () {
                        return ContactList::whereIn('group_id', [1])->pluck('name','id')->toArray();
                    })->label('Client')->searchable()->multiple()->reactive()
                        ->visible(function (){
                            if(Auth::user()->hasRole('Client')){
                                return false;
                            }
                            return true;
                        }),
                    Select::make('vessel_id')->label('Vessel')->multiple()->options(function (callable $get) {
                        if(Auth::user()->hasRole('Client')){
                            $client_id = Helper::contactListId(auth()->id());
                            return ContactVessel::whereContactListId($client_id)->pluck('vessel_name','id')->toArray();
                        }
                        return ContactVessel::all()->pluck('vessel_detail','id')->toArray();
                    })->reactive()->searchable(),
                    Select::make('status')->multiple()->reactive()->options(PaymentStatus::asSelectArray())->searchable(),
                    Select::make('manifest_id')->label('Manifest No')->options(function (callable $get) {
                        if(Auth::user()->hasRole('Client')) {
                            return PreAlert::whereClientId(Helper::contactListId(auth()->id()))->pluck('pre_alert_code', 'temp_inv_no')->toArray();
                        }
                        return PreAlert::all()->pluck('pre_alert_code', 'temp_inv_no')->toArray();
                    })->reactive()->searchable(),
                    Select::make('invoice_no')->options(function () {
                        return MainInvoice::groupBy('invoice_no')->pluck('invoice_no','invoice_no')->toArray();
                    })->reactive()->label('Invoice No')->searchable(),
                    Select::make('mode')->label('Mode')->options(function (callable $get) {
                        return ModeArrival::asSelectArray();
                    })->reactive()->searchable(),
                    DatePicker::make('from')->label('Date From')->reactive()->closeOnDateSelection(),
                    DatePicker::make('to')->label('Date To')->reactive()->closeOnDateSelection(),

                ])->columns(5)->columnSpan(5)
            ]),
        ];
    }

    public static function getTableQuery()
    {
        $query = MainInvoice::query();

        if(Auth::user()->hasRole('Client')){
            $query->whereClientId(Helper::contactListId(auth()->id()));
        }

//        return $query->where('invoice_type','!=','credit')->orderByDesc('id');
        return $query->orderByDesc('id');
    }

    protected function applySearchToTableQuery(Builder $query): Builder
    {
        if ($this->client_id){
            $query->whereClientId($this->client_id);
        }
        if ($this->vessel_id){
            $vesselIds = $this->vessel_id;

            $query->whereHas('subInvoices', function($q) use($vesselIds){
                            $q->whereJsonContains('vessel_id',$vesselIds);

                        });
        }
        if ($this->status){
            $query->whereIn('status', $this->status);
        }
        if ($this->manifest_id){
            $query->where('invoice_no', $this->manifest_id);
        }
        if ($this->invoice_no){
            $query->where('invoice_no', $this->invoice_no);
        }
        if ($this->mode){
            $mode = $this->mode;
            $query->whereHas('subInvoices', function($q) use($mode){
                            $q->where('services',$mode);
                        });
        }
        if ($this->from){
            $query->whereDate('invoice_date', '>=', $this->from);
        }
        if ($this->to){
            $query->whereDate('invoice_date', '<=', $this->to);
        }
        return $query;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('main_invoice_no')->searchable()
                ->extraAttributes(function (MainInvoice $record){
                    if($record->invoice_type == 'extra'){
                        return [
                            'style' => 'background:lightcoral',
                        ];
                    }
                    return [];
                })->searchable()
            ->formatStateUsing(function (MainInvoice $record){
                return optional($record)->credit_invoice_no ?? $record->main_invoice_no;
            })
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
            TextColumn::make('customer_ref_no')->label('Client PO No')->searchable()->wrap(),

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
                })->html()->searchable(query: function (Builder $query, string $search): Builder {
                    $mainInvoice = [];
                    $vessels = ContactVessel::where('vessel_name','like', "%".$search."%")->pluck('id')->toArray();
                    foreach($vessels as $vessel){
                        $mainInvoice[] = SubInvoice::whereJsonContains('vessel_id', (string)$vessel)->pluck('main_invoice_id')->toArray();
                    }
                    $mainInvoice = array_filter($mainInvoice);
                    $mainInvoices = call_user_func_array('array_merge', $mainInvoice);
                    return $query->orWhereIn('id', $mainInvoices);
                }),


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
                })->html()->searchable(query: function (Builder $query, string $search): Builder {
                    $subInvoice = SubInvoice::where('shipment_no', 'like', "%{$search}%")->pluck('main_invoice_id')->toArray();
                    return $query->orWhereIn('id', $subInvoice);
                }),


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
                })->html()->searchable(query: function (Builder $query, string $search): Builder {
                    $mainInvoice = [];
                    $vessels = ContactVessel::where('vessel_name','like', "%".$search."%")->pluck('id')->toArray();
                    foreach($vessels as $vessel){
                        $mainInvoice[] = SubInvoice::whereJsonContains('vessel_id', (string)$vessel)->pluck('main_invoice_id')->toArray();
                    }
                    $mainInvoice = array_filter($mainInvoice);
                    $mainInvoices = call_user_func_array('array_merge', $mainInvoice);
                    return $query->orWhereIn('id', $mainInvoices);
                }),
            TextColumn::make('origin')
                ->getStateUsing(function (MainInvoice $record){
                    $subInvoices = SubInvoice::whereMainInvoiceId($record->id)->get();
                    $ports = [];
                    foreach($subInvoices as $subInvoice) {
                        $res = '';
                        $res .= optional($subInvoice->manifest->quote->originAirport)->airport_code;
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
                        $res .= optional($subInvoice->manifest->quote->destinationAirport)->airport_code;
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
            TextColumn::make('invoice_amount')->label('Total Amount')->formatStateUsing(function (MainInvoice $record){
                return number_format($record->total_price,'2').' USD';
            }),
            TextColumn::make('paid_amount')->label('Received Amount')->getStateUsing(function (MainInvoice $record){
                $paidAmount = SalePayment::whereMainInvoiceId($record->id)->sum('amount');
                return number_format($paidAmount,'2').' USD';
            }),
            TextColumn::make('total_cost')->formatStateUsing(function (MainInvoice $record){
                $creditAmount = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->whereNotNull('credit_invoice_no')->sum('total_cost');
                return number_format(($record->total_cost + $creditAmount) ,'2').' USD';
            })->action(function (MainInvoice $record){
                return $this->dispatch('openModal', component: 'main-invoice.vendor-detail', arguments: ['main_invoice_no' => $record->main_invoice_no]);
            }),
            TextColumn::make('total_price')->formatStateUsing(function (MainInvoice $record){
                $creditAmount = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->whereNotNull('credit_invoice_no')->sum('total_price');
                return number_format($record->total_price + $creditAmount,'2').' USD';
            }),
            TextColumn::make('total_profit')->formatStateUsing(function (MainInvoice $record){
                $totalPrice = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_price');
                $totalCost = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_cost');
                if($totalPrice && $totalCost) {
                    $totalProfit = $totalPrice - $totalCost;
                    return number_format($totalProfit, '2') . ' USD';
                }
                return '0';
            }),
            TextColumn::make('special_commission')->label('Special Commission')->getStateUsing(function (MainInvoice $record){
                return number_format($record->special_commission,'2').' USD';
            }),
            TextColumn::make('final_profit')->getStateUsing(function (MainInvoice $record){
                $totalPrice = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_price');
                $totalCost = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_cost');

                $final_profit = $record->special_commission ? ($totalPrice - $totalCost) - $record->special_commission : $totalPrice - $totalCost;
                return number_format($final_profit,'2').' USD';
            }),
            TextColumn::make('final_profit_percentage')->getStateUsing(function (MainInvoice $record){
                if($record->total_cost) {

                    $totalPrice = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_price');
                    $totalCost = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_cost');
                    $final_profit_percentage = $record->special_commission ? ((($totalPrice - $totalCost) - $record->special_commission) / $totalCost) * 100 : (($totalPrice - $totalCost) / $totalCost) * 100;
                    return number_format($final_profit_percentage, '2') . ' %';
                }
                return '0 %';
            }),
        ];
    }

//    protected function getTableActions(): array
//    {
//        return [
//            ActionGroup::make([
//
//                Action::make('download')->icon('heroicon-o-arrow-down')->label('Download')->button()
//                    ->url(function (MainInvoice $record) {
//                        return route('invoice-pdf', [$record->id]);
//                    }, true)
//                    ->color('warning')->recordTitle('Download Invoice'),
//                Action::make('invoice')->icon('heroicon-o-eye')->label('View')->button()
//                    ->color('primary')->size('md')->recordTitle('View Invoice')
//                    ->action(function (MainInvoice $record){
//                        return $this->dispatch('openModal', component: 'invoice.main-invoice-list', arguments: ['main_invoice_id' => $record->id]);
//                    }),
//            ])->icon('heroicon-o-cog')->color('danger')
//        ];
//    }

//    protected function getTableFilters(): array
//    {
//        return [
//            SelectFilter::make('client_id')->options(function () {
//                return ContactList::whereIn('group_id', [1])->pluck('name','id')->toArray();
//            })->label('Client')->searchable()->multiple()
//                ->visible(function (MainInvoice $record){
//                    if(Auth::user()->hasRole('Client')){
//                        return false;
//                    }
//                    return true;
//                }),
//            SelectFilter::make('vessel')->label('')->form([
//                Select::make('vessel_id')->label('Vessel')->multiple()->options(function (callable $get) {
//                    if(Auth::user()->hasRole('Client')){
//                        $client_id = Helper::contactListId(auth()->id());
//                        return ContactVessel::whereContactListId($client_id)->pluck('vessel_name','id')->toArray();
//                    }
//                    return ContactVessel::all()->pluck('vessel_detail','id')->toArray();
//                })->reactive()->searchable(),
//            ])->query(function (Builder $query, array $data): Builder {
//                $vesselIds = $data['vessel_id'];
//                return $query
//                    ->when(
//                        $data['vessel_id'],
//                        fn (Builder $query): Builder => $query->whereHas('subInvoices', function($q) use($vesselIds){
//                            $q->whereJsonContains('vessel_id',$vesselIds);
//                        })
//                    )
//                    ;
//            })->columnSpan(1)->columns(1),
//
//
//            SelectFilter::make('status')->multiple()->options(PaymentStatus::asSelectArray())->searchable(),
//
//            SelectFilter::make('manifest')->label('')->form([
//                Select::make('manifest_id')->label('Manifest No')->options(function (callable $get) {
//                    if(Auth::user()->hasRole('Client')) {
//                        return PreAlert::whereClientId(Helper::contactListId(auth()->id()))->pluck('pre_alert_code', 'temp_inv_no')->toArray();
//                    }
//                    return PreAlert::all()->pluck('pre_alert_code', 'temp_inv_no')->toArray();
//                })->reactive()->searchable(),
//            ])->query(function (Builder $query, array $data): Builder {
//                return $query
//                    ->when(
//                        $data['manifest_id'],
//                        fn (Builder $query): Builder => $query->where('invoice_no', $data['manifest_id']),
//                    );
//            })->columnSpan(1)->columns(1),
//
//
//            SelectFilter::make('invoice_no')->options(function () {
//                return MainInvoice::groupBy('invoice_no')->pluck('invoice_no','invoice_no')->toArray();
//            })->label('Invoice No')->searchable(),
//
//
//            SelectFilter::make('mode_transport')->label('')->form([
//                Select::make('mode')->label('Mode')->options(function (callable $get) {
//                    return ModeArrival::asSelectArray();
//                })->reactive()->searchable(),
//            ])->query(function (Builder $query, array $data): Builder {
//                $mode = $data['mode'];
//                return $query
//                    ->when(
//                        $mode,
//                        fn (Builder $query): Builder => $query->whereHas('subInvoices', function($q) use($mode){
//                            $q->where('services',$mode);
//                        })
//                    )
//                    ;
//            })->columnSpan(1)->columns(1),
//            Filter::make('from_date')
//                ->form([
//                    DatePicker::make('from')->label('Date From')->closeOnDateSelection(),
//                ])
//                ->query(function (Builder $query, array $data): Builder {
//                    return $query
//                        ->when(
//                            $data['from'],
//                            fn (Builder $query, $date): Builder => $query->whereDate('invoice_date', '>=', $date),
//                        );
//                }),
//            Filter::make('to_date')
//                ->form([
//                    DatePicker::make('to')->label('Date To')->closeOnDateSelection(),
//                ])
//                ->query(function (Builder $query, array $data): Builder {
//                    return $query
//                        ->when(
//                            $data['to'],
//                            fn (Builder $query, $date): Builder => $query->whereDate('invoice_date', '<=', $date),
//                        );
//                }),
//
////            SelectFilter::make('contact_list')->label('')->form([
////                Select::make('key_account')->label('Key Account Manager')->options(function () {
////                    return User::role('Key Account Manager')->pluck('name','id')->toArray();
////                })->reactive()->searchable()->placeholder('All')->columnSpan(1),
////            ])->query(function (Builder $query, array $data): Builder {
////                $clientIds = ContactList::whereJsonContains('opp_manager_id',$data['key_account'])->pluck('id')->toArray();
////                return $query
////                    ->when(
////                        $clientIds,
////                        fn (Builder $query): Builder => $query->whereIn('client_id',  $clientIds),
////                    );
////            })->columnSpan(1)->columns(1),
//
//
////                SelectFilter::make('invoice_status')->label('')->form([
////                    Select::make('status')->label('Status')->options(PaymentStatus::asSelectArray())->reactive()->searchable()->placeholder('All')->columnSpan(1),
////                    Select::make('manifest_id')->label('Manifest No')->options(function (callable $get) {
////                            return PreAlert::all()->pluck('pre_alert_code', 'temp_inv_no')->toArray();
////                    })->reactive()->searchable(),
////                    Select::make('temp_invoice_no')->label('Invoice No')->options(function (callable $get) {
////                            return Invoice::all()->pluck('temp_invoice_no', 'temp_invoice_no')->toArray();
////                    })->reactive()->searchable(),
////                ])->query(function (Builder $query, array $data): Builder {
////                    return $query
////                        ->when(
////                            $data['status'],
////                            fn (Builder $query): Builder => $query->whereRelation('invoice', 'status',  $data['status']),
////                        )
////                        ->when(
////                            $data['manifest_id'],
////                            fn (Builder $query): Builder => $query->whereRelation('invoice', 'temp_invoice_no', $data['manifest_id']),
////                        )
////                        ->when(
////                            $data['temp_invoice_no'],
////                            fn (Builder $query): Builder => $query->whereRelation('invoice', 'temp_invoice_no', $data['temp_invoice_no']),
////                        )
////                        ;
////                })->columnSpan(3)->columns(3),
//
//        ];
//    }

    protected function getTableBulkActions(): array
    {
        return [
            BulkAction::make('export')->label('SOA Export')->action(function (Collection $records){
                $invoiceIds = $records->pluck('id')->toArray();

                $isPayable = 0;
                $alertMsg = '';
                $vendor = '';
                $selectedRow = $records;
                if ($records->count() > 0) {
                    $clients = collect($records)->pluck('client_id')->toArray();
                    $clients = array_filter(array_unique($clients));
                    if (count($clients) == 1){
                        $client = implode(',',$clients);
                        $isPayable = 1;
                    } else {
                        $alertMsg = 'Please select same client';
                    }
                } else {
                    $alertMsg = 'You did not select any client';
                }

                if ($isPayable == 1){
                    return Excel::download(new SOAExport($invoiceIds, $this->client_id, $this->vessel_id, $this->status, $this->invoice_no, $this->mode, $this->from, $this->to), 'soa-export.xlsx');
                } else {

                    Notification::make()
                        ->title($alertMsg)
                        ->danger()
                        ->send();
                }
            }),
            BulkAction::make('rebate_export')->label('Rebate Export')->action(function (Collection $records){
                $invoiceIds = $records->pluck('id')->toArray();

                $isPayable = 0;
                $alertMsg = '';
                $vendor = '';
                $selectedRow = $records;
                if ($records->count() > 0) {
                    $clients = collect($records)->pluck('client_id')->toArray();
                    $clients = array_filter(array_unique($clients));
                    if (count($clients) == 1){
                        $client = implode(',',$clients);
                        $isPayable = 1;
                    } else {
                        $alertMsg = 'Please select same client';
                    }
                } else {
                    $alertMsg = 'You did not select any client';
                }

                if ($isPayable == 1){
                    return Excel::download(new RebateExport($invoiceIds), 'client-rebate-export.xlsx');
                } else {

                    Notification::make()
                        ->title($alertMsg)
                        ->danger()
                        ->send();
                }
            }),
            BulkAction::make('client_financial_export')->label('Client Financial Export')->action(function (Collection $records){
                $invoiceIds = $records->pluck('id')->toArray();
                return Excel::download(new ClientFinancialExport($invoiceIds, $this->mode, $this->from, $this->to), 'client-financial-export.xlsx');
            }),
            BulkAction::make('performance_export')->label('Performance Export')->action(function (Collection $records){
                $invoiceIds = $records->pluck('id')->toArray();
                return Excel::download(new PerformanceExport($invoiceIds, $this->mode, $this->from, $this->to), 'performance-export.xlsx');
            }),
            BulkAction::make('gst_export')->label('GST Export')->action(function (Collection $records){
                $invoiceIds = $records->pluck('id')->toArray();
                return Excel::download(new GSTExport($invoiceIds), 'gst-export.xlsx');
            }),

        ];
    }
}
