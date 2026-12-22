@extends('layouts.admin')

@section('title', 'Laporan Publikasi Berita')
@section('page-title', 'Laporan Rekapitulasi Publikasi Berita & Konten')

@section('content')
    <div class="card-admin p-3 mb-3 no-print">
        <form action="{{ route('admin.reports.news') }}" method="GET" class="row g-2 align-items-end filter-form">
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Kategori</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Terbit</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draf</option>
                </select>
            </div>
            <div class="col-md-3 d-flex flex-wrap gap-1">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i> Tampilkan</button>
                <a href="{{ route('admin.reports.news', array_merge(request()->query(), ['export_pdf' => 1])) }}" class="btn btn-sm btn-danger"><i class="bi bi-file-earmark-pdf me-1"></i> Export PDF</a>
                <button type="button" onclick="window.print()" class="btn btn-sm btn-dark"><i class="bi bi-printer me-1"></i> Cetak</button>
            </div>
        </form>
    </div>

    <div class="card-admin p-4">
        @include('admin.reports._print_header', ['title' => 'Laporan Rekapitulasi Publikasi Berita & Konten'])

        <div class="d-flex flex-wrap gap-3 border rounded-2 bg-light px-3 py-2 mb-3 small">
            <span>Total Artikel: <strong class="text-dark">{{ $items->count() }}</strong></span>
            <span class="text-muted">|</span>
            <span>Published: <strong class="text-success">{{ $items->where('status', 'published')->count() }}</strong></span>
            <span class="text-muted">|</span>
            <span>Draft: <strong class="text-secondary">{{ $items->where('status', 'draft')->count() }}</strong></span>
            <span class="text-muted">|</span>
            <span>Total Views: <strong class="text-dark">{{ number_format($items->sum('views_count'), 0, ',', '.') }}</strong></span>
        </div>

        <div class="table-responsive mb-4">
            <table class="table table-bordered table-hover align-middle small">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul Berita / Konten</th>
                        <th>Kategori</th>
                        <th>Penulis / Operator</th>
                        <th>Status</th>
                        <th>Tanggal Terbit</th>
                        <th>Views</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $item->title }}</td>
                            <td>{{ $item->category?->name }}</td>
                            <td>{{ $item->author?->name ?? 'Admin Bapenda' }}</td>
                            <td><span class="badge {{ $item->status === 'published' ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">{{ $item->status === 'published' ? 'TERBIT' : 'DRAF' }}</span></td>
                            <td>{{ $item->published_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>{{ $item->views_count }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Tidak ada data berita pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <h6 class="fw-bold mb-2">Rekapitulasi Total Konten per Kategori</h6>
        <div class="table-responsive" style="max-width: 580px;">
            <table class="table table-bordered table-sm small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kategori</th>
                        <th>Published</th>
                        <th>Draft</th>
                        <th>Total Konten</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($summaryByCategory as $row)
                        <tr>
                            <td>{{ $row['category'] }}</td>
                            <td>{{ $row['published'] }}</td>
                            <td>{{ $row['draft'] }}</td>
                            <td class="fw-bold">{{ $row['total'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td>Total</td>
                        <td>{{ $summaryByCategory->sum('published') }}</td>
                        <td>{{ $summaryByCategory->sum('draft') }}</td>
                        <td>{{ $summaryByCategory->sum('total') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
