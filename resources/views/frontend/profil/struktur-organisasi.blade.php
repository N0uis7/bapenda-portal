@extends('layouts.frontend')

@section('title', 'Struktur Organisasi')

@section('content')
    <div class="container bpd-subpage-container">
        <section class="card border rounded-3 p-3 p-md-4 mb-5" aria-label="Bagan Struktur Organisasi">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-1">Bagan Struktur Organisasi</h2>
                    <p class="small text-muted mb-0">Klik gambar bagan atau tombol di samping untuk memperbesar tampilan agar rincian jabatan terbaca jelas.</p>
                </div>
                <button type="button"
                        class="btn btn-bpd-indigo btn-sm px-3"
                        data-bs-toggle="modal"
                        data-bs-target="#strukturLightboxModal">
                    <i class="bi bi-zoom-in me-1" aria-hidden="true"></i> Perbesar Bagan
                </button>
            </div>

            <button type="button"
                    class="bpd-org-chart-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#strukturLightboxModal"
                    aria-label="Perbesar gambar bagan struktur organisasi Bapenda Provinsi Kalimantan Selatan">
                <img src="{{ $baganImage }}"
                     alt="Bagan Struktur Organisasi Badan Pendapatan Daerah Provinsi Kalimantan Selatan"
                     class="img-fluid rounded-2 w-100"
                     width="1200"
                     height="720"
                     fetchpriority="high">
            </button>
        </section>

        <section aria-label="Tugas Pokok dan Fungsi Unsur Jabatan">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
                <div>
                    <h2 class="bpd-section-title">Tugas Pokok dan Fungsi Unsur Jabatan</h2>
                    <p class="text-muted mb-0">Pilih unit kerja pada panel kiri untuk melihat rincian tugas pokok, uraian tugas, dan fungsinya.</p>
                </div>
                <a href="{{ route('profil.tupoksi') }}" class="btn btn-outline-dark btn-sm px-3">
                    Tupoksi Lengkap Bapenda <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                </a>
            </div>

            <div class="row g-4 bpd-split-tupoksi">
                <div class="col-lg-4">
                    <div class="bpd-split-nav" role="tablist" aria-label="Pilihan unit jabatan Bapenda Kalsel">
                        @foreach($units as $idx => $unit)
                            <button type="button"
                                    class="bpd-split-btn {{ $idx === 0 ? 'active' : '' }}"
                                    id="tab-{{ $unit['id'] }}"
                                    data-bs-toggle="tab"
                                    data-bs-target="#pane-{{ $unit['id'] }}"
                                    role="tab"
                                    aria-controls="pane-{{ $unit['id'] }}"
                                    aria-selected="{{ $idx === 0 ? 'true' : 'false' }}">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                    <span class="bpd-split-num">{{ $unit['num'] }}</span>
                                    <span class="badge bpd-split-badge">{{ $unit['badge'] }}</span>
                                </div>
                                <div class="fw-bold text-dark bpd-split-title">{{ $unit['title'] }}</div>
                                <div class="small text-muted">{{ $unit['official'] }}</div>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="tab-content bpd-split-panel">
                        @foreach($units as $idx => $unit)
                            <div class="tab-pane fade {{ $idx === 0 ? 'show active' : '' }}"
                                 id="pane-{{ $unit['id'] }}"
                                 role="tabpanel"
                                 aria-labelledby="tab-{{ $unit['id'] }}">
                                <div class="card border rounded-3 p-4 h-100">
                                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 pb-3 mb-3 border-bottom">
                                        <div>
                                            <span class="badge bpd-cat-badge mb-2">{{ $unit['badge'] }}</span>
                                            <h3 class="h5 fw-bold mb-1">{{ $unit['title'] }}</h3>
                                            <p class="small text-muted mb-0">{{ $unit['official'] }}</p>
                                        </div>
                                        <a href="{{ $unit['route'] }}" class="btn btn-bpd-primary btn-sm px-3">
                                            {{ $unit['route_label'] }} <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                                        </a>
                                    </div>

                                    <div class="bpd-tupoksi-lead p-3 rounded-2 mb-4">
                                        <div class="small fw-bold text-uppercase mb-1" style="color: var(--bpd-indigo); letter-spacing: 0.04em;">Tugas Pokok</div>
                                        <p class="mb-0 text-dark small">{{ $unit['tugas_pokok'] }}</p>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="bpd-bento-card h-100">
                                                <div class="bpd-bento-accent indigo"></div>
                                                <h4 class="h6 fw-bold mb-3">Uraian Tugas</h4>
                                                <ol class="bpd-numbered-list mb-0">
                                                    @foreach($unit['uraian'] as $item)
                                                        <li>{{ $item }}</li>
                                                    @endforeach
                                                </ol>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="bpd-bento-card h-100">
                                                <div class="bpd-bento-accent orange"></div>
                                                <h4 class="h6 fw-bold mb-3">Fungsi &amp; Unsur Terkait</h4>
                                                <ol class="bpd-numbered-list mb-0">
                                                    @foreach($unit['fungsi'] as $item)
                                                        <li>{{ $item }}</li>
                                                    @endforeach
                                                </ol>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="modal fade" id="strukturLightboxModal" tabindex="-1" aria-labelledby="strukturLightboxTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content rounded-3 overflow-hidden border shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="strukturLightboxTitle">Bagan Struktur Organisasi Bapenda Provinsi Kalimantan Selatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup perbesaran bagan struktur organisasi"></button>
                </div>
                <div class="modal-body bg-light text-center p-2 p-md-3" style="overflow: auto; max-height: 82vh;">
                    <img src="{{ $baganImage }}"
                         alt="Bagan Struktur Organisasi Bapenda Provinsi Kalimantan Selatan ukuran penuh"
                         class="img-fluid rounded-2">
                </div>
            </div>
        </div>
    </div>
@endsection
