import React from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';

const ROUTE_TO_PATH = {
    'pajak.pkb': '/pajak/pkb',
    'pajak.pbbkb': '/pajak/pbbkb',
    'pajak.bbnkb': '/pajak/bbnkb',
    'pajak.alat_berat': '/pajak/alat-berat',
    'pajak.air_permukaan': '/pajak/air-permukaan',
    'pajak.rokok': '/pajak/rokok',
    'pajak.opsen_mblb': '/pajak/opsen-mblb',
};

export default function PajakIndex({ taxes = [] }) {
    return (
        <FrontendLayout title="Pajak Daerah">
            <div className="container bpd-subpage-container">
                <div className="bpd-uppd-highlight p-4 mb-4">
                    <h1 className="h3 fw-bold text-dark mb-1">Pajak Daerah Provinsi Kalimantan Selatan</h1>
                    <p className="small text-muted mb-0">
                        Ikhtisar lengkap 7 jenis pajak daerah yang dikelola berdasarkan UU HKPD dan Perda Provinsi Kalimantan Selatan.
                    </p>
                </div>

                <div className="row g-4">
                    {taxes.map((tax) => (
                        <div key={tax.slug} className="col-md-6 col-lg-4">
                            <Link
                                href={ROUTE_TO_PATH[tax.route_name] || `/pajak/${tax.slug}`}
                                className="bpd-pajak-card d-flex flex-column h-100 text-decoration-none text-reset"
                            >
                                {tax.image && <img src={tax.image} alt={tax.name} className="bpd-pajak-thumb" loading="lazy" />}
                                <div className="p-3 p-md-4 d-flex flex-column flex-grow-1">
                                    <span className="bpd-samsat-callout-badge mb-2 align-self-start">
                                        <i className={tax.icon} aria-hidden="true" /> {tax.short_name}
                                    </span>
                                    <h2 className="h6 fw-bold text-dark mb-2">{tax.name}</h2>
                                    <p className="small text-muted flex-grow-1 mb-3">{tax.ringkasan}</p>
                                    <span className="fw-semibold small bpd-text-accent">
                                        Baca Ketentuan <i className="bi bi-arrow-right-short" aria-hidden="true" />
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
