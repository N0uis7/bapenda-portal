<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Tiket {{ $complaint->ticket_number }}</title>
</head>
<body style="margin:0;padding:24px;background-color:#f1f5f9;font-family:'Segoe UI',Arial,sans-serif;color:#1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;">
        <tr>
            <td style="background:#192a3d;color:#ffffff;padding:20px 24px;">
                <div style="font-size:16px;font-weight:700;">Bapenda Provinsi Kalimantan Selatan</div>
                <div style="font-size:12px;opacity:0.85;margin-top:2px;">Konfirmasi Penerimaan Pengaduan / Permohonan Informasi</div>
            </td>
        </tr>
        <tr>
            <td style="padding:24px;">
                <p style="margin:0 0 12px;font-size:14px;">Yth. <strong>{{ $complaint->reporter_name }}</strong>,</p>
                <p style="margin:0 0 16px;font-size:14px;line-height:1.6;">
                    Terima kasih telah menghubungi Badan Pendapatan Daerah Provinsi Kalimantan Selatan. Laporan Anda telah kami terima dengan rincian sebagai berikut:
                </p>
                <table width="100%" cellpadding="8" cellspacing="0" style="border:1px solid #e2e8f0;border-radius:8px;font-size:13px;background:#f8fafc;margin-bottom:18px;">
                    <tr>
                        <td style="width:40%;color:#475569;border-bottom:1px solid #e2e8f0;">Nomor Tiket</td>
                        <td style="font-weight:700;color:#1e3a5f;font-size:15px;border-bottom:1px solid #e2e8f0;">{{ $complaint->ticket_number }}</td>
                    </tr>
                    <tr>
                        <td style="color:#475569;border-bottom:1px solid #e2e8f0;">Nama Pelapor &amp; Email</td>
                        <td style="border-bottom:1px solid #e2e8f0;">{{ $complaint->reporter_name }} ({{ $complaint->reporter_email }})</td>
                    </tr>
                    <tr>
                        <td style="color:#475569;border-bottom:1px solid #e2e8f0;">Jenis Layanan</td>
                        <td style="border-bottom:1px solid #e2e8f0;">{{ $complaint->type_label }}</td>
                    </tr>
                    <tr>
                        <td style="color:#475569;border-bottom:1px solid #e2e8f0;">Unit / UPPD Terkait</td>
                        <td style="border-bottom:1px solid #e2e8f0;">{{ $complaint->uppd?->name ?? 'Umum / Bapenda Provinsi Kalsel' }}</td>
                    </tr>
                    <tr>
                        <td style="color:#475569;border-bottom:1px solid #e2e8f0;">Subjek / Perihal</td>
                        <td style="border-bottom:1px solid #e2e8f0;">{{ $complaint->subject }}</td>
                    </tr>
                    <tr>
                        <td style="color:#475569;border-bottom:1px solid #e2e8f0;">Tanggal Laporan</td>
                        <td style="border-bottom:1px solid #e2e8f0;">{{ $complaint->created_at?->translatedFormat('d M Y, H:i') ?? now()->translatedFormat('d M Y, H:i') }} WITA</td>
                    </tr>
                    <tr>
                        <td style="color:#475569;">Status</td>
                        <td><strong style="color:#991b1b;">{{ $complaint->status }}</strong></td>
                    </tr>
                </table>
                <p style="margin:0 0 18px;text-align:center;">
                    <a href="{{ $trackingUrl }}" style="display:inline-block;background:#313187;color:#ffffff;text-decoration:none;padding:10px 20px;border-radius:6px;font-size:13px;font-weight:600;">
                        Cek Status Tiket
                    </a>
                </p>
                <p style="margin:0;font-size:12px;color:#475569;line-height:1.5;">
                    Simpan nomor tiket ini untuk memantau proses tindak lanjut. Email ini dikirim dalam <strong>Mode Simulasi (log)</strong>.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
