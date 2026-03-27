<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="margin:0;padding:0;background-color:#f3f4f6;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;">
    <div style="max-width:560px;margin:40px auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.1);">
        <div style="background:#2563eb;padding:24px 32px;">
            <h1 style="margin:0;color:#fff;font-size:22px;font-weight:700;">inki<span style="font-size:14px;font-weight:400;opacity:.8;">.hu</span></h1>
        </div>
        <div style="padding:32px;">
            <h2 style="margin:0 0 16px;color:#111827;font-size:20px;">Meghívó az irodába</h2>
            <p style="color:#4b5563;font-size:15px;line-height:1.6;margin:0 0 8px;">
                <strong>{{ $inviterName }}</strong> meghívott a <strong>{{ $companyName }}</strong> irodájába az inki.hu partner rendszerben.
            </p>
            <p style="color:#4b5563;font-size:15px;line-height:1.6;margin:0 0 24px;">
                Kattints az alábbi gombra a meghívó elfogadásához:
            </p>
            <div style="text-align:center;margin:24px 0;">
                <a href="{{ config('app.frontend_url') }}/invite/{{ $invitation->token }}"
                   style="display:inline-block;background:#2563eb;color:#fff;padding:12px 32px;border-radius:8px;text-decoration:none;font-size:15px;font-weight:600;">
                    Meghívó elfogadása
                </a>
            </div>
            <p style="color:#9ca3af;font-size:13px;margin:24px 0 0;">
                A meghívó 7 napig érvényes. Ha nem te kaptad ezt az emailt, kérjük hagyd figyelmen kívül.
            </p>
        </div>
        <div style="background:#f9fafb;padding:16px 32px;text-align:center;">
            <p style="margin:0;color:#9ca3af;font-size:12px;">&copy; {{ date('Y') }} inki.hu — Minden jog fenntartva.</p>
        </div>
    </div>
</body>
</html>
