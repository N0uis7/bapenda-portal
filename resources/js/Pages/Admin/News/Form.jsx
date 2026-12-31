import React from 'react';
import { Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import ImageUploadPreview from '@/Components/ImageUploadPreview';
import RichTextEditor from '@/Components/RichTextEditor';

export default function AdminNewsForm({ news = null, categories = [] }) {
    const isEdit = Boolean(news?.id);
    const form = useForm({
        _method: isEdit ? 'PUT' : 'POST',
        category_id: news?.category_id || '',
        title: news?.title || '',
        excerpt: news?.excerpt || '',
        content: news?.content || '',
        status: news?.status || 'draft',
        published_at: news?.published_at || '',
        thumbnail: null,
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        form.post(isEdit ? `/admin/news/${news.id}` : '/admin/news', {
            forceFormData: true,
        });
    };

    return (
        <AdminLayout
            title={isEdit ? 'Edit Berita' : 'Tulis Berita Baru'}
            pageTitle={isEdit ? `Edit Berita: ${news.title}` : 'Tulis Berita / Artikel Baru'}
        >
            <div className="card-admin p-4">
                <form onSubmit={handleSubmit}>
                    <div className="row g-3">
                        <div className="col-md-8">
                            <label htmlFor="newsTitle" className="form-label small fw-semibold">Judul Berita <span className="text-danger">*</span></label>
                            <input
                                id="newsTitle"
                                type="text"
                                value={form.data.title}
                                onChange={(e) => form.setData('title', e.target.value)}
                                className="form-control"
                                required
                            />
                        </div>
                        <div className="col-md-4">
                            <label htmlFor="newsCategory" className="form-label small fw-semibold">Kategori <span className="text-danger">*</span></label>
                            <select
                                id="newsCategory"
                                value={form.data.category_id}
                                onChange={(e) => form.setData('category_id', e.target.value)}
                                className="form-select"
                                required
                            >
                                <option value="">Pilih Kategori</option>
                                {categories.map((cat) => (
                                    <option key={cat.id} value={cat.id}>{cat.name}</option>
                                ))}
                            </select>
                        </div>
                        <div className="col-md-6">
                            <label htmlFor="newsStatus" className="form-label small fw-semibold">Status Publikasi <span className="text-danger">*</span></label>
                            <select
                                id="newsStatus"
                                value={form.data.status}
                                onChange={(e) => form.setData('status', e.target.value)}
                                className="form-select"
                                required
                            >
                                <option value="published">Terbit (Published)</option>
                                <option value="draft">Draf (Draft)</option>
                            </select>
                        </div>
                        <div className="col-md-6">
                            <label htmlFor="newsPublishedAt" className="form-label small fw-semibold">Tanggal Terbit (Opsional)</label>
                            <input
                                id="newsPublishedAt"
                                type="datetime-local"
                                value={form.data.published_at}
                                onChange={(e) => form.setData('published_at', e.target.value)}
                                className="form-control"
                            />
                        </div>
                        <div className="col-12">
                            <label htmlFor="newsExcerpt" className="form-label small fw-semibold">Ringkasan Singkat</label>
                            <textarea
                                id="newsExcerpt"
                                rows="2"
                                value={form.data.excerpt}
                                onChange={(e) => form.setData('excerpt', e.target.value)}
                                className={`form-control${form.errors.excerpt ? ' is-invalid' : ''}`}
                                style={{ resize: 'vertical' }}
                            />
                            {form.errors.excerpt && <div className="invalid-feedback">{form.errors.excerpt}</div>}
                        </div>
                        <div className="col-md-8">
                            <label htmlFor="newsContent" className="form-label small fw-semibold">Isi Artikel <span className="text-danger">*</span></label>
                            <RichTextEditor
                                id="newsContent"
                                value={form.data.content}
                                onChange={(html) => form.setData('content', html)}
                                invalid={Boolean(form.errors.content)}
                            />
                            {form.errors.content && <div className="invalid-feedback d-block">{form.errors.content}</div>}
                        </div>
                        <div className="col-md-4">
                            <ImageUploadPreview
                                name="thumbnail"
                                label="Gambar Thumbnail (Opsional)"
                                ratio="16 / 10"
                                fit="cover-center"
                                maxWidth="300px"
                                currentUrl={news?.thumbnail_url || null}
                                helper="Ukuran otomatis disesuaikan ke rasio 16:10 (1200 x 750 px). Maksimal 5 MB."
                                error={form.errors.thumbnail}
                                onChange={(file) => form.setData('thumbnail', file)}
                            />
                        </div>
                        <div className="col-12 pt-2 d-flex gap-2">
                            <button type="submit" className="btn btn-primary px-4" disabled={form.processing}>
                                {form.processing ? (
                                    <><span className="spinner-border spinner-border-sm me-2" />Menyimpan...</>
                                ) : (
                                    <><i className="bi bi-save me-1" /> Simpan</>
                                )}
                            </button>
                            <Link href="/admin/news" className="btn btn-light border">Batal</Link>
                        </div>
                    </div>
                </form>
            </div>
        </AdminLayout>
    );
}
