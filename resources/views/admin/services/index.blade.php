@extends('layouts.admin')

@section('title', 'Layanan & Info Pajak')
@section('page-title', 'Manajemen Layanan Samsat & Info Pajak Daerah')

@section('content')
    <div class="card-admin">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <span class="d-block">Daftar Layanan Samsat &amp; Info Pajak Daerah</span>
                <small class="text-muted fw-normal">Terhubung ke halaman publik <a href="{{ route('services.index') }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none">Direktori Layanan &amp; Info Pajak</a></small>
            </div>
            <a href="{{ route('admin.services.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Layanan</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Urutan</th>
                        <th>Ikon</th>
                        <th>Nama Layanan</th>
                        <th>Kategori Layanan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $svc)
                        <tr>
                            <td><span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $svc->sort_order }}</span></td>
                            <td><i class="{{ $svc->icon }} fs-5" style="color: #1e3a5f;"></i></td>
                            <td>
                                <div class="fw-semibold">{{ $svc->name }}</div>
                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($svc->short_description, 65) }}</small>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $svc->category === 'samsat' ? 'Layanan Samsat' : 'Pajak Daerah' }}</span></td>
                            <td><span class="badge {{ $svc->is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">{{ $svc->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('admin.services.edit', $svc) }}" class="btn btn-sm btn-admin-edit" title="Edit layanan" aria-label="Edit layanan {{ $svc->name }}"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.services.destroy', $svc) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus layanan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus layanan" aria-label="Hapus layanan {{ $svc->name }}"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $services->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
