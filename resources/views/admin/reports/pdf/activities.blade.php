@extends('admin.reports.pdf.layout')
@section('title', 'Laporan Log Aktivitas')
@section('report-title', 'Laporan Log Aktivitas Pengguna (Audit Trail Admin & Operator)')

@section('content')
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th>Waktu Kejadian</th>
                <th>Nama Pengguna</th>
                <th>Role</th>
                <th>Aksi</th>
                <th>Modul</th>
                <th>Deskripsi Aktivitas</th>
                <th>IP Address</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->created_at?->format('d/m/Y H:i:s') }}</td>
                    <td>{{ $item->user_name }}</td>
                    <td>{{ strtoupper($item->user_role) }}</td>
                    <td><span class="badge">{{ strtoupper($item->action) }}</span></td>
                    <td>{{ $item->module }}</td>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->ip_address }}</td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align: center;">Tidak ada log aktivitas pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
