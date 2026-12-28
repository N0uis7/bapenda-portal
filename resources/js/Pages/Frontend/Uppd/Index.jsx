import React, { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';

export default function UppdIndex({ uppds = [], regencies = [], filters = {} }) {
    const [keyword, setKeyword] = useState(filters.q || '');
    const [regency, setRegency] = useState(filters.regency || '');
    const [mapModal, setMapModal] = useState(null);

    const handleSubmit = (event) => {
        event.preventDefault();
        const params = {};
        if (keyword.trim()) params.q = keyword.trim();
        if (regency) params.regency = regency;
        router.get('/uppd', params, { preserveScroll: true });
    };

    return (
        <FrontendLayout title="Direktori UPPD / Samsat">
            <div className="container bpd-subpage-container">
                <form onSubmit={handleSubmit} className="bpd-uppd-panel p-4 mb-4">
                    <div className="row g-3 align-items-end">
                        <div className="col-md-5">
                            <label htmlFor="uppdSearchInput" className="form-label small fw-semibold">
                                Cari Nama UPPD / Alamat / Layanan
                            </label>
                            <input
                                id="uppdSearchInput"
                                type="text"
                                value={keyword}
                                onChange={(e) => setKeyword(e.target.value)}
                                className="form-control"
                                placeholder="Misal: Banjarbaru, Samsat Keliling, Galuh..."
                            />
                        </div>
                        <div className="col-md-4">
                            <label htmlFor="uppdRegencySelect" className="form-label small fw-semibold">
                                Filter Kabupaten / Kota
                            </label>
                            <select
                                id="uppdRegencySelect"
                                value={regency}
                                onChange={(e) => setRegency(e.target.value)}
                                className="form-select"
                            >
                                <option value="">Semua Kabupaten/Kota</option>
                                {regencies.map((reg) => (
                                    <option key={reg} value={reg}>
                                        {reg}
                                    </option>
                                ))}
                            </select>
                        </div>
                        <div className="col-md-3 d-flex gap-2">
                            <button type="submit" className="btn btn-bpd-primary flex-grow-1">
                                <i className="bi bi-funnel me-1" aria-hidden="true" /> Filter
                            </button>
                            <Link href="/uppd" className="btn btn-outline-secondary">
                                Reset
                            </Link>
                        </div>
                    </div>
                </form>

                {uppds.length === 0 ? (
                    <div className="alert alert-info rounded-3 p-4 text-center">
                        Data UPPD tidak ditemukan untuk kriteria pencarian tersebut.
                    </div>
                ) : (
                    <div className="row g-4">
                        {uppds.map((uppd) => (
                            <div key={uppd.id} className="col-md-6">
                                <div className="bpd-uppd-card d-flex flex-column">
                                    <div className="d-flex justify-content-between align-items-baseline gap-2 mb-2">
                                        <span className="bpd-uppd-dir-regency">{uppd.regency}</span>
                                        <span className="bpd-uppd-dir-code">{uppd.code}</span>
                                    </div>
                                    <h2 className="h5 fw-bold text-dark mb-2">
                                        {uppd.slug ? (
                                            <Link href={`/uppd/${uppd.slug}`} className="text-dark text-decoration-none">
                                                {uppd.name}
                                            </Link>
                                        ) : (
                                            uppd.name
                                        )}
                                    </h2>
                                    <p className="small text-muted mb-2">
                                        <i className="bi bi-geo-alt-fill text-secondary me-1" aria-hidden="true" /> {uppd.address}
                                    </p>
                                    <p className="small text-dark mb-2">
                                        <i className="bi bi-clock-fill text-secondary me-1" aria-hidden="true" />{' '}
                                        <strong>Jam Layanan:</strong> {uppd.operational_hours}
                                    </p>
                                    <div className="d-flex flex-wrap gap-3 small text-muted mb-3">
                                        {uppd.phone && (
                                            <span>
                                                <i className="bi bi-telephone-fill text-secondary me-1" aria-hidden="true" />
                                                {uppd.phone}
                                            </span>
                                        )}
                                        {uppd.email && (
                                            <span>
                                                <i className="bi bi-envelope-fill text-secondary me-1" aria-hidden="true" />
                                                {uppd.email}
                                            </span>
                                        )}
                                    </div>

                                    {uppd.services_array && uppd.services_array.length > 0 && (
                                        <div className="pt-3 border-top mb-3">
                                            <div className="small fw-semibold mb-2 text-dark">Layanan Tersedia:</div>
                                            <div className="d-flex flex-wrap gap-1">
                                                {uppd.services_array.map((svc, idx) => (
                                                    <span key={idx} className="badge bg-light text-dark border fw-normal">
                                                        {svc}
                                                    </span>
                                                ))}
                                            </div>
                                        </div>
                                    )}

                                    <div className="mt-auto pt-3 border-top">
                                        <button
                                            type="button"
                                            className="btn btn-bpd-indigo btn-sm w-100"
                                            onClick={() => setMapModal(uppd)}
                                        >
                                            <i className="bi bi-map me-1" aria-hidden="true" /> Lihat Peta
                                        </button>
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>

            {mapModal && (
                <>
                    <div className="modal fade show d-block" tabIndex="-1" role="dialog" aria-modal="true" onClick={() => setMapModal(null)}>
                        <div className="modal-dialog modal-lg modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                            <div className="modal-content rounded-3 overflow-hidden border shadow">
                                <div className="modal-header">
                                    <h5 className="modal-title fw-bold mb-0">{mapModal.name}</h5>
                                    <button type="button" className="btn-close" aria-label="Tutup peta" onClick={() => setMapModal(null)} />
                                </div>
                                <div className="modal-body p-0">
                                    <div className="p-3 bg-light border-bottom small">
                                        <div className="mb-1 text-dark">
                                            <i className="bi bi-geo-alt-fill text-secondary me-1" aria-hidden="true" />
                                            {mapModal.address}
                                        </div>
                                        <div className="text-muted">
                                            <i className="bi bi-telephone-fill text-secondary me-1" aria-hidden="true" />
                                            Telepon: <strong>{mapModal.phone || '-'}</strong>
                                        </div>
                                    </div>
                                    <iframe
                                        title={`Peta Lokasi ${mapModal.name}`}
                                        src={mapModal.google_maps_embed_url}
                                        width="100%"
                                        height="380"
                                        style={{ border: 0, display: 'block' }}
                                        loading="lazy"
                                        allowFullScreen
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div className="modal-backdrop fade show" onClick={() => setMapModal(null)} />
                </>
            )}
        </FrontendLayout>
    );
}
