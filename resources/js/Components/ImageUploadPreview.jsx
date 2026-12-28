import React, { useEffect, useState } from 'react';

export default function ImageUploadPreview({
    name,
    label,
    required = false,
    ratio = '16 / 10',
    fit = 'cover-center',
    maxWidth = '280px',
    currentUrl = null,
    helper = '',
    error = null,
    onChange,
}) {
    const [previewUrl, setPreviewUrl] = useState(currentUrl || '');
    const [metaText, setMetaText] = useState('');

    useEffect(() => {
        if (!metaText) {
            setPreviewUrl(currentUrl || '');
        }
    }, [currentUrl, metaText]);

    const handleFileChange = (event) => {
        const file = event.target.files?.[0] || null;
        if (file) {
            const objectUrl = URL.createObjectURL(file);
            setPreviewUrl(objectUrl);
            const img = new Image();
            img.onload = () => {
                const sizeKb = Math.round(file.size / 1024);
                const sizeLabel = sizeKb >= 1024 ? `${(sizeKb / 1024).toFixed(2)} MB` : `${sizeKb} KB`;
                setMetaText(`Asli: ${img.naturalWidth} x ${img.naturalHeight} px (${sizeLabel})`);
                URL.revokeObjectURL(objectUrl);
            };
            img.src = objectUrl;
        }
        onChange?.(file);
    };

    const fitClass =
        fit === 'contain-white'
            ? 'is-contain-white'
            : fit === 'cover-top'
              ? 'is-cover-top'
              : 'is-cover-center';

    return (
        <div>
            <label htmlFor={`upload_${name}`} className="form-label small fw-semibold">
                {label} {required && <span className="text-danger">*</span>}
            </label>
            <div
                className={`admin-upload-preview-box ${fitClass} mb-2${previewUrl ? ' has-image' : ''}`}
                style={{ aspectRatio: ratio, maxWidth }}
            >
                {previewUrl ? (
                    <img src={previewUrl} alt={`Pratinjau ${label}`} />
                ) : (
                    <div className="admin-upload-placeholder text-muted small">
                        <i className="bi bi-image fs-3 mb-1" aria-hidden="true" />
                        <span>Belum ada gambar</span>
                    </div>
                )}
            </div>
            <input
                id={`upload_${name}`}
                type="file"
                name={name}
                accept="image/jpeg,image/png,image/webp"
                className={`form-control form-control-sm${error ? ' is-invalid' : ''}`}
                required={required && !currentUrl}
                onChange={handleFileChange}
            />
            {metaText && <div className="form-text text-primary fw-medium">{metaText}</div>}
            {helper && <div className="form-text">{helper}</div>}
            {error && <div className="invalid-feedback d-block">{error}</div>}
        </div>
    );
}
