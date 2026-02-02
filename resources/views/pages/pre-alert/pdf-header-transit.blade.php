<!DOCTYPE html>
<table style="width: 100%; border-collapse: collapse;">
    <thead>
    <tr style="background-color: #002a7a; color: white">
        <th style="text-align: left; padding: 5px 20px">
            FLIQ MARINE PTE LTD
        </th>
        <th style="text-align: right; padding: 5px 20px">
            DATE ISSUED : <small>{{ \Carbon\Carbon::parse($prealert->created_at)->format('d.m.Y H:i') }}</small>
        </th>
    </tr>
    <tr style="height: 20px">

    </tr>
    </thead>
</table>
