@extends('layouts.frontend')

@section('title', $unit['name'])

@section('content')
    <div class="container bpd-subpage-container">

        {{-- Mobile Quick-Switch Horizontal Bar --}}
        <nav class="d-lg-none mb-4" aria-label="Pilih unit UPPD">
            <div class="bpd-pajak-mobile-nav">
                <a href="{{ route('uppd.index') }}" class="bpd-pajak-chip">
                    <i class="bi bi-grid me-1" aria-hidden="true"></i> Semua UPPD
                </a>
                @foreach($allUnits as $navUnit)
                    <a href="{{ route('uppd.show', $navUnit['slug']) }}"
                       class="bpd-pajak-chip {{ $navUnit['slug'] === $unit['slug'] ? 'active' : '' }}"
                       @if($navUnit['slug'] === $unit['slug']) aria-current="page" @endif>
                        {{ $navUnit['name'] }}
                    </a>
                @endforeach
            </div>
        </nav>

        <div class="row g-4">
            {{-- Desktop Sticky Quick-Switch Sidebar --}}
            <div class="col-lg-3 d-none d-lg-block">
                <aside class="bpd-pajak-sticky bpd-uppd-panel p-3" aria-label="Navigasi cepat 11 unit UPPD">
                    <h2 class="h6 fw-bold px-2 mb-2 text-dark">Daftar Unit UPPD</h2>
                    <nav class="nav flex-column bpd-profil-nav gap-1">
                        <a href="{{ route('uppd.index') }}" class="nav-link">
                            <i class="bi bi-grid me-2" aria-hidden="true"></i> Semua Direktori UPPD
                        </a>
                        <div class="border-top my-1"></div>
                        @foreach($allUnits as $navUnit)
                            <a href="{{ route('uppd.show', $navUnit['slug']) }}"
                               class="nav-link {{ $navUnit['slug'] === $unit['slug'] ? 'active' : '' }}"
                               @if($navUnit['slug'] === $unit['slug']) aria-current="page" @endif>
                                <i class="bi bi-building me-2" aria-hidden="true"></i>
                                <span>{{ $navUnit['name'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </aside>
            </div>

            <div class="col-lg-9">
                {{-- Foto Gedung Kantor UPPD di Bagian Atas --}}
                @if(!empty($unit['office_image']))
                    <div class="mb-4">
                        <button type="button"
                                class="bpd-uppd-office-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#uppdGalleryLightboxModal"
                                data-src="{{ $unit['office_image']['src'] }}"
                                data-title="{{ $unit['office_image']['title'] }}"
                                aria-label="Perbesar foto {{ $unit['office_image']['title'] }}">
                            <img src="{{ $unit['office_image']['src'] }}"
                                 alt="{{ $unit['office_image']['title'] }}"
                                 width="1024"
                                 height="439"
                                 fetchpriority="high">
                            <span class="bpd-uppd-office-bar">
                                <span class="bpd-uppd-office-badge">
                                    <i class="bi bi-building" aria-hidden="true"></i>
                                    Kantor {{ $unit['name'] }}
                                </span>
                                <span class="bpd-uppd-office-badge">
                                    <i class="bi bi-zoom-in" aria-hidden="true"></i>
                                    Perbesar
                                </span>
                            </span>
                        </button>
                    </div>
                @endif

                {{-- Top Highlight Summary Card --}}
                <section class="bpd-uppd-highlight p-4 p-md-4 mb-4" aria-label="Ringkasan informasi {{ $unit['name'] }}">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        @if($uppdModel)
                            <span class="badge bg-primary-subtle text-primary px-2 py-1">{{ $uppdModel->regency }}</span>
                        @endif
                        <span class="badge bg-light text-dark border">{{ $unit['code'] }}</span>
                    </div>
                    <h1 class="h2 fw-bold text-dark mb-2">{{ $unit['name'] }}</h1>

                    @if($uppdModel)
                        <p class="small text-muted mb-2">
                            <i class="bi bi-geo-alt-fill text-danger me-1" aria-hidden="true"></i>
                            {{ $uppdModel->address }}
                        </p>
                        <p class="small text-dark mb-3">
                            <i class="bi bi-clock-fill text-warning me-1" aria-hidden="true"></i>
                            <strong>Jam Layanan:</strong> {{ $uppdModel->operational_hours }}
                        </p>
                    @else
                        <p class="small text-muted mb-3">Unit Pelayanan Pendapatan Daerah Provinsi Kalimantan Selatan.</p>
                    @endif

                    <div class="d-flex flex-wrap gap-2">
                        @if($uppdModel)
                            <a href="{{ $uppdModel->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-bpd-primary btn-sm px-3">
                                <i class="bi bi-map me-1" aria-hidden="true"></i> Buka di Google Maps
                            </a>
                        @endif
                        <a href="{{ route('uppd.index') }}" class="btn btn-outline-dark btn-sm px-3">
                            Direktori Semua UPPD
                        </a>
                        <a href="{{ route('complaints.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                            Pengaduan &amp; PPID
                        </a>
                    </div>
                </section>

                {{-- Profil, Alamat, Kontak & Layanan --}}
                @if($uppdModel)
                    <section class="bpd-uppd-panel p-4 mb-4" aria-label="Profil alamat dan kontak">
                        <h2 class="h5 fw-bold text-dark mb-3">Profil, Alamat &amp; Kontak</h2>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="bpd-uppd-meta-box h-100">
                                    <div class="small fw-semibold text-muted mb-1">Alamat Kantor</div>
                                    <div class="small text-dark">{{ $uppdModel->address }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bpd-uppd-meta-box h-100">
                                    <div class="small fw-semibold text-muted mb-1">Kontak Resmi</div>
                                    <div class="small text-dark mb-1">
                                        <i class="bi bi-telephone-fill text-success me-1" aria-hidden="true"></i>
                                        {{ $uppdModel->phone ?: '-' }}
                                    </div>
                                    @if($uppdModel->email)
                                        <div class="small text-dark">
                                            <i class="bi bi-envelope-fill text-primary me-1" aria-hidden="true"></i>
                                            {{ $uppdModel->email }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="bpd-uppd-meta-box mb-3">
                            <div class="small fw-semibold text-muted mb-1">Jadwal Operasional</div>
                            <div class="small text-dark">{{ $uppdModel->operational_hours }}</div>
                        </div>

                        @if(count($uppdModel->services_array) > 0)
                            <div>
                                <div class="small fw-semibold text-dark mb-2">Kanal &amp; Layanan Tersedia</div>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($uppdModel->services_array as $svc)
                                        <span class="badge bg-light text-dark border fw-normal px-2 py-2">{{ $svc }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </section>
                @endif

                {{-- Informasi, Pejabat Struktural & Layanan Resmi UPPD --}}
                @if(!empty($unit['blocks']))
                    <section class="bpd-uppd-panel p-4 mb-4" aria-label="Informasi dan layanan {{ $unit['name'] }}">
                        <h2 class="h5 fw-bold text-dark mb-3">Informasi, Pejabat &amp; Layanan {{ $unit['name'] }}</h2>

                        <div class="d-flex flex-column gap-2">
                            @foreach($unit['blocks'] as $block)
                                @if(in_array($block['tag'], ['h1', 'h2', 'h3', 'h4'], true))
                                    <h3 class="h6 fw-bold text-dark mt-3 mb-1 pt-2 border-top">{{ $block['text'] }}</h3>
                                @elseif($block['tag'] === 'li')
                                    <div class="d-flex align-items-start gap-2 bpd-samsat-prose">
                                        <i class="bi bi-check-circle-fill text-primary mt-1 flex-shrink-0" aria-hidden="true"></i>
                                        <span>{{ $block['text'] }}</span>
                                    </div>
                                @else
                                    <p class="bpd-samsat-prose mb-1">{{ $block['text'] }}</p>
                                @endif
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Tabel Rincian (jika ada) --}}
                @if(!empty($unit['tabel']))
                    <section class="bpd-uppd-panel p-4 mb-4">
                        <h2 class="h5 fw-bold text-dark mb-3">Rincian Jadwal &amp; Data</h2>
                        @foreach($unit['tabel'] as $tableRows)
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

                {{-- Pejabat Struktural UPPD --}}
                @if(!empty($unit['officials']))
                    <section class="bpd-uppd-panel p-4 mb-4" aria-label="Pejabat struktural {{ $unit['name'] }}">
                        <div class="mb-3">
                            <h2 class="h5 fw-bold text-dark mb-1">Pejabat Struktural</h2>
                            <p class="small text-muted mb-0">Susunan pejabat struktural {{ $unit['name'] }}. Klik kartu untuk memperbesar foto.</p>
                        </div>

                        <div class="row g-3 g-md-4">
                            @foreach($unit['officials'] as $official)
                                <div class="col-6 col-md-3">
                                    <button type="button"
                                            class="bpd-uppd-official-card"
                                            data-bs-toggle="modal"
                                            data-bs-target="#uppdGalleryLightboxModal"
                                            data-src="{{ $official['src'] }}"
                                            data-title="{{ $official['title'] }}"
                                            aria-label="Perbesar foto {{ $official['role'] }}">
                                        <div class="bpd-uppd-official-thumb">
                                            <img src="{{ $official['src'] }}"
                                                 alt="{{ $official['role'] }}"
                                                 width="400"
                                                 height="500"
                                                 loading="lazy"
                                                 decoding="async">
                                        </div>
                                        <div class="bpd-uppd-official-body">
                                            <div>
                                                <div class="small fw-bold text-dark lh-sm mb-1">{{ $official['name'] }}</div>
                                                <div class="small text-muted lh-sm" style="font-size: 0.76rem;">{{ $official['role'] }}</div>
                                            </div>
                                            <span class="small text-primary d-inline-flex align-items-center gap-1 mt-1" style="font-size: 0.76rem;">
                                                <i class="bi bi-zoom-in" aria-hidden="true"></i> Lihat
                                            </span>
                                        </div>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Seksi Maklumat & Standar Pelayanan (Sejajar di bawah Struktur Organisasi / Pejabat) --}}
                <section class="bpd-uppd-panel p-4 mb-4" aria-label="Maklumat dan standar pelayanan {{ $unit['name'] }}">
                    <div class="text-center mb-4">
                        <h2 class="h4 fw-bold text-dark mb-1">Maklumat &amp; Standar Pelayanan</h2>
                        <p class="small text-muted mb-0">Maklumat pelayanan, Indeks Kepuasan Masyarakat (IKM), serta alur layanan {{ $unit['name'] }}.</p>
                    </div>

                    @if(!empty($unit['standar_pelayanan']))
                        <div class="bpd-uppd-standar-grid">
                            @foreach($unit['standar_pelayanan'] as $doc)
                                <button type="button"
                                        class="bpd-uppd-standar-card"
                                        data-bs-toggle="modal"
                                        data-bs-target="#uppdGalleryLightboxModal"
                                        data-src="{{ $doc['src'] }}"
                                        data-title="{{ $doc['title'] }}"
                                        aria-label="Perbesar {{ $doc['title'] }}">
                                    <div class="bpd-uppd-standar-thumb">
                                        <img src="{{ $doc['src'] }}"
                                             alt="{{ $doc['title'] }}"
                                             width="450"
                                             height="600"
                                             loading="lazy"
                                             decoding="async">
                                    </div>
                                    <div class="bpd-samsat-gallery-caption">
                                        <span>{{ $doc['title'] }}</span>
                                        <i class="bi bi-zoom-in text-muted flex-shrink-0" aria-hidden="true"></i>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @else
                        <div class="bpd-uppd-meta-box text-start mx-auto" style="max-width: 720px;">
                            <div class="d-flex align-items-start gap-3">
                                <i class="bi bi-award-fill fs-4 text-primary flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <p class="small bpd-samsat-prose mb-0">
                                    Dengan ini, seluruh jajaran <strong>{{ $unit['name'] }}</strong> menyatakan sanggup menyelenggarakan pelayanan publik sesuai standar pelayanan yang telah ditetapkan secara transparan, akuntabel, dan tepat waktu.
                                </p>
                            </div>
                        </div>
                    @endif
                </section>

                {{-- Seksi Layanan Unggulan (Grid 4 Kolom Poster 4:3 Contain Utuh) --}}
                @if(!empty($unit['unggulan']))
                    <section class="bpd-uppd-panel p-4 mb-4" aria-label="Layanan unggulan {{ $unit['name'] }}">
                        <div class="mb-3">
                            <h2 class="h5 fw-bold text-dark mb-1">Layanan Unggulan</h2>
                            <p class="small text-muted mb-0">Inovasi dan kanal layanan unggulan {{ $unit['name'] }}. Klik poster untuk memperbesar rincian jadwal dan lokasi.</p>
                        </div>

                        <div class="row bpd-uppd-gallery-grid">
                            @foreach($unit['unggulan'] as $unggulan)
                                <div class="col-12 col-sm-6 col-lg-3">
                                    <button type="button"
                                            class="bpd-uppd-unggulan-card"
                                            data-bs-toggle="modal"
                                            data-bs-target="#uppdGalleryLightboxModal"
                                            data-src="{{ $unggulan['src'] }}"
                                            data-title="{{ $unggulan['title'] }}"
                                            aria-label="Perbesar poster {{ $unggulan['title'] }}">
                                        <div class="bpd-uppd-unggulan-thumb">
                                            <img src="{{ $unggulan['src'] }}"
                                                 alt="{{ $unggulan['title'] }}"
                                                 width="400"
                                                 height="520"
                                                 loading="lazy"
                                                 decoding="async">
                                        </div>
                                        <div class="bpd-samsat-gallery-caption">
                                            <span>{{ $unggulan['title'] }}</span>
                                            <i class="bi bi-zoom-in text-muted flex-shrink-0" aria-hidden="true"></i>
                                        </div>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Seksi Sarana Prasarana (Grid 4 Kolom Foto Horizontal Seragam 16:10) --}}
                <section class="bpd-uppd-panel p-4 mb-4" aria-label="Sarana prasarana {{ $unit['name'] }}">
                    <div class="mb-3">
                        <h2 class="h5 fw-bold text-dark mb-1">Sarana Prasarana</h2>
                        <p class="small text-muted mb-0">Fasilitas penunjang kenyamanan wajib pajak di {{ $unit['name'] }}. Klik foto untuk memperbesar.</p>
                    </div>

                    @if(!empty($unit['sarana_prasarana']))
                        <div class="row bpd-uppd-gallery-grid">
                            @foreach($unit['sarana_prasarana'] as $facility)
                                <div class="col-12 col-sm-6 col-lg-3">
                                    <button type="button"
                                            class="bpd-uppd-sarana-card"
                                            data-bs-toggle="modal"
                                            data-bs-target="#uppdGalleryLightboxModal"
                                            data-src="{{ $facility['src'] }}"
                                            data-title="{{ $facility['title'] }}"
                                            aria-label="Perbesar foto {{ $facility['title'] }}">
                                        <div class="bpd-uppd-sarana-thumb">
                                            <img src="{{ $facility['src'] }}"
                                                 alt="{{ $facility['title'] }}"
                                                 width="480"
                                                 height="300"
                                                 loading="lazy"
                                                 decoding="async">
                                        </div>
                                        <div class="bpd-uppd-sarana-label">
                                            <span>{{ $facility['title'] }}</span>
                                            <i class="bi bi-zoom-in text-muted flex-shrink-0" aria-hidden="true"></i>
                                        </div>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bpd-uppd-meta-box small text-muted mb-0">
                            Fasilitas pelayanan standar meliputi area parkir, ruang tunggu wajib pajak, loket informasi &amp; pengaduan, serta akses layanan ramah kelompok rentan di {{ $unit['name'] }}.
                        </div>
                    @endif
                </section>

                {{-- Integrasi Google Maps Lokasi UPPD --}}
                @php
                    $embedMapSrc = $unit['map_embed_url'] ?: ($uppdModel?->google_maps_embed_url ?? '');
                    $externalMapUrl = $uppdModel?->google_maps_url ?? ('https://www.google.com/maps/search/?api=1&query=' . urlencode($unit['name']));
                @endphp
                @if($embedMapSrc !== '')
                    <section class="bpd-uppd-panel p-4" aria-label="Peta lokasi {{ $unit['name'] }}">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                            <div>
                                <h2 class="h5 fw-bold text-dark mb-1">Lokasi Peta {{ $unit['name'] }}</h2>
                                @if($uppdModel)
                                    <p class="small text-muted mb-0">{{ $uppdModel->address }}</p>
                                @endif
                            </div>
                            <a href="{{ $externalMapUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-bpd-indigo btn-sm flex-shrink-0">
                                Buka di Google Maps <i class="bi bi-box-arrow-up-right ms-1" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div class="bpd-uppd-map-frame">
                            <iframe
                                src="{{ $embedMapSrc }}"
                                title="Peta Lokasi {{ $unit['name'] }}"
                                width="100%"
                                height="340"
                                style="border: 0; display: block;"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen></iframe>
                        </div>
                    </section>
                @endif
            </div>
        </div>
    </div>

    <div class="modal fade" id="uppdGalleryLightboxModal" tabindex="-1" aria-labelledby="uppdGalleryLightboxTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content rounded-3 overflow-hidden border shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="uppdGalleryLightboxTitle">Dokumentasi UPPD</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup perbesaran foto"></button>
                </div>
                <div class="modal-body bg-light text-center p-2 p-md-3" style="overflow: auto; max-height: 82vh;">
                    <img id="uppdGalleryLightboxImg" src="" alt="" class="img-fluid rounded-2">
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const uppdLightbox = document.getElementById('uppdGalleryLightboxModal');
    if (uppdLightbox) {
        uppdLightbox.addEventListener('show.bs.modal', event => {
            const btn = event.relatedTarget;
            if (!btn) return;
            const title = btn.getAttribute('data-title') || 'Dokumentasi UPPD';
            document.getElementById('uppdGalleryLightboxTitle').textContent = title;
            const img = document.getElementById('uppdGalleryLightboxImg');
            img.src = btn.getAttribute('data-src') || '';
            img.alt = title;
        });
    }
</script>
@endpush
