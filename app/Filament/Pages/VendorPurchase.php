<?php

namespace App\Filament\Pages;

use App\Enums\ModeArrival;
use App\Enums\PaymentStatus;
use App\Exports\VendorOverdueExport;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\MainInvoice;
use App\Models\PreAlertVendor;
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
use Filament\Tables\Actions\ExportAction;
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

class VendorPurchase extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.vendor-purchase';

    protected static ?string $title = 'Vendor Invoice';

    protected static ?string $slug = 'vendor-invoice';

    protected static ?string $navigationGroup = 'Finance';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Vendor Invoice';

    public function table(Table $table): Table
    {
        return $table
            ->query(function(){
                return PreAlertVendor::query()->whereNotNull('vendor_name');
            })
            ->columns([
                TextColumn::make('accrual_date')->label('Accrual Date')->sortable()->date('d-m-Y'),
                TextColumn::make('invoice_date')->label('Vendor Invoice Date')->sortable()->date('d-m-Y'),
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
                TextColumn::make('vendor_name')->label('Vendor Name')->formatStateUsing(function (PreAlertVendor $record){
                    return optional($record->vendor)->name;
                }),
                TextColumn::make('vendor_invoice')->label('Vendor Invoice No'),
                TextColumn::make('temp_inv_no')->label('Fliq Invoice No')->getStateUsing(function (PreAlertVendor $record){
                    $mainInvoice = MainInvoice::where('invoice_no',$record->temp_inv_no)->first();
                    return optional($mainInvoice)->main_invoice_no;
                }),
                TextColumn::make('preAlert.pre_alert_code')->label('Fliq Manifest No'),
                TextColumn::make('preAlert.vessel_id')->label('Vessel')->formatStateUsing(function (PreAlertVendor $record){
                    if($record->preAlert && $record->preAlert->vessel_id) {
                        return Helper::getVesselName($record->preAlert->vessel_id);
                    }
                }),
                TextColumn::make('country')->formatStateUsing(function (PreAlertVendor $record){
                    return $record->preAlert && $record->preAlert->manifest ? optional($record->preAlert->manifest)->consignee_details->country : '';
                }),
                TextColumn::make('hub')->formatStateUsing(function (PreAlertVendor $record){
                    return $record->preAlert && $record->preAlert->manifest ? optional($record->preAlert->manifest)->stationCode->station_code : '';
                }),
                TextColumn::make('preAlert.manifest_id')->label('Mode')->formatStateUsing(function (PreAlertVendor $record){
                    if($record->preAlert && $record->preAlert->manifest && $record->preAlert->manifest->mode_of_arrival) {
                        return implode($record->preAlert->manifest->mode_of_arrival);
                    }
                }),
                TextColumn::make('purchase_amount')->label('Invoice Amount')->formatStateUsing(function (PreAlertVendor $record){
                    return number_format((int)$record->purchase_amount,'2');
                })->suffix(function (PreAlertVendor $record){
                    if ($record->currency) {
                        $code = $record->currency ?? ' ';
                        return ' ' . $code;
                    }
                }),
                TextColumn::make('gst_amount')->label('GST Amount')->formatStateUsing(function (PreAlertVendor $record){
                    return number_format((int)$record->gst_amount,'2');
                })->suffix(function (PreAlertVendor $record){
                    if ($record->currency) {
                        $code = $record->currency ?? ' ';
                        return ' ' . $code;
                    }
                }),
                TextColumn::make('final_amount')->label('Amount')->formatStateUsing(function (PreAlertVendor $record){
                    return number_format((int)$record->final_amount,'2');
                })->suffix(' USD'),
                TextColumn::make('paid_amount')->label('Paid Amount')->formatStateUsing(function (PreAlertVendor $record){
                    $paidAmount = \App\Models\VendorPayment::whereVendorId($record->id)->sum('amount');
                    return number_format((int)$paidAmount,'2');
                })->suffix(' USD')

            ])
            ->paginationPageOptions([10, 15, 20])
            ->filters([
                Filter::make('vendor_name')->label('')
                    ->form([
                        Select::make('vendor_name')->label('Vendor')
//                    ->relationship('vendor_details', 'name', fn(Builder $query) => $query)
                            ->options(function () {
                                $array = [];
                                foreach (ContactList::where('group_id','!=',8)->get() as $contactList) {
                                    $array[$contactList->id] = $contactList->name . ' <span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-primary-500 whitespace-pre">'.$contactList->groupName->name .'</span>';
                                }
                                return $array;
                            })->preload()
//                    ->getOptionLabelFromRecordUsing(function (ContactList $record) {
//                        $result = $record->name . ' <span class="inline-flex items-center justify-center min-h-6 px-2 py-0.5 text-sm font-medium tracking-tight rounded-xl text-white bg-primary-500 whitespace-pre">'.$record->groupName->name .'</span>';
//                        return $result;
//                    })
                            ->allowHtml()
//                    ->relationship('vendor_details', 'name', fn(Builder $query) => $query)
                            ->searchable()->multiple(),
                    ])->query(function (Builder $query, array $data): Builder {
                        $vendorIds = $data['vendor_name'];
                        return $query
                            ->when(
                                $data['vendor_name'],
                                fn (Builder $query): Builder => $query->whereIn('vendor_name', $vendorIds)
                            )
                            ;
                    }),
                SelectFilter::make('vendor_invoice')->label('Vendor Invoice No')
                    ->options(PreAlertVendor::query()->whereNotNull('vendor_invoice')->pluck('vendor_invoice', 'vendor_invoice'))
                    ->multiple()
                    ->searchable(),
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
                ])
                    ->query(function (Builder $query, array $data): Builder {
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
                SelectFilter::make('temp_inv_no')
                    ->label('Fliq Invoice No')
                    ->searchable()
                    ->options(function () {
                        $currentDate = Carbon::now()->format('Y-m-d');

                        // Fetch vendor invoices with non-null values and a positive purchase amount
                        $vendorInvoices = SubInvoiceVendor::whereNotNull('vendor_invoice')
                            ->where('vendor_purchase_amount', '>', 0)
                            ->groupBy('vendor_invoice')
                            ->pluck('vendor_invoice')
                            ->toArray();

                        // Query pre-alert vendors based on the conditions
                        $preAlertVendors = PreAlertVendor::whereNotNull('vendor_name')
                            ->whereIn('vendor_invoice', $vendorInvoices)
                            ->whereDate('overdue_date', '<', $currentDate)
                            ->where(function ($query) {
                                $query->whereNull('status')
                                    ->orWhere('status', '!=', PaymentStatus::Paid);
                            })
                            ->pluck('temp_inv_no')
                            ->toArray();

                        // Fetch main invoices based on the filtered pre-alert vendors
                        return MainInvoice::whereNotNull('main_invoice_no')
                            ->whereIn('invoice_no', $preAlertVendors)
                            ->pluck('main_invoice_no', 'invoice_no')
                            ->toArray();
                    })
                    ->query(function (Builder $query, array $data): Builder {
                        $tempInvNo = $data['value'];
                        return $query->when(
                            $tempInvNo,
                            fn (Builder $query, $tempInvNo) => $query->where('temp_inv_no', $tempInvNo)
                        );
                    }),
//                SelectFilter::make('temp_inv_no')->label('Fliq Invoice No')->options(PreAlertVendor::whereNotNull('temp_inv_no')->pluck('temp_inv_no','temp_inv_no'))->searchable(),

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
//            SelectFilter::make('created_by')->label('Key Account Manager')->options(
//                User::role('Key Account Manager')->pluck('name','id')
//            )->searchable(),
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

                SelectFilter::make('status')->multiple()->options(function () {
                    return collect(PaymentStatus::asSelectArray())->forget([PaymentStatus::PartiallyReceived,PaymentStatus::Received, PaymentStatus::Overdue, PaymentStatus::Paid]);

                })->searchable()
                    ->query(function (Builder $query, array $data): Builder {
                        $status = $data['values'] ?? [];
                        $preAlertVendorIds = [];
                        if ($status) {
                            $currentDate = Carbon::now()->format('Y-m-d');

                            // Query PreAlertVendor for applicable vendor IDs
                            $preAlertVendorQuery = PreAlertVendor::query()->whereNotNull('vendor_name');

                            // Add conditions for specific statuses
                            if (
                                in_array(PaymentStatus::InvoiceGenerated, $status) ||
                                in_array(PaymentStatus::Draft, $status)
                            ) {
                                $mainInvoiceNumbers = MainInvoice::whereNotNull('main_invoice_no')
                                    ->whereIn('status', $status)
                                    ->pluck('invoice_no')
                                    ->toArray();

                                $preAlertVendorQuery->whereIn('temp_inv_no', $mainInvoiceNumbers);
                            }

                            // Add overdue date and status conditions
                            $preAlertVendorQuery->whereDate('overdue_date', '<', $currentDate)
                                ->where(function ($query) {
                                    $query->whereNull('status')
                                        ->orWhere('status', '!=', PaymentStatus::Paid);
                                });

                            // Get the filtered vendor IDs
                            $preAlertVendorIds = $preAlertVendorQuery->pluck('id')->toArray();
                        }
                        return $query
                            ->when(
                                $preAlertVendorIds,
                                fn (Builder $query,$preAlertVendorIds): Builder => $query->whereIn('id', $preAlertVendorIds),
                            );
                    }),

//            SelectFilter::make('manifest_code')->label('')->form([
//                Select::make('manifest_id')->label('Manifest NO')->options(function () {
//
//                    return Stock::whereNotNull('pre_alert_id')->pluck('vessel_po','pre_alert_id')->toArray();
//                })->reactive()->searchable()->placeholder('All')->columnSpan(1),
//            ])->query(function (Builder $query, array $data): Builder {
//                $pre_alert_id = $data['vessel_po'];
//                return $query
//                    ->when(
//                        $pre_alert_id,
//                        fn (Builder $query): Builder => $query->where('id',  $pre_alert_id),
//                    );
//            })->columnSpan(1)->columns(1),
            ])
            ->filtersLayout(filtersLayout: FiltersLayout::AboveContent)
            ->persistFiltersInSession()
            ->actions([
//            \Filament\Tables\Actions\Action::make('payment')->icon('heroicon-o-currency-dollar')->label('Payment')->button()->color('success')
//            ->action(function (PreAlertVendor $record) {
//                $this->dispatch('openModal', component: 'invoice.vendor-invoice', arguments: ["preAlertVendorId" => $record->id]);
//            })

                \Filament\Tables\Actions\Action::make('vendor')->icon('heroicon-o-document-text')->label('')->url(function (PreAlertVendor $record){
                    return $record->getFirstMediaUrl('vendor_invoice');
                })
                    ->openUrlInNewTab()->color('success')->visible(function (PreAlertVendor $record){
                        $url = $record->getFirstMediaUrl('vendor_invoice');
                        if($url){
                            return true;
                        }
                        return false;
                    }),
            ])
            ->bulkActions([
                BulkAction::make('export')->action(function (Collection $records)  {
                    $isPayable = 0;
                    $alertMsg = '';
                    $vendor = '';
                    $selectedRow = $records;
                    if ($records->count() > 0) {
                        $vendors = collect($records)->pluck('vendor_name')->toArray();
                        $vendorIds = collect($records)->pluck('id')->toArray();
                        $vendors = array_filter(array_unique($vendors));
                        if (count($vendors) == 1){
                            $vendor = implode(',',$vendors);
                            $isPayable = 1;
                        } else {
                            $isPayable = 1;
                            $alertMsg = 'Please select same vendor';
                        }
                    } else {
                        $alertMsg = 'You did not select any vendor';
                    }

                    if ($isPayable == 1){
                        return Excel::download(new VendorOverdueExport($vendorIds), 'vendor-overdue.xlsx');
                    } else {

                        Notification::make()
                            ->title($alertMsg)
                            ->danger()
                            ->send();
                    }
                })
            ]);
    }
}
