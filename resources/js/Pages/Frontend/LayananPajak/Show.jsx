import React, { useState } from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';
import LightboxModal from '@/Components/LightboxModal';

export default function LayananPajakShow({ service, services = [] }) {
    const [lightbox, setLightbox] = useState(null);

    return (
        <FrontendLayout title={service.name}>
            <div className="container bpd-subpage-container">
                <nav className="d-lg-none mb-4" aria-label="Pilih layanan pajak">
                    <div className="bpd-pajak-mobile-nav">
                        {services.map((nav) => (
                            <Link
                                key={nav.slug}
                                href={`/layanan-pajak/${nav.slug}`}
                                className={`bpd-pajak-chip${nav.slug === service.slug ? ' active' : ''}`}
                            >
                                <i className={`${nav.icon} me-1`} aria-hidden="true" />
                                {nav.short_name}
                            </Link>
                        ))}
                    </div>
                </nav>

                <div className="row g-4">
                    <div className="col-lg-3 d-none d-lg-block">
                        <aside className="bpd-pajak-sticky bpd-uppd-panel p-3">
                            <h2 className="h6 fw-bold px-2 mb-2 text-dark">Layanan Pajak</h2>
                            <nav className="nav flex-column bpd-profil-nav gap-1">
                                <Link href="/layanan-pajak" className="nav-link">
                                    <i className="bi bi-grid me-2" aria-hidden="true" /> Ringkasan
                                </Link>
                                {services.map((nav) => (
                                    <Link
                                        key={nav.slug}
                                        href={`/layanan-pajak/${nav.slug}`}
                                        className={`nav-link${nav.slug === service.slug ? ' active' : ''}`}
                                    >
                                        <i className={`${nav.icon} me-2`} aria-hidden="true" />
                                        <span>{nav.short_name}</span>
                                    </Link>
                                ))}
                            </nav>
                        </aside>
                    </div>

                    <div className="col-lg-9">
                        <section className="bpd-uppd-highlight p-4 mb-4">
                            <span className="bpd-samsat-callout-badge">
                                <i className={service.icon} aria-hidden="true" /> {service.tarif_highlight}
                            </span>
                            <h1 className="h2 fw-bold text-dark mb-2">{service.name}</h1>
                            <p className="small text-muted mb-0">
                                <strong>Masa Pajak:</strong> {service.masa_pajak}
                            </p>
                        </section>

                        <section className="bpd-uppd-panel p-4 mb-4">
                            <h2 className="h5 fw-bold text-dark mb-2">Deskripsi &amp; Dasar Hukum</h2>
                            <p className="bpd-samsat-prose mb-3">{service.deskripsi}</p>
                            <div className="p-3 bg-light border rounded-2 small mb-3">
                                <strong>Dasar Hukum:</strong> {service.dasar_hukum}
                            </div>
                            <h3 className="h6 fw-bold text-dark mb-2">Objek Pajak</h3>
                            <p className="bpd-samsat-prose mb-3">{service.objek}</p>
                            {service.pengecualian && service.pengecualian.length > 0 && (
                                <>
                                    <h3 className="h6 fw-bold text-dark mb-2">Pengecualian</h3>
                                    <ul className="bpd-samsat-checklist mb-0">
                                        {service.pengecualian.map((item, idx) => (
                                            <li key={idx}>
                                                <i className="bi bi-check-circle-fill" aria-hidden="true" />
                                                <span>{item}</span>
                                            </li>
                                        ))}
                                    </ul>
                                </>
                            )}
                        </section>

                        {service.infografis && service.infografis.length > 0 && (
                            <section className="bpd-uppd-panel p-4 mb-4">
                                <h2 className="h5 fw-bold text-dark mb-1">Infografis &amp; Alur Pelayanan</h2>
                                <p className="small text-muted mb-3">Klik gambar untuk memperbesar.</p>
                                <div className="row g-3">
                                    {service.infografis.map((img, idx) => (
                                        <div key={idx} className="col-sm-6">
                                            <button
                                                type="button"
                                                className="bpd-samsat-gallery-card w-100"
                                                onClick={() => setLightbox({ src: img.src, title: img.title })}
                                            >
                                                <div className="bpd-samsat-gallery-thumb">
                                                    <img src={img.src} alt={img.title} loading="lazy" />
                                                </div>
                                                <div className="bpd-samsat-gallery-caption">
                                                    <span>{img.title}</span>
                                                    <i className="bi bi-zoom-in text-muted flex-shrink-0" aria-hidden="true" />
                                                </div>
                                            </button>
                                        </div>
                                    ))}
                                </div>
                            </section>
                        )}

                        <section className="bpd-uppd-panel p-4 bg-light d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div>
                                <h2 className="h6 fw-bold mb-1">Butuh bantuan pengurusan?</h2>
                                <p className="small text-muted mb-0">Kunjungi unit UPPD Samsat terdekat di wilayah Anda.</p>
                            </div>
                            <Link href="/uppd" className="btn btn-bpd-primary btn-sm px-3">
                                Direktori UPPD Samsat
                            </Link>
                        </section>
                    </div>
                </div>
            </div>

            <LightboxModal
                show={Boolean(lightbox)}
                src={lightbox?.src}
                title={lightbox?.title}
                onClose={() => setLightbox(null)}
            />
        </FrontendLayout>
    );
}
