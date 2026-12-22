/**
 * Portal Bapenda Kalsel - Accessibility Widget Controller
 * Includes CTRL+U shortcut, Profil Aksesibilitas presets, Mode Suara (id-ID), & Visual/Text tools
 */
(function () {
    'use strict';

    const STORAGE_KEY = 'bapenda_a11y_prefs_v1';

    const DEFAULT_STATE = {
        activeProfile: null, // 'tunanetra' | 'low_vision' | 'disleksia' | 'kontras' | null
        voiceMode: false,
        textSize: 0, // 0: Normal, 1: 110%, 2: 125%, 3: 140%
        lineHeight: 0, // 0: Normal, 1: 1.85, 2: 2.2
        textAlign: 'default', // default | left | center | right
        readableFont: false,
        highContrast: false,
        grayscale: false,
        hideImages: false,
        pauseAnimations: false,
        highlightLinks: false,
        bigCursor: false,
    };

    const PROFILES = {
        tunanetra: {
            voiceMode: true,
            highlightLinks: true,
        },
        low_vision: {
            textSize: 2,
            readableFont: true,
            bigCursor: true,
        },
        disleksia: {
            readableFont: true,
            lineHeight: 2,
            pauseAnimations: true,
        },
        kontras: {
            highContrast: true,
        },
    };

    let state = loadState();
    let hoverTimer = null;
    let lastSpokenElement = null;
    let indonesianVoice = null;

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
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) return { ...DEFAULT_STATE };
            const parsed = JSON.parse(raw);
            if (parsed && typeof parsed === 'object' && typeof parsed.voiceOver === 'boolean' && typeof parsed.voiceMode === 'undefined') {
                parsed.voiceMode = parsed.voiceOver;
                delete parsed.voiceOver;
            }
            return { ...DEFAULT_STATE, ...parsed };
        } catch (e) {
            return { ...DEFAULT_STATE };
        }
    }

    function saveState() {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
        } catch (e) {}
    }

    /* ======================================================================
       MODE SUARA (TEXT-TO-SPEECH id-ID)
       ====================================================================== */
    function selectIndonesianVoice() {
        if (!('speechSynthesis' in window)) return null;
        const voices = window.speechSynthesis.getVoices() || [];
        if (!voices.length) return null;

        const exactId = voices.filter((v) => (v.lang || '').toLowerCase().replace('_', '-') === 'id-id');
        if (exactId.length > 0) {
            const preferred = exactId.find((v) => {
                const n = (v.name || '').toLowerCase();
                return n.includes('google') || n.includes('gadis') || n.includes('andika') || n.includes('ardi') || n.includes('natural');
            });
            indonesianVoice = preferred || exactId[0];
            return indonesianVoice;
        }

        const partialId = voices.find((v) => {
            const l = (v.lang || '').toLowerCase();
            const n = (v.name || '').toLowerCase();
            return l.startsWith('id') || n.includes('indonesia');
        });
        if (partialId) {
            indonesianVoice = partialId;
            return indonesianVoice;
        }
        return null;
    }

    if ('speechSynthesis' in window) {
        selectIndonesianVoice();
        if (typeof window.speechSynthesis.addEventListener === 'function') {
            window.speechSynthesis.addEventListener('voiceschanged', selectIndonesianVoice);
        } else {
            window.speechSynthesis.onvoiceschanged = selectIndonesianVoice;
        }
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

    function clearSpeakingHighlight() {
        document.querySelectorAll('.a11y-tts-speaking').forEach((el) => {
            el.classList.remove('a11y-tts-speaking');
        });
    }

    function stopSpeech() {
        clearSpeakingHighlight();
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }
    }

    function speakText(text) {
        const cleaned = normalizeSpokenText(text);
        if (!cleaned || !('speechSynthesis' in window)) return;

        try {
            window.speechSynthesis.cancel();
            const voice = indonesianVoice || selectIndonesianVoice();
            const utterance = new SpeechSynthesisUtterance(cleaned);
            utterance.lang = 'id-ID';
            utterance.rate = 0.95;
            utterance.pitch = 1.0;
            if (voice) {
                utterance.voice = voice;
            }
            utterance.onend = clearSpeakingHighlight;
            utterance.onerror = clearSpeakingHighlight;
            window.speechSynthesis.speak(utterance);
        } catch (e) {}
    }

    function extractReadableText(el) {
        if (!el) return '';
        if (el.tagName === 'IMG') {
            return normalizeSpokenText(el.getAttribute('alt') || 'Gambar ilustrasi');
        }
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA' || el.tagName === 'SELECT') {
            const id = el.getAttribute('id');
            let lblText = '';
            if (id) {
                const lbl = document.querySelector(`label[for="${CSS.escape(id)}"]`);
                if (lbl) lblText = lbl.innerText.trim();
            }
            const ph = el.getAttribute('placeholder') || '';
            return normalizeSpokenText(lblText || ph || 'Kolom isian');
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

    function speakElement(el) {
        const txt = extractReadableText(el);
        if (!txt) return;
        clearSpeakingHighlight();
        if (!el.closest('#a11y-widget-root')) {
            el.classList.add('a11y-tts-speaking');
        }
        speakText(txt);
    }

    /* ======================================================================
       DOM ACCESSIBILITY EFFECTS & PROFILE SYNC
       ====================================================================== */
    function escapeHtml(str) {
        return str
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function syncHideImages() {
        const shell = document.getElementById('bpd-page-shell');
        if (!shell) return;

        shell.querySelectorAll('.a11y-alt-placeholder').forEach((el) => el.remove());

        if (state.hideImages) {
            shell.querySelectorAll('img').forEach((img) => {
                const alt = (img.getAttribute('alt') || '').trim();
                const label = alt ? `Gambar: ${alt}` : 'Gambar disembunyikan';
                const placeholder = document.createElement('span');
                placeholder.className = 'a11y-alt-placeholder';
                placeholder.innerHTML = `<i class="bi bi-image-alt" aria-hidden="true"></i> <span>${escapeHtml(label)}</span>`;
                img.insertAdjacentElement('afterend', placeholder);
            });
        }
    }

    function syncCarouselAutoplay() {
        const carouselEl = document.getElementById('heroBannerCarousel');
        if (!carouselEl || typeof bootstrap === 'undefined' || !bootstrap.Carousel) return;

        const instance = bootstrap.Carousel.getOrCreateInstance(carouselEl);
        if (state.pauseAnimations) {
            instance.pause();
        } else {
            instance.cycle();
        }
    }

    function applyStateToDOM() {
        const html = document.documentElement;

        html.classList.remove('a11y-text-1', 'a11y-text-2', 'a11y-text-3');
        if (state.textSize > 0) html.classList.add(`a11y-text-${state.textSize}`);

        html.classList.remove('a11y-lh-1', 'a11y-lh-2');
        if (state.lineHeight > 0) html.classList.add(`a11y-lh-${state.lineHeight}`);

        html.classList.remove('a11y-align-left', 'a11y-align-center', 'a11y-align-right');
        if (state.textAlign !== 'default') html.classList.add(`a11y-align-${state.textAlign}`);

        html.classList.toggle('a11y-readable-font', Boolean(state.readableFont));
        html.classList.toggle('a11y-high-contrast', Boolean(state.highContrast));
        html.classList.toggle('a11y-grayscale', Boolean(state.grayscale));
        html.classList.toggle('a11y-hide-images', Boolean(state.hideImages));
        html.classList.toggle('a11y-pause-animations', Boolean(state.pauseAnimations));
        html.classList.toggle('a11y-highlight-links', Boolean(state.highlightLinks));
        html.classList.toggle('a11y-big-cursor', Boolean(state.bigCursor));

        syncHideImages();
        syncCarouselAutoplay();
        updateUI();
    }

    function updateDots(containerId, level) {
        const el = document.getElementById(containerId);
        if (!el) return;
        el.querySelectorAll('span').forEach((dot, idx) => {
            dot.classList.toggle('filled', idx < level);
        });
    }

    function countActiveFeatures() {
        let count = 0;
        if (state.voiceMode) count++;
        if (state.textSize > 0) count++;
        if (state.lineHeight > 0) count++;
        if (state.textAlign !== 'default') count++;
        if (state.readableFont) count++;
        if (state.highContrast) count++;
        if (state.grayscale) count++;
        if (state.hideImages) count++;
        if (state.pauseAnimations) count++;
        if (state.highlightLinks) count++;
        if (state.bigCursor) count++;
        return count;
    }

    function updateUI() {
        const setActive = (id, isActive) => {
            const btn = document.getElementById(id);
            if (!btn) return;
            btn.classList.toggle('active', Boolean(isActive));
            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        };

        setActive('a11yBtnVoiceMode', state.voiceMode);
        setActive('a11yBtnTextSize', state.textSize > 0);
        setActive('a11yBtnLineHeight', state.lineHeight > 0);
        setActive('a11yBtnTextAlign', state.textAlign !== 'default');
        setActive('a11yBtnReadableFont', state.readableFont);
        setActive('a11yBtnContrast', state.highContrast);
        setActive('a11yBtnGrayscale', state.grayscale);
        setActive('a11yBtnHideImages', state.hideImages);
        setActive('a11yBtnPauseAnim', state.pauseAnimations);
        setActive('a11yBtnHighlightLinks', state.highlightLinks);
        setActive('a11yBtnBigCursor', state.bigCursor);

        // Sync preset pills
        document.querySelectorAll('.a11y-profile-pill').forEach((pill) => {
            const isActive = pill.getAttribute('data-profile') === state.activeProfile;
            pill.classList.toggle('active', isActive);
            pill.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });

        const textSizeSub = document.getElementById('a11yTextSizeLabel');
        if (textSizeSub) textSizeSub.textContent = TEXT_SIZE_LABELS[state.textSize] || 'Normal';
        updateDots('a11yTextSizeDots', state.textSize);

        const lhSub = document.getElementById('a11yLineHeightLabel');
        if (lhSub) lhSub.textContent = LINE_HEIGHT_LABELS[state.lineHeight] || 'Normal';
        updateDots('a11yLineHeightDots', state.lineHeight);

        const alignSub = document.getElementById('a11yTextAlignLabel');
        if (alignSub) alignSub.textContent = ALIGN_LABELS[state.textAlign] || 'Default';
        updateDots('a11yTextAlignDots', ALIGN_ORDER.indexOf(state.textAlign));

        const activeCount = countActiveFeatures();
        const badge = document.getElementById('a11yActiveCountBadge');
        if (badge) {
            badge.textContent = String(activeCount);
            badge.classList.toggle('visible', activeCount > 0);
        }
    }

    function applyProfilePreset(profileKey) {
        if (state.activeProfile === profileKey) {
            state = { ...DEFAULT_STATE };
            stopSpeech();
        } else if (PROFILES[profileKey]) {
            state = { ...DEFAULT_STATE, ...PROFILES[profileKey], activeProfile: profileKey };
            if (state.voiceMode) {
                speakText('Mode suara diaktifkan. Klik atau arahkan ke tombol untuk mendengarkan.');
            } else {
                stopSpeech();
            }
        }
        saveState();
        applyStateToDOM();
    }

    function clearActiveProfileIfManualChanged() {
        if (state.activeProfile) {
            state.activeProfile = null;
        }
    }

    /* ======================================================================
       EVENTS & KEYBOARD SHORTCUT (CTRL + U)
       ====================================================================== */
    function initEvents() {
        const triggerBtn = document.getElementById('a11yTriggerBtn');
        const panel = document.getElementById('a11yPanel');
        const closeBtn = document.getElementById('a11yCloseBtn');
        const resetBtn = document.getElementById('a11yResetBtn');
        const accBtn = document.getElementById('a11yProfileAccordionBtn');
        const accBody = document.getElementById('a11yProfileBody');

        if (!triggerBtn || !panel) return;

        function togglePanel(forceOpen) {
            const shouldOpen = typeof forceOpen === 'boolean' ? forceOpen : !panel.classList.contains('open');
            panel.classList.toggle('open', shouldOpen);
            panel.setAttribute('aria-hidden', shouldOpen ? 'false' : 'true');
            triggerBtn.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
            if (shouldOpen) {
                const focusTarget = accBtn || panel.querySelector('.a11y-option-card');
                if (focusTarget) setTimeout(() => focusTarget.focus(), 100);
            } else {
                triggerBtn.focus();
            }
        }

        triggerBtn.addEventListener('click', () => togglePanel());
        closeBtn?.addEventListener('click', () => togglePanel(false));

        // Keyboard shortcuts: CTRL+U toggles panel, Escape closes panel
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key && e.key.toLowerCase() === 'u') {
                e.preventDefault();
                togglePanel();
                return;
            }
            if (e.key === 'Escape' && panel.classList.contains('open')) {
                togglePanel(false);
            }
        });

        // Profil Aksesibilitas Accordion toggle
        accBtn?.addEventListener('click', () => {
            const expanded = accBtn.getAttribute('aria-expanded') === 'true';
            accBtn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            if (accBody) accBody.hidden = expanded;
        });

        // Profil Preset Pills
        document.querySelectorAll('.a11y-profile-pill').forEach((pill) => {
            pill.addEventListener('click', () => {
                applyProfilePreset(pill.getAttribute('data-profile'));
            });
        });

        // Reset button
        resetBtn?.addEventListener('click', () => {
            state = { ...DEFAULT_STATE };
            try {
                localStorage.removeItem(STORAGE_KEY);
            } catch (e) {}
            stopSpeech();
            applyStateToDOM();
        });

        // Mode Suara card
        document.getElementById('a11yBtnVoiceMode')?.addEventListener('click', () => {
            clearActiveProfileIfManualChanged();
            state.voiceMode = !state.voiceMode;
            saveState();
            applyStateToDOM();

            if (state.voiceMode) {
                speakText('Mode suara diaktifkan. Klik atau arahkan ke tombol untuk mendengarkan.');
            } else {
                stopSpeech();
            }
        });

        // Text & Visual cards
        document.getElementById('a11yBtnTextSize')?.addEventListener('click', () => {
            clearActiveProfileIfManualChanged();
            state.textSize = (state.textSize + 1) % 4;
            saveState();
            applyStateToDOM();
        });

        document.getElementById('a11yBtnLineHeight')?.addEventListener('click', () => {
            clearActiveProfileIfManualChanged();
            state.lineHeight = (state.lineHeight + 1) % 3;
            saveState();
            applyStateToDOM();
        });

        document.getElementById('a11yBtnTextAlign')?.addEventListener('click', () => {
            clearActiveProfileIfManualChanged();
            const idx = ALIGN_ORDER.indexOf(state.textAlign);
            state.textAlign = ALIGN_ORDER[(idx + 1) % ALIGN_ORDER.length];
            saveState();
            applyStateToDOM();
        });

        document.getElementById('a11yBtnReadableFont')?.addEventListener('click', () => {
            clearActiveProfileIfManualChanged();
            state.readableFont = !state.readableFont;
            saveState();
            applyStateToDOM();
        });

        document.getElementById('a11yBtnContrast')?.addEventListener('click', () => {
            clearActiveProfileIfManualChanged();
            state.highContrast = !state.highContrast;
            saveState();
            applyStateToDOM();
        });

        document.getElementById('a11yBtnGrayscale')?.addEventListener('click', () => {
            clearActiveProfileIfManualChanged();
            state.grayscale = !state.grayscale;
            saveState();
            applyStateToDOM();
        });

        document.getElementById('a11yBtnHideImages')?.addEventListener('click', () => {
            clearActiveProfileIfManualChanged();
            state.hideImages = !state.hideImages;
            saveState();
            applyStateToDOM();
        });

        document.getElementById('a11yBtnPauseAnim')?.addEventListener('click', () => {
            clearActiveProfileIfManualChanged();
            state.pauseAnimations = !state.pauseAnimations;
            saveState();
            applyStateToDOM();
        });

        document.getElementById('a11yBtnHighlightLinks')?.addEventListener('click', () => {
            clearActiveProfileIfManualChanged();
            state.highlightLinks = !state.highlightLinks;
            saveState();
            applyStateToDOM();
        });

        document.getElementById('a11yBtnBigCursor')?.addEventListener('click', () => {
            clearActiveProfileIfManualChanged();
            state.bigCursor = !state.bigCursor;
            saveState();
            applyStateToDOM();
        });

        // Mode Suara listeners (hover debounce + click + focusin)
        document.addEventListener('mouseover', (e) => {
            if (!state.voiceMode) return;
            const target = findReadableTarget(e.target);
            if (!target || target === lastSpokenElement) return;

            clearTimeout(hoverTimer);
            hoverTimer = setTimeout(() => {
                if (!state.voiceMode) return;
                lastSpokenElement = target;
                speakElement(target);
            }, 420);
        });

        document.addEventListener('mouseout', () => {
            clearTimeout(hoverTimer);
        });

        document.addEventListener('click', (e) => {
            if (!state.voiceMode) return;
            const target = findReadableTarget(e.target);
            if (!target || target.id === 'a11yBtnVoiceMode' || target.getAttribute('data-profile') === 'tunanetra') {
                return;
            }
            lastSpokenElement = target;
            speakElement(target);
        }, true);

        document.addEventListener('focusin', (e) => {
            if (!state.voiceMode) return;
            const target = findReadableTarget(e.target);
            if (!target || target === lastSpokenElement) return;
            lastSpokenElement = target;
            speakElement(target);
        });
    }

    window.BapendaA11y = {
        isVoiceModeActive: () => Boolean(state.voiceMode),
    };

    document.addEventListener('DOMContentLoaded', () => {
        applyStateToDOM();
        initEvents();
    });
})();
