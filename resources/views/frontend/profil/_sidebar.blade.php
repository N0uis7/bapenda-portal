<aside class="bpd-profil-sidebar card border rounded-3 p-3" aria-label="Navigasi cepat halaman Profil Bapenda">
    <h2 class="h6 fw-bold px-2 mb-2 text-dark">Navigasi Profil</h2>
    <nav class="nav flex-column bpd-profil-nav gap-1">
        <a href="{{ route('profil.struktur') }}"
           class="nav-link {{ request()->routeIs('profil.struktur') ? 'active' : '' }}"
           @if(request()->routeIs('profil.struktur')) aria-current="page" @endif>
            <i class="bi bi-diagram-3 me-2" aria-hidden="true"></i> Struktur Organisasi
        </a>
        <a href="{{ route('profil.tupoksi') }}"
           class="nav-link {{ request()->routeIs('profil.tupoksi') ? 'active' : '' }}"
           @if(request()->routeIs('profil.tupoksi')) aria-current="page" @endif>
            <i class="bi bi-list-check me-2" aria-hidden="true"></i> Tupoksi Bapenda
        </a>
        <a href="{{ route('profil.kepala') }}"
           class="nav-link {{ request()->routeIs('profil.kepala') ? 'active' : '' }}"
           @if(request()->routeIs('profil.kepala')) aria-current="page" @endif>
            <i class="bi bi-person-badge me-2" aria-hidden="true"></i> Kepala Bapenda
        </a>
        <a href="{{ route('profil.sekretariat') }}"
           class="nav-link {{ request()->routeIs('profil.sekretariat') ? 'active' : '' }}"
           @if(request()->routeIs('profil.sekretariat')) aria-current="page" @endif>
            <i class="bi bi-briefcase me-2" aria-hidden="true"></i> Sekretariat Bapenda
        </a>

        <div class="bpd-profil-nav-group mt-2 pt-2 border-top">
            <span class="d-block px-2 mb-1 small fw-bold text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.04em;">Bidang Kerja</span>
            <a href="{{ route('profil.pppd') }}"
               class="nav-link {{ request()->routeIs('profil.pppd') ? 'active' : '' }}"
               @if(request()->routeIs('profil.pppd')) aria-current="page" @endif>
                <i class="bi bi-graph-up me-2" aria-hidden="true"></i> Bidang PPPD
            </a>
            <a href="{{ route('profil.ppd') }}"
               class="nav-link {{ request()->routeIs('profil.ppd') ? 'active' : '' }}"
               @if(request()->routeIs('profil.ppd')) aria-current="page" @endif>
                <i class="bi bi-cash-coin me-2" aria-hidden="true"></i> Bidang PPD
            </a>
            <a href="{{ route('profil.ipsipd') }}"
               class="nav-link {{ request()->routeIs('profil.ipsipd') ? 'active' : '' }}"
               @if(request()->routeIs('profil.ipsipd')) aria-current="page" @endif>
                <i class="bi bi-cpu me-2" aria-hidden="true"></i> Bidang IPSIPD
            </a>
        </div>
    </nav>
</aside>
