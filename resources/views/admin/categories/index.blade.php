@extends('layouts.admin')

@section('title', 'Kategori Berita')
@section('page-title', 'Kelola Kategori Berita')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card-admin p-4">
                <h6 class="fw-bold mb-3">Tambah Kategori Baru</h6>
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Misal: Pengumuman Resmi">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskripsi</label>
                        <textarea name="description" rows="3" class="form-control"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-lg me-1"></i> Simpan Kategori</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-admin">
                <div class="card-header">Daftar Kategori Berita</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Kategori</th>
                                <th>Slug</th>
                                <th>Jumlah Berita</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $cat)
                                <tr>
                                    <td class="fw-semibold">{{ $cat->name }}</td>
                                    <td><code>{{ $cat->slug }}</code></td>
                                    <td><span class="badge bg-info-subtle text-info">{{ $cat->news_count }} Artikel</span></td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-1">
                                            <button type="button" class="btn btn-sm btn-admin-edit" data-bs-toggle="modal" data-bs-target="#editCat{{ $cat->id }}" aria-label="Edit kategori {{ $cat->name }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus kategori {{ $cat->name }}"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="editCat{{ $cat->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form action="{{ route('admin.categories.update', $cat) }}" method="POST" class="modal-content">
                                            @csrf @method('PUT')
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold">Edit Kategori</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-semibold">Nama Kategori</label>
                                                    <input type="text" name="name" value="{{ $cat->name }}" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-semibold">Deskripsi</label>
                                                    <textarea name="description" rows="3" class="form-control">{{ $cat->description }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Perbarui</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">{{ $categories->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    </div>
@endsection
