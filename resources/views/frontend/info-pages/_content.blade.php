@php
    $routeName = $section === 'ppid' ? 'ppid.show' : 'data.show';
    $images = $page->resolved_images;
    $documents = $page->documents ?? [];
    $tables = $page->tables ?? [];
    $blocks = $page->content_blocks ?? [];
    $embeds = $page->embeds ?? [];
@endphp

<div class="container bpd-subpage-container">
    {{-- Mobile Quick-Switch Horizontal Bar --}}
    <nav class="d-lg-none mb-4" aria-label="Navigasi {{ $sectionLabel }}">
        <div class="bpd-pajak-mobile-nav">
            @foreach($pages as $navItem)
                <a href="{{ route($routeName, $navItem->slug) }}"
                   class="bpd-pajak-chip {{ $navItem->slug === $page->slug ? 'active' : '' }}"
                   @if($navItem->slug === $page->slug) aria-current="page" @endif>
                    <i class="{{ $navItem->icon }} me-1" aria-hidden="true"></i> {{ $navItem->title }}
                </a>
            @endforeach
        </div>
    </nav>

    <div class="row g-4">
        {{-- Desktop Sticky Quick-Switch Sidebar --}}
        <div class="col-lg-3 d-none d-lg-block">
            <aside class="bpd-pajak-sticky bpd-uppd-panel p-3" aria-label="Menu samping {{ $sectionLabel }}">
                <h2 class="h6 fw-bold px-2 mb-2 text-dark">{{ $sectionLabel }}</h2>
                <nav class="nav flex-column bpd-profil-nav gap-1">
                    @foreach($pages as $navItem)
                        <a href="{{ route($routeName, $navItem->slug) }}"
                           class="nav-link {{ $navItem->slug === $page->slug ? 'active' : '' }}"
                           @if($navItem->slug === $page->slug) aria-current="page" @endif>
                            <i class="{{ $navItem->icon }} me-2" aria-hidden="true"></i>
                            <span>{{ $navItem->title }}</span>
                        </a>
                    @endforeach
                    <div class="border-top my-2"></div>
                    <a href="{{ route('complaints.index') }}" class="nav-link">
                        <i class="bi bi-ticket-detailed me-2" aria-hidden="true"></i> Pengaduan &amp; Lacak Tiket
                    </a>
                </nav>
            </aside>
        </div>

        {{-- Main Content Column --}}
        <div class="col-lg-9">
            {{-- Header Kartu Utama --}}
            <section class="bpd-uppd-highlight p-4 mb-4" aria-label="{{ $page->title }}">
                <span class="bpd-samsat-callout-badge">
                    <i class="{{ $page->icon }}" aria-hidden="true"></i>
                    {{ $sectionLabel }}
                </span>
                <h1 class="h2 fw-bold text-dark mb-2">{{ $page->title }}</h1>
                @if($page->subtitle)
                    <p class="small text-muted mb-0">{{ $page->subtitle }}</p>
                @endif
            </section>

            {{-- Konten Teks Terstruktur --}}
            @if(!empty($blocks))
                <section class="bpd-uppd-panel p-4 mb-4" aria-label="Informasi {{ $page->title }}">
                    <div class="d-flex flex-column gap-2">
                        @foreach($blocks as $block)
                            @php
                                $tag = strtolower((string) ($block['tag'] ?? 'p'));
                                $text = (string) ($block['isi'] ?? '');
                            @endphp
                            @if($text === '')
                                @continue
                            @endif
                            @if(in_array($tag, ['h1', 'h2', 'h3', 'h4'], true))
                                <h2 class="h5 fw-bold text-dark mt-2 mb-1">{{ $text }}</h2>
                            @elseif($tag === 'li')
                                <div class="d-flex align-items-start gap-2 bpd-samsat-prose">
                                    <i class="bi bi-check-circle-fill text-primary mt-1 flex-shrink-0" aria-hidden="true"></i>
                                    <span>{{ $text }}</span>
                                </div>
                            @else
                                <p class="bpd-samsat-prose mb-2">{{ $text }}</p>
                            @endif
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Daftar Dokumen PDF & Tautan Interaktif (dengan Pencarian Cepat) --}}
            @if(!empty($documents))
                <section class="bpd-uppd-panel p-4 mb-4" aria-label="Dokumen dan tautan {{ $page->title }}">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                        <div>
                            <h2 class="h5 fw-bold text-dark mb-1">Dokumen &amp; Tautan Terkait</h2>
                            <p class="small text-muted mb-0">Klik tombol untuk membuka atau mengunduh dokumen resmi.</p>
                        </div>
                        @if(count($documents) > 3)
                            <div style="min-width: 240px;">
                                <label for="infoDocSearchInput" class="visually-hidden">Cari dokumen atau tautan</label>
                                <input id="infoDocSearchInput"
                                       type="search"
                                       class="form-control form-control-sm"
                                       placeholder="Cari judul dokumen...">
                            </div>
                        @endif
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small" id="infoDocTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 56px;">No</th>
                                    <th>Nama Dokumen / Tautan</th>
                                    <th class="text-end" style="width: 170px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($documents as $idx => $doc)
                                    @php
                                        $docUrl = (string) ($doc['url'] ?? '#');
                                        $isInternal = str_starts_with($docUrl, '/');
                                    @endphp
                                    <tr data-doc-row data-doc-title="{{ strtolower((string) ($doc['title'] ?? '')) }}">
                                        <td class="text-muted fw-semibold">{{ $idx + 1 }}</td>
                                        <td class="fw-medium text-dark">{{ $doc['title'] ?? 'Dokumen' }}</td>
                                        <td class="text-end">
                                            <a href="{{ $docUrl }}"
                                               @if(! $isInternal) target="_blank" rel="noopener noreferrer" @endif
                                               class="btn btn-bpd-indigo btn-sm">
                                                <i class="bi {{ $isInternal ? 'bi-arrow-right-circle' : 'bi-box-arrow-up-right' }} me-1" aria-hidden="true"></i>
                                                {{ $isInternal ? 'Buka Halaman' : 'Buka / Unduh' }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

            {{-- Tabel Data Terstruktur --}}
            @if(!empty($tables))
                <section class="bpd-uppd-panel p-4 mb-4" aria-label="Tabel data {{ $page->title }}">
                    <h2 class="h5 fw-bold text-dark mb-3">Tabel Informasi</h2>
                    @foreach($tables as $tableRows)
                        @if(is_array($tableRows) && count($tableRows) > 0)
                            <div class="table-responsive mb-3">
                                <table class="table table-bordered align-middle mb-0 small">
                                    <tbody>
                                        @foreach($tableRows as $row)
                                            <tr>
                                                @if(is_array($row))
                                                    @foreach($row as $cell)
                                                        <td>{{ $cell }}</td>
                                                    @endforeach
                                                @else
                                                    <td>{{ $row }}</td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    @endforeach
                </section>
            @endif

            {{-- Embed Iframe (jika tersedia) --}}
            @if(!empty($embeds))
                <section class="bpd-uppd-panel p-4 mb-4" aria-label="Sematkan konten {{ $page->title }}">
                    <h2 class="h5 fw-bold text-dark mb-3">Pratinjau Dokumen Tersemat</h2>
                    <div class="d-flex flex-column gap-3">
                        @foreach($embeds as $embedUrl)
                            <div class="bpd-uppd-map-frame">
                                <iframe src="{{ $embedUrl }}"
                                        title="Sematkan {{ $page->title }}"
                                        width="100%"
                                        height="460"
                                        style="border: 0; display: block;"
                                        loading="lazy"
                                        allowfullscreen></iframe>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Galeri Gambar & Infografis Proporsional (Tanpa Stretch) --}}
            @if(!empty($images))
                <section class="bpd-uppd-panel p-4 mb-4" aria-label="Galeri infografis {{ $page->title }}">
                    <div class="mb-3">
                        <h2 class="h5 fw-bold text-dark mb-1">Infografis &amp; Lampiran Visual</h2>
                        <p class="small text-muted mb-0">Klik gambar untuk memperbesar tampilan.</p>
                    </div>

                    <div class="row bpd-uppd-gallery-grid">
                        @foreach($images as $img)
                            <div class="col-12 col-sm-6">
                                <button type="button"
                                        class="bpd-uppd-unggulan-card"
                                        data-bs-toggle="modal"
                                        data-bs-target="#infoPageLightboxModal"
                                        data-src="{{ $img['src'] }}"
                                        data-title="{{ $img['title'] }}"
                                        aria-label="Perbesar gambar {{ $img['title'] }}">
                                    <div class="bpd-uppd-unggulan-thumb">
                                        <img src="{{ $img['src'] }}"
                                             alt="{{ $img['title'] }}"
                                             width="640"
                                             height="480"
                                             loading="lazy"
                                             decoding="async">
                                    </div>
                                    <div class="bpd-samsat-gallery-caption">
                                        <span>{{ $img['title'] }}</span>
                                        <i class="bi bi-zoom-in text-muted flex-shrink-0" aria-hidden="true"></i>
                                    </div>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Kartu Aksi Cepat Pengaduan & Direktori UPPD --}}
            <section class="bpd-uppd-panel p-4 bg-light">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <h2 class="h5 fw-bold text-dark mb-1">Layanan Pengaduan &amp; Permohonan Informasi</h2>
                        <p class="small text-muted mb-0">Ajukan permohonan informasi publik PPID atau lacak status tiket pengaduan Anda secara langsung.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('complaints.index') }}" class="btn btn-bpd-primary btn-sm px-3">
                            <i class="bi bi-ticket-detailed me-1" aria-hidden="true"></i> Pengaduan &amp; Lacak Tiket
                        </a>
                        <a href="{{ route('uppd.index') }}" class="btn btn-outline-dark btn-sm px-3">
                            Direktori UPPD
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

{{-- Modal Lightbox Preview --}}
<div class="modal fade" id="infoPageLightboxModal" tabindex="-1" aria-labelledby="infoPageLightboxTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content rounded-3 overflow-hidden border shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="infoPageLightboxTitle">Pratinjau Gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup pratinjau gambar"></button>
            </div>
            <div class="modal-body bg-light text-center p-2 p-md-3" style="overflow: auto; max-height: 82vh;">
                <img id="infoPageLightboxImg" src="" alt="" class="img-fluid rounded-2">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const infoDocSearch = document.getElementById('infoDocSearchInput');
    if (infoDocSearch) {
        const rows = document.querySelectorAll('[data-doc-row]');
        infoDocSearch.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            rows.forEach(row => {
                const title = row.getAttribute('data-doc-title') || '';
                row.style.display = q === '' || title.includes(q) ? '' : 'none';
            });
        });
    }

    const infoLightbox = document.getElementById('infoPageLightboxModal');
    if (infoLightbox) {
        infoLightbox.addEventListener('show.bs.modal', event => {
            const btn = event.relatedTarget;
            if (!btn) return;
            const title = btn.getAttribute('data-title') || 'Pratinjau Gambar';
            document.getElementById('infoPageLightboxTitle').textContent = title;
            const img = document.getElementById('infoPageLightboxImg');
            img.src = btn.getAttribute('data-src') || '';
            img.alt = title;
        });
    }
</script>
@endpush
