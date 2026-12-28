import React from 'react';
import FrontendLayout from '@/Layouts/FrontendLayout';
import ProfilSidebar from '@/Components/ProfilSidebar';

export default function ProfilUnit({ unit }) {
    const head = unit?.head || {};
    const subUnits = unit?.sub_units || [];

    return (
        <FrontendLayout title={unit?.breadcrumb || unit?.page_title || 'Profil Unit'}>
            <div className="container bpd-subpage-container">
                <div className="row g-4">
                    <ProfilSidebar />

                    <div className="col-lg-9">
                        {/* Kartu Header Unit & Pimpinan */}
                        <section className="card border rounded-3 p-4 mb-4">
                            <div className="mb-4 pb-3 border-bottom">
                                <span className="bpd-samsat-callout-badge mb-2">
                                    <i className="bi bi-building" aria-hidden="true" /> {unit?.breadcrumb || 'Unit Kerja'}
                                </span>
                                <h1 className="h3 fw-bold text-dark mb-1">{unit?.page_title || unit?.breadcrumb}</h1>
                                {unit?.subtitle && (
                                    <p className="bpd-samsat-prose text-muted mb-0">{unit.subtitle}</p>
                                )}
                            </div>

                            <div className="row g-4 align-items-center mb-4 pb-3 border-bottom">
                                {head.photo && (
                                    <div className="col-sm-4 col-md-3 text-center">
                                        <img
                                            src={head.photo}
                                            alt={head.name || unit?.page_title}
                                            className="bpd-unit-photo rounded-3 border"
                                            width="220"
                                            height="260"
                                        />
                                    </div>
                                )}
                                <div className={head.photo ? 'col-sm-8 col-md-9' : 'col-12'}>
                                    <h2 className="h4 fw-bold text-dark mb-1">{head.name}</h2>
                                    <p className="text-muted fw-semibold mb-3">{head.role}</p>
                                    {head.tugas_pokok && (
                                        <div className="bpd-tupoksi-lead p-3 rounded-2">
                                            <div
                                                className="small fw-bold text-uppercase mb-1"
                                                style={{ color: 'var(--bpd-indigo)', letterSpacing: '0.04em' }}
                                            >
                                                Tugas Pokok
                                            </div>
                                            <p className="small text-dark mb-0">{head.tugas_pokok}</p>
                                        </div>
                                    )}
                                </div>
                            </div>

                            <div className="row g-4">
                                {head.uraian_tugas?.length > 0 && (
                                    <div className={head.fungsi?.length > 0 ? 'col-md-7' : 'col-12'}>
                                        <div className="bpd-bento-card h-100">
                                            <div className="bpd-bento-accent indigo" />
                                            <h3 className="h6 fw-bold mb-3">Uraian Tugas</h3>
                                            <ol className="bpd-numbered-list mb-0">
                                                {head.uraian_tugas.map((item, idx) => (
                                                    <li key={idx}>{item}</li>
                                                ))}
                                            </ol>
                                        </div>
                                    </div>
                                )}
                                {head.fungsi?.length > 0 && (
                                    <div className={head.uraian_tugas?.length > 0 ? 'col-md-5' : 'col-12'}>
                                        <div className="bpd-bento-card h-100">
                                            <div className="bpd-bento-accent orange" />
                                            <h3 className="h6 fw-bold mb-3">Fungsi</h3>
                                            <ol className="bpd-numbered-list mb-0">
                                                {head.fungsi.map((item, idx) => (
                                                    <li key={idx}>{item}</li>
                                                ))}
                                            </ol>
                                        </div>
                                    </div>
                                )}
                            </div>
                        </section>

                        {/* Sub Bagian / Sub Bidang */}
                        {subUnits.length > 0 && (
                            <>
                                <h2 className="h5 fw-bold text-dark mb-3">Sub Bagian / Sub Bidang</h2>
                                <div className="d-flex flex-column gap-4">
                                    {subUnits.map((sub, idx) => (
                                        <section key={idx} className="card border rounded-3 p-4">
                                            <div className="row g-4 align-items-start">
                                                {sub.photo && (
                                                    <div className="col-sm-4 col-md-3 text-center">
                                                        <img
                                                            src={sub.photo}
                                                            alt={sub.name}
                                                            className="bpd-unit-photo rounded-3 border"
                                                            width="200"
                                                            height="240"
                                                            loading="lazy"
                                                        />
                                                    </div>
                                                )}
                                                <div className={sub.photo ? 'col-sm-8 col-md-9' : 'col-12'}>
                                                    <span className="badge bpd-cat-badge mb-2">
                                                        Unit {String(idx + 1).padStart(2, '0')}
                                                    </span>
                                                    <h3 className="h5 fw-bold text-dark mb-1">{sub.name}</h3>
                                                    <p className="small text-muted fw-semibold mb-3">{sub.role}</p>

                                                    {sub.tugas_pokok && (
                                                        <p className="small text-dark mb-3">
                                                            <strong>Tugas Pokok:</strong> {sub.tugas_pokok}
                                                        </p>
                                                    )}

                                                    {sub.uraian_tugas?.length > 0 && (
                                                        <>
                                                            <h4 className="h6 fw-bold mb-2">Uraian Tugas</h4>
                                                            <ol className="bpd-numbered-list mb-0">
                                                                {sub.uraian_tugas.map((task, tIdx) => (
                                                                    <li key={tIdx}>{task}</li>
                                                                ))}
                                                            </ol>
                                                        </>
                                                    )}
                                                </div>
                                            </div>
                                        </section>
                                    ))}
                                </div>
                            </>
                        )}
                    </div>
                </div>
            </div>
        </FrontendLayout>
    );
}
