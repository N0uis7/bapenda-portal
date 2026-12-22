@extends('layouts.admin')

@section('title', 'Direktori UPPD')
@section('page-title', 'Manajemen Direktori UPPD / Samsat')

@section('content')
    <div class="card-admin">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <form action="{{ route('admin.uppds.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari UPPD / Kab..." style="width: 220px;">
                <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
            </form>
            <a href="{{ route('admin.uppds.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Unit UPPD</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Unit UPPD</th>
                        <th>Kabupaten / Kota</th>
                        <th>Kontak</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($uppds as $uppd)
                        <tr>
                            <td><code>{{ $uppd->code }}</code></td>
                            <td>
                                <div class="fw-semibold">{{ $uppd->name }}</div>
                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($uppd->address, 55) }}</small>
                            </td>
                            <td>{{ $uppd->regency }}</td>
                            <td>{{ $uppd->phone ?: '-' }}</td>
                            <td>
                                <span class="badge {{ $uppd->status === 'aktif' ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                                    {{ strtoupper($uppd->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('admin.uppds.edit', $uppd) }}" class="btn btn-sm btn-admin-edit" aria-label="Edit {{ $uppd->name }}"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.uppds.destroy', $uppd) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus UPPD ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $uppd->name }}"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $uppds->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
