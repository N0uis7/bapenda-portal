@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('page-title', 'Manajemen Berita & Artikel')

@section('content')
    <div class="card-admin">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <form action="{{ route('admin.news.index') }}" method="GET" class="d-flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari judul..." style="width: 220px;">
                <select name="status" class="form-select form-select-sm" style="min-width: 155px; width: auto;">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Terbit</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draf</option>
                </select>
                <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
            </form>
            <a href="{{ route('admin.news.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Tulis Berita Baru
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th style="width: 75px;">Thumb</th>
                        <th>Judul Artikel</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Status</th>
                        <th>Tanggal Terbit</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($newsList as $item)
                        <tr>
                            <td><img src="{{ $item->thumbnail_url }}" alt="" class="rounded" style="width: 60px; height: 44px; object-fit: cover;"></td>
                            <td>
                                <div class="fw-semibold">{{ $item->title }}</div>
                                <small class="text-muted"><i class="bi bi-eye me-1"></i>{{ $item->views_count }} kali dibaca</small>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $item->category->name }}</span></td>
                            <td>{{ $item->author?->name ?? 'Admin Bapenda' }}</td>
                            <td>
                                <span class="badge {{ $item->status === 'published' ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                                    {{ $item->status === 'published' ? 'TERBIT' : 'DRAF' }}
                                </span>
                            </td>
                            <td>{{ $item->published_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('news.show', $item->slug) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary" title="Lihat di Portal" aria-label="Lihat berita {{ $item->title }} di portal">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-sm btn-admin-edit" title="Edit berita" aria-label="Edit berita {{ $item->title }}">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.news.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus berita ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus berita" aria-label="Hapus berita {{ $item->title }}"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data berita.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $newsList->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
