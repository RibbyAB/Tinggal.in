@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')

    {{-- Page header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h1 class="dashboard-title">Overview</h1>
            <p class="text-secondary mb-0">
                {{ __('Selamat datang kembali') }}, Budi. {{ __('Ini ringkasan kost hari ini.') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-light border">
                <i class="bi bi-calendar3 me-1" aria-hidden="true"></i> Oktober 2026
            </button>
            <button type="button" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> {{ __('Generate Tagihan') }}
            </button>
        </div>
    </div>

    {{-- Stat cards --}}
    <section class="mb-4" aria-labelledby="summary-title">
        <h2 id="summary-title" class="visually-hidden">{{ __('Ringkasan') }}</h2>

        <div class="row g-3">

            <div class="col-sm-6 col-xl-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <dl class="mb-0">
                            <dt class="stat-label">{{ __('Total Kamar') }}</dt>
                            <dd class="stat-value">18</dd>
                        </dl>
                        <span class="stat-icon"><i class="bi bi-door-closed" aria-hidden="true"></i></span>
                    </div>
                    <div class="progress mt-3" role="progressbar" aria-label="{{ __('Okupansi') }}"
                         aria-valuenow="39" aria-valuemin="0" aria-valuemax="100" style="height: 6px;">
                        <div class="progress-bar" style="width: 39%;"></div>
                    </div>
                    <p class="stat-text">{{ __('7 terisi penuh · 39% okupansi') }}</p>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card-primary h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <dl class="mb-0">
                            <dt class="stat-label">{{ __('Pendapatan Bulan Ini') }}</dt>
                            <dd class="stat-value">Rp 6,9 jt</dd>
                        </dl>
                        <span class="stat-icon"><i class="bi bi-cash-stack" aria-hidden="true"></i></span>
                    </div>
                    <p class="stat-text">{{ __('Dari pembayaran yang sudah disetujui') }}</p>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <dl class="mb-0">
                            <dt class="stat-label">{{ __('Penghuni Aktif') }}</dt>
                            <dd class="stat-value">13</dd>
                        </dl>
                        <span class="stat-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                    </div>
                    <p class="stat-text">{{ __('Tersebar di 9 kamar') }}</p>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <dl class="mb-0">
                            <dt class="stat-label">{{ __('Menunggu Verifikasi') }}</dt>
                            <dd class="stat-value">4</dd>
                        </dl>
                        <span class="stat-icon stat-icon-warning"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
                    </div>
                    <p class="stat-text">{{ __('Pembayaran perlu dicek') }}</p>
                </div>
            </div>

        </div>
    </section>

    {{-- Charts (HTML + CSS only) --}}
    <div class="row g-3 mb-4">

        <section class="col-xl-8" aria-labelledby="revenue-title">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h2 id="revenue-title" class="h6 fw-bold mb-0">{{ __('Pendapatan') }}</h2>
                        <p class="small text-secondary mb-0">April – September 2026</p>
                    </div>
                    <p class="chart-total mb-0">Rp 114,6 jt</p>
                </div>

                <ul class="bar-chart list-unstyled mb-0" aria-label="{{ __('Grafik pendapatan 6 bulan terakhir') }}">
                    <li class="bar-item">
                        <div class="bar-track"><div class="bar" style="height: 62%;" title="Rp 15,5 jt"></div></div>
                        <span class="bar-label">Apr</span>
                        <span class="visually-hidden">Rp 15,5 jt</span>
                    </li>
                    <li class="bar-item">
                        <div class="bar-track"><div class="bar" style="height: 68%;" title="Rp 17 jt"></div></div>
                        <span class="bar-label">{{ __('Mei') }}</span>
                        <span class="visually-hidden">Rp 17 jt</span>
                    </li>
                    <li class="bar-item">
                        <div class="bar-track"><div class="bar" style="height: 75%;" title="Rp 18,8 jt"></div></div>
                        <span class="bar-label">Jun</span>
                        <span class="visually-hidden">Rp 18,8 jt</span>
                    </li>
                    <li class="bar-item">
                        <div class="bar-track"><div class="bar" style="height: 79%;" title="Rp 19,8 jt"></div></div>
                        <span class="bar-label">Jul</span>
                        <span class="visually-hidden">Rp 19,8 jt</span>
                    </li>
                    <li class="bar-item">
                        <div class="bar-track"><div class="bar" style="height: 84%;" title="Rp 21 jt"></div></div>
                        <span class="bar-label">{{ __('Agu') }}</span>
                        <span class="visually-hidden">Rp 21 jt</span>
                    </li>
                    <li class="bar-item">
                        <div class="bar-track"><div class="bar" style="height: 90%;" title="Rp 22,5 jt"></div></div>
                        <span class="bar-label">Sep</span>
                        <span class="visually-hidden">Rp 22,5 jt</span>
                    </li>
                </ul>
            </div>
        </section>

        <section class="col-xl-4" aria-labelledby="room-status-title">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <h2 id="room-status-title" class="h6 fw-bold mb-0">{{ __('Status Kamar') }}</h2>
                <p class="small text-secondary">{{ __('Distribusi 18 kamar') }}</p>

                <div class="donut my-2" role="img" aria-label="{{ __('Grafik status kamar') }}"></div>

                <ul class="list-unstyled mb-0 mt-3">
                    <li class="d-flex justify-content-between align-items-center py-1">
                        <span><span class="legend-dot legend-occupied" aria-hidden="true"></span>{{ __('Terisi penuh') }}</span>
                        <strong>7</strong>
                    </li>
                    <li class="d-flex justify-content-between align-items-center py-1">
                        <span><span class="legend-dot legend-available" aria-hidden="true"></span>{{ __('Tersedia') }}</span>
                        <strong>10</strong>
                    </li>
                    <li class="d-flex justify-content-between align-items-center py-1">
                        <span><span class="legend-dot legend-maintenance" aria-hidden="true"></span>Maintenance</span>
                        <strong>1</strong>
                    </li>
                </ul>
            </div>
        </section>

    </div>

    <div class="row g-3">

        {{-- Pending payments table --}}
        <section class="col-xl-8" aria-labelledby="payments-title">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 id="payments-title" class="h6 fw-bold mb-0">{{ __('Pembayaran Menunggu Verifikasi') }}</h2>
                    <a href="#" class="small">{{ __('Lihat semua') }}</a>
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
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar avatar-sm">T</span>
                                        <div>
                                            <div class="fw-semibold">Tenant Demo</div>
                                            <div class="small text-secondary">{{ __('Kamar :number', ['number' => 101]) }} · Sep 2026</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-semibold text-nowrap">Rp 1.800.000</td>
                                <td><span class="badge text-bg-light border fw-normal">E-Wallet</span></td>
                                <td>
                                    <a href="#" class="small text-nowrap">
                                        <i class="bi bi-image" aria-hidden="true"></i> {{ __('Lihat') }}
                                        <span class="visually-hidden">{{ __('bukti') }} Tenant Demo</span>
                                    </a>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Approve</button>
                                    <button type="button" class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg" aria-hidden="true"></i> Reject</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar avatar-sm">A</span>
                                        <div>
                                            <div class="fw-semibold">Andi Pratama</div>
                                            <div class="small text-secondary">{{ __('Kamar :number', ['number' => 102]) }} · Sep 2026</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-semibold text-nowrap">Rp 2.500.000</td>
                                <td><span class="badge text-bg-light border fw-normal">E-Wallet</span></td>
                                <td>
                                    <a href="#" class="small text-nowrap">
                                        <i class="bi bi-image" aria-hidden="true"></i> {{ __('Lihat') }}
                                        <span class="visually-hidden">{{ __('bukti') }} Andi Pratama</span>
                                    </a>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Approve</button>
                                    <button type="button" class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg" aria-hidden="true"></i> Reject</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar avatar-sm">D</span>
                                        <div>
                                            <div class="fw-semibold">Dewi Lestari</div>
                                            <div class="small text-secondary">{{ __('Kamar :number', ['number' => 103]) }} · Sep 2026</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-semibold text-nowrap">Rp 1.200.000</td>
                                <td><span class="badge text-bg-light border fw-normal">Transfer Bank</span></td>
                                <td>
                                    <a href="#" class="small text-nowrap">
                                        <i class="bi bi-image" aria-hidden="true"></i> {{ __('Lihat') }}
                                        <span class="visually-hidden">{{ __('bukti') }} Dewi Lestari</span>
                                    </a>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Approve</button>
                                    <button type="button" class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg" aria-hidden="true"></i> Reject</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar avatar-sm">R</span>
                                        <div>
                                            <div class="fw-semibold">Rizky Ramadhan</div>
                                            <div class="small text-secondary">{{ __('Kamar :number', ['number' => 104]) }} · Sep 2026</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-semibold text-nowrap">Rp 1.800.000</td>
                                <td><span class="badge text-bg-light border fw-normal">E-Wallet</span></td>
                                <td>
                                    <a href="#" class="small text-nowrap">
                                        <i class="bi bi-image" aria-hidden="true"></i> {{ __('Lihat') }}
                                        <span class="visually-hidden">{{ __('bukti') }} Rizky Ramadhan</span>
                                    </a>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Approve</button>
                                    <button type="button" class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg" aria-hidden="true"></i> Reject</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- Active complaints --}}
        <section class="col-xl-4" aria-labelledby="complaints-title">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 id="complaints-title" class="h6 fw-bold mb-0">{{ __('Komplain Aktif') }}</h2>
                    <span class="badge rounded-pill bg-danger">3</span>
                </div>

                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="fw-semibold">{{ __('AC tidak dingin') }}</div>
                            <div class="small text-secondary">{{ __('Kamar :number', ['number' => 101]) }} · {{ __('Prioritas') }} {{ __('Sedang') }}</div>
                        </div>
                        <span class="badge rounded-pill bg-danger-subtle text-danger-emphasis">Open</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="fw-semibold">{{ __('Lampu kamar mati') }}</div>
                            <div class="small text-secondary">{{ __('Kamar :number', ['number' => 104]) }} · {{ __('Prioritas') }} {{ __('Tinggi') }}</div>
                        </div>
                        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">In Progress</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="fw-semibold">{{ __('Area parkir kurang bersih') }}</div>
                            <div class="small text-secondary">{{ __('Kamar :number', ['number' => 105]) }} · {{ __('Prioritas') }} {{ __('Rendah') }}</div>
                        </div>
                        <span class="badge rounded-pill bg-danger-subtle text-danger-emphasis">Open</span>
                    </li>
                </ul>
            </div>
        </section>

    </div>

@endsection
