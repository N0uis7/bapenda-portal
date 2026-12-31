import React, { useEffect } from 'react';

export default function LightboxModal({
    show,
    onClose,
    src,
    title,
    description,
    category,
    date,
    items = null,
    currentIndex = 0,
    onChangeIndex = null,
}) {
    const hasGallery = Array.isArray(items) && items.length > 1 && typeof onChangeIndex === 'function';
    const activeItem = Array.isArray(items) && items[currentIndex] ? items[currentIndex] : null;
    const displaySrc = activeItem?.src ?? src;
    const displayTitle = activeItem?.title ?? title;
    const displayDesc = activeItem?.description ?? description;
    const displayCategory = activeItem?.category ?? category;
    const displayDate = activeItem?.date ?? date;

    const goPrev = () => {
        if (!hasGallery) return;
        onChangeIndex((currentIndex - 1 + items.length) % items.length);
    };

    const goNext = () => {
        if (!hasGallery) return;
        onChangeIndex((currentIndex + 1) % items.length);
    };

    useEffect(() => {
        if (!show) return;
        const onKeyDown = (event) => {
            if (event.key === 'Escape') {
                onClose?.();
            } else if (hasGallery && event.key === 'ArrowLeft') {
                event.preventDefault();
                onChangeIndex((currentIndex - 1 + items.length) % items.length);
            } else if (hasGallery && event.key === 'ArrowRight') {
                event.preventDefault();
                onChangeIndex((currentIndex + 1) % items.length);
            }
        };
        document.addEventListener('keydown', onKeyDown);
        document.body.classList.add('modal-open');
        const prevOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        return () => {
            document.removeEventListener('keydown', onKeyDown);
            document.body.classList.remove('modal-open');
            document.body.style.overflow = prevOverflow;
        };
    }, [show, onClose, hasGallery, currentIndex, items, onChangeIndex]);

    if (!show) return null;

    return (
        <>
            <div
                className="modal fade show d-block"
                tabIndex="-1"
                role="dialog"
                aria-modal="true"
                aria-label={displayTitle || 'Pratinjau Gambar'}
                onClick={onClose}
            >
                <div
                    className="modal-dialog modal-xl modal-dialog-centered"
                    onClick={(e) => e.stopPropagation()}
                >
                    <div className="modal-content rounded-3 overflow-hidden border shadow">
                        <div className="modal-header">
                            <div className="d-flex align-items-center gap-2 flex-wrap">
                                {displayCategory && <span className="badge bpd-cat-badge">{displayCategory}</span>}
                                <h5 className="modal-title fw-bold mb-0">{displayTitle || 'Pratinjau Gambar'}</h5>
                                {hasGallery && (
                                    <span className="badge bg-light text-dark border fw-normal">
                                        {currentIndex + 1} / {items.length}
                                    </span>
                                )}
                            </div>
                            <button
                                type="button"
                                className="btn-close"
                                aria-label="Tutup pratinjau gambar"
                                onClick={onClose}
                            />
                        </div>
                        <div
                            className="modal-body bg-dark text-center p-2 p-md-3 position-relative d-flex align-items-center justify-content-center"
                            style={{ overflow: 'auto', maxHeight: '78vh', minHeight: '220px' }}
                        >
                            {hasGallery && (
                                <button
                                    type="button"
                                    className="bpd-lightbox-nav bpd-lightbox-prev"
                                    onClick={goPrev}
                                    aria-label="Foto sebelumnya"
                                >
                                    <i className="bi bi-chevron-left" aria-hidden="true" />
                                </button>
                            )}

                            {displaySrc && (
                                <img
                                    src={displaySrc}
                                    alt={displayTitle || 'Pratinjau'}
                                    className="img-fluid rounded-2"
                                    style={{ maxHeight: '72vh', objectFit: 'contain' }}
                                />
                            )}

                            {hasGallery && (
                                <button
                                    type="button"
                                    className="bpd-lightbox-nav bpd-lightbox-next"
                                    onClick={goNext}
                                    aria-label="Foto berikutnya"
                                >
                                    <i className="bi bi-chevron-right" aria-hidden="true" />
                                </button>
                            )}
                        </div>
                        {(displayDesc || displayDate || hasGallery) && (
                            <div className="modal-footer justify-content-between py-2">
                                <small className="text-muted">
                                    {displayDesc || (hasGallery ? 'Gunakan tombol panah kiri/kanan atau Esc untuk menutup.' : '')}
                                </small>
                                <div className="d-flex align-items-center gap-2">
                                    {displayDate && <span className="badge bg-secondary">{displayDate}</span>}
                                    {hasGallery && (
                                        <div className="btn-group btn-group-sm" role="group" aria-label="Navigasi foto">
                                            <button type="button" className="btn btn-outline-secondary" onClick={goPrev}>
                                                <i className="bi bi-arrow-left" aria-hidden="true" /> Prev
                                            </button>
                                            <button type="button" className="btn btn-outline-secondary" onClick={goNext}>
                                                Next <i className="bi bi-arrow-right" aria-hidden="true" />
                                            </button>
                                        </div>
                                    )}
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            </div>
            <div className="modal-backdrop fade show" onClick={onClose} />
        </>
    );
}
