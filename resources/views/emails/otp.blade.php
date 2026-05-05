<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Password Reset OTP</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f3f4f6; margin:0; padding:30px;">
    <table align="center" width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.06);">
        <tr>
            <td style="background: linear-gradient(135deg, #7c3aed, #ec4899); padding:30px; text-align:center; color:#ffffff;">
                <h1 style="margin:0; font-size:24px;">GroceryCompare</h1>
                <p style="margin:6px 0 0 0; opacity:0.9;">Password Reset Request</p>
            </td>
        </tr>
        <tr>
            <td style="padding:30px; color:#111827;">
                <p style="font-size:16px; margin:0 0 12px 0;">Hello {{ $userName }},</p>
                <p style="font-size:14px; line-height:1.6; color:#374151;">
                    We received a request to reset the password for your GroceryCompare account.
                    Please use the OTP code below to proceed. This code will expire in <strong>10 minutes</strong>.
                </p>
                <div style="text-align:center; margin:30px 0;">
                    <div style="display:inline-block; background:#f3f4f6; border:2px dashed #7c3aed; border-radius:12px; padding:18px 36px;">
                        <span style="font-size:32px; font-weight:bold; letter-spacing:8px; color:#7c3aed;">{{ $otp }}</span>
                    </div>
                </div>
                <p style="font-size:13px; color:#6b7280;">
                    If you did not request a password reset, you can safely ignore this email.
                </p>
            </td>
        </tr>
        <tr>
            <td style="background:#f9fafb; padding:18px; text-align:center; font-size:12px; color:#6b7280;">
                © {{ date('Y') }} GroceryCompare. All rights reserved.
            </td>
        </tr>
    </table>
</body>
</html>
