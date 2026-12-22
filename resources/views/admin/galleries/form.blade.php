@extends('layouts.admin')

@section('title', $gallery->exists ? 'Edit Galeri' : 'Upload Galeri')
@section('page-title', $gallery->exists ? 'Edit Foto Galeri' : 'Upload Foto Galeri Baru')

@section('content')
    <div class="card-admin p-4">
        <form action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($gallery->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Judul / Keterangan Foto <span class="text-danger">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $gallery->title) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                    <select name="category" class="form-select" required>
                        <option value="kegiatan" {{ old('category', $gallery->category) === 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                        <option value="ucapan" {{ old('category', $gallery->category) === 'ucapan' ? 'selected' : '' }}>Ucapan</option>
                        <option value="infografis" {{ old('category', $gallery->category) === 'infografis' ? 'selected' : '' }}>Infografis</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description', $gallery->description) }}</textarea>
                </div>
                <div class="col-md-5">
                    @include('admin.partials.image-upload-preview', [
                        'name' => 'image',
                        'label' => 'File Foto',
                        'required' => ! $gallery->exists,
                        'ratio' => '4 / 5',
                        'fit' => 'cover-top',
                        'maxWidth' => '220px',
                        'currentUrl' => $gallery->image ? $gallery->image_url : null,
                        'helper' => 'Ukuran otomatis disesuaikan ke rasio 4:5 (800 x 1000 px) dengan pemotongan atas-tengah. Maksimal 5 MB (JPG/PNG/WebP).',
                    ])
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Tanggal Kegiatan</label>
                    <input type="date" name="event_date" value="{{ old('event_date', $gallery->event_date?->format('Y-m-d')) }}" class="form-control">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $gallery->is_active ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold small" for="is_active">Tampilkan di Beranda</label>
                    </div>
                </div>
                <div class="col-12 pt-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </div>
        </form>
    </div>
@endsection
