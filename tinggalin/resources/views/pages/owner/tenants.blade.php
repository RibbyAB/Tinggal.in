@extends('layouts.dashboard')

@section('title', __('Penghuni'))

@php use App\Support\Badge; use App\Support\Money; @endphp

@section('content')

    <x-page-head :title="__('Penghuni')" :subtitle="__('Daftar :count penghuni aktif yang tersebar di :rooms kamar terisi.', ['count' => $stats['activeTenants'], 'rooms' => $stats['occupiedRooms']])">
        <form method="GET" action="{{ route('owner.tenants.index') }}" class="d-flex gap-2" role="search">
            <label for="tenant-search" class="visually-hidden">{{ __('Cari penghuni') }}</label>
            <input type="search" id="tenant-search" name="search" value="{{ request('search') }}" class="form-control" placeholder="{{ __('Cari penghuni...') }}">
            <button class="btn btn-light border" type="submit">{{ __('Cari') }}</button>
        </form>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tenantAdd">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ __('Tambah Penghuni') }}
        </button>
    </x-page-head>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><x-stat variant="primary" :label="__('Total Penghuni Aktif')" :value="$stats['activeTenants']" icon="bi-people" :sub="__('Tersebar di :count kamar hunian', ['count' => $stats['occupiedRooms']])" /></div>
        <div class="col-md-4"><x-stat :label="__('Kamar Terisi')" :value="$stats['occupiedRooms']" icon="bi-door-closed" :sub="__('Semua kontrak aktif berjalan')" /></div>
        <div class="col-md-4"><x-stat :label="__('Check-in Terbaru')" :value="$stats['latest']?->start_date->translatedFormat('F Y') ?? '—'" icon="bi-calendar3"
            :sub="$stats['latest'] ? $stats['latest']->tenant->user->name.' — '.__('Kamar :number', ['number' => $stats['latest']->room->room_number]) : null" /></div>
    </div>

    <section class="card border-0 shadow-sm rounded-4" aria-labelledby="tenants-title">
        <div class="p-3"><h2 id="tenants-title" class="h6 fw-bold mb-0">{{ __('Direktori Penghuni') }}</h2></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="ps-3">{{ __('Penghuni') }}</th>
                        <th scope="col">{{ __('Kamar') }}</th>
                        <th scope="col">{{ __('No. HP') }}</th>
                        <th scope="col">{{ __('Tanggal Check-in') }}</th>
                        <th scope="col">{{ __('Harga Terkunci') }}</th>
                        <th scope="col">{{ __('Status') }}</th>
                        <th scope="col" class="text-end pe-3">{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tenants as $tenant)
                        @php $rental = $tenant->rentals->first(); @endphp
                        <tr>
                            <td class="ps-3"><x-who :name="$tenant->user->name" :sub="$tenant->user->email" /></td>
                            <td>
                                @if ($rental)
                                    <div class="fw-semibold">{{ __('Kamar :number', ['number' => $rental->room->room_number]) }}</div>
                                    <div class="small text-secondary">{{ Badge::roomType($rental->room->type) }} · {{ $rental->room->capacity }} {{ __('orang') }}</div>
                                @else — @endif
                            </td>
                            <td class="text-nowrap">{{ $tenant->user->phone ?: '—' }}</td>
                            <td class="text-nowrap">{{ $rental?->start_date->translatedFormat('d M Y') ?? '—' }}</td>
                            <td class="fw-semibold text-nowrap">{{ $rental ? Money::format($rental->monthly_price) : '—' }}</td>
                            <td>
                                @if ($rental)<x-badge :pair="['badge-available', __('Aktif')]" />
                                @else<x-badge :pair="['bg-secondary-subtle text-secondary-emphasis', __('Belum menyewa')]" />@endif
                            </td>
                            <td class="text-end pe-3"><a class="btn btn-sm btn-outline-secondary" href="{{ route('owner.tenants.show', $tenant) }}">{{ __('Lihat Profil') }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-4">{{ __('Belum ada penghuni.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($tenants->hasPages())<div class="p-3 pb-0">{{ $tenants->links() }}</div>@endif
    </section>

    <div class="modal fade" id="tenantAdd" tabindex="-1" aria-labelledby="tenantAddTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content rounded-4" method="POST" action="{{ route('owner.tenants.store') }}">
                @csrf
                <input type="hidden" name="_modal" value="tenantAdd">
                <div class="modal-header border-0 pb-0">
                    <h2 class="modal-title h5 fw-bold" id="tenantAddTitle">{{ __('Tambah Penghuni') }}</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Tutup') }}"></button>
                </div>
                <div class="modal-body">
                    @if (old('_modal') === 'tenantAdd' && $errors->any())
                        <div class="alert alert-danger py-2 small" role="alert"><ul class="mb-0 ps-3">@foreach ($errors->all() as $m)<li>{{ $m }}</li>@endforeach</ul></div>
                    @endif
                    @include('partials.tenant-fields', ['tenant' => null, 'withPassword' => true])
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">{{ __('Batal') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>
                </div>
            </form>
        </div>
    </div>

@endsection
