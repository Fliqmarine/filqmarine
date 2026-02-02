<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Changed</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4; font-family:Arial, sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f4; padding: 20px;">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
                <tr>
                    <td style="padding: 30px; text-align: center; background-color: #007BFF; color: #ffffff;">
                        <h1 style="margin: 0; font-size: 24px;">Password Changed Successfully</h1>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 30px; color: #333333;">
                        <p style="font-size: 16px; margin-bottom: 20px;">Hi {{ $name }},</p>
                        <p style="font-size: 16px; line-height: 1.5;">
                            This is a confirmation that the password for your account has just been reset.
                            New Password: <strong>{{ $password }}</strong>
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
