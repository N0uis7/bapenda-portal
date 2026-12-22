@extends('layouts.admin')

@section('title', 'Laporan Inventaris Banner')
@section('page-title', 'Laporan Inventarisasi Banner & Media Kampanye Pajak')

@section('content')
    <div class="card-admin p-3 mb-3 no-print">
        <form action="{{ route('admin.reports.banners') }}" method="GET" class="row g-2 align-items-end filter-form">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Dari Tanggal Penayangan</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Status Banner</label>
                <select name="is_active" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-3 d-flex flex-wrap gap-1">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i> Tampilkan</button>
                <a href="{{ route('admin.reports.banners', array_merge(request()->query(), ['export_pdf' => 1])) }}" class="btn btn-sm btn-danger"><i class="bi bi-file-earmark-pdf me-1"></i> Export PDF</a>
                <button type="button" onclick="window.print()" class="btn btn-sm btn-dark"><i class="bi bi-printer me-1"></i> Cetak</button>
            </div>
        </form>
    </div>

    <div class="card-admin p-4">
        @include('admin.reports._print_header', ['title' => 'Laporan Inventarisasi Banner & Media Kampanye Pajak'])

        <div class="d-flex flex-wrap gap-2 mb-3 small">
            <span class="badge bg-secondary-subtle text-secondary-emphasis">Total Banner: {{ $summary['total'] }}</span>
            <span class="badge bg-success-subtle text-success-emphasis">Aktif: {{ $summary['aktif'] }}</span>
            <span class="badge bg-secondary-subtle text-secondary-emphasis">Nonaktif: {{ $summary['nonaktif'] }}</span>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle small mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Urutan</th>
                        <th>Judul Banner Kampanye</th>
                        <th>Subjudul / Pesan</th>
                        <th>Periode Penayangan</th>
                        <th>Status</th>
                        <th>Pengunggah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $item->sort_order }}</td>
                            <td class="fw-semibold">{{ $item->title }}</td>
                            <td>{{ $item->subtitle ?: '-' }}</td>
                            <td>{{ $item->start_date?->format('d/m/Y') ?? '∞' }} s.d. {{ $item->end_date?->format('d/m/Y') ?? '∞' }}</td>
                            <td><span class="badge {{ $item->is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">{{ $item->is_active ? 'AKTIF' : 'NONAKTIF' }}</span></td>
                            <td>{{ $item->creator?->name ?? 'Sistem' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Tidak ada data banner pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
