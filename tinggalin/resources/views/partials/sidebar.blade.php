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

                @php
                    $items = in_array($role, ['Owner', 'Admin'])
                        ? array_filter([
                            ['owner.dashboard', 'bi-grid-1x2', 'Dashboard', 'owner.dashboard'],
                            ['owner.rooms.index', 'bi-door-open', __('Kamar'), 'owner.rooms.*'],
                            ['owner.tenants.index', 'bi-people', __('Penghuni'), 'owner.tenants.*'],
                            ['owner.rentals.index', 'bi-key', __('Sewa'), 'owner.rentals.*'],
                            ['owner.bills.index', 'bi-receipt', __('Tagihan'), 'owner.bills.*'],
                            ['owner.payments.index', 'bi-wallet2', __('Pembayaran'), 'owner.payments.*'],
                            ['owner.complaints.index', 'bi-chat-left-dots', __('Komplain'), 'owner.complaints.*'],
                            $role === 'Owner' ? ['owner.reports.index', 'bi-graph-up', __('Laporan'), 'owner.reports.*'] : null,
                            $role === 'Owner' ? ['owner.logs.index', 'bi-clock-history', 'Activity Log', 'owner.logs.*'] : null,
                        ])
                        : [
                            ['tenant.dashboard', 'bi-grid-1x2', 'Dashboard', 'tenant.dashboard'],
                            ['tenant.bills.index', 'bi-receipt', __('Tagihan & Pembayaran'), 'tenant.bills.*'],
                            ['tenant.complaints.index', 'bi-chat-left-dots', __('Komplain'), 'tenant.complaints.*'],
                            ['tenant.profile', 'bi-person', __('Profil'), 'tenant.profile*'],
                        ];
                @endphp

                @foreach ($items as [$route, $icon, $label, $pattern])
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}"
                           @if (request()->routeIs($pattern)) aria-current="page" @endif>
                            <i class="bi {{ $icon }} me-2" aria-hidden="true"></i>{{ $label }}
                        </a>
                    </li>
                @endforeach

            </ul>
        </nav>

    </div>
</aside>