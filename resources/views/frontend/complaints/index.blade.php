@extends('layouts.frontend')

@section('title', 'Pengaduan & Permohonan Informasi')

@php
    $activeTab = request('tab') === 'cek-tiket' || request()->filled('ticket') || request()->filled('email') ? 'cek-tiket' : 'kirim';
@endphp

@section('content')
    <div class="container bpd-subpage-container">
        @if(session('success'))
            <div class="alert alert-success rounded-4 p-3 shadow-sm mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                <div>
                    <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>{{ session('success') }}
                </div>
                @if(session('ticket_number'))
                    <button type="button"
                            class="btn btn-sm btn-outline-success flex-shrink-0"
                            data-copy-ticket="{{ session('ticket_number') }}"
                            aria-label="Salin nomor tiket {{ session('ticket_number') }}">
                        <i class="bi bi-clipboard me-1" aria-hidden="true"></i> Salin Nomor Tiket
                    </button>
                @endif
            </div>
        @endif

        <ul class="nav nav-pills flex-column flex-sm-row mb-4 gap-2" id="complaintTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link w-100 px-4 py-2 fw-semibold {{ $activeTab === 'kirim' ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#pane-kirim" type="button">
                    <i class="bi bi-pencil-square me-1" aria-hidden="true"></i> Kirim Pengaduan / Permohonan
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link w-100 px-4 py-2 fw-semibold {{ $activeTab === 'cek-tiket' ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#pane-cek" type="button">
                    <i class="bi bi-ticket-detailed me-1" aria-hidden="true"></i> Cek Status Tiket
                </button>
            </li>
        </ul>

        <div class="tab-content">
            {{-- Form Kirim Pengaduan --}}
            <div class="tab-pane fade {{ $activeTab === 'kirim' ? 'show active' : '' }}" id="pane-kirim">
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card border rounded-3 p-4">
                            <h2 class="h5 fw-bold mb-3">Formulir Layanan Publik</h2>
                            @if($errors->any())
                                <div class="alert alert-danger small">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $err)
                                            <li>{{ $err }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form id="complaintSubmitForm" action="{{ route('complaints.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" name="reporter_name" value="{{ old('reporter_name') }}" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                                        <input type="email" name="reporter_email" value="{{ old('reporter_email') }}" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">No. Telepon / WhatsApp <span class="text-danger">*</span></label>
                                        <input type="text" name="reporter_phone" value="{{ old('reporter_phone') }}" class="form-control" placeholder="08xxxxxxxxxx" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Jenis Layanan <span class="text-danger">*</span></label>
                                        <select name="type" class="form-select" required>
                                            <option value="pengaduan" {{ old('type') === 'pengaduan' ? 'selected' : '' }}>Pengaduan Layanan Pajak</option>
                                            <option value="permohonan_informasi" {{ old('type') === 'permohonan_informasi' ? 'selected' : '' }}>Permohonan Informasi Publik (PPID)</option>
                                            <option value="pertanyaan_pajak" {{ old('type') === 'pertanyaan_pajak' ? 'selected' : '' }}>Pertanyaan Pajak Daerah (PKB/BBNKB)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label small fw-semibold">Unit Pelayanan (UPPD) Terkait (Opsional)</label>
                                        <select name="uppd_id" class="form-select">
                                            <option value="">-- Umum / Bapenda Provinsi Kalsel --</option>
                                            @foreach($uppds as $uppd)
                                                <option value="{{ $uppd->id }}" {{ old('uppd_id') == $uppd->id ? 'selected' : '' }}>{{ $uppd->name }} ({{ $uppd->regency }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label small fw-semibold">Subjek / Perihal <span class="text-danger">*</span></label>
                                        <input type="text" name="subject" value="{{ old('subject') }}" class="form-control" placeholder="Ringkasan singkat keluhan atau permohonan" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label small fw-semibold">Uraian Lengkap <span class="text-danger">*</span></label>
                                        <textarea name="message" rows="5" class="form-control" placeholder="Jelaskan kronologi, nopol kendaraan (jika ada), atau detail informasi yang dimohonkan..." required>{{ old('message') }}</textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label small fw-semibold">Lampiran Bukti / Dokumen (Opsional, JPG/PNG/PDF maks. 2MB)</label>
                                        <input type="file" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                                    </div>
                                    <div class="col-12 pt-2">
                                        <button id="complaintSubmitBtn" type="submit" class="btn btn-bpd-primary px-4">
                                            <i class="bi bi-send-fill me-1" aria-hidden="true"></i> Kirim Laporan &amp; Dapatkan Tiket
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card border rounded-3 p-4 mb-3">
                            <h2 class="h6 fw-bold mb-2"><i class="bi bi-info-circle text-primary me-1" aria-hidden="true"></i> Alur Penanganan Tiket</h2>
                            <ol class="small text-muted ps-3 mb-0 d-flex flex-column gap-2">
                                <li>Isi formulir dengan data kontak yang aktif.</li>
                                <li>Sistem menerbitkan <strong>Nomor Tiket unik</strong> (misal: <code>BPD-20261201-0005</code>).</li>
                                <li>Petugas Operator/Admin meninjau dan mengubah status tiket (<code>Baru</code> &rarr; <code>Diproses</code> &rarr; <code>Selesai</code>).</li>
                                <li>Pantau tanggapan resmi pada tab <strong>Cek Status Tiket</strong>.</li>
                            </ol>
                        </div>
                        <div class="card border rounded-3 p-4 bg-light">
                            <h2 class="h6 fw-bold mb-2"><i class="bi bi-telephone-fill text-warning me-1" aria-hidden="true"></i> Call Center Resmi</h2>
                            <p class="small text-muted mb-1">Telepon: <strong>(0511) 5910591</strong></p>
                            <p class="small text-muted mb-0">Senin - Jumat, 08.00 - 16.00 WITA</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Cek Status Tiket --}}
            <div class="tab-pane fade {{ $activeTab === 'cek-tiket' ? 'show active' : '' }}" id="pane-cek">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h2 class="h5 fw-bold mb-1">Lacak Status Pengaduan / Permohonan Informasi</h2>
                    <p class="small text-muted mb-3">Masukkan Nomor Tiket beserta Email Pelapor yang didaftarkan saat pengajuan untuk menjaga privasi data Anda.</p>
                    <form action="{{ route('complaints.index') }}" method="GET" class="row g-2 align-items-end">
                        <input type="hidden" name="tab" value="cek-tiket">
                        <div class="col-md-5">
                            <label for="ticketSearchInput" class="form-label small fw-semibold">Nomor Tiket <span class="text-danger">*</span></label>
                            <input id="ticketSearchInput" type="text" name="ticket" value="{{ $searchedTicket }}" class="form-control form-control-lg" placeholder="Contoh: BPD-20261216-AB12CD" required>
                        </div>
                        <div class="col-md-4">
                            <label for="emailSearchInput" class="form-label small fw-semibold">Email Pelapor <span class="text-danger">*</span></label>
                            <input id="emailSearchInput" type="email" name="email" value="{{ $searchedEmail }}" class="form-control form-control-lg" placeholder="email@contoh.com" required>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-bpd-indigo btn-lg w-100">
                                <i class="bi bi-search me-1" aria-hidden="true"></i> Cek Status
                            </button>
                        </div>
                    </form>
                </div>

                @if($searchedTicket !== '' || $searchedEmail !== '')
                    @if($searchedTicket === '' || $searchedEmail === '')
                        <div class="alert alert-warning rounded-4 p-4">
                            <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i> Harap masukkan <strong>Nomor Tiket</strong> dan <strong>Email Pelapor</strong> secara lengkap untuk menampilkan status tiket.
                        </div>
                    @elseif($ticketResult)
                        <div class="card border-0 shadow-sm rounded-4 p-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-3 gap-2">
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <div>
                                        <small class="text-muted d-block">Nomor Tiket Layanan</small>
                                        <h4 class="fw-bold mb-0 text-primary">{{ $ticketResult->ticket_number }}</h4>
                                    </div>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-copy-ticket="{{ $ticketResult->ticket_number }}"
                                            aria-label="Salin nomor tiket {{ $ticketResult->ticket_number }}">
                                        <i class="bi bi-clipboard me-1" aria-hidden="true"></i> Salin Nomor Tiket
                                    </button>
                                </div>
                                <div>
                                    @php
                                        $badgeClass = match($ticketResult->status) {
                                            'Baru' => 'bg-danger',
                                            'Diproses' => 'bg-warning text-dark',
                                            'Selesai' => 'bg-success',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }} fs-6 px-3 py-2 rounded-pill">
                                        Status: {{ $ticketResult->status }}
                                    </span>
                                </div>
                            </div>

                            <div class="row g-3 mb-3 small">
                                <div class="col-md-4"><strong>Pelapor:</strong><br>{{ $ticketResult->reporter_name }}</div>
                                <div class="col-md-4"><strong>Kategori:</strong><br>{{ $ticketResult->type_label }}</div>
                                <div class="col-md-4"><strong>UPPD Tujuan:</strong><br>{{ $ticketResult->uppd?->name ?? 'Bapenda Provinsi Kalsel' }}</div>
                                <div class="col-md-4"><strong>Tanggal Masuk:</strong><br>{{ $ticketResult->created_at->translatedFormat('d F Y, H:i') }} WITA</div>
                                <div class="col-md-8"><strong>Perihal:</strong><br>{{ $ticketResult->subject }}</div>
                            </div>

                            <div class="p-3 bg-light rounded-3 mb-3">
                                <div class="small fw-semibold text-muted mb-1">Uraian Pengaduan / Pertanyaan:</div>
                                <div class="small">{{ $ticketResult->message }}</div>
                            </div>

                            @if($ticketResult->official_response)
                                <div class="p-3 rounded-3 border-start border-4 border-success" style="background-color: #f0fdf4;">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold text-success small"><i class="bi bi-patch-check-fill me-1"></i> Tanggapan Resmi Petugas</span>
                                        <small class="text-muted">{{ $ticketResult->responded_at?->translatedFormat('d F Y, H:i') }} WITA</small>
                                    </div>
                                    <div class="small text-dark">{{ $ticketResult->official_response }}</div>
                                    @if($ticketResult->responder)
                                        <div class="mt-2 small text-muted">Ditanggapi oleh: <strong>{{ $ticketResult->responder->name }}</strong></div>
                                    @endif
                                </div>
                            @else
                                <div class="alert alert-warning small mb-0">
                                    <i class="bi bi-hourglass-split me-1"></i> Tiket Anda sedang menunggu verifikasi dan tanggapan resmi dari petugas.
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="alert alert-danger rounded-4 p-4">
                            <i class="bi bi-x-circle-fill me-2" aria-hidden="true"></i> Tiket dengan nomor <strong>{{ $searchedTicket }}</strong> dan email tersebut tidak ditemukan atau tidak cocok. Pastikan Nomor Tiket dan Email Pelapor sudah benar.
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        function copyTextWithFallback(text) {
            if (navigator.clipboard && window.isSecureContext) {
                return navigator.clipboard.writeText(text);
            }
            return new Promise(function (resolve, reject) {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.setAttribute('readonly', '');
                ta.style.position = 'fixed';
                ta.style.left = '-9999px';
                document.body.appendChild(ta);
                ta.select();
                try {
                    const ok = document.execCommand('copy');
                    document.body.removeChild(ta);
                    ok ? resolve() : reject(new Error('Copy failed'));
                } catch (err) {
                    document.body.removeChild(ta);
                    reject(err);
                }
            });
        }

        document.addEventListener('click', function (event) {
            const btn = event.target.closest('[data-copy-ticket]');
            if (!btn) return;
            const ticket = btn.getAttribute('data-copy-ticket');
            if (!ticket) return;

            const originalHtml = btn.getAttribute('data-original-html') || btn.innerHTML;
            btn.setAttribute('data-original-html', originalHtml);

            copyTextWithFallback(ticket).then(function () {
                btn.innerHTML = '<i class="bi bi-check2 me-1" aria-hidden="true"></i>Tersalin!';
                clearTimeout(btn._copyTimer);
                btn._copyTimer = setTimeout(function () {
                    btn.innerHTML = originalHtml;
                }, 2000);
            });
        });

        const form = document.getElementById('complaintSubmitForm');
        const submitBtn = document.getElementById('complaintSubmitBtn');
        if (form && submitBtn) {
            form.addEventListener('submit', function (event) {
                if (form.dataset.submitting === 'true') {
                    event.preventDefault();
                    return;
                }
                form.dataset.submitting = 'true';
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Mengirim...';
            });
        }
    })();
</script>
@endpush
