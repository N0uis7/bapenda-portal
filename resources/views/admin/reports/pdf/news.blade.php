@extends('admin.reports.pdf.layout')
@section('title', 'Laporan Publikasi Berita')
@section('report-title', 'Laporan Rekapitulasi Publikasi Berita & Konten')

@section('content')
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th>Judul Artikel</th>
                <th>Kategori</th>
                <th>Penulis / Operator</th>
                <th>Status</th>
                <th>Tanggal Terbit</th>
                <th>Dibaca</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->category?->name }}</td>
                    <td>{{ $item->author?->name ?? 'Admin Bapenda' }}</td>
                    <td><span class="badge">{{ strtoupper($item->status) }}</span></td>
                    <td>{{ $item->published_at?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>{{ $item->views_count }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align: center;">Tidak ada data berita pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="page-break-inside: avoid; margin-top: 10px;">
        <strong style="font-size: 10px; color: #111827;">Ringkasan Total Konten per Kategori:</strong>
        <table class="data-table" style="margin-top: 5px; width: 65%;">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Published</th>
                    <th>Draft</th>
                    <th>Total Konten</th>
                </tr>
            </thead>
            <tbody>
                @foreach($summaryByCategory as $row)
                    <tr>
                        <td>{{ $row['category'] }}</td>
                        <td>{{ $row['published'] }}</td>
                        <td>{{ $row['draft'] }}</td>
                        <td><strong>{{ $row['total'] }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background-color: #f1f5f9; font-weight: bold;">
                    <td>Total</td>
                    <td>{{ $summaryByCategory->sum('published') }}</td>
                    <td>{{ $summaryByCategory->sum('draft') }}</td>
                    <td>{{ $summaryByCategory->sum('total') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection
