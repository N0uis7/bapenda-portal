@extends('layouts.frontend')

@section('title', 'Beranda')

@section('content')
    <section class="bpd-modern-hero" aria-label="Banner utama informasi Bapenda Kalimantan Selatan">
        <h1 class="visually-hidden">Portal Resmi Badan Pendapatan Daerah Provinsi Kalimantan Selatan</h1>
        <div class="container">
            @if($banners->isNotEmpty())
                <div id="heroBannerCarousel"
                     class="carousel slide bpd-hero-full-slider"
                     data-bs-ride="carousel"
                     data-bs-pause="hover"
                     data-bs-touch="true"
                     data-bs-interval="5000">
                    @if($banners->count() > 1)
                        <div class="carousel-indicators bpd-carousel-dots">
                            @foreach($banners as $idx => $banner)
                                <button type="button"
                                        data-bs-target="#heroBannerCarousel"
                                        data-bs-slide-to="{{ $idx }}"
                                        class="{{ $idx === 0 ? 'active' : '' }}"
                                        aria-label="Slide banner {{ $idx + 1 }}: {{ $banner->title }}"></button>
                            @endforeach
                        </div>
                    @endif
                    <div class="carousel-inner">
                        @foreach($banners as $idx => $banner)
                            <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                                @if($banner->link_url)
                                    <a href="{{ $banner->link_url }}" class="d-block" aria-label="{{ $banner->title }}">
                                        <img src="{{ $banner->image_url }}"
                                             alt="{{ $banner->title }}"
                                             class="bpd-hero-full-img"
                                             width="1280"
                                             height="427"
                                             @if($idx === 0) fetchpriority="high" @else loading="lazy" @endif>
                                    </a>
                                @else
                                    <img src="{{ $banner->image_url }}"
                                         alt="{{ $banner->title }}"
                                         class="bpd-hero-full-img"
                                         width="1280"
                                         height="427"
                                         @if($idx === 0) fetchpriority="high" @else loading="lazy" @endif>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    @if($banners->count() > 1)
                        <button class="carousel-control-prev bpd-carousel-arrow" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="prev" aria-label="Banner sebelumnya">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Sebelumnya</span>
                        </button>
                        <button class="carousel-control-next bpd-carousel-arrow" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="next" aria-label="Banner berikutnya">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Berikutnya</span>
                        </button>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <section class="bpd-quick-section" aria-label="Pengumuman dan akses cepat layanan utama">
        <div class="container">
            <h2 class="visually-hidden">Pengumuman dan Akses Cepat Layanan Utama</h2>

            <div class="bpd-info-strip d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3" role="region" aria-label="Pengumuman penting">
                <div class="d-flex align-items-center gap-2 flex-grow-1 min-w-0">
                    <i class="bi bi-megaphone-fill bpd-info-strip-icon flex-shrink-0" aria-hidden="true"></i>
                    <span class="bpd-info-strip-badge flex-shrink-0">INFO</span>
                    <span class="bpd-info-strip-text">Program Insentif PKB Kalsel berlaku s.d. 31 Desember 2026</span>
                </div>
                <a href="{{ route('pajak.pkb') }}" class="bpd-info-strip-link flex-shrink-0">
                    Selengkapnya <i class="bi bi-arrow-right-short" aria-hidden="true"></i>
                </a>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <a href="{{ route('services.index') }}" class="bpd-quick-card bpd-quick-card-primary h-100">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="bpd-quick-icon mb-0 flex-shrink-0" aria-hidden="true"><i class="bi bi-car-front-fill"></i></div>
                            <h3 class="h6 mb-0">Layanan &amp; Info Pajak Daerah</h3>
                        </div>
                        <p>Tarif PKB, BBNKB, layanan Samsat, dan kanal E-Samsat.</p>
                        <span class="bpd-quick-link mt-auto">Lihat Layanan <i class="bi bi-arrow-right-short" aria-hidden="true"></i></span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('uppd.index') }}" class="bpd-quick-card h-100">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="bpd-quick-icon mb-0 flex-shrink-0" aria-hidden="true"><i class="bi bi-geo-alt-fill"></i></div>
                            <h3 class="h6 mb-0">Direktori UPPD / Samsat</h3>
                        </div>
                        <p>Alamat, jam operasional, dan kontak {{ $totalUppd }} unit UPPD se-Kalsel.</p>
                        <span class="bpd-quick-link mt-auto">Lihat Lokasi <i class="bi bi-arrow-right-short" aria-hidden="true"></i></span>
                    </a>
                </div>
                <div class="col-md-4">
                    <div class="bpd-quick-card h-100">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="bpd-quick-icon mb-0 flex-shrink-0" aria-hidden="true"><i class="bi bi-chat-dots-fill"></i></div>
                            <h3 class="h6 mb-0">Pengaduan &amp; Lacak Tiket</h3>
                        </div>
                        <p>Aduan layanan, permohonan PPID, atau cek status tiket.</p>
                        <div class="d-flex flex-wrap align-items-center gap-3 mt-auto">
                            <a href="{{ route('complaints.index') }}" class="bpd-quick-link text-decoration-none">Buat Tiket <i class="bi bi-arrow-right-short" aria-hidden="true"></i></a>
                            <a href="{{ route('complaints.index', ['tab' => 'cek-tiket']) }}" class="bpd-quick-link text-decoration-none">Cek Status <i class="bi bi-arrow-right-short" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bpd-section-white py-5" aria-label="Galeri kegiatan dan publikasi Bapenda Kalsel">
        <div class="container">
            <div class="bpd-section-header d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
                <div>
                    <h2 class="bpd-section-title">Galeri Kegiatan &amp; Publikasi</h2>
                    <p class="text-muted mb-0">Dokumentasi agenda pelayanan, sosialisasi pajak daerah, ucapan resmi, dan publikasi visual Bapenda Kalsel.</p>
                </div>

                <div class="bpd-gallery-toolbar d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
                    <div class="bpd-gallery-search-wrap">
                        <label for="gallerySearchInput" class="visually-hidden">Cari foto atau publikasi galeri</label>
                        <i class="bi bi-search bpd-gallery-search-icon" aria-hidden="true"></i>
                        <input type="search"
                               id="gallerySearchInput"
                               class="form-control bpd-gallery-search-input"
                               placeholder="Cari galeri kegiatan atau ucapan..."
                               autocomplete="off">
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-3" role="group" aria-label="Filter kategori galeri">
                <button type="button" class="btn bpd-gallery-filter-pill active" data-gallery-filter="all" aria-pressed="true">Semua</button>
                <button type="button" class="btn bpd-gallery-filter-pill" data-gallery-filter="kegiatan" aria-pressed="false">Kegiatan</button>
                <button type="button" class="btn bpd-gallery-filter-pill" data-gallery-filter="ucapan" aria-pressed="false">Ucapan</button>
                <button type="button" class="btn bpd-gallery-filter-pill" data-gallery-filter="publikasi" aria-pressed="false">Publikasi</button>
            </div>

            <div class="bpd-gallery-scroll-shell">
                <div id="galleryScrollBox" class="bpd-gallery-scroll-box" tabindex="0" aria-label="Daftar foto galeri yang dapat digulir">
                    @if($galleries->isEmpty())
                        <div class="alert alert-info rounded-3 p-4 text-center mb-0">
                            Belum ada dokumentasi galeri yang dipublikasikan.
                        </div>
                    @else
                        <div id="galleryMasonryGrid" class="bpd-gallery-masonry">
                            @foreach($galleries as $idx => $item)
                                @php
                                    $rawCategory = strtolower((string) $item->category);
                                    $displayCategory = match ($rawCategory) {
                                        'infografis', 'publikasi' => 'PUBLIKASI',
                                        'kegiatan' => 'KEGIATAN',
                                        'ucapan' => 'UCAPAN',
                                        default => strtoupper($rawCategory),
                                    };
                                    $dateLabel = $item->event_date?->translatedFormat('d M Y') ?? '-';
                                @endphp
                                <div class="bpd-gallery-item"
                                     data-category="{{ $rawCategory }}"
                                     data-search="{{ strtolower($item->title . ' ' . ($item->description ?? '') . ' ' . $displayCategory) }}"
                                     style="--bpd-stagger: {{ ($idx % 4) * 55 }}ms;">
                                    <button type="button"
                                            class="bpd-gallery-card"
                                            aria-label="Lihat foto {{ $displayCategory }}: {{ $item->title }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#galleryModal"
                                            data-img="{{ $item->image_url }}"
                                            data-title="{{ $item->title }}"
                                            data-desc="{{ $item->description }}"
                                            data-category="{{ $displayCategory }}"
                                            data-date="{{ $dateLabel }}">
                                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy">
                                        <span class="bpd-gallery-overlay">
                                            <span class="bpd-gallery-overlay-cat">{{ $displayCategory }}</span>
                                            <span class="bpd-gallery-overlay-title">{{ \Illuminate\Support\Str::limit($item->title, 68) }}</span>
                                            <span class="bpd-gallery-overlay-date">
                                                <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>{{ $dateLabel }}
                                            </span>
                                        </span>
                                    </button>
                                </div>
                            @endforeach
                        </div>

                        <div id="galleryEmptyState" class="alert alert-light border rounded-3 p-4 text-center my-2 d-none">
                            <p class="mb-2 text-muted small">Tidak ada dokumentasi galeri yang sesuai dengan pencarian atau kategori tersebut.</p>
                            <button type="button" id="galleryResetFilterBtn" class="btn btn-outline-secondary btn-sm">Tampilkan Semua Galeri</button>
                        </div>
                    @endif
                </div>

                @if($galleries->isNotEmpty())
                    <div id="galleryFadeMask" class="bpd-gallery-fade-mask" aria-hidden="true"></div>
                    <button type="button"
                            id="galleryScrollBtn"
                            class="bpd-gallery-scroll-btn"
                            aria-label="Gulir galeri ke bawah"
                            title="Gulir galeri ke bawah">
                        <i class="bi bi-arrow-down" aria-hidden="true"></i>
                    </button>
                @endif
            </div>
        </div>
    </section>

    <section class="bpd-section-soft py-5">
        <div class="container">
            <div class="bpd-section-header d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2">
                <div>
                    <h2 class="bpd-section-title">Berita &amp; Kegiatan Terbaru</h2>
                    <p class="text-muted mb-0">Publikasi kegiatan UPPD Samsat dan kebijakan pendapatan daerah Kalimantan Selatan.</p>
                </div>
                <a href="{{ route('news.index') }}" class="btn btn-bpd-indigo btn-sm px-3">
                    Semua Berita <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                </a>
            </div>

            <div class="row g-4">
                @foreach($latestNews as $article)
                    <div class="col-md-6 col-lg-4">
                        <article class="bpd-news-card">
                            <a href="{{ route('news.show', $article->slug) }}" aria-label="Buka berita {{ $article->title }}">
                                <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="bpd-news-thumb" width="400" height="240" loading="lazy">
                            </a>
                            <div class="bpd-news-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bpd-cat-badge">
                                        {{ $article->category->name }}
                                    </span>
                                    <span class="bpd-news-meta mb-0">
                                        <i class="bi bi-calendar-event me-1" aria-hidden="true"></i>{{ $article->published_at?->format('d M Y') }}
                                    </span>
                                </div>
                                <h3 class="bpd-news-title">
                                    <a href="{{ route('news.show', $article->slug) }}">{{ $article->title }}</a>
                                </h3>
                                <p class="small text-muted flex-grow-1">
                                    {{ \Illuminate\Support\Str::limit($article->excerpt ?: strip_tags($article->content), 120) }}
                                </p>
                                <div class="pt-2 border-top d-flex justify-content-between align-items-center small text-muted">
                                    <span><i class="bi bi-person-circle me-1" aria-hidden="true"></i>{{ $article->author?->name ?? 'Admin Bapenda' }}</span>
                                    <a href="{{ route('news.show', $article->slug) }}" class="fw-semibold text-decoration-none bpd-text-accent" aria-label="Baca berita {{ $article->title }}">
                                        Baca <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bpd-section-white py-5">
        <div class="container">
            <div class="bpd-section-header d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2">
                <div>
                    <h2 class="bpd-section-title">Direktori UPPD / Samsat Kalimantan Selatan</h2>
                    <p class="text-muted mb-0">Unit Pelayanan Pendapatan Daerah di kabupaten dan kota se-Kalimantan Selatan.</p>
                </div>
                <a href="{{ route('uppd.index') }}" class="btn btn-outline-dark btn-sm px-3">
                    Lihat {{ $totalUppd }} UPPD <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                </a>
            </div>

            <div class="bpd-uppd-directory-list">
                <div class="row g-0">
                    @foreach($uppds as $uppd)
                        <div class="col-md-6">
                            <div class="bpd-uppd-dir-item">
                                <div class="d-flex justify-content-between align-items-baseline gap-2 mb-1">
                                    <span class="bpd-uppd-dir-regency">{{ $uppd->regency }}</span>
                                    <span class="bpd-uppd-dir-code">{{ $uppd->code }}</span>
                                </div>
                                <h3 class="h6 fw-bold text-dark mb-2">{{ $uppd->name }}</h3>
                                <p class="small text-muted mb-1">
                                    <i class="bi bi-geo-alt me-1 text-secondary" aria-hidden="true"></i>{{ $uppd->address }}
                                </p>
                                <p class="small text-muted mb-0">
                                    <i class="bi bi-telephone me-1 text-secondary" aria-hidden="true"></i>{{ $uppd->phone ?: '-' }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-3 overflow-hidden border shadow">
                <div class="modal-header">
                    <div>
                        <span class="badge bpd-cat-badge me-2" id="galleryModalCategory"></span>
                        <h5 class="modal-title fw-bold d-inline" id="galleryModalTitle">Galeri</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup pratinjau galeri"></button>
                </div>
                <div class="modal-body text-center bg-dark p-0">
                    <img id="galleryModalImg" src="" alt="" class="img-fluid" style="max-height: 72vh;">
                </div>
                <div class="modal-footer justify-content-between">
                    <small class="text-muted" id="galleryModalDesc"></small>
                    <span class="badge bg-secondary" id="galleryModalDate"></span>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const galleryModal = document.getElementById('galleryModal');
    if (galleryModal) {
        galleryModal.addEventListener('show.bs.modal', event => {
            const card = event.relatedTarget;
            if (!card) return;
            document.getElementById('galleryModalTitle').textContent = card.getAttribute('data-title') || '';
            document.getElementById('galleryModalCategory').textContent = card.getAttribute('data-category') || '';
            document.getElementById('galleryModalImg').src = card.getAttribute('data-img') || '';
            document.getElementById('galleryModalImg').alt = card.getAttribute('data-title') || '';
            document.getElementById('galleryModalDesc').textContent = card.getAttribute('data-desc') || '';
            document.getElementById('galleryModalDate').textContent = card.getAttribute('data-date') || '';
        });
    }
</script>
@endpush
