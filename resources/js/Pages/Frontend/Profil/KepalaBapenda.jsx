import React from 'react';
import FrontendLayout from '@/Layouts/FrontendLayout';
import ProfilSidebar from '@/Components/ProfilSidebar';

export default function KepalaBapenda({ leader }) {
    return (
        <FrontendLayout title="Kepala Bapenda">
            <div className="container bpd-subpage-container">
                <div className="row g-4">
                    <ProfilSidebar />

                    <div className="col-lg-9">
                        <section className="bpd-uppd-panel p-4 p-md-5">
                            <div className="row g-4 align-items-start">
                                <div className="col-md-4 text-center">
                                    {leader.photo && (
                                        <img
                                            src={leader.photo}
                                            alt={leader.name}
                                            className="img-fluid rounded-3 border bpd-leader-photo"
                                        />
                                    )}
                                </div>
                                <div className="col-md-8">
                                    <span className="bpd-samsat-callout-badge mb-2">
                                        <i className="bi bi-person-badge" aria-hidden="true" /> {leader.position || 'Kepala Bapenda'}
                                    </span>
                                    <h1 className="h3 fw-bold text-dark mb-2">{leader.name}</h1>
                                    {leader.nip && <p className="small text-muted mb-3">NIP: {leader.nip}</p>}
                                    {leader.rank && (
                                        <div className="small mb-3">
                                            <strong>Pangkat / Golongan:</strong> {leader.rank}
                                        </div>
                                    )}
                                    {leader.bio && <p className="bpd-samsat-prose mb-3">{leader.bio}</p>}

                                    {leader.education && leader.education.length > 0 && (
                                        <div className="mb-3">
                                            <h2 className="h6 fw-bold text-dark mb-2">Riwayat Pendidikan</h2>
                                            <ul className="bpd-samsat-checklist mb-0">
                                                {leader.education.map((edu, idx) => (
                                                    <li key={idx}>
                                                        <i className="bi bi-mortarboard-fill" aria-hidden="true" />
                                                        <span>{typeof edu === 'string' ? edu : `${edu.level || ''} ${edu.institution || edu.title || ''}`.trim()}</span>
                                                    </li>
                                                ))}
                                            </ul>
                                        </div>
                                    )}

                                    {leader.career && leader.career.length > 0 && (
                                        <div>
                                            <h2 className="h6 fw-bold text-dark mb-2">Riwayat Jabatan</h2>
                                            <ol className="bpd-numbered-list mb-0">
                                                {leader.career.map((item, idx) => (
                                                    <li key={idx}>
                                                        {typeof item === 'string'
                                                            ? item
                                                            : `${item.period || item.year ? `${item.period || item.year} - ` : ''}${item.position || item.title || ''}`}
                                                    </li>
                                                ))}
                                            </ol>
                                        </div>
                                    )}
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </FrontendLayout>
    );
}
