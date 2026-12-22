@extends('layouts.admin')

@section('title', $service->exists ? 'Edit Layanan' : 'Tambah Layanan')
@section('page-title', $service->exists ? 'Edit Layanan Publik' : 'Tambah Layanan Publik')

@section('content')
    <div class="card-admin p-4">
        <form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST">
            @csrf
            @if($service->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Nama Layanan <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $service->name) }}" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                    <select name="category" class="form-select" required>
                        <option value="samsat" {{ old('category', $service->category) === 'samsat' ? 'selected' : '' }}>Layanan Samsat</option>
                        <option value="pajak_daerah" {{ old('category', $service->category) === 'pajak_daerah' ? 'selected' : '' }}>Info Pajak Daerah</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Class Ikon Bootstrap <span class="text-danger">*</span></label>
                    <input type="text" name="icon" value="{{ old('icon', $service->icon ?: 'bi bi-grid-fill') }}" class="form-control" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label small fw-semibold">Deskripsi Singkat <span class="text-danger">*</span></label>
                    <textarea name="short_description" rows="3" class="form-control" required>{{ old('short_description', $service->short_description) }}</textarea>
                </div>
                <div class="col-md-12">
                    <label class="form-label small fw-semibold">Informasi Detail (Modal / Penjelasan Lanjutan)</label>
                    <textarea name="detail_content" rows="4" class="form-control">{{ old('detail_content', $service->detail_content) }}</textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Urutan Tampil <span class="text-danger">*</span></label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 1) }}" min="1" class="form-control" required>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold small" for="is_active">Tampilkan di Beranda</label>
                    </div>
                </div>
                <div class="col-12 pt-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </div>
        </form>
    </div>
@endsection
