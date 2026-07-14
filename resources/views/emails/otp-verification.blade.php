<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your VeriLens AI Verification Code</title>
</head>
<body style="margin:0; padding:0; background:#0d1117; font-family: 'Segoe UI', Arial, sans-serif; -webkit-font-smoothing: antialiased;">

    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#0d1117; padding: 48px 16px;">
        <tr>
            <td align="center">
                <table width="520" cellpadding="0" cellspacing="0" border="0"
                       style="background:#161b22; border-radius:16px; overflow:hidden; border: 1px solid rgba(255,255,255,0.07); max-width: 520px; width: 100%;">

                    {{-- Header --}}
                    <tr>
                        <td style="background: linear-gradient(135deg, #0d1117 0%, #161b22 100%); padding: 28px 32px; text-align: center; border-bottom: 1px solid rgba(0,194,255,0.15);">
                            <table cellpadding="0" cellspacing="0" border="0" style="margin: 0 auto;">
                                <tr>
                                    <td>
                                        <span style="color:#00c2ff; font-size:26px; font-weight:700; letter-spacing:1px;">Veri</span><span style="color:#ffffff; font-size:26px; font-weight:700; letter-spacing:1px;">Lens</span>
                                    </td>
                                </tr>
                            </table>
                            <p style="color: rgba(255,255,255,0.4); font-size: 12px; margin: 8px 0 0; letter-spacing: 2px; text-transform: uppercase;">Email Verification</p>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding: 36px 40px 28px;">

                            <p style="font-size:15px; color:#c9d1d9; margin: 0 0 6px;">Hi <strong style="color:#ffffff;">{{ $userName }}</strong>,</p>
                            <p style="font-size:14px; color:#8b949e; line-height:1.7; margin: 0 0 28px;">
                                Thanks for registering with VeriLens AI! Use the verification code below to confirm your email address and activate your account.
                            </p>

                            {{-- OTP block --}}
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="center">
                                        <div style="background: #0d1117; border: 1px solid rgba(0,194,255,0.25); border-radius: 12px; padding: 24px 20px; display: inline-block;">
                                            <p style="margin: 0 0 8px; font-size: 11px; color: #8b949e; text-transform: uppercase; letter-spacing: 2px;">Your Code</p>
                                            <div style="font-size: 40px; font-weight: 700; letter-spacing: 14px; color: #00c2ff; font-family: 'Courier New', monospace; padding-left: 14px;">{{ $otp }}</div>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            {{-- Expiry notice --}}
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top: 24px;">
                                <tr>
                                    <td style="background: rgba(234,179,8,0.07); border: 1px solid rgba(234,179,8,0.2); border-radius: 10px; padding: 12px 16px;">
                                        <p style="margin:0; font-size:13px; color:#eab308;">
                                            ⏰ &nbsp;This code expires in <strong>5 minutes</strong>. Do not share it with anyone.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            {{-- Steps --}}
                            <p style="font-size:13px; color:#8b949e; margin: 24px 0 8px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">How to verify</p>
                            <table cellpadding="0" cellspacing="0" border="0" style="width:100%;">
                                <tr>
                                    <td style="padding: 5px 0;">
                                        <span style="display:inline-block; width:22px; height:22px; border-radius:50%; background:rgba(0,194,255,0.15); color:#00c2ff; font-size:11px; font-weight:700; text-align:center; line-height:22px; margin-right:10px;">1</span>
                                        <span style="color:#c9d1d9; font-size:13px;">Go back to the VeriLens AI verification page</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 5px 0;">
                                        <span style="display:inline-block; width:22px; height:22px; border-radius:50%; background:rgba(0,194,255,0.15); color:#00c2ff; font-size:11px; font-weight:700; text-align:center; line-height:22px; margin-right:10px;">2</span>
                                        <span style="color:#c9d1d9; font-size:13px;">Enter the 6-digit code above</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 5px 0;">
                                        <span style="display:inline-block; width:22px; height:22px; border-radius:50%; background:rgba(0,194,255,0.15); color:#00c2ff; font-size:11px; font-weight:700; text-align:center; line-height:22px; margin-right:10px;">3</span>
                                        <span style="color:#c9d1d9; font-size:13px;">Your account will be instantly activated</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background:#0d1117; padding: 18px 40px; border-top: 1px solid rgba(255,255,255,0.06); text-align:center;">
                            <p style="margin: 0 0 6px; font-size:12px; color:#6e7681;">If you didn't create a VeriLens AI account, please ignore this email.</p>
                            <p style="margin: 0; font-size:11px; color:rgba(110,118,129,0.6);">&copy; {{ date('Y') }} VeriLens AI. All rights reserved.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
