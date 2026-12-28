import React from 'react';
import { Link, usePage } from '@inertiajs/react';

const PROFIL_ITEMS = [
    { href: '/profil/struktur-organisasi', label: 'Struktur Organisasi', icon: 'bi-diagram-3' },
    { href: '/profil/tupoksi', label: 'Tupoksi Bapenda', icon: 'bi-list-check' },
    { href: '/profil/kepala-bapenda', label: 'Kepala Bapenda', icon: 'bi-person-badge' },
    { href: '/profil/sekretariat', label: 'Sekretariat Bapenda', icon: 'bi-building' },
    { href: '/profil/bidang-pppd', label: 'Bidang PPPD', icon: 'bi-graph-up-arrow' },
    { href: '/profil/bidang-ppd', label: 'Bidang PPD', icon: 'bi-wallet2' },
    { href: '/profil/bidang-ipsipd', label: 'Bidang IPSIPD', icon: 'bi-cpu' },
];

export default function ProfilSidebar() {
    const { url } = usePage();
    const pathname = (url || '').split('?')[0];

    return (
        <>
            <nav className="d-lg-none mb-4" aria-label="Menu Profil Bapenda">
                <div className="bpd-pajak-mobile-nav">
                    {PROFIL_ITEMS.map((item) => {
                        const active = pathname === item.href;
                        return (
                            <Link
                                key={item.href}
                                href={item.href}
                                className={`bpd-pajak-chip${active ? ' active' : ''}`}
                                aria-current={active ? 'page' : undefined}
                            >
                                <i className={`bi ${item.icon} me-1`} aria-hidden="true" />
                                {item.label}
                            </Link>
                        );
                    })}
                </div>
            </nav>

            <div className="col-lg-3 d-none d-lg-block">
                <aside className="bpd-pajak-sticky bpd-uppd-panel p-3" aria-label="Menu samping Profil Bapenda">
                    <h2 className="h6 fw-bold px-2 mb-2 text-dark">Profil Bapenda</h2>
                    <nav className="nav flex-column bpd-profil-nav gap-1">
                        {PROFIL_ITEMS.map((item) => {
                            const active = pathname === item.href;
                            return (
                                <Link
                                    key={item.href}
                                    href={item.href}
                                    className={`nav-link${active ? ' active' : ''}`}
                                    aria-current={active ? 'page' : undefined}
                                >
                                    <i className={`bi ${item.icon} me-2`} aria-hidden="true" />
                                    <span>{item.label}</span>
                                </Link>
                            );
                        })}
                    </nav>
                </aside>
            </div>
        </>
    );
}
