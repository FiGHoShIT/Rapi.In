<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $subjectLine }}</title>
</head>
<body style="margin:0;padding:0;background-color:#F8FAFC;font-family:Inter,-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif;color:#0B3154;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#F8FAFC;padding:28px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:520px;background-color:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="background-color:#0B3154;padding:22px 28px;">
                            <div style="font-size:20px;font-weight:800;color:#FFFFFF;letter-spacing:-0.02em;">Rapi<span style="color:#60A5FA;">.in</span></div>
                            <div style="font-size:12px;color:#CBD5E1;margin-top:4px;">Layanan Kebersihan Rumah Ramah Lingkungan</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <h1 style="margin:0 0 10px;font-size:18px;font-weight:700;color:#0B3154;">{{ $heading }}</h1>
                            <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#475569;">
                                Gunakan kode verifikasi 6 digit di bawah ini untuk melanjutkan proses di akun Rapi.in Anda:
                            </p>

                            <div style="background-color:#F0F9FF;border:1px solid #BAE6FD;border-radius:12px;padding:18px;text-align:center;margin:0 0 20px;">
                                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#005EA3;margin-bottom:6px;">Kode Verifikasi (OTP)</div>
                                <div style="font-family:Consolas,'Courier New',monospace;font-size:32px;font-weight:800;letter-spacing:0.28em;color:#0B3154;">{{ $code }}</div>
                                <div style="font-size:12px;color:#475569;margin-top:8px;">Berlaku selama <strong>{{ $expiryMinutes }} menit</strong></div>
                            </div>

                            <div style="background-color:#FEF2F2;border:1px solid #FECACA;border-radius:10px;padding:12px 14px;font-size:12px;line-height:1.5;color:#991B1B;">
                                <strong>Peringatan Keamanan:</strong> Jangan pernah membagikan kode OTP ini kepada siapa pun, termasuk pihak yang mengaku dari Rapi.in. Jika Anda tidak merasa meminta kode ini, abaikan email ini.
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#F8FAFC;border-top:1px solid #E2E8F0;padding:16px 28px;font-size:11px;color:#64748B;text-align:center;">
                            Email ini dikirim otomatis oleh sistem keamanan <strong>Rapi.in</strong>. Mohon tidak membalas email ini.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
