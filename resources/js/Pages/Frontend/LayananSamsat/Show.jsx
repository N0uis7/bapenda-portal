import React, { useEffect, useState } from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';
import LightboxModal from '@/Components/LightboxModal';

export default function LayananSamsatShow({ service, services = [] }) {
    const [lightbox, setLightbox] = useState(null);
    const [activeInfoIdx, setActiveInfoIdx] = useState(0);
    const [activeHeroIdx, setActiveHeroIdx] = useState(0);

    const infographics = service.infographics || [];
    const documentationImages = service.documentation_images || [];
    const mergeDocsIntoHero = service.slug === 'pelayanan-kesamsatan';
    const heroSlides = [
        ...(service.hero_image ? [service.hero_image] : []),
        ...(mergeDocsIntoHero ? documentationImages : []),
    ];
    const remainingDocs = mergeDocsIntoHero ? [] : documentationImages;
    const activeHero = heroSlides[activeHeroIdx] || heroSlides[0] || null;
    const activeInfo = infographics[activeInfoIdx] || infographics[0] || null;

    useEffect(() => {
        setActiveInfoIdx(0);
        setActiveHeroIdx(0);
        setLightbox(null);
    }, [service.slug]);

    const handlePrevHero = () => {
        if (heroSlides.length < 2) return;
        setActiveHeroIdx((prev) => (prev - 1 + heroSlides.length) % heroSlides.length);
    };

    const handleNextHero = () => {
        if (heroSlides.length < 2) return;
        setActiveHeroIdx((prev) => (prev + 1) % heroSlides.length);
    };

    const handlePrevInfo = () => {
        if (infographics.length < 2) return;
        setActiveInfoIdx((prev) => (prev - 1 + infographics.length) % infographics.length);
    };

    const handleNextInfo = () => {
        if (infographics.length < 2) return;
        setActiveInfoIdx((prev) => (prev + 1) % infographics.length);
    };

    return (
        <FrontendLayout title={service.name}>
            <div className="container bpd-subpage-container">
                {/* Mobile Quick-Switch */}
                <nav className="d-lg-none mb-4" aria-label="Pilih jenis layanan Samsat">
                    <div className="bpd-pajak-mobile-nav">
                        {services.map((navItem) => {
                            const active = navItem.slug === service.slug;
                            return (
                                <Link
                                    key={navItem.slug}
                                    href={`/layanan-samsat/${navItem.slug}`}
                                    className={`bpd-pajak-chip${active ? ' active' : ''}`}
                                    aria-current={active ? 'page' : undefined}
                                >
                                    <i className={`${navItem.icon} me-1`} aria-hidden="true" />
                                    {navItem.name}
                                </Link>
                            );
                        })}
                    </div>
                </nav>

                <div className="row g-4">
                    {/* Desktop Sticky Sidebar */}
                    <div className="col-lg-3 d-none d-lg-block">
                        <aside className="bpd-pajak-sticky bpd-uppd-panel p-3" aria-label="Navigasi cepat 8 layanan Samsat">
                            <h2 className="h6 fw-bold px-2 mb-2 text-dark">Layanan Samsat</h2>
                            <nav className="nav flex-column bpd-profil-nav gap-1">
                                {services.map((navItem) => {
                                    const active = navItem.slug === service.slug;
                                    return (
                                        <Link
                                            key={navItem.slug}
                                            href={`/layanan-samsat/${navItem.slug}`}
                                            className={`nav-link${active ? ' active' : ''}`}
                                            aria-current={active ? 'page' : undefined}
                                        >
                                            <i className={`${navItem.icon} me-2`} aria-hidden="true" />
                                            <span>{navItem.name}</span>
                                        </Link>
                                    );
                                })}
                            </nav>
                        </aside>
                    </div>

                    <div className="col-lg-9">
                        {activeHero && (
                            <div className="mb-4 position-relative bpd-samsat-hero-slider">
                                <button
                                    type="button"
                                    className="bpd-uppd-office-btn"
                                    onClick={() => setLightbox({ items: heroSlides, index: activeHeroIdx })}
                                    aria-label={`Perbesar gambar ${activeHero.title}`}
                                >
                                    <img
                                        src={activeHero.src}
                                        alt={activeHero.title}
                                        width="1024"
                                        height="439"
                                        className="bpd-samsat-hero-img"
                                    />
                                    <span className="bpd-uppd-office-bar">
                                        <span className="bpd-uppd-office-badge">
                                            <i className={service.icon} aria-hidden="true" /> {activeHero.title}
                                        </span>
                                        <span className="d-inline-flex align-items-center gap-2">
                                            {heroSlides.length > 1 && (
                                                <span className="bpd-uppd-office-badge">
                                                    {activeHeroIdx + 1} / {heroSlides.length}
                                                </span>
                                            )}
                                            <span className="bpd-uppd-office-badge">
                                                <i className="bi bi-zoom-in" aria-hidden="true" /> Perbesar
                                            </span>
                                        </span>
                                    </span>
                                </button>

                                {heroSlides.length > 1 && (
                                    <>
                                        <button
                                            type="button"
                                            className="bpd-info-viewer-nav bpd-info-viewer-prev"
                                            onClick={handlePrevHero}
                                            aria-label="Foto utama sebelumnya"
                                        >
                                            <i className="bi bi-chevron-left" aria-hidden="true" />
                                        </button>
                                        <button
                                            type="button"
                                            className="bpd-info-viewer-nav bpd-info-viewer-next"
                                            onClick={handleNextHero}
                                            aria-label="Foto utama berikutnya"
                                        >
                                            <i className="bi bi-chevron-right" aria-hidden="true" />
                                        </button>
                                    </>
                                )}
                            </div>
                        )}

                        <section className="bpd-uppd-highlight p-4 mb-4">
                            <span className="bpd-samsat-callout-badge">
                                <i className={service.callout_icon} aria-hidden="true" /> {service.callout_type}
                            </span>
                            <h1 className="h2 fw-bold text-dark mb-2">{service.name}</h1>
                            <p className="small text-muted mb-3">{service.callout_text}</p>
                            <div className="d-flex flex-wrap gap-2">
                                <Link href="/uppd" className="btn btn-bpd-primary btn-sm px-3">
                                    <i className="bi bi-geo-alt me-1" aria-hidden="true" /> Lihat Direktori UPPD
                                </Link>
                                <Link href="/direktori-layanan" className="btn btn-outline-dark btn-sm px-3">
                                    Semua Layanan Samsat
                                </Link>
                            </div>
                        </section>

                        <section className="bpd-uppd-panel p-4 mb-4">
                            <h2 className="h5 fw-bold text-dark mb-3">Informasi &amp; Ketentuan</h2>
                            <p className="bpd-samsat-prose mb-3">{service.summary}</p>
                            {service.ketentuan && service.ketentuan.length > 0 && (
                                <ul className="bpd-samsat-checklist mb-3">
                                    {service.ketentuan.map((item, idx) => (
                                        <li key={idx}>
                                            <i className="bi bi-check-circle-fill" aria-hidden="true" />
                                            <span>{item}</span>
                                        </li>
                                    ))}
                                </ul>
                            )}
                            {service.paragraphs && service.paragraphs.length > 0 && (
                                <div className="pt-3 border-top d-flex flex-column gap-2">
                                    {service.paragraphs.map((p, idx) => (
                                        <p key={idx} className="bpd-samsat-prose mb-0">
                                            {p}
                                        </p>
                                    ))}
                                </div>
                            )}
                            {service.requirements && service.requirements.length > 0 && (
                                <div className="pt-3 mt-3 border-top">
                                    <h3 className="h6 fw-bold text-dark mb-2">Rincian Persyaratan / Layanan</h3>
                                    <ul className="bpd-samsat-checklist">
                                        {service.requirements.map((req, idx) => (
                                            <li key={idx}>
                                                <i className="bi bi-check-circle-fill" aria-hidden="true" />
                                                <span>{req}</span>
                                            </li>
                                        ))}
                                    </ul>
                                </div>
                            )}
                        </section>

                        {service.tabel && service.tabel.length > 0 && (
                            <section className="bpd-uppd-panel p-4 mb-4">
                                <h2 className="h5 fw-bold text-dark mb-3">Tabel Informasi &amp; Jadwal</h2>
                                {service.tabel.map((rows, tIdx) => (
                                    <div key={tIdx} className="table-responsive mb-3">
                                        <table className="table table-bordered align-middle mb-0 small">
                                            <tbody>
                                                {rows.map((row, rIdx) => (
                                                    <tr key={rIdx}>
                                                        {Array.isArray(row) ? row.map((cell, cIdx) => <td key={cIdx}>{cell}</td>) : <td>{row}</td>}
                                                    </tr>
                                                ))}
                                            </tbody>
                                        </table>
                                    </div>
                                ))}
                            </section>
                        )}

                        {service.dokumen && service.dokumen.length > 0 && (
                            <section className="bpd-uppd-panel p-4 mb-4">
                                <h2 className="h5 fw-bold text-dark mb-3">Dokumen &amp; Tautan Unduhan</h2>
                                <div className="d-flex flex-column gap-2">
                                    {service.dokumen.map((doc, idx) => (
                                        <a
                                            key={idx}
                                            href={doc.url || doc}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="btn btn-outline-dark btn-sm text-start d-flex justify-content-between align-items-center"
                                        >
                                            <span>{doc.judul || doc.title || `Dokumen ${idx + 1}`}</span>
                                            <i className="bi bi-box-arrow-up-right" aria-hidden="true" />
                                        </a>
                                    ))}
                                </div>
                            </section>
                        )}

                        {infographics.length > 0 && activeInfo && (
                            <section className="bpd-uppd-panel p-4 mb-4" aria-label="Infografis Persyaratan">
                                <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                    <div>
                                        <h2 className="h5 fw-bold text-dark mb-1">Infografis Persyaratan</h2>
                                        <p className="small text-muted mb-0">
                                            Klik gambar utama untuk membuka tampilan layar penuh.
                                        </p>
                                    </div>
                                    <span className="badge bg-light text-dark border fw-semibold px-2 py-1">
                                        {activeInfoIdx + 1} / {infographics.length}
                                    </span>
                                </div>

                                <div className="bpd-info-viewer border rounded-3 bg-white position-relative overflow-hidden">
                                    <button
                                        type="button"
                                        className="bpd-info-viewer-trigger"
                                        onClick={() => setLightbox({ items: infographics, index: activeInfoIdx })}
                                        aria-label={`Perbesar infografis: ${activeInfo.title}`}
                                    >
                                        <img
                                            src={activeInfo.src}
                                            alt={activeInfo.title}
                                            className="bpd-info-viewer-img"
                                        />
                                        <span className="bpd-info-viewer-zoom" aria-hidden="true">
                                            <i className="bi bi-zoom-in me-1" /> Perbesar
                                        </span>
                                    </button>

                                    {infographics.length > 1 && (
                                        <>
                                            <button
                                                type="button"
                                                className="bpd-info-viewer-nav bpd-info-viewer-prev"
                                                onClick={handlePrevInfo}
                                                aria-label="Infografis sebelumnya"
                                            >
                                                <i className="bi bi-chevron-left" aria-hidden="true" />
                                            </button>
                                            <button
                                                type="button"
                                                className="bpd-info-viewer-nav bpd-info-viewer-next"
                                                onClick={handleNextInfo}
                                                aria-label="Infografis berikutnya"
                                            >
                                                <i className="bi bi-chevron-right" aria-hidden="true" />
                                            </button>
                                        </>
                                    )}
                                </div>

                                <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 mb-3">
                                    <div className="small fw-semibold text-dark">{activeInfo.title}</div>
                                    <button
                                        type="button"
                                        className="btn bpd-uppd-btn-secondary btn-sm px-3"
                                        onClick={() => setLightbox({ items: infographics, index: activeInfoIdx })}
                                    >
                                        <i className="bi bi-arrows-fullscreen me-1" aria-hidden="true" /> Lihat Ukuran Penuh
                                    </button>
                                </div>

                                {infographics.length > 1 && (
                                    <div className="bpd-info-thumbs" role="tablist" aria-label="Pilih infografis persyaratan">
                                        {infographics.map((img, idx) => {
                                            const active = idx === activeInfoIdx;
                                            return (
                                                <button
                                                    key={idx}
                                                    type="button"
                                                    role="tab"
                                                    aria-selected={active}
                                                    aria-label={`Tampilkan ${img.title}`}
                                                    className={`bpd-info-thumb${active ? ' active' : ''}`}
                                                    onClick={() => setActiveInfoIdx(idx)}
                                                >
                                                    <img src={img.src} alt={img.title} loading="lazy" />
                                                </button>
                                            );
                                        })}
                                    </div>
                                )}
                            </section>
                        )}

                        {remainingDocs.length > 0 && (
                            <section className="bpd-uppd-panel p-4 mb-4" aria-label="Dokumentasi Lokasi">
                                <h2 className="h5 fw-bold text-dark mb-1">Dokumentasi Lokasi</h2>
                                <p className="small text-muted mb-3">Klik foto untuk memperbesar tampilan.</p>
                                <div className="row g-3 g-md-4">
                                    {remainingDocs.map((img, idx) => (
                                        <div key={idx} className="col-12 col-md-6 col-lg-4">
                                            <button
                                                type="button"
                                                className="bpd-samsat-gallery-card w-100 h-100"
                                                onClick={() => setLightbox({ items: remainingDocs, index: idx })}
                                                aria-label={`Perbesar foto ${img.title}`}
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
                    </div>
                </div>
            </div>

            <LightboxModal
                show={Boolean(lightbox)}
                src={lightbox?.src}
                title={lightbox?.title}
                items={lightbox?.items || null}
                currentIndex={lightbox?.index ?? 0}
                onChangeIndex={(nextIdx) => setLightbox((prev) => (prev ? { ...prev, index: nextIdx } : prev))}
                onClose={() => setLightbox(null)}
            />
        </FrontendLayout>
    );
}
