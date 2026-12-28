import React from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';

export default function LayananPajakIndex({ services = [] }) {
    return (
        <FrontendLayout title="Layanan Pajak Lainnya">
            <div className="container bpd-subpage-container">
                <div className="bpd-uppd-highlight p-4 mb-4">
                    <h1 className="h3 fw-bold text-dark mb-1">Layanan Pajak Lainnya</h1>
                    <p className="small text-muted mb-0">
                        Panduan ketentuan dan alur pelayanan Pajak Alat Berat (PAB) dan Pajak Air Permukaan (PAP) Provinsi Kalimantan Selatan.
                    </p>
                </div>

                <div className="row g-4">
                    {services.map((svc) => (
                        <div key={svc.slug} className="col-md-6">
                            <Link href={`/layanan-pajak/${svc.slug}`} className="bpd-pajak-card d-block h-100 text-decoration-none text-reset">
                                <img src={svc.cover} alt={svc.name} className="bpd-pajak-thumb" loading="lazy" />
                                <div className="p-4">
                                    <span className="bpd-samsat-callout-badge mb-2">
                                        <i className={svc.icon} aria-hidden="true" /> {svc.tarif_highlight}
                                    </span>
                                    <h2 className="h5 fw-bold text-dark mb-2">{svc.name}</h2>
                                    <p className="small text-muted mb-3">{svc.menu_desc}</p>
                                    <span className="fw-semibold small bpd-text-accent">
                                        Lihat Ketentuan &amp; Alur <i className="bi bi-arrow-right-short" aria-hidden="true" />
                                    </span>
                                </div>
                            </Link>
                        </div>
                    ))}
                </div>
            </div>
        </FrontendLayout>
    );
}
