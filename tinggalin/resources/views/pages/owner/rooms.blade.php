@extends('layouts.dashboard')

@section('title', __('Kamar'))

@php
    use App\Support\Badge;
    use App\Support\Money;
    $status = request('status');
@endphp

@section('content')

    <x-page-head :title="__('Kamar')" :subtitle="__('Kelola seluruh :count unit kamar, harga sewa bulanan, dan status ketersediaan.', ['count' => $stats['total']])">
        <x-filter-tabs :label="__('Filter status kamar')" :current="$status" :tabs="[
            '' => __('Semua').' ('.$stats['total'].')',
            'AVAILABLE' => __('Tersedia').' ('.$stats['available'].')',
            'OCCUPIED' => __('Terisi penuh').' ('.$stats['occupied'].')',
            'MAINTENANCE' => 'Maintenance ('.$stats['maintenance'].')',
        ]" />
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#roomAdd">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ __('Tambah Kamar') }}
        </button>
    </x-page-head>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><x-stat :label="__('Total Kamar')" :value="$stats['total']" icon="bi-door-closed"
            :sub="__(':floors lantai · :types tipe kamar', ['floors' => $stats['floors'], 'types' => $stats['types']])" /></div>
        <div class="col-sm-6 col-xl-3"><x-stat variant="primary" :label="__('Tersedia Siap Huni')" :value="$stats['available']" icon="bi-check-lg"
            :sub="__('Siap untuk penghuni baru')" /></div>
        <div class="col-sm-6 col-xl-3"><x-stat :label="__('Terisi Penuh')" :value="$stats['occupied']" icon="bi-people"
            :sub="__(':percent% okupansi kamar', ['percent' => $stats['total'] ? round($stats['occupied'] / $stats['total'] * 100) : 0])" /></div>
        <div class="col-sm-6 col-xl-3"><x-stat variant="warning" label="Maintenance" :value="$stats['maintenance']" icon="bi-clock"
            :sub="$stats['maintenance'] ? __('Kamar :list dalam perawatan', ['list' => $stats['maintenanceRooms']->join(', ')]) : __('Tidak ada kamar dalam perawatan')" /></div>
    </div>

    <section class="card border-0 shadow-sm rounded-4" aria-labelledby="rooms-title">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <h2 id="rooms-title" class="h6 fw-bold mb-0">{{ __('Daftar Unit Kamar') }}</h2>
                @if (request()->filled('search'))
                    <a href="{{ route('owner.rooms.index', array_filter(['status' => $status])) }}"
                       class="badge rounded-pill text-bg-light border text-decoration-none fw-normal"
                       title="{{ __('Reset pencarian') }}">
                        {{ __('Pencarian') }}: "{{ request('search') }}" <i class="bi bi-x-lg ms-1" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
            <span class="small text-secondary">{{ __('Menampilkan :shown dari :total kamar', ['shown' => $rooms->count(), 'total' => $rooms->total()]) }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="ps-3">{{ __('Kamar') }}</th>
                        <th scope="col">{{ __('Tipe') }}</th>
                        <th scope="col">{{ __('Lantai & Kapasitas') }}</th>
                        <th scope="col">{{ __('Penghuni Saat Ini') }}</th>
                        <th scope="col">{{ __('Harga / Bulan') }}</th>
                        <th scope="col">{{ __('Status') }}</th>
                        <th scope="col" class="text-end pe-3">{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rooms as $room)
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ asset($room->image) }}" alt="" class="room-thumb">
                                    <div>
                                        <div class="fw-semibold">{{ __('Kamar :number', ['number' => $room->room_number]) }}</div>
                                        <div class="small text-secondary">Kost Tinggal.in</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis fw-medium">{{ Badge::roomType($room->type) }}</span></td>
                            <td class="text-nowrap">{{ __('Lantai :floor', ['floor' => $room->floor]) }} · {{ $room->capacity }} {{ __('orang') }}</td>
                            <td>{{ $room->rentals->map(fn ($r) => $r->tenant->user->name)->join(', ') ?: '—' }}</td>
                            <td class="fw-semibold text-nowrap">{{ Money::format($room->price) }}</td>
                            <td><x-badge :pair="Badge::room($room->status)" /></td>
                            <td class="text-end pe-3 text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#roomStatus{{ $room->id }}">{{ __('Ubah Status') }}</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#roomEdit{{ $room->id }}">Detail</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-4">{{ __('Tidak ada kamar yang cocok.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($rooms->hasPages())<div class="p-3 pb-0">{{ $rooms->links() }}</div>@endif
    </section>

    {{-- Tambah kamar --}}
    <div class="modal fade" id="roomAdd" tabindex="-1" aria-labelledby="roomAddTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content rounded-4" method="POST" action="{{ route('owner.rooms.store') }}">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h2 class="modal-title h5 fw-bold" id="roomAddTitle">{{ __('Tambah Kamar') }}</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Tutup') }}"></button>
                </div>
                <div class="modal-body">@include('partials.room-fields', ['room' => null, 'formId' => 'roomAdd'])</div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">{{ __('Batal') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>
                </div>
            </form>
        </div>
    </div>

    @foreach ($rooms as $room)
        {{-- Detail / edit --}}
        <div class="modal fade" id="roomEdit{{ $room->id }}" tabindex="-1" aria-labelledby="roomEditTitle{{ $room->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content rounded-4" method="POST" action="{{ route('owner.rooms.update', $room) }}">
                    @csrf @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h2 class="modal-title h5 fw-bold" id="roomEditTitle{{ $room->id }}">{{ __('Kamar :number', ['number' => $room->room_number]) }}</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Tutup') }}"></button>
                    </div>
                    <div class="modal-body">@include('partials.room-fields', ['room' => $room, 'formId' => 'roomEdit'.$room->id])</div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">{{ __('Batal') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('Simpan Perubahan') }}</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Ubah status --}}
        <div class="modal fade" id="roomStatus{{ $room->id }}" tabindex="-1" aria-labelledby="roomStatusTitle{{ $room->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <form class="modal-content rounded-4" method="POST" action="{{ route('owner.rooms.status', $room) }}">
                    @csrf @method('PATCH')
                    <div class="modal-header border-0 pb-0">
                        <h2 class="modal-title h6 fw-bold" id="roomStatusTitle{{ $room->id }}">{{ __('Ubah Status Kamar :number', ['number' => $room->room_number]) }}</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Tutup') }}"></button>
                    </div>
                    <div class="modal-body">
                        @if ($room->status === 'OCCUPIED')
                            <p class="small text-secondary mb-0">{{ __('Kamar masih dihuni. Lakukan check-out terlebih dahulu sebelum mengubah statusnya.') }}</p>
                        @else
                            <label class="form-label" for="status{{ $room->id }}">{{ __('Status') }}</label>
                            <select id="status{{ $room->id }}" name="status" class="form-select">
                                <option value="AVAILABLE" @selected($room->status === 'AVAILABLE')>{{ __('Tersedia') }}</option>
                                <option value="MAINTENANCE" @selected($room->status === 'MAINTENANCE')>Maintenance</option>
                            </select>
                        @endif
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">{{ __('Batal') }}</button>
                        @if ($room->status !== 'OCCUPIED')<button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>@endif
                    </div>
                </form>
            </div>
        </div>
    @endforeach

@endsection
