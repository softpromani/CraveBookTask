<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to CraveBooks</title>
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
                            <p style="margin:0 0 16px;font-size:16px;font-weight:600;color:#0f172a;">
                                Welcome aboard, {{ $author->name }}!
                            </p>
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;color:#334155;">
                                Your CraveBooks Author account (<strong>{{ $author->email }}</strong>) has been created successfully.
                            </p>
                            <div style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:18px 20px;margin:0 0 24px;">
                                <p style="margin:0 0 8px;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#4f46e5;">
                                    What you can do next
                                </p>
                                <ul style="margin:0;padding-left:18px;font-size:14px;line-height:1.7;color:#334155;">
                                    <li>Publish your books with cover artwork and pricing</li>
                                    <li>Choose from 4 promotion plans to reach eager readers</li>
                                    <li>Track your scheduled and confirmed promotion campaigns</li>
                                </ul>
                            </div>
                            <p style="margin:0 0 24px;">
                                <a href="{{ rtrim((string) config('app.url'), '/') }}/author/books" style="display:inline-block;background-color:#0f172a;color:#ffffff;text-decoration:none;font-size:14px;font-weight:600;padding:12px 22px;border-radius:8px;">
                                    Open Author Dashboard
                                </a>
                            </p>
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
