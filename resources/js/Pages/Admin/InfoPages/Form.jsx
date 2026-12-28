import React from 'react';
import { Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import ImageUploadPreview from '@/Components/ImageUploadPreview';

export default function AdminInfoPagesForm({ infoPage = null, defaultSection = 'data', contentText = '' }) {
    const isEdit = Boolean(infoPage?.id);
    const initialDocs = infoPage?.documents?.length ? infoPage.documents : [{ title: '', url: '' }];

    const form = useForm({
        _method: isEdit ? 'PUT' : 'POST',
        section: infoPage?.section || defaultSection,
        title: infoPage?.title || '',
        slug: infoPage?.slug || '',
        subtitle: infoPage?.subtitle || '',
        icon: infoPage?.icon || 'bi bi-file-earmark-text',
        sort_order: infoPage?.sort_order ?? 1,
        content_text: contentText || '',
        is_active: infoPage?.is_active ?? true,
        featured_image: null,
        doc_titles: initialDocs.map((d) => d.title || ''),
        doc_urls: initialDocs.map((d) => d.url || ''),
    });

    const addDocRow = () => {
        form.setData({
            ...form.data,
            doc_titles: [...form.data.doc_titles, ''],
            doc_urls: [...form.data.doc_urls, ''],
        });
    };

    const removeDocRow = (index) => {
        form.setData({
            ...form.data,
            doc_titles: form.data.doc_titles.filter((_, idx) => idx !== index),
            doc_urls: form.data.doc_urls.filter((_, idx) => idx !== index),
        });
    };

    const updateDocField = (field, index, value) => {
        const next = [...form.data[field]];
        next[index] = value;
        form.setData(field, next);
    };

    const handleSubmit = (event) => {
        event.preventDefault();
        form.post(isEdit ? `/admin/info-pages/${infoPage.id}` : '/admin/info-pages', {
            forceFormData: true,
        });
    };

    return (
        <AdminLayout
            title={isEdit ? 'Edit Halaman Informasi' : 'Tambah Halaman Informasi'}
            pageTitle={isEdit ? `Edit: ${infoPage.title}` : 'Tambah Halaman Data / PPID'}
        >
            <div className="card-admin p-4">
                <form onSubmit={handleSubmit}>
                    <div className="row g-3">
                        <div className="col-md-3">
                            <label htmlFor="sectionSelect" className="form-label small fw-semibold">Bagian Menu <span className="text-danger">*</span></label>
                            <select id="sectionSelect" value={form.data.section} onChange={(e) => form.setData('section', e.target.value)} className="form-select" required>
                                <option value="data">DATA (Layanan Informasi)</option>
                                <option value="ppid">PPID Pelaksana</option>
                            </select>
                        </div>
                        <div className="col-md-5">
                            <label htmlFor="titleInput" className="form-label small fw-semibold">Judul Halaman <span className="text-danger">*</span></label>
                            <input id="titleInput" type="text" value={form.data.title} onChange={(e) => form.setData('title', e.target.value)} className="form-control" required />
                        </div>
                        <div className="col-md-4">
                            <label htmlFor="slugInput" className="form-label small fw-semibold">Slug URL</label>
                            <input id="slugInput" type="text" value={form.data.slug} onChange={(e) => form.setData('slug', e.target.value)} className="form-control" placeholder="otomatis-dari-judul" />
                        </div>
                        <div className="col-md-8">
                            <label htmlFor="subtitleInput" className="form-label small fw-semibold">Ringkasan Singkat</label>
                            <input id="subtitleInput" type="text" value={form.data.subtitle} onChange={(e) => form.setData('subtitle', e.target.value)} className="form-control" />
                        </div>
                        <div className="col-md-2">
                            <label htmlFor="iconInput" className="form-label small fw-semibold">Ikon Bootstrap <span className="text-danger">*</span></label>
                            <input id="iconInput" type="text" value={form.data.icon} onChange={(e) => form.setData('icon', e.target.value)} className="form-control" required />
                        </div>
                        <div className="col-md-2">
                            <label htmlFor="sortOrderInput" className="form-label small fw-semibold">Urutan <span className="text-danger">*</span></label>
                            <input id="sortOrderInput" type="number" min="1" value={form.data.sort_order} onChange={(e) => form.setData('sort_order', e.target.value)} className="form-control" required />
                        </div>

                        <div className="col-md-8">
                            <label htmlFor="contentTextInput" className="form-label small fw-semibold">Isi Konten Halaman</label>
                            <textarea
                                id="contentTextInput"
                                rows="9"
                                value={form.data.content_text}
                                onChange={(e) => form.setData('content_text', e.target.value)}
                                className="form-control"
                                placeholder="Awali baris dengan ## untuk subjudul atau - untuk poin daftar..."
                            />
                            <div className="form-text">Gunakan awalan <code>## </code> untuk subjudul bagian dan <code>- </code> untuk poin daftar.</div>
                        </div>

                        <div className="col-md-4">
                            <ImageUploadPreview
                                name="featured_image"
                                label="Infografis / Poster Utama (Opsional)"
                                ratio="3 / 4"
                                fit="contain-white"
                                maxWidth="220px"
                                currentUrl={infoPage?.featured_image_url || null}
                                helper="Ukuran otomatis disesuaikan ke rasio 3:4 (900 x 1200 px) tanpa memotong teks infografis. Maksimal 5 MB."
                                error={form.errors.featured_image}
                                onChange={(file) => form.setData('featured_image', file)}
                            />
                        </div>

                        <div className="col-12 pt-2">
                            <div className="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <h6 className="fw-bold mb-0">Daftar Dokumen PDF &amp; Tautan Terkait</h6>
                                    <small className="text-muted">Tambahkan tautan PDF, Google Drive, atau kanal layanan terkait.</small>
                                </div>
                                <button type="button" onClick={addDocRow} className="btn btn-outline-primary btn-sm">
                                    <i className="bi bi-plus-lg me-1" /> Tambah Baris Dokumen
                                </button>
                            </div>
                            <div className="d-flex flex-column gap-2">
                                {form.data.doc_titles.map((title, idx) => (
                                    <div key={idx} className="row g-2 align-items-center">
                                        <div className="col-md-5">
                                            <input
                                                type="text"
                                                value={title}
                                                onChange={(e) => updateDocField('doc_titles', idx, e.target.value)}
                                                className="form-control form-control-sm"
                                                placeholder="Judul Dokumen / Tautan"
                                            />
                                        </div>
                                        <div className="col-md-6">
                                            <input
                                                type="text"
                                                value={form.data.doc_urls[idx] || ''}
                                                onChange={(e) => updateDocField('doc_urls', idx, e.target.value)}
                                                className="form-control form-control-sm"
                                                placeholder="https://... atau /pengaduan"
                                            />
                                        </div>
                                        <div className="col-md-1 text-end">
                                            <button type="button" onClick={() => removeDocRow(idx)} className="btn btn-outline-danger btn-sm" title="Hapus baris">
                                                <i className="bi bi-x-lg" />
                                            </button>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>

                        <div className="col-12">
                            <div className="form-check form-switch">
                                <input id="is_active" type="checkbox" className="form-check-input" checked={Boolean(form.data.is_active)} onChange={(e) => form.setData('is_active', e.target.checked)} />
                                <label htmlFor="is_active" className="form-check-label fw-semibold small">Publikasikan Halaman</label>
                            </div>
                        </div>

                        <div className="col-12 pt-2 d-flex gap-2">
                            <button type="submit" className="btn btn-primary px-4" disabled={form.processing}>
                                <i className="bi bi-save me-1" /> {form.processing ? 'Menyimpan...' : 'Simpan'}
                            </button>
                            <Link href={`/admin/info-pages?section=${form.data.section}`} className="btn btn-light border">Batal</Link>
                        </div>
                    </div>
                </form>
            </div>
        </AdminLayout>
    );
}
