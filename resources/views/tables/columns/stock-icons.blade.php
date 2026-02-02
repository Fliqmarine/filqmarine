<div style="display: flex; width: 120px">
    @php($stock = \App\Models\StockEntry::find($getState()))
    <?php
    $dg_value = \App\Models\StockEntryDetail::whereStockEntryId($stock->id)->whereDg('1')->first();
    $medicine_good = \App\Models\StockEntryDetail::whereStockEntryId($stock->id)->whereMedicine('1')->first();
    $height_check = \App\Models\StockEntryDetail::whereStockEntryId($stock->id)->max('height');
    $length_check = \App\Models\StockEntryDetail::whereStockEntryId($stock->id)->max('length');
    $width_check = \App\Models\StockEntryDetail::whereStockEntryId($stock->id)->max('width');
    ?>


    @if($medicine_good)

        <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/ico/first-aid.svg'))) }}"
             style="width: 20px; border-radius: 4px; margin-right: 5px">
    @endif
    @if($dg_value)
        <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/ico/danger.svg'))) }}" class="bg-danger"
             style="width: 20px; padding: 5px; border-radius: 4px; margin-right: 5px">
    @endif

    @if($stock->mode_of_arrival === \App\Enums\ModeArrival::Truck)
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
             class="feather feather-truck">
            <rect x="1" y="3" width="15" height="13"></rect>
            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
            <circle cx="5.5" cy="18.5" r="2.5"></circle>
            <circle cx="18.5" cy="18.5" r="2.5"></circle>
        </svg>
    @elseif($stock->mode_of_arrival === \App\Enums\ModeArrival::Sea)
        <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/ico/ship-trawler.svg'))) }}" style="width: 20px">
    @elseif($stock->mode_of_arrival === \App\Enums\ModeArrival::Air)
        <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/ico/plane.svg'))) }}" style="width: 14px">
    @elseif($stock->mode_of_arrival === \App\Enums\ModeArrival::Courier)
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
    @else
    @endif

    @if($stock->pickup_status == 'Yes')
        <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/ico/pick-up.png'))) }}"
             style="width: 20px; border-radius: 4px; margin-left: 5px">
    @endif
    @if($length_check > 200 or $width_check > 200)
        <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/ico/length-exceed.png'))) }}"
             style="width: 20px; border-radius: 4px; margin-left: 5px">
    @endif
    @if($height_check > 155)
        <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/ico/height-exceed.png'))) }}"
             style="width: 20px; border-radius: 4px; margin-left: 5px">
    @endif
</div>
