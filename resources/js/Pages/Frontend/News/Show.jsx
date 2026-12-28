import React from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';

export default function NewsShow({ news, relatedNews = [] }) {
    const paragraphs = String(news.content || '')
        .split(/\r?\n\r?\n/)
        .map((p) => p.trim())
        .filter(Boolean);

    return (
        <FrontendLayout title={news.title}>
            <div className="container bpd-subpage-container">
                <div className="row g-4">
                    <div className="col-lg-8">
                        <article className="bpd-uppd-panel p-4 p-md-5">
                            <div className="d-flex flex-wrap align-items-center gap-2 mb-3">
                                <span className="badge bpd-cat-badge">{news.category_name}</span>
                                <span className="small text-muted">
                                    <i className="bi bi-calendar3 me-1" aria-hidden="true" />
                                    {news.published_at_label}
                                </span>
                                <span className="small text-muted">
                                    <i className="bi bi-eye me-1" aria-hidden="true" />
                                    {news.views_count} kali dibaca
                                </span>
                            </div>

                            <h1 className="h2 fw-bold text-dark mb-3">{news.title}</h1>

                            <div className="small text-muted mb-4 pb-3 border-bottom">
                                <i className="bi bi-person-circle me-1" aria-hidden="true" />
                                Ditulis oleh <strong className="text-dark">{news.author_name}</strong>
                            </div>

                            {news.thumbnail_url && (
                                <img
                                    src={news.thumbnail_url}
                                    alt={news.title}
                                    className="img-fluid rounded-3 w-100 mb-4"
                                    style={{ maxHeight: '460px', objectFit: 'cover' }}
                                />
                            )}

                            {news.excerpt && (
                                <p className="lead fs-6 fw-medium text-dark border-start border-3 ps-3 mb-4" style={{ borderColor: 'var(--bpd-indigo)' }}>
                                    {news.excerpt}
                                </p>
                            )}

                            <div className="bpd-samsat-prose d-flex flex-column gap-3">
                                {paragraphs.map((p, idx) => (
                                    <p key={idx} className="mb-0" style={{ whiteSpace: 'pre-line' }}>
                                        {p}
                                    </p>
                                ))}
                            </div>

                            <div className="mt-4 pt-3 border-top">
                                <Link href="/berita" className="btn btn-outline-dark btn-sm">
                                    <i className="bi bi-arrow-left me-1" aria-hidden="true" /> Kembali ke Berita &amp; Artikel
                                </Link>
                            </div>
                        </article>
                    </div>

                    <div className="col-lg-4">
                        <aside className="bpd-pajak-sticky bpd-uppd-panel p-4">
                            <h2 className="h6 fw-bold text-dark mb-3">Berita Terkait</h2>
                            {relatedNews.length === 0 ? (
                                <p className="small text-muted mb-0">Belum ada berita terkait lainnya.</p>
                            ) : (
                                <div className="d-flex flex-column gap-3">
                                    {relatedNews.map((item) => (
                                        <Link
                                            key={item.id}
                                            href={`/berita/${item.slug}`}
                                            className="d-flex gap-3 text-decoration-none text-reset align-items-start"
                                        >
                                            <img
                                                src={item.thumbnail_url}
                                                alt={item.title}
                                                className="rounded-2 flex-shrink-0"
                                                style={{ width: '80px', height: '58px', objectFit: 'cover' }}
                                            />
                                            <div className="min-w-0">
                                                <div className="small fw-semibold text-dark lh-sm mb-1">{item.title}</div>
                                                <small className="text-muted">{item.published_at_label}</small>
                                            </div>
                                        </Link>
                                    ))}
                                </div>
                            )}
                        </aside>
                    </div>
                </div>
            </div>
        </FrontendLayout>
    );
}
