import React, { useState } from 'react';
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

    const [trackTicket, setTrackTicket] = useState(searchedTicket);
    const [trackEmail, setTrackEmail] = useState(searchedEmail);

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
                    <div className="alert alert-success rounded-3 p-3 mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                        <div>
                            <i className="bi bi-check-circle-fill me-2" aria-hidden="true" />
                            {flashSuccess}
                        </div>
                        {lastTicketNumber && (
                            <button
                                type="button"
                                className="btn btn-sm btn-outline-success flex-shrink-0"
                                onClick={() => handleCopy(lastTicketNumber)}
                                aria-label={`Salin nomor tiket ${lastTicketNumber}`}
                            >
                                <i className={`bi ${copiedTicket === lastTicketNumber ? 'bi-check2' : 'bi-clipboard'} me-1`} aria-hidden="true" />
                                {copiedTicket === lastTicketNumber ? 'Tersalin!' : 'Salin Nomor Tiket'}
                            </button>
                        )}
                    </div>
                )}

                <ul className="nav nav-pills flex-column flex-sm-row mb-4 gap-2" role="tablist">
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
                            <div className="card border rounded-3 p-4 mb-4">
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
                                <div className="alert alert-warning rounded-3">
                                    <i className="bi bi-exclamation-triangle me-2" aria-hidden="true" />
                                    Tiket tidak ditemukan atau email pelapor tidak sesuai.
                                </div>
                            )}

                            {ticketResult && (
                                <div className="card border rounded-3 p-4">
                                    <div className="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3 pb-3 border-bottom">
                                        <div>
                                            <div className="small text-muted">Nomor Tiket</div>
                                            <div className="h5 fw-bold mb-0" style={{ color: '#1e3a5f' }}>
                                                {ticketResult.ticket_number}
                                            </div>
                                        </div>
                                        <div className="d-flex align-items-center gap-2">
                                            <button
                                                type="button"
                                                className="btn btn-sm btn-outline-secondary"
                                                onClick={() => handleCopy(ticketResult.ticket_number)}
                                            >
                                                <i className={`bi ${copiedTicket === ticketResult.ticket_number ? 'bi-check2' : 'bi-clipboard'} me-1`} aria-hidden="true" />
                                                {copiedTicket === ticketResult.ticket_number ? 'Tersalin!' : 'Salin Nomor Tiket'}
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
                                            <div className="text-muted">Pelapor</div>
                                            <div className="fw-semibold text-dark">{ticketResult.reporter_name}</div>
                                        </div>
                                        <div className="col-md-6">
                                            <div className="text-muted">Jenis / Unit</div>
                                            <div className="fw-semibold text-dark">
                                                {ticketResult.type_label} &bull; {ticketResult.uppd_name}
                                            </div>
                                        </div>
                                        <div className="col-12">
                                            <div className="text-muted">Perihal</div>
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
        </FrontendLayout>
    );
}
