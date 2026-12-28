import React, { useMemo, useRef, useState } from 'react';
import { Link } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';
import LightboxModal from '@/Components/LightboxModal';

function formatCategoryLabel(raw) {
    const cat = String(raw || '').toLowerCase();
    if (cat === 'infografis' || cat === 'publikasi') return 'PUBLIKASI';
    if (cat === 'kegiatan') return 'KEGIATAN';
    if (cat === 'ucapan') return 'UCAPAN';
    return cat.toUpperCase();
}

export default function Home({
    banners = [],
    latestNews = [],
    latestVideos = [],
    galleries = [],
    uppds = [],
    totalUppd = 0,
}) {
    const [galleryFilter, setGalleryFilter] = useState('all');
    const [gallerySearch, setGallerySearch] = useState('');
    const [lightbox, setLightbox] = useState(null);
    const [videoModal, setVideoModal] = useState(null);
    const scrollBoxRef = useRef(null);

    const filteredGalleries = useMemo(() => {
        const kw = gallerySearch.trim().toLowerCase();
        return galleries.filter((item) => {
            const cat = item.category || '';
            const matchCat =
                galleryFilter === 'all' ||
                (galleryFilter === 'publikasi' ? cat === 'publikasi' || cat === 'infografis' : cat === galleryFilter);
            if (!matchCat) return false;
            if (!kw) return true;
            const hay = `${item.title} ${item.description || ''} ${formatCategoryLabel(cat)}`.toLowerCase();
            return hay.includes(kw);
        });
    }, [galleries, galleryFilter, gallerySearch]);

    const handleScrollDown = () => {
        const box = scrollBoxRef.current;
        if (!box) return;
        const maxScroll = box.scrollHeight - box.clientHeight;
        if (box.scrollTop >= maxScroll - 14) {
            box.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
            box.scrollBy({ top: 320, behavior: 'smooth' });
        }
    };

    return (
        <FrontendLayout title="Beranda">
            {/* Hero Banner Slider */}
            <section className="bpd-modern-hero" aria-label="Banner utama informasi Bapenda Kalimantan Selatan">
                <h1 className="visually-hidden">Portal Resmi Badan Pendapatan Daerah Provinsi Kalimantan Selatan</h1>
                <div className="container">
                    {banners.length > 0 && (
                        <div
                            id="heroBannerCarousel"
                            className="carousel slide bpd-hero-full-slider"
                            data-bs-ride="carousel"
                            data-bs-pause="hover"
                            data-bs-touch="true"
                            data-bs-interval="5000"
                        >
                            {banners.length > 1 && (
                                <div className="carousel-indicators bpd-carousel-dots">
                                    {banners.map((banner, idx) => (
                                        <button
                                            key={banner.id}
                                            type="button"
                                            data-bs-target="#heroBannerCarousel"
                                            data-bs-slide-to={idx}
                                            className={idx === 0 ? 'active' : ''}
                                            aria-label={`Slide banner ${idx + 1}: ${banner.title}`}
                                        />
                                    ))}
                                </div>
                            )}
                            <div className="carousel-inner">
                                {banners.map((banner, idx) => (
                                    <div key={banner.id} className={`carousel-item${idx === 0 ? ' active' : ''}`}>
                                        {banner.link_url ? (
                                            <a href={banner.link_url} className="d-block" aria-label={banner.title}>
                                                <img
                                                    src={banner.image_url}
                                                    alt={banner.title}
                                                    className="bpd-hero-full-img"
                                                    width="1280"
                                                    height="427"
                                                    loading={idx === 0 ? 'eager' : 'lazy'}
                                                />
                                            </a>
                                        ) : (
                                            <img
                                                src={banner.image_url}
                                                alt={banner.title}
                                                className="bpd-hero-full-img"
                                                width="1280"
                                                height="427"
                                                loading={idx === 0 ? 'eager' : 'lazy'}
                                            />
                                        )}
                                    </div>
                                ))}
                            </div>
                            {banners.length > 1 && (
                                <>
                                    <button
                                        className="carousel-control-prev bpd-carousel-arrow"
                                        type="button"
                                        data-bs-target="#heroBannerCarousel"
                                        data-bs-slide="prev"
                                        aria-label="Banner sebelumnya"
                                    >
                                        <span className="carousel-control-prev-icon" aria-hidden="true" />
                                        <span className="visually-hidden">Sebelumnya</span>
                                    </button>
                                    <button
                                        className="carousel-control-next bpd-carousel-arrow"
                                        type="button"
                                        data-bs-target="#heroBannerCarousel"
                                        data-bs-slide="next"
                                        aria-label="Banner berikutnya"
                                    >
                                        <span className="carousel-control-next-icon" aria-hidden="true" />
                                        <span className="visually-hidden">Berikutnya</span>
                                    </button>
                                </>
                            )}
                        </div>
                    )}
                </div>
            </section>

            {/* Info Strip + 3 Quick Access Cards */}
            <section className="bpd-quick-section" aria-label="Pengumuman dan akses cepat layanan utama">
                <div className="container">
                    <h2 className="visually-hidden">Pengumuman dan Akses Cepat Layanan Utama</h2>

                    <div
                        className="bpd-info-strip d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3"
                        role="region"
                        aria-label="Pengumuman penting"
                    >
                        <div className="d-flex align-items-center gap-2 flex-grow-1 min-w-0">
                            <i className="bi bi-megaphone-fill bpd-info-strip-icon flex-shrink-0" aria-hidden="true" />
                            <span className="bpd-info-strip-badge flex-shrink-0">INFO</span>
                            <span className="bpd-info-strip-text">
                                Program Insentif PKB Kalsel berlaku s.d. 31 Desember 2026
                            </span>
                        </div>
                        <Link href="/pajak/pkb" className="bpd-info-strip-link flex-shrink-0">
                            Selengkapnya <i className="bi bi-arrow-right-short" aria-hidden="true" />
                        </Link>
                    </div>

                    <div className="row g-3">
                        <div className="col-md-4">
                            <Link href="/direktori-layanan" className="bpd-quick-card bpd-quick-card-primary h-100">
                                <div className="d-flex align-items-center gap-3 mb-2">
                                    <div className="bpd-quick-icon mb-0 flex-shrink-0" aria-hidden="true">
                                        <i className="bi bi-car-front-fill" />
                                    </div>
                                    <h3 className="h6 mb-0">Layanan &amp; Info Pajak Daerah</h3>
                                </div>
                                <p>Tarif PKB, BBNKB, layanan Samsat, dan kanal E-Samsat.</p>
                                <span className="bpd-quick-link mt-auto">
                                    Lihat Layanan <i className="bi bi-arrow-right-short" aria-hidden="true" />
                                </span>
                            </Link>
                        </div>

                        <div className="col-md-4">
                            <Link href="/uppd" className="bpd-quick-card h-100">
                                <div className="d-flex align-items-center gap-3 mb-2">
                                    <div className="bpd-quick-icon mb-0 flex-shrink-0" aria-hidden="true">
                                        <i className="bi bi-geo-alt-fill" />
                                    </div>
                                    <h3 className="h6 mb-0">Direktori UPPD / Samsat</h3>
                                </div>
                                <p>Alamat, jam operasional, dan kontak {totalUppd} unit UPPD se-Kalsel.</p>
                                <span className="bpd-quick-link mt-auto">
                                    Lihat Lokasi <i className="bi bi-arrow-right-short" aria-hidden="true" />
                                </span>
                            </Link>
                        </div>

                        <div className="col-md-4">
                            <div className="bpd-quick-card h-100">
                                <div className="d-flex align-items-center gap-3 mb-2">
                                    <div className="bpd-quick-icon mb-0 flex-shrink-0" aria-hidden="true">
                                        <i className="bi bi-chat-dots-fill" />
                                    </div>
                                    <h3 className="h6 mb-0">Pengaduan &amp; Lacak Tiket</h3>
                                </div>
                                <p>Aduan layanan, permohonan PPID, atau cek status tiket.</p>
                                <div className="d-flex flex-wrap align-items-center gap-3 mt-auto">
                                    <Link href="/pengaduan" className="bpd-quick-link text-decoration-none">
                                        Buat Tiket <i className="bi bi-arrow-right-short" aria-hidden="true" />
                                    </Link>
                                    <Link href="/pengaduan?tab=cek-tiket" className="bpd-quick-link text-decoration-none">
                                        Cek Status <i className="bi bi-arrow-right-short" aria-hidden="true" />
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* Galeri Kegiatan & Publikasi */}
            <section className="bpd-section-white py-5" aria-label="Galeri kegiatan dan publikasi Bapenda Kalsel">
                <div className="container">
                    <div className="bpd-section-header d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
                        <div>
                            <h2 className="bpd-section-title">Galeri Kegiatan &amp; Publikasi</h2>
                            <p className="text-muted mb-0">
                                Dokumentasi agenda pelayanan, sosialisasi pajak daerah, ucapan resmi, dan publikasi visual Bapenda Kalsel.
                            </p>
                        </div>
                        <div className="bpd-gallery-toolbar d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
                            <div className="bpd-gallery-search-wrap">
                                <label htmlFor="gallerySearchInput" className="visually-hidden">
                                    Cari foto atau publikasi galeri
                                </label>
                                <i className="bi bi-search bpd-gallery-search-icon" aria-hidden="true" />
                                <input
                                    type="search"
                                    id="gallerySearchInput"
                                    value={gallerySearch}
                                    onChange={(e) => setGallerySearch(e.target.value)}
                                    className="form-control bpd-gallery-search-input"
                                    placeholder="Cari galeri kegiatan atau ucapan..."
                                    autoComplete="off"
                                />
                            </div>
                            <Link href="/galeri" className="btn btn-outline-dark btn-sm text-nowrap d-inline-flex align-items-center justify-content-center" style={{ minHeight: '44px' }}>
                                Semua Galeri <i className="bi bi-arrow-right ms-1" aria-hidden="true" />
                            </Link>
                        </div>
                    </div>

                    <div className="d-flex flex-wrap gap-2 mb-3" role="group" aria-label="Filter kategori galeri">
                        {[
                            { key: 'all', label: 'Semua' },
                            { key: 'kegiatan', label: 'Kegiatan' },
                            { key: 'ucapan', label: 'Ucapan' },
                            { key: 'publikasi', label: 'Publikasi' },
                        ].map((pill) => (
                            <button
                                key={pill.key}
                                type="button"
                                className={`btn bpd-gallery-filter-pill${galleryFilter === pill.key ? ' active' : ''}`}
                                aria-pressed={galleryFilter === pill.key}
                                onClick={() => setGalleryFilter(pill.key)}
                            >
                                {pill.label}
                            </button>
                        ))}
                    </div>

                    <div className="bpd-gallery-scroll-shell">
                        <div
                            ref={scrollBoxRef}
                            id="galleryScrollBox"
                            className="bpd-gallery-scroll-box"
                            tabIndex={0}
                            aria-label="Daftar foto galeri yang dapat digulir"
                        >
                            {galleries.length === 0 ? (
                                <div className="alert alert-info rounded-3 p-4 text-center mb-0">
                                    Belum ada dokumentasi galeri yang dipublikasikan.
                                </div>
                            ) : filteredGalleries.length === 0 ? (
                                <div className="alert alert-light border rounded-3 p-4 text-center my-2">
                                    <p className="mb-2 text-muted small">
                                        Tidak ada dokumentasi galeri yang sesuai dengan pencarian atau kategori tersebut.
                                    </p>
                                    <button
                                        type="button"
                                        className="btn btn-outline-secondary btn-sm"
                                        onClick={() => {
                                            setGalleryFilter('all');
                                            setGallerySearch('');
                                        }}
                                    >
                                        Tampilkan Semua Galeri
                                    </button>
                                </div>
                            ) : (
                                <div id="galleryMasonryGrid" className="bpd-gallery-masonry">
                                    {filteredGalleries.map((item) => {
                                        const displayCat = formatCategoryLabel(item.category);
                                        return (
                                            <div key={item.id} className="bpd-gallery-item is-visible">
                                                <button
                                                    type="button"
                                                    className="bpd-gallery-card"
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
                            )}
                        </div>
                        {filteredGalleries.length > 4 && (
                            <>
                                <div className="bpd-gallery-fade-mask" aria-hidden="true" />
                                <button
                                    type="button"
                                    className="bpd-gallery-scroll-btn"
                                    aria-label="Gulir galeri ke bawah"
                                    onClick={handleScrollDown}
                                >
                                    <i className="bi bi-arrow-down" aria-hidden="true" />
                                </button>
                            </>
                        )}
                    </div>
                </div>
            </section>

            {/* Berita & Kegiatan Terbaru */}
            <section className="bpd-section-soft py-5">
                <div className="container">
                    <div className="bpd-section-header d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2">
                        <div>
                            <h2 className="bpd-section-title">Berita &amp; Kegiatan Terbaru</h2>
                            <p className="text-muted mb-0">
                                Publikasi kegiatan UPPD Samsat dan kebijakan pendapatan daerah Kalimantan Selatan.
                            </p>
                        </div>
                        <Link href="/berita" className="btn btn-bpd-indigo btn-sm px-3">
                            Semua Berita <i className="bi bi-arrow-right ms-1" aria-hidden="true" />
                        </Link>
                    </div>

                    <div className="row g-4">
                        {latestNews.map((article) => (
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
                                        <h3 className="bpd-news-title">
                                            <Link href={`/berita/${article.slug}`}>{article.title}</Link>
                                        </h3>
                                        <p className="small text-muted flex-grow-1">
                                            {article.excerpt.length > 120 ? `${article.excerpt.slice(0, 120)}...` : article.excerpt}
                                        </p>
                                        <div className="pt-2 border-top d-flex justify-content-between align-items-center small text-muted">
                                            <span>
                                                <i className="bi bi-person-circle me-1" aria-hidden="true" />
                                                {article.author_name}
                                            </span>
                                            <Link
                                                href={`/berita/${article.slug}`}
                                                className="fw-semibold text-decoration-none bpd-text-accent"
                                                aria-label={`Baca berita ${article.title}`}
                                            >
                                                Baca <i className="bi bi-arrow-right" aria-hidden="true" />
                                            </Link>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* Video Berita Terbaru */}
            {latestVideos.length > 0 && (
                <section className="bpd-section-white py-5 border-top">
                    <div className="container">
                        <div className="bpd-section-header d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2">
                            <div>
                                <h2 className="bpd-section-title">Berita Video</h2>
                                <p className="text-muted mb-0">Liputan visual kegiatan dan sosialisasi layanan Bapenda Kalimantan Selatan.</p>
                            </div>
                            <Link href="/berita-video" className="btn btn-outline-dark btn-sm px-3">
                                Semua Video <i className="bi bi-arrow-right ms-1" aria-hidden="true" />
                            </Link>
                        </div>

                        <div className="row g-4">
                            {latestVideos.map((video) => (
                                <div key={video.id} className="col-md-4">
                                    <div className="bpd-video-card h-100">
                                        <button
                                            type="button"
                                            className="bpd-video-trigger"
                                            onClick={() => setVideoModal(video)}
                                            aria-label={`Putar video ${video.title}`}
                                        >
                                            <div className="bpd-video-thumb-wrap">
                                                <img src={video.thumbnail_url} alt={video.title} className="bpd-video-thumb" loading="lazy" />
                                                <span className="bpd-video-play-btn" aria-hidden="true">
                                                    <i className="bi bi-play-fill" />
                                                </span>
                                            </div>
                                            <div className="p-3">
                                                <div className="small text-muted mb-1">
                                                    <i className="bi bi-calendar3 me-1" aria-hidden="true" />
                                                    {video.published_at_label}
                                                </div>
                                                <h3 className="bpd-video-title h6 fw-bold mb-0">{video.title}</h3>
                                            </div>
                                        </button>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </section>
            )}

            {/* Direktori UPPD */}
            <section className="bpd-section-white py-5 border-top">
                <div className="container">
                    <div className="bpd-section-header d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2">
                        <div>
                            <h2 className="bpd-section-title">Direktori UPPD / Samsat Kalimantan Selatan</h2>
                            <p className="text-muted mb-0">
                                Unit Pelayanan Pendapatan Daerah di kabupaten dan kota se-Kalimantan Selatan.
                            </p>
                        </div>
                        <Link href="/uppd" className="btn btn-outline-dark btn-sm px-3">
                            Lihat {totalUppd} UPPD <i className="bi bi-arrow-right ms-1" aria-hidden="true" />
                        </Link>
                    </div>

                    <div className="bpd-uppd-directory-list">
                        <div className="row g-0">
                            {uppds.map((uppd) => (
                                <div key={uppd.id} className="col-md-6">
                                    <div className="bpd-uppd-dir-item">
                                        <div className="d-flex justify-content-between align-items-baseline gap-2 mb-1">
                                            <span className="bpd-uppd-dir-regency">{uppd.regency}</span>
                                            <span className="bpd-uppd-dir-code">{uppd.code}</span>
                                        </div>
                                        <h3 className="h6 fw-bold text-dark mb-2">{uppd.name}</h3>
                                        <p className="small text-muted mb-1">
                                            <i className="bi bi-geo-alt me-1 text-secondary" aria-hidden="true" />
                                            {uppd.address}
                                        </p>
                                        <p className="small text-muted mb-0">
                                            <i className="bi bi-telephone me-1 text-secondary" aria-hidden="true" />
                                            {uppd.phone || '-'}
                                        </p>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </section>

            <LightboxModal
                show={Boolean(lightbox)}
                src={lightbox?.src}
                title={lightbox?.title}
                description={lightbox?.description}
                category={lightbox?.category}
                date={lightbox?.date}
                onClose={() => setLightbox(null)}
            />

            {videoModal && (
                <>
                    <div className="modal fade show d-block" tabIndex="-1" role="dialog" aria-modal="true" onClick={() => setVideoModal(null)}>
                        <div className="modal-dialog modal-lg modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                            <div className="modal-content rounded-3 overflow-hidden border shadow">
                                <div className="modal-header">
                                    <h5 className="modal-title fw-bold mb-0">{videoModal.title}</h5>
                                    <button type="button" className="btn-close" aria-label="Tutup video" onClick={() => setVideoModal(null)} />
                                </div>
                                <div className="modal-body p-0 bg-dark">
                                    <div className="ratio ratio-16x9">
                                        {videoModal.embed_url && (
                                            <iframe
                                                src={`${videoModal.embed_url}?autoplay=1`}
                                                title={videoModal.title}
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowFullScreen
                                            />
                                        )}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div className="modal-backdrop fade show" onClick={() => setVideoModal(null)} />
                </>
            )}
        </FrontendLayout>
    );
}
