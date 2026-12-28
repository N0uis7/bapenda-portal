import React, { useEffect } from 'react';

export default function LightboxModal({ show, onClose, src, title, description, category, date }) {
    useEffect(() => {
        if (!show) return;
        const onKeyDown = (event) => {
            if (event.key === 'Escape') {
                onClose?.();
            }
        };
        document.addEventListener('keydown', onKeyDown);
        document.body.classList.add('modal-open');
        return () => {
            document.removeEventListener('keydown', onKeyDown);
            document.body.classList.remove('modal-open');
        };
    }, [show, onClose]);

    if (!show) return null;

    return (
        <>
            <div
                className="modal fade show d-block"
                tabIndex="-1"
                role="dialog"
                aria-modal="true"
                aria-label={title || 'Pratinjau Gambar'}
                onClick={onClose}
            >
                <div
                    className="modal-dialog modal-xl modal-dialog-centered"
                    onClick={(e) => e.stopPropagation()}
                >
                    <div className="modal-content rounded-3 overflow-hidden border shadow">
                        <div className="modal-header">
                            <div className="d-flex align-items-center gap-2 flex-wrap">
                                {category && <span className="badge bpd-cat-badge">{category}</span>}
                                <h5 className="modal-title fw-bold mb-0">{title || 'Pratinjau Gambar'}</h5>
                            </div>
                            <button
                                type="button"
                                className="btn-close"
                                aria-label="Tutup pratinjau gambar"
                                onClick={onClose}
                            />
                        </div>
                        <div
                            className="modal-body bg-dark text-center p-2 p-md-3"
                            style={{ overflow: 'auto', maxHeight: '78vh' }}
                        >
                            {src && (
                                <img
                                    src={src}
                                    alt={title || 'Pratinjau'}
                                    className="img-fluid rounded-2"
                                    style={{ maxHeight: '72vh' }}
                                />
                            )}
                        </div>
                        {(description || date) && (
                            <div className="modal-footer justify-content-between">
                                <small className="text-muted">{description || ''}</small>
                                {date && <span className="badge bg-secondary">{date}</span>}
                            </div>
                        )}
                    </div>
                </div>
            </div>
            <div className="modal-backdrop fade show" onClick={onClose} />
        </>
    );
}
