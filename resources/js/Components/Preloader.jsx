import React, { useEffect, useRef, useState } from 'react';
import { router } from '@inertiajs/react';

export default function Preloader() {
    const [visible, setVisible] = useState(false);
    const [progress, setProgress] = useState(100);
    const intervalRef = useRef(null);
    const hideTimeoutRef = useRef(null);
    const safetyTimeoutRef = useRef(null);

    useEffect(() => {
        const clearTimers = () => {
            if (intervalRef.current) clearInterval(intervalRef.current);
            if (hideTimeoutRef.current) clearTimeout(hideTimeoutRef.current);
            if (safetyTimeoutRef.current) clearTimeout(safetyTimeoutRef.current);
        };

        const start = () => {
            clearTimers();
            setVisible(true);
            setProgress(22);

            intervalRef.current = setInterval(() => {
                setProgress((prev) => {
                    if (prev >= 86) return prev;
                    return Math.min(86, prev + Math.max(4, Math.round((90 - prev) * 0.25)));
                });
            }, 60);

            safetyTimeoutRef.current = setTimeout(() => {
                finish();
            }, 4500);
        };

        const finish = () => {
            clearTimers();
            setProgress(100);
            hideTimeoutRef.current = setTimeout(() => {
                setVisible(false);
            }, 140);
        };

        const removeStart = router.on('start', start);
        const removeFinish = router.on('finish', finish);
        const removeError = router.on('error', finish);
        const removeCancel = router.on('cancel', finish);

        const onPageShow = (event) => {
            if (event.persisted) {
                finish();
            }
        };

        window.addEventListener('pageshow', onPageShow);

        return () => {
            clearTimers();
            removeStart();
            removeFinish();
            removeError();
            removeCancel();
            window.removeEventListener('pageshow', onPageShow);
        };
    }, []);

    return (
        <div
            id="bpdPreloader"
            className={`bpd-preloader${visible ? '' : ' is-hidden'}`}
            role="status"
            aria-live="polite"
            aria-label="Memuat halaman"
        >
            <div
                id="bpdPreloaderBar"
                className="bpd-preloader-topline"
                style={{ width: `${progress}%` }}
                aria-hidden="true"
            />
            <div className="bpd-preloader-pill">
                <img
                    src="/assets/images/logo-bapenda.png"
                    alt="Logo Bapenda Provinsi Kalimantan Selatan"
                    width="40"
                    height="40"
                    className="bpd-preloader-logo"
                />
                <span className="bpd-preloader-divider" aria-hidden="true" />
                <span className="bpd-preloader-text">Bapenda Provinsi Kalimantan Selatan</span>
                <span className="bpd-preloader-dots" aria-hidden="true">
                    <span />
                    <span />
                    <span />
                </span>
            </div>
        </div>
    );
}
