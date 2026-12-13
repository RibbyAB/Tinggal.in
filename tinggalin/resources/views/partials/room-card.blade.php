@php
    $icons = collect($room->facility_list)->take(3);
@endphp
<div class="col" data-type="{{ strtolower($room->type) }}">
    <article class="card room-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
        <img src="{{ asset($room->image) }}" class="card-img-top" alt="{{ __('Foto Kamar :number', ['number' => $room->room_number]) }}">
        <div class="card-body d-flex flex-column">
            <p class="mb-2">
                <span class="badge rounded-pill text-bg-light border">{{ ucfirst(strtolower($room->type)) }}</span>
                @if ($room->status === 'AVAILABLE')
                    <span class="badge rounded-pill badge-available">{{ __('Tersedia') }}</span>
                @else
                    <span class="badge rounded-pill text-bg-secondary">{{ __('Terisi') }}</span>
                @endif
            </p>
            <h3 class="room-card-title">{{ __('Kamar :number', ['number' => $room->room_number]) }}</h3>
            <p class="small text-secondary mb-2">{{ __('Lantai :floor · :people orang', ['floor' => $room->floor, 'people' => $room->capacity]) }}</p>
            <ul class="list-inline room-icons mb-3">
                @foreach ($icons as $facility)
                    <li class="list-inline-item"><i class="bi {{ \App\Models\Room::facilityIcon($facility) }}" aria-hidden="true"></i><span class="visually-hidden">{{ $facility }}</span></li>
                @endforeach
            </ul>
            <div class="d-flex justify-content-between align-items-center mt-auto">
                <p class="room-price mb-0">{{ \App\Support\Money::format($room->price) }} <span>/{{ __('bulan') }}</span></p>
                <a href="{{ route('rooms.show', $room->room_number) }}" class="btn btn-sm btn-outline-primary">
                    {{ __('Lihat Detail') }}<span class="visually-hidden"> {{ __('Kamar :number', ['number' => $room->room_number]) }}</span>
                </a>
            </div>
        </div>
    </article>
</div>
