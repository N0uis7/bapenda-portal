import React from 'react';
import { Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import Pagination from '@/Components/Pagination';

export default function AdminBannersIndex({ banners }) {
    const handleDelete = (banner) => {
        if (window.confirm(`Hapus banner "${banner.title}"?`)) {
            router.delete(`/admin/banners/${banner.id}`);
        }
    };

    return (
        <AdminLayout title="Banner & Slider" pageTitle="Manajemen Banner & Slider Beranda">
            <div className="card-admin">
                <div className="card-header d-flex justify-content-between align-items-center">
                    <span>Daftar Banner Informasi Pajak &amp; Promosi</span>
                    <Link href="/admin/banners/create" className="btn btn-sm btn-primary">
                        <i className="bi bi-plus-lg me-1" /> Tambah Banner
                    </Link>
                </div>
                <div className="table-responsive">
                    <table className="table table-hover align-middle mb-0 small">
                        <thead className="table-light">
                            <tr>
                                <th>Urutan</th>
                                <th>Gambar</th>
                                <th>Judul &amp; Subjudul</th>
                                <th>Periode Tayang</th>
                                <th>Status</th>
                                <th className="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {banners.data.length === 0 ? (
                                <tr><td colSpan={6} className="text-center text-muted py-4">Belum ada data banner.</td></tr>
                            ) : (
                                banners.data.map((banner) => (
                                    <tr key={banner.id}>
                                        <td><span className="badge bg-secondary-subtle text-secondary-emphasis">{banner.sort_order}</span></td>
                                        <td>
                                            <img src={banner.image_url} alt="" className="rounded" style={{ width: '110px', height: '54px', objectFit: 'cover' }} />
                                        </td>
                                        <td>
                                            <div className="fw-semibold">{banner.title}</div>
                                            <small className="text-muted">{banner.subtitle}</small>
                                        </td>
                                        <td>
                                            {banner.start_date_label} s.d. {banner.end_date_label}
                                            {banner.expiring_days_left !== null && (
                                                <div className="mt-1">
                                                    <span className="badge bg-warning-subtle text-warning-emphasis">
                                                        {banner.expiring_days_left === 0
                                                            ? 'Berakhir hari ini'
                                                            : `Berakhir ${banner.expiring_days_left} hari lagi`}
                                                    </span>
                                                </div>
                                            )}
                                        </td>
                                        <td>
                                            <span className={`badge ${banner.is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis'}`}>
                                                {banner.is_active ? 'AKTIF' : 'NONAKTIF'}
                                            </span>
                                        </td>
                                        <td className="text-end">
                                            <div className="d-flex justify-content-end gap-1">
                                                <a href={banner.link_url || '/'} target="_blank" rel="noopener noreferrer" className="btn btn-sm btn-outline-secondary" title="Lihat di Portal" aria-label={`Lihat banner ${banner.title} di portal`}>
                                                    <i className="bi bi-eye" />
                                                </a>
                                                <Link href={`/admin/banners/${banner.id}/edit`} className="btn btn-sm btn-admin-edit" title="Edit banner" aria-label={`Edit banner ${banner.title}`}>
                                                    <i className="bi bi-pencil" />
                                                </Link>
                                                <button type="button" onClick={() => handleDelete(banner)} className="btn btn-sm btn-outline-danger" title="Hapus banner" aria-label={`Hapus banner ${banner.title}`}>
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
                <div className="p-3"><Pagination links={banners.links} /></div>
            </div>
        </AdminLayout>
    );
}
