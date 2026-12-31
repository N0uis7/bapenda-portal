import React from 'react';
import { Link } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function AdminProfilePagesIndex({ pages = [] }) {
    return (
        <AdminLayout title="Profil Bapenda" pageTitle="Manajemen Halaman Profil Bapenda">
            <div className="card-admin">
                <div className="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div className="fw-semibold">Daftar Halaman Profil</div>
                        <small className="text-muted">
                            Kelola teks, daftar tugas/fungsi, bagan struktur organisasi, serta foto pejabat tanpa menyentuh kode.
                        </small>
                    </div>
                </div>
                <div className="table-responsive">
                    <table className="table table-hover align-middle mb-0 small">
                        <thead className="table-light">
                            <tr>
                                <th style={{ width: '68px' }}>Foto</th>
                                <th>Halaman</th>
                                <th>Slug</th>
                                <th>Terakhir Diperbarui</th>
                                <th className="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {pages.length === 0 ? (
                                <tr>
                                    <td colSpan={5} className="text-center text-muted py-4">
                                        Belum ada data halaman profil. Jalankan seeder <code>ProfilePageSeeder</code>.
                                    </td>
                                </tr>
                            ) : (
                                pages.map((page) => (
                                    <tr key={page.id}>
                                        <td>
                                            {page.featured_image_url ? (
                                                <img
                                                    src={page.featured_image_url}
                                                    alt={page.title}
                                                    className="rounded border"
                                                    style={{ width: '48px', height: '48px', objectFit: 'cover', objectPosition: 'top' }}
                                                />
                                            ) : (
                                                <span
                                                    className="d-inline-flex align-items-center justify-content-center rounded border bg-light text-muted"
                                                    style={{ width: '48px', height: '48px' }}
                                                >
                                                    <i className="bi bi-file-text" aria-hidden="true" />
                                                </span>
                                            )}
                                        </td>
                                        <td>
                                            <div className="fw-semibold">{page.title}</div>
                                            {page.subtitle && <small className="text-muted">{page.subtitle}</small>}
                                        </td>
                                        <td>
                                            <span className="admin-code-mono">/profil/{page.slug}</span>
                                        </td>
                                        <td className="text-muted text-nowrap">{page.updated_at_label}</td>
                                        <td className="text-end text-nowrap">
                                            <div className="d-inline-flex gap-1">
                                                <a
                                                    href={page.public_url}
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    className="btn btn-sm btn-light border"
                                                    title="Lihat di Portal"
                                                    aria-label={`Lihat halaman ${page.title} di portal`}
                                                >
                                                    <i className="bi bi-eye" aria-hidden="true" />
                                                </a>
                                                <Link
                                                    href={`/admin/profil/${page.id}/edit`}
                                                    className="btn btn-sm btn-admin-edit"
                                                    title="Edit"
                                                    aria-label={`Edit halaman ${page.title}`}
                                                >
                                                    <i className="bi bi-pencil" aria-hidden="true" /> Edit
                                                </Link>
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </AdminLayout>
    );
}
