import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import PrintHeader from '@/Components/PrintHeader';

function buildQuery(params, extra = {}) {
    const search = new URLSearchParams();
    Object.entries({ ...params, ...extra }).forEach(([key, val]) => {
        if (val !== '' && val !== null && val !== undefined) {
            search.set(key, String(val));
        }
    });
    return search.toString();
}

export default function ReportsNews({ items = [], summaryByCategory = [], totals = {}, categories = [], filters = {} }) {
    const [formState, setFormState] = useState({
        start_date: filters.start_date || '',
        end_date: filters.end_date || '',
        category_id: filters.category_id || '',
        status: filters.status || '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        router.get('/admin/reports/news', formState);
    };

    const pdfUrl = `/admin/reports/news?${buildQuery(formState, { export_pdf: 1 })}`;
    const totalPub = summaryByCategory.reduce((sum, row) => sum + Number(row.published || 0), 0);
    const totalDraft = summaryByCategory.reduce((sum, row) => sum + Number(row.draft || 0), 0);
    const totalAll = summaryByCategory.reduce((sum, row) => sum + Number(row.total || 0), 0);

    return (
        <AdminLayout title="Laporan Publikasi Berita" pageTitle="Laporan Rekapitulasi Publikasi Berita & Konten">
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
                    <div className="col-md-3">
                        <label className="form-label small fw-semibold">Kategori</label>
                        <select value={formState.category_id} onChange={(e) => setFormState({ ...formState, category_id: e.target.value })} className="form-select form-select-sm">
                            <option value="">Semua Kategori</option>
                            {categories.map((cat) => (
                                <option key={cat.id} value={cat.id}>{cat.name}</option>
                            ))}
                        </select>
                    </div>
                    <div className="col-md-2">
                        <label className="form-label small fw-semibold">Status</label>
                        <select value={formState.status} onChange={(e) => setFormState({ ...formState, status: e.target.value })} className="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="published">Terbit</option>
                            <option value="draft">Draf</option>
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
                <PrintHeader title="Laporan Rekapitulasi Publikasi Berita & Konten" startDate={filters.start_date} endDate={filters.end_date} />

                <div className="d-flex flex-wrap gap-3 border rounded-2 bg-light px-3 py-2 mb-3 small">
                    <span>Total Artikel: <strong className="text-dark">{totals.total ?? items.length}</strong></span>
                    <span className="text-muted">|</span>
                    <span>Terbit: <strong className="text-success">{totals.published ?? 0}</strong></span>
                    <span className="text-muted">|</span>
                    <span>Draf: <strong className="text-secondary">{totals.draft ?? 0}</strong></span>
                    <span className="text-muted">|</span>
                    <span>Total Views: <strong className="text-dark">{Number(totals.views || 0).toLocaleString('id-ID')}</strong></span>
                </div>

                <div className="table-responsive mb-4">
                    <table className="table table-bordered table-hover align-middle small">
                        <thead className="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Judul Berita / Konten</th>
                                <th>Kategori</th>
                                <th>Penulis / Operator</th>
                                <th>Status</th>
                                <th>Tanggal Terbit</th>
                                <th>Views</th>
                            </tr>
                        </thead>
                        <tbody>
                            {items.length === 0 ? (
                                <tr><td colSpan={7} className="text-center text-muted py-3">Tidak ada data berita pada periode ini.</td></tr>
                            ) : (
                                items.map((item, idx) => (
                                    <tr key={item.id}>
                                        <td>{idx + 1}</td>
                                        <td className="fw-semibold">{item.title}</td>
                                        <td>{item.category_name}</td>
                                        <td>{item.author_name}</td>
                                        <td>
                                            <span className={`badge ${item.status === 'published' ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis'}`}>
                                                {item.status === 'published' ? 'TERBIT' : 'DRAF'}
                                            </span>
                                        </td>
                                        <td>{item.published_at_label}</td>
                                        <td>{item.views_count}</td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>

                <h6 className="fw-bold mb-2">Rekapitulasi Total Konten per Kategori</h6>
                <div className="table-responsive" style={{ maxWidth: '580px' }}>
                    <table className="table table-bordered table-sm small mb-0">
                        <thead className="table-light">
                            <tr>
                                <th>Kategori</th>
                                <th>Terbit</th>
                                <th>Draf</th>
                                <th>Total Konten</th>
                            </tr>
                        </thead>
                        <tbody>
                            {summaryByCategory.map((row, idx) => (
                                <tr key={idx}>
                                    <td>{row.category}</td>
                                    <td>{row.published}</td>
                                    <td>{row.draft}</td>
                                    <td className="fw-bold">{row.total}</td>
                                </tr>
                            ))}
                        </tbody>
                        <tfoot className="table-light fw-bold">
                            <tr>
                                <td>Total</td>
                                <td>{totalPub}</td>
                                <td>{totalDraft}</td>
                                <td>{totalAll}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </AdminLayout>
    );
}
