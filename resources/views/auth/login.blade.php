<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas - Portal Bapenda Kalsel</title>
    <link rel="icon" href="{{ asset('assets/images/logo-bapenda.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #192a3d;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        a[href], button, label[for], input[type="checkbox"] {
            cursor: pointer;
        }
        a[href]:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 3px solid rgba(49, 49, 135, 0.35);
            outline-offset: 2px;
        }
        .login-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
            max-width: 440px;
            width: 100%;
            overflow: hidden;
        }
        .login-header {
            background-color: #313187;
            border-bottom: 4px solid #c2410c;
            color: #fff;
            padding: 1.75rem 1.5rem 1.35rem;
            text-align: center;
        }
        .btn-bpd {
            background-color: #c2410c;
            border-color: #c2410c;
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
            padding: 0.65rem;
        }
        .btn-bpd:hover {
            background-color: #9a3412;
            border-color: #9a3412;
            color: #fff;
        }
        .btn-toggle-password {
            border-color: #dee2e6;
            color: #475569;
            background-color: #f8fafc;
            min-width: 44px;
        }
        .btn-toggle-password:hover,
        .btn-toggle-password:focus-visible {
            background-color: #e2e8f0;
            border-color: #cbd5e1;
            color: #1e293b;
        }
    </style>
</head>
<body>
    <main class="login-card">
        <div class="login-header">
            <img src="{{ asset('assets/images/logo-bapenda.png') }}"
                 alt="Logo Bapenda Kalsel"
                 width="58"
                 height="58"
                 style="height: 58px; width: auto; background: #fff; padding: 6px; border-radius: 14px;"
                 class="mb-3">
            <h1 class="h5 fw-bold mb-1">Portal Manajemen Layanan</h1>
            <p class="small mb-0 opacity-75">Bapenda Provinsi Kalimantan Selatan</p>
        </div>
        <div class="p-4">
            @if($errors->any())
                <div class="alert alert-danger small py-2" role="alert">
                    <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email Petugas</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email') }}"
                               class="form-control"
                               placeholder="Masukkan email petugas"
                               autocomplete="username"
                               required
                               autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock" aria-hidden="true"></i></span>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control"
                               placeholder="Masukkan kata sandi"
                               autocomplete="current-password"
                               required>
                        <button type="button"
                                id="togglePasswordBtn"
                                class="btn btn-toggle-password"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                                title="Tampilkan kata sandi">
                            <i id="togglePasswordIcon" class="bi bi-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ route('home') }}" class="small text-decoration-none"><i class="bi bi-arrow-left" aria-hidden="true"></i> Ke Beranda</a>
                </div>
                <button type="submit" class="btn btn-bpd w-100">
                    <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> Masuk ke Panel
                </button>
            </form>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const toggleIcon = document.getElementById('togglePasswordIcon');

            if (!passwordInput || !toggleBtn || !toggleIcon) {
                return;
            }

            toggleBtn.addEventListener('click', function () {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';

                toggleIcon.classList.toggle('bi-eye', !isHidden);
                toggleIcon.classList.toggle('bi-eye-slash', isHidden);

                const nextLabel = isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
                toggleBtn.setAttribute('aria-label', nextLabel);
                toggleBtn.setAttribute('title', nextLabel);
                toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            });
        });
    </script>
</body>
</html>
