@extends('admin.reports.pdf.layout')
@section('title', 'Laporan Pengaduan Publik')
@section('report-title', 'Laporan Rekapitulasi Pengaduan & Permohonan Informasi Publik')

@section('content')
    <p style="margin: 0 0 8px 0;">
        <strong>Ringkasan:</strong> Total Tiket: {{ $summary['total'] }} | Baru: {{ $summary['baru'] }} | Diproses: {{ $summary['diproses'] }} | Selesai: {{ $summary['selesai'] }}
    </p>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th>No. Tiket</th>
                <th>Pelapor</th>
                <th>Kategori</th>
                <th>UPPD</th>
                <th>Perihal</th>
                <th>Status</th>
                <th>Waktu Masuk</th>
                <th>Waktu Respon</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $item->ticket_number }}</strong></td>
                    <td>{{ $item->reporter_name }}<br><small>{{ $item->reporter_phone }}</small></td>
                    <td>{{ $item->type_label }}</td>
                    <td>{{ $item->uppd?->name ?? 'Pusat' }}</td>
                    <td>{{ $item->subject }}</td>
                    <td><span class="badge">{{ $item->status }}</span></td>
                    <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $item->responded_at ? $item->responded_at->format('d/m/Y H:i') . ' (' . $item->response_duration . ')' : 'Belum' }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align: center;">Tidak ada data tiket pengaduan pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
