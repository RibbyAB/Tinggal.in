@extends('layouts.dashboard')

@section('title', __('Profil'))

@php use App\Support\Badge; use App\Support\Money; @endphp

@section('content')

    <x-page-head :title="__('Profil')" :subtitle="__('Informasi data penghuni, kontrak sewa kamar, dan keamanan akun.')" />

    <div class="row g-3">
        <section class="col-lg-6" aria-labelledby="personal-title">
            <form class="card border-0 shadow-sm rounded-4 p-3 h-100" method="POST" action="{{ route('tenant.profile.update') }}">
                @csrf @method('PUT')
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 id="personal-title" class="h6 fw-bold mb-0">{{ __('Informasi Pribadi') }}</h2>
                    <x-badge :pair="['badge-available', __('Aktif')]" />
                </div>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="avatar" style="width:64px;height:64px;font-size:1.5rem;">{{ strtoupper(mb_substr($tenant->user->name, 0, 1)) }}</span>
                    <div>
                        <div class="fw-bold fs-5">{{ $tenant->user->name }}</div>
                        <div class="text-secondary small">{{ $tenant->user->email }}@if ($rental) · {{ __('Penghuni Kamar :number', ['number' => $rental->room->room_number]) }}@endif</div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="p-name">{{ __('Nama Lengkap') }}</label>
                    <input id="p-name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $tenant->user->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="p-email">Email</label>
                    <input id="p-email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $tenant->user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="p-phone">{{ __('No. HP / WhatsApp') }}</label>
                    <input id="p-phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $tenant->user->phone) }}">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div><button type="submit" class="btn btn-primary">{{ __('Simpan Perubahan') }}</button></div>
            </form>
        </section>

        <div class="col-lg-6 d-flex flex-column gap-3">
            <section class="card border-0 shadow-sm rounded-4 p-3" aria-labelledby="rent-title">
                <h2 id="rent-title" class="h6 fw-bold mb-3">{{ __('Detail Sewa Kamar') }}</h2>
                @if ($rental)
                    <dl class="row mb-0 g-3">
                        <div class="col-6"><dt class="small text-secondary fw-normal">{{ __('Nomor Kamar') }}</dt><dd class="fw-semibold mb-0">{{ __('Kamar :number', ['number' => $rental->room->room_number]) }} · {{ Badge::roomType($rental->room->type) }}</dd></div>
                        <div class="col-6"><dt class="small text-secondary fw-normal">{{ __('Lantai & Kapasitas') }}</dt><dd class="fw-semibold mb-0">{{ __('Lantai :floor', ['floor' => $rental->room->floor]) }} · {{ $rental->room->capacity }} {{ __('orang') }}</dd></div>
                        <div class="col-6"><dt class="small text-secondary fw-normal">{{ __('Tanggal Check-in') }}</dt><dd class="fw-semibold mb-0">{{ $rental->start_date->translatedFormat('d F Y') }}</dd></div>
                        <div class="col-6"><dt class="small text-secondary fw-normal">{{ __('Harga Sewa Terkunci') }}</dt><dd class="fw-semibold mb-0 text-success">{{ Money::format($rental->monthly_price) }} /{{ __('bulan') }}</dd></div>
                    </dl>
                @else
                    <p class="text-secondary mb-0">{{ __('Kamu belum memiliki sewa aktif.') }}</p>
                @endif
            </section>

            <form class="card border-0 shadow-sm rounded-4 p-3" method="POST" action="{{ route('tenant.profile.password') }}">
                @csrf @method('PUT')
                <h2 class="h6 fw-bold mb-3">{{ __('Keamanan Akun') }}</h2>
                <div class="mb-3">
                    <label class="form-label" for="pw-current">{{ __('Password Saat Ini') }}</label>
                    <input id="pw-current" type="password" name="current_password" class="form-control @error('current_password', 'password') is-invalid @enderror" autocomplete="current-password" required>
                    @error('current_password', 'password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="pw-new">{{ __('Password Baru') }}</label>
                    <input id="pw-new" type="password" name="password" class="form-control @error('password', 'password') is-invalid @enderror" autocomplete="new-password" minlength="6" required>
                    @error('password', 'password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="pw-confirm">{{ __('Konfirmasi Password Baru') }}</label>
                    <input id="pw-confirm" type="password" name="password_confirmation" class="form-control" autocomplete="new-password" required>
                </div>
                <div><button type="submit" class="btn btn-outline-primary"><i class="bi bi-lock me-1" aria-hidden="true"></i>{{ __('Perbarui Password') }}</button></div>
            </form>
        </div>
    </div>

@endsection
