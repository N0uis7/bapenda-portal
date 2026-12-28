import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import PrintHeader from '@/Components/PrintHeader';

function buildQuery(params, extra = {}) {
    const search = new URLSearchParams();
    Object.entries({ ...params, ...extra }).forEach(([key, val]) => {
        if (val !== '' && val !== null && val !== undefined) search.set(key, String(val));
    });
    return search.toString();
}

function statusBadge(status) {
    if (status === 'Baru') return 'bg-danger-subtle text-danger-emphasis';
    if (status === 'Diproses') return 'bg-warning-subtle text-warning-emphasis';
    if (status === 'Selesai') return 'bg-success-subtle text-success-emphasis';
    return 'bg-secondary-subtle text-secondary-emphasis';
}

export default function ReportsComplaints({ items = [], summary = {}, filters = {} }) {
    const [formState, setFormState] = useState({
        start_date: filters.start_date || '',
        end_date: filters.end_date || '',
        status: filters.status || '',
        type: filters.type || '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        router.get('/admin/reports/complaints', formState);
    };

    const pdfUrl = `/admin/reports/complaints?${buildQuery(formState, { export_pdf: 1 })}`;

    return (
        <AdminLayout title="Laporan Pengaduan Publik" pageTitle="Laporan Rekapitulasi Pengaduan & Permohonan Informasi Publik">
            <div className="card-admin p-3 mb-3 no-print">
                <form onSubmit={handleSubmit} className="row g-2 align-items-end filter-form">
                    <div className="col-md-2">
                        <label className="form-label small fw-semibold">Dari Tanggal</label>
                        <input type="date" value={formState.start_date} onChange={(e) => setFormState({ ...formState, start_date: e.target.value })} className="form-control form-control-sm" />
                    </div>
                    <div className="col-md-2">
                        <label className="form-label small fw-semibold">Sampai Tanggal</label>
                        <input type="date" value={formState.end_date} onChange={(e) => setFormState({ ...formState, end_date: e.target.value })} className="form-control form-control-sm" />
                    </div>
                    <div className="col-md-2">
                        <label className="form-label small fw-semibold">Status</label>
                        <select value={formState.status} onChange={(e) => setFormState({ ...formState, status: e.target.value })} className="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="Baru">Baru</option>
                            <option value="Diproses">Diproses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                    <div className="col-md-3">
                        <label className="form-label small fw-semibold">Kategori Layanan</label>
                        <select value={formState.type} onChange={(e) => setFormState({ ...formState, type: e.target.value })} className="form-select form-select-sm">
                            <option value="">Semua Kategori</option>
                            <option value="pengaduan">Pengaduan Layanan</option>
                            <option value="permohonan_informasi">Permohonan Informasi</option>
                            <option value="pertanyaan_pajak">Pertanyaan Pajak</option>
                        </select>
                    </div>
                    <div className="col-md-3 d-flex flex-wrap gap-1">
                        <button type="submit" className="btn btn-sm btn-primary"><i className="bi bi-funnel me-1" /> Tampilkan</button>
                        <a href={pdfUrl} className="btn btn-sm btn-danger"><i className="bi bi-file-earmark-pdf me-1" /> Export PDF</a>
                        <button type="button" onClick={() => window.print()} className="btn btn-sm btn-dark"><i className="bi bi-printer me-1" /> Cetak</button>
                    </div>
                </form>
            </div>

            <div className="card-admin p-4">
                <PrintHeader title="Laporan Rekapitulasi Pengaduan & Permohonan Informasi Publik" startDate={filters.start_date} endDate={filters.end_date} />

                <div className="d-flex flex-wrap gap-2 mb-3 small">
                    <span className="badge bg-secondary-subtle text-secondary-emphasis">Total: {summary.total ?? 0}</span>
                    <span className="badge bg-danger-subtle text-danger-emphasis">Baru: {summary.baru ?? 0}</span>
                    <span className="badge bg-warning-subtle text-warning-emphasis">Diproses: {summary.diproses ?? 0}</span>
                    <span className="badge bg-success-subtle text-success-emphasis">Selesai: {summary.selesai ?? 0}</span>
                </div>

                <div className="table-responsive">
                    <table className="table table-bordered table-hover align-middle small mb-0">
                        <thead className="table-dark">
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
                            {items.length === 0 ? (
                                <tr><td colSpan={9} className="text-center text-muted py-3">Tidak ada tiket pengaduan pada periode ini.</td></tr>
                            ) : (
                                items.map((item, idx) => (
                                    <tr key={item.id}>
                                        <td>{idx + 1}</td>
                                        <td className="fw-bold text-nowrap" style={{ color: '#1e3a5f' }}>{item.ticket_number}</td>
                                        <td>{item.reporter_name}<br /><small className="text-muted">{item.reporter_phone}</small></td>
                                        <td>{item.type_label}</td>
                                        <td>{item.uppd_name}</td>
                                        <td>{item.subject}</td>
                                        <td><span className={`badge ${statusBadge(item.status)}`}>{item.status}</span></td>
                                        <td>{item.created_at_label}</td>
                                        <td>
                                            {item.responded_at_label ? (
                                                <>{item.responded_at_label}<br /><small className="text-success">({item.response_duration})</small></>
                                            ) : (
                                                <span className="text-muted">Belum ditanggapi</span>
                                            )}
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </AdminLayout>
    );
}
