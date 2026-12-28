import React from 'react';
import { Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import Pagination from '@/Components/Pagination';

export default function AdminGalleriesIndex({ galleries, filters = {} }) {
    const activeCat = filters.category || '';

    const handleDelete = (item) => {
        if (window.confirm(`Hapus foto "${item.title}"?`)) {
            router.delete(`/admin/galleries/${item.id}`);
        }
    };

    const categories = [
        { key: '', label: 'Semua' },
        { key: 'ucapan', label: 'Ucapan' },
        { key: 'kegiatan', label: 'Kegiatan' },
        { key: 'infografis', label: 'Infografis' },
    ];

    return (
        <AdminLayout title="Galeri Kegiatan" pageTitle="Manajemen Galeri Foto Kegiatan & Ucapan">
            <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div className="d-flex flex-wrap align-items-center gap-2">
                    {categories.map((cat) => (
                        <Link
                            key={cat.key || 'all'}
                            href={cat.key ? `/admin/galleries?category=${cat.key}` : '/admin/galleries'}
                            className={`btn btn-sm ${activeCat === cat.key ? 'btn-primary' : 'btn-outline-secondary bg-white'}`}
                        >
                            {cat.label}
                        </Link>
                    ))}
                </div>
                <Link href="/admin/galleries/create" className="btn btn-sm btn-primary">
                    <i className="bi bi-plus-lg me-1" /> Upload Foto Baru
                </Link>
            </div>

            <div className="row g-3">
                {galleries.data.length === 0 ? (
                    <div className="col-12">
                        <div className="alert alert-info">Belum ada foto galeri.</div>
                    </div>
                ) : (
                    galleries.data.map((item) => (
                        <div key={item.id} className="col-6 col-md-4 col-lg-3">
                            <div className="card-admin overflow-hidden h-100 d-flex flex-column">
                                <img src={item.image_url} alt={item.title} style={{ width: '100%', height: '190px', objectFit: 'cover' }} />
                                <div className="p-3 flex-grow-1 d-flex flex-column">
                                    <div className="d-flex justify-content-between align-items-center mb-1">
                                        <span className="badge bg-light text-dark border text-uppercase" style={{ fontSize: '0.68rem' }}>{item.category}</span>
                                        <span className={`badge ${item.is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis'}`} style={{ fontSize: '0.68rem' }}>
                                            {item.is_active ? 'Aktif' : 'Nonaktif'}
                                        </span>
                                    </div>
                                    <div className="fw-semibold small mb-1">{item.title.length > 50 ? `${item.title.slice(0, 50)}...` : item.title}</div>
                                    <small className="text-muted mb-3">{item.event_date_label}</small>
                                    <div className="mt-auto d-flex gap-1">
                                        <Link href={`/admin/galleries/${item.id}/edit`} className="btn btn-sm btn-admin-edit flex-grow-1">
                                            <i className="bi bi-pencil me-1" />Edit
                                        </Link>
                                        <button type="button" onClick={() => handleDelete(item)} className="btn btn-sm btn-outline-danger" aria-label={`Hapus ${item.title}`}>
                                            <i className="bi bi-trash" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ))
                )}
            </div>
            <div className="mt-4"><Pagination links={galleries.links} /></div>
        </AdminLayout>
    );
}
