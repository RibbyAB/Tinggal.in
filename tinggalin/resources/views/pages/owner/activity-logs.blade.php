@extends('layouts.dashboard')

@section('title', 'Activity Log')

@php use App\Support\Badge; @endphp

@section('content')

    <x-page-head title="Activity Log" :subtitle="__('Jejak audit seluruh aktivitas Owner, Admin, dan Tenant di sistem Tinggal.in.')">
        <x-filter-tabs param="entity" :label="__('Filter jenis aktivitas')" :current="$entity" :tabs="[
            '' => __('Semua'), 'Payment' => __('Pembayaran'), 'Bill' => __('Tagihan'), 'Room' => __('Kamar'),
            'Complaint' => __('Komplain'), 'Rental' => __('Sewa'), 'Tenant' => __('Penghuni'),
        ]" />
    </x-page-head>

    <section class="card border-0 shadow-sm rounded-4" aria-labelledby="log-title">
        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
            <h2 id="log-title" class="h6 fw-bold mb-0">{{ __('Riwayat Aktivitas Terbaru') }}</h2>
            <span class="small text-secondary">{{ __('Menampilkan :count aktivitas', ['count' => $logs->count()]) }}</span>
        </div>
        @forelse ($logs as $log)
            @php [$entityLabel, $entityClass] = Badge::logEntity($log->entity); $name = $log->user?->name ?? __('Sistem'); @endphp
            <div class="log-row d-flex justify-content-between align-items-center gap-3 p-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="avatar">{{ strtoupper(mb_substr($name, 0, 1)) }}</span>
                    <div>
                        <div><span class="fw-semibold">{{ Badge::logAction($log->action) }}</span>@if ($log->details) — <span class="text-secondary">{{ $log->details }}</span>@endif</div>
                        <div class="small text-secondary">{{ __('Oleh') }} <strong>{{ $name }}</strong>@if ($log->user) ({{ ucfirst(strtolower($log->user->role)) }})@endif · {{ $log->created_at->translatedFormat('d M Y, H:i') }}</div>
                    </div>
                </div>
                <span class="badge rounded-pill fw-medium {{ $entityClass }}">{{ $entityLabel }}</span>
            </div>
        @empty
            <p class="p-3 mb-0 text-secondary">{{ __('Belum ada aktivitas.') }}</p>
        @endforelse
        @if ($logs->hasPages())<div class="p-3 pb-0">{{ $logs->links() }}</div>@endif
    </section>

@endsection
