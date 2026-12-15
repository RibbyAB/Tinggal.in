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
            <button class="btn profile-trigger d-flex align-items-center gap-2" type="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                <span class="avatar">{{ substr($userName, 0, 1) }}</span>
                <span class="text-start d-none d-sm-block">
                    <span class="d-block fw-semibold small text-body">{{ $userName }}</span>
                    <span class="d-block text-secondary small">{{ $role }}</span>
                </span>
                <svg class="profile-chevron ms-1" width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6"/>
                </svg>
            </button>
            <ul class="dropdown-menu dropdown-menu-end profile-dropdown-menu">
                @if ($role === 'Tenant' && ! request()->routeIs('tenant.profile') && ! request()->is('profil', 'tenant/profile'))
                    <li>
                        <a class="dropdown-item profile-dropdown-item" href="{{ route('tenant.profile') }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <span>{{ __('Profil') }}</span>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                @endif
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item profile-logout-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                <polyline points="16 17 21 12 16 7"/>
                                <line x1="21" x2="9" y1="12" y2="12"/>
                            </svg>
                            <span>{{ __('Keluar') }}</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</header>