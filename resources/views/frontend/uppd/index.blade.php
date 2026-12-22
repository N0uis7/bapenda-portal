@extends('layouts.frontend')

@section('title', 'Direktori UPPD / Samsat')

@section('content')
    <div class="container bpd-subpage-container">

        <form action="{{ route('uppd.index') }}" method="GET" class="bpd-uppd-panel p-4 mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="uppdSearchInput" class="form-label small fw-semibold">Cari Nama UPPD / Alamat / Layanan</label>
                    <input id="uppdSearchInput" type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Misal: Banjarbaru, Samsat Keliling, Galuh...">
                </div>
                <div class="col-md-4">
                    <label for="uppdRegencySelect" class="form-label small fw-semibold">Filter Kabupaten / Kota</label>
                    <select id="uppdRegencySelect" name="regency" class="form-select">
                        <option value="">-- Semua Kabupaten/Kota --</option>
                        @foreach($regencies as $reg)
                            <option value="{{ $reg }}" {{ request('regency') === $reg ? 'selected' : '' }}>{{ $reg }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-bpd-primary flex-grow-1"><i class="bi bi-funnel me-1" aria-hidden="true"></i> Filter</button>
                    <a href="{{ route('uppd.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </div>
        </form>

        @if($uppds->isEmpty())
            <div class="alert alert-info rounded-3 p-4 text-center">
                Data UPPD tidak ditemukan untuk kriteria pencarian tersebut.
            </div>
        @else
            <div class="row g-4">
                @foreach($uppds as $uppd)
                    <div class="col-md-6">
                        <div class="bpd-uppd-card d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-baseline gap-2 mb-2">
                                <span class="bpd-uppd-dir-regency">{{ $uppd->regency }}</span>
                                <span class="bpd-uppd-dir-code">{{ $uppd->code }}</span>
                            </div>
                            <h2 class="h5 fw-bold text-dark mb-2">
                                @if(isset($codeToSlug[$uppd->code]))
                                    <a href="{{ route('uppd.show', $codeToSlug[$uppd->code]) }}" class="text-dark text-decoration-none">
                                        {{ $uppd->name }}
                                    </a>
                                @else
                                    {{ $uppd->name }}
                                @endif
                            </h2>
                            <p class="small text-muted mb-2">
                                <i class="bi bi-geo-alt-fill text-secondary me-1" aria-hidden="true"></i> {{ $uppd->address }}
                            </p>
                            <p class="small text-dark mb-2">
                                <i class="bi bi-clock-fill text-secondary me-1" aria-hidden="true"></i> <strong>Jam Layanan:</strong> {{ $uppd->operational_hours }}
                            </p>
                            <div class="d-flex flex-wrap gap-3 small text-muted mb-3">
                                @if($uppd->phone)
                                    <span><i class="bi bi-telephone-fill text-secondary me-1" aria-hidden="true"></i>{{ $uppd->phone }}</span>
                                @endif
                                @if($uppd->email)
                                    <span><i class="bi bi-envelope-fill text-secondary me-1" aria-hidden="true"></i>{{ $uppd->email }}</span>
                                @endif
                            </div>

                            @if(count($uppd->services_array) > 0)
                                <div class="pt-3 border-top mb-3">
                                    <div class="small fw-semibold mb-2 text-dark">Layanan Tersedia:</div>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($uppd->services_array as $svc)
                                            <span class="badge bg-light text-dark border fw-normal">{{ $svc }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="mt-auto pt-3 border-top">
                                <button type="button"
                                        class="btn btn-bpd-indigo btn-sm w-100"
                                        data-bs-toggle="modal"
                                        data-bs-target="#uppdMapModal"
                                        data-name="{{ $uppd->name }}"
                                        data-address="{{ $uppd->address }}"
                                        data-phone="{{ $uppd->phone ?: '-' }}"
                                        data-embed="{{ $uppd->google_maps_embed_url }}"
                                        data-external="{{ $uppd->google_maps_url }}">
                                    <i class="bi bi-map me-1" aria-hidden="true"></i> Lihat Peta
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="modal fade" id="uppdMapModal" tabindex="-1" aria-labelledby="uppdMapModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-3 overflow-hidden border shadow">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="uppdMapModalTitle">Lokasi UPPD Samsat</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup pratinjau peta UPPD"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="p-3 bg-light border-bottom small">
                        <div class="mb-1 text-dark">
                            <i class="bi bi-geo-alt-fill text-danger me-1" aria-hidden="true"></i>
                            <span id="uppdMapAddress">-</span>
                        </div>
                        <div class="text-muted">
                            <i class="bi bi-telephone-fill text-success me-1" aria-hidden="true"></i>
                            Telepon: <strong id="uppdMapPhone">-</strong>
                        </div>
                    </div>
                    <div class="bg-light">
                        <iframe id="uppdMapIframe"
                                title="Peta Lokasi Unit UPPD Samsat"
                                src=""
                                width="100%"
                                height="380"
                                style="border: 0; display: block;"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen></iframe>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <a id="uppdMapExternalLink" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-bpd-primary btn-sm">
                        Buka di Google Maps <i class="bi bi-box-arrow-up-right ms-1" aria-hidden="true"></i>
                    </a>
                    <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const uppdMapModal = document.getElementById('uppdMapModal');
    if (uppdMapModal) {
        const titleEl = document.getElementById('uppdMapModalTitle');
        const addrEl = document.getElementById('uppdMapAddress');
        const phoneEl = document.getElementById('uppdMapPhone');
        const iframeEl = document.getElementById('uppdMapIframe');
        const extLinkEl = document.getElementById('uppdMapExternalLink');

        uppdMapModal.addEventListener('show.bs.modal', event => {
            const btn = event.relatedTarget;
            if (!btn) return;
            const name = btn.getAttribute('data-name') || 'Lokasi UPPD Samsat';
            titleEl.textContent = name;
            addrEl.textContent = btn.getAttribute('data-address') || '-';
            phoneEl.textContent = btn.getAttribute('data-phone') || '-';
            iframeEl.title = 'Peta Lokasi ' + name;
            iframeEl.src = btn.getAttribute('data-embed') || '';
            extLinkEl.href = btn.getAttribute('data-external') || '#';
        });

        uppdMapModal.addEventListener('hidden.bs.modal', () => {
            iframeEl.src = '';
        });
    }
</script>
@endpush
