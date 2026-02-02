<div style="display: flex; width: 120px">
    @php($stock = $getRecord())
    <?php
    $dg_value = \App\Models\StockEntryDetail::whereStockEntryId($stock->stock_id)->whereDg('1')->first();
    $medicine_good = \App\Models\StockEntryDetail::whereStockEntryId($stock->stock_id)->whereMedicine('1')->first();
    $height_check = \App\Models\StockEntryDetail::whereStockEntryId($stock->stock_id)->get()->max('height');
    $length_check = \App\Models\StockEntryDetail::whereStockEntryId($stock->stock_id)->get()->max('length');
    $width_check = \App\Models\StockEntryDetail::whereStockEntryId($stock->stock_id)->get()->max('width');
    ?>


    @if($medicine_good)

        <img src="{{ asset('images/ico/first-aid.svg') }}"
             style="width: 20px; border-radius: 4px; margin-right: 5px">
    @endif
    @if($dg_value)
        <img src="{{ asset('images/ico/danger.svg') }}" class="bg-danger"
             style="width: 20px; padding: 5px; border-radius: 4px; margin-right: 5px">
    @endif

    @if($stock->stock and $stock->stock->pickup_status == 'Yes')
        <img src="{{ asset('images/ico/pick-up.png') }}"
             style="width: 20px; border-radius: 4px; margin-left: 5px">
    @endif
    @if($length_check > 200 or $width_check > 200)
        <img src="{{ asset('images/ico/length-exceed.png') }}"
             style="width: 20px; border-radius: 4px; margin-left: 5px">
    @endif
    @if($height_check > 155)
        <img src="{{ asset('images/ico/height-exceed.png') }}"
             style="width: 20px; border-radius: 4px; margin-left: 5px">
    @endif
</div>
