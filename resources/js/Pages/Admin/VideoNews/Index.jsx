import React, { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import Pagination from '@/Components/Pagination';

export default function AdminVideoNewsIndex({ videos, filters = {} }) {
    const [keyword, setKeyword] = useState(filters.q || '');
    const [status, setStatus] = useState(filters.status || '');

    const applyFilter = (event) => {
        event.preventDefault();
        const params = {};
        if (keyword.trim()) params.q = keyword.trim();
        if (status) params.status = status;
        router.get('/admin/video-news', params);
    };

    const handleDelete = (item) => {
        if (window.confirm(`Hapus berita video "${item.title}"?`)) {
            router.delete(`/admin/video-news/${item.id}`);
        }
    };

    return (
        <AdminLayout title="Berita Video" pageTitle="Manajemen Berita Video (YouTube)">
            <div className="card-admin">
                <div className="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <form onSubmit={applyFilter} className="d-flex flex-wrap gap-2">
                        <input
                            type="text"
                            value={keyword}
                            onChange={(e) => setKeyword(e.target.value)}
                            className="form-control form-control-sm"
                            placeholder="Cari judul video..."
                            style={{ width: '220px' }}
                        />
                        <select
                            value={status}
                            onChange={(e) => setStatus(e.target.value)}
                            className="form-select form-select-sm"
                            style={{ minWidth: '145px', width: 'auto' }}
                        >
                            <option value="">Semua Status</option>
                            <option value="published">Terbit</option>
                            <option value="draft">Draf</option>
                        </select>
                        <button type="submit" className="btn btn-sm btn-outline-primary">Filter</button>
                    </form>
                    <Link href="/admin/video-news/create" className="btn btn-sm btn-primary">
                        <i className="bi bi-plus-lg me-1" /> Tambah Video
                    </Link>
                </div>

                <div className="table-responsive">
                    <table className="table table-hover align-middle mb-0 small">
                        <thead className="table-light">
                            <tr>
                                <th style={{ width: '100px' }}>Thumb</th>
                                <th>Judul &amp; Deskripsi</th>
                                <th>Tautan YouTube</th>
                                <th>Status</th>
                                <th>Tanggal Terbit</th>
                                <th className="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {videos.data.length === 0 ? (
                                <tr><td colSpan={6} className="text-center text-muted py-4">Belum ada data berita video.</td></tr>
                            ) : (
                                videos.data.map((item) => (
                                    <tr key={item.id}>
                                        <td>
                                            <img src={item.thumbnail_url} alt="" className="rounded" style={{ width: '84px', height: '48px', objectFit: 'cover' }} />
                                        </td>
                                        <td>
                                            <div className="fw-semibold">{item.title}</div>
                                            {item.description && <small className="text-muted">{item.description.length > 70 ? `${item.description.slice(0, 70)}...` : item.description}</small>}
                                        </td>
                                        <td>
                                            <a href={item.video_url} target="_blank" rel="noopener noreferrer" className="text-decoration-none">
                                                <i className="bi bi-youtube text-danger me-1" />
                                                {item.video_url.length > 38 ? `${item.video_url.slice(0, 38)}...` : item.video_url}
                                            </a>
                                        </td>
                                        <td>
                                            <span className={`badge ${item.is_published ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis'}`}>
                                                {item.is_published ? 'TERBIT' : 'DRAF'}
                                            </span>
                                        </td>
                                        <td>{item.published_at_label}</td>
                                        <td className="text-end text-nowrap">
                                            <div className="d-flex justify-content-end gap-1">
                                                <Link href={`/admin/video-news/${item.id}/edit`} className="btn btn-sm btn-admin-edit" aria-label={`Edit ${item.title}`}>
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
                <div className="p-3"><Pagination links={videos.links} /></div>
            </div>
        </AdminLayout>
    );
}
