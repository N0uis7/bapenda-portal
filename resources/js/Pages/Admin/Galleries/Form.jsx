import React from 'react';
import { Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import ImageUploadPreview from '@/Components/ImageUploadPreview';

export default function AdminGalleriesForm({ gallery = null, defaultDate = '' }) {
    const isEdit = Boolean(gallery?.id);
    const form = useForm({
        _method: isEdit ? 'PUT' : 'POST',
        title: gallery?.title || '',
        category: gallery?.category || 'kegiatan',
        event_date: gallery?.event_date || defaultDate,
        description: gallery?.description || '',
        is_active: gallery?.is_active ?? true,
        image: null,
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        form.post(isEdit ? `/admin/galleries/${gallery.id}` : '/admin/galleries', {
            forceFormData: true,
        });
    };

    return (
        <AdminLayout
            title={isEdit ? 'Edit Galeri' : 'Upload Foto Galeri'}
            pageTitle={isEdit ? 'Edit Foto Galeri' : 'Upload Foto Galeri Baru'}
        >
            <div className="card-admin p-4">
                <form onSubmit={handleSubmit}>
                    <div className="row g-3">
                        <div className="col-md-8">
                            <div className="mb-3">
                                <label className="form-label small fw-semibold">Judul Foto <span className="text-danger">*</span></label>
                                <input type="text" value={form.data.title} onChange={(e) => form.setData('title', e.target.value)} className="form-control" required />
                            </div>
                            <div className="row g-3 mb-3">
                                <div className="col-md-6">
                                    <label className="form-label small fw-semibold">Kategori <span className="text-danger">*</span></label>
                                    <select value={form.data.category} onChange={(e) => form.setData('category', e.target.value)} className="form-select" required>
                                        <option value="kegiatan">Kegiatan</option>
                                        <option value="ucapan">Ucapan</option>
                                        <option value="infografis">Infografis / Publikasi</option>
                                    </select>
                                </div>
                                <div className="col-md-6">
                                    <label className="form-label small fw-semibold">Tanggal Kegiatan</label>
                                    <input type="date" value={form.data.event_date} onChange={(e) => form.setData('event_date', e.target.value)} className="form-control" />
                                </div>
                            </div>
                            <div className="mb-3">
                                <label className="form-label small fw-semibold">Deskripsi</label>
                                <textarea rows="4" value={form.data.description} onChange={(e) => form.setData('description', e.target.value)} className="form-control" />
                            </div>
                            <div className="form-check form-switch">
                                <input id="galleryActive" type="checkbox" className="form-check-input" checked={Boolean(form.data.is_active)} onChange={(e) => form.setData('is_active', e.target.checked)} />
                                <label htmlFor="galleryActive" className="form-check-label small fw-semibold">Tampilkan di Galeri</label>
                            </div>
                        </div>
                        <div className="col-md-4">
                            <ImageUploadPreview
                                name="image"
                                label="File Foto"
                                required={!isEdit}
                                ratio="4 / 5"
                                fit="cover-top"
                                maxWidth="240px"
                                currentUrl={gallery?.image_url || null}
                                helper="Ukuran otomatis disesuaikan ke rasio 4:5 (800 x 1000 px) dengan smart top-center crop."
                                error={form.errors.image}
                                onChange={(file) => form.setData('image', file)}
                            />
                        </div>
                        <div className="col-12 pt-2 d-flex gap-2">
                            <button type="submit" className="btn btn-primary px-4" disabled={form.processing}>
                                {form.processing ? 'Menyimpan...' : 'Simpan'}
                            </button>
                            <Link href="/admin/galleries" className="btn btn-light border">Batal</Link>
                        </div>
                    </div>
                </form>
            </div>
        </AdminLayout>
    );
}
