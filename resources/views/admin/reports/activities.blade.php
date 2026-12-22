@extends('layouts.admin')

@section('title', 'Laporan Log Aktivitas')
@section('page-title', 'Laporan Log Aktivitas Pengguna (Audit Trail)')

@section('content')
    <div class="card-admin p-3 mb-3 no-print">
        <form action="{{ route('admin.reports.activities') }}" method="GET" class="row g-2 align-items-end filter-form">
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Pengguna</label>
                <select name="user_id" class="form-select form-select-sm">
                    <option value="">Semua Pengguna</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Modul</label>
                <select name="module" class="form-select form-select-sm">
                    <option value="">Semua Modul</option>
                    @foreach($modules as $mod)
                        <option value="{{ $mod }}" {{ request('module') === $mod ? 'selected' : '' }}>{{ $mod }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Aksi</label>
                <select name="action" class="form-select form-select-sm">
                    <option value="">Semua Aksi</option>
                    <option value="create" {{ request('action') === 'create' ? 'selected' : '' }}>Create</option>
                    <option value="update" {{ request('action') === 'update' ? 'selected' : '' }}>Update</option>
                    <option value="delete" {{ request('action') === 'delete' ? 'selected' : '' }}>Delete</option>
                    <option value="response" {{ request('action') === 'response' ? 'selected' : '' }}>Response</option>
                    <option value="login" {{ request('action') === 'login' ? 'selected' : '' }}>Login</option>
                </select>
            </div>
            <div class="col-md-2 d-flex flex-wrap gap-1">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i> Tampilkan</button>
                <a href="{{ route('admin.reports.activities', array_merge(request()->query(), ['export_pdf' => 1])) }}" class="btn btn-sm btn-danger"><i class="bi bi-file-earmark-pdf me-1"></i> Export PDF</a>
                <button type="button" onclick="window.print()" class="btn btn-sm btn-dark"><i class="bi bi-printer me-1"></i> Cetak</button>
            </div>
        </form>
    </div>

    <div class="card-admin p-4">
        @include('admin.reports._print_header', ['title' => 'Laporan Log Aktivitas Pengguna (Audit Trail Admin & Operator)'])

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle small mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Waktu Kejadian</th>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Aksi</th>
                        <th>Modul</th>
                        <th>Deskripsi Aktivitas</th>
                        <th>Alamat IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $item->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td class="fw-semibold">{{ $item->user_name }}</td>
                            <td><span class="badge bg-light text-dark border">{{ strtoupper($item->user_role) }}</span></td>
                            <td><span class="badge bg-info-subtle text-dark text-uppercase">{{ $item->action }}</span></td>
                            <td>{{ $item->module }}</td>
                            <td>{{ $item->description }}</td>
                            <td><code>{{ $item->ip_address }}</code></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-3">Belum ada log aktivitas pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
