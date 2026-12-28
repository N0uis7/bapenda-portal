import React, { useState } from 'react';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Login() {
    const [showPassword, setShowPassword] = useState(false);
    const { data, setData, post, processing, errors } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        post('/login');
    };

    const errorMessage = errors.email || errors.password;

    return (
        <>
            <Head title="Login Petugas - Portal Bapenda Kalsel" />
            <div
                style={{
                    fontFamily: "'Plus Jakarta Sans', sans-serif",
                    backgroundColor: '#192a3d',
                    minHeight: '100vh',
                    display: 'flex',
                    alignItems: 'center',
                    justifyContent: 'center',
                    padding: '1.5rem',
                }}
            >
                <main
                    style={{
                        background: '#ffffff',
                        borderRadius: '12px',
                        boxShadow: '0 12px 32px rgba(0, 0, 0, 0.2)',
                        maxWidth: '440px',
                        width: '100%',
                        overflow: 'hidden',
                    }}
                >
                    <div
                        style={{
                            backgroundColor: '#313187',
                            borderBottom: '4px solid #c2410c',
                            color: '#fff',
                            padding: '1.75rem 1.5rem 1.35rem',
                            textAlign: 'center',
                        }}
                    >
                        <img
                            src="/assets/images/logo-bapenda.png"
                            alt="Logo Bapenda Kalsel"
                            width="58"
                            height="58"
                            style={{
                                height: '58px',
                                width: 'auto',
                                background: '#fff',
                                padding: '6px',
                                borderRadius: '14px',
                            }}
                            className="mb-3"
                        />
                        <h1 className="h5 fw-bold mb-1 text-white">Portal Manajemen Layanan</h1>
                        <p className="small mb-0 opacity-75">Bapenda Provinsi Kalimantan Selatan</p>
                    </div>

                    <div className="p-4">
                        {errorMessage && (
                            <div className="alert alert-danger small py-2" role="alert">
                                <i className="bi bi-exclamation-circle me-1" aria-hidden="true" /> {errorMessage}
                            </div>
                        )}

                        <form onSubmit={handleSubmit}>
                            <div className="mb-3">
                                <label htmlFor="email" className="form-label small fw-semibold">
                                    Email Petugas
                                </label>
                                <div className="input-group">
                                    <span className="input-group-text bg-light">
                                        <i className="bi bi-envelope" aria-hidden="true" />
                                    </span>
                                    <input
                                        type="email"
                                        name="email"
                                        id="email"
                                        value={data.email}
                                        onChange={(e) => setData('email', e.target.value)}
                                        className="form-control"
                                        placeholder="Masukkan email petugas"
                                        autoComplete="username"
                                        required
                                        autoFocus
                                    />
                                </div>
                            </div>

                            <div className="mb-3">
                                <label htmlFor="password" className="form-label small fw-semibold">
                                    Kata Sandi
                                </label>
                                <div className="input-group">
                                    <span className="input-group-text bg-light">
                                        <i className="bi bi-lock" aria-hidden="true" />
                                    </span>
                                    <input
                                        type={showPassword ? 'text' : 'password'}
                                        name="password"
                                        id="password"
                                        value={data.password}
                                        onChange={(e) => setData('password', e.target.value)}
                                        className="form-control"
                                        placeholder="Masukkan kata sandi"
                                        autoComplete="current-password"
                                        required
                                    />
                                    <button
                                        type="button"
                                        id="togglePasswordBtn"
                                        className="btn border bg-light text-secondary"
                                        style={{ minWidth: '44px' }}
                                        aria-label={showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'}
                                        aria-pressed={showPassword}
                                        title={showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'}
                                        onClick={() => setShowPassword((prev) => !prev)}
                                    >
                                        <i className={`bi ${showPassword ? 'bi-eye-slash' : 'bi-eye'}`} aria-hidden="true" />
                                    </button>
                                </div>
                            </div>

                            <div className="d-flex justify-content-between align-items-center mb-3">
                                <div className="form-check">
                                    <input
                                        type="checkbox"
                                        className="form-check-input"
                                        id="remember"
                                        checked={data.remember}
                                        onChange={(e) => setData('remember', e.target.checked)}
                                    />
                                    <label className="form-check-label small" htmlFor="remember">
                                        Ingat saya
                                    </label>
                                </div>
                                <Link href="/" className="small text-decoration-none">
                                    <i className="bi bi-arrow-left" aria-hidden="true" /> Ke Beranda
                                </Link>
                            </div>

                            <button
                                type="submit"
                                className="btn w-100 fw-semibold text-white"
                                style={{
                                    backgroundColor: '#c2410c',
                                    borderColor: '#c2410c',
                                    borderRadius: '8px',
                                    padding: '0.65rem',
                                }}
                                disabled={processing}
                            >
                                {processing ? (
                                    <>
                                        <span className="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" />
                                        Memproses...
                                    </>
                                ) : (
                                    <>
                                        <i className="bi bi-box-arrow-in-right me-1" aria-hidden="true" /> Masuk ke Panel
                                    </>
                                )}
                            </button>
                        </form>
                    </div>
                </main>
            </div>
        </>
    );
}
