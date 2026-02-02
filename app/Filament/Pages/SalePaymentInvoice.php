<?php

namespace App\Filament\Pages;
use App\Enums\ModeArrival;
use App\Enums\PaymentStatus;
use App\Exports\SalePaymentExport;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\MainInvoice;
use App\Models\PreAlert;
use App\Models\SalePayment;
use App\Models\SubInvoice;
use App\Models\SubInvoiceDetail;
use App\Models\User;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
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
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class SalePaymentInvoice extends Page implements HasTable
{
    use InteractsWithTable, HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.sale-payment-invoice';

    protected static ?string $navigationGroup = 'Finance';

    protected static ?string $title = 'Client Receipt';

    protected static ?string $slug = 'sale-payment';

    protected static ?int $navigationSort = 3;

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
                $query = MainInvoice::query();

                if(Auth::user()->hasRole('Client')){
                    $query->whereClientId(Helper::contactListId(auth()->id()));
                }

//        return $query->where('invoice_type','!=','credit')->whereNotIn('status',[PaymentStatus::Draft]);

                return $query->whereNotIn('status',[PaymentStatus::Draft]);
            })
            ->columns([
                TextColumn::make('main_invoice_no')->searchable()
                    ->extraAttributes(function (MainInvoice $record){
                        if($record->invoice_type == 'extra'){
                            return [
                                'style' => 'background:lightcoral',
                            ];
                        }
                        return [];
                    })->searchable()
                    ->getStateUsing(function (MainInvoice $record){
                        if($record->invoice_type == 'credit'){
                            return $record->credit_invoice_no;
                        }
                        return $record->main_invoice_no;
                    })
                    ->url(function (MainInvoice $record) {
                        return route('view-receipt-pdf', [$record->id]);
                    }, true),

                TextColumn::make('invoice_date')->date('d-m-Y')->sortable()->extraAttributes(function (MainInvoice $record){
                    $classStatus = '';
                    //compare current date with overdue date
                    $currentDate = Carbon::now()->format('Y-m-d');
                    if($record->due_date < $currentDate  && $record->status != PaymentStatus::Received){
                        $classStatus = 'red-color';
                    }
                    return [
                        'class' => $classStatus,
                    ];
                }),
                TextColumn::make('status')->getStateUsing(function (MainInvoice $record) {
                    $stageColor = 'bg-green-500';
                    if($record->status == PaymentStatus::Draft){
                        $stageColor = 'bg-pink-500';
                    }
                    if($record->status == PaymentStatus::Received){
                        $stageColor = 'bg-orange-500';
                    }
                    if($record->status == PaymentStatus::PartiallyReceived){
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
                                    </span><br> ';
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
//                    ->getStateUsing(function (MainInvoice $record){
//                        $subInvoices = SubInvoice::whereMainInvoiceId($record->id)->get();
//                        $ports = [];
//                        foreach($subInvoices as $subInvoice) {
//                            $res = '';
//                            $res .= optional($subInvoice->manifest->quote->originAirport)->airport_code;
//                            $ports[] = $res;
//                        }
//
//                        return implode('<hr>', $ports);
//                    })
                    ->getStateUsing(function (MainInvoice $record) {
                        $subInvoices = SubInvoice::whereMainInvoiceId($record->id)->get();
                        $ports = [];

                        foreach ($subInvoices as $subInvoice) {

                            $originAirport = optional(
                                optional(
                                    optional($subInvoice->manifest)->quote
                                )->originAirport
                            )->airport_code;

                            $ports[] = $originAirport ?? '';
                        }

                        return implode('<hr>', $ports);
                    })

                    ->html(),
                TextColumn::make('destination')
//                    ->getStateUsing(function (MainInvoice $record){
//                        $subInvoices = SubInvoice::whereMainInvoiceId($record->id)->get();
//                        $ports = [];
//                        foreach($subInvoices as $subInvoice) {
//                            $res = '';
//                            $res .= optional($subInvoice->manifest->quote->destinationAirport)->airport_code;
//                            $ports[] = $res;
//                        }
//
//                        return implode('<hr>', $ports);
//                    })

                    ->getStateUsing(function (MainInvoice $record) {
                        $subInvoices = SubInvoice::whereMainInvoiceId($record->id)->get();
                        $ports = [];
                        foreach ($subInvoices as $subInvoice) {
                            $originAirport = optional(
                                optional(
                                    optional($subInvoice->manifest)->quote
                                )->destinationAirport
                            )->airport_code;

                            $ports[] = $originAirport ?? '';
                        }

                        return implode('<hr>', $ports);
                    })


                    ->html(),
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
                    return number_format($record->total_price,'2');
                })
//                ->suffix(function (MainInvoice $record){
//                return ' '. $record->invoice_currency;
//            })
                    ->suffix(function (MainInvoice $record){
                        $subInvoices = SubInvoiceDetail::whereMainInvoiceId($record->id)->first();
                        return ' '. optional($subInvoices)->currency;
                    }),
                TextColumn::make('paid_amount')->label('Received Amount')->getStateUsing(function (MainInvoice $record){
                    $paidAmount = SalePayment::whereMainInvoiceId($record->id)->sum('amount');
                    return number_format($paidAmount,'2');
                })->suffix(function (MainInvoice $record){
                    $subInvoices = SubInvoiceDetail::whereMainInvoiceId($record->id)->first();
                    return ' '. optional($subInvoices)->currency;
                }),
                TextColumn::make('balance_amount')->label('Outstanding Amount')->getStateUsing(function (MainInvoice $record){
                    $paidAmount = SalePayment::whereMainInvoiceId($record->id)->sum('amount');
                    $totalPrice = $record->total_price;
                    $balanceAmount = $totalPrice - $paidAmount;
                    return number_format($balanceAmount,'2');
                })->suffix(function (MainInvoice $record){
                    $subInvoices = SubInvoiceDetail::whereMainInvoiceId($record->id)->first();
                    return ' '. optional($subInvoices)->currency;
                }),
//            TextColumn::make('total_cost')->formatStateUsing(function (MainInvoice $record){
//                $creditAmount = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->whereNotNull('credit_invoice_no')->sum('total_cost');
//                return number_format(($record->total_cost + $creditAmount) ,'2');
//            })->action(function (MainInvoice $record){
//                return $this->dispatch('openModal', component: 'main-invoice.vendor-detail', arguments: ['main_invoice_no' => $record->main_invoice_no]);
//            })->suffix(function (MainInvoice $record){
//                return ' '. $record->invoice_currency;
//            }),
//            TextColumn::make('total_price')->formatStateUsing(function (MainInvoice $record){
//                $creditAmount = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->whereNotNull('credit_invoice_no')->sum('total_price');
//                return number_format($record->total_price + $creditAmount,'2');
//            })->suffix(function (MainInvoice $record){
//                return ' '. $record->invoice_currency;
//            }),
//            TextColumn::make('total_profit')->formatStateUsing(function (MainInvoice $record){
//                $totalPrice = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_price');
//                $totalCost = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_cost');
//                if($totalPrice && $totalCost) {
//                    $totalProfit = $totalPrice - $totalCost;
//                    return number_format($totalProfit, '2');
//                }
//                return '0';
//            })->suffix(function (MainInvoice $record){
//                return ' '. $record->invoice_currency;
//            }),
//            TextColumn::make('special_commission')->label('Special Commission')->formatStateUsing(function (MainInvoice $record){
//                return number_format($record->special_commission,'2');
//            })->suffix(function (MainInvoice $record){
//                return ' '. $record->invoice_currency;
//            }),
//            TextColumn::make('final_profit')->formatStateUsing(function (MainInvoice $record){
//                $totalPrice = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_price');
//                $totalCost = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_cost');
//
//                $final_profit = $record->special_commission ? ($totalPrice - $totalCost) - $record->special_commission : $totalPrice - $totalCost;
//                return number_format($final_profit,'2');
//            })->suffix(function (MainInvoice $record){
//                return ' '. $record->invoice_currency;
//            }),
                TextColumn::make('final_profit_percentage')->getStateUsing(function (MainInvoice $record){
                    if($record->total_cost) {

                        $totalPrice = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_price');
                        $totalCost = MainInvoice::whereMainInvoiceNo($record->main_invoice_no)->sum('total_cost');
                        $final_profit_percentage = $record->special_commission ? ((($totalPrice - $totalCost) - $record->special_commission) / $totalCost) * 100 : (($totalPrice - $totalCost) / $totalCost) * 100;
                        return number_format($final_profit_percentage, '2') . ' %';
                    }
                    return '0 %';
                }),
                TextColumn::make('id')->label('Bank Ref No')->getStateUsing(function (MainInvoice $record){
                    $bankRefs = SalePayment::whereMainInvoiceId($record->id)->get();
                    $filterData = $this->getTableFiltersForm()->getRawState();
                    $bankRefNo = $filterData['client_bank_ref']['bank_ref'];
                    $data = [];
                    foreach ($bankRefs as $bankRef) {
                        $bgColor = 'text-white bg-primary-500';
                        if($bankRef->status == PaymentStatus::PartiallyReceived){
                            $bgColor = 'text-white bg-yellow-500';
                        }
                        $res = '';
//                    if($bankRefNo) {
                        $url = ClientReceiptView::getUrl(['bank_ref' => $bankRef->bank_ref_no]);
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
                            return ContactVessel::whereContactListId($client_id)->pluck('vessel_name','id')->toArray();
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


                SelectFilter::make('status')->multiple()->options(collect(PaymentStatus::asSelectArray())->forget([PaymentStatus::PartiallyPaid,PaymentStatus::Draft,PaymentStatus::InvoiceOverdue,PaymentStatus::Overdue]))->searchable(),

                Filter::make('manifest')->label('')->form([
                    Select::make('manifest_id')->label('Manifest No')->options(function (callable $get) {
                        if(Auth::user()->hasRole('Client')) {
                            return PreAlert::whereClientId(Helper::contactListId(auth()->id()))->pluck('pre_alert_code', 'temp_inv_no')->toArray();
                        }
                        return PreAlert::all()->pluck('pre_alert_code', 'temp_inv_no')->toArray();
                    })->reactive()->searchable()->multiple(),
                ])->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['manifest_id'],
                            fn (Builder $query): Builder => $query->whereIn('invoice_no', $data['manifest_id']),
                        );
                })->columnSpan(1)->columns(1),


//            SelectFilter::make('main_invoice_no')->options(function () {
////                return MainInvoice::groupBy('invoice_no')->pluck('invoice_no','invoice_no')->toArray();
//                return MainInvoice::selectRaw("COALESCE(credit_invoice_no, main_invoice_no) as invoice_no")
//                    ->pluck('invoice_no', 'invoice_no')
//                    ->toArray();
//            })->label('Invoice No')->multiple()->searchable(),


                Filter::make('main_invoice_no')->label('')->form([
                    Select::make('invoice_no')->label('Invoice No')->options(function () {
                        return MainInvoice::selectRaw("COALESCE(credit_invoice_no, main_invoice_no) as invoice_no")
                            ->whereNotNull('main_invoice_no')
                            ->pluck('invoice_no', 'invoice_no')
                            ->toArray();
                    })->reactive()->searchable()->multiple(),
                ])->query(function (Builder $query, array $data): Builder {
                    $invoice_no = $data['invoice_no'];
                    return $query
                        ->when(
                            $invoice_no,
                            fn (Builder $query): Builder => $query->whereIn('main_invoice_no', (array)$invoice_no)->orWhereIn('credit_invoice_no', (array)$invoice_no),
                        )
                        ;
                })->columnSpan(1)->columns(1),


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
                        DatePicker::make('from')->label('Date From (Invoice)')->closeOnDateSelection()->native(false),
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
                        DatePicker::make('to')->label('Date To (Invoice)')->closeOnDateSelection()->native(false),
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
                        return User::role('Key Account Manager')->pluck('name','id')->toArray();
                    })->reactive()->searchable()->placeholder('All')->columnSpan(1),
                ])->query(function (Builder $query, array $data): Builder {
                    $clientIds = ContactList::whereJsonContains('opp_manager_id',$data['key_account'])->pluck('id')->toArray();
                    return $query
                        ->when(
                            $clientIds,
                            fn (Builder $query): Builder => $query->whereIn('client_id',  $clientIds),
                        );
                })->columnSpan(1)->columns(1),

                Filter::make('client_bank_ref')->label('')->form([
                    Select::make('bank_ref')->label('Our Bank Ref')
                        ->placeholder('Select')
                        ->options(function () {
                            return SalePayment::whereNotNull('bank_ref_no')->groupBy('bank_ref_no')->pluck('bank_ref_no', 'bank_ref_no')->toArray();
                        })->reactive()->searchable(),
                ])->query(function (Builder $query, array $data): Builder {
                    $bank_ref = $data['bank_ref'];
                    $mainInvoiceIds = SalePayment::where('bank_ref_no',$bank_ref)->pluck('main_invoice_id')->toArray();
                    return $query
                        ->when(
                            $mainInvoiceIds,
                            fn (Builder $query): Builder => $query->whereIn('id', $mainInvoiceIds)
                        )
                        ;
                })->columnSpan(1)->columns(1),

                Filter::make('received_from_date')
                    ->form([
                        DatePicker::make('from')
                            ->label('Date From (Receipt)')
                            ->closeOnDateSelection()
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when($data['from'], function (Builder $query, $date) {
                            $invoiceIds = SalePayment::whereDate('received_date', '>=', $date)
                                ->pluck('main_invoice_id')
                                ->unique()
                                ->toArray();

                            return $query->whereIn('id', $invoiceIds);
                        });
                    }),

                Filter::make('received_to_date')
                    ->form([
                        DatePicker::make('to')
                            ->label('Date To (Receipt)')
                            ->closeOnDateSelection()
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when($data['to'], function (Builder $query, $date) {
                            $invoiceIds = SalePayment::whereDate('received_date', '<=', $date)
                                ->pluck('main_invoice_id')
                                ->unique()
                                ->toArray();

                            return $query->whereIn('id', $invoiceIds);
                        });
                    }),


//                SelectFilter::make('invoice_status')->label('')->form([
//                    Select::make('status')->label('Status')->options(PaymentStatus::asSelectArray())->reactive()->searchable()->placeholder('All')->columnSpan(1),
//                    Select::make('manifest_id')->label('Manifest No')->options(function (callable $get) {
//                            return PreAlert::all()->pluck('pre_alert_code', 'temp_inv_no')->toArray();
//                    })->reactive()->searchable(),
//                    Select::make('temp_invoice_no')->label('Invoice No')->options(function (callable $get) {
//                            return Invoice::all()->pluck('temp_invoice_no', 'temp_invoice_no')->toArray();
//                    })->reactive()->searchable(),
//                ])->query(function (Builder $query, array $data): Builder {
//                    return $query
//                        ->when(
//                            $data['status'],
//                            fn (Builder $query): Builder => $query->whereRelation('invoice', 'status',  $data['status']),
//                        )
//                        ->when(
//                            $data['manifest_id'],
//                            fn (Builder $query): Builder => $query->whereRelation('invoice', 'temp_invoice_no', $data['manifest_id']),
//                        )
//                        ->when(
//                            $data['temp_invoice_no'],
//                            fn (Builder $query): Builder => $query->whereRelation('invoice', 'temp_invoice_no', $data['temp_invoice_no']),
//                        )
//                        ;
//                })->columnSpan(3)->columns(3),

            ])
            ->filtersLayout(filtersLayout: FiltersLayout::AboveContent)
            ->paginationPageOptions([10, 15, 20, 30])
            ->persistFiltersInSession()
            ->actions([
                Action::make('partial')->label('Update Receipt')
                    ->button()
                    ->color('success')
                    ->action(function (MainInvoice $record) {
                        $this->dispatch('openModal', component: 'main-invoice.client-payment', arguments: ["mainInvoiceId" => $record->id]);
                    })->visible(function (MainInvoice $record){
                        $salePayment = SalePayment::whereMainInvoiceId($record->id)->pluck('id')->toArray();
                        if($record->status != PaymentStatus::Received && count($salePayment) >= 0){
                            return true;
                        }
                        return false;
                    }),
            ])
            ->bulkActions([

                BulkAction::make('export')->label('Export')->action(function (Collection $records){
                    $invoiceIds = $records->pluck('id')->toArray();
                    return Excel::download(new SalePaymentExport($invoiceIds), 'sales-payment-export.xlsx');
                })->visible(function (){
                    if(Auth::user()->hasRole('super_admin') || Auth::user()->hasRole('Key Account Manager')){
                        return true;
                    }
                    return false;
                }),


                BulkAction::make('bulk_payment')->label('Update Receipt')->action(function (Collection $records)  {
                    $isPayable = 0;
                    $alertMsg = '';
                    $vendor = '';
                    $selectedRow = $records;
                    if ($records->count() > 0) {
                        $clients = collect($records)->pluck('client_id')->toArray();
                        $invoices = collect($records)->whereNotIn('status',[PaymentStatus::Received])->pluck('id')->toArray();
                        $clients = array_filter(array_unique($clients));
                        if (count($clients) == 1  && count($invoices) > 0){
                            $client = implode(',',$clients);
                            $mainInvoiceId = implode(',',$invoices);
                            $isPayable = 1;
                        } else {

                            if (count($invoices) === 0){

                                $alertMsg = 'Please select invoice generated receipts';
                            }else {
                                $alertMsg = 'Please select same client';
                            }
                        }
                    } else {
                        $alertMsg = 'You did not select any client';
                    }

                    if ($isPayable == 1){
                        return redirect(ClientReceipt::getUrl(['selectedClient' => implode(',',$invoices)]));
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
