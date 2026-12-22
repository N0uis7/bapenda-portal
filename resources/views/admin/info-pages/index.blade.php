@extends('layouts.admin')

@section('title', 'Kelola Data & PPID')
@section('page-title', $section === 'ppid' ? 'Kelola Halaman PPID Pelaksana' : ($section === 'data' ? 'Kelola Data & Regulasi' : 'Kelola Halaman Data & PPID'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="btn-group" role="group" aria-label="Filter bagian">
            <a href="{{ route('admin.info_pages.index') }}" class="btn btn-sm {{ $section === null ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
            <a href="{{ route('admin.info_pages.index', ['section' => 'data']) }}" class="btn btn-sm {{ $section === 'data' ? 'btn-primary' : 'btn-outline-secondary' }}">Data &amp; Regulasi</a>
            <a href="{{ route('admin.info_pages.index', ['section' => 'ppid']) }}" class="btn btn-sm {{ $section === 'ppid' ? 'btn-primary' : 'btn-outline-secondary' }}">PPID Pelaksana</a>
        </div>
        <a href="{{ route('admin.info_pages.create', ['section' => $section ?? 'data']) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Halaman
        </a>
    </div>

    <div class="card-admin overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th style="width: 70px;">Urutan</th>
                        <th style="width: 110px;">Bagian</th>
                        <th>Judul Halaman</th>
                        <th>Dokumen / Tautan</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pages as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->sort_order }}</td>
                            <td>
                                <span class="badge {{ $item->section === 'ppid' ? 'bg-info-subtle text-info-emphasis' : 'bg-primary-subtle text-primary' }} text-uppercase">
                                    {{ $item->section }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $item->title }}</div>
                                <div class="text-muted" style="font-size: 0.76rem;">/{{ $item->section }}/{{ $item->slug }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ count($item->documents ?? []) }} tautan</span>
                                <span class="badge bg-light text-dark border">{{ count($item->resolved_images) }} gambar</span>
                            </td>
                            <td>
                                <span class="badge {{ $item->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route($item->section === 'ppid' ? 'ppid.show' : 'data.show', $item->slug) }}" target="_blank" class="btn btn-outline-secondary btn-sm" title="Lihat Publik">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.info_pages.edit', $item) }}" class="btn btn-outline-primary btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.info_pages.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus halaman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data halaman informasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pages->hasPages())
            <div class="p-3 border-top">
                {{ $pages->links() }}
            </div>
        @endif
    </div>
@endsection
