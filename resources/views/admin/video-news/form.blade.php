@extends('layouts.admin')

@section('title', $video->exists ? 'Edit Berita Video' : 'Tambah Berita Video')
@section('page-title', $video->exists ? 'Edit Berita Video' : 'Tambah Berita Video Baru')

@section('content')
    <div class="card-admin p-4">
        <form action="{{ $video->exists ? route('admin.video-news.update', $video) : route('admin.video-news.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($video->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-7">
                    <label for="videoTitle" class="form-label small fw-semibold">Judul Video <span class="text-danger">*</span></label>
                    <input id="videoTitle" type="text" name="title" value="{{ old('title', $video->title) }}" class="form-control" required placeholder="Contoh: Sosialisasi Pembayaran PKB Online Bapenda Kalsel">
                </div>
                <div class="col-md-5">
                    <label for="videoUrl" class="form-label small fw-semibold">Tautan Video YouTube <span class="text-danger">*</span></label>
                    <input id="videoUrl" type="url" name="video_url" value="{{ old('video_url', $video->video_url) }}" class="form-control" required placeholder="https://www.youtube.com/watch?v=...">
                    <div class="form-text text-muted small">Mendukung tautan `watch?v=...`, `youtu.be/...`, atau `/shorts/...`.</div>
                </div>
                <div class="col-md-12">
                    <label for="videoDescription" class="form-label small fw-semibold">Keterangan / Deskripsi Singkat</label>
                    <textarea id="videoDescription" name="description" rows="3" class="form-control" placeholder="Deskripsi singkat mengenai isi video...">{{ old('description', $video->description) }}</textarea>
                </div>
                <div class="col-md-4">
                    @include('admin.partials.image-upload-preview', [
                        'name' => 'thumbnail',
                        'label' => 'Thumbnail Khusus (Opsional)',
                        'required' => false,
                        'ratio' => '16 / 9',
                        'fit' => 'cover-center',
                        'maxWidth' => '320px',
                        'currentUrl' => $video->exists ? $video->thumbnail_url : null,
                        'helper' => 'Jika dikosongkan, sistem otomatis memakai thumbnail YouTube. Jika diunggah, ukuran disesuaikan ke rasio 16:9 (1280 x 720 px). Maksimal 5 MB.',
                    ])
                </div>
                <div class="col-md-4">
                    <label for="videoPublished" class="form-label small fw-semibold">Status Publikasi <span class="text-danger">*</span></label>
                    <select id="videoPublished" name="is_published" class="form-select" required>
                        <option value="1" {{ old('is_published', $video->is_published ?? true) ? 'selected' : '' }}>Published (Tayang)</option>
                        <option value="0" {{ !old('is_published', $video->is_published ?? true) ? 'selected' : '' }}>Draft (Simpan Sementara)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="videoPublishedAt" class="form-label small fw-semibold">Tanggal Terbit (Opsional)</label>
                    <input id="videoPublishedAt" type="datetime-local" name="published_at" value="{{ old('published_at', $video->published_at?->format('Y-m-d\TH:i')) }}" class="form-control">
                </div>
                <div class="col-12 pt-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="{{ route('admin.video-news.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </div>
        </form>
    </div>
@endsection
