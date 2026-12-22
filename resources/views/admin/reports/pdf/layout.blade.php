<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5px;
            color: #1f2937;
            line-height: 1.4;
        }
        .kop-surat {
            border-bottom: 3px double #192a3d;
            padding-bottom: 10px;
            margin-bottom: 14px;
            width: 100%;
        }
        .kop-surat td {
            vertical-align: middle;
        }
        .kop-title {
            font-size: 13px;
            font-weight: bold;
            color: #192a3d;
            text-transform: uppercase;
        }
        .kop-sub {
            font-size: 15px;
            font-weight: bold;
            color: #313187;
            text-transform: uppercase;
        }
        .kop-addr {
            font-size: 9.5px;
            color: #4b5563;
        }
        .report-heading {
            text-align: center;
            margin-bottom: 14px;
            page-break-after: avoid;
        }
        .report-heading h2 {
            font-size: 13px;
            margin: 0 0 4px 0;
            text-transform: uppercase;
            color: #111827;
        }
        .report-heading p {
            margin: 0;
            font-size: 10px;
            color: #374151;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        table.data-table thead {
            display: table-header-group;
        }
        table.data-table tr {
            page-break-inside: avoid;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
            font-size: 9.5px;
            text-align: left;
            vertical-align: top;
        }
        table.data-table th {
            background-color: #192a3d;
            color: #ffffff;
            font-weight: bold;
            font-size: 9.5px;
        }
        table.data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            background: #e2e8f0;
            color: #1e293b;
        }
        .signature-box {
            margin-top: 20px;
            width: 100%;
            page-break-inside: avoid;
        }
        .signature-box td {
            border: none;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <table class="kop-surat">
        <tr>
            <td style="width: 72px; text-align: center;">
                <img src="{{ public_path('assets/images/logo-bapenda.png') }}" alt="Logo" style="height: 54px;">
            </td>
            <td style="text-align: center;">
                <div class="kop-title">Pemerintah Provinsi Kalimantan Selatan</div>
                <div class="kop-sub">Badan Pendapatan Daerah (Bapenda)</div>
                <div class="kop-addr">Jl. Raya Dharma Praja, Kawasan Perkantoran Pemprov Kalsel – Trikora, Banjarbaru 70700 | Telp. (0511) 5910591</div>
            </td>
        </tr>
    </table>

    <div class="report-heading">
        <h2>@yield('report-title')</h2>
        <p>Periode: {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }} s.d. {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }} | Dicetak: {{ now()->format('d/m/Y H:i') }} WITA</p>
    </div>

    @yield('content')

    <div style="page-break-inside: avoid;">
        <table class="signature-box">
            <tr>
                <td style="width: 65%;"></td>
                <td style="width: 35%; text-align: center;">
                    Banjarbaru, {{ now()->translatedFormat('d F Y') }}<br>
                    Dicetak oleh ({{ auth()->user()->name ?? 'Sistem' }})<br><br><br>
                    <strong><u>Bidang IPSIPD Bapenda Kalsel</u></strong>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
