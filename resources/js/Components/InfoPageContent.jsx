import React, { useMemo, useState } from 'react';
import { Link } from '@inertiajs/react';
import LightboxModal from '@/Components/LightboxModal';

export default function InfoPageContent({ page, pages, section, sectionLabel }) {
    const basePrefix = section === 'ppid' ? '/ppid' : '/data';
    const [docQuery, setDocQuery] = useState('');
    const [lightbox, setLightbox] = useState(null);

    const documents = page.documents || [];
    const blocks = page.content_blocks || [];
    const tables = page.tables || [];
    const embeds = page.embeds || [];
    const images = page.resolved_images || [];

    const filteredDocs = useMemo(() => {
        const q = docQuery.trim().toLowerCase();
        if (!q) return documents;
        return documents.filter((doc) => String(doc.title || '').toLowerCase().includes(q));
    }, [documents, docQuery]);

    return (
        <div className="container bpd-subpage-container">
            {/* Mobile Quick-Switch */}
            <nav className="d-lg-none mb-4" aria-label={`Navigasi ${sectionLabel}`}>
                <div className="bpd-pajak-mobile-nav">
                    {pages.map((navItem) => {
                        const active = navItem.slug === page.slug;
                        return (
                            <Link
                                key={navItem.slug}
                                href={`${basePrefix}/${navItem.slug}`}
                                className={`bpd-pajak-chip${active ? ' active' : ''}`}
                                aria-current={active ? 'page' : undefined}
                            >
                                <i className={`${navItem.icon} me-1`} aria-hidden="true" /> {navItem.title}
                            </Link>
                        );
                    })}
                </div>
            </nav>

            <div className="row g-4">
                {/* Desktop Sticky Sidebar */}
                <div className="col-lg-3 d-none d-lg-block">
                    <aside className="bpd-pajak-sticky bpd-uppd-panel p-3" aria-label={`Menu samping ${sectionLabel}`}>
                        <h2 className="h6 fw-bold px-2 mb-2 text-dark">{sectionLabel}</h2>
                        <nav className="nav flex-column bpd-profil-nav gap-1">
                            {pages.map((navItem) => {
                                const active = navItem.slug === page.slug;
                                return (
                                    <Link
                                        key={navItem.slug}
                                        href={`${basePrefix}/${navItem.slug}`}
                                        className={`nav-link${active ? ' active' : ''}`}
                                        aria-current={active ? 'page' : undefined}
                                    >
                                        <i className={`${navItem.icon} me-2`} aria-hidden="true" />
                                        <span>{navItem.title}</span>
                                    </Link>
                                );
                            })}
                            <div className="border-top my-2" />
                            <Link href="/pengaduan" className="nav-link">
                                <i className="bi bi-ticket-detailed me-2" aria-hidden="true" /> Pengaduan &amp; Lacak Tiket
                            </Link>
                        </nav>
                    </aside>
                </div>

                {/* Main Content */}
                <div className="col-lg-9">
                    <section className="bpd-uppd-highlight p-4 mb-4" aria-label={page.title}>
                        <span className="bpd-samsat-callout-badge">
                            <i className={page.icon} aria-hidden="true" /> {sectionLabel}
                        </span>
                        <h1 className="h2 fw-bold text-dark mb-2">{page.title}</h1>
                        {page.subtitle && <p className="small text-muted mb-0">{page.subtitle}</p>}
                    </section>

                    {blocks.length > 0 && (
                        <section className="bpd-uppd-panel p-4 mb-4" aria-label={`Informasi ${page.title}`}>
                            <div className="d-flex flex-column gap-2">
                                {blocks.map((block, idx) => {
                                    const tag = String(block.tag || 'p').toLowerCase();
                                    const text = String(block.isi || '');
                                    if (!text) return null;
                                    if (['h1', 'h2', 'h3', 'h4'].includes(tag)) {
                                        return (
                                            <h2 key={idx} className="h5 fw-bold text-dark mt-2 mb-1">
                                                {text}
                                            </h2>
                                        );
                                    }
                                    if (tag === 'li') {
                                        return (
                                            <div key={idx} className="d-flex align-items-start gap-2 bpd-samsat-prose">
                                                <i className="bi bi-check-circle-fill text-primary mt-1 flex-shrink-0" aria-hidden="true" />
                                                <span>{text}</span>
                                            </div>
                                        );
                                    }
                                    return (
                                        <p key={idx} className="bpd-samsat-prose mb-2">
                                            {text}
                                        </p>
                                    );
                                })}
                            </div>
                        </section>
                    )}

                    {documents.length > 0 && (
                        <section className="bpd-uppd-panel p-4 mb-4" aria-label={`Dokumen dan tautan ${page.title}`}>
                            <div className="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                                <div>
                                    <h2 className="h5 fw-bold text-dark mb-1">Dokumen &amp; Tautan Terkait</h2>
                                    <p className="small text-muted mb-0">Klik tombol untuk membuka atau mengunduh dokumen resmi.</p>
                                </div>
                                {documents.length > 3 && (
                                    <div style={{ minWidth: '240px' }}>
                                        <label htmlFor="infoDocSearchInput" className="visually-hidden">
                                            Cari dokumen atau tautan
                                        </label>
                                        <input
                                            id="infoDocSearchInput"
                                            type="search"
                                            value={docQuery}
                                            onChange={(e) => setDocQuery(e.target.value)}
                                            className="form-control form-control-sm"
                                            placeholder="Cari judul dokumen..."
                                        />
                                    </div>
                                )}
                            </div>

                            <div className="table-responsive">
                                <table className="table table-hover align-middle mb-0 small">
                                    <thead className="table-light">
                                        <tr>
                                            <th style={{ width: '56px' }}>No</th>
                                            <th>Nama Dokumen / Tautan</th>
                                            <th className="text-end" style={{ width: '170px' }}>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {filteredDocs.length === 0 ? (
                                            <tr>
                                                <td colSpan={3} className="text-center text-muted py-3">
                                                    Tidak ada dokumen yang cocok dengan pencarian.
                                                </td>
                                            </tr>
                                        ) : (
                                            filteredDocs.map((doc, idx) => {
                                                const docUrl = String(doc.url || '#');
                                                const isInternal = docUrl.startsWith('/');
                                                return (
                                                    <tr key={idx}>
                                                        <td className="text-muted fw-semibold">{idx + 1}</td>
                                                        <td className="fw-medium text-dark">{doc.title || 'Dokumen'}</td>
                                                        <td className="text-end">
                                                            {isInternal ? (
                                                                <Link href={docUrl} className="btn btn-bpd-indigo btn-sm">
                                                                    <i className="bi bi-arrow-right-circle me-1" aria-hidden="true" />
                                                                    Buka Halaman
                                                                </Link>
                                                            ) : (
                                                                <a
                                                                    href={docUrl}
                                                                    target="_blank"
                                                                    rel="noopener noreferrer"
                                                                    className="btn btn-bpd-indigo btn-sm"
                                                                >
                                                                    <i className="bi bi-box-arrow-up-right me-1" aria-hidden="true" />
                                                                    Buka / Unduh
                                                                </a>
                                                            )}
                                                        </td>
                                                    </tr>
                                                );
                                            })
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    )}

                    {tables.length > 0 && (
                        <section className="bpd-uppd-panel p-4 mb-4" aria-label={`Tabel data ${page.title}`}>
                            <h2 className="h5 fw-bold text-dark mb-3">Tabel Informasi</h2>
                            {tables.map((tableRows, tIdx) =>
                                Array.isArray(tableRows) && tableRows.length > 0 ? (
                                    <div key={tIdx} className="table-responsive mb-3">
                                        <table className="table table-bordered align-middle mb-0 small">
                                            <tbody>
                                                {tableRows.map((row, rIdx) => (
                                                    <tr key={rIdx}>
                                                        {Array.isArray(row) ? (
                                                            row.map((cell, cIdx) => <td key={cIdx}>{cell}</td>)
                                                        ) : (
                                                            <td>{row}</td>
                                                        )}
                                                    </tr>
                                                ))}
                                            </tbody>
                                        </table>
                                    </div>
                                ) : null
                            )}
                        </section>
                    )}

                    {embeds.length > 0 && (
                        <section className="bpd-uppd-panel p-4 mb-4" aria-label={`Sematkan konten ${page.title}`}>
                            <h2 className="h5 fw-bold text-dark mb-3">Pratinjau Dokumen Tersemat</h2>
                            <div className="d-flex flex-column gap-3">
                                {embeds.map((embedUrl, idx) => (
                                    <div key={idx} className="bpd-uppd-map-frame">
                                        <iframe
                                            src={embedUrl}
                                            title={`Sematkan ${page.title}`}
                                            width="100%"
                                            height="460"
                                            style={{ border: 0, display: 'block' }}
                                            loading="lazy"
                                            allowFullScreen
                                        />
                                    </div>
                                ))}
                            </div>
                        </section>
                    )}

                    {images.length > 0 && (
                        <section className="bpd-uppd-panel p-4 mb-4" aria-label={`Galeri infografis ${page.title}`}>
                            <div className="mb-3">
                                <h2 className="h5 fw-bold text-dark mb-1">Infografis &amp; Lampiran Visual</h2>
                                <p className="small text-muted mb-0">Klik gambar untuk memperbesar tampilan.</p>
                            </div>
                            <div className="row bpd-uppd-gallery-grid">
                                {images.map((img, idx) => (
                                    <div key={idx} className="col-12 col-sm-6">
                                        <button
                                            type="button"
                                            className="bpd-uppd-unggulan-card"
                                            aria-label={`Perbesar gambar ${img.title}`}
                                            onClick={() => setLightbox({ src: img.src, title: img.title })}
                                        >
                                            <div className="bpd-uppd-unggulan-thumb">
                                                <img
                                                    src={img.src}
                                                    alt={img.title}
                                                    width="640"
                                                    height="480"
                                                    loading="lazy"
                                                    decoding="async"
                                                />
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

                    <section className="bpd-uppd-panel p-4 bg-light">
                        <div className="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div>
                                <h2 className="h5 fw-bold text-dark mb-1">Layanan Pengaduan &amp; Permohonan Informasi</h2>
                                <p className="small text-muted mb-0">
                                    Ajukan permohonan informasi publik PPID atau lacak status tiket pengaduan Anda secara langsung.
                                </p>
                            </div>
                            <div className="d-flex flex-wrap gap-2">
                                <Link href="/pengaduan" className="btn btn-bpd-primary btn-sm px-3">
                                    <i className="bi bi-ticket-detailed me-1" aria-hidden="true" /> Pengaduan &amp; Lacak Tiket
                                </Link>
                                <Link href="/uppd" className="btn btn-outline-dark btn-sm px-3">
                                    Direktori UPPD
                                </Link>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <LightboxModal
                show={Boolean(lightbox)}
                src={lightbox?.src}
                title={lightbox?.title}
                onClose={() => setLightbox(null)}
            />
        </div>
    );
}
