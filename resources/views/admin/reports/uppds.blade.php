@extends('layouts.admin')

@section('title', 'Laporan Direktori UPPD')
@section('page-title', 'Laporan Data Direktori Unit Pelayanan (UPPD / Samsat)')

@section('content')
    <div class="card-admin p-3 mb-3 no-print">
        <form action="{{ route('admin.reports.uppds') }}" method="GET" class="row g-2 align-items-end filter-form">
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Dari Tanggal Input</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Wilayah Kerja (Kab/Kota)</label>
                <select name="regency" class="form-select form-select-sm">
                    <option value="">Semua Wilayah</option>
                    @foreach($regencies as $reg)
                        <option value="{{ $reg }}" {{ request('regency') === $reg ? 'selected' : '' }}>{{ $reg }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-3 d-flex flex-wrap gap-1">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i> Tampilkan</button>
                <a href="{{ route('admin.reports.uppds', array_merge(request()->query(), ['export_pdf' => 1])) }}" class="btn btn-sm btn-danger"><i class="bi bi-file-earmark-pdf me-1"></i> Export PDF</a>
                <button type="button" onclick="window.print()" class="btn btn-sm btn-dark"><i class="bi bi-printer me-1"></i> Cetak</button>
            </div>
        </form>
    </div>

    <div class="card-admin p-4">
        @include('admin.reports._print_header', ['title' => 'Laporan Data Direktori Unit Pelayanan (UPPD / Samsat)'])

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle small mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Unit UPPD</th>
                        <th>Wilayah Kerja</th>
                        <th>Alamat Lengkap</th>
                        <th>Kontak</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="text-nowrap fw-semibold" style="color: #192a3d; white-space: nowrap;">{{ $item->code }}</td>
                            <td class="fw-semibold">{{ $item->name }}</td>
                            <td>{{ $item->regency }}</td>
                            <td>{{ $item->address }}</td>
                            <td>{{ $item->phone }}<br><small class="text-muted">{{ $item->email }}</small></td>
                            <td><span class="badge {{ $item->status === 'aktif' ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">{{ strtoupper($item->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Tidak ada data UPPD.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
