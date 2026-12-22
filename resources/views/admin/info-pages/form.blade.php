@extends('layouts.admin')

@section('title', $infoPage->exists ? 'Edit Halaman Informasi' : 'Tambah Halaman Informasi')
@section('page-title', $infoPage->exists ? 'Edit: ' . $infoPage->title : 'Tambah Halaman Data / PPID')

@section('content')
    <div class="card-admin p-4">
        <form action="{{ $infoPage->exists ? route('admin.info_pages.update', $infoPage) : route('admin.info_pages.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($infoPage->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-3">
                    <label for="sectionSelect" class="form-label small fw-semibold">Bagian Menu <span class="text-danger">*</span></label>
                    <select id="sectionSelect" name="section" class="form-select" required>
                        <option value="data" {{ old('section', $infoPage->section) === 'data' ? 'selected' : '' }}>DATA (Layanan Informasi)</option>
                        <option value="ppid" {{ old('section', $infoPage->section) === 'ppid' ? 'selected' : '' }}>PPID Pelaksana</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label for="titleInput" class="form-label small fw-semibold">Judul Halaman <span class="text-danger">*</span></label>
                    <input id="titleInput" type="text" name="title" value="{{ old('title', $infoPage->title) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label for="slugInput" class="form-label small fw-semibold">Slug URL</label>
                    <input id="slugInput" type="text" name="slug" value="{{ old('slug', $infoPage->slug) }}" class="form-control" placeholder="otomatis-dari-judul">
                </div>
                <div class="col-md-8">
                    <label for="subtitleInput" class="form-label small fw-semibold">Ringkasan Singkat</label>
                    <input id="subtitleInput" type="text" name="subtitle" value="{{ old('subtitle', $infoPage->subtitle) }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label for="iconInput" class="form-label small fw-semibold">Ikon Bootstrap <span class="text-danger">*</span></label>
                    <input id="iconInput" type="text" name="icon" value="{{ old('icon', $infoPage->icon) }}" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label for="sortOrderInput" class="form-label small fw-semibold">Urutan <span class="text-danger">*</span></label>
                    <input id="sortOrderInput" type="number" name="sort_order" value="{{ old('sort_order', $infoPage->sort_order ?? 1) }}" min="1" class="form-control" required>
                </div>

                <div class="col-md-8">
                    <label for="contentTextInput" class="form-label small fw-semibold">Isi Konten Halaman</label>
                    <textarea id="contentTextInput" name="content_text" rows="9" class="form-control" placeholder="Awali baris dengan ## untuk subjudul atau - untuk poin daftar...">{{ old('content_text', $contentText) }}</textarea>
                    <div class="form-text">Gunakan awalan <code>## </code> untuk subjudul bagian dan <code>- </code> untuk poin daftar.</div>
                </div>

                <div class="col-md-4">
                    @include('admin.partials.image-upload-preview', [
                        'name' => 'featured_image',
                        'label' => 'Infografis / Poster Utama (Opsional)',
                        'required' => false,
                        'ratio' => '3 / 4',
                        'fit' => 'contain-white',
                        'maxWidth' => '220px',
                        'currentUrl' => $infoPage->featured_image_url,
                        'helper' => 'Ukuran otomatis disesuaikan ke rasio 3:4 (900 x 1200 px) tanpa memotong teks infografis. Maksimal 5 MB.',
                    ])
                </div>

                <div class="col-12 pt-2">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <h6 class="fw-bold mb-0">Daftar Dokumen PDF &amp; Tautan Terkait</h6>
                            <small class="text-muted">Tambahkan tautan PDF, Google Drive, atau kanal layanan terkait.</small>
                        </div>
                        <button type="button" id="addDocRowBtn" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Baris Dokumen
                        </button>
                    </div>
                    <div id="docRowsContainer" class="d-flex flex-column gap-2">
                        @php
                            $docList = old('doc_titles')
                                ? collect(old('doc_titles'))->map(fn ($t, $i) => ['title' => $t, 'url' => old('doc_urls')[$i] ?? ''])->all()
                                : ($infoPage->documents ?? []);
                        @endphp
                        @forelse($docList as $doc)
                            <div class="row g-2 align-items-center doc-row">
                                <div class="col-md-5">
                                    <input type="text" name="doc_titles[]" value="{{ $doc['title'] ?? '' }}" class="form-control form-control-sm" placeholder="Judul Dokumen / Tautan">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="doc_urls[]" value="{{ $doc['url'] ?? '' }}" class="form-control form-control-sm" placeholder="https://... atau /pengaduan">
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-doc-row" title="Hapus baris"><i class="bi bi-x-lg"></i></button>
                                </div>
                            </div>
                        @empty
                            <div class="row g-2 align-items-center doc-row">
                                <div class="col-md-5">
                                    <input type="text" name="doc_titles[]" class="form-control form-control-sm" placeholder="Judul Dokumen / Tautan">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="doc_urls[]" class="form-control form-control-sm" placeholder="https://... atau /pengaduan">
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-doc-row" title="Hapus baris"><i class="bi bi-x-lg"></i></button>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $infoPage->is_active ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold small" for="is_active">Publikasikan Halaman</label>
                    </div>
                </div>

                <div class="col-12 pt-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="{{ route('admin.info_pages.index', ['section' => $infoPage->section ?? 'data']) }}" class="btn btn-light border">Batal</a>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const docContainer = document.getElementById('docRowsContainer');
    const addDocBtn = document.getElementById('addDocRowBtn');

    if (docContainer && addDocBtn) {
        addDocBtn.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'row g-2 align-items-center doc-row';
            row.innerHTML = `
                <div class="col-md-5">
                    <input type="text" name="doc_titles[]" class="form-control form-control-sm" placeholder="Judul Dokumen / Tautan">
                </div>
                <div class="col-md-6">
                    <input type="text" name="doc_urls[]" class="form-control form-control-sm" placeholder="https://... atau /pengaduan">
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-doc-row" title="Hapus baris"><i class="bi bi-x-lg"></i></button>
                </div>
            `;
            docContainer.appendChild(row);
        });

        docContainer.addEventListener('click', (event) => {
            const btn = event.target.closest('.remove-doc-row');
            if (!btn) return;
            const rows = docContainer.querySelectorAll('.doc-row');
            if (rows.length > 1) {
                btn.closest('.doc-row').remove();
            } else {
                rows[0].querySelectorAll('input').forEach(i => i.value = '');
            }
        });
    }
</script>
@endpush
