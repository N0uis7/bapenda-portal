import React, { useState } from 'react';
import { Link, WhenVisible, router } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';

export default function NewsIndex({ newsItems = [], newsMeta = {}, categories = [], filters = {} }) {
    const [keyword, setKeyword] = useState(filters.q || '');

    const applyFilter = (nextQ, nextCategory) => {
        const params = {};
        if (nextQ) params.q = nextQ;
        if (nextCategory) params.category = nextCategory;
        router.get('/berita', params, { preserveScroll: true });
    };

    const handleSearch = (event) => {
        event.preventDefault();
        applyFilter(keyword.trim(), filters.category || '');
    };

    return (
        <FrontendLayout title="Berita & Artikel">
            <div className="container bpd-subpage-container">
                <div className="card border rounded-3 p-3 p-md-4 mb-4">
                    <form onSubmit={handleSearch} className="row g-2 align-items-center">
                        <div className="col-md-6">
                            <label htmlFor="newsSearchInput" className="visually-hidden">
                                Cari berita atau artikel
                            </label>
                            <input
                                id="newsSearchInput"
                                type="search"
                                value={keyword}
                                onChange={(e) => setKeyword(e.target.value)}
                                className="form-control bg-light"
                                placeholder="Cari judul atau isi berita..."
                            />
                        </div>
                        <div className="col-md-4">
                            <select
                                className="form-select bg-light"
                                value={filters.category || ''}
                                onChange={(e) => applyFilter(keyword.trim(), e.target.value)}
                                aria-label="Filter kategori berita"
                            >
                                <option value="">Semua Kategori</option>
                                {categories.map((cat) => (
                                    <option key={cat.id} value={cat.slug}>
                                        {cat.name} ({cat.news_count})
                                    </option>
                                ))}
                            </select>
                        </div>
                        <div className="col-md-2 d-flex gap-2">
                            <button type="submit" className="btn btn-bpd-primary flex-grow-1">
                                <i className="bi bi-search me-1" aria-hidden="true" /> Cari
                            </button>
                            {(filters.q || filters.category) && (
                                <Link href="/berita" className="btn btn-outline-secondary">
                                    Reset
                                </Link>
                            )}
                        </div>
                    </form>
                </div>

                {newsItems.length === 0 ? (
                    <div className="alert alert-info rounded-3 p-4 text-center">
                        Tidak ada berita yang ditemukan untuk kriteria pencarian tersebut.
                    </div>
                ) : (
                    <>
                        <div className="row g-4">
                            {newsItems.map((article) => (
                                <div key={article.id} className="col-md-6 col-lg-4">
                                    <article className="bpd-news-card">
                                        <Link href={`/berita/${article.slug}`} aria-label={`Buka berita ${article.title}`}>
                                            <img
                                                src={article.thumbnail_url}
                                                alt={article.title}
                                                className="bpd-news-thumb"
                                                width="400"
                                                height="240"
                                                loading="lazy"
                                            />
                                        </Link>
                                        <div className="bpd-news-body">
                                            <div className="d-flex justify-content-between align-items-center mb-2">
                                                <span className="badge bpd-cat-badge">{article.category_name}</span>
                                                <span className="bpd-news-meta mb-0">
                                                    <i className="bi bi-calendar-event me-1" aria-hidden="true" />
                                                    {article.published_at_label}
                                                </span>
                                            </div>
                                            <h2 className="bpd-news-title">
                                                <Link href={`/berita/${article.slug}`}>{article.title}</Link>
                                            </h2>
                                            <p className="small text-muted flex-grow-1">{article.excerpt}</p>
                                            <div className="pt-2 border-top d-flex justify-content-between align-items-center small text-muted">
                                                <span>
                                                    <i className="bi bi-person-circle me-1" aria-hidden="true" />
                                                    {article.author_name}
                                                </span>
                                                <Link
                                                    href={`/berita/${article.slug}`}
                                                    className="fw-semibold text-decoration-none bpd-text-accent"
                                                >
                                                    Baca <i className="bi bi-arrow-right" aria-hidden="true" />
                                                </Link>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            ))}
                        </div>

                        {newsMeta.next_page && (
                            <WhenVisible
                                always
                                params={{
                                    data: {
                                        q: filters.q || undefined,
                                        category: filters.category || undefined,
                                        page: newsMeta.next_page,
                                    },
                                    only: ['newsItems', 'newsMeta'],
                                }}
                                buffer={200}
                                fallback={
                                    <div className="text-center py-4 text-muted small">
                                        <span className="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" />
                                        Memuat berita lainnya...
                                    </div>
                                }
                            >
                                <div className="text-center py-3 text-muted small">
                                    Gulir untuk memuat berita berikutnya...
                                </div>
                            </WhenVisible>
                        )}
                    </>
                )}
            </div>
        </FrontendLayout>
    );
}
