@extends('layouts.dashboard')

@section('title', 'Dashboard')

@php use App\Support\Badge; use App\Support\Money; use Carbon\Carbon; $bank = config('app.bank'); @endphp

@section('content')

    <x-page-head :title="__('Dashboard Penghuni')"
        :subtitle="$rental
            ? __('Selamat datang kembali, :name', ['name' => $userName]).' · '.__('Kamar :number', ['number' => $rental->room->room_number]).' ('.Badge::roomType($rental->room->type).') · '.__('sewa sejak :date', ['date' => $rental->start_date->translatedFormat('F Y')])
            : __('Kamu belum memiliki sewa aktif. Hubungi pengelola kost.')">
        @if ($rental)
            <a href="{{ route('tenant.bills.index') }}" class="btn btn-primary"><i class="bi bi-upload me-1" aria-hidden="true"></i>{{ __('Bayar Tagihan') }}</a>
        @endif
    </x-page-head>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><x-stat variant="primary" :href="route('tenant.profile')" :label="__('Kamar Aktif')" :value="$rental ? __('Kamar :number', ['number' => $rental->room->room_number]) : '—'" icon="bi-door-closed"
            :sub="$rental ? Badge::roomType($rental->room->type).' · '.__('Harga terkunci :price/bulan', ['price' => Money::format($rental->monthly_price)]) : null" /></div>
        <div class="col-md-4">
            @if ($currentBill)
                <x-stat :href="route('tenant.bills.index')" :label="__('Tagihan :period', ['period' => Carbon::create($currentBill->bill_year, $currentBill->bill_month, 1)->translatedFormat('F Y')])"
                    :value="Money::format($currentBill->amount)" icon="bi-receipt" :variant="$currentBill->status === 'PAID' ? null : 'danger'"
                    :sub="$currentBill->status === 'PAID' ? __('Lunas') : __('Jatuh tempo :date', ['date' => $currentBill->due_date->translatedFormat('d M Y')])" />
            @else
                <x-stat :href="route('tenant.bills.index')" :label="__('Tagihan')" value="—" icon="bi-receipt" :sub="__('Belum ada tagihan')" />
            @endif
        </div>
        <div class="col-md-4"><x-stat variant="warning" :href="route('tenant.complaints.index')" :label="__('Komplain Aktif')" :value="$complaints->count()" icon="bi-chat-left-dots"
            :sub="$complaints->first() ? $complaints->first()->title.' · Status '.Badge::complaint($complaints->first()->status)[1] : __('Tidak ada komplain aktif.')" /></div>
    </div>

    <div class="row g-3">
        <section class="col-lg-6" aria-labelledby="recent-bills">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="d-flex justify-content-between align-items-center p-3">
                    <h2 id="recent-bills" class="h6 fw-bold mb-0">{{ __('Ringkasan Tagihan Terakhir') }}</h2>
                    <a href="{{ route('tenant.bills.index') }}" class="small">{{ __('Buka Tagihan') }} →</a>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($bills as $bill)
                        <li class="list-group-item px-3 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">{{ Carbon::create($bill->bill_year, $bill->bill_month, 1)->translatedFormat('F Y') }}</div>
                                <div class="small text-secondary">{{ Money::format($bill->amount) }} · {{ __('Jatuh tempo :date', ['date' => $bill->due_date->translatedFormat('d M Y')]) }}</div>
                            </div>
                            <x-badge :pair="Badge::bill($bill->status)" />
                        </li>
                    @empty
                        <li class="list-group-item px-3 text-secondary">{{ __('Belum ada tagihan.') }}</li>
                    @endforelse
                </ul>
            </div>
        </section>

        <section class="col-lg-6" aria-labelledby="info-title">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="d-flex justify-content-between align-items-center p-3">
                    <h2 id="info-title" class="h6 fw-bold mb-0">{{ __('Komplain & Info Pengelola') }}</h2>
                    <a href="{{ route('tenant.complaints.index') }}" class="small">{{ __('Kelola Komplain') }} →</a>
                </div>
                <div class="px-3 pb-3">
                    @foreach ($complaints as $c)
                        <div class="border rounded-3 p-3 mb-2 d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-semibold">{{ $c->title }}</div>
                                <div class="small text-secondary">{{ __('Dilaporkan :date', ['date' => $c->created_at->translatedFormat('d M Y')]) }} · {{ __('Prioritas') }} {{ Badge::priority($c->priority)[1] }}</div>
                            </div>
                            <x-badge :pair="Badge::complaint($c->status)" />
                        </div>
                    @endforeach
                    <div class="rounded-3 p-3 bg-success-subtle">
                        <div class="fw-semibold mb-1">{{ __('Kontak Pengelola Kost') }}</div>
                        <div>{{ $manager?->name }}@if ($manager?->phone) · WhatsApp <strong>{{ $manager->phone }}</strong>@endif</div>
                        <div class="small text-secondary">{{ __('Rekening') }} {{ $bank['name'] }}: {{ $bank['account'] }} {{ __('a.n.') }} {{ $bank['holder'] }}</div>
                    </div>
                </div>
            </div>
        </section>
    </div>

@endsection
