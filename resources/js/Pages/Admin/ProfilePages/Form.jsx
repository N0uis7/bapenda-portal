import React, { useState } from 'react';
import { Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

const UNIT_SLUGS = ['sekretariat', 'bidang-pppd', 'bidang-ppd', 'bidang-ipsipd'];

function FieldError({ message }) {
    if (!message) return null;
    return <div className="invalid-feedback d-block">{message}</div>;
}

export default function AdminProfilePagesForm({ profilePage }) {
    const slug = profilePage.slug;
    const isUnit = UNIT_SLUGS.includes(slug);
    const isLeader = slug === 'kepala-bapenda';
    const isTupoksi = slug === 'tupoksi';
    const isStruktur = slug === 'struktur-organisasi';

    const [featuredPreview, setFeaturedPreview] = useState(profilePage.featured_image_url || null);
    const [subPreviews, setSubPreviews] = useState(() => {
        if (!isUnit) return {};
        const map = {};
        (profilePage.data?.sub_units || []).forEach((sub, idx) => {
            if (sub.photo_url) map[idx] = sub.photo_url;
        });
        return map;
    });

    const form = useForm({
        _method: 'put',
        title: profilePage.title || '',
        subtitle: profilePage.subtitle || '',
        featured_image: null,
        data: structuredClone(profilePage.data || {}),
        sub_unit_photos: [],
    });

    const setDataField = (key, value) => {
        form.setData('data', { ...form.data.data, [key]: value });
    };

    const setHeadField = (key, value) => {
        form.setData('data', {
            ...form.data.data,
            head: { ...(form.data.data.head || {}), [key]: value },
        });
    };

    const setSubUnitField = (idx, key, value) => {
        const list = [...(form.data.data.sub_units || [])];
        list[idx] = { ...list[idx], [key]: value };
        form.setData('data', { ...form.data.data, sub_units: list });
    };

    const setStrukturUnitField = (idx, key, value) => {
        const list = [...(form.data.data.units || [])];
        list[idx] = { ...list[idx], [key]: value };
        form.setData('data', { ...form.data.data, units: list });
    };

    const handleFeaturedFile = (e) => {
        const file = e.target.files?.[0] || null;
        form.setData('featured_image', file);
        if (file) {
            setFeaturedPreview(URL.createObjectURL(file));
        }
    };

    const handleSubUnitFile = (idx, e) => {
        const file = e.target.files?.[0] || null;
        const photos = [...(form.data.sub_unit_photos || [])];
        photos[idx] = file;
        form.setData('sub_unit_photos', photos);
        if (file) {
            setSubPreviews((prev) => ({ ...prev, [idx]: URL.createObjectURL(file) }));
        }
    };

    const handleSubmit = (event) => {
        event.preventDefault();
        form.post(`/admin/profil/${profilePage.id}`, {
            forceFormData: true,
        });
    };

    return (
        <AdminLayout
            title={`Edit ${profilePage.title}`}
            pageTitle={`Edit Profil: ${profilePage.title}`}
        >
            <form onSubmit={handleSubmit}>
                <div className="card-admin p-4 mb-4">
                    <div className="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2 border-bottom">
                        <div>
                            <h6 className="fw-bold mb-0">Informasi Utama Halaman</h6>
                            <small className="text-muted">Rute publik: <code>/profil/{slug}</code></small>
                        </div>
                        <a
                            href={profilePage.public_url}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="btn btn-sm btn-light border"
                        >
                            <i className="bi bi-box-arrow-up-right me-1" aria-hidden="true" /> Lihat Halaman
                        </a>
                    </div>

                    <div className="row g-3">
                        <div className="col-md-6">
                            <label className="form-label small fw-semibold">Judul Halaman <span className="text-danger">*</span></label>
                            <input
                                type="text"
                                value={form.data.title}
                                onChange={(e) => form.setData('title', e.target.value)}
                                className={`form-control${form.errors.title ? ' is-invalid' : ''}`}
                                required
                            />
                            <FieldError message={form.errors.title} />
                        </div>
                        <div className="col-md-6">
                            <label className="form-label small fw-semibold">Subjudul / Deskripsi Singkat</label>
                            <input
                                type="text"
                                value={form.data.subtitle}
                                onChange={(e) => form.setData('subtitle', e.target.value)}
                                className={`form-control${form.errors.subtitle ? ' is-invalid' : ''}`}
                            />
                            <FieldError message={form.errors.subtitle} />
                        </div>

                        {!isTupoksi && (
                            <div className="col-12">
                                <label className="form-label small fw-semibold">
                                    {isStruktur
                                        ? 'Gambar Bagan Struktur Organisasi'
                                        : isLeader
                                          ? 'Foto Kepala Bapenda'
                                          : 'Foto Pimpinan Unit (Sekretaris / Kabid)'}
                                </label>
                                <div className="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                                    {featuredPreview && (
                                        <img
                                            src={featuredPreview}
                                            alt="Pratinjau gambar profil"
                                            className="rounded border bg-light"
                                            style={{
                                                width: isStruktur ? '180px' : '96px',
                                                height: isStruktur ? '100px' : '116px',
                                                objectFit: isStruktur ? 'contain' : 'cover',
                                                objectPosition: 'top',
                                            }}
                                        />
                                    )}
                                    <div className="flex-grow-1">
                                        <input
                                            type="file"
                                            accept="image/jpeg,image/png,image/webp"
                                            onChange={handleFeaturedFile}
                                            className={`form-control${form.errors.featured_image ? ' is-invalid' : ''}`}
                                        />
                                        <div className="form-text">Kosongkan jika tidak ingin mengganti gambar. Maks. 5 MB (JPG/PNG/WebP).</div>
                                        <FieldError message={form.errors.featured_image} />
                                    </div>
                                </div>
                            </div>
                        )}
                    </div>
                </div>

                {isLeader && (
                    <div className="card-admin p-4 mb-4">
                        <h6 className="fw-bold mb-3 pb-2 border-bottom">Data &amp; Biografi Kepala Bapenda</h6>
                        <div className="row g-3">
                            <div className="col-md-6">
                                <label className="form-label small fw-semibold">Nama Lengkap &amp; Gelar <span className="text-danger">*</span></label>
                                <input
                                    type="text"
                                    value={form.data.data.name || ''}
                                    onChange={(e) => setDataField('name', e.target.value)}
                                    className={`form-control${form.errors['data.name'] ? ' is-invalid' : ''}`}
                                    required
                                />
                                <FieldError message={form.errors['data.name']} />
                            </div>
                            <div className="col-md-6">
                                <label className="form-label small fw-semibold">Jabatan <span className="text-danger">*</span></label>
                                <input
                                    type="text"
                                    value={form.data.data.position || ''}
                                    onChange={(e) => setDataField('position', e.target.value)}
                                    className={`form-control${form.errors['data.position'] ? ' is-invalid' : ''}`}
                                    required
                                />
                                <FieldError message={form.errors['data.position']} />
                            </div>
                            <div className="col-md-4">
                                <label className="form-label small fw-semibold">Masa Jabatan</label>
                                <input
                                    type="text"
                                    value={form.data.data.tenure || ''}
                                    onChange={(e) => setDataField('tenure', e.target.value)}
                                    className={`form-control${form.errors['data.tenure'] ? ' is-invalid' : ''}`}
                                />
                                <FieldError message={form.errors['data.tenure']} />
                            </div>
                            <div className="col-md-4">
                                <label className="form-label small fw-semibold">NIP (Opsional)</label>
                                <input
                                    type="text"
                                    value={form.data.data.nip || ''}
                                    onChange={(e) => setDataField('nip', e.target.value)}
                                    className={`form-control${form.errors['data.nip'] ? ' is-invalid' : ''}`}
                                />
                                <FieldError message={form.errors['data.nip']} />
                            </div>
                            <div className="col-md-4">
                                <label className="form-label small fw-semibold">Pangkat / Golongan (Opsional)</label>
                                <input
                                    type="text"
                                    value={form.data.data.rank || ''}
                                    onChange={(e) => setDataField('rank', e.target.value)}
                                    className={`form-control${form.errors['data.rank'] ? ' is-invalid' : ''}`}
                                />
                                <FieldError message={form.errors['data.rank']} />
                            </div>
                            <div className="col-12">
                                <label className="form-label small fw-semibold">Biografi <span className="text-danger">*</span></label>
                                <textarea
                                    rows="5"
                                    value={form.data.data.bio || ''}
                                    onChange={(e) => setDataField('bio', e.target.value)}
                                    className={`form-control${form.errors['data.bio'] ? ' is-invalid' : ''}`}
                                    required
                                />
                                <FieldError message={form.errors['data.bio']} />
                            </div>
                            <div className="col-12">
                                <label className="form-label small fw-semibold">Tab Tugas <span className="text-danger">*</span></label>
                                <textarea
                                    rows="3"
                                    value={form.data.data.tugas_pokok || ''}
                                    onChange={(e) => setDataField('tugas_pokok', e.target.value)}
                                    className={`form-control${form.errors['data.tugas_pokok'] ? ' is-invalid' : ''}`}
                                    required
                                />
                                <FieldError message={form.errors['data.tugas_pokok']} />
                            </div>
                            <div className="col-md-6">
                                <label className="form-label small fw-semibold">Tab Uraian Tugas (1 baris = 1 poin)</label>
                                <textarea
                                    rows="7"
                                    value={form.data.data.uraian_tugas_text || ''}
                                    onChange={(e) => setDataField('uraian_tugas_text', e.target.value)}
                                    className={`form-control${form.errors['data.uraian_tugas_text'] ? ' is-invalid' : ''}`}
                                />
                                <FieldError message={form.errors['data.uraian_tugas_text']} />
                            </div>
                            <div className="col-md-6">
                                <label className="form-label small fw-semibold">Tab Fungsi (1 baris = 1 poin)</label>
                                <textarea
                                    rows="7"
                                    value={form.data.data.fungsi_text || ''}
                                    onChange={(e) => setDataField('fungsi_text', e.target.value)}
                                    className={`form-control${form.errors['data.fungsi_text'] ? ' is-invalid' : ''}`}
                                />
                                <FieldError message={form.errors['data.fungsi_text']} />
                            </div>
                        </div>
                    </div>
                )}

                {isTupoksi && (
                    <div className="card-admin p-4 mb-4">
                        <h6 className="fw-bold mb-3 pb-2 border-bottom">Isi Tupoksi Bapenda</h6>
                        <div className="row g-3">
                            <div className="col-12">
                                <label className="form-label small fw-semibold">Tugas Pokok <span className="text-danger">*</span></label>
                                <textarea
                                    rows="3"
                                    value={form.data.data.tugas_pokok || ''}
                                    onChange={(e) => setDataField('tugas_pokok', e.target.value)}
                                    className={`form-control${form.errors['data.tugas_pokok'] ? ' is-invalid' : ''}`}
                                    required
                                />
                                <FieldError message={form.errors['data.tugas_pokok']} />
                            </div>
                            <div className="col-md-6">
                                <label className="form-label small fw-semibold">Uraian Tugas (1 baris = 1 poin)</label>
                                <textarea
                                    rows="8"
                                    value={form.data.data.uraian_tugas_text || ''}
                                    onChange={(e) => setDataField('uraian_tugas_text', e.target.value)}
                                    className={`form-control${form.errors['data.uraian_tugas_text'] ? ' is-invalid' : ''}`}
                                />
                                <FieldError message={form.errors['data.uraian_tugas_text']} />
                            </div>
                            <div className="col-md-6">
                                <label className="form-label small fw-semibold">Fungsi (1 baris = 1 poin)</label>
                                <textarea
                                    rows="8"
                                    value={form.data.data.fungsi_text || ''}
                                    onChange={(e) => setDataField('fungsi_text', e.target.value)}
                                    className={`form-control${form.errors['data.fungsi_text'] ? ' is-invalid' : ''}`}
                                />
                                <FieldError message={form.errors['data.fungsi_text']} />
                            </div>
                        </div>
                    </div>
                )}

                {isUnit && (
                    <>
                        <div className="card-admin p-4 mb-4">
                            <h6 className="fw-bold mb-3 pb-2 border-bottom">Pimpinan Unit</h6>
                            <div className="row g-3">
                                <div className="col-md-6">
                                    <label className="form-label small fw-semibold">Nama Pimpinan <span className="text-danger">*</span></label>
                                    <input
                                        type="text"
                                        value={form.data.data.head?.name || ''}
                                        onChange={(e) => setHeadField('name', e.target.value)}
                                        className={`form-control${form.errors['data.head.name'] ? ' is-invalid' : ''}`}
                                        required
                                    />
                                    <FieldError message={form.errors['data.head.name']} />
                                </div>
                                <div className="col-md-6">
                                    <label className="form-label small fw-semibold">Jabatan <span className="text-danger">*</span></label>
                                    <input
                                        type="text"
                                        value={form.data.data.head?.role || ''}
                                        onChange={(e) => setHeadField('role', e.target.value)}
                                        className={`form-control${form.errors['data.head.role'] ? ' is-invalid' : ''}`}
                                        required
                                    />
                                    <FieldError message={form.errors['data.head.role']} />
                                </div>
                                <div className="col-12">
                                    <label className="form-label small fw-semibold">Tugas Pokok</label>
                                    <textarea
                                        rows="3"
                                        value={form.data.data.head?.tugas_pokok || ''}
                                        onChange={(e) => setHeadField('tugas_pokok', e.target.value)}
                                        className={`form-control${form.errors['data.head.tugas_pokok'] ? ' is-invalid' : ''}`}
                                    />
                                    <FieldError message={form.errors['data.head.tugas_pokok']} />
                                </div>
                                <div className="col-md-6">
                                    <label className="form-label small fw-semibold">Uraian Tugas (1 baris = 1 poin)</label>
                                    <textarea
                                        rows="6"
                                        value={form.data.data.head?.uraian_tugas_text || ''}
                                        onChange={(e) => setHeadField('uraian_tugas_text', e.target.value)}
                                        className={`form-control${form.errors['data.head.uraian_tugas_text'] ? ' is-invalid' : ''}`}
                                    />
                                    <FieldError message={form.errors['data.head.uraian_tugas_text']} />
                                </div>
                                <div className="col-md-6">
                                    <label className="form-label small fw-semibold">Fungsi (1 baris = 1 poin)</label>
                                    <textarea
                                        rows="6"
                                        value={form.data.data.head?.fungsi_text || ''}
                                        onChange={(e) => setHeadField('fungsi_text', e.target.value)}
                                        className={`form-control${form.errors['data.head.fungsi_text'] ? ' is-invalid' : ''}`}
                                    />
                                    <FieldError message={form.errors['data.head.fungsi_text']} />
                                </div>
                            </div>
                        </div>

                        {(form.data.data.sub_units || []).map((sub, idx) => (
                            <div key={idx} className="card-admin p-4 mb-4">
                                <h6 className="fw-bold mb-3 pb-2 border-bottom">
                                    Sub Bagian / Sub Bidang #{idx + 1}
                                </h6>
                                <div className="row g-3">
                                    <div className="col-12">
                                        <div className="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                                            {subPreviews[idx] && (
                                                <img
                                                    src={subPreviews[idx]}
                                                    alt={sub.name || `Sub unit ${idx + 1}`}
                                                    className="rounded border bg-light"
                                                    style={{ width: '76px', height: '92px', objectFit: 'cover', objectPosition: 'top' }}
                                                />
                                            )}
                                            <div className="flex-grow-1">
                                                <label className="form-label small fw-semibold">Foto Pejabat (Opsional)</label>
                                                <input
                                                    type="file"
                                                    accept="image/jpeg,image/png,image/webp"
                                                    onChange={(e) => handleSubUnitFile(idx, e)}
                                                    className={`form-control form-control-sm${form.errors[`sub_unit_photos.${idx}`] ? ' is-invalid' : ''}`}
                                                />
                                                <FieldError message={form.errors[`sub_unit_photos.${idx}`]} />
                                            </div>
                                        </div>
                                    </div>
                                    <div className="col-md-6">
                                        <label className="form-label small fw-semibold">Nama Pejabat <span className="text-danger">*</span></label>
                                        <input
                                            type="text"
                                            value={sub.name || ''}
                                            onChange={(e) => setSubUnitField(idx, 'name', e.target.value)}
                                            className={`form-control${form.errors[`data.sub_units.${idx}.name`] ? ' is-invalid' : ''}`}
                                            required
                                        />
                                        <FieldError message={form.errors[`data.sub_units.${idx}.name`]} />
                                    </div>
                                    <div className="col-md-6">
                                        <label className="form-label small fw-semibold">Jabatan <span className="text-danger">*</span></label>
                                        <input
                                            type="text"
                                            value={sub.role || ''}
                                            onChange={(e) => setSubUnitField(idx, 'role', e.target.value)}
                                            className={`form-control${form.errors[`data.sub_units.${idx}.role`] ? ' is-invalid' : ''}`}
                                            required
                                        />
                                        <FieldError message={form.errors[`data.sub_units.${idx}.role`]} />
                                    </div>
                                    <div className="col-12">
                                        <label className="form-label small fw-semibold">Tugas Pokok</label>
                                        <textarea
                                            rows="2"
                                            value={sub.tugas_pokok || ''}
                                            onChange={(e) => setSubUnitField(idx, 'tugas_pokok', e.target.value)}
                                            className={`form-control${form.errors[`data.sub_units.${idx}.tugas_pokok`] ? ' is-invalid' : ''}`}
                                        />
                                        <FieldError message={form.errors[`data.sub_units.${idx}.tugas_pokok`]} />
                                    </div>
                                    <div className="col-12">
                                        <label className="form-label small fw-semibold">Uraian Tugas (1 baris = 1 poin)</label>
                                        <textarea
                                            rows="5"
                                            value={sub.uraian_tugas_text || ''}
                                            onChange={(e) => setSubUnitField(idx, 'uraian_tugas_text', e.target.value)}
                                            className={`form-control${form.errors[`data.sub_units.${idx}.uraian_tugas_text`] ? ' is-invalid' : ''}`}
                                        />
                                        <FieldError message={form.errors[`data.sub_units.${idx}.uraian_tugas_text`]} />
                                    </div>
                                </div>
                            </div>
                        ))}
                    </>
                )}

                {isStruktur && (form.data.data.units || []).map((unit, idx) => (
                    <div key={unit.id || idx} className="card-admin p-4 mb-4">
                        <h6 className="fw-bold mb-3 pb-2 border-bottom">
                            {unit.num} — {unit.badge}: {unit.title}
                        </h6>
                        <div className="row g-3">
                            <div className="col-md-6">
                                <label className="form-label small fw-semibold">Judul Unsur Jabatan <span className="text-danger">*</span></label>
                                <input
                                    type="text"
                                    value={unit.title || ''}
                                    onChange={(e) => setStrukturUnitField(idx, 'title', e.target.value)}
                                    className={`form-control${form.errors[`data.units.${idx}.title`] ? ' is-invalid' : ''}`}
                                    required
                                />
                                <FieldError message={form.errors[`data.units.${idx}.title`]} />
                            </div>
                            <div className="col-md-6">
                                <label className="form-label small fw-semibold">Nama Pejabat / Keterangan</label>
                                <input
                                    type="text"
                                    value={unit.official || ''}
                                    onChange={(e) => setStrukturUnitField(idx, 'official', e.target.value)}
                                    className={`form-control${form.errors[`data.units.${idx}.official`] ? ' is-invalid' : ''}`}
                                />
                                <FieldError message={form.errors[`data.units.${idx}.official`]} />
                            </div>
                            <div className="col-12">
                                <label className="form-label small fw-semibold">Tugas Pokok</label>
                                <textarea
                                    rows="2"
                                    value={unit.tugas_pokok || ''}
                                    onChange={(e) => setStrukturUnitField(idx, 'tugas_pokok', e.target.value)}
                                    className={`form-control${form.errors[`data.units.${idx}.tugas_pokok`] ? ' is-invalid' : ''}`}
                                />
                                <FieldError message={form.errors[`data.units.${idx}.tugas_pokok`]} />
                            </div>
                            <div className="col-md-6">
                                <label className="form-label small fw-semibold">Uraian Tugas (1 baris = 1 poin)</label>
                                <textarea
                                    rows="4"
                                    value={unit.uraian_text || ''}
                                    onChange={(e) => setStrukturUnitField(idx, 'uraian_text', e.target.value)}
                                    className={`form-control${form.errors[`data.units.${idx}.uraian_text`] ? ' is-invalid' : ''}`}
                                />
                                <FieldError message={form.errors[`data.units.${idx}.uraian_text`]} />
                            </div>
                            <div className="col-md-6">
                                <label className="form-label small fw-semibold">Fungsi / Sub Unit (1 baris = 1 poin)</label>
                                <textarea
                                    rows="4"
                                    value={unit.fungsi_text || ''}
                                    onChange={(e) => setStrukturUnitField(idx, 'fungsi_text', e.target.value)}
                                    className={`form-control${form.errors[`data.units.${idx}.fungsi_text`] ? ' is-invalid' : ''}`}
                                />
                                <FieldError message={form.errors[`data.units.${idx}.fungsi_text`]} />
                            </div>
                        </div>
                    </div>
                ))}

                <div className="d-flex gap-2 pb-4">
                    <button type="submit" className="btn btn-primary px-4" disabled={form.processing}>
                        {form.processing ? (
                            <>
                                <span className="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" />
                                Menyimpan...
                            </>
                        ) : (
                            'Simpan Perubahan'
                        )}
                    </button>
                    <Link href="/admin/profil" className="btn btn-light border">
                        Kembali
                    </Link>
                </div>
            </form>
        </AdminLayout>
    );
}
