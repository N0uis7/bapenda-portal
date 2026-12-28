import React, { useState } from 'react';
import { Link, WhenVisible, router, usePage } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

function statusBadgeClass(status) {
    if (status === 'Baru') return 'bg-danger-subtle text-danger-emphasis';
    if (status === 'Diproses') return 'bg-warning-subtle text-warning-emphasis';
    if (status === 'Selesai') return 'bg-success-subtle text-success-emphasis';
    return 'bg-secondary-subtle text-secondary-emphasis';
}

export default function AdminComplaintsIndex({ complaintItems = [], complaintMeta = {}, filters = {} }) {
    const { auth } = usePage().props;
    const isAdmin = auth?.user?.role === 'admin';
    const [keyword, setKeyword] = useState(filters.q || '');
    const [status, setStatus] = useState(filters.status || '');
    const [type, setType] = useState(filters.type || '');

    const applyFilter = (event) => {
        event.preventDefault();
        const params = {};
        if (keyword.trim()) params.q = keyword.trim();
        if (status) params.status = status;
        if (type) params.type = type;
        router.get('/admin/complaints', params);
    };

    const handleDelete = (item) => {
        if (window.confirm(`Hapus tiket "${item.ticket_number}"?`)) {
            router.delete(`/admin/complaints/${item.id}`);
        }
    };

    return (
        <AdminLayout title="Tiket Pengaduan" pageTitle="Manajemen Pengaduan & Permohonan Informasi">
            <div className="card-admin">
                <div className="card-header">
                    <form onSubmit={applyFilter} className="row g-2 align-items-center">
                        <div className="col-md-4">
                            <input
                                type="text"
                                value={keyword}
                                onChange={(e) => setKeyword(e.target.value)}
                                className="form-control form-control-sm"
                                placeholder="Cari No. Tiket, Nama, atau Subjek..."
                            />
                        </div>
                        <div className="col-md-3">
                            <select value={status} onChange={(e) => setStatus(e.target.value)} className="form-select form-select-sm">
                                <option value="">Semua Status</option>
                                <option value="Baru">Baru</option>
                                <option value="Diproses">Diproses</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                        <div className="col-md-3">
                            <select value={type} onChange={(e) => setType(e.target.value)} className="form-select form-select-sm">
                                <option value="">Semua Jenis</option>
                                <option value="pengaduan">Pengaduan Layanan</option>
                                <option value="permohonan_informasi">Permohonan Informasi</option>
                                <option value="pertanyaan_pajak">Pertanyaan Pajak</option>
                            </select>
                        </div>
                        <div className="col-md-2 d-flex gap-1">
                            <button type="submit" className="btn btn-sm btn-primary flex-grow-1">Filter</button>
                            <Link href="/admin/complaints" className="btn btn-sm btn-light border">Reset</Link>
                        </div>
                    </form>
                </div>

                <div className="table-responsive">
                    <table className="table table-hover align-middle mb-0 small">
                        <thead className="table-light">
                            <tr>
                                <th>No. Tiket</th>
                                <th>Pelapor</th>
                                <th>Jenis &amp; UPPD</th>
                                <th>Subjek</th>
                                <th>Status</th>
                                <th>Tanggal &amp; Umur Tiket</th>
                                <th className="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {complaintItems.length === 0 ? (
                                <tr><td colSpan={7} className="text-center text-muted py-4">Tidak ada tiket pengaduan.</td></tr>
                            ) : (
                                complaintItems.map((item) => (
                                    <tr key={item.id}>
                                        <td className="fw-bold text-nowrap" style={{ color: '#1e3a5f' }}>{item.ticket_number}</td>
                                        <td>
                                            <div className="fw-semibold">{item.reporter_name}</div>
                                            <small className="text-muted">{item.reporter_phone}</small>
                                        </td>
                                        <td>
                                            <div>{item.type_label}</div>
                                            <small className="text-muted">{item.uppd_name}</small>
                                        </td>
                                        <td>{item.subject.length > 45 ? `${item.subject.slice(0, 45)}...` : item.subject}</td>
                                        <td>
                                            <span className={`badge ${statusBadgeClass(item.status)}`}>{item.status}</span>
                                        </td>
                                        <td>
                                            <div>{item.created_at_label}</div>
                                            <small className={item.is_overdue ? 'text-danger fw-semibold' : 'text-muted'}>
                                                {item.age_human}
                                                {item.is_overdue && (
                                                    <span className="badge bg-danger-subtle text-danger-emphasis ms-1">&gt; 7 hari</span>
                                                )}
                                            </small>
                                            {item.responded_at_label && (
                                                <div className="text-muted" style={{ fontSize: '0.72rem' }}>Direspon: {item.responded_at_label}</div>
                                            )}
                                        </td>
                                        <td className="text-end">
                                            <div className="d-flex justify-content-end gap-1">
                                                <Link href={`/admin/complaints/${item.id}`} className="btn btn-sm btn-primary text-nowrap">Proses</Link>
                                                {isAdmin && (
                                                    <button
                                                        type="button"
                                                        onClick={() => handleDelete(item)}
                                                        className="btn btn-sm btn-outline-danger"
                                                        aria-label={`Hapus tiket ${item.ticket_number}`}
                                                    >
                                                        <i className="bi bi-trash" />
                                                    </button>
                                                )}
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>

                {complaintMeta.next_page && (
                    <WhenVisible
                        always
                        params={{
                            data: {
                                q: filters.q || undefined,
                                status: filters.status || undefined,
                                type: filters.type || undefined,
                                page: complaintMeta.next_page,
                            },
                            only: ['complaintItems', 'complaintMeta'],
                        }}
                        buffer={200}
                        fallback={
                            <div className="text-center py-3 text-muted small">
                                <span className="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" />
                                Memuat tiket lainnya...
                            </div>
                        }
                    >
                        <div className="text-center py-2 text-muted small">
                            Menampilkan {complaintItems.length} dari {complaintMeta.total} tiket...
                        </div>
                    </WhenVisible>
                )}
            </div>
        </AdminLayout>
    );
}
