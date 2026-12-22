@extends('layouts.frontend')

@section('title', $tax['name'])

@section('content')
    <div class="container bpd-subpage-container">
        {{-- Mobile Quick-Switch Horizontal Bar --}}
        <nav class="d-lg-none mb-4" aria-label="Pilih jenis pajak daerah">
            <div class="bpd-pajak-mobile-nav">
                <a href="{{ route('pajak.index') }}" class="bpd-pajak-chip">
                    <i class="bi bi-grid me-1" aria-hidden="true"></i> Semua Pajak
                </a>
                @foreach($taxes as $navItem)
                    <a href="{{ route($navItem['route_name']) }}"
                       class="bpd-pajak-chip {{ $navItem['slug'] === $tax['slug'] ? 'active' : '' }}"
                       @if($navItem['slug'] === $tax['slug']) aria-current="page" @endif>
                        <i class="{{ $navItem['icon'] }} me-1" aria-hidden="true"></i> {{ $navItem['short_name'] }}
                    </a>
                @endforeach
            </div>
        </nav>

        <div class="row g-4">
            {{-- Desktop Sticky Quick-Switch Sidebar --}}
            <div class="col-lg-3 d-none d-lg-block">
                <aside class="bpd-pajak-sticky card border rounded-3 p-3" aria-label="Navigasi cepat 7 jenis pajak daerah">
                    <h2 class="h6 fw-bold px-2 mb-2 text-dark">Jenis Pajak Daerah</h2>
                    <nav class="nav flex-column bpd-profil-nav gap-1">
                        <a href="{{ route('pajak.index') }}" class="nav-link">
                            <i class="bi bi-grid me-2" aria-hidden="true"></i> Ikhtisar Pajak Daerah
                        </a>
                        <div class="border-top my-1"></div>
                        @foreach($taxes as $navItem)
                            <a href="{{ route($navItem['route_name']) }}"
                               class="nav-link {{ $navItem['slug'] === $tax['slug'] ? 'active' : '' }}"
                               @if($navItem['slug'] === $tax['slug']) aria-current="page" @endif>
                                <i class="{{ $navItem['icon'] }} me-2" aria-hidden="true"></i>
                                <span>{{ $navItem['short_name'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </aside>
            </div>

            <div class="col-lg-9">
                {{-- Banner --}}
                <div class="card border rounded-3 overflow-hidden mb-4">
                    <img src="{{ $tax['image'] }}"
                         alt="Banner {{ $tax['name'] }}"
                         class="w-100 bpd-pajak-banner"
                         width="1024"
                         height="448"
                         fetchpriority="high">
                </div>

                {{-- Ringkasan & Tarif Utama (Highlight Box) --}}
                <section class="bpd-pajak-highlight p-4 rounded-3 mb-4" aria-label="Ringkasan dan tarif utama">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-7">
                            <span class="badge bpd-cat-badge mb-2">Ringkasan &amp; Tarif Utama</span>
                            <h2 class="h4 fw-bold mb-1">{{ $tax['highlight_rate'] }}</h2>
                            <p class="small text-muted mb-0">
                                <strong>Masa Pajak:</strong> {{ $tax['masa_pajak'] }}
                            </p>
                        </div>
                        <div class="col-md-5 text-md-end">
                            <a href="{{ route('uppd.index') }}" class="btn btn-bpd-primary btn-sm px-3">
                                <i class="bi bi-geo-alt me-1" aria-hidden="true"></i> Lokasi UPPD Samsat
                            </a>
                        </div>
                    </div>
                </section>

                {{-- Dasar Hukum --}}
                <section class="card border rounded-3 p-4 mb-4">
                    <h2 class="h5 fw-bold mb-2">
                        <i class="bi bi-journal-bookmark me-2 text-primary" aria-hidden="true"></i>Dasar Hukum
                    </h2>
                    <p class="text-dark mb-0 small">{{ $tax['dasar_hukum'] }}</p>
                </section>

                {{-- Objek, Pengecualian & Subjek/Wajib Pajak --}}
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <section class="bpd-bento-card h-100">
                            <div class="bpd-bento-accent indigo"></div>
                            <h2 class="h5 fw-bold mb-3">Objek Pajak</h2>
                            <p class="small text-dark mb-3">{{ $tax['objek'] }}</p>

                            @if(!empty($tax['pengecualian']))
                                <h3 class="h6 fw-bold mb-2">Pengecualian Objek Pajak</h3>
                                <ol class="bpd-numbered-list mb-0">
                                    @foreach($tax['pengecualian'] as $exc)
                                        <li>{{ $exc }}</li>
                                    @endforeach
                                </ol>
                            @endif
                        </section>
                    </div>

                    <div class="col-md-6">
                        <section class="bpd-bento-card h-100">
                            <div class="bpd-bento-accent orange"></div>
                            <h2 class="h5 fw-bold mb-3">Subjek &amp; Wajib Pajak</h2>
                            <div class="mb-3">
                                <div class="small fw-bold text-dark mb-1">Subjek Pajak</div>
                                <p class="small text-muted mb-0">{{ $tax['subjek'] }}</p>
                            </div>
                            <div>
                                <div class="small fw-bold text-dark mb-1">Wajib Pajak</div>
                                <p class="small text-muted mb-0">{{ $tax['wajib_pajak'] }}</p>
                            </div>
                        </section>
                    </div>
                </div>

                {{-- Tabel Rincian / Ketentuan Perhitungan & Tarif --}}
                <section class="card border rounded-3 p-4 mb-4">
                    <h2 class="h5 fw-bold mb-3">Ketentuan Perhitungan &amp; Tarif</h2>

                    @if(!empty($tax['dasar_pengenaan']))
                        <h3 class="h6 fw-bold mb-2">Dasar Pengenaan Pajak</h3>
                        <ol class="bpd-numbered-list mb-4">
                            @foreach($tax['dasar_pengenaan'] as $dp)
                                <li>{{ $dp }}</li>
                            @endforeach
                        </ol>
                    @endif

                    <h3 class="h6 fw-bold mb-2">Rincian Tarif</h3>
                    <div class="table-responsive mb-3">
                        <table class="table table-bordered align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Kategori / Ketentuan</th>
                                    <th style="width: 24%;">Besaran Tarif</th>
                                    <th style="width: 34%;">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tax['tarif_table'] as $row)
                                    <tr>
                                        <td class="fw-semibold text-dark">{{ $row['kategori'] }}</td>
                                        <td><span class="badge bpd-cat-badge fs-6">{{ $row['tarif'] }}</span></td>
                                        <td class="text-muted">{{ $row['keterangan'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if(!empty($tax['catatan']))
                        <div class="p-3 rounded-2 bg-light border small">
                            <strong class="d-block mb-1 text-dark">Ketentuan Tambahan:</strong>
                            <ul class="mb-0 ps-3 text-muted">
                                @foreach($tax['catatan'] as $note)
                                    <li>{{ $note }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </section>

                {{-- Aksi Cepat UPPD --}}
                <section class="card border rounded-3 p-4 bg-light">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div>
                            <h2 class="h5 fw-bold mb-1">Butuh Layanan atau Pembayaran Pajak Daerah?</h2>
                            <p class="small text-muted mb-0">Cek alamat, jam layanan, dan peta seluruh 14 UPPD Samsat se-Kalimantan Selatan.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('uppd.index') }}" class="btn btn-bpd-indigo btn-sm px-3">
                                <i class="bi bi-geo-alt me-1" aria-hidden="true"></i> Buka Direktori UPPD
                            </a>
                            <a href="{{ route('layanan_samsat.show', 'pelayanan-kesamsatan') }}" class="btn btn-outline-secondary btn-sm px-3">
                                Layanan Samsat
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
