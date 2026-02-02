<tr>
    <td class="filament-tables-cell" colspan="3">
        <div class="px-4 py-3 filament-tables-text-column text-right font-bold">
            Total Packages
        </div>
    </td>
    <td class="filament-tables-cell">
        <div class="px-4 py-3 filament-tables-text-column"
             x-effect="selectedRecords && $nextTick(() => {
                total = 0
                 $('table input[type=\'checkbox\']:checked').each(function() {
                    total += Number($(this).closest('tr').find('.footer-total-pieces').text())
                });
                $refs.grandTotal.textContent = total;
             })"
        >
            <span x-ref="grandTotal"></span> Pcs
        </div>
    </td>
    <td class="filament-tables-cell" colspan="2">
        <div class="px-4 py-3 filament-tables-text-column text-right font-bold">
            Total Weight
        </div>
    </td>
    <td class="filament-tables-cell">
        <div class="px-4 py-3 filament-tables-text-column" x-effect="selectedRecords && $nextTick(() => {
                total = 0
                 $('table input[type=\'checkbox\']:checked').each(function() {
                    total += Number($(this).closest('tr').find('.footer-total-weight').text())
                });
                $refs.totalWeight.textContent = total;
             })">
            <span x-ref="totalWeight"></span> kg
        </div>
    </td>
    <td class="filament-tables-cell" colspan="1">
        <div class="px-4 py-3 filament-tables-text-column text-right font-bold">
            Total CBM
        </div>
    </td>
    <td class="filament-tables-cell">
        <div class="px-4 py-3 filament-tables-text-column" x-effect="selectedRecords && $nextTick(() => {
                total = 0
                 $('table input[type=\'checkbox\']:checked').each(function() {
                    total += Number($(this).closest('tr').find('.footer-total-cbm').text())
                });
                $refs.totalCBM.textContent = Number(total).toFixed(2);
             })">
            <span x-ref="totalCBM"></span>
        </div>
    </td>
    <td class="filament-tables-cell" colspan="3">
        <div class="px-4 py-3 filament-tables-text-column text-right font-bold">
            Total Value
        </div>
    </td>
    <td class="filament-tables-cell" colspan="2">
        <div class="px-4 py-3 filament-tables-text-column" x-effect="selectedRecords && $nextTick(() => {
                total = 0
                 $('table input[type=\'checkbox\']:checked').each(function() {
                    total += Number($(this).closest('tr').find('.footer-total-value').text())
                });
                num_parts = Number(total).toFixed(2);
                finalTotal = num_parts.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                $refs.totalValue.textContent = finalTotal;
             })">
            <span x-ref="totalValue"></span> USD
        </div>
    </td>

</tr>
