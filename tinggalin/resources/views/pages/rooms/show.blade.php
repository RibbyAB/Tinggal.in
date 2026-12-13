@extends('layouts.public')

@section('title', __('Kamar :number', ['number' => $room->room_number]))

@section('content')
    <div class="container py-4">

        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Beranda') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('home') }}#kamar">{{ __('Kamar') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('Kamar :number', ['number' => $room->room_number]) }}</li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5">

            {{-- Gallery --}}
            <section class="col-lg-7" aria-label="{{ __('Foto kamar') }}">
                <img src="{{ asset($room->image) }}" class="gallery-main rounded-4 mb-3"
                     alt="{{ __('Foto Kamar :number', ['number' => $room->room_number]) }}">

                <ul class="row g-3 list-unstyled mb-0">
                    <li class="col-3">
                        <img src="{{ asset($room->image) }}" class="gallery-thumb active rounded-3" alt="{{ __('Foto :number', ['number' => 1]) }}">
                    </li>
                    <li class="col-3">
                        <img src="{{ asset('images/rooms/kamar-deluxe-2.png') }}" class="gallery-thumb rounded-3" alt="{{ __('Foto :number', ['number' => 2]) }}">
                    </li>
                    <li class="col-3">
                        <img src="{{ asset('images/rooms/kamar-standard-1.png') }}" class="gallery-thumb rounded-3" alt="{{ __('Foto :number', ['number' => 3]) }}">
                    </li>
                    <li class="col-3">
                        <img src="{{ asset('images/rooms/kamar-vip-1.png') }}" class="gallery-thumb rounded-3" alt="{{ __('Foto :number', ['number' => 4]) }}">
                    </li>
                </ul>
            </section>

            {{-- Room info --}}
            <section class="col-lg-5" aria-labelledby="room-title">
                <p class="mb-2">
                    <span class="badge rounded-pill text-bg-light border">{{ ucfirst(strtolower($room->type)) }}</span>
                    @if ($room->status === 'AVAILABLE')
                        <span class="badge rounded-pill badge-available">
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i> {{ __('Tersedia') }}
                        </span>
                    @else
                        <span class="badge rounded-pill text-bg-secondary">{{ __('Terisi') }}</span>
                    @endif
                </p>

                <h1 id="room-title" class="room-title mb-1">{{ __('Kamar :number', ['number' => $room->room_number]) }}</h1>
                <p class="text-secondary mb-3">
                    <i class="bi bi-building" aria-hidden="true"></i> {{ __('Lantai :floor', ['floor' => $room->floor]) }} ·
                    <i class="bi bi-people" aria-hidden="true"></i> {{ __('Kapasitas :people orang', ['people' => $room->capacity]) }}
                </p>

                <p class="room-detail-price mb-4">{{ \App\Support\Money::format($room->price) }} <span>/{{ __('bulan') }}</span></p>

                <h2 class="h6 fw-bold">{{ __('Fasilitas kamar') }}</h2>
                <ul class="list-group mb-4">
                    @foreach ($room->facility_list as $facility)
                        <li class="list-group-item"><i class="bi {{ \App\Models\Room::facilityIcon($facility) }} facility-icon" aria-hidden="true"></i>{{ $facility }}</li>
                    @endforeach
                </ul>

                <aside class="cta-card rounded-4 p-4" aria-labelledby="cta-title">
                    <h2 id="cta-title" class="h6 fw-bold mb-1">{{ __('Tertarik dengan kamar ini?') }}</h2>
                    <p class="small mb-3">{{ __('Hubungi pengelola untuk jadwal survei. Setelah sepakat, pengelola akan mendaftarkan sewamu.') }}</p>
                    <div class="d-grid gap-2">
                        <a href="https://wa.me/6281200000000" class="btn btn-primary">
                            <i class="bi bi-whatsapp me-1" aria-hidden="true"></i> {{ __('Hubungi Pengelola') }}
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-primary bg-white">
                            {{ __('Sudah jadi penghuni? Masuk') }}
                        </a>
                    </div>
                </aside>
            </section>

        </div>

        {{-- Tabs: description / rules / location --}}
        <section class="mt-5" aria-label="{{ __('Informasi kamar') }}">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-description" data-bs-toggle="tab" data-bs-target="#pane-description"
                            type="button" role="tab" aria-controls="pane-description" aria-selected="true">{{ __('Deskripsi') }}</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-rules" data-bs-toggle="tab" data-bs-target="#pane-rules"
                            type="button" role="tab" aria-controls="pane-rules" aria-selected="false">{{ __('Aturan Kost') }}</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-location" data-bs-toggle="tab" data-bs-target="#pane-location"
                            type="button" role="tab" aria-controls="pane-location" aria-selected="false">{{ __('Lokasi') }}</button>
                </li>
            </ul>

            <div class="tab-content tab-panel p-4">
                <div class="tab-pane fade show active" id="pane-description" role="tabpanel" aria-labelledby="tab-description" tabindex="0">
                    <p>{{ $room->description }}</p>
                    <p class="small text-secondary mb-0">
                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                        {{ __('Harga sewa dikunci saat check-in. Perubahan harga kamar di kemudian hari tidak memengaruhi tagihanmu.') }}
                    </p>
                </div>
                <div class="tab-pane fade" id="pane-rules" role="tabpanel" aria-labelledby="tab-rules" tabindex="0">
                    <ul class="mb-0">
                        <li>{{ __('Jam tamu sampai pukul 21.00.') }}</li>
                        <li>{{ __('Dilarang merokok di dalam kamar.') }}</li>
                        <li>{{ __('Sewa dibayar paling lambat tanggal 10 setiap bulan.') }}</li>
                        <li>{{ __('Jaga kebersihan area bersama.') }}</li>
                    </ul>
                </div>
                <div class="tab-pane fade" id="pane-location" role="tabpanel" aria-labelledby="tab-location" tabindex="0">
                    <address class="mb-0">
                        Jl. Contoh Alamat No. 1, Jakarta<br>
                        <span class="small text-secondary">{{ __('5 menit ke halte bus, 10 menit ke kampus terdekat.') }}</span>
                    </address>
                </div>
            </div>
        </section>

        {{-- Other rooms --}}
        <section class="mt-5" aria-labelledby="other-rooms-title">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 id="other-rooms-title" class="section-title mb-0">{{ __('Kamar lain yang tersedia') }}</h2>
                <a href="{{ route('home') }}#kamar">{{ __('Lihat semua') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                @foreach ($others as $other)
                    <div class="col">
                        <article class="card room-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                            <img src="{{ asset($other->image) }}" class="card-img-top" alt="{{ __('Foto Kamar :number', ['number' => $other->room_number]) }}">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="room-card-title mb-0">
                                        <a href="{{ route('rooms.show', $other->room_number) }}" class="stretched-link">{{ __('Kamar :number', ['number' => $other->room_number]) }}</a>
                                    </h3>
                                    <p class="small text-secondary mb-0">{{ ucfirst(strtolower($other->type)) }}</p>
                                </div>
                                <p class="room-price mb-0">{{ \App\Support\Money::format($other->price) }}</p>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </section>

    </div>
@endsection
