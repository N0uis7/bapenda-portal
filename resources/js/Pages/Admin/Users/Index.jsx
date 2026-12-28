import React from 'react';
import { Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import Pagination from '@/Components/Pagination';

export default function AdminUsersIndex({ users, currentUserId }) {
    const handleDelete = (user) => {
        if (window.confirm(`Hapus pengguna "${user.name}"?`)) {
            router.delete(`/admin/users/${user.id}`);
        }
    };

    return (
        <AdminLayout title="Kelola Pengguna" pageTitle="Manajemen Akun Admin & Operator">
            <div className="card-admin">
                <div className="card-header d-flex justify-content-between align-items-center">
                    <span>Daftar Pengguna Panel Admin</span>
                    <Link href="/admin/users/create" className="btn btn-sm btn-primary">
                        <i className="bi bi-plus-lg me-1" /> Tambah Pengguna
                    </Link>
                </div>
                <div className="table-responsive">
                    <table className="table table-hover align-middle mb-0 small">
                        <thead className="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th className="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {users.data.map((user) => (
                                <tr key={user.id}>
                                    <td className="fw-semibold">{user.name}</td>
                                    <td>{user.email}</td>
                                    <td>
                                        <span className={`badge ${user.role === 'admin' ? 'bg-primary-subtle text-primary-emphasis' : 'bg-warning-subtle text-warning-emphasis'}`}>
                                            {user.role.toUpperCase()}
                                        </span>
                                    </td>
                                    <td>
                                        <span className={`badge ${user.is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis'}`}>
                                            {user.is_active ? 'Aktif' : 'Nonaktif'}
                                        </span>
                                    </td>
                                    <td className="text-end">
                                        <div className="d-flex justify-content-end gap-1">
                                            <Link href={`/admin/users/${user.id}/edit`} className="btn btn-sm btn-admin-edit" aria-label={`Edit ${user.name}`}>
                                                <i className="bi bi-pencil" />
                                            </Link>
                                            {user.id !== currentUserId && (
                                                <button type="button" onClick={() => handleDelete(user)} className="btn btn-sm btn-outline-danger" aria-label={`Hapus ${user.name}`}>
                                                    <i className="bi bi-trash" />
                                                </button>
                                            )}
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
                <div className="p-3"><Pagination links={users.links} /></div>
            </div>
        </AdminLayout>
    );
}
