@extends('admin.reports.pdf.layout')
@section('title', 'Laporan Inventarisasi Banner')
@section('report-title', 'Laporan Inventarisasi Banner & Media Kampanye Pajak')

@section('content')
    <p style="margin: 0 0 8px 0;">
        <strong>Ringkasan:</strong> Total Banner: {{ $summary['total'] }} | Aktif: {{ $summary['aktif'] }} | Non-Aktif: {{ $summary['nonaktif'] }}
    </p>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th>Urutan</th>
                <th>Judul Banner Kampanye</th>
                <th>Subjudul / Pesan Utama</th>
                <th>Periode Penayangan</th>
                <th>Status</th>
                <th>Pengunggah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->sort_order }}</td>
                    <td><strong>{{ $item->title }}</strong></td>
                    <td>{{ $item->subtitle ?: '-' }}</td>
                    <td>{{ $item->start_date?->format('d/m/Y') ?? '∞' }} s.d. {{ $item->end_date?->format('d/m/Y') ?? '∞' }}</td>
                    <td><span class="badge">{{ $item->is_active ? 'AKTIF' : 'NON-AKTIF' }}</span></td>
                    <td>{{ $item->creator?->name ?? 'Sistem' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align: center;">Tidak ada data banner pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
