<header class="sticky-top site-header border-bottom">
    <nav class="navbar navbar-expand-lg" aria-label="{{ __('Menu Utama') }}">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ asset('images/logo/logo.png') }}" alt="" class="brand-logo">
                Tinggal.in
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#menuUtama"
                    aria-controls="menuUtama" aria-expanded="false"
                    aria-label="{{ __('Buka Menu') }}">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kamar">{{ __('Kamar') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#fasilitas">{{ __('Fasilitas') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#cara-bayar">{{ __('Cara Bayar') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kontak">{{ __('Kontak') }}</a></li>
                </ul>

                <ul class="navbar-nav flex-row gap-2 me-lg-3" aria-label="{{ __('Bahasa') }}">
                    <li class="nav-item">
                        <a class="nav-link @if (app()->getLocale() === 'id') fw-bold text-primary @endif"
                           href="{{ route('lang.switch', 'id') }}" hreflang="id"
                           @if (app()->getLocale() === 'id') aria-current="true" @endif>ID</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if (app()->getLocale() === 'en') fw-bold text-primary @endif"
                           href="{{ route('lang.switch', 'en') }}" hreflang="en"
                           @if (app()->getLocale() === 'en') aria-current="true" @endif>EN</a>
                    </li>
                </ul>

                <a class="btn btn-primary" href="{{ route('login') }}">
                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                    {{ __('Masuk') }}
                </a>
            </div>

        </div>
    </nav>
</header>