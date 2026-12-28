import React from 'react';
import { Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import Pagination from '@/Components/Pagination';

export default function AdminServicesIndex({ services }) {
    const handleDelete = (svc) => {
        if (window.confirm(`Hapus layanan "${svc.name}"?`)) {
            router.delete(`/admin/services/${svc.id}`);
        }
    };

    return (
        <AdminLayout title="Layanan & Info Pajak" pageTitle="Manajemen Layanan Samsat & Info Pajak Daerah">
            <div className="card-admin">
                <div className="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <span className="d-block">Daftar Layanan Samsat &amp; Info Pajak Daerah</span>
                        <small className="text-muted fw-normal">
                            Terhubung ke halaman publik <a href="/direktori-layanan" target="_blank" rel="noopener noreferrer" className="text-decoration-none">Direktori Layanan Samsat</a>
                        </small>
                    </div>
                    <Link href="/admin/services/create" className="btn btn-sm btn-primary">
                        <i className="bi bi-plus-lg me-1" /> Tambah Layanan
                    </Link>
                </div>
                <div className="table-responsive">
                    <table className="table table-hover align-middle mb-0 small">
                        <thead className="table-light">
                            <tr>
                                <th>Urutan</th>
                                <th>Ikon</th>
                                <th>Nama Layanan</th>
                                <th>Kategori Layanan</th>
                                <th>Status</th>
                                <th className="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {services.data.map((svc) => (
                                <tr key={svc.id}>
                                    <td><span className="badge bg-secondary-subtle text-secondary-emphasis">{svc.sort_order}</span></td>
                                    <td><i className={`${svc.icon} fs-5`} style={{ color: '#1e3a5f' }} /></td>
                                    <td>
                                        <div className="fw-semibold">{svc.name}</div>
                                        <small className="text-muted">{svc.short_description.length > 65 ? `${svc.short_description.slice(0, 65)}...` : svc.short_description}</small>
                                    </td>
                                    <td><span className="badge bg-light text-dark border">{svc.category === 'samsat' ? 'Layanan Samsat' : 'Pajak Daerah'}</span></td>
                                    <td>
                                        <span className={`badge ${svc.is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis'}`}>
                                            {svc.is_active ? 'Aktif' : 'Nonaktif'}
                                        </span>
                                    </td>
                                    <td className="text-end">
                                        <div className="d-flex justify-content-end gap-1">
                                            <Link href={`/admin/services/${svc.id}/edit`} className="btn btn-sm btn-admin-edit" aria-label={`Edit layanan ${svc.name}`}>
                                                <i className="bi bi-pencil" />
                                            </Link>
                                            <button type="button" onClick={() => handleDelete(svc)} className="btn btn-sm btn-outline-danger" aria-label={`Hapus layanan ${svc.name}`}>
                                                <i className="bi bi-trash" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
                <div className="p-3"><Pagination links={services.links} /></div>
            </div>
        </AdminLayout>
    );
}
