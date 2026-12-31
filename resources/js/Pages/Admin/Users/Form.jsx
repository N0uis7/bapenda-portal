import React from 'react';
import { Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function AdminUsersForm({ user = null }) {
    const isEdit = Boolean(user?.id);
    const form = useForm({
        name: user?.name || '',
        email: user?.email || '',
        password: '',
        role: user?.role || 'operator',
        is_active: user?.is_active ?? true,
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        if (isEdit) {
            form.put(`/admin/users/${user.id}`);
        } else {
            form.post('/admin/users');
        }
    };

    return (
        <AdminLayout
            title={isEdit ? 'Edit Pengguna' : 'Tambah Pengguna'}
            pageTitle={isEdit ? `Edit Pengguna: ${user.name}` : 'Tambah Pengguna Baru'}
        >
            <div className="card-admin p-4" style={{ maxWidth: '640px' }}>
                <form onSubmit={handleSubmit}>
                    <div className="mb-3">
                        <label className="form-label small fw-semibold">Nama Lengkap <span className="text-danger">*</span></label>
                        <input
                            type="text"
                            value={form.data.name}
                            onChange={(e) => form.setData('name', e.target.value)}
                            className={`form-control${form.errors.name ? ' is-invalid' : ''}`}
                            required
                        />
                        {form.errors.name && <div className="invalid-feedback">{form.errors.name}</div>}
                    </div>
                    <div className="mb-3">
                        <label className="form-label small fw-semibold">Email <span className="text-danger">*</span></label>
                        <input
                            type="email"
                            value={form.data.email}
                            onChange={(e) => form.setData('email', e.target.value)}
                            className={`form-control${form.errors.email ? ' is-invalid' : ''}`}
                            required
                        />
                        {form.errors.email && <div className="invalid-feedback">{form.errors.email}</div>}
                    </div>
                    <div className="mb-3">
                        <label className="form-label small fw-semibold">
                            Kata Sandi {isEdit ? '(Kosongkan jika tidak diubah)' : <span className="text-danger">*</span>}
                        </label>
                        <input
                            type="password"
                            value={form.data.password}
                            onChange={(e) => form.setData('password', e.target.value)}
                            className={`form-control${form.errors.password ? ' is-invalid' : ''}`}
                            required={!isEdit}
                        />
                        {form.errors.password && <div className="invalid-feedback">{form.errors.password}</div>}
                        <div className="form-text">Minimal 8 karakter, kombinasi huruf besar, huruf kecil, dan angka.</div>
                    </div>
                    <div className="mb-3">
                        <label className="form-label small fw-semibold">Role <span className="text-danger">*</span></label>
                        <select
                            value={form.data.role}
                            onChange={(e) => form.setData('role', e.target.value)}
                            className={`form-select${form.errors.role ? ' is-invalid' : ''}`}
                            required
                        >
                            <option value="operator">Operator</option>
                            <option value="admin">Admin</option>
                        </select>
                        {form.errors.role && <div className="invalid-feedback">{form.errors.role}</div>}
                    </div>
                    <div className="mb-4">
                        <div className="form-check form-switch">
                            <input id="userActive" type="checkbox" className="form-check-input" checked={Boolean(form.data.is_active)} onChange={(e) => form.setData('is_active', e.target.checked)} />
                            <label htmlFor="userActive" className="form-check-label small fw-semibold">Akun Aktif</label>
                        </div>
                    </div>
                    <div className="d-flex gap-2">
                        <button type="submit" className="btn btn-primary px-4" disabled={form.processing}>
                            {form.processing ? 'Menyimpan...' : 'Simpan'}
                        </button>
                        <Link href="/admin/users" className="btn btn-light border">Batal</Link>
                    </div>
                </form>
            </div>
        </AdminLayout>
    );
}
