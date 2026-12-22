@extends('layouts.frontend')

@section('title', 'Direktori Layanan Samsat')

@section('content')
    <div class="container bpd-subpage-container">
        <form action="{{ route('services.index') }}" method="GET" class="card border rounded-3 p-3 p-md-4 mb-4">
            <div class="d-flex flex-column flex-sm-row gap-2">
                <label for="serviceSearchInput" class="visually-hidden">Cari layanan Samsat</label>
                <input id="serviceSearchInput" type="text" name="q" value="{{ $search }}" class="form-control bg-light" placeholder="Cari nama layanan (misal: Samsat Keliling, E-Samsat, Galuh, Kedai Samsat)...">
                <div class="d-flex gap-2 flex-shrink-0">
                    <button class="btn btn-bpd-primary px-4 flex-grow-1" type="submit">
                        <i class="bi bi-search me-1" aria-hidden="true"></i> Cari
                    </button>
                    @if($search !== '')
                        <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <h1 class="h5 fw-bold mb-0">Layanan Samsat ({{ $samsatServices->count() }})</h1>

            <a href="{{ route('uppd.index') }}" class="btn btn-outline-dark btn-sm px-3 align-self-start align-self-md-auto">
                <i class="bi bi-geo-alt me-1" aria-hidden="true"></i> Lihat Lokasi UPPD Samsat
            </a>
        </div>

        @if($samsatServices->isEmpty())
            <div class="alert alert-info rounded-3 p-4 text-center">
                <i class="bi bi-info-circle fs-3 d-block mb-2" aria-hidden="true"></i>
                Layanan Samsat tidak ditemukan untuk kata kunci <strong>{{ $search }}</strong>.
            </div>
        @else
            <div class="row g-3 g-lg-4">
                @foreach($samsatServices as $service)
                    <div class="col-md-6 col-lg-4">
                        <div class="bpd-service-card d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="bpd-service-icon mb-0 flex-shrink-0" aria-hidden="true">
                                    <i class="{{ $service->icon }}"></i>
                                </div>
                                <h2 class="h6 mb-0">{{ $service->name }}</h2>
                            </div>
                            <p class="flex-grow-1">{{ $service->short_description }}</p>
                            @if($service->detail_url)
                                <div class="mt-3 pt-2 border-top">
                                    <a href="{{ $service->detail_url }}"
                                       @if($service->is_external_detail_url) target="_blank" rel="noopener noreferrer" @endif
                                       class="text-decoration-none fw-semibold small bpd-text-accent d-inline-flex align-items-center">
                                        Lihat Detail Layanan <i class="bi bi-arrow-right-short" aria-hidden="true"></i>
                                    </a>
                                </div>
                            @elseif($service->detail_content)
                                <div class="mt-3 pt-2 border-top">
                                    <button type="button"
                                        class="btn btn-link p-0 text-decoration-none fw-semibold small bpd-text-accent"
                                        data-bs-toggle="modal"
                                        data-bs-target="#serviceDetailModal"
                                        data-title="{{ $service->name }}"
                                        data-desc="{{ $service->detail_content }}">
                                        Lihat Detail Layanan <i class="bi bi-arrow-right-short" aria-hidden="true"></i>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="modal fade" id="serviceDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3 border shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="serviceModalTitle">Detail Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup jendela detail layanan"></button>
                </div>
                <div class="modal-body pt-2">
                    <p id="serviceModalDesc" class="text-muted mb-0"></p>
                </div>
                <div class="modal-footer border-0">
                    <a href="{{ route('uppd.index') }}" class="btn btn-bpd-indigo btn-sm">Lihat Lokasi UPPD</a>
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const serviceModal = document.getElementById('serviceDetailModal');
    if (serviceModal) {
        serviceModal.addEventListener('show.bs.modal', event => {
            const btn = event.relatedTarget;
            if (!btn) return;
            document.getElementById('serviceModalTitle').textContent = btn.getAttribute('data-title') || 'Detail Layanan';
            document.getElementById('serviceModalDesc').textContent = btn.getAttribute('data-desc') || '';
        });
    }
</script>
@endpush
