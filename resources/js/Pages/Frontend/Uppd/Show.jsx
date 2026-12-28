import React, { useState } from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';
import LightboxModal from '@/Components/LightboxModal';

export default function UppdShow({ unit, allUnits = [], uppdModel = null }) {
    const [lightbox, setLightbox] = useState(null);

    return (
        <FrontendLayout title={unit.name}>
            <div className="container bpd-subpage-container">
                {/* Mobile Quick-Switch */}
                <nav className="d-lg-none mb-4" aria-label="Pilih unit UPPD">
                    <div className="bpd-pajak-mobile-nav">
                        <Link href="/uppd" className="bpd-pajak-chip">
                            <i className="bi bi-grid me-1" aria-hidden="true" /> Semua UPPD
                        </Link>
                        {allUnits.map((navUnit) => (
                            <Link
                                key={navUnit.slug}
                                href={`/uppd/${navUnit.slug}`}
                                className={`bpd-pajak-chip${navUnit.slug === unit.slug ? ' active' : ''}`}
                            >
                                {navUnit.name}
                            </Link>
                        ))}
                    </div>
                </nav>

                <div className="row g-4">
                    {/* Desktop Sidebar */}
                    <div className="col-lg-3 d-none d-lg-block">
                        <aside className="bpd-pajak-sticky bpd-uppd-panel p-3" aria-label="Navigasi cepat unit UPPD">
                            <h2 className="h6 fw-bold px-2 mb-2 text-dark">Daftar Unit UPPD</h2>
                            <nav className="nav flex-column bpd-profil-nav gap-1">
                                <Link href="/uppd" className="nav-link">
                                    <i className="bi bi-grid me-2" aria-hidden="true" /> Semua Direktori UPPD
                                </Link>
                                <div className="border-top my-1" />
                                {allUnits.map((navUnit) => (
                                    <Link
                                        key={navUnit.slug}
                                        href={`/uppd/${navUnit.slug}`}
                                        className={`nav-link${navUnit.slug === unit.slug ? ' active' : ''}`}
                                    >
                                        <i className="bi bi-building me-2" aria-hidden="true" />
                                        <span>{navUnit.name}</span>
                                    </Link>
                                ))}
                            </nav>
                        </aside>
                    </div>

                    <div className="col-lg-9">
                        {/* Foto Gedung Kantor */}
                        {unit.office_image && (
                            <div className="mb-4">
                                <button
                                    type="button"
                                    className="bpd-uppd-office-btn"
                                    onClick={() => setLightbox({ src: unit.office_image.src, title: unit.office_image.title })}
                                    aria-label={`Perbesar foto ${unit.office_image.title}`}
                                >
                                    <img src={unit.office_image.src} alt={unit.office_image.title} width="1024" height="439" />
                                    <span className="bpd-uppd-office-bar">
                                        <span className="bpd-uppd-office-badge">
                                            <i className="bi bi-building" aria-hidden="true" /> Kantor {unit.name}
                                        </span>
                                        <span className="bpd-uppd-office-badge">
                                            <i className="bi bi-zoom-in" aria-hidden="true" /> Perbesar
                                        </span>
                                    </span>
                                </button>
                            </div>
                        )}

                        {/* Highlight Card */}
                        <section className="bpd-uppd-highlight p-4 mb-4">
                            <div className="d-flex flex-wrap align-items-center gap-2 mb-2">
                                {uppdModel?.regency && (
                                    <span className="bpd-uppd-dir-regency">{uppdModel.regency}</span>
                                )}
                                <span className="badge bg-light text-dark border">{unit.code}</span>
                            </div>
                            <h1 className="h2 fw-bold text-dark mb-2">{unit.name}</h1>

                            {uppdModel ? (
                                <>
                                    <p className="small text-muted mb-2">
                                        <i className="bi bi-geo-alt-fill text-secondary me-1" aria-hidden="true" /> {uppdModel.address}
                                    </p>
                                    <p className="small text-dark mb-3">
                                        <i className="bi bi-clock-fill text-secondary me-1" aria-hidden="true" />{' '}
                                        <strong>Jam Layanan:</strong> {uppdModel.operational_hours}
                                    </p>
                                </>
                            ) : (
                                <p className="small text-muted mb-3">Unit Pelayanan Pendapatan Daerah Provinsi Kalimantan Selatan.</p>
                            )}

                            <div className="d-flex flex-wrap gap-2">
                                {uppdModel?.google_maps_url && (
                                    <a href={uppdModel.google_maps_url} target="_blank" rel="noopener noreferrer" className="btn btn-bpd-primary btn-sm px-3">
                                        <i className="bi bi-map me-1" aria-hidden="true" /> Buka di Google Maps
                                    </a>
                                )}
                                <Link href="/uppd" className="btn btn-outline-dark btn-sm px-3">
                                    Direktori Semua UPPD
                                </Link>
                                <Link href="/pengaduan" className="btn btn-outline-secondary btn-sm px-3">
                                    Pengaduan &amp; PPID
                                </Link>
                            </div>
                        </section>

                        {/* Profil, Alamat & Kontak */}
                        {uppdModel && (
                            <section className="bpd-uppd-panel p-4 mb-4">
                                <h2 className="h5 fw-bold text-dark mb-3">Profil, Alamat &amp; Kontak</h2>
                                <div className="row g-3 mb-3">
                                    <div className="col-md-6">
                                        <div className="bpd-uppd-meta-box h-100">
                                            <div className="small fw-semibold text-muted mb-1">Alamat Kantor</div>
                                            <div className="small text-dark">{uppdModel.address}</div>
                                        </div>
                                    </div>
                                    <div className="col-md-6">
                                        <div className="bpd-uppd-meta-box h-100">
                                            <div className="small fw-semibold text-muted mb-1">Kontak Resmi</div>
                                            <div className="small text-dark mb-1">
                                                <i className="bi bi-telephone-fill text-secondary me-1" aria-hidden="true" /> {uppdModel.phone || '-'}
                                            </div>
                                            {uppdModel.email && (
                                                <div className="small text-dark">
                                                    <i className="bi bi-envelope-fill text-secondary me-1" aria-hidden="true" /> {uppdModel.email}
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                </div>
                                <div className="bpd-uppd-meta-box mb-3">
                                    <div className="small fw-semibold text-muted mb-1">Jadwal Operasional</div>
                                    <div className="small text-dark">{uppdModel.operational_hours}</div>
                                </div>
                                {uppdModel.services_array?.length > 0 && (
                                    <div>
                                        <div className="small fw-semibold text-dark mb-2">Kanal &amp; Layanan Tersedia</div>
                                        <div className="d-flex flex-wrap gap-2">
                                            {uppdModel.services_array.map((svc, idx) => (
                                                <span key={idx} className="badge bg-light text-dark border fw-normal px-2 py-2">
                                                    {svc}
                                                </span>
                                            ))}
                                        </div>
                                    </div>
                                )}
                            </section>
                        )}

                        {/* Blok Teks Informasi */}
                        {unit.blocks?.length > 0 && (
                            <section className="bpd-uppd-panel p-4 mb-4">
                                <h2 className="h5 fw-bold text-dark mb-3">Informasi, Pejabat &amp; Layanan {unit.name}</h2>
                                <div className="d-flex flex-column gap-2">
                                    {unit.blocks.map((block, idx) =>
                                        ['h1', 'h2', 'h3', 'h4'].includes(block.tag) ? (
                                            <h3 key={idx} className="h6 fw-bold text-dark mt-3 mb-1 pt-2 border-top">
                                                {block.text}
                                            </h3>
                                        ) : block.tag === 'li' ? (
                                            <div key={idx} className="d-flex align-items-start gap-2 bpd-samsat-prose">
                                                <i className="bi bi-check-circle-fill text-primary mt-1 flex-shrink-0" aria-hidden="true" />
                                                <span>{block.text}</span>
                                            </div>
                                        ) : (
                                            <p key={idx} className="bpd-samsat-prose mb-1">
                                                {block.text}
                                            </p>
                                        )
                                    )}
                                </div>
                            </section>
                        )}

                        {/* Pejabat Struktural */}
                        {unit.officials?.length > 0 && (
                            <section className="bpd-uppd-panel p-4 mb-4">
                                <h2 className="h5 fw-bold text-dark mb-1">Pejabat Struktural</h2>
                                <p className="small text-muted mb-3">Susunan pejabat struktural {unit.name}. Klik kartu untuk memperbesar foto.</p>
                                <div className="row g-3 g-md-4">
                                    {unit.officials.map((official, idx) => (
                                        <div key={idx} className="col-6 col-md-3">
                                            <button
                                                type="button"
                                                className="bpd-uppd-official-card"
                                                onClick={() => setLightbox({ src: official.src, title: official.title || official.name })}
                                            >
                                                <div className="bpd-uppd-official-thumb">
                                                    <img src={official.src} alt={official.role} width="400" height="500" loading="lazy" decoding="async" />
                                                </div>
                                                <div className="bpd-uppd-official-body">
                                                    <div>
                                                        <div className="small fw-bold text-dark lh-sm mb-1">{official.name}</div>
                                                        <div className="small text-muted lh-sm" style={{ fontSize: '0.76rem' }}>
                                                            {official.role}
                                                        </div>
                                                    </div>
                                                    <span className="small text-primary d-inline-flex align-items-center gap-1 mt-1" style={{ fontSize: '0.76rem' }}>
                                                        <i className="bi bi-zoom-in" aria-hidden="true" /> Lihat
                                                    </span>
                                                </div>
                                            </button>
                                        </div>
                                    ))}
                                </div>
                            </section>
                        )}

                        {/* Maklumat & Standar Pelayanan */}
                        <section className="bpd-uppd-panel p-4 mb-4">
                            <div className="text-center mb-4">
                                <h2 className="h4 fw-bold text-dark mb-1">Maklumat &amp; Standar Pelayanan</h2>
                                <p className="small text-muted mb-0">
                                    Maklumat pelayanan, Indeks Kepuasan Masyarakat (IKM), serta alur layanan {unit.name}.
                                </p>
                            </div>
                            {unit.standar_pelayanan?.length > 0 ? (
                                <div className="bpd-uppd-standar-grid">
                                    {unit.standar_pelayanan.map((doc, idx) => (
                                        <button
                                            key={idx}
                                            type="button"
                                            className="bpd-uppd-standar-card"
                                            onClick={() => setLightbox({ src: doc.src, title: doc.title })}
                                        >
                                            <div className="bpd-uppd-standar-thumb">
                                                <img src={doc.src} alt={doc.title} loading="lazy" decoding="async" />
                                            </div>
                                            <div className="bpd-samsat-gallery-caption">
                                                <span>{doc.title}</span>
                                                <i className="bi bi-zoom-in text-muted flex-shrink-0" aria-hidden="true" />
                                            </div>
                                        </button>
                                    ))}
                                </div>
                            ) : (
                                <div className="p-4 bg-light rounded-3 border text-center small text-muted">
                                    Unit {unit.name} berkomitmen menyelenggarakan pelayanan pajak daerah yang cepat, tepat, transparan, dan sesuai standar pelayanan.
                                </div>
                            )}
                        </section>

                        {/* Layanan Unggulan */}
                        {unit.unggulan?.length > 0 && (
                            <section className="bpd-uppd-panel p-4 mb-4">
                                <h2 className="h5 fw-bold text-dark mb-1">Layanan Unggulan</h2>
                                <p className="small text-muted mb-3">Poster dan informasi kanal layanan unggulan {unit.name}.</p>
                                <div className="row g-3 g-md-4">
                                    {unit.unggulan.map((item, idx) => (
                                        <div key={idx} className="col-sm-6 col-lg-4">
                                            <button
                                                type="button"
                                                className="bpd-uppd-unggulan-card"
                                                onClick={() => setLightbox({ src: item.src, title: item.title })}
                                            >
                                                <div className="bpd-uppd-unggulan-thumb">
                                                    <img src={item.src} alt={item.title} loading="lazy" decoding="async" />
                                                </div>
                                                <div className="bpd-samsat-gallery-caption">
                                                    <span>{item.title}</span>
                                                    <i className="bi bi-zoom-in text-muted flex-shrink-0" aria-hidden="true" />
                                                </div>
                                            </button>
                                        </div>
                                    ))}
                                </div>
                            </section>
                        )}

                        {/* Sarana Prasarana */}
                        {unit.sarana_prasarana?.length > 0 && (
                            <section className="bpd-uppd-panel p-4 mb-4">
                                <h2 className="h5 fw-bold text-dark mb-1">Sarana Prasarana</h2>
                                <p className="small text-muted mb-3">Fasilitas pelayanan fisik yang tersedia di {unit.name}.</p>
                                <div className="row g-3">
                                    {unit.sarana_prasarana.map((item, idx) => (
                                        <div key={idx} className="col-6 col-md-4 col-lg-3">
                                            <button
                                                type="button"
                                                className="bpd-uppd-sarana-card"
                                                onClick={() => setLightbox({ src: item.src, title: item.title })}
                                            >
                                                <div className="bpd-uppd-sarana-thumb">
                                                    <img src={item.src} alt={item.title} loading="lazy" decoding="async" />
                                                </div>
                                                <div className="small fw-medium text-dark text-center mt-2">{item.title}</div>
                                            </button>
                                        </div>
                                    ))}
                                </div>
                            </section>
                        )}

                        {/* Lokasi Peta Google Maps */}
                        {uppdModel && (
                            <section className="bpd-uppd-panel p-4">
                                <h2 className="h5 fw-bold text-dark mb-3">Lokasi Peta</h2>
                                <div className="bpd-uppd-map-frame">
                                    <iframe
                                        src={uppdModel.google_maps_embed_url}
                                        title={`Peta Lokasi ${unit.name}`}
                                        width="100%"
                                        height="360"
                                        style={{ border: 0, display: 'block' }}
                                        loading="lazy"
                                        allowFullScreen
                                    />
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
                onClose={() => setLightbox(null)}
            />
        </FrontendLayout>
    );
}
