<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CraveBooks Inquiry Reply</title>
</head>
<body style="margin:0;padding:0;background-color:#f8fafc;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background-color:#0f172a;padding:24px 32px;">
                            <h1 style="margin:0;font-size:20px;color:#ffffff;letter-spacing:-0.01em;">CraveBooks</h1>
                            <p style="margin:4px 0 0;font-size:13px;color:#94a3b8;">Book Promotion &amp; Reader Discovery</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;">
                                Hi {{ $inquiry->name }},
                            </p>
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;">
                                Thank you for contacting CraveBooks. Here is our response to your message:
                            </p>
                            <div style="background-color:#f1f5f9;border-left:4px solid #4f46e5;padding:16px 20px;border-radius:0 8px 8px 0;margin:0 0 24px;">
                                <p style="margin:0;font-size:15px;line-height:1.6;color:#1e293b;white-space:pre-line;">{{ $inquiry->admin_reply }}</p>
                            </div>
                            <p style="margin:0 0 8px;font-size:12px;text-transform:uppercase;letter-spacing:0.06em;color:#64748b;font-weight:600;">
                                Your original message
                            </p>
                            <p style="margin:0 0 24px;font-size:14px;line-height:1.6;color:#475569;white-space:pre-line;">{{ $inquiry->message }}</p>
                            <p style="margin:0;font-size:14px;color:#475569;">
                                Warm regards,<br>
                                <strong>CraveBooks Team</strong>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
