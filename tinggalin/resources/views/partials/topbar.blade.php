<header class="topbar d-flex align-items-center gap-3 px-3 px-lg-4 py-3 border-bottom">

    <button class="btn btn-outline-secondary d-lg-none" type="button"
            data-bs-toggle="offcanvas" data-bs-target="#sidebar"
            aria-controls="sidebar" aria-label="{{ __('Buka Menu') }}">
        <i class="bi bi-list" aria-hidden="true"></i>
    </button>

    @if (in_array($role, ['Owner', 'Admin']))
        <form class="topbar-search d-none d-md-block" role="search" method="GET" action="{{ route('owner.rooms.index') }}">
            <label for="search" class="visually-hidden">{{ __('Cari kamar') }}</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input type="search" id="search" name="search" class="form-control" value="{{ request()->routeIs('owner.rooms.index') ? request('search') : '' }}" placeholder="{{ __('Cari kamar...') }}">
            </div>
        </form>
    @endif

    <div class="ms-auto d-flex align-items-center gap-3">

        <p class="small mb-0" aria-label="{{ __('Bahasa') }}">
            <a href="{{ route('lang.switch', 'id') }}" hreflang="id">ID</a> |
            <a href="{{ route('lang.switch', 'en') }}" hreflang="en">EN</a>
        </p>

        <a href="{{ $notifUrl }}" class="btn btn-light rounded-circle position-relative" aria-label="{{ __('Notifikasi') }}">
            <i class="bi bi-bell" aria-hidden="true"></i>
            @if ($notifCount > 0)
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    {{ $notifCount }}<span class="visually-hidden"> {{ __('notifikasi baru') }}</span>
                </span>
            @endif
        </a>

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
                @if ($role === 'Tenant')
                    <li><a class="dropdown-item" href="{{ route('tenant.profile') }}">{{ __('Profil') }}</a></li>
                    <li><hr class="dropdown-divider"></li>
                @endif
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">{{ __('Keluar') }}</button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</header>