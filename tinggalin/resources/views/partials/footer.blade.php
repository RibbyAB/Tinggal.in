<footer id="kontak" class="site-footer pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-6">
                <a class="footer-brand d-inline-flex align-items-center gap-2 mb-3" href="{{ route('home') }}">
                    <span class="footer-logo">
                        <img src="{{ asset('images/logo/logo.png') }}" alt="">
                    </span>
                    Tinggal.in
                </a>
                <p class="footer-text mb-0">
                    {{ __('Kost nyaman dengan tagihan dan pembayaran yang bisa dipantau langsung dari dashboard.') }}
                </p>
            </div>

            <div class="col-sm-6 col-lg-3">
                <h2 class="footer-heading">{{ __('Alamat') }}</h2>
                <address class="footer-text mb-0">
                    Jl. Contoh Alamat No. 1<br>
                    Jakarta, Indonesia
                </address>
            </div>

            <div class="col-sm-6 col-lg-3">
                <h2 class="footer-heading">{{ __('Kontak') }}</h2>
                <address class="footer-text mb-0">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="bi bi-whatsapp me-2" aria-hidden="true"></i>
                            <a href="https://wa.me/6281200000000">0812-0000-0000</a>
                        </li>
                        <li>
                            <i class="bi bi-envelope me-2" aria-hidden="true"></i>
                            <a href="mailto:halo@tinggal.in">halo@tinggal.in</a>
                        </li>
                    </ul>
                </address>
            </div>

        </div>

        <hr class="footer-line my-4">

        <p class="footer-text small mb-0">© 2026 Tinggal.in</p>
    </div>
</footer>