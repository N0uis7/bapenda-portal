import React, { useEffect, useState } from 'react';
import { router, useForm, usePage } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';

export default function ComplaintsIndex({
    uppds = [],
    ticketResult = null,
    searchedTicket = '',
    searchedEmail = '',
    activeTab: initialTab = 'kirim',
    lastTicketNumber = null,
}) {
    const { props } = usePage();
    const flashSuccess = props.flash?.success;
    const [tab, setTab] = useState(initialTab);
    const [copiedTicket, setCopiedTicket] = useState(null);
    const [showEmailPreview, setShowEmailPreview] = useState(false);

    const [trackTicket, setTrackTicket] = useState(searchedTicket);
    const [trackEmail, setTrackEmail] = useState(searchedEmail);

    useEffect(() => {
        if (!showEmailPreview) return;
        const onKeyDown = (event) => {
            if (event.key === 'Escape') setShowEmailPreview(false);
        };
        document.addEventListener('keydown', onKeyDown);
        document.body.classList.add('modal-open');
        return () => {
            document.removeEventListener('keydown', onKeyDown);
            document.body.classList.remove('modal-open');
        };
    }, [showEmailPreview]);

    const trackingPath = ticketResult
        ? `/pengaduan?tab=cek-tiket&ticket=${encodeURIComponent(ticketResult.ticket_number)}&email=${encodeURIComponent(ticketResult.reporter_email || searchedEmail || '')}`
        : '/pengaduan?tab=cek-tiket';
    const previewEmail = ticketResult?.reporter_email || searchedEmail || '';

    const form = useForm({
        reporter_name: '',
        reporter_email: '',
        reporter_phone: '',
        type: 'pengaduan',
        uppd_id: '',
        subject: '',
        message: '',
        attachment: null,
    });

    const handleCopy = async (ticket) => {
        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(ticket);
            } else {
                const ta = document.createElement('textarea');
                ta.value = ticket;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
            }
            setCopiedTicket(ticket);
            setTimeout(() => setCopiedTicket(null), 2000);
        } catch (_) {}
    };

    const handleSubmit = (event) => {
        event.preventDefault();
        form.post('/pengaduan', {
            forceFormData: true,
            onSuccess: () => {
                form.reset();
                setTab('cek-tiket');
            },
        });
    };

    const handleTrackSubmit = (event) => {
        event.preventDefault();
        router.get(
            '/pengaduan',
            {
                tab: 'cek-tiket',
                ticket: trackTicket.trim(),
                email: trackEmail.trim(),
            },
            { preserveScroll: true }
        );
    };

    const errorList = Object.values(form.errors || {}).filter(Boolean);

    return (
        <FrontendLayout title="Pengaduan & Permohonan Informasi">
            <div className="container bpd-subpage-container">
                {flashSuccess && (
                    <div className="alert alert-success rounded-3 p-3 mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 no-print">
                        <div>
                            <div>
                                <i className="bi bi-check-circle-fill me-2" aria-hidden="true" />
                                {flashSuccess}
                            </div>
                            {previewEmail && (
                                <div className="small mt-1">
                                    <i className="bi bi-envelope-check me-1" aria-hidden="true" />
                                    Email konfirmasi telah dikirim ke <strong>{previewEmail}</strong> (Mode Simulasi)
                                </div>
                            )}
                        </div>
                        {lastTicketNumber && (
                            <div className="d-flex flex-wrap gap-2 flex-shrink-0">
                                <button
                                    type="button"
                                    className="btn btn-sm btn-outline-success"
                                    onClick={() => handleCopy(lastTicketNumber)}
                                    aria-label={`Salin nomor tiket ${lastTicketNumber}`}
                                >
                                    <i className={`bi ${copiedTicket === lastTicketNumber ? 'bi-check2' : 'bi-clipboard'} me-1`} aria-hidden="true" />
                                    {copiedTicket === lastTicketNumber ? 'Tersalin!' : 'Salin Nomor Tiket'}
                                </button>
                                {ticketResult && (
                                    <button
                                        type="button"
                                        className="btn btn-sm btn-success"
                                        onClick={() => setShowEmailPreview(true)}
                                    >
                                        <i className="bi bi-envelope-open me-1" aria-hidden="true" /> Pratinjau Email
                                    </button>
                                )}
                            </div>
                        )}
                    </div>
                )}

                <ul className="nav nav-pills flex-column flex-sm-row mb-4 gap-2 no-print" role="tablist">
                    <li className="nav-item" role="presentation">
                        <button
                            type="button"
                            className={`nav-link w-100 px-4 py-2 fw-semibold${tab === 'kirim' ? ' active' : ''}`}
                            onClick={() => setTab('kirim')}
                        >
                            <i className="bi bi-pencil-square me-1" aria-hidden="true" /> Kirim Pengaduan / Permohonan
                        </button>
                    </li>
                    <li className="nav-item" role="presentation">
                        <button
                            type="button"
                            className={`nav-link w-100 px-4 py-2 fw-semibold${tab === 'cek-tiket' ? ' active' : ''}`}
                            onClick={() => setTab('cek-tiket')}
                        >
                            <i className="bi bi-ticket-detailed me-1" aria-hidden="true" /> Cek Status Tiket
                        </button>
                    </li>
                </ul>

                {tab === 'kirim' ? (
                    <div className="row g-4">
                        <div className="col-lg-8">
                            <div className="card border rounded-3 p-4">
                                <h1 className="h5 fw-bold mb-3">Formulir Layanan Publik</h1>
                                {errorList.length > 0 && (
                                    <div className="alert alert-danger small">
                                        <ul className="mb-0">
                                            {errorList.map((err, idx) => (
                                                <li key={idx}>{err}</li>
                                            ))}
                                        </ul>
                                    </div>
                                )}

                                <form id="complaintSubmitForm" onSubmit={handleSubmit}>
                                    <div className="row g-3">
                                        <div className="col-md-6">
                                            <label className="form-label small fw-semibold">
                                                Nama Lengkap <span className="text-danger">*</span>
                                            </label>
                                            <input
                                                type="text"
                                                value={form.data.reporter_name}
                                                onChange={(e) => form.setData('reporter_name', e.target.value)}
                                                className="form-control"
                                                required
                                            />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label small fw-semibold">
                                                Email <span className="text-danger">*</span>
                                            </label>
                                            <input
                                                type="email"
                                                value={form.data.reporter_email}
                                                onChange={(e) => form.setData('reporter_email', e.target.value)}
                                                className="form-control"
                                                required
                                            />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label small fw-semibold">
                                                No. Telepon / WhatsApp <span className="text-danger">*</span>
                                            </label>
                                            <input
                                                type="text"
                                                value={form.data.reporter_phone}
                                                onChange={(e) => form.setData('reporter_phone', e.target.value)}
                                                className="form-control"
                                                placeholder="08xxxxxxxxxx"
                                                required
                                            />
                                        </div>
                                        <div className="col-md-6">
                                            <label className="form-label small fw-semibold">
                                                Jenis Layanan <span className="text-danger">*</span>
                                            </label>
                                            <select
                                                value={form.data.type}
                                                onChange={(e) => form.setData('type', e.target.value)}
                                                className="form-select"
                                                required
                                            >
                                                <option value="pengaduan">Pengaduan Layanan Pajak</option>
                                                <option value="permohonan_informasi">Permohonan Informasi Publik (PPID)</option>
                                                <option value="pertanyaan_pajak">Pertanyaan Pajak Daerah (PKB/BBNKB)</option>
                                            </select>
                                        </div>
                                        <div className="col-12">
                                            <label className="form-label small fw-semibold">
                                                Unit Pelayanan (UPPD) Terkait (Opsional)
                                            </label>
                                            <select
                                                value={form.data.uppd_id}
                                                onChange={(e) => form.setData('uppd_id', e.target.value)}
                                                className="form-select"
                                            >
                                                <option value="">Umum / Bapenda Provinsi Kalsel</option>
                                                {uppds.map((u) => (
                                                    <option key={u.id} value={u.id}>
                                                        {u.name} ({u.regency})
                                                    </option>
                                                ))}
                                            </select>
                                        </div>
                                        <div className="col-12">
                                            <label className="form-label small fw-semibold">
                                                Subjek / Perihal <span className="text-danger">*</span>
                                            </label>
                                            <input
                                                type="text"
                                                value={form.data.subject}
                                                onChange={(e) => form.setData('subject', e.target.value)}
                                                className="form-control"
                                                placeholder="Ringkasan singkat keluhan atau permohonan"
                                                required
                                            />
                                        </div>
                                        <div className="col-12">
                                            <label className="form-label small fw-semibold">
                                                Uraian Lengkap <span className="text-danger">*</span>
                                            </label>
                                            <textarea
                                                rows="5"
                                                value={form.data.message}
                                                onChange={(e) => form.setData('message', e.target.value)}
                                                className="form-control"
                                                placeholder="Jelaskan kronologi, nopol kendaraan (jika ada), atau detail informasi yang dimohonkan..."
                                                required
                                            />
                                        </div>
                                        <div className="col-12">
                                            <label className="form-label small fw-semibold">
                                                Lampiran Bukti / Dokumen (Opsional, JPG/PNG/PDF maks. 2MB)
                                            </label>
                                            <input
                                                type="file"
                                                accept=".jpg,.jpeg,.png,.pdf"
                                                className="form-control"
                                                onChange={(e) => form.setData('attachment', e.target.files?.[0] || null)}
                                            />
                                        </div>
                                        <div className="col-12 pt-2">
                                            <button type="submit" className="btn btn-bpd-primary px-4" disabled={form.processing}>
                                                {form.processing ? (
                                                    <>
                                                        <span className="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" />
                                                        Mengirim...
                                                    </>
                                                ) : (
                                                    <>
                                                        <i className="bi bi-send-fill me-1" aria-hidden="true" /> Kirim Laporan &amp; Dapatkan Tiket
                                                    </>
                                                )}
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div className="col-lg-4">
                            <div className="card border rounded-3 p-4">
                                <h2 className="h6 fw-bold mb-2">
                                    <i className="bi bi-info-circle text-primary me-1" aria-hidden="true" /> Alur Penanganan Tiket
                                </h2>
                                <ol className="small text-muted ps-3 mb-0 d-flex flex-column gap-2">
                                    <li>Isi formulir dengan data kontak yang aktif.</li>
                                    <li>Sistem menerbitkan <strong>Nomor Tiket unik</strong> (misal: <code>BPD-20261201-AB12CD</code>).</li>
                                    <li>Petugas Operator/Admin meninjau dan mengubah status tiket (<code>Baru</code> &rarr; <code>Diproses</code> &rarr; <code>Selesai</code>).</li>
                                    <li>Pantau tanggapan resmi pada tab <strong>Cek Status Tiket</strong>.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                ) : (
                    <div className="row justify-content-center">
                        <div className="col-lg-8">
                            <div className="card border rounded-3 p-4 mb-4 no-print">
                                <h2 className="h5 fw-bold mb-2">Lacak Status Tiket</h2>
                                <p className="small text-muted mb-3">
                                    Masukkan Nomor Tiket dan Email Pelapor yang digunakan saat mengirim laporan.
                                </p>
                                <form onSubmit={handleTrackSubmit} className="row g-2 align-items-end">
                                    <div className="col-md-5">
                                        <label htmlFor="trackTicketInput" className="form-label small fw-semibold">
                                            Nomor Tiket
                                        </label>
                                        <input
                                            id="trackTicketInput"
                                            type="text"
                                            value={trackTicket}
                                            onChange={(e) => setTrackTicket(e.target.value)}
                                            className="form-control"
                                            placeholder="BPD-20261201-XXXXXX"
                                            required
                                        />
                                    </div>
                                    <div className="col-md-5">
                                        <label htmlFor="trackEmailInput" className="form-label small fw-semibold">
                                            Email Pelapor
                                        </label>
                                        <input
                                            id="trackEmailInput"
                                            type="email"
                                            value={trackEmail}
                                            onChange={(e) => setTrackEmail(e.target.value)}
                                            className="form-control"
                                            placeholder="nama@email.com"
                                            required
                                        />
                                    </div>
                                    <div className="col-md-2">
                                        <button type="submit" className="btn btn-bpd-primary w-100">
                                            Cek
                                        </button>
                                    </div>
                                </form>
                            </div>

                            {searchedTicket && searchedEmail && !ticketResult && (
                                <div className="alert alert-warning rounded-3 no-print">
                                    <i className="bi bi-exclamation-triangle me-2" aria-hidden="true" />
                                    Tiket tidak ditemukan atau email pelapor tidak sesuai.
                                </div>
                            )}

                            {ticketResult && (
                                <div className="card border rounded-3 p-4 bpd-ticket-receipt">
                                    {/* Print-only Official Header */}
                                    <div className="bpd-ticket-print-header d-none">
                                        <img
                                            src="/assets/images/logo-bapenda.png"
                                            alt="Logo Bapenda Kalimantan Selatan"
                                            style={{ height: '54px', width: 'auto' }}
                                        />
                                        <div>
                                            <div className="fw-bold text-uppercase" style={{ fontSize: '0.85rem', color: '#192a3d' }}>
                                                Pemerintah Provinsi Kalimantan Selatan
                                            </div>
                                            <div className="fw-bold text-uppercase" style={{ fontSize: '1.05rem', color: '#313187' }}>
                                                Badan Pendapatan Daerah (Bapenda)
                                            </div>
                                            <div style={{ fontSize: '0.78rem', color: '#475569' }}>
                                                Bukti Penerimaan Tiket Pengaduan / Permohonan Informasi Publik
                                            </div>
                                        </div>
                                    </div>

                                    <div className="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3 pb-3 border-bottom">
                                        <div>
                                            <div className="small text-muted">Nomor Tiket</div>
                                            <div className="h4 fw-bold mb-1 bpd-ticket-print-number" style={{ color: '#1e3a5f', letterSpacing: '0.03em' }}>
                                                {ticketResult.ticket_number}
                                            </div>
                                            {previewEmail && (
                                                <div className="small text-muted no-print">
                                                    <i className="bi bi-envelope-check text-success me-1" aria-hidden="true" />
                                                    Email konfirmasi telah dikirim ke <strong className="text-dark">{previewEmail}</strong> (Mode Simulasi)
                                                </div>
                                            )}
                                        </div>
                                        <div className="d-flex flex-wrap align-items-center gap-2 no-print">
                                            <button
                                                type="button"
                                                className="btn btn-sm btn-outline-secondary"
                                                onClick={() => handleCopy(ticketResult.ticket_number)}
                                            >
                                                <i className={`bi ${copiedTicket === ticketResult.ticket_number ? 'bi-check2' : 'bi-clipboard'} me-1`} aria-hidden="true" />
                                                {copiedTicket === ticketResult.ticket_number ? 'Tersalin!' : 'Salin Nomor Tiket'}
                                            </button>
                                            <button
                                                type="button"
                                                className="btn btn-sm btn-outline-primary"
                                                onClick={() => setShowEmailPreview(true)}
                                            >
                                                <i className="bi bi-envelope-open me-1" aria-hidden="true" /> Pratinjau Email
                                            </button>
                                            <button
                                                type="button"
                                                className="btn btn-sm btn-bpd-primary"
                                                onClick={() => window.print()}
                                            >
                                                <i className="bi bi-printer me-1" aria-hidden="true" /> Cetak Bukti Tiket
                                            </button>
                                            <span
                                                className={`badge ${
                                                    ticketResult.status === 'Selesai'
                                                        ? 'bg-success-subtle text-success-emphasis'
                                                        : ticketResult.status === 'Diproses'
                                                          ? 'bg-warning-subtle text-warning-emphasis'
                                                          : 'bg-danger-subtle text-danger-emphasis'
                                                }`}
                                            >
                                                {ticketResult.status}
                                            </span>
                                        </div>
                                    </div>

                                    <div className="row g-3 small mb-3">
                                        <div className="col-md-6">
                                            <div className="text-muted">Nama Pelapor</div>
                                            <div className="fw-semibold text-dark">{ticketResult.reporter_name}</div>
                                        </div>
                                        <div className="col-md-6">
                                            <div className="text-muted">Email Pelapor</div>
                                            <div className="fw-semibold text-dark text-break">{previewEmail || '-'}</div>
                                        </div>
                                        <div className="col-md-6">
                                            <div className="text-muted">Jenis Layanan</div>
                                            <div className="fw-semibold text-dark">{ticketResult.type_label}</div>
                                        </div>
                                        <div className="col-md-6">
                                            <div className="text-muted">Unit / UPPD Terkait</div>
                                            <div className="fw-semibold text-dark">{ticketResult.uppd_name}</div>
                                        </div>
                                        <div className="col-md-6">
                                            <div className="text-muted">Tanggal Laporan</div>
                                            <div className="fw-semibold text-dark">{ticketResult.created_at_label} WITA</div>
                                        </div>
                                        <div className="col-md-6">
                                            <div className="text-muted">Status Tiket</div>
                                            <div className="fw-semibold text-dark">{ticketResult.status}</div>
                                        </div>
                                        <div className="col-12">
                                            <div className="text-muted">Subjek / Perihal</div>
                                            <div className="fw-semibold text-dark">{ticketResult.subject}</div>
                                        </div>
                                        <div className="col-12">
                                            <div className="text-muted">Uraian</div>
                                            <div className="text-dark">{ticketResult.message}</div>
                                        </div>
                                    </div>

                                    <div className="p-3 bg-light rounded-2 border">
                                        <div className="small fw-bold text-dark mb-1">Tanggapan Resmi Petugas</div>
                                        {ticketResult.official_response ? (
                                            <>
                                                <p className="small text-dark mb-2">{ticketResult.official_response}</p>
                                                <small className="text-muted">
                                                    Ditanggapi oleh {ticketResult.responder_name || 'Petugas'} pada {ticketResult.responded_at_label} ({ticketResult.response_duration})
                                                </small>
                                            </>
                                        ) : (
                                            <p className="small text-muted mb-0">Laporan Anda sedang menunggu peninjauan petugas.</p>
                                        )}
                                    </div>
                                </div>
                            )}
                        </div>
                    </div>
                )}
            </div>

            {showEmailPreview && ticketResult && (
                <>
                    <div
                        className="modal fade show d-block no-print"
                        tabIndex="-1"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="emailPreviewModalTitle"
                        onClick={() => setShowEmailPreview(false)}
                    >
                        <div className="modal-dialog modal-lg modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                            <div className="modal-content rounded-3 overflow-hidden border shadow">
                                <div className="modal-header bg-light">
                                    <div>
                                        <h5 id="emailPreviewModalTitle" className="modal-title fw-bold mb-0">
                                            Pratinjau Email Konfirmasi (Mode Simulasi)
                                        </h5>
                                        <small className="text-muted">
                                            Kepada: {previewEmail || '-'} &bull; Subjek: [Bapenda Kalsel] Bukti Tiket Pengaduan {ticketResult.ticket_number}
                                        </small>
                                    </div>
                                    <button
                                        type="button"
                                        className="btn-close"
                                        aria-label="Tutup pratinjau email"
                                        onClick={() => setShowEmailPreview(false)}
                                    />
                                </div>
                                <div className="modal-body p-3 p-md-4" style={{ backgroundColor: '#f1f5f9' }}>
                                    <div className="bg-white border rounded-3 overflow-hidden mx-auto" style={{ maxWidth: '600px' }}>
                                        <div style={{ backgroundColor: '#192a3d', color: '#ffffff', padding: '18px 22px' }}>
                                            <div className="fw-bold">Bapenda Provinsi Kalimantan Selatan</div>
                                            <div className="small" style={{ opacity: 0.85 }}>
                                                Konfirmasi Penerimaan Pengaduan / Permohonan Informasi
                                            </div>
                                        </div>
                                        <div className="p-4 small" style={{ color: '#1e293b', lineHeight: 1.6 }}>
                                            <p className="mb-2">
                                                Yth. <strong>{ticketResult.reporter_name}</strong>,
                                            </p>
                                            <p className="mb-3">
                                                Terima kasih telah menghubungi Badan Pendapatan Daerah Provinsi Kalimantan Selatan. Laporan Anda telah kami terima dengan rincian berikut:
                                            </p>
                                            <table className="table table-sm table-bordered mb-3">
                                                <tbody>
                                                    <tr>
                                                        <th className="bg-light text-muted fw-semibold" style={{ width: '40%' }}>Nomor Tiket</th>
                                                        <td className="fw-bold" style={{ color: '#1e3a5f' }}>{ticketResult.ticket_number}</td>
                                                    </tr>
                                                    <tr>
                                                        <th className="bg-light text-muted fw-semibold">Nama Pelapor &amp; Email</th>
                                                        <td>{ticketResult.reporter_name} ({previewEmail || '-'})</td>
                                                    </tr>
                                                    <tr>
                                                        <th className="bg-light text-muted fw-semibold">Jenis Layanan</th>
                                                        <td>{ticketResult.type_label}</td>
                                                    </tr>
                                                    <tr>
                                                        <th className="bg-light text-muted fw-semibold">Unit / UPPD Terkait</th>
                                                        <td>{ticketResult.uppd_name}</td>
                                                    </tr>
                                                    <tr>
                                                        <th className="bg-light text-muted fw-semibold">Subjek / Perihal</th>
                                                        <td>{ticketResult.subject}</td>
                                                    </tr>
                                                    <tr>
                                                        <th className="bg-light text-muted fw-semibold">Tanggal Laporan</th>
                                                        <td>{ticketResult.created_at_label} WITA</td>
                                                    </tr>
                                                    <tr>
                                                        <th className="bg-light text-muted fw-semibold">Status</th>
                                                        <td className="fw-bold">{ticketResult.status}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div className="text-center my-3">
                                                <a
                                                    href={trackingPath}
                                                    className="btn btn-bpd-indigo btn-sm px-4"
                                                    onClick={() => setShowEmailPreview(false)}
                                                >
                                                    Cek Status Tiket
                                                </a>
                                            </div>
                                            <p className="text-muted mb-0" style={{ fontSize: '0.78rem' }}>
                                                Simpan nomor tiket ini untuk memantau status tindak lanjut. Email ini disimulasikan melalui log lokal (<code>MAIL_MAILER=log</code>).
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div className="modal-footer py-2">
                                    <button type="button" className="btn btn-sm btn-secondary" onClick={() => setShowEmailPreview(false)}>
                                        Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div className="modal-backdrop fade show no-print" onClick={() => setShowEmailPreview(false)} />
                </>
            )}
        </FrontendLayout>
    );
}
