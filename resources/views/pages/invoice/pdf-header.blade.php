<!DOCTYPE html>
<style>

    p{
        font-size: 1em;
        color: #666666;
        line-height: 1.2em;
    }
</style>

<div style="border-bottom-color: #6366F1">
<table style="width: 100%; border-collapse: collapse;margin-top: 35px">
<tr>
    <td style="text-align: left;font-size: 1.6rem;font-family: 'Nunito', sans-serif;color: #002a7a;">
        {{ ($main_invoice->status == 'Draft') ? 'Draft ' : '' }}Invoice
    </td>
    <td style="text-align: right;font-size: 1.6rem;font-family: 'Nunito', sans-serif;color: #002a7a;">
        @if($main_invoice->is_tts)
        <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/tts.png'))) }}" style="max-width: 200px;margin-top: 25px">
        @else
        <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/fliq_logo.jpeg'))) }}" style="max-width: 200px;margin-top: 25px">
        @endif
    </td>
</tr>
</table>

</div>

