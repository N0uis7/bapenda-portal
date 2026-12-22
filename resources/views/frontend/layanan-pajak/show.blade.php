@extends('layouts.frontend')

@section('title', $service['name'])

@section('content')
    <div class="container bpd-subpage-container">
        {{-- Mobile Quick-Switch Horizontal Bar --}}
        <nav class="d-lg-none mb-4" aria-label="Pilih layanan pajak lainnya">
            <div class="bpd-pajak-mobile-nav">
                <a href="{{ route('layanan_pajak.index') }}" class="bpd-pajak-chip">
                    <i class="bi bi-grid me-1" aria-hidden="true"></i> Ringkasan
                </a>
                @foreach($services as $navItem)
                    <a href="{{ route($navItem['route_name']) }}"
                       class="bpd-pajak-chip {{ $navItem['slug'] === $service['slug'] ? 'active' : '' }}"
                       @if($navItem['slug'] === $service['slug']) aria-current="page" @endif>
                        <i class="{{ $navItem['icon'] }} me-1" aria-hidden="true"></i> {{ $navItem['short_name'] }}
                    </a>
                @endforeach
            </div>
        </nav>

        <div class="row g-4">
            {{-- Desktop Sticky Quick-Switch Sidebar --}}
            <div class="col-lg-3 d-none d-lg-block">
                <aside class="bpd-pajak-sticky card border rounded-3 p-3" aria-label="Navigasi cepat Layanan Pajak Lainnya">
                    <h2 class="h6 fw-bold px-2 mb-2 text-dark">Layanan Pajak Lainnya</h2>
                    <nav class="nav flex-column bpd-profil-nav gap-1">
                        <a href="{{ route('layanan_pajak.index') }}" class="nav-link">
                            <i class="bi bi-grid me-2" aria-hidden="true"></i> Ringkasan Layanan
                        </a>
                        <div class="border-top my-1"></div>
                        @foreach($services as $navItem)
                            <a href="{{ route($navItem['route_name']) }}"
                               class="nav-link {{ $navItem['slug'] === $service['slug'] ? 'active' : '' }}"
                               @if($navItem['slug'] === $service['slug']) aria-current="page" @endif>
                                <i class="{{ $navItem['icon'] }} me-2" aria-hidden="true"></i>
                                <span>{{ $navItem['short_name'] }}</span>
                            </a>
                        @endforeach
                        <div class="border-top my-2"></div>
                        <a href="{{ route($service['pajak_route']) }}" class="nav-link">
                            <i class="bi bi-file-text me-2" aria-hidden="true"></i> Ketentuan Tarif Lengkap
                        </a>
                    </nav>
                </aside>
            </div>

            <div class="col-lg-9">
                {{-- Ringkasan & Tarif Utama --}}
                <section class="bpd-pajak-highlight p-4 rounded-3 mb-4" aria-label="Ringkasan tarif pelayanan">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-8">
                            <span class="badge bpd-cat-badge mb-2">Tarif &amp; Masa Pajak</span>
                            <h2 class="h4 fw-bold mb-1">{{ $service['tarif_highlight'] }}</h2>
                            <p class="small text-muted mb-0">
                                <strong>Masa Pajak:</strong> {{ $service['masa_pajak'] }}
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <a href="{{ route($service['pajak_route']) }}" class="btn btn-bpd-indigo btn-sm px-3">
                                Detail Tarif Pajak <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </section>

                {{-- Deskripsi & Dasar Hukum --}}
                <section class="card border rounded-3 p-4 mb-4">
                    <h2 class="h5 fw-bold mb-2">Deskripsi &amp; Ketentuan Umum</h2>
                    <p class="small text-dark mb-3">{{ $service['deskripsi'] }}</p>
                    <div class="p-3 rounded-2 bg-light border small">
                        <strong class="d-block mb-1 text-dark">Dasar Hukum:</strong>
                        <span class="text-muted">{{ $service['dasar_hukum'] }}</span>
                    </div>
                </section>

                {{-- Objek & Pengecualian --}}
                <div class="row g-4 mb-4">
                    <div class="col-md-5">
                        <section class="bpd-bento-card h-100">
                            <div class="bpd-bento-accent indigo"></div>
                            <h2 class="h5 fw-bold mb-3">Objek Pelayanan Pajak</h2>
                            <p class="small text-dark mb-0">{{ $service['objek'] }}</p>
                        </section>
                    </div>
                    <div class="col-md-7">
                        <section class="bpd-bento-card h-100">
                            <div class="bpd-bento-accent orange"></div>
                            <h2 class="h5 fw-bold mb-3">Dikecualikan dari Objek Pajak</h2>
                            <ol class="bpd-numbered-list mb-0">
                                @foreach($service['pengecualian'] as $exc)
                                    <li>{{ $exc }}</li>
                                @endforeach
                            </ol>
                        </section>
                    </div>
                </div>

                {{-- Alur & Infografis Pelayanan (Lightbox) --}}
                <section class="card border rounded-3 p-4 mb-4" aria-label="Alur dan infografis pelayanan">
                    <div class="mb-3">
                        <h2 class="h5 fw-bold mb-1">Alur &amp; Panduan Visual Pelayanan</h2>
                        <p class="small text-muted mb-0">Klik gambar di bawah untuk memperbesar rincian materi dan alur pelayanan.</p>
                    </div>

                    <div class="row g-3">
                        @foreach($service['infografis'] as $idx => $img)
                            <div class="col-sm-6">
                                <button type="button"
                                        class="bpd-org-chart-btn text-start h-100"
                                        data-bs-toggle="modal"
                                        data-bs-target="#layananPajakLightboxModal"
                                        data-src="{{ $img['src'] }}"
                                        data-title="{{ $img['title'] }}"
                                        aria-label="Perbesar gambar: {{ $img['title'] }}">
                                    <img src="{{ $img['src'] }}"
                                         alt="{{ $img['title'] }}"
                                         class="img-fluid w-100 d-block"
                                         width="640"
                                         height="360"
                                         @if($idx === 0) fetchpriority="high" @else loading="lazy" @endif>
                                    <div class="p-2 px-3 bg-light border-top small fw-semibold text-dark d-flex justify-content-between align-items-center">
                                        <span>{{ $img['title'] }}</span>
                                        <i class="bi bi-zoom-in text-muted ms-2" aria-hidden="true"></i>
                                    </div>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Kartu Aksi Cepat --}}
                <section class="card border rounded-3 p-4 bg-light">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div>
                            <h2 class="h5 fw-bold mb-1">Perlu Bantuan Pengurusan Lebih Lanjut?</h2>
                            <p class="small text-muted mb-0">Hubungi Call Center <strong>(0511) 5910591</strong> atau kunjungi kantor UPPD Samsat se-Kalimantan Selatan.</p>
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

    <div class="modal fade" id="layananPajakLightboxModal" tabindex="-1" aria-labelledby="layananPajakLightboxTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content rounded-3 overflow-hidden border shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="layananPajakLightboxTitle">Pratinjau Materi Pelayanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup perbesaran gambar"></button>
                </div>
                <div class="modal-body bg-light text-center p-2 p-md-3" style="overflow: auto; max-height: 82vh;">
                    <img id="layananPajakLightboxImg" src="" alt="" class="img-fluid rounded-2">
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const lpModal = document.getElementById('layananPajakLightboxModal');
    if (lpModal) {
        lpModal.addEventListener('show.bs.modal', event => {
            const btn = event.relatedTarget;
            if (!btn) return;
            const title = btn.getAttribute('data-title') || 'Pratinjau Materi Pelayanan';
            document.getElementById('layananPajakLightboxTitle').textContent = title;
            const img = document.getElementById('layananPajakLightboxImg');
            img.src = btn.getAttribute('data-src') || '';
            img.alt = title;
        });
    }
</script>
@endpush
