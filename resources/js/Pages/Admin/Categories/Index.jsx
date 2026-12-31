import React, { useState } from 'react';
import { router, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import Pagination from '@/Components/Pagination';

export default function AdminCategoriesIndex({ categories }) {
    const createForm = useForm({ name: '', description: '' });
    const [editing, setEditing] = useState(null);
    const editForm = useForm({ name: '', description: '' });

    const handleCreate = (event) => {
        event.preventDefault();
        createForm.post('/admin/categories', {
            onSuccess: () => createForm.reset(),
        });
    };

    const startEdit = (cat) => {
        setEditing(cat);
        editForm.clearErrors();
        editForm.setData({ name: cat.name, description: cat.description || '' });
    };

    const handleUpdate = (event) => {
        event.preventDefault();
        if (!editing) return;
        editForm.put(`/admin/categories/${editing.id}`, {
            onSuccess: () => setEditing(null),
        });
    };

    const handleDelete = (cat) => {
        if (window.confirm(`Hapus kategori "${cat.name}"?`)) {
            router.delete(`/admin/categories/${cat.id}`);
        }
    };

    return (
        <AdminLayout title="Kategori Berita" pageTitle="Manajemen Kategori Berita">
            <div className="row g-4">
                <div className="col-lg-4">
                    <div className="card-admin p-4">
                        <h6 className="fw-bold mb-3">Tambah Kategori Baru</h6>
                        <form onSubmit={handleCreate}>
                            <div className="mb-3">
                                <label className="form-label small fw-semibold">Nama Kategori <span className="text-danger">*</span></label>
                                <input
                                    type="text"
                                    value={createForm.data.name}
                                    onChange={(e) => createForm.setData('name', e.target.value)}
                                    className={`form-control form-control-sm${createForm.errors.name ? ' is-invalid' : ''}`}
                                    required
                                />
                                {createForm.errors.name && <div className="invalid-feedback">{createForm.errors.name}</div>}
                            </div>
                            <div className="mb-3">
                                <label className="form-label small fw-semibold">Deskripsi</label>
                                <textarea
                                    rows="3"
                                    value={createForm.data.description}
                                    onChange={(e) => createForm.setData('description', e.target.value)}
                                    className={`form-control form-control-sm${createForm.errors.description ? ' is-invalid' : ''}`}
                                />
                                {createForm.errors.description && <div className="invalid-feedback">{createForm.errors.description}</div>}
                            </div>
                            <button type="submit" className="btn btn-sm btn-primary w-100" disabled={createForm.processing}>
                                <i className="bi bi-plus-lg me-1" /> Tambah Kategori
                            </button>
                        </form>
                    </div>
                </div>

                <div className="col-lg-8">
                    <div className="card-admin">
                        <div className="table-responsive">
                            <table className="table table-hover align-middle mb-0 small">
                                <thead className="table-light">
                                    <tr>
                                        <th>Nama Kategori</th>
                                        <th>Slug</th>
                                        <th>Jumlah Berita</th>
                                        <th className="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {categories.data.map((cat) => (
                                        <tr key={cat.id}>
                                            <td className="fw-semibold">{cat.name}</td>
                                            <td><span className="admin-code-mono">{cat.slug}</span></td>
                                            <td><span className="badge bg-info-subtle text-info-emphasis">{cat.news_count} Artikel</span></td>
                                            <td className="text-end">
                                                <div className="d-flex justify-content-end gap-1">
                                                    <button type="button" className="btn btn-sm btn-admin-edit" onClick={() => startEdit(cat)} aria-label={`Edit kategori ${cat.name}`}>
                                                        <i className="bi bi-pencil" />
                                                    </button>
                                                    <button type="button" className="btn btn-sm btn-outline-danger" onClick={() => handleDelete(cat)} aria-label={`Hapus kategori ${cat.name}`}>
                                                        <i className="bi bi-trash" />
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        <div className="p-3"><Pagination links={categories.links} /></div>
                    </div>
                </div>
            </div>

            {editing && (
                <>
                    <div className="modal fade show d-block" tabIndex="-1" role="dialog" aria-modal="true" onClick={() => setEditing(null)}>
                        <div className="modal-dialog" onClick={(e) => e.stopPropagation()}>
                            <form onSubmit={handleUpdate} className="modal-content">
                                <div className="modal-header">
                                    <h5 className="modal-title fw-bold">Edit Kategori</h5>
                                    <button type="button" className="btn-close" aria-label="Tutup" onClick={() => setEditing(null)} />
                                </div>
                                <div className="modal-body">
                                    <div className="mb-3">
                                        <label className="form-label small fw-semibold">Nama Kategori</label>
                                        <input
                                            type="text"
                                            value={editForm.data.name}
                                            onChange={(e) => editForm.setData('name', e.target.value)}
                                            className={`form-control${editForm.errors.name ? ' is-invalid' : ''}`}
                                            required
                                        />
                                        {editForm.errors.name && <div className="invalid-feedback">{editForm.errors.name}</div>}
                                    </div>
                                    <div>
                                        <label className="form-label small fw-semibold">Deskripsi</label>
                                        <textarea
                                            rows="3"
                                            value={editForm.data.description}
                                            onChange={(e) => editForm.setData('description', e.target.value)}
                                            className={`form-control${editForm.errors.description ? ' is-invalid' : ''}`}
                                        />
                                        {editForm.errors.description && <div className="invalid-feedback">{editForm.errors.description}</div>}
                                    </div>
                                </div>
                                <div className="modal-footer">
                                    <button type="button" className="btn btn-light border" onClick={() => setEditing(null)}>Batal</button>
                                    <button type="submit" className="btn btn-primary" disabled={editForm.processing}>Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div className="modal-backdrop fade show" onClick={() => setEditing(null)} />
                </>
            )}
        </AdminLayout>
    );
}
