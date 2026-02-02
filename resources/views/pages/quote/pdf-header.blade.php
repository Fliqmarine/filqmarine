<!DOCTYPE html>
<style>

    p{
        font-size: 1em;
        color: #666666;
        line-height: 1.2em;
    }
</style>

<div style="border-bottom-color: #6366F1">
<table style="width: 100%; border-collapse: collapse;">
<tr>
    <td style="text-align: left;font-size: 1.6rem;font-family: 'Nunito', sans-serif;color: #002a7a;">
        Quote request<br>
        <small style="font-size: 1rem">{{ $quoteRequest->quote_ref }}</small>
    </td>
    <td style="text-align: right;font-size: 1.6rem;font-family: 'Nunito', sans-serif;color: #002a7a;">
        <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/logo.png'))) }}">
    </td>
</tr>
</table>

</div>

