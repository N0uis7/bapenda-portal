import React, { useState } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';

export default function AdminLayout({ title = 'Dashboard', pageTitle = 'Dashboard', children }) {
    const { url, props } = usePage();
    const { auth, flash = {}, errors = {}, newComplaintsCount = 0 } = props;
    const user = auth?.user;
    const isAdmin = user?.role === 'admin';
    const pathname = (url || '').split('?')[0];
    const queryParams = typeof window !== 'undefined' ? new URLSearchParams(url.split('?')[1] || '') : new URLSearchParams();

    const [sidebarOpen, setSidebarOpen] = useState(false);
    const [dismissedFlash, setDismissedFlash] = useState({});
    const [loggingOut, setLoggingOut] = useState(false);

    const isPrefix = (prefix) => pathname === prefix || pathname.startsWith(`${prefix}/`);
    const currentSection = queryParams.get('section') || 'data';
    const errorMessages = Object.values(errors || {}).filter(Boolean);

    const handleLogout = (event) => {
        event.preventDefault();
        if (loggingOut) return;
        setLoggingOut(true);
        router.post(
            '/logout',
            {},
            {
                onFinish: () => setLoggingOut(false),
            }
        );
    };

    const closeSidebarMobile = () => setSidebarOpen(false);

    return (
        <>
            <Head title={`${title} - Admin Bapenda Kalsel`} />

            <div className="admin-wrapper">
                {/* Sidebar */}
                <aside className={`admin-sidebar${sidebarOpen ? ' show' : ''}`} id="adminSidebar">
                    <div className="brand-box d-flex align-items-center justify-content-between">
                        <Link
                            href="/admin/dashboard"
                            className="d-flex align-items-center gap-2 text-decoration-none text-white"
                            onClick={closeSidebarMobile}
                        >
                            <img
                                src="/assets/images/logo-bapenda.png"
                                alt="Logo Bapenda Kalsel"
                                style={{ height: '36px', width: 'auto', objectFit: 'contain' }}
                            />
                            <div className="lh-1">
                                <span className="fw-bold d-block" style={{ fontSize: '0.92rem' }}>
                                    BAPENDA KALSEL
                                </span>
                                <small className="text-white-50" style={{ fontSize: '0.7rem' }}>
                                    Manajemen Portal
                                </small>
                            </div>
                        </Link>
                        <button
                            type="button"
                            className="btn btn-sm text-white d-lg-none"
                            aria-label="Tutup menu samping"
                            onClick={closeSidebarMobile}
                        >
                            <i className="bi bi-x-lg" aria-hidden="true" />
                        </button>
                    </div>

                    <div className="flex-grow-1 overflow-auto pb-4">
                        <div className="nav-section-title">Utama</div>
                        <Link
                            href="/admin/dashboard"
                            className={`nav-link${pathname === '/admin/dashboard' ? ' active' : ''}`}
                            onClick={closeSidebarMobile}
                        >
                            <i className="bi bi-speedometer2" aria-hidden="true" /> Dashboard
                        </Link>
                        <a href="/" target="_blank" rel="noopener noreferrer" className="nav-link">
                            <i className="bi bi-box-arrow-up-right" aria-hidden="true" /> Lihat Portal Publik
                        </a>

                        <div className="nav-section-title">Konten &amp; Publikasi</div>
                        <Link
                            href="/admin/news"
                            className={`nav-link${isPrefix('/admin/news') ? ' active' : ''}`}
                            onClick={closeSidebarMobile}
                        >
                            <i className="bi bi-newspaper" aria-hidden="true" /> Berita &amp; Artikel
                        </Link>
                        <Link
                            href="/admin/video-news"
                            className={`nav-link${isPrefix('/admin/video-news') ? ' active' : ''}`}
                            onClick={closeSidebarMobile}
                        >
                            <i className="bi bi-play-btn" aria-hidden="true" /> Berita Video
                        </Link>
                        <Link
                            href="/admin/categories"
                            className={`nav-link${isPrefix('/admin/categories') ? ' active' : ''}`}
                            onClick={closeSidebarMobile}
                        >
                            <i className="bi bi-tags" aria-hidden="true" /> Kategori Berita
                        </Link>
                        <Link
                            href="/admin/banners"
                            className={`nav-link${isPrefix('/admin/banners') ? ' active' : ''}`}
                            onClick={closeSidebarMobile}
                        >
                            <i className="bi bi-images" aria-hidden="true" /> Banner &amp; Slider
                        </Link>
                        <Link
                            href="/admin/galleries"
                            className={`nav-link${isPrefix('/admin/galleries') ? ' active' : ''}`}
                            onClick={closeSidebarMobile}
                        >
                            <i className="bi bi-camera" aria-hidden="true" /> Galeri Kegiatan
                        </Link>
                        <Link
                            href="/admin/info-pages?section=data"
                            className={`nav-link${isPrefix('/admin/info-pages') && currentSection === 'data' ? ' active' : ''}`}
                            onClick={closeSidebarMobile}
                        >
                            <i className="bi bi-journal-bookmark" aria-hidden="true" /> Data &amp; Regulasi
                        </Link>
                        <Link
                            href="/admin/info-pages?section=ppid"
                            className={`nav-link${isPrefix('/admin/info-pages') && currentSection === 'ppid' ? ' active' : ''}`}
                            onClick={closeSidebarMobile}
                        >
                            <i className="bi bi-shield-check" aria-hidden="true" /> PPID Pelaksana
                        </Link>

                        <div className="nav-section-title">Layanan &amp; Pengaduan</div>
                        <Link
                            href="/admin/complaints"
                            className={`nav-link${isPrefix('/admin/complaints') ? ' active' : ''}`}
                            onClick={closeSidebarMobile}
                        >
                            <i className="bi bi-chat-left-text" aria-hidden="true" />
                            <span className="flex-grow-1">Tiket Pengaduan</span>
                            {newComplaintsCount > 0 && (
                                <span className="badge bg-warning text-dark rounded-pill" style={{ fontSize: '0.68rem' }}>
                                    {newComplaintsCount}
                                </span>
                            )}
                        </Link>

                        {isAdmin && (
                            <>
                                <Link
                                    href="/admin/uppds"
                                    className={`nav-link${isPrefix('/admin/uppds') ? ' active' : ''}`}
                                    onClick={closeSidebarMobile}
                                >
                                    <i className="bi bi-building" aria-hidden="true" /> Direktori UPPD
                                </Link>
                                <Link
                                    href="/admin/services"
                                    className={`nav-link${isPrefix('/admin/services') ? ' active' : ''}`}
                                    onClick={closeSidebarMobile}
                                >
                                    <i className="bi bi-grid-3x3-gap" aria-hidden="true" /> Layanan &amp; Info Pajak
                                </Link>
                                <Link
                                    href="/admin/profil"
                                    className={`nav-link${isPrefix('/admin/profil') ? ' active' : ''}`}
                                    onClick={closeSidebarMobile}
                                >
                                    <i className="bi bi-person-lines-fill" aria-hidden="true" /> Profil Bapenda
                                </Link>
                                <Link
                                    href="/admin/users"
                                    className={`nav-link${isPrefix('/admin/users') ? ' active' : ''}`}
                                    onClick={closeSidebarMobile}
                                >
                                    <i className="bi bi-people" aria-hidden="true" /> Kelola Pengguna
                                </Link>
                            </>
                        )}

                        <div className="nav-section-title">Laporan (Reports)</div>
                        <Link
                            href="/admin/reports/news"
                            className={`nav-link${isPrefix('/admin/reports/news') ? ' active' : ''}`}
                            onClick={closeSidebarMobile}
                        >
                            <i className="bi bi-file-earmark-bar-graph" aria-hidden="true" /> Lap. Publikasi Berita
                        </Link>
                        <Link
                            href="/admin/reports/complaints"
                            className={`nav-link${isPrefix('/admin/reports/complaints') ? ' active' : ''}`}
                            onClick={closeSidebarMobile}
                        >
                            <i className="bi bi-file-earmark-check" aria-hidden="true" /> Lap. Pengaduan Publik
                        </Link>
                        <Link
                            href="/admin/reports/uppds"
                            className={`nav-link${isPrefix('/admin/reports/uppds') ? ' active' : ''}`}
                            onClick={closeSidebarMobile}
                        >
                            <i className="bi bi-file-earmark-ruled" aria-hidden="true" /> Lap. Direktori UPPD
                        </Link>
                        <Link
                            href="/admin/reports/banners"
                            className={`nav-link${isPrefix('/admin/reports/banners') ? ' active' : ''}`}
                            onClick={closeSidebarMobile}
                        >
                            <i className="bi bi-file-earmark-slides" aria-hidden="true" /> Lap. Inventaris Banner
                        </Link>
                        {isAdmin && (
                            <Link
                                href="/admin/reports/activities"
                                className={`nav-link${isPrefix('/admin/reports/activities') ? ' active' : ''}`}
                                onClick={closeSidebarMobile}
                            >
                                <i className="bi bi-journal-text" aria-hidden="true" /> Lap. Log Aktivitas
                            </Link>
                        )}
                        <Link
                            href="/admin/reports/visits"
                            className={`nav-link${isPrefix('/admin/reports/visits') ? ' active' : ''}`}
                            onClick={closeSidebarMobile}
                        >
                            <i className="bi bi-graph-up-arrow" aria-hidden="true" /> Lap. Statistik Kunjungan
                        </Link>
                    </div>
                </aside>

                {/* Main Area */}
                <div className="admin-main">
                    <header className="admin-topbar">
                        <div className="d-flex align-items-center gap-3">
                            <button
                                type="button"
                                className="btn btn-outline-secondary btn-sm d-lg-none"
                                aria-label="Buka atau tutup menu samping"
                                onClick={() => setSidebarOpen((prev) => !prev)}
                            >
                                <i className="bi bi-list" aria-hidden="true" />
                            </button>
                            <h5 className="mb-0 fw-semibold">{pageTitle}</h5>
                        </div>

                        <div className="d-flex align-items-center gap-3">
                            {user && (
                                <div className="text-end d-none d-sm-block">
                                    <div className="fw-semibold small">{user.name}</div>
                                    <span
                                        className={`badge ${
                                            isAdmin ? 'bg-primary-subtle text-primary-emphasis' : 'bg-warning-subtle text-warning-emphasis'
                                        }`}
                                        style={{ fontSize: '0.68rem' }}
                                    >
                                        {String(user.role || '').toUpperCase()}
                                    </span>
                                </div>
                            )}
                            <form onSubmit={handleLogout} className="m-0">
                                <button type="submit" className="btn btn-outline-danger btn-sm" disabled={loggingOut}>
                                    {loggingOut ? (
                                        <>
                                            <span className="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true" />
                                            Keluar...
                                        </>
                                    ) : (
                                        <>
                                            <i className="bi bi-box-arrow-right me-1" aria-hidden="true" /> Keluar
                                        </>
                                    )}
                                </button>
                            </form>
                        </div>
                    </header>

                    <div className="admin-content">
                        {flash?.success && !dismissedFlash[`s-${flash.success}`] && (
                            <div className="alert alert-success alert-dismissible fade show no-print" role="alert">
                                <i className="bi bi-check-circle-fill me-2" aria-hidden="true" />
                                {flash.success}
                                <button
                                    type="button"
                                    className="btn-close"
                                    aria-label="Tutup notifikasi"
                                    onClick={() => setDismissedFlash((prev) => ({ ...prev, [`s-${flash.success}`]: true }))}
                                />
                            </div>
                        )}

                        {flash?.error && !dismissedFlash[`e-${flash.error}`] && (
                            <div className="alert alert-danger alert-dismissible fade show no-print" role="alert">
                                <i className="bi bi-exclamation-triangle-fill me-2" aria-hidden="true" />
                                {flash.error}
                                <button
                                    type="button"
                                    className="btn-close"
                                    aria-label="Tutup notifikasi"
                                    onClick={() => setDismissedFlash((prev) => ({ ...prev, [`e-${flash.error}`]: true }))}
                                />
                            </div>
                        )}

                        {errorMessages.length > 0 && (
                            <div className="alert alert-danger fade show no-print" role="alert">
                                <strong>Terjadi kesalahan input:</strong>
                                <ul className="mb-0 mt-1 small">
                                    {errorMessages.map((err, idx) => (
                                        <li key={idx}>{err}</li>
                                    ))}
                                </ul>
                            </div>
                        )}

                        {children}
                    </div>
                </div>
            </div>
        </>
    );
}
