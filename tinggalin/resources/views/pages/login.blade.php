<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Masuk') }} - Tinggal.in</title>
    <link rel="icon" href="{{ asset('images/logo/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body class="login-page">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-3 py-lg-4">
        <div class="card login-card border-0 shadow-lg rounded-4 overflow-hidden w-100">
            <div class="row g-0">

                <section class="col-lg-6 p-4 p-xl-5" aria-labelledby="login-title">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <a href="{{ route('home') }}" class="login-back small">
                            <i class="bi bi-arrow-left" aria-hidden="true"></i>
                            {{ __('Kembali ke beranda') }}
                        </a>
                        <p class="small mb-0" aria-label="{{ __('Bahasa') }}">
                            <a href="{{ route('lang.switch', 'id') }}" hreflang="id">ID</a> |
                            <a href="{{ route('lang.switch', 'en') }}" hreflang="en">EN</a>
                        </p>
                    </div>

                    <a href="{{ route('home') }}" class="login-brand d-inline-flex align-items-center gap-2 mb-3">
                        <img src="{{ asset('images/logo/logo.png') }}" alt="" class="brand-logo">
                        Tinggal.in
                    </a>

                    <h1 id="login-title" class="login-title mb-1">{{ __('Selamat datang kembali') }}</h1>
                    <p class="text-secondary mb-3">{{ __('Masuk untuk mengelola kost atau membayar tagihanmu.') }}</p>

                    @if (session('success'))
                        <div class="alert alert-success py-2 small" role="status">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('login.attempt') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus>
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1" role="alert">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock" aria-hidden="true"></i></span>
                                <input type="password" id="password" name="password" class="form-control"
                                       autocomplete="current-password" required>
                                <button type="button" id="togglePassword" class="btn btn-outline-secondary"
                                        aria-label="{{ __('Tampilkan password') }}" aria-pressed="false">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">{{ __('Masuk') }}</button>
                    </form>

                    @if (config('app.show_demo_accounts'))
                        <aside class="login-demo rounded-3 p-3 mt-3 small" aria-labelledby="demo-accounts">
                            <h2 id="demo-accounts" class="h6 fw-bold mb-2">{{ __('Akun demo') }}</h2>
                            <ul class="list-unstyled mb-1">
                                <li>Owner: <code>owner@tinggal.in</code></li>
                                <li>Admin: <code>admin@tinggal.in</code></li>
                                <li>Tenant: <code>tenant@tinggal.in</code></li>
                            </ul>
                            <p class="mb-0 text-secondary">Password: <code>password123</code></p>
                        </aside>
                    @endif

                </section>
                <div class="col-lg-6 d-none d-lg-flex align-items-end login-panel p-5">
                    <div>
                        <p class="login-panel-title mb-2">{{ __('Satu dashboard untuk kamar, tagihan, dan pembayaran.') }}</p>
                        <p class="login-panel-text mb-0">{{ __('Owner memverifikasi, tenant tinggal upload bukti transfer.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const input = document.getElementById('password');
            const show = input.type === 'password';

            input.type = show ? 'text' : 'password';
            this.setAttribute('aria-pressed', show);
            this.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
</body>
</html>