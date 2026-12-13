@extends('layouts.dashboard')

@section('title', __('Tagihan'))

@php use App\Support\Badge; use App\Support\Money; use Carbon\Carbon; @endphp

@section('content')

    <x-page-head :title="__('Tagihan')" :subtitle="__('Pantau tagihan bulanan seluruh penghuni lengkap dengan jatuh tempo.')">
        <form method="GET" action="{{ route('owner.bills.index') }}" class="d-flex gap-2">
            @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
            <label for="period" class="visually-hidden">{{ __('Periode') }}</label>
            <input type="month" id="period" name="period" value="{{ $date->format('Y-m') }}" class="form-control" onchange="this.form.submit()">
            <noscript><button class="btn btn-light border" type="submit">{{ __('Tampilkan') }}</button></noscript>
        </form>
        <form method="POST" action="{{ route('owner.bills.generate') }}">
            @csrf
            <input type="hidden" name="period" value="{{ $date->format('Y-m') }}">
            <button type="submit" class="btn btn-primary" title="{{ __('Buat tagihan periode :period untuk semua sewa aktif', ['period' => $date->translatedFormat('F Y')]) }}"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ __('Generate Tagihan') }} · {{ $date->translatedFormat('M Y') }}</button>
        </form>
    </x-page-head>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><x-stat :label="__('Total Tagihan Periode')" :value="Money::compact($stats['total'])" icon="bi-receipt" :sub="__(':count tagihan tercatat', ['count' => $stats['count']])" /></div>
        <div class="col-sm-6 col-xl-3"><x-stat variant="primary" :label="__('Sudah Lunas')" :value="$stats['paidCount']" icon="bi-check-lg" :sub="__(':amount terkonfirmasi', ['amount' => Money::compact($stats['paidSum'])])" /></div>
        <div class="col-sm-6 col-xl-3"><x-stat variant="warning" :label="__('Menunggu Verifikasi')" :value="$stats['pendingCount']" icon="bi-clock" :sub="__('Bukti transfer sudah masuk')" /></div>
        <div class="col-sm-6 col-xl-3"><x-stat variant="danger" :label="__('Belum Dibayar')" :value="$stats['unpaidCount']" icon="bi-x-lg" :sub="__('Perlu ditagih')" /></div>
    </div>

    <section class="card border-0 shadow-sm rounded-4" aria-labelledby="bills-title">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3">
            <h2 id="bills-title" class="h6 fw-bold mb-0">{{ __('Daftar Tagihan Bulanan') }} · {{ $date->translatedFormat('F Y') }}</h2>
            <x-filter-tabs :label="__('Filter status tagihan')" :current="$status" :tabs="['' => __('Semua'), 'UNPAID' => __('Belum Dibayar'), 'PENDING_VERIFICATION' => __('Menunggu'), 'PAID' => __('Lunas')]" />
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="ps-3">{{ __('Penghuni') }}</th><th scope="col">{{ __('Kamar') }}</th>
                        <th scope="col">{{ __('Periode') }}</th><th scope="col">{{ __('Jumlah') }}</th>
                        <th scope="col">{{ __('Jatuh Tempo') }}</th><th scope="col">{{ __('Status') }}</th>
                        <th scope="col" class="text-end pe-3">{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bills as $bill)
                        @php $period = Carbon::create($bill->bill_year, $bill->bill_month, 1)->translatedFormat('F Y'); @endphp
                        <tr>
                            <td class="ps-3"><x-who :name="$bill->rental->tenant->user->name" /></td>
                            <td class="text-nowrap">{{ __('Kamar :number', ['number' => $bill->rental->room->room_number]) }}</td>
                            <td>{{ $period }}</td>
                            <td class="fw-semibold text-nowrap">{{ Money::format($bill->amount) }}</td>
                            <td class="text-nowrap">{{ $bill->due_date->translatedFormat('d M Y') }}</td>
                            <td><x-badge :pair="Badge::bill($bill->status)" /></td>
                            <td class="text-end pe-3"><button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#bill{{ $bill->id }}">Detail</button></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-4">{{ __('Belum ada tagihan untuk periode ini.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($bills->hasPages())<div class="p-3 pb-0">{{ $bills->links() }}</div>@endif
    </section>

    @foreach ($bills as $bill)
        <div class="modal fade" id="bill{{ $bill->id }}" tabindex="-1" aria-labelledby="billTitle{{ $bill->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4">
                    <div class="modal-header border-0 pb-0">
                        <h2 class="modal-title h5 fw-bold" id="billTitle{{ $bill->id }}">{{ __('Detail Tagihan') }}</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Tutup') }}"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-1 fw-semibold">{{ $bill->rental->tenant->user->name }} · {{ __('Kamar :number', ['number' => $bill->rental->room->room_number]) }}</p>
                        <p class="text-secondary small">{{ Carbon::create($bill->bill_year, $bill->bill_month, 1)->translatedFormat('F Y') }} · {{ Money::format($bill->amount) }} · <x-badge :pair="Badge::bill($bill->status)" /></p>
                        <h3 class="h6 fw-bold">{{ __('Riwayat Pembayaran') }}</h3>
                        <ul class="list-group list-group-flush">
                            @forelse ($bill->payments as $p)
                                <li class="list-group-item px-0 d-flex justify-content-between align-items-center gap-2">
                                    <span class="small">{{ $p->paid_at?->translatedFormat('d M Y') }} · {{ Badge::method($p->method) }} · {{ Money::format($p->amount) }}</span>
                                    <span class="text-nowrap">
                                        <x-badge :pair="Badge::payment($p->status)" />
                                        <a href="{{ route('payments.proof', $p) }}" target="_blank" rel="noopener" class="small ms-1">{{ __('Bukti') }}</a>
                                    </span>
                                </li>
                            @empty
                                <li class="list-group-item px-0 text-secondary small">{{ __('Belum ada pembayaran.') }}</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

@endsection
