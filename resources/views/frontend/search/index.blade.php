@extends('layouts.frontend')

@section('title', $query !== '' ? 'Pencarian: ' . $query : 'Pencarian Portal')

@section('content')
    <div class="container bpd-subpage-container py-4">
        <nav aria-label="Breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pencarian</li>
            </ol>
        </nav>

        <div class="card border rounded-3 p-3 p-md-4 mb-4">
            <form action="{{ route('search.index') }}" method="GET" role="search" aria-label="Pencarian ulang portal Bapenda">
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <label for="searchPageInput" class="visually-hidden">Kata kunci pencarian</label>
                    <input id="searchPageInput"
                           type="search"
                           name="q"
                           value="{{ $query }}"
                           maxlength="100"
                           class="form-control bg-light"
                           placeholder="Cari berita, PKB, BBNKB, Samsat Keliling, UPPD, atau dokumen PPID...">
                    <div class="d-flex gap-2 flex-shrink-0">
                        <button class="btn btn-bpd-primary px-4 flex-grow-1" type="submit">
                            <i class="bi bi-search me-1" aria-hidden="true"></i> Cari
                        </button>
                        @if($query !== '')
                            <a href="{{ route('search.index') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </div>
            </form>

            @if($query !== '')
                <div class="mt-3 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <p class="mb-0 small text-muted">
                        Ditemukan <strong class="text-dark">{{ $totalResults }}</strong> hasil untuk kata kunci
                        <strong class="text-dark">"{{ $query }}"</strong>
                    </p>
                </div>
            @endif
        </div>

        @if($query === '')
            <div class="card border rounded-3 p-4 p-md-5 text-center">
                <div class="mx-auto mb-3 text-primary" style="font-size: 2.25rem;">
                    <i class="bi bi-search" aria-hidden="true"></i>
                </div>
                <h1 class="h5 fw-bold mb-2">Cari Informasi di Portal Bapenda Kalsel</h1>
                <p class="text-muted small mb-4">
                    Masukkan kata kunci pada kolom pencarian di atas atau pilih topik populer berikut:
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    @foreach($suggestions as $keyword)
                        <a href="{{ route('search.index', ['q' => $keyword]) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            <i class="bi bi-search me-1" aria-hidden="true"></i>{{ $keyword }}
                        </a>
                    @endforeach
                </div>
            </div>
        @elseif($totalResults === 0)
            <div class="card border rounded-3 p-4 p-md-5 text-center">
                <div class="mx-auto mb-3 text-muted" style="font-size: 2.25rem;">
                    <i class="bi bi-folder-x" aria-hidden="true"></i>
                </div>
                <h1 class="h5 fw-bold mb-2">Hasil Tidak Ditemukan</h1>
                <p class="text-muted small mb-4">
                    Tidak ada konten yang cocok dengan kata kunci <strong>"{{ $query }}"</strong>. Coba gunakan kata kunci yang lebih singkat atau pilih saran berikut:
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    @foreach($suggestions as $keyword)
                        <a href="{{ route('search.index', ['q' => $keyword]) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            {{ $keyword }}
                        </a>
                    @endforeach
                </div>
            </div>
        @else
            @php
                $beritaItems = $groups['berita'];
                $pajakLayananItems = $groups['pajak_layanan'];
                $uppdItems = $groups['uppd'];
                $dataPpidItems = $groups['data_ppid'];
            @endphp

            <ul class="nav nav-pills bpd-pill-tabs gap-2 mb-4" id="searchFilterTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold active"
                            id="tab-semua"
                            data-bs-toggle="pill"
                            data-bs-target="#pane-semua"
                            type="button"
                            role="tab"
                            aria-controls="pane-semua"
                            aria-selected="true">
                        Semua ({{ $totalResults }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold"
                            id="tab-berita"
                            data-bs-toggle="pill"
                            data-bs-target="#pane-berita"
                            type="button"
                            role="tab"
                            aria-controls="pane-berita"
                            aria-selected="false">
                        Berita &amp; Video ({{ $beritaItems->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold"
                            id="tab-pajak"
                            data-bs-toggle="pill"
                            data-bs-target="#pane-pajak"
                            type="button"
                            role="tab"
                            aria-controls="pane-pajak"
                            aria-selected="false">
                        Pajak &amp; Layanan ({{ $pajakLayananItems->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold"
                            id="tab-uppd"
                            data-bs-toggle="pill"
                            data-bs-target="#pane-uppd"
                            type="button"
                            role="tab"
                            aria-controls="pane-uppd"
                            aria-selected="false">
                        UPPD / Samsat ({{ $uppdItems->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold"
                            id="tab-data-ppid"
                            data-bs-toggle="pill"
                            data-bs-target="#pane-data-ppid"
                            type="button"
                            role="tab"
                            aria-controls="pane-data-ppid"
                            aria-selected="false">
                        Data &amp; PPID ({{ $dataPpidItems->count() }})
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="searchFilterContent">
                <div class="tab-pane fade show active" id="pane-semua" role="tabpanel" aria-labelledby="tab-semua">
                    @foreach([
                        ['title' => 'Pajak & Layanan Samsat', 'items' => $pajakLayananItems],
                        ['title' => 'UPPD / Samsat', 'items' => $uppdItems],
                        ['title' => 'Berita & Video', 'items' => $beritaItems],
                        ['title' => 'Data & PPID', 'items' => $dataPpidItems],
                    ] as $sectionGroup)
                        @if($sectionGroup['items']->isNotEmpty())
                            <section class="mb-4">
                                <h2 class="h6 fw-bold text-uppercase text-muted mb-3">{{ $sectionGroup['title'] }}</h2>
                                <div class="row g-3">
                                    @foreach($sectionGroup['items'] as $item)
                                        <div class="col-md-6">
                                            <a href="{{ $item['url'] }}" class="bpd-search-card d-block p-3 h-100 text-decoration-none text-reset">
                                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                                    <span class="badge {{ $item['badge_class'] }}">{{ $item['badge'] }}</span>
                                                    @if($item['meta'] !== '')
                                                        <small class="text-muted text-truncate">{{ $item['meta'] }}</small>
                                                    @endif
                                                </div>
                                                <h3 class="h6 fw-bold text-dark mb-1">{{ $item['title'] }}</h3>
                                                @if($item['snippet'] !== '')
                                                    <p class="small text-muted mb-0">{{ $item['snippet'] }}</p>
                                                @endif
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </section>
                        @endif
                    @endforeach
                </div>

                @foreach([
                    ['id' => 'pane-berita', 'tab' => 'tab-berita', 'label' => 'Berita & Video', 'items' => $beritaItems],
                    ['id' => 'pane-pajak', 'tab' => 'tab-pajak', 'label' => 'Pajak & Layanan', 'items' => $pajakLayananItems],
                    ['id' => 'pane-uppd', 'tab' => 'tab-uppd', 'label' => 'UPPD / Samsat', 'items' => $uppdItems],
                    ['id' => 'pane-data-ppid', 'tab' => 'tab-data-ppid', 'label' => 'Data & PPID', 'items' => $dataPpidItems],
                ] as $tabPane)
                    <div class="tab-pane fade" id="{{ $tabPane['id'] }}" role="tabpanel" aria-labelledby="{{ $tabPane['tab'] }}">
                        @if($tabPane['items']->isEmpty())
                            <div class="card border rounded-3 p-4 text-center text-muted small">
                                Tidak ada hasil pada kategori {{ $tabPane['label'] }} untuk kata kunci "{{ $query }}".
                            </div>
                        @else
                            <div class="row g-3">
                                @foreach($tabPane['items'] as $item)
                                    <div class="col-md-6">
                                        <a href="{{ $item['url'] }}" class="bpd-search-card d-block p-3 h-100 text-decoration-none text-reset">
                                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                                <span class="badge {{ $item['badge_class'] }}">{{ $item['badge'] }}</span>
                                                @if($item['meta'] !== '')
                                                    <small class="text-muted text-truncate">{{ $item['meta'] }}</small>
                                                @endif
                                            </div>
                                            <h3 class="h6 fw-bold text-dark mb-1">{{ $item['title'] }}</h3>
                                            @if($item['snippet'] !== '')
                                                <p class="small text-muted mb-0">{{ $item['snippet'] }}</p>
                                            @endif
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
