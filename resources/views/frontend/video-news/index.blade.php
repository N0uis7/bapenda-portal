@extends('layouts.frontend')

@section('title', 'Berita Video')

@section('content')
    <div class="container bpd-subpage-container">
        @if($videos->isEmpty())
            <div class="card border rounded-3 p-5 text-center">
                <i class="bi bi-camera-video fs-1 text-muted d-block mb-2" aria-hidden="true"></i>
                <h2 class="h5 fw-bold mb-1">Belum Ada Berita Video</h2>
                <p class="text-muted mb-0">Konten berita video belum tersedia saat ini. Silakan kembali lagi nanti.</p>
            </div>
        @else
            <div class="card border rounded-3 p-3 mb-4">
                <div class="row g-2 align-items-center">
                    <div class="col-12 col-md">
                        <label for="videoSearchInput" class="visually-hidden">Cari berita video</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-search text-muted" aria-hidden="true"></i>
                            </span>
                            <input
                                id="videoSearchInput"
                                type="search"
                                class="form-control bg-light border-start-0"
                                placeholder="Cari judul atau keterangan video..."
                                autocomplete="off">
                        </div>
                    </div>
                    <div class="col-12 col-md-auto d-flex align-items-center justify-content-between gap-3">
                        <span id="videoSearchCount" class="small text-muted fw-medium">
                            Menampilkan {{ $videos->count() }} video
                        </span>
                        <button id="videoSearchReset" type="button" class="btn btn-outline-secondary btn-sm d-none">
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            <div id="videoGrid" class="row g-4">
                @foreach($videos as $video)
                    <div class="col-12 col-md-6 col-lg-4 bpd-video-item"
                         data-search="{{ mb_strtolower($video->title . ' ' . ($video->description ?? '')) }}">
                        <article class="bpd-video-card h-100">
                            <button
                                type="button"
                                class="bpd-video-trigger"
                                data-embed-url="{{ $video->embed_url }}"
                                data-video-url="{{ $video->video_url }}"
                                data-title="{{ $video->title }}"
                                data-description="{{ $video->description ?? '' }}"
                                aria-label="Putar video: {{ $video->title }}">
                                <div class="bpd-video-thumb-wrap">
                                    <img
                                        src="{{ $video->thumbnail_url }}"
                                        alt="{{ $video->title }}"
                                        class="bpd-video-thumb"
                                        width="640"
                                        height="360"
                                        loading="lazy">
                                    <span class="bpd-video-play-btn" aria-hidden="true">
                                        <i class="bi bi-play-fill"></i>
                                    </span>
                                </div>
                                <div class="bpd-video-body">
                                    <div class="bpd-video-meta mb-2">
                                        <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>
                                        <time datetime="{{ $video->published_at?->toDateString() ?? $video->created_at?->toDateString() }}">
                                            {{ ($video->published_at ?? $video->created_at)?->translatedFormat('d M Y') }}
                                        </time>
                                    </div>
                                    <h2 class="bpd-video-title">{{ $video->title }}</h2>
                                    @if($video->description)
                                        <p class="bpd-video-desc bpd-line-clamp-2 mb-0">{{ $video->description }}</p>
                                    @endif
                                </div>
                            </button>
                        </article>
                    </div>
                @endforeach
            </div>

            <div id="videoSearchEmpty" class="card border rounded-3 p-5 text-center d-none mt-2">
                <i class="bi bi-search fs-1 text-muted d-block mb-2" aria-hidden="true"></i>
                <h2 class="h5 fw-bold mb-1">Video Tidak Ditemukan</h2>
                <p class="text-muted mb-3">Tidak ada berita video yang cocok dengan kata kunci pencarian Anda.</p>
                <div>
                    <button id="videoSearchEmptyReset" type="button" class="btn btn-bpd-primary btn-sm px-4">
                        Tampilkan Semua Video
                    </button>
                </div>
            </div>
        @endif
    </div>

    {{-- Modal Pemutar Video YouTube --}}
    <div class="modal fade" id="videoPlayerModal" tabindex="-1" aria-labelledby="videoPlayerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg overflow-hidden">
                <div class="modal-header bg-dark text-white border-0">
                    <h2 class="modal-title fs-6 fw-bold mb-0 pe-3" id="videoPlayerModalLabel">Pemutar Video</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup pemutar video"></button>
                </div>
                <div class="modal-body p-0 bg-black">
                    <div class="ratio ratio-16x9">
                        <iframe
                            id="videoPlayerIframe"
                            src=""
                            title="Pemutar Video YouTube Bapenda Kalsel"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen></iframe>
                    </div>
                </div>
                <div class="modal-footer justify-content-between align-items-center bg-light">
                    <p id="videoPlayerDesc" class="small text-muted mb-0 me-auto"></p>
                    <a id="videoPlayerExternalLink" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm flex-shrink-0">
                        <i class="bi bi-youtube me-1" aria-hidden="true"></i> Buka di YouTube
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('videoSearchInput');
    const resetBtn = document.getElementById('videoSearchReset');
    const emptyResetBtn = document.getElementById('videoSearchEmptyReset');
    const countLabel = document.getElementById('videoSearchCount');
    const emptyBox = document.getElementById('videoSearchEmpty');
    const items = Array.from(document.querySelectorAll('.bpd-video-item'));

    function filterVideos() {
        if (!searchInput) return;
        const query = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        items.forEach(function (item) {
            const haystack = item.getAttribute('data-search') || '';
            const match = query === '' || haystack.includes(query);
            item.classList.toggle('d-none', !match);
            if (match) visibleCount++;
        });

        if (countLabel) {
            countLabel.textContent = 'Menampilkan ' + visibleCount + ' video';
        }
        if (resetBtn) {
            resetBtn.classList.toggle('d-none', query === '');
        }
        if (emptyBox) {
            emptyBox.classList.toggle('d-none', visibleCount > 0);
        }
    }

    function clearSearch() {
        if (!searchInput) return;
        searchInput.value = '';
        filterVideos();
        searchInput.focus();
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterVideos);
    }
    if (resetBtn) {
        resetBtn.addEventListener('click', clearSearch);
    }
    if (emptyResetBtn) {
        emptyResetBtn.addEventListener('click', clearSearch);
    }

    const modalEl = document.getElementById('videoPlayerModal');
    const iframeEl = document.getElementById('videoPlayerIframe');
    const titleEl = document.getElementById('videoPlayerModalLabel');
    const descEl = document.getElementById('videoPlayerDesc');
    const extLinkEl = document.getElementById('videoPlayerExternalLink');

    if (modalEl && iframeEl && typeof bootstrap !== 'undefined') {
        const bsModal = new bootstrap.Modal(modalEl);

        document.querySelectorAll('.bpd-video-trigger').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const embedUrl = btn.getAttribute('data-embed-url') || '';
                const videoUrl = btn.getAttribute('data-video-url') || '#';
                const title = btn.getAttribute('data-title') || 'Pemutar Video';
                const desc = btn.getAttribute('data-description') || '';

                titleEl.textContent = title;
                descEl.textContent = desc;
                descEl.classList.toggle('d-none', desc === '');
                extLinkEl.setAttribute('href', videoUrl);
                iframeEl.setAttribute('src', embedUrl + (embedUrl.includes('?') ? '&' : '?') + 'autoplay=1&rel=0');

                bsModal.show();
            });
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            iframeEl.setAttribute('src', '');
        });
    }
});
</script>
@endpush
