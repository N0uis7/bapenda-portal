@extends('layouts.admin')

@section('title', $news->exists ? 'Edit Berita' : 'Tambah Berita')
@section('page-title', $news->exists ? 'Edit Berita & Artikel' : 'Tambah Berita Baru')

@section('content')
    <div class="card-admin p-4">
        <form action="{{ $news->exists ? route('admin.news.update', $news) : route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($news->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Judul Berita <span class="text-danger">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $news->title) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $news->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label small fw-semibold">Ringkasan (Excerpt)</label>
                    <textarea name="excerpt" rows="2" class="form-control" placeholder="Ringkasan singkat artikel...">{{ old('excerpt', $news->excerpt) }}</textarea>
                </div>
                <div class="col-md-12">
                    <label class="form-label small fw-semibold">Isi Artikel Lengkap <span class="text-danger">*</span></label>
                    <textarea name="content" rows="8" class="form-control" required>{{ old('content', $news->content) }}</textarea>
                </div>
                <div class="col-md-4">
                    @include('admin.partials.image-upload-preview', [
                        'name' => 'thumbnail',
                        'label' => 'Thumbnail Gambar',
                        'required' => false,
                        'ratio' => '16 / 10',
                        'fit' => 'cover-center',
                        'maxWidth' => '300px',
                        'currentUrl' => $news->thumbnail ? $news->thumbnail_url : null,
                        'helper' => 'Ukuran otomatis disesuaikan ke rasio 16:10 (1200 x 750 px) secara proporsional. Maksimal 5 MB (JPG/PNG/WebP).',
                    ])
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Status Publikasi <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="published" {{ old('status', $news->status) === 'published' ? 'selected' : '' }}>Published (Tayang)</option>
                        <option value="draft" {{ old('status', $news->status) === 'draft' ? 'selected' : '' }}>Draft (Simpan Sementara)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Tanggal Terbit (Opsional)</label>
                    <input type="datetime-local" name="published_at" value="{{ old('published_at', $news->published_at?->format('Y-m-d\TH:i')) }}" class="form-control">
                </div>
                <div class="col-12 pt-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="{{ route('admin.news.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </div>
        </form>
    </div>
@endsection
