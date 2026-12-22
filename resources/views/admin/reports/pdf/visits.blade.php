@extends('admin.reports.pdf.layout')
@section('title', 'Laporan Statistik Kunjungan & Hits')
@section('report-title', 'Laporan Statistik Kunjungan & Hits Halaman Publik')

@section('content')
    <table class="data-table" style="margin-bottom: 12px;">
        <thead>
            <tr>
                <th>Total Kunjungan Halaman</th>
                <th>Total Sesi Unik Harian</th>
                <th>Rata-rata Hits / Hari</th>
                <th>Halaman Terpopuler</th>
            </tr>
        </thead>
        <tbody>
            @php
                $topPathLabel = match($topPage?->url_path) {
                    '/' => 'Beranda (/)',
                    null => '-',
                    default => $topPage->url_path,
                };
            @endphp
            <tr>
                <td><strong>{{ number_format($totalHits, 0, ',', '.') }}</strong></td>
                <td><strong>{{ number_format($totalUniqueVisitors, 0, ',', '.') }}</strong></td>
                <td><strong>{{ number_format($avgHitsPerDay, 1, ',', '.') }}</strong></td>
                <td><strong>{{ $topPathLabel }}</strong> ({{ number_format($topPage?->total_hits ?? 0, 0, ',', '.') }} hits)</td>
            </tr>
        </tbody>
    </table>

    <strong style="font-size: 10.5px;">Rincian Statistik per Halaman:</strong>
    <table class="data-table" style="margin-top: 5px;">
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th>URL Halaman</th>
                <th>Judul Halaman</th>
                <th>Jumlah Hits</th>
                <th>Sesi Unik</th>
                <th>Porsi (%)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($perPageStats as $i => $row)
                @php
                    $pct = $totalHits > 0 ? round(($row->total_hits / $totalHits) * 100, 1) : 0;
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->url_path }}</td>
                    <td>{{ $row->page_title ?: '-' }}</td>
                    <td><strong>{{ number_format($row->total_hits, 0, ',', '.') }}</strong></td>
                    <td>{{ number_format($row->unique_visitors, 0, ',', '.') }}</td>
                    <td>{{ $pct }}%</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center;">Tidak ada data kunjungan pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <strong style="font-size: 10.5px;">Rekapitulasi Tren Kunjungan Harian:</strong>
    <table class="data-table" style="margin-top: 5px; width: 65%;">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jumlah Hits</th>
                <th>Sesi Unik</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dailyTrends as $day)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($day->visit_date)->format('d/m/Y') }}</td>
                    <td>{{ number_format($day->hits, 0, ',', '.') }}</td>
                    <td>{{ number_format($day->unique_visitors, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" style="text-align: center;">Tidak ada data harian.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
