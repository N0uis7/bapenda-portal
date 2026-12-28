import React, { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';

export default function SearchIndex({ query = '', suggestions = [], groups = {}, totalResults = 0 }) {
    const [keyword, setKeyword] = useState(query);
    const [activeTab, setActiveTab] = useState('semua');

    const beritaItems = groups.berita || [];
    const pajakLayananItems = groups.pajak_layanan || [];
    const uppdItems = groups.uppd || [];
    const dataPpidItems = groups.data_ppid || [];

    const handleSubmit = (event) => {
        event.preventDefault();
        router.get('/pencarian', { q: keyword.trim() });
    };

    const renderCards = (items) => (
        <div className="row g-3">
            {items.map((item, idx) => (
                <div key={idx} className="col-md-6">
                    <Link href={item.url} className="bpd-search-card d-block p-3 h-100 text-decoration-none text-reset">
                        <div className="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <span className={`badge ${item.badge_class}`}>{item.badge}</span>
                            {item.meta && <small className="text-muted text-truncate">{item.meta}</small>}
                        </div>
                        <h3 className="h6 fw-bold text-dark mb-1">{item.title}</h3>
                        {item.snippet && <p className="small text-muted mb-0">{item.snippet}</p>}
                    </Link>
                </div>
            ))}
        </div>
    );

    const tabs = [
        { key: 'semua', label: `Semua (${totalResults})` },
        { key: 'berita', label: `Berita & Video (${beritaItems.length})` },
        { key: 'pajak', label: `Pajak & Layanan (${pajakLayananItems.length})` },
        { key: 'uppd', label: `UPPD / Samsat (${uppdItems.length})` },
        { key: 'data', label: `Data & PPID (${dataPpidItems.length})` },
    ];

    return (
        <FrontendLayout title={query ? `Pencarian: ${query}` : 'Pencarian Portal'}>
            <div className="container bpd-subpage-container py-4">
                <nav aria-label="Breadcrumb" className="mb-3">
                    <ol className="breadcrumb small mb-0">
                        <li className="breadcrumb-item">
                            <Link href="/">Beranda</Link>
                        </li>
                        <li className="breadcrumb-item active" aria-current="page">
                            Pencarian
                        </li>
                    </ol>
                </nav>

                <div className="card border rounded-3 p-3 p-md-4 mb-4">
                    <form onSubmit={handleSubmit} role="search" aria-label="Pencarian ulang portal Bapenda">
                        <div className="d-flex flex-column flex-sm-row gap-2">
                            <label htmlFor="searchPageInput" className="visually-hidden">
                                Kata kunci pencarian
                            </label>
                            <input
                                id="searchPageInput"
                                type="search"
                                value={keyword}
                                onChange={(e) => setKeyword(e.target.value)}
                                maxLength={100}
                                className="form-control bg-light"
                                placeholder="Cari berita, PKB, BBNKB, Samsat Keliling, UPPD, atau dokumen PPID..."
                            />
                            <div className="d-flex gap-2 flex-shrink-0">
                                <button className="btn btn-bpd-primary px-4 flex-grow-1" type="submit">
                                    <i className="bi bi-search me-1" aria-hidden="true" /> Cari
                                </button>
                                {query && (
                                    <Link href="/pencarian" className="btn btn-outline-secondary">
                                        Reset
                                    </Link>
                                )}
                            </div>
                        </div>
                    </form>

                    {query && (
                        <div className="mt-3 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <p className="mb-0 small text-muted">
                                Ditemukan <strong className="text-dark">{totalResults}</strong> hasil untuk kata kunci{' '}
                                <strong className="text-dark">&ldquo;{query}&rdquo;</strong>
                            </p>
                        </div>
                    )}
                </div>

                {!query ? (
                    <div className="card border rounded-3 p-4 p-md-5 text-center">
                        <div className="mx-auto mb-3 text-primary" style={{ fontSize: '2.25rem' }}>
                            <i className="bi bi-search" aria-hidden="true" />
                        </div>
                        <h1 className="h5 fw-bold mb-2">Cari Informasi di Portal Bapenda Kalsel</h1>
                        <p className="text-muted small mb-4">
                            Masukkan kata kunci pada kolom pencarian di atas atau pilih topik populer berikut:
                        </p>
                        <div className="d-flex flex-wrap justify-content-center gap-2">
                            {suggestions.map((item) => (
                                <Link
                                    key={item}
                                    href={`/pencarian?q=${encodeURIComponent(item)}`}
                                    className="btn btn-outline-primary btn-sm rounded-pill px-3"
                                >
                                    <i className="bi bi-search me-1" aria-hidden="true" />
                                    {item}
                                </Link>
                            ))}
                        </div>
                    </div>
                ) : totalResults === 0 ? (
                    <div className="card border rounded-3 p-4 p-md-5 text-center">
                        <div className="mx-auto mb-3 text-muted" style={{ fontSize: '2.25rem' }}>
                            <i className="bi bi-folder-x" aria-hidden="true" />
                        </div>
                        <h1 className="h5 fw-bold mb-2">Hasil Tidak Ditemukan</h1>
                        <p className="text-muted small mb-4">
                            Tidak ada konten yang cocok dengan kata kunci <strong>&ldquo;{query}&rdquo;</strong>. Coba gunakan kata kunci yang lebih singkat atau pilih saran berikut:
                        </p>
                        <div className="d-flex flex-wrap justify-content-center gap-2">
                            {suggestions.map((item) => (
                                <Link
                                    key={item}
                                    href={`/pencarian?q=${encodeURIComponent(item)}`}
                                    className="btn btn-outline-primary btn-sm rounded-pill px-3"
                                >
                                    {item}
                                </Link>
                            ))}
                        </div>
                    </div>
                ) : (
                    <>
                        <ul className="nav nav-pills bpd-pill-tabs gap-2 mb-4" role="tablist">
                            {tabs.map((tab) => (
                                <li key={tab.key} className="nav-item" role="presentation">
                                    <button
                                        type="button"
                                        role="tab"
                                        aria-selected={activeTab === tab.key}
                                        className={`nav-link fw-semibold${activeTab === tab.key ? ' active' : ''}`}
                                        onClick={() => setActiveTab(tab.key)}
                                    >
                                        {tab.label}
                                    </button>
                                </li>
                            ))}
                        </ul>

                        {activeTab === 'semua' && (
                            <>
                                {[
                                    { title: 'Pajak & Layanan Samsat', items: pajakLayananItems },
                                    { title: 'UPPD / Samsat', items: uppdItems },
                                    { title: 'Berita & Video', items: beritaItems },
                                    { title: 'Data & PPID', items: dataPpidItems },
                                ].map(
                                    (group) =>
                                        group.items.length > 0 && (
                                            <section key={group.title} className="mb-4">
                                                <h2 className="h6 fw-bold text-uppercase text-muted mb-3">{group.title}</h2>
                                                {renderCards(group.items)}
                                            </section>
                                        )
                                )}
                            </>
                        )}

                        {activeTab === 'berita' &&
                            (beritaItems.length > 0 ? renderCards(beritaItems) : (
                                <div className="card border rounded-3 p-4 text-center text-muted small">
                                    Tidak ada hasil pada kategori Berita &amp; Video untuk kata kunci &ldquo;{query}&rdquo;.
                                </div>
                            ))}

                        {activeTab === 'pajak' &&
                            (pajakLayananItems.length > 0 ? renderCards(pajakLayananItems) : (
                                <div className="card border rounded-3 p-4 text-center text-muted small">
                                    Tidak ada hasil pada kategori Pajak &amp; Layanan untuk kata kunci &ldquo;{query}&rdquo;.
                                </div>
                            ))}

                        {activeTab === 'uppd' &&
                            (uppdItems.length > 0 ? renderCards(uppdItems) : (
                                <div className="card border rounded-3 p-4 text-center text-muted small">
                                    Tidak ada hasil pada kategori UPPD / Samsat untuk kata kunci &ldquo;{query}&rdquo;.
                                </div>
                            ))}

                        {activeTab === 'data' &&
                            (dataPpidItems.length > 0 ? renderCards(dataPpidItems) : (
                                <div className="card border rounded-3 p-4 text-center text-muted small">
                                    Tidak ada hasil pada kategori Data &amp; PPID untuk kata kunci &ldquo;{query}&rdquo;.
                                </div>
                            ))}
                    </>
                )}
            </div>
        </FrontendLayout>
    );
}
