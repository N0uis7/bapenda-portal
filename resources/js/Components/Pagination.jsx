import React from 'react';
import { Link } from '@inertiajs/react';

export default function Pagination({ links = [] }) {
    if (!links || links.length <= 3) {
        return null;
    }

    return (
        <nav aria-label="Navigasi halaman">
            <ul className="pagination pagination-sm mb-0 flex-wrap gap-1">
                {links.map((link, idx) => {
                    const label = String(link.label || '')
                        .replace(/&laquo;/g, '«')
                        .replace(/&raquo;/g, '»')
                        .replace(/Previous/g, 'Sebelumnya')
                        .replace(/Next/g, 'Berikutnya');

                    if (!link.url) {
                        return (
                            <li key={idx} className="page-item disabled">
                                <span className="page-link">{label}</span>
                            </li>
                        );
                    }

                    return (
                        <li key={idx} className={`page-item${link.active ? ' active' : ''}`}>
                            <Link href={link.url} className="page-link" preserveScroll>
                                {label}
                            </Link>
                        </li>
                    );
                })}
            </ul>
        </nav>
    );
}
