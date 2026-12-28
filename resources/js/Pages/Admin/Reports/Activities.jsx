import React, { useState } from 'react';
import { WhenVisible, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import PrintHeader from '@/Components/PrintHeader';

function buildQuery(params, extra = {}) {
    const search = new URLSearchParams();
    Object.entries({ ...params, ...extra }).forEach(([key, val]) => {
        if (val !== '' && val !== null && val !== undefined) search.set(key, String(val));
    });
    return search.toString();
}

export default function ReportsActivities({ activityItems = [], activityMeta = {}, users = [], modules = [], filters = {} }) {
    const [formState, setFormState] = useState({
        start_date: filters.start_date || '',
        end_date: filters.end_date || '',
        user_id: filters.user_id || '',
        module: filters.module || '',
        action: filters.action || '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        router.get('/admin/reports/activities', formState);
    };

    const pdfUrl = `/admin/reports/activities?${buildQuery(formState, { export_pdf: 1 })}`;

    return (
        <AdminLayout title="Laporan Log Aktivitas" pageTitle="Laporan Log Aktivitas Pengguna (Audit Trail)">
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
                        <label className="form-label small fw-semibold">Pengguna</label>
                        <select value={formState.user_id} onChange={(e) => setFormState({ ...formState, user_id: e.target.value })} className="form-select form-select-sm">
                            <option value="">Semua Pengguna</option>
                            {users.map((u) => (
                                <option key={u.id} value={u.id}>{u.name}</option>
                            ))}
                        </select>
                    </div>
                    <div className="col-md-2">
                        <label className="form-label small fw-semibold">Modul</label>
                        <select value={formState.module} onChange={(e) => setFormState({ ...formState, module: e.target.value })} className="form-select form-select-sm">
                            <option value="">Semua Modul</option>
                            {modules.map((mod) => (
                                <option key={mod} value={mod}>{mod}</option>
                            ))}
                        </select>
                    </div>
                    <div className="col-md-2">
                        <label className="form-label small fw-semibold">Aksi</label>
                        <select value={formState.action} onChange={(e) => setFormState({ ...formState, action: e.target.value })} className="form-select form-select-sm">
                            <option value="">Semua Aksi</option>
                            <option value="create">Create</option>
                            <option value="update">Update</option>
                            <option value="delete">Delete</option>
                            <option value="response">Response</option>
                            <option value="login">Login</option>
                        </select>
                    </div>
                    <div className="col-md-2 d-flex flex-wrap gap-1">
                        <button type="submit" className="btn btn-sm btn-primary"><i className="bi bi-funnel me-1" /> Tampilkan</button>
                        <a href={pdfUrl} className="btn btn-sm btn-danger"><i className="bi bi-file-earmark-pdf me-1" /> PDF</a>
                        <button type="button" onClick={() => window.print()} className="btn btn-sm btn-dark"><i className="bi bi-printer me-1" /></button>
                    </div>
                </form>
            </div>

            <div className="card-admin p-4">
                <PrintHeader title="Laporan Log Aktivitas Pengguna (Audit Trail Admin & Operator)" startDate={filters.start_date} endDate={filters.end_date} />

                <div className="table-responsive">
                    <table className="table table-bordered table-hover align-middle small mb-0">
                        <thead className="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Waktu Kejadian</th>
                                <th>Pengguna</th>
                                <th>Role</th>
                                <th>Aksi</th>
                                <th>Modul</th>
                                <th>Deskripsi Aktivitas</th>
                                <th>Alamat IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            {activityItems.length === 0 ? (
                                <tr><td colSpan={8} className="text-center text-muted py-3">Belum ada log aktivitas pada periode ini.</td></tr>
                            ) : (
                                activityItems.map((item, idx) => (
                                    <tr key={item.id}>
                                        <td>{idx + 1}</td>
                                        <td className="text-nowrap">{item.created_at_label}</td>
                                        <td className="fw-semibold">{item.user_name}</td>
                                        <td><span className="badge bg-light text-dark border">{String(item.user_role || '').toUpperCase()}</span></td>
                                        <td><span className="badge bg-info-subtle text-dark text-uppercase">{item.action}</span></td>
                                        <td>{item.module}</td>
                                        <td>{item.description}</td>
                                        <td><span className="admin-code-mono text-nowrap">{item.ip_address}</span></td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>

                {activityMeta.next_page && (
                    <WhenVisible
                        always
                        params={{
                            data: {
                                start_date: filters.start_date || undefined,
                                end_date: filters.end_date || undefined,
                                user_id: filters.user_id || undefined,
                                module: filters.module || undefined,
                                action: filters.action || undefined,
                                page: activityMeta.next_page,
                            },
                            only: ['activityItems', 'activityMeta'],
                        }}
                        buffer={200}
                        fallback={
                            <div className="text-center py-3 text-muted small">
                                <span className="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" />
                                Memuat log aktivitas lainnya...
                            </div>
                        }
                    >
                        <div className="text-center py-2 text-muted small">
                            Menampilkan {activityItems.length} dari {activityMeta.total} log...
                        </div>
                    </WhenVisible>
                )}
            </div>
        </AdminLayout>
    );
}
