<?php

namespace App\Filament\Resources;

use App\Enums\ModeArrival;
use App\Enums\PaymentStatus;
use App\Exports\SaleInvoiceExport;
use App\Filament\Resources\InvoiceResource\Pages;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Invoice;
use App\Models\InvoiceSplitUp;
use App\Models\MainInvoice;
use App\Models\ManifestVessel;
use App\Models\PreAlert;
use App\Models\SalePayment;
use App\Models\SubInvoice;
use App\Models\SubInvoiceDetail;
use App\Models\SubInvoiceVendor;
use App\Models\User;
use Carbon\Carbon;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Layout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use LynX39\LaraPdfMerger\Facades\PdfMerger;
use Maatwebsite\Excel\Facades\Excel;

class InvoiceResource extends Resource
{
    protected static ?string $model = MainInvoice::class;

    protected static ?string $slug = 'invoices';

//    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $navigationGroup = 'Finance';

    protected static ?string $navigationLabel = 'Sale Invoices';

    protected static ?int $navigationSort = 1;

    protected static ?string $label = 'Invoices';

    protected static bool $shouldRegisterNavigation = false;

    protected $listeners = ['invoiceRefresh' => '$refresh'];

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    protected function shouldPersistTableFiltersInSession(): bool
    {
        return true;
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if(Auth::user()->hasRole('Client')){
            $query->whereClientId(Helper::contactListId(auth()->id()));
        }

        return $query->where('invoice_type','!=','credit')->orderByDesc('id');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('temp_invoice_no'),

                Select::make('client_id')
                    ->relationship('client', 'name')
                    ->searchable(),

                TextInput::make('invoice_date'),

                TextInput::make('status'),

                Placeholder::make('created_at')
                    ->label('Created Date')
                    ->content(fn(?Invoice $record): string => $record?->created_at?->diffForHumans() ?? '-'),

                Placeholder::make('updated_at')
                    ->label('Last Modified Date')
                    ->content(fn(?Invoice $record): string => $record?->updated_at?->diffForHumans() ?? '-'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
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
//                    ->url(function (Invoice $record) {
//                    return route('final-invoice-pdf', [$record->id]);
//                }, true)
                ,

//                TextColumn::make('invoice_date'),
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
                TextColumn::make('paid_amount')->label('Received Amount')->formatStateUsing(function (MainInvoice $record){
                    $paidAmount = SalePayment::whereMainInvoiceId($record->id)->sum('amount');
                    return number_format($paidAmount,'2').' USD';
                }),
                TextColumn::make('total_cost')->formatStateUsing(function (MainInvoice $record){
                    $creditAmount = MainInvoice::whereMainInvoiceId($record->id)->sum('total_cost');
                    return number_format(($record->total_cost - $creditAmount) ,'2').' USD';
                })->action('emitVendorList'),
                TextColumn::make('total_price')->formatStateUsing(function (MainInvoice $record){
                    return number_format($record->total_price,'2').' USD';
                }),
                TextColumn::make('total_profit')->formatStateUsing(function (MainInvoice $record){
                    return number_format($record->total_profit,'2').' USD';
                }),
                TextColumn::make('special_commission')->label('Special Commission')->formatStateUsing(function (MainInvoice $record){
                    return number_format($record->special_commission,'2').' USD';
                }),
                TextColumn::make('final_profit')->formatStateUsing(function (MainInvoice $record){
                    $final_profit = $record->special_commission ? $record->total_profit - $record->special_commission : $record->total_profit;
                    return number_format($final_profit,'2').' USD';
                }),
                TextColumn::make('final_profit_percentage')->formatStateUsing(function (MainInvoice $record){
                    if($record->total_cost) {
                        $final_profit_percentage = $record->special_commission ? ((($record->total_price - $record->total_cost) - $record->special_commission) / $record->total_cost) * 100 : (($record->total_price - $record->total_cost) / $record->total_cost) * 100;
                        return number_format($final_profit_percentage, '2') . ' %';
                    }
                    return '0 %';
                }),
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
            ->actions([
                ActionGroup::make([
                Action::make('split_ups')->button()->label('Add Split up')
                    ->color('primary')->size('sm')
                    ->form(function (MainInvoice $record) {
                        return [
//                            Group::make()->schema([
//                                Select::make('main_invoice')
//                                    ->options(function (MainInvoice $record){
//                                        $vesselIds = SubInvoice::whereMainInvoiceId($record->id)->pluck('vessel_id')->toArray();
//                                        $vesselIds = collect($vesselIds)->flatten()->toArray();
//                                        return ContactVessel::whereIn('id',$vesselIds)->pluck('vessel_name','id')->toArray();
//                                    })
//                                    ->searchable()->reactive()
//                                    ->afterStateUpdated(fn ($state, callable $set) => $set('sub_invoice',  null))
//                                    ->columnSpan(1)->required()
//                            ])->columns(2),
                            Group::make()->schema([
                                Select::make('sub_invoice')->label('Sub Invoices (Manifest Numbers)')
                                    ->options(function (callable $get,MainInvoice $record) {
                                            $subInvIds = InvoiceSplitUp::whereMainInvoiceId($record->id)->pluck('sub_invoice')->toArray();
                                            $subInvArr = array_values(collect($subInvIds)->flatten(1)->unique()->toArray());
                                           return SubInvoice::whereMainInvoiceId($record->id)->whereNotIn('id', $subInvArr)->get()->pluck('shipment_no', 'id');

                                    })
                                    ->reactive()
                                    ->multiple()->required()
                                    ->columnSpan(2)
                            ])->columns(2)
                        ];
                    })->action(function (MainInvoice $record, array $data): void {

                        try {

                            DB::beginTransaction();

                            $existInvoice = InvoiceSplitUp::whereMainInvoiceId($record->id)->count();
                            $count = $existInvoice + 1;

                            $invoice_splitups = new InvoiceSplitUp();
                            $invoice_splitups->invoice_id = $record->invoice->id;
                            $invoice_splitups->main_invoice_id = $record->id;
                            $invoice_splitups->sub_invoice = $data['sub_invoice'];
                            $invoice_splitups->invoice_date = now();
                            $invoice_splitups->invoice_no = $record->invoice->temp_invoice_no.'-'.$count;
                            $invoice_splitups->amount = SubInvoice::whereIn('id', $data['sub_invoice'])->sum('invoice_amount');
                            $invoice_splitups->save();

                            $main_invoice = MainInvoice::find($record->id);
                            $data = [
                                'page_title' => 'Main Invoice ' . $invoice_splitups->invoice_no,
                                'main_invoice' => $main_invoice,
                                'sub_invoices' => $invoice_splitups->sub_invoice,
                                'invoice_splitup' => $invoice_splitups,
                            ];
                            $fileName = $main_invoice->invoice_no.'-'.time().'.pdf';
                            $path = public_path('uploads/main_invoice');


                            $pdf = App::make('snappy.pdf.wrapper');
                            $footer = view('pages.invoice.pdf-footer');
                            $header = view('pages.invoice.pdf-header');
                            $pdf->loadView('pages.split-invoice.main-invoice',$data)
                                ->setOption('margin-top', '20mm')
                                ->setOption('margin-bottom', '30mm')
                                ->setOption('minimum-font-size', 14)
                                ->setOption('orientation', 'portrait')
                                ->setOption('header-html', $header)
                                ->save($path . $fileName);

                            $invoice_splitups->addMedia($path . $fileName)->toMediaCollection('mainInvoice');

                            $invoice_splitup = InvoiceSplitUp::find($invoice_splitups->id);
                            $pdfMerger = PdfMerger::init();
                            $fileName = $invoice_splitup->invoice_no.'.pdf';

                            $main_invoice_doc = $invoice_splitup->getFirstMedia('mainInvoice');
                            if ($main_invoice_doc) {
                                $pdfMerger->addPDF($main_invoice_doc->getPath());
                            }

                            foreach ($invoice_splitup->sub_invoice as $value) {
                                $sub_invoice = SubInvoice::find($value);
                                $sub_invoice_doc = $sub_invoice->getFirstMedia('subInvoice');
                                if ($sub_invoice_doc) {
                                    $pdfMerger->addPDF($sub_invoice_doc->getPath());
                                }
                            }

                            $pdfMerger->merge();

                            $path = public_path('uploads/');
                            $pdfMerger->save($path.$fileName) ;

                            $invoice_splitups->addMedia($path.$fileName)->toMediaCollection('invoice');


                            DB::commit();

                            Notification::make()
                                ->title('Invoice Created Successfully')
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

                        if(auth()->user()->hasRole('Client')){
                            return false;
                        }
                            $sub_invoices = SubInvoice::whereMainInvoiceId($record->id)->get();
                            foreach ($sub_invoices as $sub_invoice) {
                                $invoice_splitups = InvoiceSplitUp::whereJsonContains('sub_invoice', (string) $sub_invoice->id)->first();
                                if (!$invoice_splitups) {
                                    return false;
                                }
                            }

                        return false;
                    }),
                Action::make('cancel_invoice')->icon('heroicon-o-x-circle')->label('Cancel Invoice')
                    ->color('danger')->size('lg')->recordTitle('Cancel Invoice')
                    ->requiresConfirmation()
                    ->visible(function (MainInvoice $record) {

                        if(auth()->user()->hasRole('Client')){
                            return false;
                        }
                        $sub_invoices = SubInvoice::whereMainInvoiceId($record->id)->get();
                        foreach ($sub_invoices as $sub_invoice) {
                            $invoice_splitups = InvoiceSplitUp::whereJsonContains('sub_invoice', (string) $sub_invoice->id)->first();
                            if (!$invoice_splitups) {
                                return false;
                            }
                        }

                        return false;
                    })
                    ->action(function (MainInvoice $record){
                        $invoiceTotalAmount = $record->invoice_amount;
                        $invoice = Invoice::find($record->invoice_id);
                        $invoiceAmount = $invoice->amount;
                        $mainInvoiceId = $record->id;
                        $invoiceFinalAmount = $invoiceAmount - $invoiceTotalAmount;
                        $supplierInvoices = SubInvoice::whereMainInvoiceId($record->id)->get();
                        foreach($supplierInvoices as $supplierInvoice){
                            foreach($supplierInvoice->vessel_id as $vessel){
                                ManifestVessel::whereTempInvoiceNo($record->invoice_no)
                                    ->whereManifestId($supplierInvoice->manifest_id)->whereVesselId($vessel)->update(['status' => 0]);
                                SubInvoiceVendor::whereSubInvoiceId($supplierInvoice->id)->delete();
                          }
                        }
                        MainInvoice::whereId($mainInvoiceId)->delete();
                        SubInvoice::whereMainInvoiceId($mainInvoiceId)->delete();
                        SubInvoiceDetail::whereMainInvoiceId($mainInvoiceId)->delete();
                        $invoice->update(['amount' => $invoiceFinalAmount]);

                        Notification::make()
                            ->title('Invoice reverted successfully')
                            ->success()
                            ->send();
                    }),
                Action::make('download')->icon('heroicon-o-arrow-down')->label('Download')->button()
                    ->url(function (MainInvoice $record) {
                        return route('invoice-pdf', [$record->id]);
                    }, true)
                    ->color('warning')->recordTitle('Download Invoice'),
                Action::make('edit_invoice')->icon('heroicon-o-pencil')->label('Edit')->button()
                    ->color('success')->size('md')->recordTitle('Edit Invoice')
                    ->action('emitEditInvoice')->visible(function (MainInvoice $record){
                        if($record->status == PaymentStatus::Draft){
                                return true;
                        }
                        return false;
                    }),
                Action::make('invoice')->icon('heroicon-o-eye')->label('View')->button()
                    ->color('primary')->size('md')->recordTitle('View Invoice')
                    ->action('emitInvoiceList'),
                Action::make('generate_invoice')->button()->label('Generate Invoice')
                    ->color('success')->size('md')->recordTitle('Generate Invoice')
                    ->action('emitGenerateInvoice')->visible(function (MainInvoice $record){
                        if($record->status == PaymentStatus::Draft){
                            return true;
                        }
                        return false;
                    }),
                Action::make('credit_note')->button()->label('Credit Note')
                    ->color('danger')->size('md')->recordTitle('Credit Note')
                    ->action('emitCreditNote'),
                Action::make('view_credit_note')->button()->label('View Credit Note')
                    ->color('danger')->size('md')->recordTitle('Credit Note')
                    ->action('emitViewCreditNote')->visible(function (MainInvoice $record){
                        $invoice = MainInvoice::whereNotNull('credit_invoice_no')->count();
                        if($invoice > 0){
                            return true;
                        }
                        return false;
                    }),
                Action::make('commission')->button()->label('Add Special Commission')
                    ->color('primary')->size('sm')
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

                Action::make('payment')->button()->icon('heroicon-o-currency-dollar')->label('Payments Received')
                    ->color('success')->size('sm')->recordTitle('Payment')
                    ->action('emitInvoicePayment')->visible(function (MainInvoice $record){
                        if($record->status == PaymentStatus::Draft){
                            return false;
                        }
                        return true;
                    }),
                    Action::make('pod')->label('Proof of delievery')->url(function (MainInvoice $record){
                        $invoice = Invoice::find($record->invoice_id);
                        if($invoice->getFirstMediaUrl('proof_of_delivery')){
                            return $invoice->getFirstMediaUrl('proof_of_delivery');
                        }
                    })->openUrlInNewTab()->color('danger')->visible(function (MainInvoice $record){
                        $invoice = Invoice::find($record->invoice_id);
                        if($invoice->getFirstMediaUrl('proof_of_delivery')){
                            return false;
                        }
                        return false;
                    }),
                    Action::make('client_po')->label('Client PO')->url(function (MainInvoice $record){
                        $invoice = Invoice::find($record->invoice_id);
                        if($invoice->getFirstMediaUrl('client_po')){
                            return $invoice->getFirstMediaUrl('client_po');
                        }
                    })->openUrlInNewTab()->visible(function (MainInvoice $record){
                        $invoice = Invoice::find($record->invoice_id);
                        if($invoice->getFirstMediaUrl('client_po')){
                            return false;
                        }
                        return false;
                    })->color('warning'),
                    Action::make('email_confirmation')->label('Email Confirmation Doc')->url(function (MainInvoice $record){
                        $invoice = Invoice::find($record->invoice_id);
                        if($invoice->getFirstMediaUrl('email_confirmation')){
                            return $invoice->getFirstMediaUrl('email_confirmation');
                        }
                    })->openUrlInNewTab()->visible(function (MainInvoice $record){
                        $invoice = Invoice::find($record->invoice_id);
                        if($invoice->getFirstMediaUrl('email_confirmation')){
                            return false;
                        }
                        return false;
                    })->color('success'),
                    ])->icon('heroicon-o-cog')->color('danger')
            ])
            ->filters([
//                Filter::make('from_date')
//                ->form([
//                    DatePicker::make('from')->label('Date From')->default(Carbon::now()->startOfMonth())->closeOnDateSelection(),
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
//                    DatePicker::make('to')->label('Date To')->default(Carbon::now()->endOfMonth())->closeOnDateSelection(),
//                ])
//                ->query(function (Builder $query, array $data): Builder {
//                    return $query
//                        ->when(
//                            $data['to'],
//                            fn (Builder $query, $date): Builder => $query->whereDate('invoice_date', '<=', $date),
//                        );
//                }),
//            SelectFilter::make('client_id')->label('Client')->relationship('clientList','name',function (Builder $query){
//                return $query->whereGroupId('2');
//            })->searchable()
//                ->visible(function (MainInvoice $record){
//                    if(Auth::user()->hasRole('Client')){
//                        return false;
//                    }
//                    return true;
//                }),
                SelectFilter::make('client_id')->options(function () {
                    return ContactList::whereIn('group_id', [1])->pluck('name','id')->toArray();
                })->label('Client')->searchable()
                    ->visible(function (MainInvoice $record){
                    if(Auth::user()->hasRole('Client')){
                        return false;
                    }
                    return true;
                }),
                SelectFilter::make('vessel')->label('')->form([
                    Select::make('vessel_id')->label('Vessel')->multiple()->options(function (callable $get) {
                        if(Auth::user()->hasRole('Client')){
                            $client_id = Helper::contactListId(auth()->id());
                            return ContactVessel::whereContactListId($client_id)->pluck('vessel_name','id')->toArray();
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

                SelectFilter::make('contact_list')->label('')->form([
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


                SelectFilter::make('status')->options(PaymentStatus::asSelectArray())->searchable(),

                SelectFilter::make('manifest')->label('')->form([
                    Select::make('manifest_id')->label('Manifest No')->options(function (callable $get) {
                        if(Auth::user()->hasRole('Client')) {
                            return PreAlert::whereClientId(Helper::contactListId(auth()->id()))->pluck('pre_alert_code', 'temp_inv_no')->toArray();
                        }
                        return PreAlert::all()->pluck('pre_alert_code', 'temp_inv_no')->toArray();
                    })->reactive()->searchable(),
                ])->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                        $data['manifest_id'],
                        fn (Builder $query): Builder => $query->where('invoice_no', $data['manifest_id']),
                    );
                })->columnSpan(1)->columns(1),


                SelectFilter::make('invoice_no')->options(function () {
                    return MainInvoice::groupBy('invoice_no')->pluck('invoice_no','invoice_no')->toArray();
                })->label('Invoice No')->searchable(),


                SelectFilter::make('mode_transport')->label('')->form([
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

            ],\Filament\Tables\Enums\FiltersLayout::AboveContent)
            ->groupedBulkActions([
                BulkAction::make('export')->action(function (Collection $records){
                    $invoiceIds = $records->pluck('id')->toArray();
                    return Excel::download(new SaleInvoiceExport($invoiceIds), 'sales-invoice-export.xlsx',);
                }),

                BulkAction::make('bulk_payment')->label('Bulk Payment')->action(function (Collection $records,Component $component)  {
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
                        $component->emit("openModal", "main-invoice.client-bulk-payment", ['selectedClient' => $client]);
//                        return ('emitBulkPayment');
                    } else {

                        Notification::make()
                            ->title($alertMsg)
                            ->danger()
                            ->send();
                    }
                })
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoices::route('/'),
//            'create' => Pages\CreateInvoice::route('/create'),
//            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }

//    protected static function getGlobalSearchEloquentQuery(): Builder
//    {
//        return parent::getGlobalSearchEloquentQuery()->with(['client']);
//    }
//
//    public static function getGloballySearchableAttributes(): array
//    {
//        return ['client.name'];
//    }
//
//    public static function getGlobalSearchResultDetails(Model $record): array
//    {
//        $details = [];
//
//        if ($record->client) {
//            $details['Client'] = $record->client->name;
//        }
//
//        return $details;
//    }
}





