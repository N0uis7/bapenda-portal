@extends('layouts.admin')

@section('title', $banner->exists ? 'Edit Banner' : 'Tambah Banner')
@section('page-title', $banner->exists ? 'Edit Banner Slider' : 'Tambah Banner Baru')

@section('content')
    <div class="card-admin p-4">
        <form action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($banner->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Judul Banner <span class="text-danger">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $banner->title) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Subjudul / Badge</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" class="form-control">
                </div>
                <div class="col-md-12">
                    <label class="form-label small fw-semibold">Deskripsi Singkat</label>
                    <textarea name="description" rows="2" class="form-control">{{ old('description', $banner->description) }}</textarea>
                </div>
                <div class="col-md-6">
                    @include('admin.partials.image-upload-preview', [
                        'name' => 'image',
                        'label' => 'Gambar Banner',
                        'required' => ! $banner->exists,
                        'ratio' => '16 / 7',
                        'fit' => 'cover-center',
                        'maxWidth' => '420px',
                        'currentUrl' => $banner->image ? $banner->image_url : null,
                        'helper' => 'Ukuran otomatis disesuaikan ke rasio 16:7 (1600 x 700 px) beresolusi tajam. Maksimal 5 MB (JPG/PNG/WebP).',
                    ])
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">URL Tautan (Opsional)</label>
                    <input type="text" name="link_url" value="{{ old('link_url', $banner->link_url) }}" class="form-control" placeholder="/berita atau https://...">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Urutan Tampil <span class="text-danger">*</span></label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order ?? 1) }}" min="1" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $banner->start_date?->format('Y-m-d')) }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Tanggal Berakhir</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $banner->end_date?->format('Y-m-d')) }}" class="form-control">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $banner->is_active ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold small" for="is_active">Status Aktif</label>
                    </div>
                </div>
                <div class="col-12 pt-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="{{ route('admin.banners.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </div>
        </form>
    </div>
@endsection
