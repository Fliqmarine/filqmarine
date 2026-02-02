<?php

namespace App\Filament\Pages;

use App\Enums\ModeArrival;
use App\Enums\PaymentStatus;
use App\Exports\VendorPaymentExport;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\MainInvoice;
use App\Models\PreAlertVendor;
use App\Models\SalePayment;
use App\Models\Stock;
use App\Models\SubInvoice;
use App\Models\SubInvoiceVendor;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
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
use Illuminate\Database\Eloquent\Relations\Relation;
use Maatwebsite\Excel\Facades\Excel;

class VendorPayment extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.vendor-payment';

    protected static ?string $navigationGroup = 'Finance';

    protected static ?string $title = 'Vendor Payments';

    protected static ?string $slug = 'vendor-payment';

    protected static ?int $navigationSort = 4;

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
                return PreAlertVendor::query();
            })
            ->columns([
                TextColumn::make('accrual_date')->label('Accrual Date')->date('d-m-Y')->sortable(),
                TextColumn::make('invoice_date')->label('Vendor Invoice Date')->date('d-m-Y')->sortable(),
                TextColumn::make('overdue_date')->label('Overdue Date')->date('d-m-Y')->extraAttributes(function (PreAlertVendor $record){
                    $classStatus = '';
                    //compare current date with overdue date
                    $currentDate = Carbon::now()->format('Y-m-d');
                    if($record->overdue_date < $currentDate  && $record->status != PaymentStatus::Paid){
                        $classStatus = 'red-color';
                    }
                    return [
                        'class' => $classStatus,
                    ];
                }),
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
                TextColumn::make('temp_inv_no')->label('Fliq Invoice No')->getStateUsing(function (PreAlertVendor $record){
                    $mainInvoice = MainInvoice::where('invoice_no',$record->temp_inv_no)->first();
                    return optional($mainInvoice)->main_invoice_no;
                }),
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
                TextColumn::make('country')->getStateUsing(function (PreAlertVendor $record){
                    return $record->preAlert && $record->preAlert->manifest ? optional($record->preAlert->manifest->consignee_details)->country : '';
                }),
                TextColumn::make('hub')->getStateUsing(function (PreAlertVendor $record){
                    return $record->preAlert && $record->preAlert->manifest ? optional($record->preAlert->manifest)->stationCode->station_code : '';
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
                TextColumn::make('paid_amount')->label('Paid Amount (LC)')->getStateUsing(function (PreAlertVendor $record){
                    $paidAmount = \App\Models\VendorPayment::whereVendorId($record->id)->sum('amount');
                    return number_format((float)$paidAmount,'2');
                }),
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
            ->filters([
                Filter::make('vendor')->label('')->form([
                    Select::make('vendor_name')
                        ->label('Vendor')
                        ->reactive()
                        ->multiple()
                        ->options(
                            ContactList::where('group_id', '!=', 8)
                                ->pluck('name', 'id') // 👈 key = id, label = name
                                ->toArray()
                        )
//                        ->afterStateUpdated(fn ($state, callable $set) => $set('vendor_invoice', null)),
//                    Select::make('vendor_invoice')
//                        ->label('Vendor Invoice No')
//                        ->reactive()
//                        ->options(function (callable $get) {
//                            $vendorIds = $get('vendor_name');
//
//                            if ($vendorIds) {
//                                return PreAlertVendor::whereIn('vendor_name', $vendorIds) // 👈 match on ids
//                                ->pluck('vendor_invoice', 'vendor_invoice');
//                            }
//
//                            return PreAlertVendor::whereNotNull('vendor_invoice')
//                                ->pluck('vendor_invoice', 'vendor_invoice');
//                        })
//                        ->searchable()
//                        ->multiple(),

//                    Select::make('vendor_invoice')
//                        ->label('Vendor Invoice No')
//                        ->live()
//                        ->options(function (callable $get) {
//                            $vendor_name = $get('vendor_name');
//                            if($vendor_name){
//                                return PreAlertVendor::whereIn('vendor_name', $vendor_name)
//                                    ->pluck('vendor_invoice', 'vendor_invoice');
//                            }
//                            return PreAlertVendor::whereNotNull('vendor_invoice')
//                                ->pluck('vendor_invoice', 'vendor_invoice');
//                        })
//                        ->searchable()
//                        ->multiple()

//                    Select::make('vendor_invoice')->label('Vendor Invoice No')->reactive()->options(function (callable $get) {
//                        $vendor_name = $get('vendor_name');
//                        if($vendor_name){
//                            return PreAlertVendor::whereIn('vendor_name',$vendor_name)->pluck('vendor_invoice', 'vendor_invoice');
//                        }
//                        else{
//                            return PreAlertVendor::whereNotNull('vendor_invoice')->pluck('vendor_invoice', 'vendor_invoice');
//                        }
//                    })->searchable()->multiple()
                ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['vendor_name'],
                                fn (Builder $query): Builder => $query->whereIn('vendor_name', (array) $data['vendor_name']) // 👈 ids
                            );
//                            ->when(
//                                $data['vendor_invoice'],
//                                fn (Builder $query): Builder => $query->whereIn('vendor_invoice', array_map('trim', (array) $data['vendor_invoice']))
//                            );
                    })

                    //                    ->query(function (Builder $query, array $data): Builder {
//                    return $query
//                        ->when(
//                            $data['vendor_name'],
//                            fn (Builder $query): Builder => $query->whereIn('vendor_name', (string)$data['vendor_name'])
//                        )
//                        ->when(
//                            $data['vendor_invoice'],
//                            fn (Builder $query): Builder => $query->whereIn('vendor_invoice', array_map('trim', $data['vendor_invoice']))
//                        )
//                        ;
//                })
                    ->columnSpan(1)->columns(1),
                SelectFilter::make('vendor_invoice')
                    ->label('Vendor Invoice No')
                    ->multiple()
                    ->searchable()
                    ->options(function (SelectFilter $filter) {
                        $vendorIds = $filter->getTable()
                            ->getLivewire()
                            ->getTableFilters()['vendor_name']['values'] ?? null;
                        if ($vendorIds) {
                            return PreAlertVendor::whereIn('vendor_name', (array) $vendorIds)
                                ->pluck('vendor_invoice', 'vendor_invoice')
                                ->toArray();
                        }

                        return PreAlertVendor::whereNotNull('vendor_invoice')
                            ->pluck('vendor_invoice', 'vendor_invoice')
                            ->toArray();
                    })
                    ->query(function (Builder $query, array $data) {
                        if (empty($data['values'])) {
                            return;
                        }

                        $query->whereIn(
                            'vendor_invoice',
                            array_map('trim', $data['values'])
                        );
                    }),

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
                        DatePicker::make('from')->label('Date From(Invoice)')->closeOnDateSelection()->native(false),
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
                        DatePicker::make('to')->label('Date To(Invoice)')->closeOnDateSelection()->native(false),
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
                    ->columnSpan(1),
                Filter::make('client_bank_ref')->label('')->form([
                    Select::make('bank_ref')->label('Our Bank Ref')
                        ->placeholder('Select')
                        ->options(function () {
                            return \App\Models\VendorPayment::whereNotNull('bank_ref_no')->groupBy('bank_ref_no')->pluck('bank_ref_no', 'bank_ref_no')->toArray();
                        })->reactive()->searchable(),
                ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (!empty($data['bank_ref'])) {
                            $bank_ref = $data['bank_ref'];

                            $vendorIds = \App\Models\VendorPayment::where('bank_ref_no', $bank_ref)
                                ->pluck('vendor_id')
                                ->toArray();

                            return $query->when(
                                $vendorIds,
                                fn (Builder $query) => $query->whereIn('id', $vendorIds)
                            );
                        }

                        return $query;
                    })
                    ->columnSpan(1)->columns(1),
                Filter::make('payment_from_date')
                    ->form([
                        DatePicker::make('from')
                            ->label('Date From (Payment)')
                            ->closeOnDateSelection()
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when($data['from'], function (Builder $query, $date) {
                            $invoiceIds = \App\Models\VendorPayment::whereDate('received_date', '>=', $date)
                                ->pluck('vendor_id')
                                ->unique()
                                ->toArray();

                            return $query->whereIn('id', $invoiceIds);
                        });
                    }),

                Filter::make('payment_to_date')
                    ->form([
                        DatePicker::make('to')
                            ->label('Date To (Payment)')
                            ->closeOnDateSelection()
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when($data['to'], function (Builder $query, $date) {
                            $invoiceIds = \App\Models\VendorPayment::whereDate('received_date', '<=', $date)
                                ->pluck('vendor_id')
                                ->unique()
                                ->toArray();

                            return $query->whereIn('id', $invoiceIds);
                        });
                    }),
            ])
            ->filtersLayout(filtersLayout: FiltersLayout::AboveContent)
            ->paginationPageOptions([10, 15, 20, 30])
            ->persistFiltersInSession()
            ->bulkActions([
//            FilamentExportBulkAction::make('export')->disablePreview()->disableAdditionalColumns(),
                BulkAction::make('export')->action(function (Collection $records)  {
                    $isPayable = 0;
                    $alertMsg = '';
                    $vendor = '';
                    $selectedRow = $records;
                    if ($records->count() > 0) {
                        $vendors = collect($records)->pluck('vendor_name')->toArray();
                        $vendorIds = collect($records)->pluck('id')->toArray();
                        $vendors = array_filter(array_unique($vendors));
//                    if (count($vendors) == 1){
//                        $vendor = implode(',',$vendors);
                        $isPayable = 1;
//                    } else {
//                        $alertMsg = 'Please select same vendor';
//                        $isPayable = 1;
//                    }
                    } else {
                        $alertMsg = 'You did not select any vendor';
                    }

                    if ($isPayable == 1){
                        return Excel::download(new VendorPaymentExport($vendorIds), 'vendor-payment.xlsx');
                    } else {

                        Notification::make()
                            ->title($alertMsg)
                            ->danger()
                            ->send();
                    }
                }),
                BulkAction::make('bulk_payment')->label('Payment')->action(function (Collection $records)  {
                    $isPayable = 0;
                    $alertMsg = '';
                    $vendor = '';
                    $selectedRow = $records;
                    if ($records->count() > 0) {
                        $vendors = collect($records)->pluck('vendor_name')->toArray();
                        $vendor_invoices = collect($records)->pluck('vendor_invoice')->toArray();
                        $vendors = array_filter(array_unique($vendors));
                        $vendor = $vendors[0];
                        $vendorIds = implode(',',collect($records)->pluck('id')->toArray());
                        // if (count($vendors) == 1){
                            // $vendor = implode(',',$vendors);
                        //     $vendor_invoice = implode(',',$vendor_invoices);

                        //     $checkPaidStatus = collect($records)->where('status','Paid')->pluck('status')->toArray();
                        //     if(count($checkPaidStatus) > 0){
                        //         $alertMsg = 'vendor invoice already paid';
                        //         $isPayable = 0;
                        //     }else{
                                $isPayable = 1;
                        //     }
                        // } else {
                        //     $alertMsg = 'Please select same vendor';
                        // }
                    } else {
                        $alertMsg = 'You did not select any vendor';
                    }

                    if ($isPayable == 1){
                        return redirect(VendorPayUpdate::getUrl([ 'selectedVendor' => $vendor, 'vendor_invoice' => $vendorIds]));
//                    $this->dispatch("openModal", "main-invoice.bulk-payment", ['selectedVendor' => $vendor, 'vendor_invoice' => $vendorIds]);
                    } else {

                        Notification::make()
                            ->title($alertMsg)
                            ->danger()
                            ->send();
                    }
                }),
            ]);
    }


}
