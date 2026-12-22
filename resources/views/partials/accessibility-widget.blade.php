{{-- Floating Accessibility Widget (Portal Bapenda Kalsel) --}}
<div id="a11y-widget-root" aria-label="Widget Aksesibilitas">
    {{-- Floating Trigger Button --}}
    <button
        type="button"
        id="a11yTriggerBtn"
        class="a11y-trigger-btn"
        aria-label="Menu Aksesibilitas"
        aria-expanded="false"
        aria-controls="a11yPanel"
        title="Menu Aksesibilitas (CTRL+U)">
        <i class="bi bi-universal-access" aria-hidden="true"></i>
        <span id="a11yActiveCountBadge" class="a11y-trigger-badge" aria-hidden="true">0</span>
    </button>

    {{-- Floating Drawer / Panel --}}
    <section
        id="a11yPanel"
        class="a11y-panel"
        role="dialog"
        aria-modal="false"
        aria-labelledby="a11yPanelTitle"
        aria-hidden="true">

        {{-- Royal Blue Header --}}
        <header class="a11y-panel-header">
            <h2 id="a11yPanelTitle" class="a11y-header-title">
                <span class="a11y-header-icon" aria-hidden="true">
                    <i class="bi bi-universal-access"></i>
                </span>
                <span>Aksesibilitas</span>
            </h2>
            <div class="a11y-header-actions">
                <button
                    type="button"
                    id="a11yResetBtn"
                    class="a11y-icon-btn"
                    aria-label="Reset semua pengaturan aksesibilitas"
                    title="Reset Pengaturan">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                </button>
                <span class="a11y-header-divider" aria-hidden="true"></span>
                <button
                    type="button"
                    id="a11yCloseBtn"
                    class="a11y-icon-btn"
                    aria-label="Tutup menu aksesibilitas"
                    title="Tutup">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>
        </header>

        {{-- Body Categories --}}
        <div class="a11y-panel-body">

            {{-- Blok 1: Profil Aksesibilitas (Accordion) --}}
            <div class="a11y-category-box a11y-profile-box">
                <button
                    type="button"
                    id="a11yProfileAccordionBtn"
                    class="a11y-accordion-btn"
                    aria-expanded="false"
                    aria-controls="a11yProfileBody"
                    aria-label="Buka atau tutup pilihan Profil Aksesibilitas">
                    <span class="a11y-accordion-left">
                        <span class="a11y-accordion-icon" aria-hidden="true">
                            <i class="bi bi-person-check-fill"></i>
                        </span>
                        <span>Profil Aksesibilitas</span>
                    </span>
                    <i id="a11yProfileChevron" class="bi bi-chevron-down a11y-accordion-chevron" aria-hidden="true"></i>
                </button>

                <div id="a11yProfileBody" class="a11y-accordion-body" hidden>
                    <div class="a11y-profile-grid">
                        <button
                            type="button"
                            class="a11y-profile-pill"
                            data-profile="tunanetra"
                            aria-pressed="false"
                            aria-label="Profil Tunanetra atau Suara: menyalakan Mode Suara dan Sorot Tautan">
                            <i class="bi bi-volume-up-fill" aria-hidden="true"></i>
                            <span>Tunanetra / Suara</span>
                        </button>
                        <button
                            type="button"
                            class="a11y-profile-pill"
                            data-profile="low_vision"
                            aria-pressed="false"
                            aria-label="Profil Low Vision: memperbesar teks, font mudah baca, dan kursor besar">
                            <i class="bi bi-zoom-in" aria-hidden="true"></i>
                            <span>Low Vision</span>
                        </button>
                        <button
                            type="button"
                            class="a11y-profile-pill"
                            data-profile="disleksia"
                            aria-pressed="false"
                            aria-label="Profil Disleksia dan Fokus: font mudah baca, tinggi baris, dan jeda animasi">
                            <i class="bi bi-book-half" aria-hidden="true"></i>
                            <span>Disleksia &amp; Fokus</span>
                        </button>
                        <button
                            type="button"
                            class="a11y-profile-pill"
                            data-profile="kontras"
                            aria-pressed="false"
                            aria-label="Profil Kontras Tinggi: mengaktifkan tampilan kontras tinggi">
                            <i class="bi bi-circle-half" aria-hidden="true"></i>
                            <span>Kontras Tinggi</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Blok 2: Text (Pengaturan Teks) --}}
            <div class="a11y-category-box">
                <div class="a11y-category-title">Text</div>
                <div class="a11y-options-grid">
                    <button
                        type="button"
                        id="a11yBtnTextSize"
                        class="a11y-option-card"
                        aria-pressed="false"
                        aria-label="Perbesar Teks">
                        <span class="a11y-option-icon" aria-hidden="true"><i class="bi bi-type"></i></span>
                        <span class="a11y-option-text">
                            <span>Perbesar Teks</span>
                            <span id="a11yTextSizeLabel" class="a11y-option-sub">Normal</span>
                            <span id="a11yTextSizeDots" class="a11y-level-dots" aria-hidden="true">
                                <span></span><span></span><span></span>
                            </span>
                        </span>
                    </button>

                    <button
                        type="button"
                        id="a11yBtnLineHeight"
                        class="a11y-option-card"
                        aria-pressed="false"
                        aria-label="Tinggi Baris">
                        <span class="a11y-option-icon" aria-hidden="true"><i class="bi bi-arrows-expand"></i></span>
                        <span class="a11y-option-text">
                            <span>Tinggi Baris</span>
                            <span id="a11yLineHeightLabel" class="a11y-option-sub">Normal</span>
                            <span id="a11yLineHeightDots" class="a11y-level-dots" aria-hidden="true">
                                <span></span><span></span>
                            </span>
                        </span>
                    </button>

                    <button
                        type="button"
                        id="a11yBtnTextAlign"
                        class="a11y-option-card"
                        aria-pressed="false"
                        aria-label="Perataan Teks">
                        <span class="a11y-option-icon" aria-hidden="true"><i class="bi bi-text-left"></i></span>
                        <span class="a11y-option-text">
                            <span>Perataan Teks</span>
                            <span id="a11yTextAlignLabel" class="a11y-option-sub">Default</span>
                            <span id="a11yTextAlignDots" class="a11y-level-dots" aria-hidden="true">
                                <span></span><span></span><span></span>
                            </span>
                        </span>
                    </button>

                    <button
                        type="button"
                        id="a11yBtnReadableFont"
                        class="a11y-option-card"
                        aria-pressed="false"
                        aria-label="Font Mudah Baca">
                        <span class="a11y-option-icon" aria-hidden="true"><i class="bi bi-fonts"></i></span>
                        <span class="a11y-option-text">
                            <span>Font Mudah Baca</span>
                            <span class="a11y-option-sub">Sans-Serif Tegas</span>
                        </span>
                    </button>
                </div>
            </div>

            {{-- Blok 3: Visual & Orientasi + Mode Suara --}}
            <div class="a11y-category-box">
                <div class="a11y-category-title">Visual &amp; Orientasi</div>
                <div class="a11y-options-grid">
                    <button
                        type="button"
                        id="a11yBtnVoiceMode"
                        class="a11y-option-card a11y-span-2"
                        aria-pressed="false"
                        aria-label="Mode Suara: Baca Teks dan Tombol">
                        <span class="a11y-option-icon" aria-hidden="true"><i class="bi bi-volume-up-fill"></i></span>
                        <span class="a11y-option-text">
                            <span>Mode Suara</span>
                            <span class="a11y-option-sub">Baca Teks &amp; Tombol</span>
                        </span>
                    </button>

                    <button
                        type="button"
                        id="a11yBtnContrast"
                        class="a11y-option-card"
                        aria-pressed="false"
                        aria-label="Kontras Tinggi">
                        <span class="a11y-option-icon" aria-hidden="true"><i class="bi bi-circle-half"></i></span>
                        <span class="a11y-option-text">
                            <span>Kontras Tinggi</span>
                            <span class="a11y-option-sub">Gelap &amp; Kuning</span>
                        </span>
                    </button>

                    <button
                        type="button"
                        id="a11yBtnGrayscale"
                        class="a11y-option-card"
                        aria-pressed="false"
                        aria-label="Skala Abu-abu">
                        <span class="a11y-option-icon" aria-hidden="true"><i class="bi bi-droplet-half"></i></span>
                        <span class="a11y-option-text">
                            <span>Skala Abu-abu</span>
                            <span class="a11y-option-sub">Hitam Putih</span>
                        </span>
                    </button>

                    <button
                        type="button"
                        id="a11yBtnHideImages"
                        class="a11y-option-card"
                        aria-pressed="false"
                        aria-label="Sembunyikan Gambar">
                        <span class="a11y-option-icon" aria-hidden="true"><i class="bi bi-eye-slash"></i></span>
                        <span class="a11y-option-text">
                            <span>Sembunyikan Gambar</span>
                            <span class="a11y-option-sub">Tampilkan Alt Teks</span>
                        </span>
                    </button>

                    <button
                        type="button"
                        id="a11yBtnPauseAnim"
                        class="a11y-option-card"
                        aria-pressed="false"
                        aria-label="Jeda Animasi">
                        <span class="a11y-option-icon" aria-hidden="true"><i class="bi bi-pause-circle"></i></span>
                        <span class="a11y-option-text">
                            <span>Jeda Animasi</span>
                            <span class="a11y-option-sub">Bekukan Gerakan</span>
                        </span>
                    </button>

                    <button
                        type="button"
                        id="a11yBtnHighlightLinks"
                        class="a11y-option-card"
                        aria-pressed="false"
                        aria-label="Sorot Tautan">
                        <span class="a11y-option-icon" aria-hidden="true"><i class="bi bi-link-45deg"></i></span>
                        <span class="a11y-option-text">
                            <span>Sorot Tautan</span>
                            <span class="a11y-option-sub">Garis Sorot Kuning</span>
                        </span>
                    </button>

                    <button
                        type="button"
                        id="a11yBtnBigCursor"
                        class="a11y-option-card"
                        aria-pressed="false"
                        aria-label="Kursor Besar">
                        <span class="a11y-option-icon" aria-hidden="true"><i class="bi bi-cursor-fill"></i></span>
                        <span class="a11y-option-text">
                            <span>Kursor Besar</span>
                            <span class="a11y-option-sub">Ukuran Diperbesar</span>
                        </span>
                    </button>
                </div>
            </div>

        </div>

        {{-- Footer Strip --}}
        <footer class="a11y-panel-footer">
            <span>Layanan Inklusif</span>
            <span>Bapenda Kalsel &bull; IPSIPD</span>
        </footer>
    </section>
</div>
