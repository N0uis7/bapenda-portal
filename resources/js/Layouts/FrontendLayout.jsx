import React, { useEffect, useRef, useState } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import Preloader from '@/Components/Preloader';
import AccessibilityWidget from '@/Components/AccessibilityWidget';

const PAJAK_ITEMS = [
    { href: '/pajak/pkb', title: 'Pajak Kendaraan Bermotor (PKB)', desc: 'Tarif 1,2% pribadi & 0,5% angkutan umum' },
    { href: '/pajak/pbbkb', title: 'Pajak Bahan Bakar (PBBKB)', desc: 'Tarif 10% atas penyerahan bahan bakar' },
    { href: '/pajak/bbnkb', title: 'Bea Balik Nama (BBNKB)', desc: 'Tarif 12% penyerahan pertama kendaraan baru' },
    { href: '/pajak/alat-berat', title: 'Pajak Alat Berat (PAB)', desc: 'Tarif 0,2% dari nilai jual alat berat' },
    { href: '/pajak/air-permukaan', title: 'Pajak Air Permukaan (PAP)', desc: 'Tarif 10% dari Nilai Perolehan Air Permukaan' },
    { href: '/pajak/rokok', title: 'Pajak Rokok', desc: 'Tarif 10% dari cukai rokok pemerintah' },
    { href: '/pajak/opsen-mblb', title: 'Opsen Pajak MBLB', desc: 'Tarif 25% dari Pajak MBLB terutang' },
];

const SAMSAT_ITEMS = [
    { href: '/layanan-samsat/pelayanan-kesamsatan', label: 'Pelayanan Kesamsatan' },
    { href: '/layanan-samsat/samsat-pembantu', label: 'Samsat Pembantu' },
    { href: '/layanan-samsat/samsat-keliling', label: 'Samsat Keliling' },
    { href: '/layanan-samsat/samsat-mall-pelayanan-publik', label: 'Samsat Mall Pelayanan Publik' },
    { href: '/layanan-samsat/warung-samsat-sore-malam', label: 'Warung Samsat Sore Malam' },
    { href: '/layanan-samsat/samsat-antar-jemput', label: 'Samsat Antar Jemput' },
    { href: '/layanan-samsat/galuh-samsat', label: 'Galuh Samsat' },
    { href: '/layanan-samsat/kedai-samsat', label: 'Kedai Samsat' },
];

const DATA_ITEMS = [
    { href: '/data/regulasi', label: 'Regulasi' },
    { href: '/data/pka', label: 'PKA' },
    { href: '/data/lapor', label: 'Lapor' },
    { href: '/data/skm', label: 'SKM (Survei Kepuasan Masyarakat)' },
    { href: '/data/pengaduan', label: 'Pengaduan' },
    { href: '/data/kalender-kegiatan', label: 'Kalender Kegiatan' },
];

const PPID_ITEMS = [
    { href: '/ppid/seputar-ppid-pelaksana', label: 'Seputar PPID Pelaksana' },
    { href: '/ppid/sk-tim-ppid-pelaksana', label: 'SK Tim PPID Pelaksana' },
    { href: '/ppid/sop', label: 'SOP PPID Pelaksana' },
    { href: '/ppid/informasi', label: 'Informasi' },
    { href: '/ppid/standar-pelayanan-uppd-se-kalsel', label: 'Standar Pelayanan UPPD Se-Kalsel' },
];

export default function FrontendLayout({ title, children }) {
    const { url, props } = usePage();
    const { auth, uppdNav = [] } = props;
    const pathname = (url || '/').split('?')[0];

    const [searchOpen, setSearchOpen] = useState(false);
    const [searchQuery, setSearchQuery] = useState(() => {
        if (typeof window !== 'undefined' && pathname === '/pencarian') {
            return new URLSearchParams(window.location.search).get('q') || '';
        }
        return '';
    });
    const [bidangOpen, setBidangOpen] = useState(false);
    const searchInputRef = useRef(null);

    const isExact = (href) => pathname === href;
    const isPrefix = (prefix) => pathname === prefix || pathname.startsWith(`${prefix}/`);

    useEffect(() => {
        if (searchOpen) {
            setTimeout(() => {
                searchInputRef.current?.focus();
                searchInputRef.current?.select();
            }, 40);
        }
    }, [searchOpen]);

    useEffect(() => {
        const onKeyDown = (event) => {
            if (event.key === 'Escape' && searchOpen) {
                setSearchOpen(false);
            }
        };
        document.addEventListener('keydown', onKeyDown);
        return () => document.removeEventListener('keydown', onKeyDown);
    }, [searchOpen]);

    const handleSearchSubmit = (event) => {
        event.preventDefault();
        setSearchOpen(false);
        router.get('/pencarian', { q: searchQuery.trim() });
    };

    const currentYear = new Date().getFullYear();

    return (
        <>
            {title && <Head title={title} />}
            <Preloader />

            <div id="bpd-page-shell">
                {/* Top Info Bar (tanpa Cek Status Tiket) */}
                <div className="bpd-topbar d-none d-md-block">
                    <div className="container d-flex justify-content-between align-items-center">
                        <div className="d-flex align-items-center gap-4">
                            <span>
                                <i className="bi bi-telephone-fill me-1" aria-hidden="true" /> Call Center:{' '}
                                <a href="tel:05115910591" aria-label="Hubungi Call Center Bapenda Kalsel nomor 0511 5910591">
                                    (0511) 5910591
                                </a>
                            </span>
                            <span>
                                <i className="bi bi-geo-alt-fill me-1" aria-hidden="true" /> Kawasan Perkantoran Pemprov Kalsel – Trikora, Banjarbaru
                            </span>
                        </div>
                        <div className="d-flex align-items-center gap-3">
                            {auth?.user ? (
                                <a href="/admin/dashboard" className="fw-semibold" aria-label="Buka Dashboard Admin">
                                    <i className="bi bi-speedometer2 me-1" aria-hidden="true" /> Dashboard Admin
                                </a>
                            ) : (
                                <Link href="/login" aria-label="Halaman Login Petugas">
                                    <i className="bi bi-box-arrow-in-right me-1" aria-hidden="true" /> Login Petugas
                                </Link>
                            )}
                        </div>
                    </div>
                </div>

                {/* Main Navbar & Global Search Drawer */}
                <div className="bpd-nav-wrapper sticky-top">
                    <nav className="navbar navbar-expand-lg bpd-navbar" aria-label="Navigasi utama portal Bapenda">
                        <div className="container flex-wrap flex-lg-nowrap">
                            <Link
                                className="navbar-brand d-flex align-items-center me-auto flex-shrink-0"
                                href="/"
                                aria-label="Beranda Portal Bapenda Kalimantan Selatan"
                            >
                                <img
                                    src="/assets/images/logo-bapenda.png"
                                    alt="Logo Bapenda Kalimantan Selatan"
                                    className="bpd-navbar-logo"
                                />
                            </Link>

                            <button
                                className={`btn bpd-nav-search-btn order-lg-last ms-2 me-2 me-lg-0 flex-shrink-0${
                                    isExact('/pencarian') || searchOpen ? ' active' : ''
                                }`}
                                type="button"
                                aria-expanded={searchOpen}
                                aria-controls="bpdSearchBar"
                                aria-label="Cari di portal"
                                onClick={() => setSearchOpen((prev) => !prev)}
                            >
                                <i className="bi bi-search" aria-hidden="true" />
                            </button>

                            <button
                                className="navbar-toggler bpd-hamburger-btn border"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#mainNav"
                                aria-controls="mainNav"
                                aria-expanded="false"
                                aria-label="Buka atau tutup menu navigasi"
                            >
                                <span className="navbar-toggler-icon" />
                            </button>

                            <div className="collapse navbar-collapse" id="mainNav">
                                <ul className="navbar-nav ms-auto ms-lg-4 align-items-lg-center gap-1 mt-3 mt-lg-0">
                                    <li className="nav-item">
                                        <Link className={`nav-link${isExact('/') ? ' active' : ''}`} href="/" aria-label="Beranda">
                                            Beranda
                                        </Link>
                                    </li>

                                    <li className="nav-item dropdown">
                                        <a
                                            className={`nav-link dropdown-toggle${isPrefix('/profil') ? ' active' : ''}`}
                                            href="#"
                                            id="profilDropdown"
                                            role="button"
                                            data-bs-toggle="dropdown"
                                            data-bs-auto-close="outside"
                                            aria-expanded="false"
                                        >
                                            Profil
                                        </a>
                                        <ul className="dropdown-menu bpd-dropdown-menu" aria-labelledby="profilDropdown">
                                            <li>
                                                <Link className={`dropdown-item${isExact('/profil/struktur-organisasi') ? ' active' : ''}`} href="/profil/struktur-organisasi">
                                                    Struktur Organisasi
                                                </Link>
                                            </li>
                                            <li>
                                                <Link className={`dropdown-item${isExact('/profil/tupoksi') ? ' active' : ''}`} href="/profil/tupoksi">
                                                    Tupoksi Bapenda
                                                </Link>
                                            </li>
                                            <li>
                                                <Link className={`dropdown-item${isExact('/profil/kepala-bapenda') ? ' active' : ''}`} href="/profil/kepala-bapenda">
                                                    Kepala Bapenda
                                                </Link>
                                            </li>
                                            <li>
                                                <Link className={`dropdown-item${isExact('/profil/sekretariat') ? ' active' : ''}`} href="/profil/sekretariat">
                                                    Sekretariat Bapenda
                                                </Link>
                                            </li>
                                            <li className={`dropdown-submenu${bidangOpen ? ' show' : ''}`}>
                                                <button
                                                    type="button"
                                                    className={`dropdown-item d-flex align-items-center justify-content-between bpd-submenu-toggle${
                                                        isExact('/profil/bidang-pppd') || isExact('/profil/bidang-ppd') || isExact('/profil/bidang-ipsipd') ? ' active' : ''
                                                    }`}
                                                    aria-expanded={bidangOpen}
                                                    onClick={() => setBidangOpen((prev) => !prev)}
                                                >
                                                    <span>Bidang Kerja</span>
                                                    <i className="bi bi-chevron-right small ms-2" aria-hidden="true" />
                                                </button>
                                                <ul className={`dropdown-menu bpd-dropdown-menu bpd-submenu-list${bidangOpen ? ' show' : ''}`}>
                                                    <li>
                                                        <Link className={`dropdown-item${isExact('/profil/bidang-pppd') ? ' active' : ''}`} href="/profil/bidang-pppd">
                                                            Bidang PPPD
                                                        </Link>
                                                    </li>
                                                    <li>
                                                        <Link className={`dropdown-item${isExact('/profil/bidang-ppd') ? ' active' : ''}`} href="/profil/bidang-ppd">
                                                            Bidang PPD
                                                        </Link>
                                                    </li>
                                                    <li>
                                                        <Link className={`dropdown-item${isExact('/profil/bidang-ipsipd') ? ' active' : ''}`} href="/profil/bidang-ipsipd">
                                                            Bidang IPSIPD
                                                        </Link>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>

                                    <li className="nav-item dropdown">
                                        <a
                                            className={`nav-link dropdown-toggle${isPrefix('/pajak') ? ' active' : ''}`}
                                            href="/pajak"
                                            id="pajakDropdown"
                                            role="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                        >
                                            Pajak
                                        </a>
                                        <ul className="dropdown-menu bpd-dropdown-menu bpd-pajak-dropdown" aria-labelledby="pajakDropdown">
                                            <li>
                                                <Link className={`dropdown-item${isExact('/pajak') ? ' active' : ''}`} href="/pajak">
                                                    <span className="d-block">Ikhtisar Pajak Daerah</span>
                                                    <small className="bpd-dropdown-desc">Daftar lengkap 7 jenis pajak provinsi</small>
                                                </Link>
                                            </li>
                                            <li><hr className="dropdown-divider my-1" /></li>
                                            {PAJAK_ITEMS.map((item) => (
                                                <li key={item.href}>
                                                    <Link className={`dropdown-item${isExact(item.href) ? ' active' : ''}`} href={item.href}>
                                                        <span className="d-block">{item.title}</span>
                                                        <small className="bpd-dropdown-desc">{item.desc}</small>
                                                    </Link>
                                                </li>
                                            ))}
                                        </ul>
                                    </li>

                                    <li className="nav-item dropdown">
                                        <a
                                            className={`nav-link dropdown-toggle${
                                                isPrefix('/layanan-samsat') || isExact('/direktori-layanan') ? ' active' : ''
                                            }`}
                                            href="/layanan-samsat/pelayanan-kesamsatan"
                                            id="layananSamsatDropdown"
                                            role="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                        >
                                            Layanan Samsat
                                        </a>
                                        <ul className="dropdown-menu bpd-dropdown-menu" aria-labelledby="layananSamsatDropdown">
                                            {SAMSAT_ITEMS.map((item) => (
                                                <li key={item.href}>
                                                    <Link className={`dropdown-item${isExact(item.href) ? ' active' : ''}`} href={item.href}>
                                                        {item.label}
                                                    </Link>
                                                </li>
                                            ))}
                                            <li><hr className="dropdown-divider my-1" /></li>
                                            <li>
                                                <Link className={`dropdown-item${isExact('/direktori-layanan') ? ' active' : ''}`} href="/direktori-layanan">
                                                    Direktori Layanan Samsat
                                                </Link>
                                            </li>
                                        </ul>
                                    </li>

                                    <li className="nav-item dropdown">
                                        <a
                                            className={`nav-link dropdown-toggle${isPrefix('/layanan-pajak') ? ' active' : ''}`}
                                            href="/layanan-pajak"
                                            id="layananPajakDropdown"
                                            role="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                        >
                                            Layanan Pajak
                                        </a>
                                        <ul className="dropdown-menu bpd-dropdown-menu bpd-pajak-dropdown" aria-labelledby="layananPajakDropdown">
                                            <li>
                                                <Link className={`dropdown-item${isExact('/layanan-pajak') ? ' active' : ''}`} href="/layanan-pajak">
                                                    <span className="d-block">Ringkasan Layanan Pajak</span>
                                                    <small className="bpd-dropdown-desc">Panduan PAB &amp; PAP Provinsi Kalsel</small>
                                                </Link>
                                            </li>
                                            <li><hr className="dropdown-divider my-1" /></li>
                                            <li>
                                                <Link className={`dropdown-item${isExact('/layanan-pajak/alat-berat') ? ' active' : ''}`} href="/layanan-pajak/alat-berat">
                                                    <span className="d-block">Pelayanan Pajak Alat Berat</span>
                                                    <small className="bpd-dropdown-desc">Ketentuan &amp; alur pelayanan PAB</small>
                                                </Link>
                                            </li>
                                            <li>
                                                <Link className={`dropdown-item${isExact('/layanan-pajak/air-permukaan') ? ' active' : ''}`} href="/layanan-pajak/air-permukaan">
                                                    <span className="d-block">Pelayanan Pajak Air Permukaan</span>
                                                    <small className="bpd-dropdown-desc">Ketentuan &amp; alur pelayanan PAP</small>
                                                </Link>
                                            </li>
                                        </ul>
                                    </li>

                                    <li className="nav-item dropdown">
                                        <a
                                            className={`nav-link dropdown-toggle${isPrefix('/uppd') ? ' active' : ''}`}
                                            href="/uppd"
                                            id="uppdDropdown"
                                            role="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                        >
                                            UPPD
                                        </a>
                                        <ul className="dropdown-menu bpd-dropdown-menu" aria-labelledby="uppdDropdown">
                                            <li>
                                                <Link className={`dropdown-item${isExact('/uppd') ? ' active' : ''}`} href="/uppd">
                                                    Semua Direktori UPPD
                                                </Link>
                                            </li>
                                            <li><hr className="dropdown-divider my-1" /></li>
                                            {uppdNav.map((item) => (
                                                <li key={item.slug}>
                                                    <Link
                                                        className={`dropdown-item${isExact(`/uppd/${item.slug}`) ? ' active' : ''}`}
                                                        href={`/uppd/${item.slug}`}
                                                    >
                                                        {item.short}
                                                    </Link>
                                                </li>
                                            ))}
                                        </ul>
                                    </li>

                                    <li className="nav-item dropdown">
                                        <a
                                            className={`nav-link dropdown-toggle${isPrefix('/berita') || isPrefix('/berita-video') ? ' active' : ''}`}
                                            href="/berita"
                                            id="beritaDropdown"
                                            role="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                        >
                                            Berita
                                        </a>
                                        <ul className="dropdown-menu bpd-dropdown-menu" aria-labelledby="beritaDropdown">
                                            <li>
                                                <Link className={`dropdown-item${isPrefix('/berita') && !isPrefix('/berita-video') ? ' active' : ''}`} href="/berita">
                                                    Berita &amp; Artikel
                                                </Link>
                                            </li>
                                            <li>
                                                <Link className={`dropdown-item${isPrefix('/berita-video') ? ' active' : ''}`} href="/berita-video">
                                                    Berita Video
                                                </Link>
                                            </li>
                                        </ul>
                                    </li>

                                    <li className="nav-item dropdown">
                                        <a
                                            className={`nav-link dropdown-toggle${isPrefix('/data') ? ' active' : ''}`}
                                            href="/data/regulasi"
                                            id="dataDropdown"
                                            role="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                        >
                                            Data
                                        </a>
                                        <ul className="dropdown-menu bpd-dropdown-menu" aria-labelledby="dataDropdown">
                                            {DATA_ITEMS.map((item) => (
                                                <li key={item.href}>
                                                    <Link className={`dropdown-item${isExact(item.href) ? ' active' : ''}`} href={item.href}>
                                                        {item.label}
                                                    </Link>
                                                </li>
                                            ))}
                                        </ul>
                                    </li>

                                    <li className="nav-item dropdown">
                                        <a
                                            className={`nav-link dropdown-toggle${isPrefix('/ppid') || isPrefix('/pengaduan') ? ' active' : ''}`}
                                            href="/ppid/seputar-ppid-pelaksana"
                                            id="ppidDropdown"
                                            role="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                        >
                                            PPID
                                        </a>
                                        <ul className="dropdown-menu bpd-dropdown-menu" aria-labelledby="ppidDropdown">
                                            {PPID_ITEMS.map((item) => (
                                                <li key={item.href}>
                                                    <Link className={`dropdown-item${isExact(item.href) ? ' active' : ''}`} href={item.href}>
                                                        {item.label}
                                                    </Link>
                                                </li>
                                            ))}
                                            <li><hr className="dropdown-divider my-1" /></li>
                                            <li>
                                                <Link className={`dropdown-item${isPrefix('/pengaduan') ? ' active' : ''}`} href="/pengaduan">
                                                    Pengaduan &amp; Lacak Tiket
                                                </Link>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </nav>

                    <div className={`collapse bpd-search-drawer${searchOpen ? ' show' : ''}`} id="bpdSearchBar">
                        <div className="container py-3">
                            <form
                                onSubmit={handleSearchSubmit}
                                className="bpd-search-drawer-form"
                                role="search"
                                aria-label="Pencarian global portal Bapenda"
                            >
                                <div className="input-group">
                                    <span className="input-group-text bg-white border-end-0 text-muted">
                                        <i className="bi bi-search" aria-hidden="true" />
                                    </span>
                                    <label htmlFor="bpdGlobalSearchInput" className="visually-hidden">
                                        Kata kunci pencarian portal
                                    </label>
                                    <input
                                        ref={searchInputRef}
                                        id="bpdGlobalSearchInput"
                                        type="search"
                                        name="q"
                                        value={searchQuery}
                                        onChange={(e) => setSearchQuery(e.target.value)}
                                        className="form-control border-start-0"
                                        maxLength={100}
                                        placeholder="Cari pajak daerah, layanan Samsat, lokasi UPPD, berita, atau dokumen PPID..."
                                    />
                                    <button className="btn btn-bpd-primary px-4" type="submit">
                                        Cari
                                    </button>
                                    <button
                                        className="btn btn-outline-secondary"
                                        type="button"
                                        aria-label="Tutup kolom pencarian"
                                        onClick={() => setSearchOpen(false)}
                                    >
                                        <i className="bi bi-x-lg" aria-hidden="true" />
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {/* Main Content */}
                <main id="bpd-main-content">{children}</main>

                {/* Footer */}
                <footer className="bpd-footer" aria-label="Informasi kontak, peta lokasi, dan tautan portal">
                    <div className="container">
                        <div className="row g-4 align-items-start">
                            <div className="col-lg-4">
                                <div className="d-flex align-items-center gap-3 mb-3">
                                    <img
                                        src="/assets/images/logo-bapenda.png"
                                        alt="Logo Badan Pendapatan Daerah Provinsi Kalimantan Selatan"
                                        width="52"
                                        height="52"
                                        className="bpd-footer-logo"
                                    />
                                    <div>
                                        <h2 className="bpd-footer-heading h6 fw-bold mb-0">Badan Pendapatan Daerah</h2>
                                        <small className="bpd-footer-sub">Provinsi Kalimantan Selatan</small>
                                    </div>
                                </div>
                                <p className="small bpd-footer-text mb-2">
                                    <i className="bi bi-geo-alt-fill me-2 bpd-footer-icon" aria-hidden="true" />
                                    Jl. Raya Dharma Praja, Kawasan Perkantoran Pemprov Kalsel - Trikora, Banjarbaru, Kalimantan Selatan, Kode Pos 70700
                                </p>
                                <p className="small bpd-footer-text mb-3">
                                    <i className="bi bi-telephone-fill me-2 bpd-footer-icon" aria-hidden="true" />
                                    Telepon: <a href="tel:05115910591" className="fw-semibold">(0511) 5910591</a>
                                </p>
                                <div className="d-flex align-items-center gap-2" aria-label="Media sosial resmi Bapenda Kalimantan Selatan">
                                    <a
                                        href="https://www.instagram.com/bapendakalselofficial/"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="bpd-social-btn"
                                        aria-label="Instagram resmi Bapenda Kalimantan Selatan"
                                        title="Instagram"
                                    >
                                        <i className="bi bi-instagram" aria-hidden="true" />
                                    </a>
                                </div>
                            </div>

                            <div className="col-md-6 col-lg-5">
                                <h2 className="bpd-footer-heading h6 fw-bold mb-3">Maps Bapenda</h2>
                                <div className="bpd-footer-map-wrap mb-2">
                                    <iframe
                                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1991.2174527464072!2d114.82407773113508!3d-3.4862353510164192!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2de68773a45062dd%3A0x70ee169f50b0dc17!2sBADAN%20PENDAPATAN%20DAERAH%20PROV.%20KALSEL!5e0!3m2!1sid!2sid!4v1709605700212!5m2!1sid!2sid"
                                        title="Peta Lokasi Kantor Badan Pendapatan Daerah Provinsi Kalimantan Selatan"
                                        width="600"
                                        height="220"
                                        className="bpd-footer-map"
                                        loading="lazy"
                                        referrerPolicy="no-referrer-when-downgrade"
                                        allowFullScreen
                                    />
                                </div>
                                <a
                                    href="https://www.google.com/maps/search/?api=1&query=BADAN+PENDAPATAN+DAERAH+PROV.+KALSEL+Jl.+Raya+Dharma+Praja+Banjarbaru"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="small fw-semibold bpd-text-accent d-inline-flex align-items-center gap-1"
                                >
                                    Buka di Maps <i className="bi bi-box-arrow-up-right" aria-hidden="true" />
                                </a>
                            </div>

                            <div className="col-md-6 col-lg-3">
                                <h2 className="bpd-footer-heading h6 fw-bold mb-3">Navigasi &amp; Link Terkait</h2>
                                <ul className="list-unstyled small d-flex flex-column gap-2 mb-3">
                                    <li><Link href="/"><i className="bi bi-chevron-right me-1" aria-hidden="true" /> Beranda</Link></li>
                                    <li><Link href="/pajak"><i className="bi bi-chevron-right me-1" aria-hidden="true" /> Pajak Daerah</Link></li>
                                    <li><Link href="/layanan-pajak"><i className="bi bi-chevron-right me-1" aria-hidden="true" /> Layanan Pajak Lainnya</Link></li>
                                    <li><Link href="/layanan-samsat/pelayanan-kesamsatan"><i className="bi bi-chevron-right me-1" aria-hidden="true" /> Layanan Samsat</Link></li>
                                    <li><Link href="/direktori-layanan"><i className="bi bi-chevron-right me-1" aria-hidden="true" /> Direktori Layanan Samsat</Link></li>
                                    <li><Link href="/berita"><i className="bi bi-chevron-right me-1" aria-hidden="true" /> Berita &amp; Kegiatan</Link></li>
                                    <li><Link href="/uppd"><i className="bi bi-chevron-right me-1" aria-hidden="true" /> Direktori UPPD / Samsat</Link></li>
                                    <li><Link href="/pengaduan"><i className="bi bi-chevron-right me-1" aria-hidden="true" /> Pengaduan &amp; PPID</Link></li>
                                </ul>

                                <h3 className="bpd-footer-subheading small fw-bold text-uppercase mb-2">Aplikasi Layanan Digital</h3>
                                <ul className="list-unstyled small d-flex flex-column gap-2 mb-0">
                                    <li>
                                        <a href="https://play.google.com/store/apps/details?id=com.bapendakalselprov.infopajak_mobile" target="_blank" rel="noopener noreferrer">
                                            <i className="bi bi-phone me-1" aria-hidden="true" /> Info Pajak Mobile Kalsel
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://play.google.com/store/apps/details?id=com.bapenda.task.super_apps&hl=id" target="_blank" rel="noopener noreferrer">
                                            <i className="bi bi-grid-1x2 me-1" aria-hidden="true" /> Bapenda Super Apps
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div className="bpd-footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                            <span>Copyright &copy; {currentYear} - Badan Pendapatan Daerah Provinsi Kalimantan Selatan</span>
                            <span>Bidang IPSIPD, Bapenda Provinsi Kalimantan Selatan</span>
                        </div>
                    </div>
                </footer>
            </div>

            <AccessibilityWidget />
        </>
    );
}
