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

export default function PajakShow({ tax, taxes = [] }) {
    return (
        <FrontendLayout title={tax.name}>
            <div className="container bpd-subpage-container">
                <nav className="d-lg-none mb-4" aria-label="Pilih jenis pajak daerah">
                    <div className="bpd-pajak-mobile-nav">
                        {taxes.map((item) => (
                            <Link
                                key={item.slug}
                                href={ROUTE_TO_PATH[item.route_name] || `/pajak/${item.slug}`}
                                className={`bpd-pajak-chip${item.slug === tax.slug ? ' active' : ''}`}
                            >
                                <i className={`${item.icon} me-1`} aria-hidden="true" />
                                {item.short_name}
                            </Link>
                        ))}
                    </div>
                </nav>

                <div className="row g-4">
                    <div className="col-lg-3 d-none d-lg-block">
                        <aside className="bpd-pajak-sticky bpd-uppd-panel p-3">
                            <h2 className="h6 fw-bold px-2 mb-2 text-dark">Pajak Daerah</h2>
                            <nav className="nav flex-column bpd-profil-nav gap-1">
                                <Link href="/pajak" className="nav-link">
                                    <i className="bi bi-grid me-2" aria-hidden="true" /> Ikhtisar Pajak
                                </Link>
                                {taxes.map((item) => (
                                    <Link
                                        key={item.slug}
                                        href={ROUTE_TO_PATH[item.route_name] || `/pajak/${item.slug}`}
                                        className={`nav-link${item.slug === tax.slug ? ' active' : ''}`}
                                    >
                                        <i className={`${item.icon} me-2`} aria-hidden="true" />
                                        <span>{item.short_name}</span>
                                    </Link>
                                ))}
                            </nav>
                        </aside>
                    </div>

                    <div className="col-lg-9">
                        {tax.image && (
                            <div className="bpd-uppd-panel overflow-hidden mb-4">
                                <img src={tax.image} alt={tax.name} className="w-100" style={{ maxHeight: '340px', objectFit: 'cover' }} />
                            </div>
                        )}

                        <section className="bpd-uppd-highlight p-4 mb-4">
                            <span className="bpd-samsat-callout-badge">
                                <i className={tax.icon} aria-hidden="true" /> {tax.highlight_rate}
                            </span>
                            <h1 className="h2 fw-bold text-dark mb-2">{tax.name}</h1>
                            <p className="bpd-samsat-prose mb-2">{tax.ringkasan}</p>
                            <div className="small text-muted">
                                <strong>Masa Pajak:</strong> {tax.masa_pajak}
                            </div>
                        </section>

                        <section className="bpd-uppd-panel p-4 mb-4">
                            <div className="p-3 bg-light border rounded-2 small mb-4">
                                <strong>Dasar Hukum:</strong> {tax.dasar_hukum}
                            </div>

                            <h2 className="h5 fw-bold text-dark mb-2">Objek Pajak</h2>
                            <p className="bpd-samsat-prose mb-3">{tax.objek}</p>

                            {tax.pengecualian && tax.pengecualian.length > 0 && (
                                <div className="mb-4">
                                    <h3 className="h6 fw-bold text-dark mb-2">Pengecualian</h3>
                                    <ul className="bpd-samsat-checklist">
                                        {tax.pengecualian.map((item, idx) => (
                                            <li key={idx}>
                                                <i className="bi bi-check-circle-fill" aria-hidden="true" />
                                                <span>{item}</span>
                                            </li>
                                        ))}
                                    </ul>
                                </div>
                            )}

                            <div className="row g-3 mb-4">
                                <div className="col-md-6">
                                    <div className="bpd-uppd-meta-box h-100">
                                        <div className="small fw-semibold text-muted mb-1">Subjek Pajak</div>
                                        <div className="small text-dark">{tax.subjek}</div>
                                    </div>
                                </div>
                                <div className="col-md-6">
                                    <div className="bpd-uppd-meta-box h-100">
                                        <div className="small fw-semibold text-muted mb-1">Wajib Pajak</div>
                                        <div className="small text-dark">{tax.wajib_pajak}</div>
                                    </div>
                                </div>
                            </div>

                            {tax.dasar_pengenaan && tax.dasar_pengenaan.length > 0 && (
                                <div className="mb-4">
                                    <h2 className="h5 fw-bold text-dark mb-2">Dasar Pengenaan Pajak</h2>
                                    <ol className="bpd-numbered-list mb-0">
                                        {tax.dasar_pengenaan.map((item, idx) => (
                                            <li key={idx}>{item}</li>
                                        ))}
                                    </ol>
                                </div>
                            )}

                            {tax.tarif_table && tax.tarif_table.length > 0 && (
                                <div className="mb-4">
                                    <h2 className="h5 fw-bold text-dark mb-2">Tarif &amp; Ketentuan</h2>
                                    <div className="table-responsive">
                                        <table className="table table-bordered align-middle small mb-0">
                                            <thead className="table-light">
                                                <tr>
                                                    <th>Kategori</th>
                                                    <th style={{ width: '180px' }}>Tarif</th>
                                                    <th>Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {tax.tarif_table.map((row, idx) => (
                                                    <tr key={idx}>
                                                        <td>{row.kategori}</td>
                                                        <td className="fw-bold text-dark">{row.tarif}</td>
                                                        <td className="text-muted">{row.keterangan}</td>
                                                    </tr>
                                                ))}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            )}

                            {tax.catatan && tax.catatan.length > 0 && (
                                <div className="p-3 bg-light border rounded-2 small">
                                    <strong className="d-block mb-1">Catatan:</strong>
                                    <ul className="mb-0 ps-3">
                                        {tax.catatan.map((note, idx) => (
                                            <li key={idx}>{note}</li>
                                        ))}
                                    </ul>
                                </div>
                            )}
                        </section>

                        <section className="bpd-uppd-panel p-4 bg-light d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div>
                                <h2 className="h6 fw-bold mb-1">Ingin melakukan pembayaran atau konsultasi?</h2>
                                <p className="small text-muted mb-0">Temukan alamat dan jadwal layanan unit UPPD Samsat terdekat.</p>
                            </div>
                            <Link href="/uppd" className="btn btn-bpd-primary btn-sm px-3">
                                Direktori UPPD Samsat
                            </Link>
                        </section>
                    </div>
                </div>
            </div>
        </FrontendLayout>
    );
}
