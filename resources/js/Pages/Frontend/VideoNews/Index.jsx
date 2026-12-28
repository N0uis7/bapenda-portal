import React, { useState } from 'react';
import { WhenVisible } from '@inertiajs/react';
import FrontendLayout from '@/Layouts/FrontendLayout';

export default function VideoNewsIndex({ videoItems = [], videoMeta = {} }) {
    const [activeVideo, setActiveVideo] = useState(null);

    return (
        <FrontendLayout title="Berita Video">
            <div className="container bpd-subpage-container">
                <div className="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
                    <div>
                        <h1 className="h4 fw-bold text-dark mb-1">Berita Video</h1>
                        <p className="small text-muted mb-0">
                            Dokumentasi video kegiatan, sosialisasi pajak daerah, dan layanan Bapenda Kalimantan Selatan.
                        </p>
                    </div>
                    <span className="small text-muted">{videoMeta.total || videoItems.length} video</span>
                </div>

                {videoItems.length === 0 ? (
                    <div className="alert alert-info rounded-3 p-4 text-center">
                        Belum ada berita video yang dipublikasikan.
                    </div>
                ) : (
                    <>
                        <div className="row g-4">
                            {videoItems.map((video) => (
                                <div key={video.id} className="col-md-6 col-lg-4">
                                    <div className="bpd-video-card h-100">
                                        <button
                                            type="button"
                                            className="bpd-video-trigger"
                                            onClick={() => setActiveVideo(video)}
                                            aria-label={`Putar video ${video.title}`}
                                        >
                                            <div className="bpd-video-thumb-wrap">
                                                <img
                                                    src={video.thumbnail_url}
                                                    alt={video.title}
                                                    className="bpd-video-thumb"
                                                    loading="lazy"
                                                />
                                                <span className="bpd-video-play-btn" aria-hidden="true">
                                                    <i className="bi bi-play-fill" />
                                                </span>
                                            </div>
                                            <div className="p-3 d-flex flex-column flex-grow-1">
                                                <div className="small text-muted mb-1">
                                                    <i className="bi bi-calendar3 me-1" aria-hidden="true" />
                                                    {video.published_at_label}
                                                </div>
                                                <h2 className="bpd-video-title h6 fw-bold mb-1">{video.title}</h2>
                                                {video.description && (
                                                    <p className="small text-muted mb-0">
                                                        {video.description.length > 100
                                                            ? `${video.description.slice(0, 100)}...`
                                                            : video.description}
                                                    </p>
                                                )}
                                            </div>
                                        </button>
                                    </div>
                                </div>
                            ))}
                        </div>

                        {videoMeta.next_page && (
                            <WhenVisible
                                always
                                params={{
                                    data: { page: videoMeta.next_page },
                                    only: ['videoItems', 'videoMeta'],
                                }}
                                buffer={200}
                                fallback={
                                    <div className="text-center py-4 text-muted small">
                                        <span className="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" />
                                        Memuat video lainnya...
                                    </div>
                                }
                            >
                                <div className="text-center py-3 text-muted small">
                                    Gulir untuk memuat video berikutnya...
                                </div>
                            </WhenVisible>
                        )}
                    </>
                )}
            </div>

            {activeVideo && (
                <>
                    <div className="modal fade show d-block" tabIndex="-1" role="dialog" aria-modal="true" onClick={() => setActiveVideo(null)}>
                        <div className="modal-dialog modal-lg modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
                            <div className="modal-content rounded-3 overflow-hidden border shadow">
                                <div className="modal-header">
                                    <h5 className="modal-title fw-bold mb-0">{activeVideo.title}</h5>
                                    <button type="button" className="btn-close" aria-label="Tutup video" onClick={() => setActiveVideo(null)} />
                                </div>
                                <div className="modal-body p-0 bg-dark">
                                    <div className="ratio ratio-16x9">
                                        {activeVideo.embed_url && (
                                            <iframe
                                                src={`${activeVideo.embed_url}?autoplay=1`}
                                                title={activeVideo.title}
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowFullScreen
                                            />
                                        )}
                                    </div>
                                </div>
                                {activeVideo.description && (
                                    <div className="modal-footer justify-content-start">
                                        <p className="small text-muted mb-0">{activeVideo.description}</p>
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                    <div className="modal-backdrop fade show" onClick={() => setActiveVideo(null)} />
                </>
            )}
        </FrontendLayout>
    );
}
