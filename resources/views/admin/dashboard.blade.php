@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Ringkas Portal Bapenda Kalsel')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Total Berita</div>
                    <div class="fs-3 fw-bold">{{ $stats['news_total'] }}</div>
                    <small class="text-success">{{ $stats['news_published'] }} Terbit</small>
                </div>
                <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-newspaper"></i></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Banner Aktif</div>
                    <div class="fs-3 fw-bold">{{ $stats['banners_active'] }}</div>
                    <small class="text-muted">Slider Beranda</small>
                </div>
                <div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-images"></i></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Unit UPPD Aktif</div>
                    <div class="fs-3 fw-bold">{{ $stats['uppds_active'] }}</div>
                    <small class="text-muted">Se-Kalimantan Selatan</small>
                </div>
                <div class="stat-icon bg-info-subtle text-info"><i class="bi bi-building"></i></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Tiket Pengaduan</div>
                    <div class="fs-3 fw-bold">{{ $stats['complaints_baru'] + $stats['complaints_diproses'] + $stats['complaints_selesai'] }}</div>
                    <small class="text-danger fw-semibold">{{ $stats['complaints_baru'] }} Baru</small> &bull;
                    <small class="text-warning fw-semibold">{{ $stats['complaints_diproses'] }} Proses</small> &bull;
                    <small class="text-success fw-semibold">{{ $stats['complaints_selesai'] }} Selesai</small>
                </div>
                <div class="stat-icon bg-danger-subtle text-danger"><i class="bi bi-chat-left-text"></i></div>
            </div>
        </div>
    </div>

    <div class="card-admin mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Statistik Pengunjung &amp; Hits Portal</span>
            <a href="{{ route('admin.reports.visits') }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-file-earmark-bar-graph me-1"></i> Laporan Statistik Pengunjung
            </a>
        </div>
        <div class="p-3 p-md-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 rounded-3 border bg-light h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small">Pengunjung Hari Ini</div>
                            <div class="fs-3 fw-bold text-dark">{{ number_format($visitorStats['today_visitors'] ?? 0, 0, ',', '.') }}</div>
                            <small class="text-muted">Sesi unik tanggal {{ now()->translatedFormat('d M Y') }}</small>
                        </div>
                        <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-person-check"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 border bg-light h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small">Total Sesi Unik Harian</div>
                            <div class="fs-3 fw-bold text-dark">{{ number_format($visitorStats['total_visitors'] ?? 0, 0, ',', '.') }}</div>
                            <small class="text-muted">Akumulasi sesi unik harian</small>
                        </div>
                        <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-people"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 border bg-light h-100 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small">Total Kunjungan Halaman</div>
                            <div class="fs-3 fw-bold text-dark">{{ number_format($visitorStats['total_hits'] ?? 0, 0, ',', '.') }}</div>
                            <small class="text-muted">Total akses halaman publik</small>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-bar-chart-line"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card-admin h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-ticket-detailed me-2 text-primary"></i>Tiket Pengaduan & Informasi Terbaru</span>
                    <a href="{{ route('admin.complaints.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>No. Tiket</th>
                                <th>Pelapor / Perihal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentComplaints as $item)
                                <tr>
                                    <td class="fw-semibold text-nowrap" style="color: #1e3a5f;">{{ $item->ticket_number }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $item->reporter_name }}</div>
                                        <div class="text-muted">{{ \Illuminate\Support\Str::limit($item->subject, 45) }}</div>
                                    </td>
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
                                    <td>
                                        <a href="{{ route('admin.complaints.show', $item) }}" class="btn btn-sm btn-light border">Tanggapi</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada tiket masuk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-admin h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-journal-text me-2 text-warning"></i>Log Aktivitas Terbaru</span>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.reports.activities') }}" class="btn btn-sm btn-outline-secondary">Laporan Log</a>
                    @endif
                </div>
                <div class="list-group list-group-flush small">
                    @forelse($recentLogs as $log)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <span class="fw-semibold">{{ $log->user_name }}</span>
                                <span class="text-muted">{{ $log->created_at?->diffForHumans() }}</span>
                            </div>
                            <div class="text-muted mt-1">
                                <span class="badge bg-light text-dark border text-uppercase">{{ $log->action }}</span>
                                <span class="badge bg-secondary-subtle text-dark">{{ $log->module }}</span>
                                {{ \Illuminate\Support\Str::limit($log->description, 85) }}
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted">Belum ada aktivitas tercatat.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
