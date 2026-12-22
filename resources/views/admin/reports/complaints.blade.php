@extends('layouts.admin')

@section('title', 'Laporan Pengaduan Publik')
@section('page-title', 'Laporan Rekapitulasi Pengaduan & Permohonan Informasi Publik')

@section('content')
    <div class="card-admin p-3 mb-3 no-print">
        <form action="{{ route('admin.reports.complaints') }}" method="GET" class="row g-2 align-items-end filter-form">
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="Baru" {{ request('status') === 'Baru' ? 'selected' : '' }}>Baru</option>
                    <option value="Diproses" {{ request('status') === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="Selesai" {{ request('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Kategori Layanan</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    <option value="pengaduan" {{ request('type') === 'pengaduan' ? 'selected' : '' }}>Pengaduan Layanan</option>
                    <option value="permohonan_informasi" {{ request('type') === 'permohonan_informasi' ? 'selected' : '' }}>Permohonan Informasi</option>
                    <option value="pertanyaan_pajak" {{ request('type') === 'pertanyaan_pajak' ? 'selected' : '' }}>Pertanyaan Pajak</option>
                </select>
            </div>
            <div class="col-md-3 d-flex flex-wrap gap-1">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i> Tampilkan</button>
                <a href="{{ route('admin.reports.complaints', array_merge(request()->query(), ['export_pdf' => 1])) }}" class="btn btn-sm btn-danger"><i class="bi bi-file-earmark-pdf me-1"></i> Export PDF</a>
                <button type="button" onclick="window.print()" class="btn btn-sm btn-dark"><i class="bi bi-printer me-1"></i> Cetak</button>
            </div>
        </form>
    </div>

    <div class="card-admin p-4">
        @include('admin.reports._print_header', ['title' => 'Laporan Rekapitulasi Pengaduan & Permohonan Informasi Publik'])

        <div class="d-flex flex-wrap gap-2 mb-3 small">
            <span class="badge bg-secondary-subtle text-secondary-emphasis">Total: {{ $summary['total'] }}</span>
            <span class="badge bg-danger-subtle text-danger-emphasis">Baru: {{ $summary['baru'] }}</span>
            <span class="badge bg-warning-subtle text-warning-emphasis">Diproses: {{ $summary['diproses'] }}</span>
            <span class="badge bg-success-subtle text-success-emphasis">Selesai: {{ $summary['selesai'] }}</span>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle small mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>No. Tiket</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>UPPD</th>
                        <th>Perihal</th>
                        <th>Status</th>
                        <th>Tanggal Masuk</th>
                        <th>Waktu Respon</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-bold text-nowrap" style="color: #1e3a5f;">{{ $item->ticket_number }}</td>
                            <td>{{ $item->reporter_name }}<br><small class="text-muted">{{ $item->reporter_phone }}</small></td>
                            <td>{{ $item->type_label }}</td>
                            <td>{{ $item->uppd?->name ?? 'Pusat' }}</td>
                            <td>{{ $item->subject }}</td>
                            <td>
                                @php
                                    $cls = match($item->status) {
                                        'Baru' => 'bg-danger-subtle text-danger-emphasis',
                                        'Diproses' => 'bg-warning-subtle text-warning-emphasis',
                                        'Selesai' => 'bg-success-subtle text-success-emphasis',
                                        default => 'bg-secondary-subtle text-secondary-emphasis',
                                    };
                                @endphp
                                <span class="badge {{ $cls }}">{{ $item->status }}</span>
                            </td>
                            <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($item->responded_at)
                                    {{ $item->responded_at->format('d/m/Y H:i') }}<br>
                                    <small class="text-success">({{ $item->response_duration }})</small>
                                @else
                                    <span class="text-muted">Belum ditanggapi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-3">Tidak ada tiket pengaduan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
