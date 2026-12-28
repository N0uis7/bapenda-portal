import React from 'react';
import { Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import ImageUploadPreview from '@/Components/ImageUploadPreview';

export default function AdminUppdsForm({ uppd = null }) {
    const isEdit = Boolean(uppd?.id);
    const form = useForm({
        _method: isEdit ? 'PUT' : 'POST',
        code: uppd?.code || '',
        name: uppd?.name || '',
        regency: uppd?.regency || '',
        address: uppd?.address || '',
        phone: uppd?.phone || '',
        email: uppd?.email || '',
        status: uppd?.status || 'aktif',
        operational_hours: uppd?.operational_hours || 'Senin - Kamis: 08.00 - 15.00 WITA | Jumat: 08.00 - 11.30 WITA | Sabtu: 08.00 - 12.00 WITA',
        services: uppd?.services || '',
        maps_url: uppd?.maps_url || '',
        maklumat_image: null,
        layanan_unggulan_image: null,
        sarana_prasarana_image: null,
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        form.post(isEdit ? `/admin/uppds/${uppd.id}` : '/admin/uppds', {
            forceFormData: true,
        });
    };

    return (
        <AdminLayout
            title={isEdit ? 'Edit UPPD' : 'Tambah UPPD'}
            pageTitle={isEdit ? 'Edit Data Unit UPPD' : 'Tambah Unit UPPD Baru'}
        >
            <div className="card-admin p-4">
                <form onSubmit={handleSubmit}>
                    <div className="row g-3">
                        <div className="col-md-3">
                            <label className="form-label small fw-semibold">Kode UPPD <span className="text-danger">*</span></label>
                            <input type="text" value={form.data.code} onChange={(e) => form.setData('code', e.target.value)} className="form-control" placeholder="UPPD-BJM1" required />
                        </div>
                        <div className="col-md-5">
                            <label className="form-label small fw-semibold">Nama Unit Pelayanan <span className="text-danger">*</span></label>
                            <input type="text" value={form.data.name} onChange={(e) => form.setData('name', e.target.value)} className="form-control" required />
                        </div>
                        <div className="col-md-4">
                            <label className="form-label small fw-semibold">Kabupaten / Kota <span className="text-danger">*</span></label>
                            <input type="text" value={form.data.regency} onChange={(e) => form.setData('regency', e.target.value)} className="form-control" required />
                        </div>
                        <div className="col-12">
                            <label className="form-label small fw-semibold">Alamat Lengkap <span className="text-danger">*</span></label>
                            <textarea rows="2" value={form.data.address} onChange={(e) => form.setData('address', e.target.value)} className="form-control" required />
                        </div>
                        <div className="col-md-4">
                            <label className="form-label small fw-semibold">Telepon</label>
                            <input type="text" value={form.data.phone} onChange={(e) => form.setData('phone', e.target.value)} className="form-control" />
                        </div>
                        <div className="col-md-4">
                            <label className="form-label small fw-semibold">Email Unit</label>
                            <input type="email" value={form.data.email} onChange={(e) => form.setData('email', e.target.value)} className="form-control" />
                        </div>
                        <div className="col-md-4">
                            <label className="form-label small fw-semibold">Status Operasional <span className="text-danger">*</span></label>
                            <select value={form.data.status} onChange={(e) => form.setData('status', e.target.value)} className="form-select" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        <div className="col-12">
                            <label className="form-label small fw-semibold">Jam Operasional <span className="text-danger">*</span></label>
                            <input type="text" value={form.data.operational_hours} onChange={(e) => form.setData('operational_hours', e.target.value)} className="form-control" required />
                        </div>
                        <div className="col-12">
                            <label className="form-label small fw-semibold">Jenis Layanan (pisahkan dengan koma)</label>
                            <input type="text" value={form.data.services} onChange={(e) => form.setData('services', e.target.value)} className="form-control" placeholder="Samsat Induk, Samsat Keliling, Kedai Samsat, Galuh Samsat" />
                        </div>
                        <div className="col-12">
                            <label htmlFor="maps_url" className="form-label small fw-semibold">Tautan Google Maps (Opsional)</label>
                            <input id="maps_url" type="url" value={form.data.maps_url} onChange={(e) => form.setData('maps_url', e.target.value)} className="form-control" placeholder="https://www.google.com/maps/search/?api=1&query=..." />
                            <div className="form-text">Jika dikosongkan, sistem otomatis menggunakan pencarian Google Maps berdasarkan nama dan alamat UPPD.</div>
                        </div>

                        <div className="col-12 pt-2">
                            <hr className="my-2" />
                            <h6 className="fw-bold mb-1">Media &amp; Dokumen Resmi UPPD</h6>
                            <p className="small text-muted mb-3">Unggah gambar terpisah untuk Maklumat/Standar Pelayanan, Poster Layanan Unggulan, dan Foto Sarana Prasarana.</p>
                            <div className="row g-4">
                                <div className="col-md-4">
                                    <ImageUploadPreview
                                        name="maklumat_image"
                                        label="Maklumat & Standar Pelayanan"
                                        ratio="3 / 4"
                                        fit="contain-white"
                                        maxWidth="210px"
                                        currentUrl={uppd?.maklumat_image_url || null}
                                        helper="Rasio otomatis 3:4 (900 x 1200 px) tanpa memotong teks dokumen."
                                        error={form.errors.maklumat_image}
                                        onChange={(file) => form.setData('maklumat_image', file)}
                                    />
                                </div>
                                <div className="col-md-4">
                                    <ImageUploadPreview
                                        name="layanan_unggulan_image"
                                        label="Poster Layanan Unggulan"
                                        ratio="3 / 4"
                                        fit="contain-white"
                                        maxWidth="210px"
                                        currentUrl={uppd?.layanan_unggulan_image_url || null}
                                        helper="Rasio otomatis 3:4 (900 x 1200 px) tanpa memotong teks poster."
                                        error={form.errors.layanan_unggulan_image}
                                        onChange={(file) => form.setData('layanan_unggulan_image', file)}
                                    />
                                </div>
                                <div className="col-md-4">
                                    <ImageUploadPreview
                                        name="sarana_prasarana_image"
                                        label="Foto Sarana Prasarana UPPD"
                                        ratio="16 / 10"
                                        fit="cover-center"
                                        maxWidth="280px"
                                        currentUrl={uppd?.sarana_prasarana_image_url || null}
                                        helper="Rasio otomatis 16:10 (1200 x 750 px) proporsional."
                                        error={form.errors.sarana_prasarana_image}
                                        onChange={(file) => form.setData('sarana_prasarana_image', file)}
                                    />
                                </div>
                            </div>
                        </div>

                        <div className="col-12 pt-2 d-flex gap-2">
                            <button type="submit" className="btn btn-primary px-4" disabled={form.processing}>
                                <i className="bi bi-save me-1" /> {form.processing ? 'Menyimpan...' : 'Simpan'}
                            </button>
                            <Link href="/admin/uppds" className="btn btn-light border">Batal</Link>
                        </div>
                    </div>
                </form>
            </div>
        </AdminLayout>
    );
}
