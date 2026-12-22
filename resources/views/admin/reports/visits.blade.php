@extends('layouts.admin')

@section('title', 'Laporan Statistik Kunjungan & Hits')
@section('page-title', 'Laporan Statistik Kunjungan & Hits Pengunjung')

@section('content')
    <div class="card-admin p-3 mb-3 no-print">
        <form action="{{ route('admin.reports.visits') }}" method="GET" class="row g-2 align-items-end filter-form">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-6 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i> Tampilkan</button>
                <a href="{{ route('admin.reports.visits', ['start_date' => '', 'end_date' => '']) }}" class="btn btn-sm btn-outline-secondary">Semua Periode</a>
                <a href="{{ route('admin.reports.visits', array_merge(request()->query(), ['start_date' => $startDate, 'end_date' => $endDate, 'export_pdf' => 1])) }}" class="btn btn-sm btn-danger">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </a>
                <button type="button" onclick="window.print()" class="btn btn-sm btn-dark"><i class="bi bi-printer me-1"></i> Cetak</button>
            </div>
        </form>
    </div>

    <div class="card-admin p-4">
        @include('admin.reports._print_header', ['title' => 'Laporan Statistik Kunjungan & Hits Halaman Publik'])

        {{-- 4 Kartu Ringkasan --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="p-3 rounded-2 border bg-light h-100">
                    <small class="text-muted d-block">Total Kunjungan Halaman</small>
                    <div class="fs-4 fw-bold" style="color: #1e3a5f;">{{ number_format($totalHits, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="p-3 rounded-2 border bg-light h-100">
                    <small class="text-muted d-block">Total Sesi Unik Harian</small>
                    <div class="fs-4 fw-bold text-success">{{ number_format($totalUniqueVisitors, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="p-3 rounded-2 border bg-light h-100">
                    <small class="text-muted d-block">Rata-rata Hits / Hari</small>
                    <div class="fs-4 fw-bold text-dark">{{ number_format($avgHitsPerDay, 1, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="p-3 rounded-2 border bg-light h-100">
                    <small class="text-muted d-block">Halaman Terpopuler</small>
                    @php
                        $topPathLabel = match($topPage?->url_path) {
                            '/' => 'Beranda (/)',
                            null => '-',
                            default => $topPage->url_path,
                        };
                    @endphp
                    <div class="fw-bold text-dark small text-truncate" title="{{ $topPathLabel }}">
                        {{ $topPathLabel }}
                    </div>
                    <small class="text-muted">{{ number_format($topPage?->total_hits ?? 0, 0, ',', '.') }} hits</small>
                </div>
            </div>
        </div>

        {{-- Grafik Tren Kunjungan Harian (CSS Bar Chart) --}}
        <div class="mb-4 p-3 border rounded-2 bg-white">
            <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart-fill me-2" style="color: #1e3a5f;"></i>Tren Kunjungan Harian</h6>
            @if($dailyTrends->isEmpty())
                <p class="small text-muted mb-0">Belum ada data kunjungan pada rentang tanggal yang dipilih.</p>
            @else
                <div class="d-flex align-items-end gap-2 overflow-auto pb-2" style="min-height: 190px;">
                    @foreach($dailyTrends as $day)
                        @php
                            $heightPct = $day->hits > 0 ? max(8, (int) round(($day->hits / $maxDailyHits) * 140)) : 4;
                            $barBg = $day->hits > 0 ? 'linear-gradient(180deg, #1e3a5f 0%, #2c5282 100%)' : '#e2e8f0';
                        @endphp
                        <div class="text-center flex-fill" style="min-width: 44px;">
                            <div class="small fw-semibold mb-1" style="font-size: 11px; color: #1e3a5f;">{{ $day->hits }}</div>
                            <div class="mx-auto rounded-top"
                                 title="{{ \Carbon\Carbon::parse($day->visit_date)->format('d/m/Y') }}: {{ $day->hits }} hits, {{ $day->unique_visitors }} sesi unik"
                                 style="width: 26px; height: {{ $heightPct }}px; background: {{ $barBg }};">
                            </div>
                            <div class="text-muted mt-1" style="font-size: 10px;">
                                {{ \Carbon\Carbon::parse($day->visit_date)->format('d/m') }}
                            </div>
                            <div class="text-success" style="font-size: 9.5px;">
                                {{ $day->unique_visitors }}u
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="small text-muted mt-1">
                    <span class="fw-semibold" style="color: #1e3a5f;">Angka atas</span>: Jumlah Hits &bull;
                    <span class="text-success fw-semibold">Angka bawah (u)</span>: Sesi Unik Harian
                </div>
            @endif
        </div>

        {{-- Tabel Rincian Statistik per Halaman --}}
        <h6 class="fw-bold mb-2">Rincian Statistik per Halaman</h6>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle small mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 45px;">No</th>
                        <th>URL Halaman</th>
                        <th>Judul Halaman</th>
                        <th class="text-end">Jumlah Hits</th>
                        <th class="text-end">Sesi Unik</th>
                        <th class="text-end">Porsi Hits</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perPageStats as $i => $row)
                        @php
                            $pct = $totalHits > 0 ? round(($row->total_hits / $totalHits) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><code>{{ $row->url_path }}</code></td>
                            <td class="fw-semibold">{{ $row->page_title ?: '-' }}</td>
                            <td class="text-end fw-bold">{{ number_format($row->total_hits, 0, ',', '.') }}</td>
                            <td class="text-end">{{ number_format($row->unique_visitors, 0, ',', '.') }}</td>
                            <td class="text-end">{{ $pct }}%</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">Belum ada data kunjungan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
