<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - Portal Bapenda Provinsi Kalimantan Selatan</title>
    <link rel="icon" href="{{ asset('assets/images/logo-bapenda.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/frontend.css') }}?v={{ filemtime(public_path('assets/css/frontend.css')) }}" rel="stylesheet">
    <link href="{{ asset('assets/css/accessibility.css') }}?v={{ filemtime(public_path('assets/css/accessibility.css')) }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    @include('partials.preloader')
    <div id="bpd-page-shell">
    {{-- Top Info Bar --}}
    <div class="bpd-topbar d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-4">
                <span><i class="bi bi-telephone-fill me-1" aria-hidden="true"></i> Telepon: <a href="tel:05115910591" aria-label="Hubungi Call Center Bapenda Kalsel nomor 0511 5910591">(0511) 5910591</a></span>
                <span><i class="bi bi-geo-alt-fill me-1" aria-hidden="true"></i> Kawasan Perkantoran Pemprov Kalsel – Trikora, Banjarbaru</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                    @auth
                    <a href="{{ route('admin.dashboard') }}" class="fw-semibold" aria-label="Buka Dashboard Admin"><i class="bi bi-speedometer2 me-1" aria-hidden="true"></i> Dashboard Admin</a>
                @else
                    <a href="{{ route('login') }}" aria-label="Halaman Login Petugas"><i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> Login Petugas</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Main Navbar & Global Search --}}
    <div class="bpd-nav-wrapper sticky-top">
    <nav class="navbar navbar-expand-lg bpd-navbar" aria-label="Navigasi utama portal Bapenda">
        <div class="container flex-wrap flex-lg-nowrap">
            <a class="navbar-brand d-flex align-items-center me-auto flex-shrink-0" href="{{ route('home') }}" aria-label="Beranda Portal Bapenda Kalimantan Selatan">
                <img src="{{ asset('assets/images/logo-bapenda.png') }}" alt="Logo Bapenda Kalimantan Selatan" class="bpd-navbar-logo">
            </a>

            <button class="btn bpd-nav-search-btn order-lg-last ms-2 me-2 me-lg-0 flex-shrink-0 {{ request()->routeIs('search.index') ? 'active' : '' }}"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#bpdSearchBar"
                    aria-expanded="false"
                    aria-controls="bpdSearchBar"
                    aria-label="Cari di portal">
                <i class="bi bi-search" aria-hidden="true"></i>
            </button>

            <button class="navbar-toggler bpd-hamburger-btn border" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka atau tutup menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto ms-lg-4 align-items-lg-center gap-1 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" aria-label="Beranda">Beranda</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('profil.*') ? 'active' : '' }}"
                           href="#"
                           id="profilDropdown"
                           role="button"
                           data-bs-toggle="dropdown"
                           data-bs-auto-close="outside"
                           aria-expanded="false">
                            Profil
                        </a>
                        <ul class="dropdown-menu bpd-dropdown-menu" aria-labelledby="profilDropdown">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('profil.struktur') ? 'active' : '' }}" href="{{ route('profil.struktur') }}">
                                    Struktur Organisasi
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('profil.tupoksi') ? 'active' : '' }}" href="{{ route('profil.tupoksi') }}">
                                    Tupoksi Bapenda
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('profil.kepala') ? 'active' : '' }}" href="{{ route('profil.kepala') }}">
                                    Kepala Bapenda
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('profil.sekretariat') ? 'active' : '' }}" href="{{ route('profil.sekretariat') }}">
                                    Sekretariat Bapenda
                                </a>
                            </li>
                            <li class="dropdown-submenu">
                                <button type="button"
                                        class="dropdown-item d-flex align-items-center justify-content-between bpd-submenu-toggle {{ request()->routeIs('profil.pppd', 'profil.ppd', 'profil.ipsipd') ? 'active' : '' }}"
                                        aria-expanded="false">
                                    <span>Bidang Kerja</span>
                                    <i class="bi bi-chevron-right small ms-2" aria-hidden="true"></i>
                                </button>
                                <ul class="dropdown-menu bpd-dropdown-menu bpd-submenu-list">
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('profil.pppd') ? 'active' : '' }}" href="{{ route('profil.pppd') }}">
                                            Bidang PPPD
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('profil.ppd') ? 'active' : '' }}" href="{{ route('profil.ppd') }}">
                                            Bidang PPD
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('profil.ipsipd') ? 'active' : '' }}" href="{{ route('profil.ipsipd') }}">
                                            Bidang IPSIPD
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('pajak.*') ? 'active' : '' }}"
                           href="{{ route('pajak.index') }}"
                           id="pajakDropdown"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            Pajak
                        </a>
                        <ul class="dropdown-menu bpd-dropdown-menu bpd-pajak-dropdown" aria-labelledby="pajakDropdown">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('pajak.index') ? 'active' : '' }}" href="{{ route('pajak.index') }}">
                                    <span class="fw-semibold d-block"><i class="bi bi-grid me-2" aria-hidden="true"></i>Ikhtisar Pajak Daerah</span>
                                    <small class="bpd-dropdown-desc">Daftar lengkap 7 jenis pajak provinsi</small>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('pajak.pkb') ? 'active' : '' }}" href="{{ route('pajak.pkb') }}">
                                    <span class="fw-semibold d-block"><i class="bi bi-car-front-fill me-2" aria-hidden="true"></i>Pajak Kendaraan Bermotor (PKB)</span>
                                    <small class="bpd-dropdown-desc">Tarif 1,2% pribadi &amp; 0,5% angkutan umum</small>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('pajak.pbbkb') ? 'active' : '' }}" href="{{ route('pajak.pbbkb') }}">
                                    <span class="fw-semibold d-block"><i class="bi bi-fuel-pump-fill me-2" aria-hidden="true"></i>Pajak Bahan Bakar (PBBKB)</span>
                                    <small class="bpd-dropdown-desc">Tarif 10% atas penyerahan bahan bakar</small>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('pajak.bbnkb') ? 'active' : '' }}" href="{{ route('pajak.bbnkb') }}">
                                    <span class="fw-semibold d-block"><i class="bi bi-arrow-left-right me-2" aria-hidden="true"></i>Bea Balik Nama (BBNKB)</span>
                                    <small class="bpd-dropdown-desc">Tarif 12% penyerahan pertama kendaraan baru</small>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('pajak.alat_berat') ? 'active' : '' }}" href="{{ route('pajak.alat_berat') }}">
                                    <span class="fw-semibold d-block"><i class="bi bi-truck-flatbed me-2" aria-hidden="true"></i>Pajak Alat Berat (PAB)</span>
                                    <small class="bpd-dropdown-desc">Tarif 0,2% dari nilai jual alat berat</small>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('pajak.air_permukaan') ? 'active' : '' }}" href="{{ route('pajak.air_permukaan') }}">
                                    <span class="fw-semibold d-block"><i class="bi bi-droplet-half me-2" aria-hidden="true"></i>Pajak Air Permukaan (PAP)</span>
                                    <small class="bpd-dropdown-desc">Tarif 10% dari Nilai Perolehan Air Permukaan</small>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('pajak.rokok') ? 'active' : '' }}" href="{{ route('pajak.rokok') }}">
                                    <span class="fw-semibold d-block"><i class="bi bi-receipt me-2" aria-hidden="true"></i>Pajak Rokok</span>
                                    <small class="bpd-dropdown-desc">Tarif 10% dari cukai rokok pemerintah</small>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('pajak.opsen_mblb') ? 'active' : '' }}" href="{{ route('pajak.opsen_mblb') }}">
                                    <span class="fw-semibold d-block"><i class="bi bi-layers-half me-2" aria-hidden="true"></i>Opsen Pajak MBLB</span>
                                    <small class="bpd-dropdown-desc">Tarif 25% dari Pajak MBLB terutang</small>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('layanan_samsat.*', 'services.index') ? 'active' : '' }}"
                           href="{{ route('layanan_samsat.show', 'pelayanan-kesamsatan') }}"
                           id="layananSamsatDropdown"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            Layanan Samsat
                        </a>
                        <ul class="dropdown-menu bpd-dropdown-menu" aria-labelledby="layananSamsatDropdown">
                            <li>
                                <a class="dropdown-item {{ request()->route('slug') === 'pelayanan-kesamsatan' ? 'active' : '' }}" href="{{ route('layanan_samsat.show', 'pelayanan-kesamsatan') }}">
                                    Pelayanan Kesamsatan
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->route('slug') === 'samsat-pembantu' ? 'active' : '' }}" href="{{ route('layanan_samsat.show', 'samsat-pembantu') }}">
                                    Samsat Pembantu
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->route('slug') === 'samsat-keliling' ? 'active' : '' }}" href="{{ route('layanan_samsat.show', 'samsat-keliling') }}">
                                    Samsat Keliling
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->route('slug') === 'samsat-mall-pelayanan-publik' ? 'active' : '' }}" href="{{ route('layanan_samsat.show', 'samsat-mall-pelayanan-publik') }}">
                                    Samsat Mall Pelayanan Publik
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->route('slug') === 'warung-samsat-sore-malam' ? 'active' : '' }}" href="{{ route('layanan_samsat.show', 'warung-samsat-sore-malam') }}">
                                    Warung Samsat Sore Malam
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->route('slug') === 'samsat-antar-jemput' ? 'active' : '' }}" href="{{ route('layanan_samsat.show', 'samsat-antar-jemput') }}">
                                    Samsat Antar Jemput
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->route('slug') === 'galuh-samsat' ? 'active' : '' }}" href="{{ route('layanan_samsat.show', 'galuh-samsat') }}">
                                    Galuh Samsat
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->route('slug') === 'kedai-samsat' ? 'active' : '' }}" href="{{ route('layanan_samsat.show', 'kedai-samsat') }}">
                                    Kedai Samsat
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('services.index') ? 'active' : '' }}" href="{{ route('services.index') }}">
                                    Direktori Layanan &amp; Info Pajak
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('layanan_pajak.*') ? 'active' : '' }}"
                           href="{{ route('layanan_pajak.index') }}"
                           id="layananPajakDropdown"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            Layanan Pajak
                        </a>
                        <ul class="dropdown-menu bpd-dropdown-menu bpd-pajak-dropdown" aria-labelledby="layananPajakDropdown">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('layanan_pajak.index') ? 'active' : '' }}" href="{{ route('layanan_pajak.index') }}">
                                    <span class="fw-semibold d-block"><i class="bi bi-grid me-2" aria-hidden="true"></i>Ringkasan Layanan Pajak</span>
                                    <small class="bpd-dropdown-desc">Panduan PAB &amp; PAP Provinsi Kalsel</small>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('layanan_pajak.alat_berat') ? 'active' : '' }}" href="{{ route('layanan_pajak.alat_berat') }}">
                                    <span class="fw-semibold d-block"><i class="bi bi-truck-flatbed me-2" aria-hidden="true"></i>Pelayanan Pajak Alat Berat</span>
                                    <small class="bpd-dropdown-desc">Ketentuan &amp; alur pelayanan PAB</small>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('layanan_pajak.air_permukaan') ? 'active' : '' }}" href="{{ route('layanan_pajak.air_permukaan') }}">
                                    <span class="fw-semibold d-block"><i class="bi bi-droplet-half me-2" aria-hidden="true"></i>Pelayanan Pajak Air Permukaan</span>
                                    <small class="bpd-dropdown-desc">Ketentuan &amp; alur pelayanan PAP</small>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('uppd.*') ? 'active' : '' }}"
                           href="{{ route('uppd.index') }}"
                           id="uppdDropdown"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            UPPD
                        </a>
                        <ul class="dropdown-menu bpd-dropdown-menu" aria-labelledby="uppdDropdown">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('uppd.index') ? 'active' : '' }}" href="{{ route('uppd.index') }}">
                                    Semua Direktori UPPD
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            @foreach(\App\Http\Controllers\Frontend\UppdController::UPPD_SLUG_MAP as $uSlug => $uMeta)
                                @if(!empty($uMeta['in_nav']))
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('uppd.show') && request()->route('slug') === $uSlug ? 'active' : '' }}" href="{{ route('uppd.show', $uSlug) }}">
                                            {{ $uMeta['short'] }}
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('news.*', 'berita-video.*') ? 'active' : '' }}"
                           href="{{ route('news.index') }}"
                           id="beritaDropdown"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            Berita
                        </a>
                        <ul class="dropdown-menu bpd-dropdown-menu" aria-labelledby="beritaDropdown">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('news.*') ? 'active' : '' }}" href="{{ route('news.index') }}">
                                    Berita &amp; Artikel
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('berita-video.*') ? 'active' : '' }}" href="{{ route('berita-video.index') }}">
                                    Berita Video
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('data.*') ? 'active' : '' }}"
                           href="{{ route('data.show', 'regulasi') }}"
                           id="dataDropdown"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            Data
                        </a>
                        <ul class="dropdown-menu bpd-dropdown-menu" aria-labelledby="dataDropdown">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('data.show') && request()->route('slug') === 'regulasi' ? 'active' : '' }}" href="{{ route('data.show', 'regulasi') }}">
                                    Regulasi
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('data.show') && request()->route('slug') === 'pka' ? 'active' : '' }}" href="{{ route('data.show', 'pka') }}">
                                    PKA
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('data.show') && request()->route('slug') === 'lapor' ? 'active' : '' }}" href="{{ route('data.show', 'lapor') }}">
                                    Lapor
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('data.show') && request()->route('slug') === 'skm' ? 'active' : '' }}" href="{{ route('data.show', 'skm') }}">
                                    SKM (Survei Kepuasan Masyarakat)
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('data.show') && request()->route('slug') === 'pengaduan' ? 'active' : '' }}" href="{{ route('data.show', 'pengaduan') }}">
                                    Pengaduan
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('data.show') && request()->route('slug') === 'kalender-kegiatan' ? 'active' : '' }}" href="{{ route('data.show', 'kalender-kegiatan') }}">
                                    Kalender Kegiatan
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('ppid.*', 'complaints.*') ? 'active' : '' }}"
                           href="{{ route('ppid.show', 'seputar-ppid-pelaksana') }}"
                           id="ppidDropdown"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            PPID
                        </a>
                        <ul class="dropdown-menu bpd-dropdown-menu" aria-labelledby="ppidDropdown">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('ppid.show') && request()->route('slug') === 'seputar-ppid-pelaksana' ? 'active' : '' }}" href="{{ route('ppid.show', 'seputar-ppid-pelaksana') }}">
                                    Seputar PPID Pelaksana
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('ppid.show') && request()->route('slug') === 'sk-tim-ppid-pelaksana' ? 'active' : '' }}" href="{{ route('ppid.show', 'sk-tim-ppid-pelaksana') }}">
                                    SK Tim PPID Pelaksana
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('ppid.show') && request()->route('slug') === 'sop' ? 'active' : '' }}" href="{{ route('ppid.show', 'sop') }}">
                                    SOP PPID Pelaksana
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('ppid.show') && request()->route('slug') === 'informasi' ? 'active' : '' }}" href="{{ route('ppid.show', 'informasi') }}">
                                    Informasi
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('ppid.show') && request()->route('slug') === 'standar-pelayanan-uppd-se-kalsel' ? 'active' : '' }}" href="{{ route('ppid.show', 'standar-pelayanan-uppd-se-kalsel') }}">
                                    Standar Pelayanan UPPD Se-Kalsel
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('complaints.*') ? 'active' : '' }}" href="{{ route('complaints.index') }}">
                                    Pengaduan &amp; Lacak Tiket
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="collapse bpd-search-drawer" id="bpdSearchBar">
        <div class="container py-3">
            <form action="{{ route('search.index') }}" method="GET" class="bpd-search-drawer-form" role="search" aria-label="Pencarian global portal Bapenda">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-search" aria-hidden="true"></i>
                    </span>
                    <label for="bpdGlobalSearchInput" class="visually-hidden">Kata kunci pencarian portal</label>
                    <input id="bpdGlobalSearchInput"
                           type="search"
                           name="q"
                           value="{{ request()->routeIs('search.index') ? request('q') : '' }}"
                           class="form-control border-start-0"
                           maxlength="100"
                           placeholder="Cari pajak daerah, layanan Samsat, lokasi UPPD, berita, atau dokumen PPID...">
                    <button class="btn btn-bpd-primary px-4" type="submit">Cari</button>
                    <button class="btn btn-outline-secondary"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#bpdSearchBar"
                            aria-label="Tutup kolom pencarian">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
    </div>

    {{-- Main Content --}}
    <main id="bpd-main-content">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bpd-footer" aria-label="Informasi kontak, peta lokasi, dan tautan portal">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="{{ asset('assets/images/logo-bapenda.png') }}" alt="Logo Badan Pendapatan Daerah Provinsi Kalimantan Selatan" width="52" height="52" class="bpd-footer-logo">
                        <div>
                            <h2 class="bpd-footer-heading h6 fw-bold mb-0">Badan Pendapatan Daerah</h2>
                            <small class="bpd-footer-sub">Provinsi Kalimantan Selatan</small>
                        </div>
                    </div>
                    <p class="small bpd-footer-text mb-2">
                        <i class="bi bi-geo-alt-fill me-2 bpd-footer-icon" aria-hidden="true"></i>
                        Jl. Raya Dharma Praja, Kawasan Perkantoran Pemprov Kalsel - Trikora, Banjarbaru, Kalimantan Selatan, Kode Pos 70700
                    </p>
                    <p class="small bpd-footer-text mb-3">
                        <i class="bi bi-telephone-fill me-2 bpd-footer-icon" aria-hidden="true"></i>
                        Telepon: <a href="tel:05115910591" class="fw-semibold">(0511) 5910591</a>
                    </p>

                    <div class="d-flex align-items-center gap-2" aria-label="Media sosial resmi Bapenda Kalimantan Selatan">
                        <a href="https://www.instagram.com/bapendakalselofficial/" target="_blank" rel="noopener noreferrer" class="bpd-social-btn" aria-label="Instagram resmi Bapenda Kalimantan Selatan" title="Instagram">
                            <i class="bi bi-instagram" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-5">
                    <h2 class="bpd-footer-heading h6 fw-bold mb-3">Maps Bapenda</h2>
                    <div class="bpd-footer-map-wrap mb-2">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1991.2174527464072!2d114.82407773113508!3d-3.4862353510164192!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2de68773a45062dd%3A0x70ee169f50b0dc17!2sBADAN%20PENDAPATAN%20DAERAH%20PROV.%20KALSEL!5e0!3m2!1sid!2sid!4v1709605700212!5m2!1sid!2sid"
                            title="Peta Lokasi Kantor Badan Pendapatan Daerah Provinsi Kalimantan Selatan"
                            width="600"
                            height="220"
                            class="bpd-footer-map"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen></iframe>
                    </div>
                    <a href="https://www.google.com/maps/search/?api=1&query=BADAN+PENDAPATAN+DAERAH+PROV.+KALSEL+Jl.+Raya+Dharma+Praja+Banjarbaru" target="_blank" rel="noopener noreferrer" class="small fw-semibold bpd-text-accent d-inline-flex align-items-center gap-1">
                        Buka di Maps <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="col-md-6 col-lg-3">
                    <h2 class="bpd-footer-heading h6 fw-bold mb-3">Navigasi &amp; Link Terkait</h2>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-3">
                        <li><a href="{{ route('home') }}"><i class="bi bi-chevron-right me-1" aria-hidden="true"></i> Beranda</a></li>
                        <li><a href="{{ route('pajak.index') }}"><i class="bi bi-chevron-right me-1" aria-hidden="true"></i> Pajak Daerah</a></li>
                        <li><a href="{{ route('layanan_pajak.index') }}"><i class="bi bi-chevron-right me-1" aria-hidden="true"></i> Layanan Pajak Lainnya</a></li>
                        <li><a href="{{ route('layanan_samsat.show', 'pelayanan-kesamsatan') }}"><i class="bi bi-chevron-right me-1" aria-hidden="true"></i> Layanan Samsat</a></li>
                        <li><a href="{{ route('services.index') }}"><i class="bi bi-chevron-right me-1" aria-hidden="true"></i> Direktori Layanan &amp; Info Pajak</a></li>
                        <li><a href="{{ route('news.index') }}"><i class="bi bi-chevron-right me-1" aria-hidden="true"></i> Berita &amp; Kegiatan</a></li>
                        <li><a href="{{ route('uppd.index') }}"><i class="bi bi-chevron-right me-1" aria-hidden="true"></i> Direktori UPPD / Samsat</a></li>
                        <li><a href="{{ route('complaints.index') }}"><i class="bi bi-chevron-right me-1" aria-hidden="true"></i> Pengaduan &amp; PPID</a></li>
                    </ul>

                    <h3 class="bpd-footer-subheading small fw-bold text-uppercase mb-2">Aplikasi Layanan Digital</h3>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li>
                            <a href="https://play.google.com/store/apps/details?id=com.bapendakalselprov.infopajak_mobile" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-phone me-1" aria-hidden="true"></i> Info Pajak Mobile Kalsel
                            </a>
                        </li>
                        <li>
                            <a href="https://play.google.com/store/apps/details?id=com.bapenda.task.super_apps&amp;hl=id" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-grid-1x2 me-1" aria-hidden="true"></i> Bapenda Super Apps
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="bpd-footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <span>Copyright &copy; {{ date('Y') }} - Badan Pendapatan Daerah Provinsi Kalimantan Selatan</span>
                <span>Bidang IPSIPD, Bapenda Provinsi Kalimantan Selatan</span>
            </div>
        </div>
    </footer>
    </div>

    {{-- Floating Accessibility Widget --}}
    @include('partials.accessibility-widget')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/ui-feedback.js') }}?v={{ filemtime(public_path('assets/js/ui-feedback.js')) }}"></script>
    <script src="{{ asset('assets/js/accessibility.js') }}?v={{ filemtime(public_path('assets/js/accessibility.js')) }}"></script>
    <script>
        (function () {
            const searchBar = document.getElementById('bpdSearchBar');
            const searchInput = document.getElementById('bpdGlobalSearchInput');
            if (!searchBar || !searchInput) return;

            searchBar.addEventListener('shown.bs.collapse', function () {
                searchInput.focus();
                searchInput.select();
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && searchBar.classList.contains('show') && window.bootstrap) {
                    bootstrap.Collapse.getOrCreateInstance(searchBar).hide();
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
