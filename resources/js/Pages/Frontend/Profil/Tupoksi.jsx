import React from 'react';
import FrontendLayout from '@/Layouts/FrontendLayout';
import ProfilSidebar from '@/Components/ProfilSidebar';

export default function Tupoksi({ tugasPokok, uraianTugas = [], fungsi = [] }) {
    return (
        <FrontendLayout title="Tupoksi Bapenda">
            <div className="container bpd-subpage-container">
                <div className="row g-4">
                    <ProfilSidebar />

                    <div className="col-lg-9">
                        <section className="bpd-uppd-highlight p-4 mb-4">
                            <span className="bpd-samsat-callout-badge mb-2">
                                <i className="bi bi-list-check" aria-hidden="true" /> Tugas Pokok &amp; Fungsi
                            </span>
                            <h1 className="h3 fw-bold text-dark mb-2">Tupoksi Bapenda Provinsi Kalimantan Selatan</h1>
                            <p className="bpd-samsat-prose mb-0">{tugasPokok}</p>
                        </section>

                        <section className="bpd-uppd-panel p-4 mb-4">
                            <h2 className="h5 fw-bold text-dark mb-3">Tugas Pokok &amp; Uraian Tugas</h2>
                            <ol className="bpd-numbered-list mb-0">
                                {uraianTugas.map((item, idx) => (
                                    <li key={idx}>{item}</li>
                                ))}
                            </ol>
                        </section>

                        <section className="bpd-uppd-panel p-4">
                            <h2 className="h5 fw-bold text-dark mb-3">Fungsi Bapenda</h2>
                            <ul className="bpd-samsat-checklist mb-0">
                                {fungsi.map((item, idx) => (
                                    <li key={idx}>
                                        <i className="bi bi-check-circle-fill" aria-hidden="true" />
                                        <span>{item}</span>
                                    </li>
                                ))}
                            </ul>
                        </section>
                    </div>
                </div>
            </div>
        </FrontendLayout>
    );
}
