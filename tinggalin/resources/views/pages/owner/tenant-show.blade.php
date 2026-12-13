@extends('layouts.dashboard')

@section('title', $tenant->user->name)

@php use App\Support\Badge; use App\Support\Money; use Carbon\Carbon; @endphp

@section('content')

    <x-page-head :title="$tenant->user->name" :subtitle="$tenant->user->email.($tenant->user->phone ? ' · '.$tenant->user->phone : '')">
        <a href="{{ route('owner.tenants.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ __('Kembali') }}</a>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tenantEdit">{{ __('Ubah Data') }}</button>
    </x-page-head>

    <div class="row g-3">
        <div class="col-lg-5">
            <section class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <h2 class="h6 fw-bold">{{ __('Informasi Pribadi') }}</h2>
                <dl class="row mb-0 small">
                    <dt class="col-5 text-secondary fw-normal">{{ __('Nomor KTP') }}</dt><dd class="col-7">{{ $tenant->ktp_number ?: '—' }}</dd>
                    <dt class="col-5 text-secondary fw-normal">{{ __('Kontak Darurat') }}</dt><dd class="col-7">{{ $tenant->emergency_contact ?: '—' }}</dd>
                    <dt class="col-5 text-secondary fw-normal">{{ __('Alamat') }}</dt><dd class="col-7">{{ $tenant->address ?: '—' }}</dd>
                    <dt class="col-5 text-secondary fw-normal">{{ __('Akun') }}</dt><dd class="col-7">{{ $tenant->user->is_active ? __('Aktif') : __('Nonaktif') }}</dd>
                </dl>
            </section>
        </div>
        <div class="col-lg-7">
            <section class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <h2 class="h6 fw-bold">{{ __('Riwayat Sewa') }}</h2>
                <ul class="list-group list-group-flush">
                    @forelse ($tenant->rentals as $rental)
                        <li class="list-group-item px-0 d-flex justify-content-between gap-2">
                            <div>
                                <div class="fw-semibold">{{ __('Kamar :number', ['number' => $rental->room->room_number]) }} · {{ Money::format($rental->monthly_price) }}/{{ __('bln') }}</div>
                                <div class="small text-secondary">{{ $rental->start_date->translatedFormat('d M Y') }} – {{ $rental->end_date?->translatedFormat('d M Y') ?? __('sekarang') }}</div>
                            </div>
                            <x-badge :pair="$rental->status === 'ACTIVE' ? ['badge-available', __('Aktif')] : ['bg-secondary-subtle text-secondary-emphasis', __('Selesai')]" />
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-secondary">{{ __('Belum pernah menyewa.') }}</li>
                    @endforelse
                </ul>
            </section>
        </div>
        <div class="col-lg-7">
            <section class="card border-0 shadow-sm rounded-4 p-3">
                <h2 class="h6 fw-bold">{{ __('Tagihan') }}</h2>
                <ul class="list-group list-group-flush">
                    @php $bills = $tenant->rentals->flatMap->bills->sortByDesc(fn ($b) => $b->bill_year * 100 + $b->bill_month)->take(12); @endphp
                    @forelse ($bills as $bill)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span>{{ Carbon::create($bill->bill_year, $bill->bill_month, 1)->translatedFormat('F Y') }} · {{ Money::format($bill->amount) }}</span>
                            <x-badge :pair="Badge::bill($bill->status)" />
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-secondary">{{ __('Belum ada tagihan.') }}</li>
                    @endforelse
                </ul>
            </section>
        </div>
        <div class="col-lg-5">
            <section class="card border-0 shadow-sm rounded-4 p-3">
                <h2 class="h6 fw-bold">{{ __('Komplain') }}</h2>
                <ul class="list-group list-group-flush">
                    @forelse ($tenant->complaints as $c)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center gap-2">
                            <span>{{ $c->title }}</span><x-badge :pair="Badge::complaint($c->status)" />
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-secondary">{{ __('Tidak ada komplain.') }}</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>

    <div class="modal fade" id="tenantEdit" tabindex="-1" aria-labelledby="tenantEditTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content rounded-4" method="POST" action="{{ route('owner.tenants.update', $tenant) }}">
                @csrf @method('PUT')
                <input type="hidden" name="_modal" value="tenantEdit">
                <div class="modal-header border-0 pb-0">
                    <h2 class="modal-title h5 fw-bold" id="tenantEditTitle">{{ __('Ubah Data Penghuni') }}</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Tutup') }}"></button>
                </div>
                <div class="modal-body">
                    @if (old('_modal') === 'tenantEdit' && $errors->any())
                        <div class="alert alert-danger py-2 small" role="alert"><ul class="mb-0 ps-3">@foreach ($errors->all() as $m)<li>{{ $m }}</li>@endforeach</ul></div>
                    @endif
                    @include('partials.tenant-fields', ['tenant' => $tenant])
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">{{ __('Batal') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('Simpan Perubahan') }}</button>
                </div>
            </form>
        </div>
    </div>

@endsection
