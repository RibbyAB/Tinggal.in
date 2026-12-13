@extends('layouts.dashboard')

@section('title', __('Laporan'))

@php use App\Support\Badge; use App\Support\Money; use Carbon\Carbon; @endphp

@section('content')

    @php
        $first = Carbon::createFromFormat('Y-m', $revenue->first()['month']);
        $last = Carbon::createFromFormat('Y-m', $revenue->last()['month']);
    @endphp

    <x-page-head :title="__('Laporan Pendapatan')" :subtitle="__('Ringkasan pemasukan terverifikasi berdasarkan periode dan tipe kamar.')">
        <x-filter-tabs param="months" :label="__('Rentang laporan')" :current="$months" :tabs="[3 => __('3 Bulan'), 6 => __('6 Bulan'), 12 => __('12 Bulan')]" />
        <a href="{{ route('owner.reports.export', ['months' => $months]) }}" class="btn btn-primary"><i class="bi bi-upload me-1" aria-hidden="true"></i>{{ __('Export Laporan') }}</a>
    </x-page-head>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><x-stat variant="primary" :label="__('Total Akumulasi (:n Bulan)', ['n' => $months])" :value="Money::compact($total)" icon="bi-wallet2" :sub="$first->translatedFormat('F').' – '.$last->translatedFormat('F Y')" /></div>
        <div class="col-md-4"><x-stat :label="__('Pendapatan Bulan Ini')" :value="Money::compact($thisMonth)" icon="bi-graph-up" :sub="__('Dari pembayaran disetujui')" /></div>
        <div class="col-md-4"><x-stat :label="__('Potensi Maksimal / Bulan')" :value="Money::compact($potential)" icon="bi-door-closed" :sub="__('Jika seluruh :count kamar terisi', ['count' => $roomCount])" /></div>
    </div>

    <div class="row g-3">
        <section class="col-xl-8" aria-labelledby="trend-title">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h2 id="trend-title" class="h6 fw-bold mb-0">{{ __('Tren Pendapatan Bulanan') }}</h2>
                        <p class="small text-secondary mb-0">{{ $first->translatedFormat('F') }} – {{ $last->translatedFormat('F Y') }}</p>
                    </div>
                    <p class="chart-total mb-0">{{ Money::compact($total) }}</p>
                </div>
                <ul class="bar-chart list-unstyled mb-0" aria-label="{{ __('Grafik pendapatan bulanan') }}">
                    @foreach ($revenue as $row)
                        @php $label = Money::compact($row['revenue']); @endphp
                        <li class="bar-item">
                            <div class="bar-track"><div class="bar" style="height: {{ max(3, round($row['revenue'] / $revenueMax * 100)) }}%;" title="{{ $label }}"></div></div>
                            <span class="bar-label">{{ Carbon::createFromFormat('Y-m', $row['month'])->translatedFormat('M') }}</span>
                            <span class="visually-hidden">{{ $label }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="col-xl-4" aria-labelledby="type-title">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <h2 id="type-title" class="h6 fw-bold mb-3">{{ __('Kontribusi per Tipe Kamar') }}</h2>
                @foreach ($typeRows as $row)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold">{{ Badge::roomType($row['type']) }} ({{ Money::compact($row['price']) }}/{{ __('bln') }})</span>
                            <span>{{ Money::compact($row['revenue']) }}</span>
                        </div>
                        <div class="type-bar" role="img" aria-label="{{ Badge::roomType($row['type']) }}: {{ Money::compact($row['revenue']) }}"><span style="width: {{ round($row['revenue'] / $typeMax * 100) }}%;"></span></div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

@endsection
