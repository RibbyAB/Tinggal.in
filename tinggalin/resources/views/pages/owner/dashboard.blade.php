@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')

    {{-- Page header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h1 class="dashboard-title">Overview</h1>
            <p class="text-secondary mb-0">
                {{ __('Selamat datang kembali') }}, {{ strtok($userName, ' ') }}. {{ __('Ini ringkasan kost hari ini.') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <span class="btn btn-light border disabled opacity-100">
                <i class="bi bi-calendar3 me-1" aria-hidden="true"></i> {{ now()->translatedFormat('F Y') }}
            </span>
            <form method="POST" action="{{ route('owner.bills.generate') }}">
                @csrf
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> {{ __('Generate Tagihan') }}
                </button>
            </form>
        </div>
    </div>

    {{-- Stat cards --}}
    <section class="mb-4" aria-labelledby="summary-title">
        <h2 id="summary-title" class="visually-hidden">{{ __('Ringkasan') }}</h2>

        <div class="row g-3">

            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('owner.rooms.index') }}" class="card stat-card-clickable text-decoration-none h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <dl class="mb-0">
                            <dt class="stat-label">{{ __('Total Kamar') }}</dt>
                            <dd class="stat-value">{{ $overview['total'] }}</dd>
                        </dl>
                        <span class="stat-icon"><i class="bi bi-door-closed" aria-hidden="true"></i></span>
                    </div>
                    <div class="progress mt-3" role="progressbar" aria-label="{{ __('Okupansi') }}"
                         aria-valuenow="{{ round($overview['occupancyRate']) }}" aria-valuemin="0" aria-valuemax="100" style="height: 6px;">
                        <div class="progress-bar" style="width: {{ $overview['occupancyRate'] }}%;"></div>
                    </div>
                    <p class="stat-text">{{ __(':count terisi penuh · :percent% okupansi', ['count' => $overview['occupied'], 'percent' => round($overview['occupancyRate'])]) }}</p>
                </a>
            </div>

            <div class="col-sm-6 col-xl-3">
                <a href="{{ auth()->user()->isOwner() ? route('owner.reports.index') : route('owner.payments.index', ['status' => 'APPROVED']) }}" class="card stat-card-primary stat-card-clickable text-decoration-none h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <dl class="mb-0">
                            <dt class="stat-label">{{ __('Pendapatan Bulan Ini') }}</dt>
                            <dd class="stat-value">{{ \App\Support\Money::compact($overview['monthlyRevenue']) }}</dd>
                        </dl>
                        <span class="stat-icon"><i class="bi bi-cash-stack" aria-hidden="true"></i></span>
                    </div>
                    <p class="stat-text">{{ __('Dari pembayaran yang sudah disetujui') }}</p>
                </a>
            </div>

            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('owner.tenants.index') }}" class="card stat-card-clickable text-decoration-none h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <dl class="mb-0">
                            <dt class="stat-label">{{ __('Penghuni Aktif') }}</dt>
                            <dd class="stat-value">{{ $activeTenants }}</dd>
                        </dl>
                        <span class="stat-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                    </div>
                    <p class="stat-text">{{ __('Tersebar di :count kamar', ['count' => $overview['occupied']]) }}</p>
                </a>
            </div>

            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('owner.payments.index') }}" class="card stat-card-clickable text-decoration-none h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <dl class="mb-0">
                            <dt class="stat-label">{{ __('Menunggu Verifikasi') }}</dt>
                            <dd class="stat-value">{{ $pendingPayments->count() }}</dd>
                        </dl>
                        <span class="stat-icon stat-icon-warning"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
                    </div>
                    <p class="stat-text">{{ __('Pembayaran perlu dicek') }}</p>
                </a>
            </div>

        </div>
    </section>

    {{-- Charts (HTML + CSS only) --}}
    <div class="row g-3 mb-4">

        <section class="col-xl-8" aria-labelledby="revenue-title">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                @php
                    $rawMax = (float) $revenue->max('revenue');
                    if ($rawMax <= 0) {
                        $yStep = 5_000_000;
                        $yTicksCount = 3;
                    } else {
                        $yTicksCount = 3;
                        $roughStep = $rawMax / $yTicksCount;
                        $magnitude = 10 ** floor(log10($roughStep));
                        $fraction = $roughStep / $magnitude;
                        $niceFraction = match (true) {
                            $fraction <= 1 => 1,
                            $fraction <= 2 => 2,
                            $fraction <= 2.5 => 2.5,
                            $fraction <= 5 => 5,
                            default => 10,
                        };
                        $yStep = $niceFraction * $magnitude;
                        if ($rawMax > ($yStep * $yTicksCount) * 0.88) {
                            $yTicksCount = 4;
                        }
                    }
                    $yMax = $yStep * $yTicksCount;
                    $yTicks = collect(range($yTicksCount, 0))
                        ->map(fn ($i) => $i === 0 ? 'Rp 0' : \App\Support\Money::compact($i * $yStep));
                @endphp
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h2 id="revenue-title" class="h6 fw-bold mb-0">{{ __('Pendapatan') }}</h2>
                        <p class="small text-secondary mb-0">{{ \Carbon\Carbon::createFromFormat('Y-m', $revenue->first()['month'])->translatedFormat('F') }} – {{ \Carbon\Carbon::createFromFormat('Y-m', $revenue->last()['month'])->translatedFormat('F Y') }}</p>
                    </div>
                    <p class="chart-total mb-0">{{ \App\Support\Money::compact($revenue->sum('revenue')) }}</p>
                </div>

                <div class="bar-chart-grid" role="img" aria-label="{{ __('Grafik pendapatan 6 bulan terakhir') }}">
                    <div class="bar-y-axis" aria-hidden="true">
                        @foreach ($yTicks as $tickLabel)
                            <span class="bar-y-tick">{{ $tickLabel }}</span>
                        @endforeach
                    </div>

                    <div class="bar-plot-area">
                        <div class="bar-gridlines" aria-hidden="true">
                            @foreach ($yTicks as $tickLabel)
                                <span class="bar-grid-line"></span>
                            @endforeach
                        </div>
                        <ul class="bar-bars list-unstyled mb-0">
                            @foreach ($revenue as $row)
                                @php
                                    $label = \App\Support\Money::compact($row['revenue']);
                                    $fullLabel = \App\Support\Money::format($row['revenue']);
                                    $monthFull = \Carbon\Carbon::createFromFormat('Y-m', $row['month'])->translatedFormat('F Y');
                                    $pct = $row['revenue'] > 0 ? max(3, round($row['revenue'] / $yMax * 100, 2)) : 0;
                                @endphp
                                <li class="bar-col" title="{{ $monthFull }}: {{ $fullLabel }}">
                                    <span class="bar-value">{{ $label }}</span>
                                    <div class="bar" style="height: {{ $pct }}%;"></div>
                                    <span class="visually-hidden">{{ $monthFull }}: {{ $fullLabel }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div aria-hidden="true"></div>

                    <div class="bar-months">
                        @foreach ($revenue as $row)
                            <span class="bar-month">{{ \Carbon\Carbon::createFromFormat('Y-m', $row['month'])->translatedFormat('M') }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="col-xl-4" aria-labelledby="room-status-title">
            <a href="{{ route('owner.rooms.index') }}" class="card stat-card-clickable text-decoration-none h-100 border-0 shadow-sm rounded-4 p-3">
                <h2 id="room-status-title" class="h6 fw-bold mb-0">{{ __('Status Kamar') }}</h2>
                <p class="small text-secondary">{{ __('Distribusi :count kamar', ['count' => $overview['total']]) }}</p>

                @php
                    $t = max(1, $overview['total']);
                    $o = round($overview['occupied'] / $t * 100, 2);
                    $a = round(($overview['occupied'] + $overview['available']) / $t * 100, 2);
                @endphp
                <div class="donut my-2" role="img" aria-label="{{ __('Grafik status kamar') }}"
                     style="background: conic-gradient(var(--tinggal-primary) 0 {{ $o }}%, var(--tinggal-accent) {{ $o }}% {{ $a }}%, #e0a43a {{ $a }}% 100%);"></div>

                <ul class="list-unstyled mb-0 mt-3">
                    <li class="d-flex justify-content-between align-items-center py-1">
                        <span><span class="legend-dot legend-occupied" aria-hidden="true"></span>{{ __('Terisi penuh') }}</span>
                        <strong>{{ $overview['occupied'] }}</strong>
                    </li>
                    <li class="d-flex justify-content-between align-items-center py-1">
                        <span><span class="legend-dot legend-available" aria-hidden="true"></span>{{ __('Tersedia') }}</span>
                        <strong>{{ $overview['available'] }}</strong>
                    </li>
                    <li class="d-flex justify-content-between align-items-center py-1">
                        <span><span class="legend-dot legend-maintenance" aria-hidden="true"></span>Maintenance</span>
                        <strong>{{ $overview['maintenance'] }}</strong>
                    </li>
                </ul>
            </a>
        </section>

    </div>

    <div class="row g-3">

        {{-- Pending payments table --}}
        <section class="col-xl-8" aria-labelledby="payments-title">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 id="payments-title" class="h6 fw-bold mb-0">{{ __('Pembayaran Menunggu Verifikasi') }}</h2>
                    <a href="{{ route('owner.payments.index') }}" class="small">{{ __('Lihat semua') }}</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" aria-labelledby="payments-title">
                        <thead>
                            <tr>
                                <th scope="col">{{ __('Penghuni') }}</th>
                                <th scope="col">{{ __('Jumlah') }}</th>
                                <th scope="col">{{ __('Metode') }}</th>
                                <th scope="col">{{ __('Bukti') }}</th>
                                <th scope="col" class="text-end">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pendingPayments as $payment)
                                @php
                                    $rental = $payment->bill->rental;
                                    $name = $rental->tenant->user->name;
                                    $methodLabel = ['BANK_TRANSFER' => 'Transfer Bank', 'E_WALLET' => 'E-Wallet', 'CASH' => __('Tunai')][$payment->method] ?? $payment->method;
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="avatar avatar-sm">{{ strtoupper(substr($name, 0, 1)) }}</span>
                                            <div>
                                                <div class="fw-semibold">{{ $name }}</div>
                                                <div class="small text-secondary">{{ __('Kamar :number', ['number' => $rental->room->room_number]) }} · {{ \Carbon\Carbon::create($payment->bill->bill_year, $payment->bill->bill_month, 1)->translatedFormat('M Y') }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-semibold text-nowrap">{{ \App\Support\Money::format($payment->amount) }}</td>
                                    <td><span class="badge text-bg-light border fw-normal">{{ $methodLabel }}</span></td>
                                    <td>
                                        <a href="{{ route('payments.proof', $payment) }}" target="_blank" rel="noopener" class="small text-nowrap">
                                            <i class="bi bi-image" aria-hidden="true"></i> {{ __('Lihat') }}
                                            <span class="visually-hidden">{{ __('bukti') }} {{ $name }}</span>
                                        </a>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        @if (auth()->user()->role === 'OWNER')
                                            <form method="POST" action="{{ route('owner.payments.approve', $payment) }}" class="d-inline">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Approve</button>
                                            </form>
                                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $payment->id }}">
                                                <i class="bi bi-x-lg" aria-hidden="true"></i> Reject
                                            </button>
                                        @else
                                            <span class="small text-secondary">{{ __('Menunggu owner') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-secondary py-4">{{ __('Tidak ada pembayaran yang menunggu.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- Active complaints --}}
        <section class="col-xl-4" aria-labelledby="complaints-title">
            <a href="{{ route('owner.complaints.index') }}" class="card stat-card-clickable text-decoration-none h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 id="complaints-title" class="h6 fw-bold mb-0">{{ __('Komplain Aktif') }}</h2>
                    <span class="badge rounded-pill bg-danger">{{ $complaints->count() }}</span>
                </div>

                <ul class="list-group list-group-flush">
                    @forelse ($complaints as $complaint)
                        @php
                            $roomNo = $complaint->tenant->activeRental?->room?->room_number;
                            $priority = ['LOW' => __('Rendah'), 'MEDIUM' => __('Sedang'), 'HIGH' => __('Tinggi')][$complaint->priority] ?? $complaint->priority;
                        @endphp
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-semibold">{{ $complaint->title }}</div>
                                <div class="small text-secondary">
                                    @if ($roomNo){{ __('Kamar :number', ['number' => $roomNo]) }} · @endif{{ __('Prioritas') }} {{ $priority }}
                                </div>
                            </div>
                            @if ($complaint->status === 'IN_PROGRESS')
                                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">In Progress</span>
                            @else
                                <span class="badge rounded-pill bg-danger-subtle text-danger-emphasis">Open</span>
                            @endif
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-secondary">{{ __('Tidak ada komplain aktif.') }}</li>
                    @endforelse
                </ul>
            </a>
        </section>

    </div>

@foreach ($pendingPayments as $payment)
        <div class="modal fade" id="rejectModal{{ $payment->id }}" tabindex="-1" aria-labelledby="rejectModalTitle{{ $payment->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content rounded-4" method="POST" action="{{ route('owner.payments.reject', $payment) }}">
                    @csrf @method('PATCH')
                    <div class="modal-header border-0 pb-0">
                        <h2 class="modal-title h5 fw-bold" id="rejectModalTitle{{ $payment->id }}">{{ __('Tolak Pembayaran') }}</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Tutup') }}"></button>
                    </div>
                    <div class="modal-body">
                        <label for="note{{ $payment->id }}" class="form-label">{{ __('Alasan penolakan') }}</label>
                        <textarea id="note{{ $payment->id }}" name="note" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">{{ __('Batal') }}</button>
                        <button type="submit" class="btn btn-danger">{{ __('Tolak') }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

@endsection
