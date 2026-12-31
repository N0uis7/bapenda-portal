import React, { useState } from 'react';
import FrontendLayout from '@/Layouts/FrontendLayout';
import ProfilSidebar from '@/Components/ProfilSidebar';

const TABS = [
    { id: 'tugas', label: 'Tugas' },
    { id: 'uraian', label: 'Uraian Tugas' },
    { id: 'fungsi', label: 'Fungsi' },
];

export default function KepalaBapenda({ leader = {} }) {
    const [activeTab, setActiveTab] = useState('tugas');
    const tugasPokok = leader.tugas_pokok || '';
    const uraianTugas = Array.isArray(leader.uraian_tugas) ? leader.uraian_tugas : [];
    const fungsi = Array.isArray(leader.fungsi) ? leader.fungsi : [];

    return (
        <FrontendLayout title="Kepala Bapenda">
            <div className="container bpd-subpage-container">
                <div className="row g-4">
                    <ProfilSidebar />

                    <div className="col-lg-9">
                        <section className="bpd-uppd-panel p-4 p-md-5 mb-4">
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
                                    {leader.bio && (
                                        <p
                                            className="mb-0"
                                            style={{ color: '#1e293b', lineHeight: 1.7, fontSize: '0.975rem', fontWeight: 400 }}
                                        >
                                            {leader.bio}
                                        </p>
                                    )}
                                </div>
                            </div>
                        </section>

                        <section className="bpd-uppd-panel p-4 p-md-5">
                            <h2 className="h5 fw-bold text-dark mb-3">Tugas, Uraian Tugas dan Fungsi</h2>

                            <div className="bpd-leader-tabs" role="tablist" aria-label="Tugas, Uraian Tugas dan Fungsi Kepala Bapenda">
                                {TABS.map((tab) => (
                                    <button
                                        key={tab.id}
                                        id={`tab-${tab.id}`}
                                        type="button"
                                        role="tab"
                                        aria-selected={activeTab === tab.id}
                                        aria-controls={`panel-${tab.id}`}
                                        className={`bpd-leader-tab${activeTab === tab.id ? ' active' : ''}`}
                                        onClick={() => setActiveTab(tab.id)}
                                    >
                                        {tab.label}
                                    </button>
                                ))}
                            </div>

                            <div className="pt-3">
                                {activeTab === 'tugas' && (
                                    <div id="panel-tugas" role="tabpanel" aria-labelledby="tab-tugas">
                                        <p className="bpd-samsat-prose mb-0">{tugasPokok}</p>
                                    </div>
                                )}

                                {activeTab === 'uraian' && (
                                    <div id="panel-uraian" role="tabpanel" aria-labelledby="tab-uraian">
                                        <ol className="bpd-numbered-list mb-0">
                                            {uraianTugas.map((item, idx) => (
                                                <li key={idx}>{item}</li>
                                            ))}
                                        </ol>
                                    </div>
                                )}

                                {activeTab === 'fungsi' && (
                                    <div id="panel-fungsi" role="tabpanel" aria-labelledby="tab-fungsi">
                                        <ol className="bpd-numbered-list mb-0">
                                            {fungsi.map((item, idx) => (
                                                <li key={idx}>{item}</li>
                                            ))}
                                        </ol>
                                    </div>
                                )}
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </FrontendLayout>
    );
}
