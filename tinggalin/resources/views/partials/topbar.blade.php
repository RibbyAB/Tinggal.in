<header class="topbar d-flex align-items-center gap-3 px-3 px-lg-4 py-3 border-bottom">

    <button class="btn btn-outline-secondary d-lg-none" type="button"
            data-bs-toggle="offcanvas" data-bs-target="#sidebar"
            aria-controls="sidebar" aria-label="{{ __('Buka Menu') }}">
        <i class="bi bi-list" aria-hidden="true"></i>
    </button>

    <form class="topbar-search d-none d-md-block" role="search" action="#">
        <label for="search" class="visually-hidden">{{ __('Cari') }}</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
            <input type="search" id="search" class="form-control" placeholder="{{ __('Cari...') }}">
        </div>
    </form>

    <div class="ms-auto d-flex align-items-center gap-3">

        <p class="small mb-0" aria-label="{{ __('Bahasa') }}">
            <a href="{{ route('lang.switch', 'id') }}" hreflang="id">ID</a> |
            <a href="{{ route('lang.switch', 'en') }}" hreflang="en">EN</a>
        </p>

        <button type="button" class="btn btn-light rounded-circle position-relative" aria-label="{{ __('Notifikasi') }}">
            <i class="bi bi-bell" aria-hidden="true"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                3<span class="visually-hidden"> {{ __('notifikasi baru') }}</span>
            </span>
        </button>

        <div class="dropdown">
            <button class="btn d-flex align-items-center gap-2 dropdown-toggle" type="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                <span class="avatar">{{ substr($userName, 0, 1) }}</span>
                <span class="text-start d-none d-sm-block">
                    <span class="d-block fw-semibold small">{{ $userName }}</span>
                    <span class="d-block text-secondary small">{{ $role }}</span>
                </span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#">{{ __('Profil') }}</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('home') }}">{{ __('Keluar') }}</a></li>
            </ul>
        </div>

    </div>
</header>