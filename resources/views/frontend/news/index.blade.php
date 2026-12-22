@extends('layouts.frontend')

@section('title', 'Berita & Artikel')

@section('content')
    <div class="container bpd-subpage-container">
        <div class="row g-4">
            {{-- Main Content --}}
            <div class="col-lg-8">
                <form action="{{ route('news.index') }}" method="GET" class="card border rounded-3 p-3 mb-4">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <label for="newsSearchInput" class="visually-hidden">Cari berita atau informasi pajak</label>
                        <input id="newsSearchInput" type="text" name="q" value="{{ request('q') }}" class="form-control bg-light" placeholder="Cari judul berita, kegiatan UPPD, atau info pajak...">
                        <div class="d-flex gap-2 flex-shrink-0">
                            <button class="btn btn-bpd-primary px-4 flex-grow-1" type="submit"><i class="bi bi-search me-1" aria-hidden="true"></i> Cari</button>
                            @if(request('q') || request('category'))
                                <a href="{{ route('news.index') }}" class="btn btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </div>
                </form>

                @if($newsList->isEmpty())
                    <div class="alert alert-info rounded-3 p-4 text-center">
                        <i class="bi bi-newspaper fs-1 d-block mb-2" aria-hidden="true"></i>
                        Belum ada berita yang sesuai dengan kata kunci atau kategori yang dipilih.
                    </div>
                @else
                    <div class="row g-4">
                        @foreach($newsList as $article)
                            <div class="col-md-6">
                                <article class="bpd-news-card">
                                    <a href="{{ route('news.show', $article->slug) }}">
                                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="bpd-news-thumb" width="400" height="240" loading="lazy">
                                    </a>
                                    <div class="bpd-news-body">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bpd-cat-badge">
                                                {{ $article->category->name }}
                                            </span>
                                            <span class="bpd-news-meta mb-0">{{ $article->published_at?->format('d M Y') }}</span>
                                        </div>
                                        <h2 class="bpd-news-title">
                                            <a href="{{ route('news.show', $article->slug) }}">{{ $article->title }}</a>
                                        </h2>
                                        <p class="small text-muted flex-grow-1">
                                            {{ \Illuminate\Support\Str::limit($article->excerpt ?: strip_tags($article->content), 115) }}
                                        </p>
                                        <div class="pt-2 border-top d-flex justify-content-between align-items-center small text-muted">
                                            <span><i class="bi bi-eye me-1" aria-hidden="true"></i>{{ $article->views_count }}x dibaca</span>
                                            <a href="{{ route('news.show', $article->slug) }}" class="fw-semibold text-decoration-none bpd-text-accent" aria-label="Baca selengkapnya tentang {{ $article->title }}">
                                                Baca Selengkapnya <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        {{ $newsList->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>

            {{-- Sidebar Categories --}}
            <div class="col-lg-4">
                <div class="card border rounded-3 p-4">
                    <h2 class="h5 fw-bold mb-3">Kategori Berita</h2>
                    <div class="list-group list-group-flush">
                        <a href="{{ route('news.index', request('q') ? ['q' => request('q')] : []) }}"
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 {{ !request('category') ? 'fw-bold text-primary' : '' }}">
                            <span>Semua Kategori</span>
                            <span class="badge bg-secondary rounded-pill">{{ $categories->sum('news_count') }}</span>
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('news.index', array_filter(['category' => $cat->slug, 'q' => request('q')])) }}"
                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 {{ request('category') === $cat->slug ? 'fw-bold text-primary' : '' }}">
                                <span>{{ $cat->name }}</span>
                                <span class="badge bg-light text-dark border rounded-pill">{{ $cat->news_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
