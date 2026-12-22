@extends('layouts.frontend')

@section('title', $service['name'])

@section('content')
    <div class="container bpd-subpage-container">

        {{-- Mobile Quick-Switch Horizontal Bar --}}
        <nav class="d-lg-none mb-4" aria-label="Pilih layanan Samsat">
            <div class="bpd-pajak-mobile-nav">
                @foreach($services as $navItem)
                    <a href="{{ route('layanan_samsat.show', $navItem['slug']) }}"
                       class="bpd-pajak-chip {{ $navItem['slug'] === $service['slug'] ? 'active' : '' }}"
                       @if($navItem['slug'] === $service['slug']) aria-current="page" @endif>
                        <i class="{{ $navItem['icon'] }} me-1" aria-hidden="true"></i> {{ $navItem['name'] }}
                    </a>
                @endforeach
            </div>
        </nav>

        <div class="row g-4">
            {{-- Desktop Sticky Quick-Switch Sidebar --}}
            <div class="col-lg-3 d-none d-lg-block">
                <aside class="bpd-pajak-sticky card border rounded-3 p-3" aria-label="Navigasi cepat Layanan Samsat">
                    <h2 class="h6 fw-bold px-2 mb-2 text-dark">Layanan Samsat</h2>
                    <nav class="nav flex-column bpd-profil-nav gap-1">
                        @foreach($services as $navItem)
                            <a href="{{ route('layanan_samsat.show', $navItem['slug']) }}"
                               class="nav-link {{ $navItem['slug'] === $service['slug'] ? 'active' : '' }}"
                               @if($navItem['slug'] === $service['slug']) aria-current="page" @endif>
                                <i class="{{ $navItem['icon'] }} me-2" aria-hidden="true"></i>
                                <span>{{ $navItem['name'] }}</span>
                            </a>
                        @endforeach
                        <div class="border-top my-2"></div>
                        <a href="{{ route('uppd.index') }}" class="nav-link">
                            <i class="bi bi-geo-alt me-2" aria-hidden="true"></i> Direktori UPPD Samsat
                        </a>
                    </nav>
                </aside>
            </div>

            <div class="col-lg-9">
                {{-- Banner / Foto Utama Layanan di Bagian Atas --}}
                @if(!empty($service['hero_image']))
                    <div class="mb-4">
                        <button type="button"
                                class="bpd-uppd-office-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#layananSamsatLightboxModal"
                                data-src="{{ $service['hero_image']['src'] }}"
                                data-title="{{ $service['hero_image']['title'] }}"
                                aria-label="Perbesar gambar {{ $service['hero_image']['title'] }}">
                            <img src="{{ $service['hero_image']['src'] }}"
                                 alt="{{ $service['hero_image']['title'] }}"
                                 width="1024"
                                 height="439"
                                 fetchpriority="high">
                            <span class="bpd-uppd-office-bar">
                                <span class="bpd-uppd-office-badge">
                                    <i class="{{ $service['icon'] }}" aria-hidden="true"></i>
                                    {{ $service['name'] }}
                                </span>
                                <span class="bpd-uppd-office-badge">
                                    <i class="bi bi-zoom-in" aria-hidden="true"></i>
                                    Perbesar
                                </span>
                            </span>
                        </button>
                    </div>
                @endif

                {{-- Top Light Title Card --}}
                <section class="bpd-uppd-highlight p-4 mb-4" aria-label="Ringkasan judul {{ $service['name'] }}">
                    <span class="bpd-samsat-callout-badge">
                        <i class="{{ $service['icon'] }}" aria-hidden="true"></i>
                        Layanan Samsat Provinsi Kalimantan Selatan
                    </span>
                    <h1 class="h2 fw-bold text-dark mb-2">{{ $service['name'] }}</h1>
                    <p class="small text-muted mb-0">{{ $service['subtitle'] }}</p>
                </section>

                {{-- Informasi & Ketentuan Layanan --}}
                <section class="card border rounded-3 p-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="{{ $service['icon'] }} fs-5 text-primary" aria-hidden="true"></i>
                        <h2 class="h5 fw-bold mb-0">Informasi &amp; Ketentuan {{ $service['name'] }}</h2>
                    </div>

                    {{-- Blok Badge / Callout Dasar Hukum atau Fokus Layanan --}}
                    @if(!empty($service['callout_text']))
                        <div class="bpd-samsat-callout mb-4">
                            <span class="bpd-samsat-callout-badge">
                                <i class="{{ $service['callout_icon'] }}" aria-hidden="true"></i>
                                {{ $service['callout_type'] }}
                            </span>
                            <p class="small bpd-samsat-prose mb-0 fw-medium">{{ $service['callout_text'] }}</p>
                        </div>
                    @endif

                    {{-- Ringkasan Singkat --}}
                    @if(!empty($service['summary']))
                        <div class="mb-4">
                            <h3 class="h6 fw-bold text-dark mb-2">Ringkasan Layanan</h3>
                            <p class="bpd-samsat-prose mb-0">{{ $service['summary'] }}</p>
                        </div>
                    @endif

                    {{-- Poin Ketentuan / Cakupan Layanan --}}
                    @if(!empty($service['ketentuan']))
                        <div>
                            <h3 class="h6 fw-bold text-dark mb-2">Ketentuan &amp; Cakupan Pelayanan</h3>
                            <ul class="bpd-samsat-checklist">
                                @foreach($service['ketentuan'] as $point)
                                    <li>
                                        <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </section>

                {{-- Persyaratan / Poin Layanan --}}
                @if(!empty($service['requirements']))
                    <section class="bpd-bento-card mb-4">
                        <div class="bpd-bento-accent indigo"></div>
                        <h2 class="h5 fw-bold mb-3">Persyaratan Wajib Pajak</h2>
                        <ol class="bpd-numbered-list bpd-samsat-prose mb-0">
                            @foreach($service['requirements'] as $req)
                                <li>{{ $req }}</li>
                            @endforeach
                        </ol>
                    </section>
                @endif

                {{-- Tabel Data (jika ada) --}}
                @if(!empty($service['tabel']))
                    <section class="card border rounded-3 p-4 mb-4">
                        <h2 class="h5 fw-bold mb-3">Rincian Data Layanan</h2>
                        @foreach($service['tabel'] as $tableRows)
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

                {{-- Dokumen Terkait (jika ada) --}}
                @if(!empty($service['dokumen']))
                    <section class="card border rounded-3 p-4 mb-4">
                        <h2 class="h5 fw-bold mb-3">Dokumen &amp; Formulir Terkait</h2>
                        <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                            @foreach($service['dokumen'] as $doc)
                                <li>
                                    <a href="{{ is_array($doc) ? ($doc['url'] ?? '#') : $doc }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-outline-dark btn-sm">
                                        <i class="bi bi-file-earmark-arrow-down me-1" aria-hidden="true"></i>
                                        {{ is_array($doc) ? ($doc['judul'] ?? $doc['nama'] ?? 'Unduh Dokumen') : basename((string) $doc) }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                {{-- Infografis, Persyaratan & Dokumentasi --}}
                @if(!empty($service['images']))
                    <section class="card border rounded-3 p-4 mb-4" aria-label="Infografis dan dokumentasi {{ $service['name'] }}">
                        <div class="mb-3">
                            <h2 class="h5 fw-bold mb-1">Infografis Persyaratan &amp; Dokumentasi</h2>
                            <p class="small text-muted mb-0">Klik gambar untuk memperbesar rincian persyaratan dan dokumentasi pelayanan.</p>
                        </div>

                        <div class="row g-4">
                            @foreach($service['images'] as $idx => $img)
                                <div class="col-sm-6">
                                    <button type="button"
                                            class="bpd-samsat-gallery-card h-100"
                                            data-bs-toggle="modal"
                                            data-bs-target="#layananSamsatLightboxModal"
                                            data-src="{{ $img['src'] }}"
                                            data-title="{{ $img['title'] }}"
                                            aria-label="Perbesar gambar: {{ $img['title'] }}">
                                        <div class="bpd-samsat-gallery-thumb">
                                            <img src="{{ $img['src'] }}"
                                                 alt="{{ $img['title'] }}"
                                                 width="640"
                                                 height="400"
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

                {{-- CTA Direktori UPPD --}}
                <section class="card border rounded-3 p-4 bg-light">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div>
                            <h2 class="h5 fw-bold mb-1">Cari Lokasi Kantor UPPD &amp; Samsat Terdekat</h2>
                            <p class="small text-muted mb-0">Lihat alamat lengkap, jam operasional, kontak, dan peta lokasi seluruh unit UPPD Samsat di Kalimantan Selatan.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('uppd.index') }}" class="btn btn-bpd-primary btn-sm px-3">
                                <i class="bi bi-geo-alt me-1" aria-hidden="true"></i> Direktori UPPD Samsat
                            </a>
                            <a href="{{ route('complaints.index') }}" class="btn btn-outline-dark btn-sm px-3">
                                Pengaduan &amp; PPID
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <div class="modal fade" id="layananSamsatLightboxModal" tabindex="-1" aria-labelledby="layananSamsatLightboxTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content rounded-3 overflow-hidden border shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="layananSamsatLightboxTitle">Pratinjau Layanan Samsat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup perbesaran gambar"></button>
                </div>
                <div class="modal-body bg-light text-center p-2 p-md-3" style="overflow: auto; max-height: 82vh;">
                    <img id="layananSamsatLightboxImg" src="" alt="" class="img-fluid rounded-2">
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const lsModal = document.getElementById('layananSamsatLightboxModal');
    if (lsModal) {
        lsModal.addEventListener('show.bs.modal', event => {
            const btn = event.relatedTarget;
            if (!btn) return;
            const title = btn.getAttribute('data-title') || 'Pratinjau Layanan Samsat';
            document.getElementById('layananSamsatLightboxTitle').textContent = title;
            const img = document.getElementById('layananSamsatLightboxImg');
            img.src = btn.getAttribute('data-src') || '';
            img.alt = title;
        });
    }
</script>
@endpush
