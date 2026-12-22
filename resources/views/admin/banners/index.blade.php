@extends('layouts.admin')

@section('title', 'Banner & Slider')
@section('page-title', 'Manajemen Banner & Slider Beranda')

@section('content')
    <div class="card-admin">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Daftar Banner Informasi Pajak & Promosi</span>
            <a href="{{ route('admin.banners.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Banner</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Urutan</th>
                        <th>Gambar</th>
                        <th>Judul & Subjudul</th>
                        <th>Periode Tayang</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($banners as $banner)
                        <tr>
                            <td><span class="badge bg-dark">{{ $banner->sort_order }}</span></td>
                            <td><img src="{{ $banner->image_url }}" alt="" class="rounded" style="width: 110px; height: 54px; object-fit: cover;"></td>
                            <td>
                                <div class="fw-semibold">{{ $banner->title }}</div>
                                <small class="text-muted">{{ $banner->subtitle }}</small>
                            </td>
                            <td>
                                {{ $banner->start_date?->format('d/m/Y') ?? '∞' }} s.d. {{ $banner->end_date?->format('d/m/Y') ?? '∞' }}
                                @if($banner->is_active && $banner->end_date)
                                    @php
                                        $daysLeft = (int) now()->startOfDay()->diffInDays($banner->end_date->copy()->startOfDay(), false);
                                    @endphp
                                    @if($daysLeft >= 0 && $daysLeft < 14)
                                        <div class="mt-1">
                                            <span class="badge bg-warning-subtle text-warning-emphasis">
                                                {{ $daysLeft === 0 ? 'Berakhir hari ini' : 'Berakhir ' . $daysLeft . ' hari lagi' }}
                                            </span>
                                        </div>
                                    @endif
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $banner->is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                                    {{ $banner->is_active ? 'AKTIF' : 'NONAKTIF' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ $banner->link_url ?: route('home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary" title="Lihat di Portal" aria-label="Lihat banner {{ $banner->title }} di portal">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-sm btn-admin-edit" title="Edit banner" aria-label="Edit banner {{ $banner->title }}">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus banner ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus banner" aria-label="Hapus banner {{ $banner->title }}"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data banner.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $banners->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
