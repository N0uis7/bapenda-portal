import React from 'react';
import { Link, usePage } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

function statusBadgeClass(status) {
    if (status === 'Baru') return 'bg-danger-subtle text-danger-emphasis';
    if (status === 'Diproses') return 'bg-warning-subtle text-warning-emphasis';
    if (status === 'Selesai') return 'bg-success-subtle text-success-emphasis';
    return 'bg-secondary-subtle text-secondary-emphasis';
}

export default function Dashboard({ stats = {}, visitorStats = {}, recentComplaints = [], recentLogs = [], todayLabel = '' }) {
    const { auth } = usePage().props;
    const isAdmin = auth?.user?.role === 'admin';
    const totalComplaints = (stats.complaints_baru || 0) + (stats.complaints_diproses || 0) + (stats.complaints_selesai || 0);

    return (
        <AdminLayout title="Dashboard" pageTitle="Dashboard Ringkas Portal Bapenda Kalsel">
            <div className="row g-3 mb-4">
                <div className="col-6 col-lg-3">
                    <div className="stat-card d-flex align-items-center justify-content-between">
                        <div>
                            <div className="text-muted small">Total Berita</div>
                            <div className="fs-3 fw-bold">{stats.news_total ?? 0}</div>
                            <small className="text-success">{stats.news_published ?? 0} Terbit</small>
                        </div>
                        <div className="stat-icon bg-primary-subtle text-primary"><i className="bi bi-newspaper" /></div>
                    </div>
                </div>
                <div className="col-6 col-lg-3">
                    <div className="stat-card d-flex align-items-center justify-content-between">
                        <div>
                            <div className="text-muted small">Banner Aktif</div>
                            <div className="fs-3 fw-bold">{stats.banners_active ?? 0}</div>
                            <small className="text-muted">Slider Beranda</small>
                        </div>
                        <div className="stat-icon bg-warning-subtle text-warning"><i className="bi bi-images" /></div>
                    </div>
                </div>
                <div className="col-6 col-lg-3">
                    <div className="stat-card d-flex align-items-center justify-content-between">
                        <div>
                            <div className="text-muted small">Unit UPPD Aktif</div>
                            <div className="fs-3 fw-bold">{stats.uppds_active ?? 0}</div>
                            <small className="text-muted">Se-Kalimantan Selatan</small>
                        </div>
                        <div className="stat-icon bg-info-subtle text-info"><i className="bi bi-building" /></div>
                    </div>
                </div>
                <div className="col-6 col-lg-3">
                    <div className="stat-card d-flex align-items-center justify-content-between">
                        <div>
                            <div className="text-muted small">Tiket Pengaduan</div>
                            <div className="fs-3 fw-bold">{totalComplaints}</div>
                            <small className="text-danger fw-semibold">{stats.complaints_baru ?? 0} Baru</small> &bull;{' '}
                            <small className="text-warning fw-semibold">{stats.complaints_diproses ?? 0} Proses</small> &bull;{' '}
                            <small className="text-success fw-semibold">{stats.complaints_selesai ?? 0} Selesai</small>
                        </div>
                        <div className="stat-icon bg-danger-subtle text-danger"><i className="bi bi-chat-left-text" /></div>
                    </div>
                </div>
            </div>

            <div className="card-admin mb-4">
                <div className="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span><i className="bi bi-graph-up-arrow me-2 text-primary" />Statistik Pengunjung &amp; Hits Portal</span>
                    <Link href="/admin/reports/visits" className="btn btn-sm btn-outline-primary">
                        <i className="bi bi-file-earmark-bar-graph me-1" /> Laporan Statistik Pengunjung
                    </Link>
                </div>
                <div className="p-3 p-md-4">
                    <div className="row g-3">
                        <div className="col-md-4">
                            <div className="p-3 rounded-2 border bg-light h-100 d-flex align-items-center justify-content-between">
                                <div>
                                    <div className="text-muted small">Pengunjung Hari Ini</div>
                                    <div className="fs-3 fw-bold text-dark">{Number(visitorStats.today_visitors || 0).toLocaleString('id-ID')}</div>
                                    <small className="text-muted">Sesi unik tanggal {todayLabel}</small>
                                </div>
                                <div className="stat-icon bg-primary-subtle text-primary"><i className="bi bi-person-check" /></div>
                            </div>
                        </div>
                        <div className="col-md-4">
                            <div className="p-3 rounded-2 border bg-light h-100 d-flex align-items-center justify-content-between">
                                <div>
                                    <div className="text-muted small">Total Sesi Unik Harian</div>
                                    <div className="fs-3 fw-bold text-dark">{Number(visitorStats.total_visitors || 0).toLocaleString('id-ID')}</div>
                                    <small className="text-muted">Akumulasi sesi unik harian</small>
                                </div>
                                <div className="stat-icon bg-success-subtle text-success"><i className="bi bi-people" /></div>
                            </div>
                        </div>
                        <div className="col-md-4">
                            <div className="p-3 rounded-2 border bg-light h-100 d-flex align-items-center justify-content-between">
                                <div>
                                    <div className="text-muted small">Total Kunjungan Halaman</div>
                                    <div className="fs-3 fw-bold text-dark">{Number(visitorStats.total_hits || 0).toLocaleString('id-ID')}</div>
                                    <small className="text-muted">Total akses halaman publik</small>
                                </div>
                                <div className="stat-icon bg-warning-subtle text-warning"><i className="bi bi-bar-chart-line" /></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div className="row g-4">
                <div className="col-lg-7">
                    <div className="card-admin h-100">
                        <div className="card-header d-flex justify-content-between align-items-center">
                            <span><i className="bi bi-ticket-detailed me-2 text-primary" />Tiket Pengaduan &amp; Informasi Terbaru</span>
                            <Link href="/admin/complaints" className="btn btn-sm btn-outline-primary">Lihat Semua</Link>
                        </div>
                        <div className="table-responsive">
                            <table className="table table-hover align-middle mb-0 small">
                                <thead className="table-light">
                                    <tr>
                                        <th>No. Tiket</th>
                                        <th>Pelapor / Perihal</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {recentComplaints.length === 0 ? (
                                        <tr><td colSpan={4} className="text-center text-muted py-4">Belum ada tiket masuk.</td></tr>
                                    ) : (
                                        recentComplaints.map((item) => (
                                            <tr key={item.id}>
                                                <td className="fw-semibold text-nowrap" style={{ color: '#1e3a5f' }}>{item.ticket_number}</td>
                                                <td>
                                                    <div className="fw-semibold">{item.reporter_name}</div>
                                                    <div className="text-muted">{item.subject.length > 45 ? `${item.subject.slice(0, 45)}...` : item.subject}</div>
                                                </td>
                                                <td>
                                                    <span className={`badge ${statusBadgeClass(item.status)}`}>{item.status}</span>
                                                </td>
                                                <td>
                                                    <Link href={`/admin/complaints/${item.id}`} className="btn btn-sm btn-light border">Tanggapi</Link>
                                                </td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div className="col-lg-5">
                    <div className="card-admin h-100">
                        <div className="card-header d-flex justify-content-between align-items-center">
                            <span><i className="bi bi-journal-text me-2 text-warning" />Log Aktivitas Terbaru</span>
                            {isAdmin && (
                                <Link href="/admin/reports/activities" className="btn btn-sm btn-outline-secondary">Laporan Log</Link>
                            )}
                        </div>
                        <div className="list-group list-group-flush small">
                            {recentLogs.length === 0 ? (
                                <div className="p-4 text-center text-muted">Belum ada aktivitas tercatat.</div>
                            ) : (
                                recentLogs.map((log) => (
                                    <div key={log.id} className="list-group-item">
                                        <div className="d-flex justify-content-between">
                                            <span className="fw-semibold">{log.user_name}</span>
                                            <span className="text-muted">{log.created_at_human}</span>
                                        </div>
                                        <div className="text-muted mt-1">
                                            <span className="badge bg-light text-dark border text-uppercase me-1">{log.action}</span>
                                            <span className="badge bg-secondary-subtle text-dark me-1">{log.module}</span>
                                            {log.description.length > 85 ? `${log.description.slice(0, 85)}...` : log.description}
                                        </div>
                                    </div>
                                ))
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
