<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Admin Bapenda Kalsel</title>
    <link rel="icon" href="{{ asset('assets/images/logo-bapenda.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/admin.css') }}?v={{ filemtime(public_path('assets/css/admin.css')) }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        {{-- Sidebar --}}
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="brand-box d-flex align-items-center justify-content-between">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white">
                    <img src="{{ asset('assets/images/logo-bapenda.png') }}" alt="Logo Bapenda Kalsel" style="height: 36px; width: auto; object-fit: contain;">
                    <div class="lh-1">
                        <span class="fw-bold d-block" style="font-size: 0.92rem;">BAPENDA KALSEL</span>
                        <small class="text-white-50" style="font-size: 0.7rem;">Manajemen Portal</small>
                    </div>
                </a>
                <button class="btn btn-sm text-white d-lg-none" onclick="document.getElementById('adminSidebar').classList.remove('show')">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="flex-grow-1 overflow-auto pb-4">
                <div class="nav-section-title">Utama</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('home') }}" target="_blank" class="nav-link">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Portal Publik
                </a>

                <div class="nav-section-title">Konten & Publikasi</div>
                <a href="{{ route('admin.news.index') }}" class="nav-link {{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
                    <i class="bi bi-newspaper"></i> Berita & Artikel
                </a>
                <a href="{{ route('admin.video-news.index') }}" class="nav-link {{ request()->routeIs('admin.video-news.*') ? 'active' : '' }}">
                    <i class="bi bi-play-btn"></i> Berita Video
                </a>
                <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> Kategori Berita
                </a>
                <a href="{{ route('admin.banners.index') }}" class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                    <i class="bi bi-images"></i> Banner & Slider
                </a>
                <a href="{{ route('admin.galleries.index') }}" class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                    <i class="bi bi-camera"></i> Galeri Kegiatan
                </a>
                <a href="{{ route('admin.info_pages.index', ['section' => 'data']) }}" class="nav-link {{ request()->routeIs('admin.info_pages.*') && request()->query('section', 'data') === 'data' ? 'active' : '' }}">
                    <i class="bi bi-journal-bookmark"></i> Data &amp; Regulasi
                </a>
                <a href="{{ route('admin.info_pages.index', ['section' => 'ppid']) }}" class="nav-link {{ request()->routeIs('admin.info_pages.*') && request()->query('section') === 'ppid' ? 'active' : '' }}">
                    <i class="bi bi-shield-check"></i> PPID Pelaksana
                </a>

                @php
                    $newComplaintsCount = \App\Models\Complaint::where('status', 'Baru')->count();
                @endphp
                <div class="nav-section-title">Layanan &amp; Pengaduan</div>
                <a href="{{ route('admin.complaints.index') }}" class="nav-link {{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-left-text"></i>
                    <span class="flex-grow-1">Tiket Pengaduan</span>
                    @if($newComplaintsCount > 0)
                        <span class="badge bg-warning text-dark rounded-pill" style="font-size: 0.68rem;">{{ $newComplaintsCount }}</span>
                    @endif
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.uppds.index') }}" class="nav-link {{ request()->routeIs('admin.uppds.*') ? 'active' : '' }}">
                        <i class="bi bi-building"></i> Direktori UPPD
                    </a>
                    <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                        <i class="bi bi-grid-3x3-gap"></i> Layanan & Info Pajak
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> Kelola Pengguna
                    </a>
                @endif

                <div class="nav-section-title">Laporan (Reports)</div>
                <a href="{{ route('admin.reports.news') }}" class="nav-link {{ request()->routeIs('admin.reports.news*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Lap. Publikasi Berita
                </a>
                <a href="{{ route('admin.reports.complaints') }}" class="nav-link {{ request()->routeIs('admin.reports.complaints*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-check"></i> Lap. Pengaduan Publik
                </a>
                <a href="{{ route('admin.reports.uppds') }}" class="nav-link {{ request()->routeIs('admin.reports.uppds*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-ruled"></i> Lap. Direktori UPPD
                </a>
                <a href="{{ route('admin.reports.banners') }}" class="nav-link {{ request()->routeIs('admin.reports.banners*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-slides"></i> Lap. Inventaris Banner
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.reports.activities') }}" class="nav-link {{ request()->routeIs('admin.reports.activities*') ? 'active' : '' }}">
                        <i class="bi bi-journal-text"></i> Lap. Log Aktivitas
                    </a>
                @endif
                <a href="{{ route('admin.reports.visits') }}" class="nav-link {{ request()->routeIs('admin.reports.visits*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up-arrow"></i> Lap. Statistik Kunjungan
                </a>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="admin-main">
            <header class="admin-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" onclick="document.getElementById('adminSidebar').classList.toggle('show')">
                        <i class="bi bi-list"></i>
                    </button>
                    <h5 class="mb-0 fw-semibold">@yield('page-title', 'Dashboard')</h5>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="text-end d-none sm:block d-sm-block">
                        <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                        <span class="badge {{ auth()->user()->isAdmin() ? 'bg-primary-subtle text-primary-emphasis' : 'bg-warning-subtle text-warning-emphasis' }}" style="font-size: 0.68rem;">
                            {{ strtoupper(auth()->user()->role) }}
                        </span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                </div>
            </header>

            <div class="admin-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                        <strong>Terjadi kesalahan input:</strong>
                        <ul class="mb-0 mt-1 small">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('change', function (event) {
            const input = event.target;
            if (!input.matches('input[type="file"][data-preview-target]')) {
                return;
            }

            const img = document.getElementById(input.getAttribute('data-preview-target'));
            const meta = document.getElementById(input.getAttribute('data-meta-target'));
            if (!img) {
                return;
            }

            const box = img.closest('.admin-upload-preview-box');
            const placeholder = box ? box.querySelector('[data-placeholder-for]') : null;
            const file = input.files && input.files[0];

            if (!file) {
                return;
            }

            const objectUrl = URL.createObjectURL(file);
            img.onload = function () {
                if (meta) {
                    const sizeKb = Math.round(file.size / 1024);
                    const sizeLabel = sizeKb >= 1024 ? (sizeKb / 1024).toFixed(2) + ' MB' : sizeKb + ' KB';
                    meta.textContent = 'Asli: ' + img.naturalWidth + ' x ' + img.naturalHeight + ' px (' + sizeLabel + ')';
                }
                URL.revokeObjectURL(objectUrl);
            };
            img.src = objectUrl;
            img.classList.remove('d-none');
            if (box) {
                box.classList.add('has-image');
            }
            if (placeholder) {
                placeholder.classList.add('d-none');
            }
        });

        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (!form || form.matches('[data-no-loading]')) {
                return;
            }

            const submitter = event.submitter || form.querySelector('button[type="submit"]');
            if (!submitter) {
                return;
            }

            const isPdfExport = submitter.name === 'export_pdf' || submitter.value === '1' && submitter.getAttribute('name') === 'export_pdf';

            if (!isPdfExport && form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            if (!isPdfExport) {
                form.dataset.submitting = 'true';
            }

            const originalHtml = submitter.innerHTML;
            setTimeout(function () {
                submitter.disabled = true;
                submitter.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
            }, 0);

            if (isPdfExport) {
                setTimeout(function () {
                    submitter.disabled = false;
                    submitter.innerHTML = originalHtml;
                }, 3000);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
