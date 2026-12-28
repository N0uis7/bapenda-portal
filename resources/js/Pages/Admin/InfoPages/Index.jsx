import React from 'react';
import { Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import Pagination from '@/Components/Pagination';

export default function AdminInfoPagesIndex({ pages, section = null }) {
    const label = section === 'ppid' ? 'PPID Pelaksana' : section === 'data' ? 'Data & Regulasi' : 'Data & PPID';

    const handleDelete = (item) => {
        if (window.confirm(`Hapus halaman "${item.title}"?`)) {
            router.delete(`/admin/info-pages/${item.id}`);
        }
    };

    return (
        <AdminLayout title={label} pageTitle={`Manajemen Konten ${label}`}>
            <div className="card-admin">
                <div className="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div className="d-flex gap-2">
                        <Link href="/admin/info-pages?section=data" className={`btn btn-sm ${section === 'data' ? 'btn-primary' : 'btn-outline-secondary'}`}>Data &amp; Regulasi</Link>
                        <Link href="/admin/info-pages?section=ppid" className={`btn btn-sm ${section === 'ppid' ? 'btn-primary' : 'btn-outline-secondary'}`}>PPID Pelaksana</Link>
                    </div>
                    <Link href={`/admin/info-pages/create?section=${section || 'data'}`} className="btn btn-sm btn-primary">
                        <i className="bi bi-plus-lg me-1" /> Tambah Halaman
                    </Link>
                </div>
                <div className="table-responsive">
                    <table className="table table-hover align-middle mb-0 small">
                        <thead className="table-light">
                            <tr>
                                <th>Urutan</th>
                                <th>Bagian</th>
                                <th>Judul &amp; Slug</th>
                                <th>Dokumen</th>
                                <th>Status</th>
                                <th className="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {pages.data.length === 0 ? (
                                <tr><td colSpan={6} className="text-center text-muted py-4">Belum ada data halaman.</td></tr>
                            ) : (
                                pages.data.map((item) => (
                                    <tr key={item.id}>
                                        <td><span className="badge bg-secondary-subtle text-secondary-emphasis">{item.sort_order}</span></td>
                                        <td><span className="badge bg-light text-dark border text-uppercase">{item.section}</span></td>
                                        <td>
                                            <div className="fw-semibold">{item.title}</div>
                                            <span className="admin-code-mono">/{item.section}/{item.slug}</span>
                                        </td>
                                        <td>{item.documents_count} tautan</td>
                                        <td>
                                            <span className={`badge ${item.is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis'}`}>
                                                {item.is_active ? 'AKTIF' : 'NONAKTIF'}
                                            </span>
                                        </td>
                                        <td className="text-end">
                                            <div className="d-flex justify-content-end gap-1">
                                                <a href={`/${item.section}/${item.slug}`} target="_blank" rel="noopener noreferrer" className="btn btn-sm btn-outline-secondary" title="Lihat di Portal">
                                                    <i className="bi bi-eye" />
                                                </a>
                                                <Link href={`/admin/info-pages/${item.id}/edit`} className="btn btn-sm btn-admin-edit" aria-label={`Edit ${item.title}`}>
                                                    <i className="bi bi-pencil" />
                                                </Link>
                                                <button type="button" onClick={() => handleDelete(item)} className="btn btn-sm btn-outline-danger" aria-label={`Hapus ${item.title}`}>
                                                    <i className="bi bi-trash" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>
                <div className="p-3"><Pagination links={pages.links} /></div>
            </div>
        </AdminLayout>
    );
}
