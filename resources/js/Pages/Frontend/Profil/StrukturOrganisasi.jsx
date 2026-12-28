import React, { useState } from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';
import ProfilSidebar from '@/Components/ProfilSidebar';
import LightboxModal from '@/Components/LightboxModal';

export default function StrukturOrganisasi({ baganImage, units = [] }) {
    const [activeUnitId, setActiveUnitId] = useState(units[0]?.id || null);
    const [lightbox, setLightbox] = useState(null);

    const activeUnit = units.find((u) => u.id === activeUnitId) || units[0];

    return (
        <FrontendLayout title="Struktur Organisasi">
            <div className="container bpd-subpage-container">
                <div className="row g-4">
                    <ProfilSidebar />

                    <div className="col-lg-9">
                        <section className="bpd-uppd-panel p-4 mb-4">
                            <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <h1 className="h4 fw-bold text-dark mb-1">Bagan Struktur Organisasi</h1>
                                    <p className="small text-muted mb-0">
                                        Badan Pendapatan Daerah Provinsi Kalimantan Selatan. Klik bagan untuk memperbesar.
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    className="btn btn-outline-dark btn-sm"
                                    onClick={() => setLightbox({ src: baganImage, title: 'Bagan Struktur Organisasi Bapenda Kalsel' })}
                                >
                                    <i className="bi bi-zoom-in me-1" aria-hidden="true" /> Perbesar Bagan
                                </button>
                            </div>
                            <button
                                type="button"
                                className="bpd-org-chart-btn w-100 p-2 bg-white rounded-3 border"
                                onClick={() => setLightbox({ src: baganImage, title: 'Bagan Struktur Organisasi Bapenda Kalsel' })}
                                aria-label="Perbesar bagan struktur organisasi"
                            >
                                <img src={baganImage} alt="Bagan Struktur Organisasi Bapenda Kalimantan Selatan" className="img-fluid rounded-2" />
                            </button>
                        </section>

                        <section className="bpd-uppd-panel p-4">
                            <h2 className="h5 fw-bold text-dark mb-1">Tugas Pokok dan Fungsi Unsur Jabatan</h2>
                            <p className="small text-muted mb-4">Pilih unit jabatan di sebelah kiri untuk melihat rincian tugas dan fungsi.</p>

                            <div className="row g-3">
                                <div className="col-md-5">
                                    <div className="d-flex flex-column gap-2">
                                        {units.map((unit) => {
                                            const isActive = activeUnit?.id === unit.id;
                                            return (
                                                <button
                                                    key={unit.id}
                                                    type="button"
                                                    className={`bpd-split-btn text-start p-3 rounded-2 border w-100${isActive ? ' active' : ''}`}
                                                    onClick={() => setActiveUnitId(unit.id)}
                                                    aria-pressed={isActive}
                                                >
                                                    <div className="d-flex justify-content-between align-items-center mb-1">
                                                        <span className="small fw-bold" style={{ color: 'var(--bpd-indigo)' }}>
                                                            {unit.num}
                                                        </span>
                                                        <span className="badge bg-light text-dark border" style={{ fontSize: '0.68rem' }}>
                                                            {unit.badge}
                                                        </span>
                                                    </div>
                                                    <div className="small fw-semibold text-dark">{unit.title}</div>
                                                </button>
                                            );
                                        })}
                                    </div>
                                </div>

                                <div className="col-md-7">
                                    {activeUnit && (
                                        <div className="p-4 bg-light rounded-3 border h-100 d-flex flex-column">
                                            <div className="d-flex justify-content-between align-items-center gap-2 mb-2">
                                                <span className="badge bpd-cat-badge">{activeUnit.badge}</span>
                                                <span className="small fw-bold text-muted">{activeUnit.num}</span>
                                            </div>
                                            <h3 className="h5 fw-bold text-dark mb-1">{activeUnit.title}</h3>
                                            {activeUnit.official && (
                                                <p className="small text-muted mb-3">{activeUnit.official}</p>
                                            )}

                                            <h4 className="h6 fw-bold text-dark mb-1">Tugas Pokok</h4>
                                            <p className="bpd-samsat-prose mb-3">{activeUnit.tugas_pokok}</p>

                                            {activeUnit.uraian && activeUnit.uraian.length > 0 && (
                                                <>
                                                    <h4 className="h6 fw-bold text-dark mb-2">Uraian Tugas</h4>
                                                    <ol className="bpd-numbered-list mb-3">
                                                        {activeUnit.uraian.map((item, idx) => (
                                                            <li key={idx}>{item}</li>
                                                        ))}
                                                    </ol>
                                                </>
                                            )}

                                            {activeUnit.fungsi && activeUnit.fungsi.length > 0 && (
                                                <>
                                                    <h4 className="h6 fw-bold text-dark mb-2">Fungsi / Sub Unit</h4>
                                                    <ul className="bpd-samsat-checklist mb-3">
                                                        {activeUnit.fungsi.map((item, idx) => (
                                                            <li key={idx}>
                                                                <i className="bi bi-check-circle-fill" aria-hidden="true" />
                                                                <span>{item}</span>
                                                            </li>
                                                        ))}
                                                    </ul>
                                                </>
                                            )}

                                            {activeUnit.route && (
                                                <div className="mt-auto pt-3 border-top">
                                                    <Link
                                                        href={new URL(activeUnit.route, 'http://localhost').pathname}
                                                        className="btn btn-bpd-indigo btn-sm"
                                                    >
                                                        {activeUnit.route_label || 'Lihat Detail'} <i className="bi bi-arrow-right ms-1" aria-hidden="true" />
                                                    </Link>
                                                </div>
                                            )}
                                        </div>
                                    )}
                                </div>
                            </div>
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
