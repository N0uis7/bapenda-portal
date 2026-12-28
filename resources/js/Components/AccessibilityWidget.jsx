import React, { useCallback, useEffect, useRef, useState } from 'react';
import { usePage } from '@inertiajs/react';

const STORAGE_KEY = 'bapenda_a11y_prefs_v1';

const DEFAULT_STATE = {
    activeProfile: null,
    voiceMode: false,
    textSize: 0,
    lineHeight: 0,
    textAlign: 'default',
    readableFont: false,
    highContrast: false,
    grayscale: false,
    hideImages: false,
    pauseAnimations: false,
    highlightLinks: false,
    bigCursor: false,
};

const PROFILES = {
    tunanetra: { voiceMode: true, highlightLinks: true },
    low_vision: { textSize: 2, readableFont: true, bigCursor: true },
    disleksia: { readableFont: true, lineHeight: 2, pauseAnimations: true },
    kontras: { highContrast: true },
};

const ALIGN_ORDER = ['default', 'left', 'center', 'right'];
const ALIGN_LABELS = {
    default: 'Default',
    left: 'Rata Kiri',
    center: 'Rata Tengah',
    right: 'Rata Kanan',
};
const TEXT_SIZE_LABELS = ['Normal', '110%', '125%', '140%'];
const LINE_HEIGHT_LABELS = ['Normal', 'Sedang', 'Lebar'];

function loadState() {
    if (typeof window === 'undefined') return { ...DEFAULT_STATE };
    try {
        const raw = window.localStorage.getItem(STORAGE_KEY);
        if (!raw) return { ...DEFAULT_STATE };
        const parsed = JSON.parse(raw);
        if (parsed && typeof parsed === 'object') {
            if (typeof parsed.voiceOver === 'boolean' && typeof parsed.voiceMode === 'undefined') {
                parsed.voiceMode = parsed.voiceOver;
                delete parsed.voiceOver;
            }
            return { ...DEFAULT_STATE, ...parsed };
        }
    } catch (_) {}
    return { ...DEFAULT_STATE };
}

function normalizeSpokenText(raw) {
    if (!raw) return '';
    return raw
        .replace(/[\u{1F300}-\u{1FAFF}\u{2600}-\u{27BF}\u{FE0F}]/gu, ' ')
        .replace(/\s*&\s*/g, ' dan ')
        .replace(/\s*\/\s*/g, ' ')
        .replace(/\bUPPD\b/gi, 'Unit Pelayanan Pendapatan Daerah')
        .replace(/\bPPID\b/gi, 'P P I D')
        .replace(/\bPKB\b/gi, 'P K B')
        .replace(/\bBBNKB\b/gi, 'B B N K B')
        .replace(/\bSTNK\b/gi, 'S T N K')
        .replace(/\bIPSIPD\b/gi, 'I P S I P D')
        .replace(/\bE-Samsat\b/gi, 'E Samsat')
        .replace(/[•|]+/g, ' ')
        .replace(/\s+/g, ' ')
        .trim();
}

function selectIndonesianVoice() {
    if (typeof window === 'undefined' || !('speechSynthesis' in window)) return null;
    const voices = window.speechSynthesis.getVoices() || [];
    if (!voices.length) return null;

    const exactId = voices.filter((v) => (v.lang || '').toLowerCase().replace('_', '-') === 'id-id');
    if (exactId.length > 0) {
        return (
            exactId.find((v) => {
                const n = (v.name || '').toLowerCase();
                return n.includes('google') || n.includes('gadis') || n.includes('andika') || n.includes('ardi') || n.includes('natural');
            }) || exactId[0]
        );
    }

    return (
        voices.find((v) => {
            const l = (v.lang || '').toLowerCase();
            const n = (v.name || '').toLowerCase();
            return l.startsWith('id') || n.includes('indonesia');
        }) || null
    );
}

function extractReadableText(el) {
    if (!el) return '';
    if (el.tagName === 'IMG') {
        return normalizeSpokenText(el.getAttribute('alt') || 'Gambar ilustrasi');
    }
    if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA' || el.tagName === 'SELECT') {
        const id = el.getAttribute('id');
        let lblText = '';
        if (id && window.CSS && CSS.escape) {
            const lbl = document.querySelector(`label[for="${CSS.escape(id)}"]`);
            if (lbl) lblText = lbl.innerText.trim();
        }
        return normalizeSpokenText(lblText || el.getAttribute('placeholder') || 'Kolom isian');
    }

    const clone = el.cloneNode(true);
    clone.querySelectorAll('.visually-hidden, i, svg, script, style').forEach((n) => n.remove());
    const visible = (clone.innerText || clone.textContent || '').replace(/\s+/g, ' ').trim();
    const aria = (el.getAttribute('aria-label') || '').trim();

    if (aria && (!visible || /^(baca|selengkapnya)$/i.test(visible))) {
        return normalizeSpokenText(aria);
    }
    return normalizeSpokenText(visible || aria || el.getAttribute('title') || '');
}

function findReadableTarget(target) {
    if (!target || !(target instanceof Element)) return null;
    if (target.closest('#a11y-widget-root')) {
        return target.closest('button');
    }
    return target.closest(
        'button, a, h1, h2, h3, h4, h5, h6, p, label, input, select, textarea, .bpd-quick-card, .bpd-service-card, .bpd-news-card, .bpd-uppd-card, .bpd-gallery-card'
    );
}

export default function AccessibilityWidget() {
    const { url } = usePage();
    const [prefs, setPrefs] = useState(loadState);
    const [panelOpen, setPanelOpen] = useState(false);
    const [profileOpen, setProfileOpen] = useState(false);
    const triggerRef = useRef(null);
    const panelRef = useRef(null);
    const hoverTimerRef = useRef(null);
    const lastSpokenRef = useRef(null);
    const voiceModeRef = useRef(prefs.voiceMode);

    voiceModeRef.current = prefs.voiceMode;

    const clearSpeakingHighlight = useCallback(() => {
        document.querySelectorAll('.a11y-tts-speaking').forEach((el) => {
            el.classList.remove('a11y-tts-speaking');
        });
    }, []);

    const stopSpeech = useCallback(() => {
        clearSpeakingHighlight();
        if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }
    }, [clearSpeakingHighlight]);

    const speakElement = useCallback(
        (el) => {
            const text = extractReadableText(el);
            if (!text || !('speechSynthesis' in window)) return;
            clearSpeakingHighlight();
            if (!el.closest('#a11y-widget-root')) {
                el.classList.add('a11y-tts-speaking');
            }
            try {
                window.speechSynthesis.cancel();
                const voice = selectIndonesianVoice();
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.lang = 'id-ID';
                utterance.rate = 0.95;
                utterance.pitch = 1.0;
                if (voice) utterance.voice = voice;
                utterance.onend = clearSpeakingHighlight;
                utterance.onerror = clearSpeakingHighlight;
                window.speechSynthesis.speak(utterance);
            } catch (_) {}
        },
        [clearSpeakingHighlight]
    );

    // Sync state to localStorage and DOM classes
    useEffect(() => {
        try {
            window.localStorage.setItem(STORAGE_KEY, JSON.stringify(prefs));
        } catch (_) {}

        const html = document.documentElement;
        html.classList.remove('a11y-text-1', 'a11y-text-2', 'a11y-text-3');
        if (prefs.textSize > 0) html.classList.add(`a11y-text-${prefs.textSize}`);

        html.classList.remove('a11y-lh-1', 'a11y-lh-2');
        if (prefs.lineHeight > 0) html.classList.add(`a11y-lh-${prefs.lineHeight}`);

        html.classList.remove('a11y-align-left', 'a11y-align-center', 'a11y-align-right');
        if (prefs.textAlign !== 'default') html.classList.add(`a11y-align-${prefs.textAlign}`);

        html.classList.toggle('a11y-readable-font', Boolean(prefs.readableFont));
        html.classList.toggle('a11y-high-contrast', Boolean(prefs.highContrast));
        html.classList.toggle('a11y-grayscale', Boolean(prefs.grayscale));
        html.classList.toggle('a11y-hide-images', Boolean(prefs.hideImages));
        html.classList.toggle('a11y-pause-animations', Boolean(prefs.pauseAnimations));
        html.classList.toggle('a11y-highlight-links', Boolean(prefs.highlightLinks));
        html.classList.toggle('a11y-big-cursor', Boolean(prefs.bigCursor));

        // Sync hide-images alt text placeholders
        const shell = document.getElementById('bpd-page-shell');
        if (shell) {
            shell.querySelectorAll('.a11y-alt-placeholder').forEach((el) => el.remove());
            if (prefs.hideImages) {
                shell.querySelectorAll('img').forEach((img) => {
                    const alt = (img.getAttribute('alt') || '').trim();
                    const placeholder = document.createElement('span');
                    placeholder.className = 'a11y-alt-placeholder';
                    const icon = document.createElement('i');
                    icon.className = 'bi bi-image-alt';
                    icon.setAttribute('aria-hidden', 'true');
                    const textSpan = document.createElement('span');
                    textSpan.textContent = alt ? `Gambar: ${alt}` : 'Gambar disembunyikan';
                    placeholder.appendChild(icon);
                    placeholder.appendChild(document.createTextNode(' '));
                    placeholder.appendChild(textSpan);
                    img.insertAdjacentElement('afterend', placeholder);
                });
            }
        }

        // Sync Bootstrap carousel autoplay if present
        const carouselEl = document.getElementById('heroBannerCarousel');
        if (carouselEl && window.bootstrap && window.bootstrap.Carousel) {
            const instance = window.bootstrap.Carousel.getOrCreateInstance(carouselEl);
            if (prefs.pauseAnimations) {
                instance.pause();
            } else {
                instance.cycle();
            }
        }

        window.BapendaA11y = {
            isVoiceModeActive: () => Boolean(prefs.voiceMode),
        };
    }, [prefs, url]);

    // Global keyboard shortcut CTRL+U & Escape + click outside
    useEffect(() => {
        const onKeyDown = (event) => {
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'u') {
                event.preventDefault();
                setPanelOpen((prev) => !prev);
                return;
            }
            if (event.key === 'Escape' && panelOpen) {
                setPanelOpen(false);
                triggerRef.current?.focus();
            }
        };

        const onClickOutside = (event) => {
            if (
                panelOpen &&
                panelRef.current &&
                !panelRef.current.contains(event.target) &&
                triggerRef.current &&
                !triggerRef.current.contains(event.target)
            ) {
                setPanelOpen(false);
            }
        };

        document.addEventListener('keydown', onKeyDown);
        document.addEventListener('mousedown', onClickOutside);
        return () => {
            document.removeEventListener('keydown', onKeyDown);
            document.removeEventListener('mousedown', onClickOutside);
        };
    }, [panelOpen]);

    // Mode Suara (TTS) delegated listeners
    useEffect(() => {
        const onMouseOver = (e) => {
            if (!voiceModeRef.current) return;
            const target = findReadableTarget(e.target);
            if (!target || target === lastSpokenRef.current) return;
            clearTimeout(hoverTimerRef.current);
            hoverTimerRef.current = setTimeout(() => {
                if (!voiceModeRef.current) return;
                lastSpokenRef.current = target;
                speakElement(target);
            }, 420);
        };

        const onMouseOut = () => {
            clearTimeout(hoverTimerRef.current);
        };

        const onClick = (e) => {
            if (!voiceModeRef.current) return;
            const target = findReadableTarget(e.target);
            if (!target || target.id === 'a11yBtnVoiceMode' || target.getAttribute('data-profile') === 'tunanetra') {
                return;
            }
            lastSpokenRef.current = target;
            speakElement(target);
        };

        const onFocusIn = (e) => {
            if (!voiceModeRef.current) return;
            const target = findReadableTarget(e.target);
            if (!target || target === lastSpokenRef.current) return;
            lastSpokenRef.current = target;
            speakElement(target);
        };

        document.addEventListener('mouseover', onMouseOver);
        document.addEventListener('mouseout', onMouseOut);
        document.addEventListener('click', onClick, true);
        document.addEventListener('focusin', onFocusIn);

        return () => {
            clearTimeout(hoverTimerRef.current);
            document.removeEventListener('mouseover', onMouseOver);
            document.removeEventListener('mouseout', onMouseOut);
            document.removeEventListener('click', onClick, true);
            document.removeEventListener('focusin', onFocusIn);
        };
    }, [speakElement]);

    const activeCount =
        (prefs.voiceMode ? 1 : 0) +
        (prefs.textSize > 0 ? 1 : 0) +
        (prefs.lineHeight > 0 ? 1 : 0) +
        (prefs.textAlign !== 'default' ? 1 : 0) +
        (prefs.readableFont ? 1 : 0) +
        (prefs.highContrast ? 1 : 0) +
        (prefs.grayscale ? 1 : 0) +
        (prefs.hideImages ? 1 : 0) +
        (prefs.pauseAnimations ? 1 : 0) +
        (prefs.highlightLinks ? 1 : 0) +
        (prefs.bigCursor ? 1 : 0);

    const applyProfile = (profileKey) => {
        setPrefs((prev) => {
            if (prev.activeProfile === profileKey) {
                stopSpeech();
                return { ...DEFAULT_STATE };
            }
            const next = { ...DEFAULT_STATE, ...PROFILES[profileKey], activeProfile: profileKey };
            if (!next.voiceMode) stopSpeech();
            return next;
        });
    };

    const updateManual = (updater) => {
        setPrefs((prev) => {
            const next = updater({ ...prev, activeProfile: null });
            if (!next.voiceMode) stopSpeech();
            return next;
        });
    };

    const resetAll = () => {
        stopSpeech();
        setPrefs({ ...DEFAULT_STATE });
    };

    return (
        <div id="a11y-widget-root" aria-label="Widget Aksesibilitas">
            <button
                ref={triggerRef}
                type="button"
                id="a11yTriggerBtn"
                className="a11y-trigger-btn"
                aria-label="Menu Aksesibilitas"
                aria-expanded={panelOpen}
                aria-controls="a11yPanel"
                title="Menu Aksesibilitas (CTRL+U)"
                onClick={() => setPanelOpen((prev) => !prev)}
            >
                <i className="bi bi-universal-access" aria-hidden="true" />
                {activeCount > 0 && (
                    <span id="a11yActiveCountBadge" className="a11y-trigger-badge is-visible" aria-hidden="true">
                        {activeCount}
                    </span>
                )}
            </button>

            <section
                ref={panelRef}
                id="a11yPanel"
                className={`a11y-panel${panelOpen ? ' is-open' : ''}`}
                role="dialog"
                aria-modal="false"
                aria-labelledby="a11yPanelTitle"
                aria-hidden={!panelOpen}
            >
                <header className="a11y-panel-header">
                    <h2 id="a11yPanelTitle" className="a11y-header-title">
                        <span className="a11y-header-icon" aria-hidden="true">
                            <i className="bi bi-universal-access" />
                        </span>
                        <span>Aksesibilitas</span>
                    </h2>
                    <div className="a11y-header-actions">
                        <button
                            type="button"
                            id="a11yResetBtn"
                            className="a11y-icon-btn"
                            aria-label="Reset semua pengaturan aksesibilitas"
                            title="Reset Pengaturan"
                            onClick={resetAll}
                        >
                            <i className="bi bi-arrow-counterclockwise" aria-hidden="true" />
                        </button>
                        <span className="a11y-header-divider" aria-hidden="true" />
                        <button
                            type="button"
                            id="a11yCloseBtn"
                            className="a11y-icon-btn"
                            aria-label="Tutup menu aksesibilitas"
                            title="Tutup"
                            onClick={() => {
                                setPanelOpen(false);
                                triggerRef.current?.focus();
                            }}
                        >
                            <i className="bi bi-x-lg" aria-hidden="true" />
                        </button>
                    </div>
                </header>

                <div className="a11y-panel-body">
                    <div className="a11y-category-box a11y-profile-box">
                        <button
                            type="button"
                            id="a11yProfileAccordionBtn"
                            className="a11y-accordion-btn"
                            aria-expanded={profileOpen}
                            aria-controls="a11yProfileBody"
                            aria-label="Buka atau tutup pilihan Profil Aksesibilitas"
                            onClick={() => setProfileOpen((prev) => !prev)}
                        >
                            <span className="a11y-accordion-left">
                                <span className="a11y-accordion-icon" aria-hidden="true">
                                    <i className="bi bi-person-check-fill" />
                                </span>
                                <span>Profil Aksesibilitas</span>
                            </span>
                            <i
                                id="a11yProfileChevron"
                                className={`bi bi-chevron-down a11y-accordion-chevron${profileOpen ? ' is-open' : ''}`}
                                aria-hidden="true"
                            />
                        </button>

                        <div id="a11yProfileBody" className="a11y-accordion-body" hidden={!profileOpen}>
                            <div className="a11y-profile-grid">
                                {[
                                    { key: 'tunanetra', icon: 'bi-volume-up-fill', label: 'Tunanetra / Suara', aria: 'Profil Tunanetra atau Suara: menyalakan Mode Suara dan Sorot Tautan' },
                                    { key: 'low_vision', icon: 'bi-zoom-in', label: 'Low Vision', aria: 'Profil Low Vision: memperbesar teks, font mudah baca, dan kursor besar' },
                                    { key: 'disleksia', icon: 'bi-book-half', label: 'Disleksia & Fokus', aria: 'Profil Disleksia dan Fokus: font mudah baca, tinggi baris, dan jeda animasi' },
                                    { key: 'kontras', icon: 'bi-circle-half', label: 'Kontras Tinggi', aria: 'Profil Kontras Tinggi: mengaktifkan tampilan kontras tinggi' },
                                ].map((profile) => (
                                    <button
                                        key={profile.key}
                                        type="button"
                                        className={`a11y-profile-pill${prefs.activeProfile === profile.key ? ' active' : ''}`}
                                        data-profile={profile.key}
                                        aria-pressed={prefs.activeProfile === profile.key}
                                        aria-label={profile.aria}
                                        onClick={() => applyProfile(profile.key)}
                                    >
                                        <i className={`bi ${profile.icon}`} aria-hidden="true" />
                                        <span>{profile.label}</span>
                                    </button>
                                ))}
                            </div>
                        </div>
                    </div>

                    <div className="a11y-category-box">
                        <div className="a11y-category-title">Text</div>
                        <div className="a11y-options-grid">
                            <button
                                type="button"
                                id="a11yBtnTextSize"
                                className={`a11y-option-card${prefs.textSize > 0 ? ' active' : ''}`}
                                aria-pressed={prefs.textSize > 0}
                                aria-label="Perbesar Teks"
                                onClick={() => updateManual((p) => ({ ...p, textSize: (p.textSize + 1) % 4 }))}
                            >
                                <span className="a11y-option-icon" aria-hidden="true"><i className="bi bi-type" /></span>
                                <span className="a11y-option-text">
                                    <span>Perbesar Teks</span>
                                    <span id="a11yTextSizeLabel" className="a11y-option-sub">{TEXT_SIZE_LABELS[prefs.textSize]}</span>
                                    <span id="a11yTextSizeDots" className="a11y-level-dots" aria-hidden="true">
                                        {[0, 1, 2].map((idx) => (
                                            <span key={idx} className={idx < prefs.textSize ? 'filled' : ''} />
                                        ))}
                                    </span>
                                </span>
                            </button>

                            <button
                                type="button"
                                id="a11yBtnLineHeight"
                                className={`a11y-option-card${prefs.lineHeight > 0 ? ' active' : ''}`}
                                aria-pressed={prefs.lineHeight > 0}
                                aria-label="Tinggi Baris"
                                onClick={() => updateManual((p) => ({ ...p, lineHeight: (p.lineHeight + 1) % 3 }))}
                            >
                                <span className="a11y-option-icon" aria-hidden="true"><i className="bi bi-arrows-expand" /></span>
                                <span className="a11y-option-text">
                                    <span>Tinggi Baris</span>
                                    <span id="a11yLineHeightLabel" className="a11y-option-sub">{LINE_HEIGHT_LABELS[prefs.lineHeight]}</span>
                                    <span id="a11yLineHeightDots" className="a11y-level-dots" aria-hidden="true">
                                        {[0, 1].map((idx) => (
                                            <span key={idx} className={idx < prefs.lineHeight ? 'filled' : ''} />
                                        ))}
                                    </span>
                                </span>
                            </button>

                            <button
                                type="button"
                                id="a11yBtnTextAlign"
                                className={`a11y-option-card${prefs.textAlign !== 'default' ? ' active' : ''}`}
                                aria-pressed={prefs.textAlign !== 'default'}
                                aria-label="Perataan Teks"
                                onClick={() =>
                                    updateManual((p) => ({
                                        ...p,
                                        textAlign: ALIGN_ORDER[(ALIGN_ORDER.indexOf(p.textAlign) + 1) % ALIGN_ORDER.length],
                                    }))
                                }
                            >
                                <span className="a11y-option-icon" aria-hidden="true"><i className="bi bi-text-left" /></span>
                                <span className="a11y-option-text">
                                    <span>Perataan Teks</span>
                                    <span id="a11yTextAlignLabel" className="a11y-option-sub">{ALIGN_LABELS[prefs.textAlign]}</span>
                                    <span id="a11yTextAlignDots" className="a11y-level-dots" aria-hidden="true">
                                        {[0, 1, 2].map((idx) => (
                                            <span key={idx} className={idx < ALIGN_ORDER.indexOf(prefs.textAlign) ? 'filled' : ''} />
                                        ))}
                                    </span>
                                </span>
                            </button>

                            <button
                                type="button"
                                id="a11yBtnReadableFont"
                                className={`a11y-option-card${prefs.readableFont ? ' active' : ''}`}
                                aria-pressed={prefs.readableFont}
                                aria-label="Font Mudah Baca"
                                onClick={() => updateManual((p) => ({ ...p, readableFont: !p.readableFont }))}
                            >
                                <span className="a11y-option-icon" aria-hidden="true"><i className="bi bi-fonts" /></span>
                                <span className="a11y-option-text">
                                    <span>Font Mudah Baca</span>
                                    <span className="a11y-option-sub">Sans-Serif Tegas</span>
                                </span>
                            </button>
                        </div>
                    </div>

                    <div className="a11y-category-box">
                        <div className="a11y-category-title">Visual &amp; Orientasi</div>
                        <div className="a11y-options-grid">
                            <button
                                type="button"
                                id="a11yBtnVoiceMode"
                                className={`a11y-option-card a11y-span-2${prefs.voiceMode ? ' active' : ''}`}
                                aria-pressed={prefs.voiceMode}
                                aria-label="Mode Suara: Baca Teks dan Tombol"
                                onClick={() => updateManual((p) => ({ ...p, voiceMode: !p.voiceMode }))}
                            >
                                <span className="a11y-option-icon" aria-hidden="true"><i className="bi bi-volume-up-fill" /></span>
                                <span className="a11y-option-text">
                                    <span>Mode Suara</span>
                                    <span className="a11y-option-sub">Baca Teks &amp; Tombol</span>
                                </span>
                            </button>

                            {[
                                { id: 'a11yBtnContrast', key: 'highContrast', icon: 'bi-circle-half', label: 'Kontras Tinggi', sub: 'Gelap & Kuning' },
                                { id: 'a11yBtnGrayscale', key: 'grayscale', icon: 'bi-droplet-half', label: 'Skala Abu-abu', sub: 'Hitam Putih' },
                                { id: 'a11yBtnHideImages', key: 'hideImages', icon: 'bi-eye-slash', label: 'Sembunyikan Gambar', sub: 'Tampilkan Alt Teks' },
                                { id: 'a11yBtnPauseAnim', key: 'pauseAnimations', icon: 'bi-pause-circle', label: 'Jeda Animasi', sub: 'Bekukan Gerakan' },
                                { id: 'a11yBtnHighlightLinks', key: 'highlightLinks', icon: 'bi-link-45deg', label: 'Sorot Tautan', sub: 'Garis Sorot Kuning' },
                                { id: 'a11yBtnBigCursor', key: 'bigCursor', icon: 'bi-cursor-fill', label: 'Kursor Besar', sub: 'Ukuran Diperbesar' },
                            ].map((opt) => (
                                <button
                                    key={opt.id}
                                    type="button"
                                    id={opt.id}
                                    className={`a11y-option-card${prefs[opt.key] ? ' active' : ''}`}
                                    aria-pressed={Boolean(prefs[opt.key])}
                                    aria-label={opt.label}
                                    onClick={() => updateManual((p) => ({ ...p, [opt.key]: !p[opt.key] }))}
                                >
                                    <span className="a11y-option-icon" aria-hidden="true"><i className={`bi ${opt.icon}`} /></span>
                                    <span className="a11y-option-text">
                                        <span>{opt.label}</span>
                                        <span className="a11y-option-sub">{opt.sub}</span>
                                    </span>
                                </button>
                            ))}
                        </div>
                    </div>
                </div>

                <footer className="a11y-panel-footer">
                    <span>Layanan Inklusif</span>
                    <span>Bapenda Kalsel &bull; IPSIPD</span>
                </footer>
            </section>
        </div>
    );
}
