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

export default function ReportsUppds({ items = [], regencies = [], filters = {} }) {
    const [formState, setFormState] = useState({
        start_date: filters.start_date || '',
        end_date: filters.end_date || '',
        regency: filters.regency || '',
        status: filters.status || '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        router.get('/admin/reports/uppds', formState);
    };

    const pdfUrl = `/admin/reports/uppds?${buildQuery(formState, { export_pdf: 1 })}`;

    return (
        <AdminLayout title="Laporan Direktori UPPD" pageTitle="Laporan Data Direktori Unit Pelayanan (UPPD / Samsat)">
            <div className="card-admin p-3 mb-3 no-print">
                <form onSubmit={handleSubmit} className="row g-2 align-items-end filter-form">
                    <div className="col-md-2">
                        <label className="form-label small fw-semibold">Dari Tanggal Input</label>
                        <input type="date" value={formState.start_date} onChange={(e) => setFormState({ ...formState, start_date: e.target.value })} className="form-control form-control-sm" />
                    </div>
                    <div className="col-md-2">
                        <label className="form-label small fw-semibold">Sampai Tanggal</label>
                        <input type="date" value={formState.end_date} onChange={(e) => setFormState({ ...formState, end_date: e.target.value })} className="form-control form-control-sm" />
                    </div>
                    <div className="col-md-3">
                        <label className="form-label small fw-semibold">Wilayah Kerja (Kab/Kota)</label>
                        <select value={formState.regency} onChange={(e) => setFormState({ ...formState, regency: e.target.value })} className="form-select form-select-sm">
                            <option value="">Semua Wilayah</option>
                            {regencies.map((reg) => (
                                <option key={reg} value={reg}>{reg}</option>
                            ))}
                        </select>
                    </div>
                    <div className="col-md-2">
                        <label className="form-label small fw-semibold">Status</label>
                        <select value={formState.status} onChange={(e) => setFormState({ ...formState, status: e.target.value })} className="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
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
                <PrintHeader title="Laporan Data Direktori Unit Pelayanan (UPPD / Samsat)" startDate={filters.start_date} endDate={filters.end_date} />

                <div className="table-responsive">
                    <table className="table table-bordered table-hover align-middle small mb-0">
                        <thead className="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Unit UPPD</th>
                                <th>Wilayah Kerja</th>
                                <th>Alamat Lengkap</th>
                                <th>Kontak</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            {items.length === 0 ? (
                                <tr><td colSpan={7} className="text-center text-muted py-3">Tidak ada data UPPD.</td></tr>
                            ) : (
                                items.map((item, idx) => (
                                    <tr key={item.id}>
                                        <td>{idx + 1}</td>
                                        <td className="text-nowrap fw-semibold" style={{ color: '#192a3d', whiteSpace: 'nowrap' }}>{item.code}</td>
                                        <td className="fw-semibold">{item.name}</td>
                                        <td>{item.regency}</td>
                                        <td>{item.address}</td>
                                        <td>{item.phone}<br /><small className="text-muted">{item.email}</small></td>
                                        <td>
                                            <span className={`badge ${item.status === 'aktif' ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis'}`}>
                                                {item.status.toUpperCase()}
                                            </span>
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
