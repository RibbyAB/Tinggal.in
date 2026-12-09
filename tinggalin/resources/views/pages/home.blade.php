@extends('layouts.public')

@section('title', __('Beranda'))

@section('content')

    {{-- Hero --}}
    <section class="hero" aria-labelledby="hero-title">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">

                    <p class="hero-badge mb-3">
                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                        Jakarta
                    </p>

                    <h1 id="hero-title" class="hero-title mb-3">
                        {{ __('Kost nyaman,') }}<br>
                        {{ __('tagihan tanpa ribet.') }}
                    </h1>

                    <p class="hero-text mb-4">
                        {{ __('Pilih kamar, check-in, lalu bayar dan pantau tagihan bulanan langsung dari dashboard — tanpa catatan manual.') }}
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="#kamar" class="btn btn-light btn-lg fw-semibold">
                            {{ __('Lihat Kamar Tersedia') }}
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                            {{ __('Masuk') }}
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="stats" aria-labelledby="stats-title">
        <div class="container">
            <h2 id="stats-title" class="visually-hidden">{{ __('Ringkasan') }}</h2>

            <div class="card stats-card border-0 shadow-sm rounded-4">
                <ul class="row g-0 row-gap-3 list-unstyled text-center mb-0 py-4">

                    <li class="col-6 col-md-3 stats-item">
                        <strong class="stats-number">18</strong>
                        <span class="stats-label">{{ __('Kamar') }}</span>
                    </li>

                    <li class="col-6 col-md-3 stats-item">
                        <strong class="stats-number">3</strong>
                        <span class="stats-label">{{ __('Tipe kamar') }}</span>
                    </li>

                    <li class="col-6 col-md-3 stats-item">
                        <strong class="stats-number">Rp 1,2 jt</strong>
                        <span class="stats-label">{{ __('Mulai dari, per bulan') }}</span>
                    </li>

                    <li class="col-6 col-md-3 stats-item">
                        <i class="bi bi-shield-check stats-icon" aria-hidden="true"></i>
                        <span class="stats-label">{{ __('Pembayaran diverifikasi pemilik') }}</span>
                    </li>

                </ul>
            </div>
        </div>
    </section>

    {{-- Rooms --}}
    <section id="kamar" class="section" aria-labelledby="rooms-title">
        <div class="container">

            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <p class="section-eyebrow">{{ __('Pilihan kamar') }}</p>
                    <h2 id="rooms-title" class="section-title mb-0">{{ __('Kamar Tersedia') }}</h2>
                </div>

                <div class="nav nav-pills" role="group" aria-label="{{ __('Filter tipe kamar') }}">
                    <button type="button" class="nav-link active" data-filter="all" aria-pressed="true">{{ __('Semua') }}</button>
                    <button type="button" class="nav-link" data-filter="standard" aria-pressed="false">Standard</button>
                    <button type="button" class="nav-link" data-filter="deluxe" aria-pressed="false">Deluxe</button>
                    <button type="button" class="nav-link" data-filter="vip" aria-pressed="false">VIP</button>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

                {{-- Kamar 204 --}}
                <div class="col" data-type="deluxe">
                    <article class="card room-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="{{ asset('images/rooms/kamar-deluxe-1.png') }}" class="card-img-top" alt="{{ __('Foto Kamar :number', ['number' => 204]) }}">
                        <div class="card-body d-flex flex-column">
                            <p class="mb-2">
                                <span class="badge rounded-pill text-bg-light border">Deluxe</span>
                                <span class="badge rounded-pill badge-available">{{ __('Tersedia') }}</span>
                            </p>
                            <h3 class="room-card-title">{{ __('Kamar :number', ['number' => 204]) }}</h3>
                            <p class="small text-secondary mb-2">{{ __('Lantai :floor · :people orang', ['floor' => 2, 'people' => 2]) }}</p>
                            <ul class="list-inline room-icons mb-3">
                                <li class="list-inline-item"><i class="bi bi-snow" aria-hidden="true"></i><span class="visually-hidden">AC</span></li>
                                <li class="list-inline-item"><i class="bi bi-wifi" aria-hidden="true"></i><span class="visually-hidden">WiFi</span></li>
                                <li class="list-inline-item"><i class="bi bi-droplet" aria-hidden="true"></i><span class="visually-hidden">{{ __('Kamar mandi dalam') }}</span></li>
                            </ul>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <p class="room-price mb-0">Rp 1.800.000 <span>/{{ __('bulan') }}</span></p>
                                <a href="{{ route('rooms.show', 204) }}" class="btn btn-sm btn-outline-primary">
                                    {{ __('Lihat Detail') }}<span class="visually-hidden"> {{ __('Kamar :number', ['number' => 204]) }}</span>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>

                {{-- Kamar 205 --}}
                <div class="col" data-type="vip">
                    <article class="card room-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="{{ asset('images/rooms/kamar-vip-1.png') }}" class="card-img-top" alt="{{ __('Foto Kamar :number', ['number' => 205]) }}">
                        <div class="card-body d-flex flex-column">
                            <p class="mb-2">
                                <span class="badge rounded-pill text-bg-light border">VIP</span>
                                <span class="badge rounded-pill badge-available">{{ __('Tersedia') }}</span>
                            </p>
                            <h3 class="room-card-title">{{ __('Kamar :number', ['number' => 205]) }}</h3>
                            <p class="small text-secondary mb-2">{{ __('Lantai :floor · :people orang', ['floor' => 2, 'people' => 1]) }}</p>
                            <ul class="list-inline room-icons mb-3">
                                <li class="list-inline-item"><i class="bi bi-snow" aria-hidden="true"></i><span class="visually-hidden">AC</span></li>
                                <li class="list-inline-item"><i class="bi bi-wifi" aria-hidden="true"></i><span class="visually-hidden">WiFi</span></li>
                                <li class="list-inline-item"><i class="bi bi-droplet" aria-hidden="true"></i><span class="visually-hidden">{{ __('Kamar mandi dalam') }}</span></li>
                                <li class="list-inline-item"><i class="bi bi-tv" aria-hidden="true"></i><span class="visually-hidden">TV</span></li>
                            </ul>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <p class="room-price mb-0">Rp 2.500.000 <span>/{{ __('bulan') }}</span></p>
                                <a href="{{ route('rooms.show', 205) }}" class="btn btn-sm btn-outline-primary">
                                    {{ __('Lihat Detail') }}<span class="visually-hidden"> {{ __('Kamar :number', ['number' => 205]) }}</span>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>

                {{-- Kamar 206 --}}
                <div class="col" data-type="standard">
                    <article class="card room-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="{{ asset('images/rooms/kamar-standard-1.png') }}" class="card-img-top" alt="{{ __('Foto Kamar :number', ['number' => 206]) }}">
                        <div class="card-body d-flex flex-column">
                            <p class="mb-2">
                                <span class="badge rounded-pill text-bg-light border">Standard</span>
                                <span class="badge rounded-pill badge-available">{{ __('Tersedia') }}</span>
                            </p>
                            <h3 class="room-card-title">{{ __('Kamar :number', ['number' => 206]) }}</h3>
                            <p class="small text-secondary mb-2">{{ __('Lantai :floor · :people orang', ['floor' => 2, 'people' => 2]) }}</p>
                            <ul class="list-inline room-icons mb-3">
                                <li class="list-inline-item"><i class="bi bi-fan" aria-hidden="true"></i><span class="visually-hidden">{{ __('Kipas angin') }}</span></li>
                                <li class="list-inline-item"><i class="bi bi-wifi" aria-hidden="true"></i><span class="visually-hidden">WiFi</span></li>
                                <li class="list-inline-item"><i class="bi bi-archive" aria-hidden="true"></i><span class="visually-hidden">{{ __('Lemari pakaian') }}</span></li>
                            </ul>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <p class="room-price mb-0">Rp 1.200.000 <span>/{{ __('bulan') }}</span></p>
                                <a href="{{ route('rooms.show', 206) }}" class="btn btn-sm btn-outline-primary">
                                    {{ __('Lihat Detail') }}<span class="visually-hidden"> {{ __('Kamar :number', ['number' => 206]) }}</span>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>

                {{-- Kamar 301 --}}
                <div class="col" data-type="deluxe">
                    <article class="card room-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="{{ asset('images/rooms/kamar-deluxe-2.png') }}" class="card-img-top" alt="{{ __('Foto Kamar :number', ['number' => 301]) }}">
                        <div class="card-body d-flex flex-column">
                            <p class="mb-2">
                                <span class="badge rounded-pill text-bg-light border">Deluxe</span>
                                <span class="badge rounded-pill badge-available">{{ __('Tersedia') }}</span>
                            </p>
                            <h3 class="room-card-title">{{ __('Kamar :number', ['number' => 301]) }}</h3>
                            <p class="small text-secondary mb-2">{{ __('Lantai :floor · :people orang', ['floor' => 3, 'people' => 2]) }}</p>
                            <ul class="list-inline room-icons mb-3">
                                <li class="list-inline-item"><i class="bi bi-snow" aria-hidden="true"></i><span class="visually-hidden">AC</span></li>
                                <li class="list-inline-item"><i class="bi bi-wifi" aria-hidden="true"></i><span class="visually-hidden">WiFi</span></li>
                                <li class="list-inline-item"><i class="bi bi-droplet" aria-hidden="true"></i><span class="visually-hidden">{{ __('Kamar mandi dalam') }}</span></li>
                            </ul>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <p class="room-price mb-0">Rp 1.800.000 <span>/{{ __('bulan') }}</span></p>
                                <a href="{{ route('rooms.show', 301) }}" class="btn btn-sm btn-outline-primary">
                                    {{ __('Lihat Detail') }}<span class="visually-hidden"> {{ __('Kamar :number', ['number' => 301]) }}</span>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>

                {{-- Kamar 302 --}}
                <div class="col" data-type="vip">
                    <article class="card room-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="{{ asset('images/rooms/kamar-vip-2.png') }}" class="card-img-top" alt="{{ __('Foto Kamar :number', ['number' => 302]) }}">
                        <div class="card-body d-flex flex-column">
                            <p class="mb-2">
                                <span class="badge rounded-pill text-bg-light border">VIP</span>
                                <span class="badge rounded-pill badge-available">{{ __('Tersedia') }}</span>
                            </p>
                            <h3 class="room-card-title">{{ __('Kamar :number', ['number' => 302]) }}</h3>
                            <p class="small text-secondary mb-2">{{ __('Lantai :floor · :people orang', ['floor' => 3, 'people' => 1]) }}</p>
                            <ul class="list-inline room-icons mb-3">
                                <li class="list-inline-item"><i class="bi bi-snow" aria-hidden="true"></i><span class="visually-hidden">AC</span></li>
                                <li class="list-inline-item"><i class="bi bi-wifi" aria-hidden="true"></i><span class="visually-hidden">WiFi</span></li>
                                <li class="list-inline-item"><i class="bi bi-droplet" aria-hidden="true"></i><span class="visually-hidden">{{ __('Kamar mandi dalam') }}</span></li>
                                <li class="list-inline-item"><i class="bi bi-tv" aria-hidden="true"></i><span class="visually-hidden">TV</span></li>
                            </ul>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <p class="room-price mb-0">Rp 2.500.000 <span>/{{ __('bulan') }}</span></p>
                                <a href="{{ route('rooms.show', 302) }}" class="btn btn-sm btn-outline-primary">
                                    {{ __('Lihat Detail') }}<span class="visually-hidden"> {{ __('Kamar :number', ['number' => 302]) }}</span>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>

                {{-- Kamar 303 --}}
                <div class="col" data-type="standard">
                    <article class="card room-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <img src="{{ asset('images/rooms/kamar-standard-2.png') }}" class="card-img-top" alt="{{ __('Foto Kamar :number', ['number' => 303]) }}">
                        <div class="card-body d-flex flex-column">
                            <p class="mb-2">
                                <span class="badge rounded-pill text-bg-light border">Standard</span>
                                <span class="badge rounded-pill badge-available">{{ __('Tersedia') }}</span>
                            </p>
                            <h3 class="room-card-title">{{ __('Kamar :number', ['number' => 303]) }}</h3>
                            <p class="small text-secondary mb-2">{{ __('Lantai :floor · :people orang', ['floor' => 3, 'people' => 2]) }}</p>
                            <ul class="list-inline room-icons mb-3">
                                <li class="list-inline-item"><i class="bi bi-fan" aria-hidden="true"></i><span class="visually-hidden">{{ __('Kipas angin') }}</span></li>
                                <li class="list-inline-item"><i class="bi bi-wifi" aria-hidden="true"></i><span class="visually-hidden">WiFi</span></li>
                                <li class="list-inline-item"><i class="bi bi-archive" aria-hidden="true"></i><span class="visually-hidden">{{ __('Lemari pakaian') }}</span></li>
                            </ul>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <p class="room-price mb-0">Rp 1.200.000 <span>/{{ __('bulan') }}</span></p>
                                <a href="{{ route('rooms.show', 303) }}" class="btn btn-sm btn-outline-primary">
                                    {{ __('Lihat Detail') }}<span class="visually-hidden"> {{ __('Kamar :number', ['number' => 303]) }}</span>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>

            </div>
        </div>
    </section>

    {{-- Facilities --}}
    <section id="fasilitas" class="section section-surface" aria-labelledby="facilities-title">
        <div class="container text-center">
            <p class="section-eyebrow">{{ __('Fasilitas') }}</p>
            <h2 id="facilities-title" class="section-title mb-5">{{ __('Semua yang kamu butuhkan') }}</h2>

            <ul class="row g-4 list-unstyled mb-0">
                <li class="col-6 col-lg-3">
                    <span class="feature-icon mb-3"><i class="bi bi-wifi" aria-hidden="true"></i></span>
                    <h3 class="feature-title">{{ __('WiFi di setiap kamar') }}</h3>
                    <p class="small text-secondary mb-0">{{ __('Internet untuk kuliah dan kerja dari kamar.') }}</p>
                </li>
                <li class="col-6 col-lg-3">
                    <span class="feature-icon mb-3"><i class="bi bi-droplet" aria-hidden="true"></i></span>
                    <h3 class="feature-title">{{ __('Kamar mandi dalam') }}</h3>
                    <p class="small text-secondary mb-0">{{ __('Tersedia di kamar Deluxe dan VIP.') }}</p>
                </li>
                <li class="col-6 col-lg-3">
                    <span class="feature-icon mb-3"><i class="bi bi-camera-video" aria-hidden="true"></i></span>
                    <h3 class="feature-title">{{ __('CCTV 24 jam') }}</h3>
                    <p class="small text-secondary mb-0">{{ __('Area bersama dan parkir terpantau.') }}</p>
                </li>
                <li class="col-6 col-lg-3">
                    <span class="feature-icon mb-3"><i class="bi bi-p-circle" aria-hidden="true"></i></span>
                    <h3 class="feature-title">{{ __('Parkir motor') }}</h3>
                    <p class="small text-secondary mb-0">{{ __('Area parkir tertutup untuk penghuni.') }}</p>
                </li>
            </ul>
        </div>
    </section>

    {{-- How to pay --}}
    <section id="cara-bayar" class="section" aria-labelledby="steps-title">
        <div class="container">
            <div class="text-center">
                <p class="section-eyebrow">{{ __('Cara Bayar') }}</p>
                <h2 id="steps-title" class="section-title mb-5">{{ __('Bayar sewa dalam tiga langkah') }}</h2>
            </div>

            <ol class="row g-4 list-unstyled mb-0">
                <li class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                        <span class="badge rounded-pill bg-primary align-self-start mb-3">{{ __('Langkah :number', ['number' => 1]) }}</span>
                        <h3 class="feature-title">{{ __('Check-in kamar') }}</h3>
                        <p class="small text-secondary mb-0">{{ __('Pengelola mendaftarkan sewamu. Harga sewa dikunci sejak hari pertama.') }}</p>
                    </div>
                </li>
                <li class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                        <span class="badge rounded-pill bg-primary align-self-start mb-3">{{ __('Langkah :number', ['number' => 2]) }}</span>
                        <h3 class="feature-title">{{ __('Terima tagihan bulanan') }}</h3>
                        <p class="small text-secondary mb-0">{{ __('Tagihan muncul otomatis di dashboard lengkap dengan tanggal jatuh tempo.') }}</p>
                    </div>
                </li>
                <li class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                        <span class="badge rounded-pill bg-primary align-self-start mb-3">{{ __('Langkah :number', ['number' => 3]) }}</span>
                        <h3 class="feature-title">{{ __('Upload bukti transfer') }}</h3>
                        <p class="small text-secondary mb-0">{{ __('Pemilik memverifikasi pembayaranmu, status tagihan langsung berubah jadi lunas.') }}</p>
                    </div>
                </li>
            </ol>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        // Room type filter: show only the cards whose data-type matches the clicked button
        const filterButtons = document.querySelectorAll('[data-filter]');

        filterButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                const type = button.dataset.filter;

                filterButtons.forEach(function (other) {
                    other.classList.toggle('active', other === button);
                    other.setAttribute('aria-pressed', other === button);
                });

                document.querySelectorAll('[data-type]').forEach(function (card) {
                    card.classList.toggle('d-none', type !== 'all' && card.dataset.type !== type);
                });
            });
        });
    </script>
@endpush
