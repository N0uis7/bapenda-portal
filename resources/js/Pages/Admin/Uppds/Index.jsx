import React, { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import Pagination from '@/Components/Pagination';

export default function AdminUppdsIndex({ uppds, filters = {} }) {
    const [keyword, setKeyword] = useState(filters.q || '');

    const applyFilter = (event) => {
        event.preventDefault();
        router.get('/admin/uppds', keyword.trim() ? { q: keyword.trim() } : {});
    };

    const handleDelete = (uppd) => {
        if (window.confirm(`Hapus UPPD "${uppd.name}"?`)) {
            router.delete(`/admin/uppds/${uppd.id}`);
        }
    };

    return (
        <AdminLayout title="Direktori UPPD" pageTitle="Manajemen Unit Pelayanan (UPPD / Samsat)">
            <div className="card-admin">
                <div className="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <form onSubmit={applyFilter} className="d-flex gap-2">
                        <input
                            type="text"
                            value={keyword}
                            onChange={(e) => setKeyword(e.target.value)}
                            className="form-control form-control-sm"
                            placeholder="Cari nama UPPD atau kabupaten..."
                            style={{ width: '240px' }}
                        />
                        <button type="submit" className="btn btn-sm btn-outline-primary">Cari</button>
                    </form>
                    <Link href="/admin/uppds/create" className="btn btn-sm btn-primary">
                        <i className="bi bi-plus-lg me-1" /> Tambah UPPD
                    </Link>
                </div>

                <div className="table-responsive">
                    <table className="table table-hover align-middle mb-0 small">
                        <thead className="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Unit UPPD</th>
                                <th>Wilayah</th>
                                <th>Telepon</th>
                                <th>Status</th>
                                <th className="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {uppds.data.map((uppd) => (
                                <tr key={uppd.id}>
                                    <td><span className="admin-code-mono text-nowrap">{uppd.code}</span></td>
                                    <td>
                                        <div className="fw-semibold">{uppd.name}</div>
                                        <small className="text-muted">{uppd.address.length > 55 ? `${uppd.address.slice(0, 55)}...` : uppd.address}</small>
                                    </td>
                                    <td>{uppd.regency}</td>
                                    <td>{uppd.phone || '-'}</td>
                                    <td>
                                        <span className={`badge ${uppd.status === 'aktif' ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis'}`}>
                                            {uppd.status.toUpperCase()}
                                        </span>
                                    </td>
                                    <td className="text-end">
                                        <div className="d-flex justify-content-end gap-1">
                                            <Link href={`/admin/uppds/${uppd.id}/edit`} className="btn btn-sm btn-admin-edit" aria-label={`Edit ${uppd.name}`}>
                                                <i className="bi bi-pencil" />
                                            </Link>
                                            <button type="button" onClick={() => handleDelete(uppd)} className="btn btn-sm btn-outline-danger" aria-label={`Hapus ${uppd.name}`}>
                                                <i className="bi bi-trash" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
                <div className="p-3"><Pagination links={uppds.links} /></div>
            </div>
        </AdminLayout>
    );
}
