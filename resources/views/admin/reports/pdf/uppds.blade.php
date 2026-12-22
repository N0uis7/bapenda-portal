@extends('admin.reports.pdf.layout')
@section('title', 'Laporan Direktori UPPD')
@section('report-title', 'Laporan Data Direktori Unit Pelayanan (UPPD / Samsat) Se-Kalimantan Selatan')

@section('content')
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th>Kode</th>
                <th>Nama Unit UPPD</th>
                <th>Wilayah Kerja</th>
                <th>Alamat</th>
                <th>Kontak</th>
                <th>Layanan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td style="white-space: nowrap; font-weight: bold; color: #192a3d;">{{ $item->code }}</td>
                    <td><strong>{{ $item->name }}</strong></td>
                    <td>{{ $item->regency }}</td>
                    <td>{{ $item->address }}</td>
                    <td>{{ $item->phone }}<br>{{ $item->email }}</td>
                    <td>{{ $item->services }}</td>
                    <td><span class="badge">{{ strtoupper($item->status) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align: center;">Tidak ada data UPPD.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
