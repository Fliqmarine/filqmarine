<div>
    <table style="width: 100%;">
        <tfoot>
        <tr>
            <td style="text-align: left; text-transform: uppercase; width: 40%; ">
                <strong>
                    INVOICE CONDITIONS
                </strong>
            </td>
        </tr>
        <tr>

            <td style="font-size: 1em;color: #666666;line-height: 1.2em;">
                <ul>
                    <li> Any dispute against the invoice must be notified within 7 working days after invoice submission.  After such time this invoice is considered payable as issued.
                        Interest rate of 5% per month will be charged on overdue invoice.</li>
                    <li>For remittance by T/T, all bank charges must be solely borne by the remitter</li>
                </ul>
            </td>
        </tr>
        <tr>

            <td style="font-size: 1em;color: #666666;line-height: 1.2em;" align="center">
                <strong>
                    This is a computer-generated document and does not require a signature
                </strong>
            </td>
        </tr>
        @if($main_invoice && $main_invoice->created_by)
            <tr>
                <td style="text-align: center; padding: 5px 20px; text-transform: uppercase" colspan="2">
                    @php
                        $keyManager = \App\Models\User::find($main_invoice->created_by);
                    @endphp
                    ISSUED BY  {{ optional($keyManager)->name }}
                </td>
            </tr>
        @endif
        </tfoot>
    </table>
</div>
