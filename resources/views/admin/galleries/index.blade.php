@extends('layouts.admin')

@section('title', 'Galeri Kegiatan')
@section('page-title', 'Manajemen Galeri Foto Kegiatan & Ucapan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('admin.galleries.index') }}" class="btn btn-sm {{ !request('category') ? 'btn-primary' : 'btn-outline-secondary bg-white' }}">Semua</a>
            <a href="{{ route('admin.galleries.index', ['category' => 'ucapan']) }}" class="btn btn-sm {{ request('category') === 'ucapan' ? 'btn-primary' : 'btn-outline-secondary bg-white' }}">Ucapan</a>
            <a href="{{ route('admin.galleries.index', ['category' => 'kegiatan']) }}" class="btn btn-sm {{ request('category') === 'kegiatan' ? 'btn-primary' : 'btn-outline-secondary bg-white' }}">Kegiatan</a>
            <a href="{{ route('admin.galleries.index', ['category' => 'infografis']) }}" class="btn btn-sm {{ request('category') === 'infografis' ? 'btn-primary' : 'btn-outline-secondary bg-white' }}">Infografis</a>
        </div>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Upload Foto Baru</a>
    </div>

    <div class="row g-3">
        @forelse($galleries as $item)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card-admin overflow-hidden h-100 d-flex flex-column">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" style="width: 100%; height: 190px; object-fit: cover;">
                    <div class="p-3 flex-grow-1 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-light text-dark border text-uppercase" style="font-size: 0.68rem;">{{ $item->category }}</span>
                            <span class="badge {{ $item->is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}" style="font-size: 0.68rem;">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </div>
                        <div class="fw-semibold small mb-1">{{ \Illuminate\Support\Str::limit($item->title, 50) }}</div>
                        <small class="text-muted mb-3">{{ $item->event_date?->format('d/m/Y') ?? '-' }}</small>
                        <div class="mt-auto d-flex gap-1">
                            <a href="{{ route('admin.galleries.edit', $item) }}" class="btn btn-sm btn-admin-edit flex-grow-1"><i class="bi bi-pencil me-1"></i>Edit</a>
                            <form action="{{ route('admin.galleries.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-info">Belum ada foto galeri.</div></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $galleries->links('pagination::bootstrap-5') }}</div>
@endsection
