@extends('layouts.dashboard')

@section('title', __('Sewa'))

@php use App\Support\Badge; use App\Support\Money; @endphp

@section('content')

    <x-page-head :title="__('Sewa (Check-in / Check-out)')" :subtitle="__('Daftarkan penghuni baru ke kamar tersedia dan kunci harga sewa sejak hari pertama.')">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#checkin">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ __('Check-in Penghuni Baru') }}
        </button>
    </x-page-head>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><x-stat :label="__('Kontrak Sewa Aktif')" :value="$rentals->count()" icon="bi-key" :sub="__('Harga sewa terkunci otomatis')" /></div>
        <div class="col-md-4"><x-stat variant="primary" :label="__('Kamar Siap Check-in')" :value="$freeRooms->count()" icon="bi-door-closed" :sub="__('Tersedia untuk penghuni baru')" /></div>
        <div class="col-md-4"><x-stat variant="warning" :label="__('Check-out Bulan Ini')" :value="$checkedOutThisMonth" icon="bi-clock" :sub="$checkedOutThisMonth ? __('Penghuni selesai sewa') : __('Semua penghuni masih aktif')" /></div>
    </div>

    <div class="row g-3">
        <section class="col-xl-8" aria-labelledby="active-title">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="d-flex justify-content-between align-items-center p-3">
                    <h2 id="active-title" class="h6 fw-bold mb-0">{{ __('Kontrak Sewa Aktif') }}</h2>
                    <span class="badge rounded-pill badge-available">{{ $rentals->count() }} {{ __('Aktif') }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="ps-3">{{ __('Kamar') }}</th><th scope="col">{{ __('Penghuni') }}</th>
                                <th scope="col">{{ __('Mulai Sewa') }}</th><th scope="col">{{ __('Harga Terkunci') }}</th>
                                <th scope="col" class="text-end pe-3">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rentals as $rental)
                                <tr>
                                    <td class="ps-3"><div class="fw-semibold">{{ __('Kamar :number', ['number' => $rental->room->room_number]) }}</div><div class="small text-secondary">{{ Badge::roomType($rental->room->type) }}</div></td>
                                    <td>{{ $rental->tenant->user->name }}</td>
                                    <td class="text-nowrap">{{ $rental->start_date->translatedFormat('d M Y') }}</td>
                                    <td class="fw-semibold text-nowrap">{{ Money::format($rental->monthly_price) }}</td>
                                    <td class="text-end pe-3">
                                        <form method="POST" action="{{ route('owner.rentals.checkout', $rental) }}"
                                              onsubmit="return confirm(@js(__('Check-out :name dari kamar :room?', ['name' => $rental->tenant->user->name, 'room' => $rental->room->room_number])))">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Check-out</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-secondary py-4">{{ __('Belum ada kontrak aktif.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="col-xl-4" aria-labelledby="free-title">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="d-flex justify-content-between align-items-center p-3">
                    <h2 id="free-title" class="h6 fw-bold mb-0">{{ __('Kamar Siap Check-in') }}</h2>
                    <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis">{{ $freeRooms->count() }} {{ __('Tersedia') }}</span>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($freeRooms as $room)
                        <li class="list-group-item d-flex justify-content-between align-items-center gap-2 px-3">
                            <div>
                                <div class="fw-semibold">{{ __('Kamar :number', ['number' => $room->room_number]) }} · {{ Badge::roomType($room->type) }}</div>
                                <div class="small text-secondary">{{ __('Lantai :floor', ['floor' => $room->floor]) }} · {{ $room->capacity }} {{ __('orang') }} · {{ Money::format($room->price) }}/{{ __('bln') }}</div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#checkin" data-room="{{ $room->id }}">Check-in</button>
                        </li>
                    @empty
                        <li class="list-group-item px-3 text-secondary">{{ __('Tidak ada kamar kosong.') }}</li>
                    @endforelse
                </ul>
            </div>
        </section>
    </div>

    <div class="modal fade" id="checkin" tabindex="-1" aria-labelledby="checkinTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content rounded-4" method="POST" action="{{ route('owner.rentals.store') }}">
                @csrf
                <input type="hidden" name="_modal" value="checkin">
                <div class="modal-header border-0 pb-0">
                    <h2 class="modal-title h5 fw-bold" id="checkinTitle">{{ __('Check-in Penghuni Baru') }}</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Tutup') }}"></button>
                </div>
                <div class="modal-body">
                    @if (old('_modal') === 'checkin' && $errors->any())
                        <div class="alert alert-danger py-2 small" role="alert"><ul class="mb-0 ps-3">@foreach ($errors->all() as $m)<li>{{ $m }}</li>@endforeach</ul></div>
                    @endif
                    @if ($freeTenants->isEmpty())
                        <p class="small text-secondary">{{ __('Semua penghuni terdaftar sudah punya sewa aktif. Tambahkan penghuni baru lebih dulu di menu Penghuni.') }}</p>
                    @endif
                    <div class="mb-3">
                        <label class="form-label" for="ci-tenant">{{ __('Penghuni') }}</label>
                        <select id="ci-tenant" name="tenant_id" class="form-select" required>
                            <option value="">{{ __('Pilih penghuni') }}</option>
                            @foreach ($freeTenants as $t)<option value="{{ $t->id }}" @selected(old('tenant_id') == $t->id)>{{ $t->user->name }} ({{ $t->user->email }})</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="ci-room">{{ __('Kamar') }}</label>
                        <select id="ci-room" name="room_id" class="form-select" required>
                            <option value="">{{ __('Pilih kamar') }}</option>
                            @foreach ($freeRooms as $r)<option value="{{ $r->id }}" @selected(old('room_id') == $r->id)>{{ $r->room_number }} · {{ Badge::roomType($r->type) }} · {{ Money::format($r->price) }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="ci-date">{{ __('Tanggal mulai') }}</label>
                        <input id="ci-date" type="date" name="start_date" class="form-control" value="{{ old('start_date', now()->toDateString()) }}" required>
                    </div>
                    <div>
                        <label class="form-label" for="ci-notes">{{ __('Catatan') }}</label>
                        <textarea id="ci-notes" name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">{{ __('Batal') }}</button>
                    <button type="submit" class="btn btn-primary">Check-in</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('checkin').addEventListener('show.bs.modal', function (e) {
                var id = e.relatedTarget && e.relatedTarget.dataset.room;
                if (id) { document.getElementById('ci-room').value = id; }
            });
        </script>
    @endpush

@endsection
