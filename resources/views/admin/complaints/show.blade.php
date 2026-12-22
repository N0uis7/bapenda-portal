@extends('layouts.admin')

@section('title', 'Detail Tiket ' . $complaint->ticket_number)
@section('page-title', 'Tindak Lanjut Tiket: ' . $complaint->ticket_number)

@section('content')
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card-admin p-4">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                    <div>
                        <small class="text-muted">Nomor Tiket</small>
                        <h5 class="fw-bold text-primary mb-0">{{ $complaint->ticket_number }}</h5>
                    </div>
                    @php
                        $cls = match($complaint->status) {
                            'Baru' => 'bg-danger',
                            'Diproses' => 'bg-warning text-dark',
                            'Selesai' => 'bg-success',
                            default => 'bg-secondary',
                        };
                    @endphp
                    <span class="badge {{ $cls }} fs-6">{{ $complaint->status }}</span>
                </div>

                <div class="row g-3 small mb-3">
                    <div class="col-md-6"><strong>Nama Pelapor:</strong><br>{{ $complaint->reporter_name }}</div>
                    <div class="col-md-6"><strong>Email / Telp:</strong><br>{{ $complaint->reporter_email }} / {{ $complaint->reporter_phone }}</div>
                    <div class="col-md-6"><strong>Jenis Layanan:</strong><br>{{ $complaint->type_label }}</div>
                    <div class="col-md-6"><strong>Unit UPPD Terkait:</strong><br>{{ $complaint->uppd?->name ?? 'Bapenda Provinsi Kalsel' }}</div>
                    <div class="col-md-6"><strong>Waktu Masuk:</strong><br>{{ $complaint->created_at->format('d/m/Y H:i') }} WITA</div>
                    <div class="col-md-6"><strong>Waktu Respon:</strong><br>{{ $complaint->responded_at?->format('d/m/Y H:i') ?? 'Belum ditanggapi' }}</div>
                </div>

                <div class="mb-3">
                    <div class="small fw-bold mb-1">Perihal:</div>
                    <div class="p-2 bg-light rounded border small fw-semibold">{{ $complaint->subject }}</div>
                </div>

                <div class="mb-3">
                    <div class="small fw-bold mb-1">Uraian Pesan Masyarakat:</div>
                    <div class="p-3 bg-light rounded border small" style="white-space: pre-line;">{{ $complaint->message }}</div>
                </div>

                @if($complaint->attachment)
                    <div>
                        <div class="small fw-bold mb-1">Lampiran Bukti:</div>
                        <a href="{{ route('admin.complaints.attachment', $complaint) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-paperclip me-1" aria-hidden="true"></i> Lihat Lampiran
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-admin p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-reply-fill me-1 text-primary"></i> Berikan Tanggapan Resmi</h6>
                <form action="{{ route('admin.complaints.update', $complaint) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Status Penyelesaian <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="Baru" {{ $complaint->status === 'Baru' ? 'selected' : '' }}>Baru</option>
                            <option value="Diproses" {{ $complaint->status === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="Selesai" {{ $complaint->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tanggapan Resmi Bapenda</label>
                        <textarea name="official_response" rows="6" class="form-control" placeholder="Tulis jawaban atau tindak lanjut resmi yang akan dilihat masyarakat...">{{ old('official_response', $complaint->official_response) }}</textarea>
                    </div>

                    @if($complaint->responder)
                        <p class="small text-muted mb-3">Terakhir ditanggapi oleh: <strong>{{ $complaint->responder->name }}</strong></p>
                    @endif

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-check2-circle me-1"></i> Simpan Tanggapan</button>
                        <a href="{{ route('admin.complaints.index') }}" class="btn btn-light border">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
