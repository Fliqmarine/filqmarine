<table style="width: 100%;">
    <tfoot>
    <tr style="height: 50px">

    </tr>
    <tr>
        <td style="text-align: center; border-top: 1px dotted black; text-transform: uppercase; width: 40%; ">
            <strong>
                MASTER / CHIEF ENGINEER OF {{ $stock->vesselName->vessel_name ?? '-' }}
            </strong>
        </td>
        <td style="text-align: right; padding: 5px 20px">
{{--            <span style="background: #002a7a;color: #fff;padding: 6px;text-transform: uppercase;font-size: 13px;">Stamp</span>--}}
        </td>
    </tr>
    <tr style="height: 5px"></tr>
    @if($manifest && $manifest->created_by)
    <tr>
        <td style="text-align: center; padding: 5px 20px; text-transform: uppercase" colspan="2">
            @php
            $keyManager = \App\Models\User::find($manifest->created_by);
            @endphp
            ISSUED BY {{ optional($keyManager)->name }}, <a href="mailto:{{ optional($keyManager)->email }}">{{ optional($keyManager)->email }}</a>
        </td>
    </tr>
    @endif
    </tfoot>
</table>
