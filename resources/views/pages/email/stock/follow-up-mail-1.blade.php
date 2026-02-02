<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delivery Notification</title>
</head>
<body style="font-family: Arial, sans-serif; font-size: 14px; color: #333333; margin: 0; padding: 0; background-color: #f4f4f4;">

<table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f4f4f4; padding: 10px;">
    <tr>
        <td>
            <table cellpadding="0" cellspacing="0" border="0" width="96%" style="margin: 0 auto; background-color: #ffffff; border: 1px solid #dddddd; padding: 20px; border-radius: 6px;">
                <tr>
                    <td>

                        <!-- Content -->
                        <div style="margin-bottom: 25px; line-height: 1.6; color: #333333; font-size: 14px;">
                            {!! $content !!}
                        </div>

                        <!-- Footer Note -->
{{--                        <p style="color: #999999; font-size: 13px; font-style: italic; margin: 30px 0 10px;">--}}
{{--                            Please do not reply to this email, as your response will not be seen.--}}
{{--                        </p>--}}

                        <!-- Signature -->
                        <p style="margin-top: 10px; font-size: 14px; line-height: 1.6;">
                            With kind regards,<br><br>
                            <strong>{{ auth()->user()->name ?? '-' }}</strong><br>
                            <a href="mailto:{{ auth()->user()->email }}" style="color: #1a73e8; text-decoration: none;">
                                {{ auth()->user()->email ?? '-' }}
                            </a><br>
                            <strong>FLIQ MARINE PTE LTD</strong><br>
                            <strong>1 C'WEALTH LN, #06-17, Singapore-149544</strong><br>
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

</body>
</html>
