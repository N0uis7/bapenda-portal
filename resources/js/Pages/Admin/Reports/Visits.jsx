import React, { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import PrintHeader from '@/Components/PrintHeader';

export default function ReportsVisits({
    startDate = '',
    endDate = '',
    totalHits = 0,
    totalUniqueVisitors = 0,
    avgHitsPerDay = 0,
    maxDailyHits = 1,
    topPage = null,
    dailyTrends = [],
    perPageStats = [],
}) {
    const [formState, setFormState] = useState({
        start_date: startDate || '',
        end_date: endDate || '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        router.get('/admin/reports/visits', formState);
    };

    const pdfUrl = `/admin/reports/visits?start_date=${encodeURIComponent(startDate)}&end_date=${encodeURIComponent(endDate)}&export_pdf=1`;
    const topPathLabel = !topPage ? '-' : topPage.url_path === '/' ? 'Beranda (/)' : topPage.url_path;

    return (
        <AdminLayout title="Laporan Statistik Kunjungan & Hits" pageTitle="Laporan Statistik Kunjungan & Hits Pengunjung">
            <div className="card-admin p-3 mb-3 no-print">
                <form onSubmit={handleSubmit} className="row g-2 align-items-end filter-form">
                    <div className="col-md-3">
                        <label className="form-label small fw-semibold">Dari Tanggal</label>
                        <input type="date" value={formState.start_date} onChange={(e) => setFormState({ ...formState, start_date: e.target.value })} className="form-control form-control-sm" />
                    </div>
                    <div className="col-md-3">
                        <label className="form-label small fw-semibold">Sampai Tanggal</label>
                        <input type="date" value={formState.end_date} onChange={(e) => setFormState({ ...formState, end_date: e.target.value })} className="form-control form-control-sm" />
                    </div>
                    <div className="col-md-6 d-flex flex-wrap gap-2">
                        <button type="submit" className="btn btn-sm btn-primary"><i className="bi bi-funnel me-1" /> Tampilkan</button>
                        <Link href="/admin/reports/visits?start_date=&end_date=" className="btn btn-sm btn-outline-secondary">Semua Periode</Link>
                        <a href={pdfUrl} className="btn btn-sm btn-danger"><i className="bi bi-file-earmark-pdf me-1" /> Export PDF</a>
                        <button type="button" onClick={() => window.print()} className="btn btn-sm btn-dark"><i className="bi bi-printer me-1" /> Cetak</button>
                    </div>
                </form>
            </div>

            <div className="card-admin p-4">
                <PrintHeader title="Laporan Statistik Kunjungan & Hits Halaman Publik" startDate={startDate} endDate={endDate} />

                <div className="row g-3 mb-4">
                    <div className="col-6 col-lg-3">
                        <div className="p-3 rounded-2 border bg-light h-100">
                            <small className="text-muted d-block">Total Kunjungan Halaman</small>
                            <div className="fs-4 fw-bold" style={{ color: '#1e3a5f' }}>{Number(totalHits).toLocaleString('id-ID')}</div>
                        </div>
                    </div>
                    <div className="col-6 col-lg-3">
                        <div className="p-3 rounded-2 border bg-light h-100">
                            <small className="text-muted d-block">Total Sesi Unik Harian</small>
                            <div className="fs-4 fw-bold text-success">{Number(totalUniqueVisitors).toLocaleString('id-ID')}</div>
                        </div>
                    </div>
                    <div className="col-6 col-lg-3">
                        <div className="p-3 rounded-2 border bg-light h-100">
                            <small className="text-muted d-block">Rata-rata Hits / Hari</small>
                            <div className="fs-4 fw-bold text-dark">{Number(avgHitsPerDay).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 })}</div>
                        </div>
                    </div>
                    <div className="col-6 col-lg-3">
                        <div className="p-3 rounded-2 border bg-light h-100">
                            <small className="text-muted d-block">Halaman Terpopuler</small>
                            <div className="fw-bold text-dark small text-truncate" title={topPathLabel}>{topPathLabel}</div>
                            <small className="text-muted">{Number(topPage?.total_hits || 0).toLocaleString('id-ID')} hits</small>
                        </div>
                    </div>
                </div>

                <div className="mb-4 p-3 border rounded-2 bg-white">
                    <h6 className="fw-bold mb-3"><i className="bi bi-bar-chart-fill me-2" style={{ color: '#1e3a5f' }} />Tren Kunjungan Harian</h6>
                    {dailyTrends.length === 0 ? (
                        <p className="small text-muted mb-0">Belum ada data kunjungan pada rentang tanggal yang dipilih.</p>
                    ) : (
                        <>
                            <div className="d-flex align-items-end gap-2 overflow-auto pb-2" style={{ minHeight: '190px' }}>
                                {dailyTrends.map((day) => {
                                    const heightPx = day.hits > 0 ? Math.max(8, Math.round((day.hits / Math.max(maxDailyHits, 1)) * 140)) : 4;
                                    const barBg = day.hits > 0 ? 'linear-gradient(180deg, #1e3a5f 0%, #2c5282 100%)' : '#e2e8f0';
                                    return (
                                        <div key={day.visit_date} className="text-center flex-fill" style={{ minWidth: '44px' }}>
                                            <div className="small fw-semibold mb-1" style={{ fontSize: '11px', color: '#1e3a5f' }}>{day.hits}</div>
                                            <div
                                                className="mx-auto rounded-top"
                                                title={`${day.full_date}: ${day.hits} hits, ${day.unique_visitors} sesi unik`}
                                                style={{ width: '26px', height: `${heightPx}px`, background: barBg }}
                                            />
                                            <div className="text-muted mt-1" style={{ fontSize: '10px' }}>{day.short_date}</div>
                                            <div className="text-success" style={{ fontSize: '9.5px' }}>{day.unique_visitors}u</div>
                                        </div>
                                    );
                                })}
                            </div>
                            <div className="small text-muted mt-1">
                                <span className="fw-semibold" style={{ color: '#1e3a5f' }}>Angka atas</span>: Jumlah Hits &bull;{' '}
                                <span className="text-success fw-semibold">Angka bawah (u)</span>: Sesi Unik Harian
                            </div>
                        </>
                    )}
                </div>

                <h6 className="fw-bold mb-2">Rincian Statistik per Halaman</h6>
                <div className="table-responsive">
                    <table className="table table-bordered table-hover align-middle small mb-0">
                        <thead className="table-dark">
                            <tr>
                                <th style={{ width: '45px' }}>No</th>
                                <th>URL Halaman</th>
                                <th>Judul Halaman</th>
                                <th className="text-end">Jumlah Hits</th>
                                <th className="text-end">Sesi Unik</th>
                                <th className="text-end">Porsi Hits</th>
                            </tr>
                        </thead>
                        <tbody>
                            {perPageStats.length === 0 ? (
                                <tr><td colSpan={6} className="text-center text-muted py-3">Belum ada data kunjungan pada periode ini.</td></tr>
                            ) : (
                                perPageStats.map((row, idx) => {
                                    const pct = totalHits > 0 ? ((row.total_hits / totalHits) * 100).toFixed(1) : '0.0';
                                    return (
                                        <tr key={row.url_path}>
                                            <td>{idx + 1}</td>
                                            <td><span className="admin-code-mono">{row.url_path}</span></td>
                                            <td className="fw-semibold">{row.page_title}</td>
                                            <td className="text-end fw-bold">{Number(row.total_hits).toLocaleString('id-ID')}</td>
                                            <td className="text-end">{Number(row.unique_visitors).toLocaleString('id-ID')}</td>
                                            <td className="text-end">{pct}%</td>
                                        </tr>
                                    );
                                })
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </AdminLayout>
    );
}
