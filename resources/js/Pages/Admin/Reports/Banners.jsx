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

export default function ReportsBanners({ items = [], summary = {}, filters = {} }) {
    const [formState, setFormState] = useState({
        start_date: filters.start_date || '',
        end_date: filters.end_date || '',
        is_active: filters.is_active ?? '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        router.get('/admin/reports/banners', formState);
    };

    const pdfUrl = `/admin/reports/banners?${buildQuery(formState, { export_pdf: 1 })}`;

    return (
        <AdminLayout title="Laporan Inventaris Banner" pageTitle="Laporan Inventarisasi Banner & Media Kampanye Pajak">
            <div className="card-admin p-3 mb-3 no-print">
                <form onSubmit={handleSubmit} className="row g-2 align-items-end filter-form">
                    <div className="col-md-3">
                        <label className="form-label small fw-semibold">Dari Tanggal Penayangan</label>
                        <input type="date" value={formState.start_date} onChange={(e) => setFormState({ ...formState, start_date: e.target.value })} className="form-control form-control-sm" />
                    </div>
                    <div className="col-md-3">
                        <label className="form-label small fw-semibold">Sampai Tanggal</label>
                        <input type="date" value={formState.end_date} onChange={(e) => setFormState({ ...formState, end_date: e.target.value })} className="form-control form-control-sm" />
                    </div>
                    <div className="col-md-3">
                        <label className="form-label small fw-semibold">Status Banner</label>
                        <select value={formState.is_active} onChange={(e) => setFormState({ ...formState, is_active: e.target.value })} className="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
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
                <PrintHeader title="Laporan Inventarisasi Banner & Media Kampanye Pajak" startDate={filters.start_date} endDate={filters.end_date} />

                <div className="d-flex flex-wrap gap-2 mb-3 small">
                    <span className="badge bg-secondary-subtle text-secondary-emphasis">Total Banner: {summary.total ?? 0}</span>
                    <span className="badge bg-success-subtle text-success-emphasis">Aktif: {summary.aktif ?? 0}</span>
                    <span className="badge bg-secondary-subtle text-secondary-emphasis">Nonaktif: {summary.nonaktif ?? 0}</span>
                </div>

                <div className="table-responsive">
                    <table className="table table-bordered table-hover align-middle small mb-0">
                        <thead className="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Urutan</th>
                                <th>Judul Banner Kampanye</th>
                                <th>Subjudul / Pesan</th>
                                <th>Periode Penayangan</th>
                                <th>Status</th>
                                <th>Pengunggah</th>
                            </tr>
                        </thead>
                        <tbody>
                            {items.length === 0 ? (
                                <tr><td colSpan={7} className="text-center text-muted py-3">Tidak ada data banner pada periode ini.</td></tr>
                            ) : (
                                items.map((item, idx) => (
                                    <tr key={item.id}>
                                        <td>{idx + 1}</td>
                                        <td>{item.sort_order}</td>
                                        <td className="fw-semibold">{item.title}</td>
                                        <td>{item.subtitle}</td>
                                        <td>{item.period_label}</td>
                                        <td>
                                            <span className={`badge ${item.is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis'}`}>
                                                {item.is_active ? 'AKTIF' : 'NONAKTIF'}
                                            </span>
                                        </td>
                                        <td>{item.creator_name}</td>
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
