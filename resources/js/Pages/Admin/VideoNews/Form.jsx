import React from 'react';
import { Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import ImageUploadPreview from '@/Components/ImageUploadPreview';

export default function AdminVideoNewsForm({ video = null }) {
    const isEdit = Boolean(video?.id);
    const form = useForm({
        _method: isEdit ? 'PUT' : 'POST',
        title: video?.title || '',
        video_url: video?.video_url || '',
        description: video?.description || '',
        is_published: video?.is_published ?? true ? 1 : 0,
        published_at: video?.published_at || '',
        thumbnail: null,
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        form.post(isEdit ? `/admin/video-news/${video.id}` : '/admin/video-news', {
            forceFormData: true,
        });
    };

    return (
        <AdminLayout
            title={isEdit ? 'Edit Berita Video' : 'Tambah Berita Video'}
            pageTitle={isEdit ? 'Edit Berita Video' : 'Tambah Berita Video Baru'}
        >
            <div className="card-admin p-4">
                <form onSubmit={handleSubmit}>
                    <div className="row g-3">
                        <div className="col-md-8">
                            <div className="mb-3">
                                <label className="form-label small fw-semibold">Judul Video <span className="text-danger">*</span></label>
                                <input type="text" value={form.data.title} onChange={(e) => form.setData('title', e.target.value)} className="form-control" required />
                            </div>
                            <div className="mb-3">
                                <label className="form-label small fw-semibold">URL YouTube <span className="text-danger">*</span></label>
                                <input type="url" value={form.data.video_url} onChange={(e) => form.setData('video_url', e.target.value)} className="form-control" placeholder="https://www.youtube.com/watch?v=..." required />
                            </div>
                            <div className="row g-3 mb-3">
                                <div className="col-md-6">
                                    <label className="form-label small fw-semibold">Status</label>
                                    <select value={form.data.is_published} onChange={(e) => form.setData('is_published', Number(e.target.value))} className="form-select">
                                        <option value={1}>Terbit</option>
                                        <option value={0}>Draf</option>
                                    </select>
                                </div>
                                <div className="col-md-6">
                                    <label className="form-label small fw-semibold">Tanggal Terbit (Opsional)</label>
                                    <input type="datetime-local" value={form.data.published_at} onChange={(e) => form.setData('published_at', e.target.value)} className="form-control" />
                                </div>
                            </div>
                            <div>
                                <label className="form-label small fw-semibold">Deskripsi</label>
                                <textarea rows="4" value={form.data.description} onChange={(e) => form.setData('description', e.target.value)} className="form-control" />
                            </div>
                        </div>
                        <div className="col-md-4">
                            <ImageUploadPreview
                                name="thumbnail"
                                label="Thumbnail Kustom (Opsional)"
                                ratio="16 / 9"
                                fit="cover-center"
                                maxWidth="300px"
                                currentUrl={video?.thumbnail_url || null}
                                helper="Jika dikosongkan, sistem menggunakan thumbnail otomatis dari YouTube."
                                error={form.errors.thumbnail}
                                onChange={(file) => form.setData('thumbnail', file)}
                            />
                        </div>
                        <div className="col-12 pt-2 d-flex gap-2">
                            <button type="submit" className="btn btn-primary px-4" disabled={form.processing}>
                                {form.processing ? 'Menyimpan...' : 'Simpan'}
                            </button>
                            <Link href="/admin/video-news" className="btn btn-light border">Batal</Link>
                        </div>
                    </div>
                </form>
            </div>
        </AdminLayout>
    );
}
