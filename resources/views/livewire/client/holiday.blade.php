<div  style="height: 100vh;overflow:auto;">

    </style>
    <button wire:click="$emit('closeSlideover')" tabindex="-1" type="button" class="absolute top-2 right-2 rtl:right-auto rtl:left-2">
        <svg title="__('filament-support::components/modal.actions.close.label')" x-on:click="isOpen = false" tabindex="-1" class="filament-modal-close-button h-4 w-4 cursor-pointer text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
        </svg>
        <span class="sr-only">
                            Close
                        </span>
    </button>


    <div class="filament-modal-header px-4 py-2 bg-gray-300">
        <h2 class="filament-modal-heading text-xl font-bold tracking-tight">
            Public / National Holidays
        </h2>
    </div>

    <div style="padding: 3%">

        <table style="width: 100%;">
            <?php
            $startDate = \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d');
            $holidays = \App\Models\Holiday::where('visible_from','>=',$startDate)->where('visible_to','<=',$endDate)->get();
            ?>
            @forelse($holidays as $holiday)
            @if(in_array('All',$holiday->country))
            <tr>
                <td><b>All Countries : </b></td>
                <td>{{ $holiday->description.' ('.\Carbon\Carbon::parse($holiday->holiday_from)->format('d-m-Y') .' to '.\Carbon\Carbon::parse($holiday->holiday_to)->format('d-m-Y').')' }}</td>
            </tr>
                @else
                @foreach((array)$holiday->country as $country)

                        <tr>
                            <td><b>{{ $country.' : ' }}</b></td>
                            <td>{{ $holiday->description.'('.\Carbon\Carbon::parse($holiday->holiday_from)->format('d-m-Y') .' to '.\Carbon\Carbon::parse($holiday->holiday_to)->format('d-m-Y').')' }}</td>
                        </tr>
                @endforeach
                @endif
                @empty
            @endforelse
        </table>

    </div>
</div>
