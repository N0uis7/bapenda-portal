@extends('layouts.admin')

@section('title', 'Tiket Pengaduan')
@section('page-title', 'Manajemen Pengaduan & Permohonan Informasi')

@section('content')
    <div class="card-admin">
        <div class="card-header">
            <form action="{{ route('admin.complaints.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari No. Tiket, Nama, atau Subjek...">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="Baru" {{ request('status') === 'Baru' ? 'selected' : '' }}>Baru</option>
                        <option value="Diproses" {{ request('status') === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="Selesai" {{ request('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="type" class="form-select form-select-sm">
                        <option value="">Semua Jenis</option>
                        <option value="pengaduan" {{ request('type') === 'pengaduan' ? 'selected' : '' }}>Pengaduan Layanan</option>
                        <option value="permohonan_informasi" {{ request('type') === 'permohonan_informasi' ? 'selected' : '' }}>Permohonan Informasi</option>
                        <option value="pertanyaan_pajak" {{ request('type') === 'pertanyaan_pajak' ? 'selected' : '' }}>Pertanyaan Pajak</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1">Filter</button>
                    <a href="{{ route('admin.complaints.index') }}" class="btn btn-sm btn-light border">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>No. Tiket</th>
                        <th>Pelapor</th>
                        <th>Jenis & UPPD</th>
                        <th>Subjek</th>
                        <th>Status</th>
                        <th>Tanggal &amp; Umur Tiket</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($complaints as $item)
                        @php
                            $isOverdue = in_array($item->status, ['Baru', 'Diproses'], true) && $item->created_at->lt(now()->subDays(7));
                        @endphp
                        <tr>
                            <td class="fw-bold text-nowrap" style="color: #1e3a5f;">{{ $item->ticket_number }}</td>
                            <td>
                                <div class="fw-semibold">{{ $item->reporter_name }}</div>
                                <small class="text-muted">{{ $item->reporter_phone }}</small>
                            </td>
                            <td>
                                <div>{{ $item->type_label }}</div>
                                <small class="text-muted">{{ $item->uppd?->name ?? 'Umum / Pusat' }}</small>
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($item->subject, 45) }}</td>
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
                                <div>{{ $item->created_at->format('d/m/Y H:i') }}</div>
                                <small class="{{ $isOverdue ? 'text-danger fw-semibold' : 'text-muted' }}">
                                    {{ $item->created_at->diffForHumans() }}
                                    @if($isOverdue)
                                        <span class="badge bg-danger-subtle text-danger-emphasis ms-1">&gt; 7 hari</span>
                                    @endif
                                </small>
                                @if($item->responded_at)
                                    <div class="text-muted" style="font-size: 0.72rem;">Direspon: {{ $item->responded_at->format('d/m/Y H:i') }}</div>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('admin.complaints.show', $item) }}" class="btn btn-sm btn-primary text-nowrap">Proses</a>
                                    @if(auth()->user()->isAdmin())
                                        <form action="{{ route('admin.complaints.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tiket ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus tiket {{ $item->ticket_number }}"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada tiket pengaduan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $complaints->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
