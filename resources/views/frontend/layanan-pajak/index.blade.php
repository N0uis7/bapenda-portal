@extends('layouts.frontend')

@section('title', 'Layanan Pajak Lainnya')

@section('content')
    <div class="container bpd-subpage-container">
        <div class="row g-4">
            @foreach($services as $item)
                <div class="col-md-6">
                    <article class="bpd-pajak-card h-100 d-flex flex-column">
                        <a href="{{ route($item['route_name']) }}" aria-label="Buka panduan {{ $item['name'] }}">
                            <img src="{{ $item['cover'] }}"
                                 alt="{{ $item['name'] }}"
                                 class="bpd-pajak-thumb"
                                 width="640"
                                 height="360"
                                 loading="lazy">
                        </a>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="bpd-pajak-icon" aria-hidden="true"><i class="{{ $item['icon'] }}"></i></span>
                                <span class="badge bpd-cat-badge">{{ $item['short_name'] }}</span>
                            </div>
                            <h2 class="h4 fw-bold mb-2">
                                <a href="{{ route($item['route_name']) }}" class="text-decoration-none text-dark">{{ $item['name'] }}</a>
                            </h2>
                            <p class="small text-muted mb-3 flex-grow-1">{{ $item['deskripsi'] }}</p>

                            <div class="p-3 rounded-2 bg-light border small mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Tarif Pajak</span>
                                    <strong class="text-dark">{{ $item['tarif_highlight'] }}</strong>
                                </div>
                            </div>

                            <a href="{{ route($item['route_name']) }}" class="btn btn-bpd-indigo btn-sm w-100">
                                Lihat Alur &amp; Ketentuan Pelayanan <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <section class="card border rounded-3 p-4 mt-5 bg-light" aria-label="Informasi kontak dan direktori UPPD">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <h2 class="h5 fw-bold mb-1">Butuh Konsultasi atau Pengurusan Pajak Alat Berat &amp; Air Permukaan?</h2>
                    <p class="small text-muted mb-0">Hubungi Call Center resmi Bapenda Kalsel di <strong>(0511) 5910591</strong> atau kunjungi kantor UPPD Samsat terdekat di wilayah Anda.</p>
                </div>
                <div class="col-lg-4 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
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
@endsection
