<?php

namespace App\Filament\Pages;

use App\Enums\ModeArrival;
use App\Enums\PaymentStatus;
use App\Exports\ApUpdateExport;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\PreAlertVendor;
use App\Models\Stock;
use App\Models\SubInvoice;
use App\Models\SubInvoiceVendor;
use App\Models\User;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action;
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
use Maatwebsite\Excel\Facades\Excel;

class EditVendorPayment extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.edit-vendor-payment';

    protected static ?string $navigationGroup = 'Finance';

    protected static ?string $title = 'AP Update';

    protected static ?string $slug = 'edit-vendor-payment';

    protected static ?int $navigationSort = 5;

    public static function shouldRegisterNavigation(): bool
    {
        if (auth()->user()->hasRole('super_admin') || auth()->user()->email= "accounts@fliqmarine.com") {
            return true;
        }
        return false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(function () {
                return PreAlertVendor::query()->whereNull('temp_inv_no')->orderByDesc('invoice_date');
            })
            ->columns([
                TextColumn::make('accrual_date')->label('Accrual Date')->date('d-m-Y'),
                TextColumn::make('invoice_date')->label('Vendor Invoice Date')->date('d-m-Y')->sortable(),
                TextColumn::make('overdue_date')->label('Overdue Date')->date('d-m-Y'),
                TextColumn::make('status')->label('Status')->getStateUsing(function (PreAlertVendor $record){
                    if($record->status === 'Paid'){
                        return '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-black bg-green-500 whitespace-pre">Paid</span>';
                    }elseif($record->status === 'Partially Paid') {
                        return '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-black bg-yellow-500 whitespace-pre">Partially Paid</span>';
                    }else{
                        return '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-black bg-red-500 whitespace-pre">Pending</span>';
                    }
                })->html(),
                TextColumn::make('vendor_name')->label('Vendor Name')->getStateUsing(function (PreAlertVendor $record){
                    return optional($record->vendor)->name;
                }),
                TextColumn::make('vendor_invoice')->label('Vendor Invoice No')->action(function (PreAlertVendor $record){
                    $vendorList = \App\Models\VendorPayment::whereVendorId($record->id)->pluck('id')->toArray();
                    if (count($vendorList) > 0){
                        return $this->dispatch('openModal', component: 'main-invoice.vendor-transactions', arguments: ['vendor_invoice_id' => $record->id]);
                    }
                    return '';
                }),
                TextColumn::make('temp_inv_no')->label('Fliq Invoice No'),
                TextColumn::make('preAlert.pre_alert_code')->label('Fliq Manifest No'),
                TextColumn::make('client')->label('Client PO No')->getStateUsing(function (PreAlertVendor $record){
                    $client = SubInvoiceVendor::whereVendorInvoice($record->vendor_invoice)->where('vendor_final_amount','>',0)->pluck('sub_invoice_id')->toArray();
                    $subInvoice = SubInvoice::whereIn('id',$client)->pluck('customer_ref_no')->toArray();
                    return implode(',',$subInvoice);
                })->wrap(),
                TextColumn::make('preAlert.vessel_id')->label('Vessel')->getStateUsing(function (PreAlertVendor $record){
                    if($record->preAlert && $record->preAlert->vessel_id) {
                        return Helper::getVesselName($record->preAlert->vessel_id);
                    }
                }),
                TextColumn::make('preAlert.manifest_id')->label('Mode')->getStateUsing(function (PreAlertVendor $record){
                    if($record->preAlert && $record->preAlert->manifest && $record->preAlert->manifest->mode_of_arrival) {
                        return implode($record->preAlert->manifest->mode_of_arrival);
                    }
                }),
                TextColumn::make('purchase_amount')->label('Invoice Amount')->getStateUsing(function (PreAlertVendor $record){
                    return number_format((float)$record->purchase_amount,'2');
                })->suffix(function (PreAlertVendor $record){
                    if ($record->currency) {
                        $code = $record->currency ?? ' ';
                        return ' ' . $code;
                    }
                }),
                TextColumn::make('gst_amount')->label('GST Amount')->getStateUsing(function (PreAlertVendor $record){
                    return number_format((float)$record->gst_amount,'2');
                })->suffix(function (PreAlertVendor $record){
                    if ($record->currency) {
                        $code = $record->currency ?? ' ';
                        return ' ' . $code;
                    }
                }),
                TextColumn::make('final_amount')->label('Amount')->getStateUsing(function (PreAlertVendor $record){
                    return number_format((float)$record->final_amount,'2');
                })->suffix(' USD'),
                TextColumn::make('paid_amount')->label('Paid Amount')->getStateUsing(function (PreAlertVendor $record){
                    $paidAmount = \App\Models\VendorPayment::whereVendorId($record->id)->sum('amount');
                    return number_format((float)$paidAmount,'2');
                })->suffix(' USD'),
                TextColumn::make('id')->label('Bank Ref No')->getStateUsing(function (PreAlertVendor $record){
                    $bankRefs = \App\Models\VendorPayment::whereVendorId($record->id)->get();
                    $filterData = $this->getTableFiltersForm()->getRawState();
//                $bankRefNo = $filterData['vendor_bank_ref']['bank_ref'];
                    $data = [];
                    foreach ($bankRefs as $bankRef) {
                        $bgColor = 'text-white bg-primary-500';
                        if($bankRef->status == PaymentStatus::PartiallyPaid){
                            $bgColor = 'text-white bg-yellow-500';
                        }
                        $res = '';
//                    if($bankRefNo) {
                        $url = VendorPaymentView::getUrl(['bank_ref' => $bankRef->bank_ref_no]);
                        $res .= '<a href="'. $url .'" class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl ' . $bgColor . ' whitespace-pre">
            ' . optional($bankRef)->bank_ref_no . '
        </a> ';
//                    }else{
//                        $res .= '<span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl ' . $bgColor . ' whitespace-pre">
//            ' . optional($bankRef)->bank_ref_no . '
//        </span> ';
//                    }

                        $data[] = $res;
                    }
                    return implode('<hr>', $data);
                })->html(),

            ])
            ->bulkActions([
                BulkAction::make('export')->label('Export')->action(function (Collection $records){
                    $paymentIds = $records->pluck('id')->toArray();
                    return Excel::download(new ApUpdateExport($paymentIds), 'Unbilled AP records.xlsx');
                }),
            ])
            ->headerActions([
                Action::make('bulk_payment')->label('Add Vendor Invoice')->button()->action(function ()  {
                    return redirect(VendorPaymentCreate::getUrl());
                })])
            ->filters([
                Filter::make('vendor')->label('')->form([
                    Select::make('vendor_name')->label('Vendor')->reactive()
                        ->options(function () {
                            $array = [];
                            foreach (ContactList::where('group_id','!=',8)->get() as $contactList) {
                                $array[$contactList->id] = $contactList->name . ' <span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-primary-500 whitespace-pre">'.$contactList->groupName->name .'</span>';
                            }
                            return $array;
                        })->preload()->allowHtml()->searchable()->multiple()->columns(2),
                    Select::make('vendor_invoice')->label('Vendor Invoice No')->reactive()->options(function (callable $get) {
                        $vendor_name = $get('vendor_name');
                        if($vendor_name){
                            return PreAlertVendor::whereIn('vendor_name',$vendor_name)->pluck('vendor_invoice', 'vendor_invoice');
                        }
                        else{
                            return PreAlertVendor::whereNotNull('vendor_invoice')->pluck('vendor_invoice', 'vendor_invoice');
                        }
                    })->searchable()->multiple()
                ])->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['vendor_name'],
                            fn (Builder $query): Builder => $query->whereIn('vendor_name', $data['vendor_name'])
                        )
                        ->when(
                            $data['vendor_invoice'],
                            fn (Builder $query): Builder => $query->whereIn('vendor_invoice', $data['vendor_invoice'])
                        )
                        ;
                })->columnSpan(2)->columns(2),
                Filter::make('vessel')->label('')->form([
                    Select::make('vessel_id')->label('Vessel')->multiple()->options(function (callable $get) {
                        return ContactVessel::all()->pluck('vessel_detail','id')->toArray();
                    })->reactive()->searchable(),
                ])->query(function (Builder $query, array $data): Builder {
                    $vesselIds = $data['vessel_id'];
                    return $query
                        ->when(
                            $data['vessel_id'],
                            fn (Builder $query): Builder => $query->whereRelation('preAlert', function($q) use($vesselIds){
                                $q->whereJsonContains('vessel_id',$vesselIds);
                            })
                        )
                        ;
                })->columnSpan(1)->columns(1),

                Filter::make('mode_transport')->label('')->form([
                    Select::make('mode')->label('Mode')->multiple()->options(function (callable $get) {
                        return ModeArrival::asSelectArray();
                    })->reactive()->searchable(),
                ])->query(function (Builder $query, array $data): Builder {
                    $mode = $data['mode'];
                    return $query
                        ->when(
                            $data['mode'],
                            fn (Builder $query): Builder => $query->whereRelation('preAlert',   function($q) use($mode){
                                $q->whereRelation('manifest',function($a) use($mode){
                                    $a->whereJsonContains('mode_of_arrival',$mode);
                                });
                            })
                        );
                })->columnSpan(1)->columns(1),

                SelectFilter::make('pre_alert_id')->label('Manifest No')->relationship('preAlert','pre_alert_code')->searchable(),

//                SelectFilter::make('temp_inv_no')->label('Fliq Invoice No')->options(PreAlertVendor::pluck('temp_inv_no','temp_inv_no'))->searchable(),
//                Filter::make('stock')->label('')->form([
//                    Select::make('pre_alert_id')->label('Stock No')->options(function () {
//
//                        return Stock::with('stock')->whereNotNull('pre_alert_id')->groupBy('stock_id')->get()->pluck('stock.stock_entry_no','pre_alert_id')->toArray();
//                    })->reactive()->searchable()->placeholder('All')->columnSpan(1),
//                ])->query(function (Builder $query, array $data): Builder {
//                    return $query
//                        ->when(
//                            $data['pre_alert_id'],
//                            fn (Builder $query): Builder => $query->where('pre_alert_id',  $data['pre_alert_id']),
//                        )
//                        ;
//                })->columnSpan(1)->columns(1),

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
                Filter::make('transit')->label('')->form([
                    Select::make('pre_alert_id')->label('Transit ID')->options(function () {

                        return Stock::with('stock')->whereNotNull('pre_alert_id')->groupBy(['transit_no'])->get()->pluck('stock.transit_no','pre_alert_id')->toArray();
                    })->reactive()->searchable()->placeholder('All')->columnSpan(1),
                ])->query(function (Builder $query, array $data): Builder {
                    $prealert = Stock::with('stock')->whereNotNull('pre_alert_id')->whereTransitNo($data['pre_alert_id'])->pluck('pre_alert_id')->toArray();
                    return $query
                        ->when(
                            $prealert,
                            fn (Builder $query): Builder => $query->whereIn('pre_alert_id',  $prealert),
                        )
                        ;
                })->columnSpan(1)->columns(1),

                Filter::make('invoice_status')
                    ->label('')
                    ->form([
                        Select::make('status')
                            ->multiple()
                            ->options(function () {
                                return collect(PaymentStatus::asSelectArray())
                                    ->forget([
                                        PaymentStatus::PartiallyReceived,
                                        PaymentStatus::Received,
                                        PaymentStatus::Overdue,
                                        PaymentStatus::Draft
                                    ]);
                            })->searchable(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                in_array(PaymentStatus::InvoiceOverdue, $data['status'] ?? []),
                                fn (Builder $query): Builder => $query->where('overdue_date', '<', now())->whereNot('status', PaymentStatus::Paid),
                            )
                            ->when(
                                in_array(PaymentStatus::Paid, $data['status'] ?? []),
                                fn (Builder $query): Builder => $query->where('status', PaymentStatus::Paid),
                            )
                            ->when(
                                in_array(PaymentStatus::PartiallyPaid, $data['status'] ?? []),
                                fn (Builder $query): Builder => $query->where('status', PaymentStatus::PartiallyPaid),
                            )
                            ->when(
                                in_array(PaymentStatus::InvoiceGenerated, $data['status'] ?? []),
                                fn (Builder $query): Builder => $query->whereNull('status'),
                            );
                    })
                    ->columnSpan(1)
            ])
            ->filtersLayout(filtersLayout: FiltersLayout::AboveContent)
            ->paginationPageOptions([10, 15, 20, 30])
            ->persistFiltersInSession();
    }
}
