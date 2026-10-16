<div style="font-family:Arial,sans-serif;color:#1f2937;max-width:680px;margin:0 auto;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden">
    <div style="padding:24px;background:#123b5d;color:#ffffff">
        <h1 style="margin:0;font-size:22px">Yeni teklif talebi</h1>
        <p style="margin:8px 0 0">Talep no: #{{ $quote->id }}</p>
    </div>

    <div style="padding:24px">
        <table role="presentation" style="width:100%;border-collapse:collapse;font-size:14px">
            <tr><td style="padding:9px 12px;background:#f8fafc;width:35%;font-weight:700">Ad soyad</td><td style="padding:9px 12px">{{ $quote->full_name }}</td></tr>
            <tr><td style="padding:9px 12px;background:#f8fafc;font-weight:700">Firma</td><td style="padding:9px 12px">{{ $quote->company ?: 'Belirtilmedi' }}</td></tr>
            <tr><td style="padding:9px 12px;background:#f8fafc;font-weight:700">Telefon</td><td style="padding:9px 12px">{{ $quote->phone }}</td></tr>
            <tr><td style="padding:9px 12px;background:#f8fafc;font-weight:700">E-posta</td><td style="padding:9px 12px"><a href="mailto:{{ $quote->email }}" style="color:#0f5c8e">{{ $quote->email }}</a></td></tr>
            <tr><td style="padding:9px 12px;background:#f8fafc;font-weight:700">Konum</td><td style="padding:9px 12px">{{ collect([$quote->country, $quote->city])->filter()->join(' / ') ?: 'Belirtilmedi' }}</td></tr>
            <tr><td style="padding:9px 12px;background:#f8fafc;font-weight:700">Adet</td><td style="padding:9px 12px">{{ $quote->quantity ?: 'Belirtilmedi' }}</td></tr>
        </table>

        <h2 style="font-size:16px;margin:24px 0 8px">Talep mesajı</h2>
        <div style="padding:14px;background:#f8fafc;border-left:3px solid #123b5d;line-height:1.6">{!! nl2br(e($quote->message ?: 'Belirtilmedi')) !!}</div>
    </div>
</div>
