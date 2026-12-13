@extends('layouts.dashboard')

@section('title', __('Komplain'))

@php use App\Support\Badge; @endphp

@section('content')

    <x-page-head :title="__('Komplain')"
        :subtitle="$rental ? __('Kamar :number', ['number' => $rental->room->room_number]).' · '.Badge::roomType($rental->room->type).' · '.__('Laporkan kendala fasilitas agar segera ditangani pengelola.') : __('Laporkan kendala fasilitas agar segera ditangani pengelola.')" />

    <div class="row g-3">
        <section class="col-lg-5" aria-labelledby="new-title">
            <form class="card border-0 shadow-sm rounded-4 p-3" method="POST" action="{{ route('tenant.complaints.store') }}">
                @csrf
                <h2 id="new-title" class="h6 fw-bold mb-3">{{ __('Ajukan Komplain Baru') }}</h2>
                <div class="mb-3">
                    <label class="form-label" for="c-title">{{ __('Judul Kendala') }}</label>
                    <input id="c-title" name="title" maxlength="255" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="c-category">{{ __('Kategori Fasilitas') }}</label>
                    <select id="c-category" name="category" class="form-select">
                        @foreach (['FACILITY', 'WATER', 'ELECTRICITY', 'CLEANLINESS', 'SECURITY', 'OTHER'] as $k)
                            <option value="{{ $k }}" @selected(old('category', 'FACILITY') === $k)>{{ Badge::category($k) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="c-priority">{{ __('Prioritas') }}</label>
                    <select id="c-priority" name="priority" class="form-select">
                        @foreach (['LOW', 'MEDIUM', 'HIGH'] as $k)
                            <option value="{{ $k }}" @selected(old('priority', 'MEDIUM') === $k)>{{ Badge::priority($k)[1] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="c-desc">{{ __('Deskripsi Detail') }}</label>
                    <textarea id="c-desc" name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1" aria-hidden="true"></i>{{ __('Kirim Komplain') }}</button>
            </form>
        </section>

        <section class="col-lg-7" aria-labelledby="hist-title">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="d-flex justify-content-between align-items-center p-3">
                    <h2 id="hist-title" class="h6 fw-bold mb-0">{{ __('Riwayat Komplain Saya') }}</h2>
                    <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis">{{ $complaints->count() }} {{ __('Laporan') }}</span>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($complaints as $c)
                        <li class="list-group-item px-3 py-3">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div class="fw-semibold">{{ $c->title }}</div>
                                <x-badge :pair="Badge::complaint($c->status)" />
                            </div>
                            <div class="small text-secondary mb-1">{{ $c->created_at->translatedFormat('d M Y') }} · {{ __('Prioritas') }} {{ Badge::priority($c->priority)[1] }}</div>
                            <div>{{ $c->description }}</div>
                        </li>
                    @empty
                        <li class="list-group-item px-3 text-secondary">{{ __('Belum ada komplain.') }}</li>
                    @endforelse
                </ul>
            </div>
        </section>
    </div>

@endsection
