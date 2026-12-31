import React from 'react';
import { Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function AdminServicesForm({ service = null }) {
    const isEdit = Boolean(service?.id);
    const form = useForm({
        name: service?.name || '',
        icon: service?.icon || 'bi bi-grid-fill',
        category: service?.category || 'samsat',
        sort_order: service?.sort_order ?? 1,
        short_description: service?.short_description || '',
        detail_content: service?.detail_content || '',
        is_active: service?.is_active ?? true,
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        if (isEdit) {
            form.put(`/admin/services/${service.id}`);
        } else {
            form.post('/admin/services');
        }
    };

    return (
        <AdminLayout
            title={isEdit ? 'Edit Layanan' : 'Tambah Layanan'}
            pageTitle={isEdit ? 'Edit Layanan Publik' : 'Tambah Layanan Publik Baru'}
        >
            <div className="card-admin p-4">
                <form onSubmit={handleSubmit}>
                    <div className="row g-3">
                        <div className="col-md-6">
                            <label className="form-label small fw-semibold">Nama Layanan <span className="text-danger">*</span></label>
                            <input
                                type="text"
                                value={form.data.name}
                                onChange={(e) => form.setData('name', e.target.value)}
                                className={`form-control${form.errors.name ? ' is-invalid' : ''}`}
                                required
                            />
                            {form.errors.name && <div className="invalid-feedback">{form.errors.name}</div>}
                        </div>
                        <div className="col-md-3">
                            <label className="form-label small fw-semibold">Kategori <span className="text-danger">*</span></label>
                            <select
                                value={form.data.category}
                                onChange={(e) => form.setData('category', e.target.value)}
                                className={`form-select${form.errors.category ? ' is-invalid' : ''}`}
                                required
                            >
                                <option value="samsat">Layanan Samsat</option>
                                <option value="pajak_daerah">Pajak Daerah</option>
                            </select>
                            {form.errors.category && <div className="invalid-feedback">{form.errors.category}</div>}
                        </div>
                        <div className="col-md-3">
                            <label className="form-label small fw-semibold">Urutan <span className="text-danger">*</span></label>
                            <input
                                type="number"
                                min="1"
                                value={form.data.sort_order}
                                onChange={(e) => form.setData('sort_order', e.target.value)}
                                className={`form-control${form.errors.sort_order ? ' is-invalid' : ''}`}
                                required
                            />
                            {form.errors.sort_order && <div className="invalid-feedback">{form.errors.sort_order}</div>}
                        </div>
                        <div className="col-md-6">
                            <label className="form-label small fw-semibold">Kelas Ikon Bootstrap <span className="text-danger">*</span></label>
                            <input
                                type="text"
                                value={form.data.icon}
                                onChange={(e) => form.setData('icon', e.target.value)}
                                className={`form-control${form.errors.icon ? ' is-invalid' : ''}`}
                                required
                            />
                            {form.errors.icon && <div className="invalid-feedback">{form.errors.icon}</div>}
                        </div>
                        <div className="col-md-6 d-flex align-items-end">
                            <div className="form-check form-switch mb-2">
                                <input id="svcActive" type="checkbox" className="form-check-input" checked={Boolean(form.data.is_active)} onChange={(e) => form.setData('is_active', e.target.checked)} />
                                <label htmlFor="svcActive" className="form-check-label small fw-semibold">Layanan Aktif</label>
                            </div>
                        </div>
                        <div className="col-12">
                            <label className="form-label small fw-semibold">Deskripsi Singkat <span className="text-danger">*</span></label>
                            <textarea
                                rows="3"
                                value={form.data.short_description}
                                onChange={(e) => form.setData('short_description', e.target.value)}
                                className={`form-control${form.errors.short_description ? ' is-invalid' : ''}`}
                                required
                            />
                            {form.errors.short_description && <div className="invalid-feedback">{form.errors.short_description}</div>}
                        </div>
                        <div className="col-12">
                            <label className="form-label small fw-semibold">Konten Detail (Opsional)</label>
                            <textarea
                                rows="4"
                                value={form.data.detail_content}
                                onChange={(e) => form.setData('detail_content', e.target.value)}
                                className={`form-control${form.errors.detail_content ? ' is-invalid' : ''}`}
                            />
                            {form.errors.detail_content && <div className="invalid-feedback">{form.errors.detail_content}</div>}
                        </div>
                        <div className="col-12 pt-2 d-flex gap-2">
                            <button type="submit" className="btn btn-primary px-4" disabled={form.processing}>
                                {form.processing ? 'Menyimpan...' : 'Simpan'}
                            </button>
                            <Link href="/admin/services" className="btn btn-light border">Batal</Link>
                        </div>
                    </div>
                </form>
            </div>
        </AdminLayout>
    );
}
