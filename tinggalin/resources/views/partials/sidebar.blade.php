<aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-labelledby="sidebar-title">

    <div class="offcanvas-header">
        <span class="sidebar-brand-text">Tinggal.in</span>
        <button type="button" class="btn-close btn-close-white"
                data-bs-dismiss="offcanvas" data-bs-target="#sidebar"
                aria-label="{{ __('Tutup menu') }}"></button>
    </div>

    <div class="offcanvas-body flex-column p-3">

        <a href="{{ route('home') }}" class="sidebar-brand d-flex align-items-center gap-2 mb-4 pb-3">
            <span class="footer-logo">
                <img src="{{ asset('images/logo/logo.png') }}" alt="">
            </span>
            <span>
                <span id="sidebar-title" class="sidebar-brand-text d-block">Tinggal.in</span>
                <span class="sidebar-role d-block">{{ $role }}</span>
            </span>
        </a>

        <nav aria-label="{{ __('Menu dashboard') }}">
            <ul class="nav nav-pills flex-column gap-1">

                @if ($role === 'Owner')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}"
                           href="{{ route('owner.dashboard') }}"
                           @if (request()->routeIs('owner.dashboard')) aria-current="page" @endif>
                            <i class="bi bi-grid-1x2 me-2" aria-hidden="true"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-door-open me-2" aria-hidden="true"></i>{{ __('Kamar') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-people me-2" aria-hidden="true"></i>{{ __('Penghuni') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-key me-2" aria-hidden="true"></i>{{ __('Sewa') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-receipt me-2" aria-hidden="true"></i>{{ __('Tagihan') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-wallet2 me-2" aria-hidden="true"></i>{{ __('Pembayaran') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-chat-left-dots me-2" aria-hidden="true"></i>{{ __('Komplain') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-graph-up me-2" aria-hidden="true"></i>{{ __('Laporan') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-clock-history me-2" aria-hidden="true"></i>Activity Log</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-grid-1x2 me-2" aria-hidden="true"></i>Dashboard</a></li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tenant.bills.index') ? 'active' : '' }}"
                           href="{{ route('tenant.bills.index') }}"
                           @if (request()->routeIs('tenant.bills.index')) aria-current="page" @endif>
                            <i class="bi bi-receipt me-2" aria-hidden="true"></i>{{ __('Tagihan & Pembayaran') }}
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-chat-left-dots me-2" aria-hidden="true"></i>{{ __('Komplain') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-person me-2" aria-hidden="true"></i>{{ __('Profil') }}</a></li>
                @endif

            </ul>
        </nav>

    </div>
</aside>