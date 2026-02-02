<div>
    <form class="form" >
        {{ $this->form }}

        <br>
        <div class=" py-4 py-2">
            <div class="filament-modal-actions flex flex-wrap items-center gap-4">

                @if($main_invoice->getFirstMediaUrl('mainInvoice'))
                    <x-filament::button >
                        <a href="{{ route('invoice-pdf', [$main_invoice->id]) }}" target="_blank">
                            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 class="filament-button-icon w-5 mr-1 -ml-1.5 rtl:ml-1 rtl:-mr-1.5"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: inherit">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 9 8 9"></polyline>
                            </svg>
                    Main Invoice
                        </a>
                    </x-filament::button>
                @endif

            </div>
        </div>
        <br>

        {{ $this->table }}

    </form>

</div>

