import React from 'react';

function formatDateId(dateStr, fallback) {
    if (!dateStr) return fallback;
    const parts = String(dateStr).slice(0, 10).split('-');
    if (parts.length !== 3) return dateStr;
    return `${parts[2]}/${parts[1]}/${parts[0]}`;
}

export default function PrintHeader({ title, startDate, endDate }) {
    const now = new Date();
    const printedAt = `${String(now.getDate()).padStart(2, '0')}/${String(now.getMonth() + 1).padStart(2, '0')}/${now.getFullYear()} ${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')} WITA`;

    return (
        <div className="print-header">
            <div className="d-flex align-items-center justify-content-center gap-3">
                <img src="/assets/images/logo-bapenda.png" alt="Logo Bapenda Kalsel" style={{ height: '56px' }} />
                <div className="text-center">
                    <div className="fw-bold text-uppercase" style={{ fontSize: '13px' }}>
                        Pemerintah Provinsi Kalimantan Selatan
                    </div>
                    <div className="fw-bold text-uppercase" style={{ fontSize: '16px', color: '#313187' }}>
                        Badan Pendapatan Daerah (Bapenda)
                    </div>
                    <div className="text-muted" style={{ fontSize: '11px' }}>
                        Jl. Raya Dharma Praja, Kawasan Perkantoran Pemprov Kalsel – Trikora, Banjarbaru 70700 | Telp. (0511) 5910591
                    </div>
                </div>
            </div>
            <div className="text-center mt-2 pt-2 border-top">
                <h6 className="fw-bold text-uppercase mb-0">{title}</h6>
                <small className="text-muted">
                    Periode: {formatDateId(startDate, 'Awal')} s.d. {formatDateId(endDate, 'Sekarang')} | Dicetak: {printedAt}
                </small>
            </div>
        </div>
    );
}
