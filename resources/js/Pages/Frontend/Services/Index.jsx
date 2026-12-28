import React, { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';

export default function ServicesIndex({ samsatServices = [], search = '' }) {
    const [keyword, setKeyword] = useState(search);
    const [modalData, setModalData] = useState(null);

    const handleSearch = (event) => {
        event.preventDefault();
        router.get('/direktori-layanan', keyword.trim() ? { q: keyword.trim() } : {}, { preserveScroll: true });
    };

    return (
        <FrontendLayout title="Direktori Layanan Samsat">
            <div className="container bpd-subpage-container">
                <form onSubmit={handleSearch} className="card border rounded-3 p-3 p-md-4 mb-4">
                    <div className="d-flex flex-column flex-sm-row gap-2">
                        <label htmlFor="serviceSearchInput" className="visually-hidden">
                            Cari layanan Samsat
                        </label>
                        <input
                            id="serviceSearchInput"
                            type="text"
                            value={keyword}
                            onChange={(e) => setKeyword(e.target.value)}
                            className="form-control bg-light"
                            placeholder="Cari nama layanan (misal: Samsat Keliling, E-Samsat, Galuh, Kedai Samsat)..."
                        />
                        <div className="d-flex gap-2 flex-shrink-0">
                            <button className="btn btn-bpd-primary px-4 flex-grow-1" type="submit">
                                <i className="bi bi-search me-1" aria-hidden="true" /> Cari
                            </button>
                            {search && (
                                <Link href="/direktori-layanan" className="btn btn-outline-secondary">
                                    Reset
                                </Link>
                            )}
                        </div>
                    </div>
                </form>

                <div className="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <h1 className="h5 fw-bold mb-0">Layanan Samsat ({samsatServices.length})</h1>
                    <Link href="/uppd" className="btn btn-outline-dark btn-sm px-3 align-self-start align-self-md-auto">
                        <i className="bi bi-geo-alt me-1" aria-hidden="true" /> Lihat Lokasi UPPD Samsat
                    </Link>
                </div>

                {samsatServices.length === 0 ? (
                    <div className="alert alert-info rounded-3 p-4 text-center">
                        <i className="bi bi-info-circle fs-3 d-block mb-2" aria-hidden="true" />
                        Layanan Samsat tidak ditemukan untuk kata kunci <strong>{search}</strong>.
                    </div>
                ) : (
                    <div className="row g-3 g-lg-4">
                        {samsatServices.map((service) => (
                            <div key={service.id} className="col-md-6 col-lg-4">
                                <div className="bpd-service-card d-flex flex-column">
                                    <div className="d-flex align-items-center gap-3 mb-2">
                                        <div className="bpd-service-icon mb-0 flex-shrink-0" aria-hidden="true">
                                            <i className={service.icon} />
                                        </div>
                                        <h2 className="h6 mb-0">{service.name}</h2>
                                    </div>
                                    <p className="flex-grow-1">{service.short_description}</p>
                                    {service.detail_url ? (
                                        <div className="mt-3 pt-2 border-top">
                                            {service.is_external_detail_url ? (
                                                <a
                                                    href={service.detail_url}
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    className="text-decoration-none fw-semibold small bpd-text-accent d-inline-flex align-items-center"
                                                >
                                                    Lihat Detail Layanan <i className="bi bi-arrow-right-short" aria-hidden="true" />
                                                </a>
                                            ) : (
                                                <Link
                                                    href={service.detail_url}
                                                    className="text-decoration-none fw-semibold small bpd-text-accent d-inline-flex align-items-center"
                                                >
                                                    Lihat Detail Layanan <i className="bi bi-arrow-right-short" aria-hidden="true" />
                                                </Link>
                                            )}
                                        </div>
                                    ) : service.detail_content ? (
                                        <div className="mt-3 pt-2 border-top">
                                            <button
                                                type="button"
                                                className="btn btn-link p-0 text-decoration-none fw-semibold small bpd-text-accent"
                                                onClick={() => setModalData({ title: service.name, desc: service.detail_content })}
                                            >
                                                Lihat Detail Layanan <i className="bi bi-arrow-right-short" aria-hidden="true" />
                                            </button>
                                        </div>
                                    ) : null}
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>

            {modalData && (
                <>
                    <div className="modal fade show d-block" tabIndex="-1" role="dialog" aria-modal="true" onClick={() => setModalData(null)}>
                        <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                            <div className="modal-content rounded-3 border shadow">
                                <div className="modal-header border-0 pb-0">
                                    <h5 className="modal-title fw-bold">{modalData.title}</h5>
                                    <button type="button" className="btn-close" aria-label="Tutup" onClick={() => setModalData(null)} />
                                </div>
                                <div className="modal-body pt-2">
                                    <p className="text-muted mb-0">{modalData.desc}</p>
                                </div>
                                <div className="modal-footer border-0">
                                    <Link href="/uppd" className="btn btn-bpd-indigo btn-sm">
                                        Lihat Lokasi UPPD
                                    </Link>
                                    <button type="button" className="btn btn-light btn-sm" onClick={() => setModalData(null)}>
                                        Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div className="modal-backdrop fade show" onClick={() => setModalData(null)} />
                </>
            )}
        </FrontendLayout>
    );
}
