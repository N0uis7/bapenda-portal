import React, { useState } from 'react';
import { Link, WhenVisible, router } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';
import LightboxModal from '@/Components/LightboxModal';

function formatCategoryLabel(raw) {
    const cat = String(raw || '').toLowerCase();
    if (cat === 'infografis' || cat === 'publikasi') return 'PUBLIKASI';
    if (cat === 'kegiatan') return 'KEGIATAN';
    if (cat === 'ucapan') return 'UCAPAN';
    return cat.toUpperCase();
}

export default function GalleryIndex({ galleryItems = [], galleryMeta = {}, filters = {} }) {
    const [keyword, setKeyword] = useState(filters.q || '');
    const [lightbox, setLightbox] = useState(null);
    const activeCategory = filters.category || 'all';

    const applyFilter = (nextQ, nextCategory) => {
        const params = {};
        if (nextQ) params.q = nextQ;
        if (nextCategory && nextCategory !== 'all') params.category = nextCategory;
        router.get('/galeri', params, { preserveScroll: true });
    };

    const handleSearch = (event) => {
        event.preventDefault();
        applyFilter(keyword.trim(), activeCategory);
    };

    return (
        <FrontendLayout title="Galeri Kegiatan & Publikasi">
            <div className="container bpd-subpage-container">
                <div className="card border rounded-3 p-3 p-md-4 mb-4">
                    <form onSubmit={handleSearch} className="d-flex flex-column flex-sm-row gap-2 mb-3">
                        <label htmlFor="galleryPageSearch" className="visually-hidden">
                            Cari foto atau publikasi galeri
                        </label>
                        <input
                            id="galleryPageSearch"
                            type="search"
                            value={keyword}
                            onChange={(e) => setKeyword(e.target.value)}
                            className="form-control bg-light"
                            placeholder="Cari galeri kegiatan, ucapan, atau infografis..."
                        />
                        <div className="d-flex gap-2 flex-shrink-0">
                            <button type="submit" className="btn btn-bpd-primary px-4">
                                <i className="bi bi-search me-1" aria-hidden="true" /> Cari
                            </button>
                            {(filters.q || activeCategory !== 'all') && (
                                <Link href="/galeri" className="btn btn-outline-secondary">
                                    Reset
                                </Link>
                            )}
                        </div>
                    </form>

                    <div className="d-flex flex-wrap gap-2" role="group" aria-label="Filter kategori galeri">
                        {[
                            { key: 'all', label: 'Semua' },
                            { key: 'kegiatan', label: 'Kegiatan' },
                            { key: 'ucapan', label: 'Ucapan' },
                            { key: 'publikasi', label: 'Publikasi' },
                        ].map((pill) => (
                            <button
                                key={pill.key}
                                type="button"
                                className={`btn bpd-gallery-filter-pill${activeCategory === pill.key ? ' active' : ''}`}
                                aria-pressed={activeCategory === pill.key}
                                onClick={() => applyFilter(keyword.trim(), pill.key)}
                            >
                                {pill.label}
                            </button>
                        ))}
                    </div>
                </div>

                {galleryItems.length === 0 ? (
                    <div className="alert alert-info rounded-3 p-4 text-center">
                        Tidak ada dokumentasi galeri yang sesuai dengan pencarian tersebut.
                    </div>
                ) : (
                    <>
                        <div className="row g-3">
                            {galleryItems.map((item) => {
                                const displayCat = formatCategoryLabel(item.category);
                                return (
                                    <div key={item.id} className="col-6 col-md-4 col-lg-3">
                                        <button
                                            type="button"
                                            className="bpd-gallery-card w-100"
                                            aria-label={`Lihat foto ${displayCat}: ${item.title}`}
                                            onClick={() =>
                                                setLightbox({
                                                    src: item.image_url,
                                                    title: item.title,
                                                    description: item.description,
                                                    category: displayCat,
                                                    date: item.event_date_label,
                                                })
                                            }
                                        >
                                            <img src={item.image_url} alt={item.title} loading="lazy" />
                                            <span className="bpd-gallery-overlay">
                                                <span className="bpd-gallery-overlay-cat">{displayCat}</span>
                                                <span className="bpd-gallery-overlay-title">
                                                    {item.title.length > 68 ? `${item.title.slice(0, 68)}...` : item.title}
                                                </span>
                                                <span className="bpd-gallery-overlay-date">
                                                    <i className="bi bi-calendar3 me-1" aria-hidden="true" />
                                                    {item.event_date_label}
                                                </span>
                                            </span>
                                        </button>
                                    </div>
                                );
                            })}
                        </div>

                        {galleryMeta.next_page && (
                            <WhenVisible
                                always
                                params={{
                                    data: {
                                        q: filters.q || undefined,
                                        category: activeCategory !== 'all' ? activeCategory : undefined,
                                        page: galleryMeta.next_page,
                                    },
                                    only: ['galleryItems', 'galleryMeta'],
                                }}
                                buffer={200}
                                fallback={
                                    <div className="text-center py-4 text-muted small">
                                        <span className="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" />
                                        Memuat galeri lainnya...
                                    </div>
                                }
                            >
                                <div className="text-center py-3 text-muted small">
                                    Gulir untuk memuat foto berikutnya...
                                </div>
                            </WhenVisible>
                        )}
                    </>
                )}
            </div>

            <LightboxModal
                show={Boolean(lightbox)}
                src={lightbox?.src}
                title={lightbox?.title}
                description={lightbox?.description}
                category={lightbox?.category}
                date={lightbox?.date}
                onClose={() => setLightbox(null)}
            />
        </FrontendLayout>
    );
}
