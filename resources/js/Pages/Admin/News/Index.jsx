import React, { useState } from 'react';
import { Link, WhenVisible, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function AdminNewsIndex({ newsItems = [], newsMeta = {}, filters = {} }) {
    const [keyword, setKeyword] = useState(filters.q || '');
    const [status, setStatus] = useState(filters.status || '');

    const applyFilter = (event) => {
        event.preventDefault();
        const params = {};
        if (keyword.trim()) params.q = keyword.trim();
        if (status) params.status = status;
        router.get('/admin/news', params);
    };

    const handleDelete = (item) => {
        if (window.confirm(`Hapus berita "${item.title}"?`)) {
            router.delete(`/admin/news/${item.id}`);
        }
    };

    return (
        <AdminLayout title="Kelola Berita" pageTitle="Manajemen Berita & Artikel">
            <div className="card-admin">
                <div className="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <form onSubmit={applyFilter} className="d-flex flex-wrap gap-2">
                        <input
                            type="text"
                            value={keyword}
                            onChange={(e) => setKeyword(e.target.value)}
                            className="form-control form-control-sm"
                            placeholder="Cari judul..."
                            style={{ width: '220px' }}
                        />
                        <select
                            value={status}
                            onChange={(e) => setStatus(e.target.value)}
                            className="form-select form-select-sm"
                            style={{ minWidth: '155px', width: 'auto' }}
                        >
                            <option value="">Semua Status</option>
                            <option value="published">Terbit</option>
                            <option value="draft">Draf</option>
                        </select>
                        <button type="submit" className="btn btn-sm btn-outline-primary">Filter</button>
                    </form>
                    <Link href="/admin/news/create" className="btn btn-sm btn-primary">
                        <i className="bi bi-plus-lg me-1" /> Tulis Berita Baru
                    </Link>
                </div>

                <div className="table-responsive">
                    <table className="table table-hover align-middle mb-0 small">
                        <thead className="table-light">
                            <tr>
                                <th style={{ width: '75px' }}>Thumb</th>
                                <th>Judul Artikel</th>
                                <th>Kategori</th>
                                <th>Penulis</th>
                                <th>Status</th>
                                <th>Tanggal Terbit</th>
                                <th className="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {newsItems.length === 0 ? (
                                <tr><td colSpan={7} className="text-center text-muted py-4">Belum ada data berita.</td></tr>
                            ) : (
                                newsItems.map((item) => (
                                    <tr key={item.id}>
                                        <td>
                                            <img src={item.thumbnail_url} alt="" className="rounded" style={{ width: '60px', height: '44px', objectFit: 'cover' }} />
                                        </td>
                                        <td>
                                            <div className="fw-semibold">{item.title}</div>
                                            <small className="text-muted"><i className="bi bi-eye me-1" />{item.views_count} kali dibaca</small>
                                        </td>
                                        <td><span className="badge bg-light text-dark border">{item.category_name}</span></td>
                                        <td>{item.author_name}</td>
                                        <td>
                                            <span className={`badge ${item.status === 'published' ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis'}`}>
                                                {item.status === 'published' ? 'TERBIT' : 'DRAF'}
                                            </span>
                                        </td>
                                        <td>{item.published_at_label}</td>
                                        <td className="text-end">
                                            <div className="d-flex justify-content-end gap-1">
                                                <a href={`/berita/${item.slug}`} target="_blank" rel="noopener noreferrer" className="btn btn-sm btn-outline-secondary" title="Lihat di Portal" aria-label={`Lihat berita ${item.title} di portal`}>
                                                    <i className="bi bi-eye" />
                                                </a>
                                                <Link href={`/admin/news/${item.id}/edit`} className="btn btn-sm btn-admin-edit" title="Edit berita" aria-label={`Edit berita ${item.title}`}>
                                                    <i className="bi bi-pencil" />
                                                </Link>
                                                <button type="button" onClick={() => handleDelete(item)} className="btn btn-sm btn-outline-danger" title="Hapus berita" aria-label={`Hapus berita ${item.title}`}>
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

                {newsMeta.next_page && (
                    <WhenVisible
                        always
                        params={{
                            data: {
                                q: filters.q || undefined,
                                status: filters.status || undefined,
                                page: newsMeta.next_page,
                            },
                            only: ['newsItems', 'newsMeta'],
                        }}
                        buffer={200}
                        fallback={
                            <div className="text-center py-3 text-muted small">
                                <span className="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" />
                                Memuat berita lainnya...
                            </div>
                        }
                    >
                        <div className="text-center py-2 text-muted small">
                            Menampilkan {newsItems.length} dari {newsMeta.total} berita...
                        </div>
                    </WhenVisible>
                )}
            </div>
        </AdminLayout>
    );
}
