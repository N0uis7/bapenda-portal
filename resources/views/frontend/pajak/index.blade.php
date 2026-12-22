@extends('layouts.frontend')

@section('title', 'Pajak Daerah Provinsi Kalimantan Selatan')

@section('content')
    <div class="container bpd-subpage-container">
        <div class="row g-4">
            @foreach($taxes as $item)
                <div class="col-md-6 col-lg-4">
                    <article class="bpd-pajak-card h-100 d-flex flex-column">
                        <a href="{{ route($item['route_name']) }}" aria-label="Pelajari ketentuan {{ $item['name'] }}">
                            <img src="{{ $item['image'] }}"
                                 alt="{{ $item['name'] }}"
                                 class="bpd-pajak-thumb"
                                 width="512"
                                 height="224"
                                 loading="lazy">
                        </a>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="bpd-pajak-icon" aria-hidden="true"><i class="{{ $item['icon'] }}"></i></span>
                                <span class="badge bpd-cat-badge">{{ $item['short_name'] }}</span>
                            </div>
                            <h2 class="h5 fw-bold mb-2">
                                <a href="{{ route($item['route_name']) }}" class="text-decoration-none text-dark">{{ $item['name'] }}</a>
                            </h2>
                            <p class="small text-muted mb-3 flex-grow-1">{{ $item['ringkasan'] }}</p>

                            <div class="p-2 rounded-2 bg-light border small mb-3">
                                <span class="text-muted d-block" style="font-size: 0.72rem;">Tarif Utama</span>
                                <strong class="text-dark">{{ $item['highlight_rate'] }}</strong>
                            </div>

                            <a href="{{ route($item['route_name']) }}" class="btn btn-bpd-indigo btn-sm w-100">
                                Lihat Ketentuan &amp; Tarif <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <div class="card border rounded-3 p-4 mt-5 bg-light">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <h2 class="h5 fw-bold mb-1">Perlu Membayar Pajak Kendaraan atau Konsultasi Tatap Muka?</h2>
                    <p class="small text-muted mb-0">Temukan alamat, jam layanan, dan lokasi peta seluruh 14 unit UPPD Samsat se-Kalimantan Selatan.</p>
                </div>
                <div class="col-lg-4 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('uppd.index') }}" class="btn btn-bpd-primary btn-sm px-3">
                        <i class="bi bi-geo-alt me-1" aria-hidden="true"></i> Direktori UPPD Samsat
                    </a>
                    <a href="{{ route('layanan_samsat.show', 'pelayanan-kesamsatan') }}" class="btn btn-outline-dark btn-sm px-3">
                        Kanal Layanan Samsat
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
