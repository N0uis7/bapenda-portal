import React from 'react';
import { Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function AdminComplaintsShow({ complaint }) {
    const form = useForm({
        status: complaint.status,
        official_response: complaint.official_response || '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        form.put(`/admin/complaints/${complaint.id}`);
    };

    return (
        <AdminLayout
            title={`Tiket ${complaint.ticket_number}`}
            pageTitle={`Detail & Tindak Lanjut Tiket ${complaint.ticket_number}`}
        >
            <div className="row g-4">
                <div className="col-lg-7">
                    <div className="card-admin p-4">
                        <div className="d-flex justify-content-between align-items-start gap-2 mb-3 pb-3 border-bottom">
                            <div>
                                <div className="small text-muted">Nomor Tiket</div>
                                <div className="h5 fw-bold mb-0" style={{ color: '#1e3a5f' }}>{complaint.ticket_number}</div>
                            </div>
                            <span
                                className={`badge ${
                                    complaint.status === 'Selesai'
                                        ? 'bg-success-subtle text-success-emphasis'
                                        : complaint.status === 'Diproses'
                                          ? 'bg-warning-subtle text-warning-emphasis'
                                          : 'bg-danger-subtle text-danger-emphasis'
                                }`}
                            >
                                {complaint.status}
                            </span>
                        </div>

                        <div className="row g-3 small mb-3">
                            <div className="col-md-6">
                                <div className="text-muted">Pelapor</div>
                                <div className="fw-semibold">{complaint.reporter_name}</div>
                            </div>
                            <div className="col-md-6">
                                <div className="text-muted">Kontak</div>
                                <div>{complaint.reporter_email} / {complaint.reporter_phone}</div>
                            </div>
                            <div className="col-md-6">
                                <div className="text-muted">Jenis Layanan</div>
                                <div className="fw-semibold">{complaint.type_label}</div>
                            </div>
                            <div className="col-md-6">
                                <div className="text-muted">Unit UPPD</div>
                                <div className="fw-semibold">{complaint.uppd_name}</div>
                            </div>
                            <div className="col-12">
                                <div className="text-muted">Tanggal Masuk</div>
                                <div>{complaint.created_at_label}</div>
                            </div>
                            <div className="col-12">
                                <div className="text-muted">Perihal</div>
                                <div className="fw-semibold">{complaint.subject}</div>
                            </div>
                            <div className="col-12">
                                <div className="text-muted mb-1">Uraian</div>
                                <div className="p-3 bg-light border rounded-2" style={{ whiteSpace: 'pre-line' }}>
                                    {complaint.message}
                                </div>
                            </div>
                            {complaint.has_attachment && (
                                <div className="col-12">
                                    <a href={complaint.attachment_url} target="_blank" rel="noopener noreferrer" className="btn btn-sm btn-outline-primary">
                                        <i className="bi bi-paperclip me-1" /> Unduh / Lihat Lampiran
                                    </a>
                                </div>
                            )}
                        </div>
                    </div>
                </div>

                <div className="col-lg-5">
                    <div className="card-admin p-4">
                        <h6 className="fw-bold mb-3">Form Tanggapan Resmi</h6>
                        <form onSubmit={handleSubmit}>
                            <div className="mb-3">
                                <label className="form-label small fw-semibold">Status Tiket</label>
                                <select
                                    value={form.data.status}
                                    onChange={(e) => form.setData('status', e.target.value)}
                                    className="form-select"
                                    required
                                >
                                    <option value="Baru">Baru</option>
                                    <option value="Diproses">Diproses</option>
                                    <option value="Selesai">Selesai</option>
                                </select>
                                <div className="form-text">
                                    Tiket <code>Baru</code> otomatis berubah menjadi <code>Diproses</code> jika tanggapan diisi. Status <code>Selesai</code> wajib menyertakan tanggapan resmi.
                                </div>
                            </div>

                            <div className="mb-3">
                                <label className="form-label small fw-semibold">Tanggapan Resmi Petugas</label>
                                <textarea
                                    rows="6"
                                    value={form.data.official_response}
                                    onChange={(e) => form.setData('official_response', e.target.value)}
                                    className={`form-control${form.errors.official_response ? ' is-invalid' : ''}`}
                                    placeholder="Tuliskan penjelasan atau tindak lanjut resmi..."
                                />
                                {form.errors.official_response && (
                                    <div className="invalid-feedback d-block">{form.errors.official_response}</div>
                                )}
                            </div>

                            {complaint.responded_at_label && (
                                <div className="small text-muted mb-3">
                                    Terakhir ditanggapi oleh <strong>{complaint.responder_name || 'Petugas'}</strong> pada {complaint.responded_at_label} ({complaint.response_duration})
                                </div>
                            )}

                            <div className="d-flex gap-2">
                                <button type="submit" className="btn btn-primary flex-grow-1" disabled={form.processing}>
                                    {form.processing ? 'Menyimpan...' : 'Simpan Tanggapan'}
                                </button>
                                <Link href="/admin/complaints" className="btn btn-light border">Kembali</Link>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
