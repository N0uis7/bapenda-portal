@extends('layouts.admin')

@section('title', 'Kelola Berita Video')
@section('page-title', 'Manajemen Berita Video')

@section('content')
    <div class="card-admin">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <form action="{{ route('admin.video-news.index') }}" method="GET" class="d-flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari judul video..." style="width: 220px;">
                <select name="status" class="form-select form-select-sm" style="width: 150px;">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
                <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
                @if(request()->filled('q') || request()->filled('status'))
                    <a href="{{ route('admin.video-news.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('admin.video-news.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Tambah Berita Video
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th style="width: 100px;">Thumbnail</th>
                        <th>Judul Video</th>
                        <th>Tautan YouTube</th>
                        <th>Status</th>
                        <th>Tanggal Terbit</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($videos as $item)
                        <tr>
                            <td>
                                <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" class="rounded" style="width: 80px; aspect-ratio: 16 / 9; object-fit: cover;">
                            </td>
                            <td>
                                <div class="fw-semibold">{{ \Illuminate\Support\Str::limit($item->title, 60) }}</div>
                                @if($item->description)
                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit($item->description, 70) }}</small>
                                @endif
                            </td>
                            <td>
                                <a href="{{ $item->video_url }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                                    <i class="bi bi-youtube text-danger me-1"></i>{{ \Illuminate\Support\Str::limit($item->video_url, 38) }}
                                </a>
                            </td>
                            <td>
                                <span class="badge {{ $item->is_published ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                                    {{ $item->is_published ? 'TERBIT' : 'DRAF' }}
                                </span>
                            </td>
                            <td>{{ $item->published_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="text-end text-nowrap">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('admin.video-news.edit', $item) }}" class="btn btn-sm btn-admin-edit" aria-label="Edit {{ $item->title }}">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.video-news.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus berita video ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $item->title }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data berita video.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $videos->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
