<table>
    <tr>
        <td colspan="2">

            @if(config('app.env') == 'local')
                <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/logo.png'))) }}"><br><br>
            @else
                <img src="{{ 'data:image/png;base64,'.base64_encode(file_get_contents(public_path('images/logo.png'))) }}"><br><br>
            @endif
        </td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
</table>
<table>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td><b>Generate Date :</b> </td>
        <td>
            {!! \Carbon\Carbon::now()->format('d-m-Y') !!}
        </td>
    </tr>
</table>
<table>
    <thead>
    <tr>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            PAYMENT DATE
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            VENDOR NAME
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            CURRENCY
        </th>
        <th style="text-align: center; background-color: #8EA9DB; font-weight: bold; border-collapse: collapse; border: 1px solid black;">
            TOTAL AMOUNT
        </th>
    </tr>
    </thead>

    <tbody>
    @php
        $amount = 0;

    @endphp
    @foreach($expenses as $expense)

        @php
            $amount += $expense->amount;

        @endphp

        <tr>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ $expense->expense_date ? \Carbon\Carbon::parse($expense->expense_date)->format('d-m-Y') : '' }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($expense->vendor)->name }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($expense->currency)->code }}</td>
            <td style="text-align: left; border-collapse: collapse; border: 1px solid black;">{{ optional($expense)->amount }}</td>

        </tr>
    @endforeach
    </tbody>

</table>
<table>
    <tr>
        <td></td>
        <td></td>
        <td>TOTAL AMOUNT</td>
        <td>{{ $amount }}</td>
    </tr>
</table>
