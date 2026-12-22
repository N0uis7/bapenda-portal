@extends('layouts.frontend')

@section('title', $news->title)

@section('content')
    <div class="container bpd-subpage-container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border rounded-3 overflow-hidden p-4">
                    <div class="mb-3">
                        <span class="badge bpd-cat-badge mb-2">{{ $news->category->name }}</span>
                        <h1 class="h2 fw-bold text-dark mb-2">{{ $news->title }}</h1>
                        <div class="d-flex flex-wrap gap-3 small text-muted">
                            <span><i class="bi bi-person-fill me-1" aria-hidden="true"></i>{{ $news->author?->name ?? 'Admin Bapenda' }}</span>
                            <span><i class="bi bi-calendar-event me-1" aria-hidden="true"></i>{{ $news->published_at?->translatedFormat('d F Y, H:i') }} WITA</span>
                            <span><i class="bi bi-eye me-1" aria-hidden="true"></i>{{ $news->views_count }} kali dibaca</span>
                        </div>
                    </div>
                    <img src="{{ $news->thumbnail_url }}" alt="{{ $news->title }}" class="img-fluid rounded-3 mb-4 w-100" width="800" height="440" style="max-height: 440px; object-fit: cover;" fetchpriority="high">

                    @if($news->excerpt)
                        <div class="p-3 rounded-3 bg-light border-start border-4 border-warning mb-4 fst-italic text-muted">
                            {{ $news->excerpt }}
                        </div>
                    @endif

                    <div class="fs-6 lh-lg text-dark" style="white-space: pre-line; overflow-wrap: break-word;">
                        {!! nl2br(e($news->content)) !!}
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <a href="{{ route('news.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Berita
                        </a>
                        <a href="{{ route('complaints.index') }}" class="btn btn-bpd-primary btn-sm">
                            <i class="bi bi-chat-dots me-1"></i> Ada Pertanyaan? Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border rounded-3 p-4">
                    <h2 class="h5 fw-bold mb-3">Berita Terkait</h2>
                    @if($relatedNews->isEmpty())
                        <p class="small text-muted mb-0">Belum ada berita terkait lainnya.</p>
                    @else
                        <div class="d-flex flex-column gap-3">
                            @foreach($relatedNews as $rel)
                                <a href="{{ route('news.show', $rel->slug) }}" class="d-flex gap-3 text-decoration-none text-dark align-items-center">
                                    <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->title }}" class="rounded-3 flex-shrink-0" style="width: 78px; height: 64px; object-fit: cover;">
                                    <div>
                                        <div class="small fw-semibold lh-sm mb-1">{{ \Illuminate\Support\Str::limit($rel->title, 60) }}</div>
                                        <small class="text-muted" style="font-size: 0.72rem;">{{ $rel->published_at?->format('d M Y') }}</small>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
