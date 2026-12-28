import React from 'react';
import { Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import ImageUploadPreview from '@/Components/ImageUploadPreview';

export default function AdminBannersForm({ banner = null }) {
    const isEdit = Boolean(banner?.id);
    const form = useForm({
        _method: isEdit ? 'PUT' : 'POST',
        title: banner?.title || '',
        subtitle: banner?.subtitle || '',
        description: banner?.description || '',
        link_url: banner?.link_url || '',
        sort_order: banner?.sort_order ?? 1,
        is_active: banner?.is_active ?? true,
        start_date: banner?.start_date || '',
        end_date: banner?.end_date || '',
        image: null,
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        form.post(isEdit ? `/admin/banners/${banner.id}` : '/admin/banners', {
            forceFormData: true,
        });
    };

    return (
        <AdminLayout
            title={isEdit ? 'Edit Banner' : 'Tambah Banner'}
            pageTitle={isEdit ? 'Edit Banner Slider' : 'Tambah Banner Slider Baru'}
        >
            <div className="card-admin p-4">
                <form onSubmit={handleSubmit}>
                    <div className="row g-3">
                        <div className="col-md-8">
                            <div className="row g-3">
                                <div className="col-md-9">
                                    <label className="form-label small fw-semibold">Judul Banner <span className="text-danger">*</span></label>
                                    <input type="text" value={form.data.title} onChange={(e) => form.setData('title', e.target.value)} className="form-control" required />
                                </div>
                                <div className="col-md-3">
                                    <label className="form-label small fw-semibold">Urutan <span className="text-danger">*</span></label>
                                    <input type="number" min="1" value={form.data.sort_order} onChange={(e) => form.setData('sort_order', e.target.value)} className="form-control" required />
                                </div>
                                <div className="col-12">
                                    <label className="form-label small fw-semibold">Subjudul</label>
                                    <input type="text" value={form.data.subtitle} onChange={(e) => form.setData('subtitle', e.target.value)} className="form-control" />
                                </div>
                                <div className="col-12">
                                    <label className="form-label small fw-semibold">Tautan Tujuan (Opsional)</label>
                                    <input type="text" value={form.data.link_url} onChange={(e) => form.setData('link_url', e.target.value)} className="form-control" placeholder="https://... atau /pajak/pkb" />
                                </div>
                                <div className="col-md-6">
                                    <label className="form-label small fw-semibold">Tanggal Mulai</label>
                                    <input type="date" value={form.data.start_date} onChange={(e) => form.setData('start_date', e.target.value)} className="form-control" />
                                </div>
                                <div className="col-md-6">
                                    <label className="form-label small fw-semibold">Tanggal Berakhir</label>
                                    <input type="date" value={form.data.end_date} onChange={(e) => form.setData('end_date', e.target.value)} className="form-control" />
                                </div>
                                <div className="col-12">
                                    <label className="form-label small fw-semibold">Deskripsi</label>
                                    <textarea rows="3" value={form.data.description} onChange={(e) => form.setData('description', e.target.value)} className="form-control" />
                                </div>
                                <div className="col-12">
                                    <div className="form-check form-switch">
                                        <input id="bannerActive" type="checkbox" className="form-check-input" checked={Boolean(form.data.is_active)} onChange={(e) => form.setData('is_active', e.target.checked)} />
                                        <label htmlFor="bannerActive" className="form-check-label small fw-semibold">Aktifkan Banner</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div className="col-md-4">
                            <ImageUploadPreview
                                name="image"
                                label="Gambar Banner"
                                required={!isEdit}
                                ratio="16 / 7"
                                fit="cover-center"
                                maxWidth="320px"
                                currentUrl={banner?.image_url || null}
                                helper="Ukuran otomatis disesuaikan ke rasio 16:7 (1600 x 700 px). Maksimal 5 MB."
                                error={form.errors.image}
                                onChange={(file) => form.setData('image', file)}
                            />
                        </div>
                        <div className="col-12 pt-2 d-flex gap-2">
                            <button type="submit" className="btn btn-primary px-4" disabled={form.processing}>
                                {form.processing ? 'Menyimpan...' : 'Simpan'}
                            </button>
                            <Link href="/admin/banners" className="btn btn-light border">Batal</Link>
                        </div>
                    </div>
                </form>
            </div>
        </AdminLayout>
    );
}
