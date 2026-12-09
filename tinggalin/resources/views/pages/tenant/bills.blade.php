@extends('layouts.dashboard')

@section('title', __('Tagihan & Pembayaran'))

@section('content')

    {{-- Page header --}}
    <div class="mb-4">
        <h1 class="dashboard-title">{{ __('Tagihan & Pembayaran') }}</h1>
        <p class="text-secondary mb-0">{{ __('Kamar :number', ['number' => 101]) }} · Deluxe · {{ __('sewa sejak Agustus 2026') }}</p>
    </div>

    {{-- Current bill + bank account --}}
    <section class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4" aria-labelledby="current-bill-title">
        <div class="row g-0">

            <div class="col-lg-7 bill-hero p-4 p-md-5">
                <p class="mb-3">
                    <span class="badge rounded-pill bg-white text-danger">
                        <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> {{ __('Jatuh tempo 2 hari lagi') }}
                    </span>
                </p>
                <h2 id="current-bill-title" class="bill-period mb-1">{{ __('Tagihan Oktober 2026') }}</h2>
                <p class="bill-amount mb-2">Rp 1.800.000</p>
                <p class="bill-note mb-4">
                    {{ __('Bayar sebelum') }} <strong>10 {{ __('Oktober') }} 2026</strong> {{ __('agar status tidak menjadi terlambat.') }}
                </p>
                <button type="button" class="btn btn-light btn-lg fw-semibold" data-bs-toggle="modal" data-bs-target="#uploadModal">
                    <i class="bi bi-upload me-1" aria-hidden="true"></i> {{ __('Bayar Sekarang') }}
                </button>
            </div>

            <div class="col-lg-5 p-4 p-md-5">
                <h3 class="h6 fw-bold mb-3">{{ __('Transfer ke rekening pemilik') }}</h3>
                <dl class="bank-info mb-0">
                    <dt>Bank</dt>
                    <dd>BCA</dd>

                    <dt>{{ __('Nomor rekening') }}</dt>
                    <dd class="d-flex align-items-center gap-2">
                        <span id="account-number">0000 0000 00</span>
                        <button type="button" class="btn btn-sm btn-light border py-0" id="copyAccount"
                                aria-label="{{ __('Salin nomor rekening') }}">
                            <i class="bi bi-copy" aria-hidden="true"></i>
                        </button>
                    </dd>

                    <dt>{{ __('Atas nama') }}</dt>
                    <dd class="mb-0">Budi Santoso</dd>
                </dl>
            </div>

        </div>
    </section>

    <div class="row g-3">

        {{-- Bill history --}}
        <section class="col-xl-7" aria-labelledby="bill-history-title">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <h2 id="bill-history-title" class="h6 fw-bold mb-3">{{ __('Riwayat Tagihan') }}</h2>

                <div class="table-responsive">
                    <table class="table align-middle mb-0" aria-labelledby="bill-history-title">
                        <thead>
                            <tr>
                                <th scope="col">{{ __('Periode') }}</th>
                                <th scope="col">{{ __('Jumlah') }}</th>
                                <th scope="col">{{ __('Jatuh Tempo') }}</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">{{ __('Oktober') }} 2026</th>
                                <td class="text-nowrap">Rp 1.800.000</td>
                                <td class="text-nowrap">10 {{ __('Okt') }}</td>
                                <td><span class="badge rounded-pill bg-danger-subtle text-danger-emphasis">{{ __('Belum Dibayar') }}</span></td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-primary text-nowrap" data-bs-toggle="modal" data-bs-target="#uploadModal">
                                        <i class="bi bi-upload" aria-hidden="true"></i> {{ __('Bayar') }}
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">September 2026</th>
                                <td class="text-nowrap">Rp 1.800.000</td>
                                <td class="text-nowrap">10 Sep</td>
                                <td><span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">{{ __('Menunggu') }}</span></td>
                                <td class="text-end"><button type="button" class="btn btn-sm btn-light border">{{ __('Detail') }}</button></td>
                            </tr>
                            <tr>
                                <th scope="row">{{ __('Agustus') }} 2026</th>
                                <td class="text-nowrap">Rp 1.800.000</td>
                                <td class="text-nowrap">10 {{ __('Agu') }}</td>
                                <td><span class="badge rounded-pill badge-available">{{ __('Lunas') }}</span></td>
                                <td class="text-end"><button type="button" class="btn btn-sm btn-light border">{{ __('Detail') }}</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- Payment history --}}
        <section class="col-xl-5" aria-labelledby="payment-history-title">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <h2 id="payment-history-title" class="h6 fw-bold mb-2">{{ __('Riwayat Pembayaran') }}</h2>

                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0 d-flex gap-3">
                        <span class="stat-icon stat-icon-warning"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <span class="fw-semibold">September 2026</span>
                                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">{{ __('Menunggu') }}</span>
                            </div>
                            <p class="small text-secondary mb-0">Rp 1.800.000 · 9 Sep 2026 · E-Wallet</p>
                            <p class="small text-secondary mb-0">
                                {{ __('Sedang dicek pemilik kost') }} · <a href="#">{{ __('Lihat bukti') }}</a>
                            </p>
                        </div>
                    </li>
                    <li class="list-group-item px-0 d-flex gap-3">
                        <span class="stat-icon"><i class="bi bi-check-circle-fill" aria-hidden="true"></i></span>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <span class="fw-semibold">{{ __('Agustus') }} 2026</span>
                                <span class="badge rounded-pill badge-available">{{ __('Disetujui') }}</span>
                            </div>
                            <p class="small text-secondary mb-0">Rp 1.800.000 · 8 {{ __('Agu') }} 2026 · Transfer Bank</p>
                            <p class="small text-secondary mb-0">
                                {{ __('Diverifikasi Budi Santoso, 10 Agu 2026') }} · <a href="#">{{ __('Lihat bukti') }}</a>
                            </p>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

    </div>

    {{-- Upload proof modal --}}
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content rounded-4" action="{{ route('tenant.bills.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header border-0 pb-0">
                    <h2 class="modal-title h5 fw-bold" id="uploadModalTitle">{{ __('Upload Bukti Pembayaran') }}</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Tutup') }}"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="bill" class="form-label">{{ __('Tagihan') }}</label>
                        <select id="bill" name="bill" class="form-select">
                            <option selected>{{ __('Oktober') }} 2026 — Rp 1.800.000</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">{{ __('Jumlah dibayar') }}</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" id="amount" name="amount" class="form-control" value="1.800.000"
                                   aria-describedby="amountHelp" readonly>
                        </div>
                        <div id="amountHelp" class="form-text">{{ __('Terisi otomatis sesuai tagihan yang dipilih.') }}</div>
                    </div>

                    <fieldset class="mb-3">
                        <legend class="form-label fs-6">{{ __('Metode') }}</legend>
                        <div class="d-flex gap-2">
                            <input type="radio" class="btn-check" name="method" id="methodBank" value="transfer" checked>
                            <label class="btn btn-outline-primary flex-fill" for="methodBank">
                                <i class="bi bi-bank" aria-hidden="true"></i> Transfer Bank
                            </label>

                            <input type="radio" class="btn-check" name="method" id="methodWallet" value="ewallet">
                            <label class="btn btn-outline-primary flex-fill" for="methodWallet">
                                <i class="bi bi-phone" aria-hidden="true"></i> E-Wallet
                            </label>

                            <input type="radio" class="btn-check" name="method" id="methodCash" value="cash">
                            <label class="btn btn-outline-primary flex-fill" for="methodCash">
                                <i class="bi bi-cash" aria-hidden="true"></i> {{ __('Tunai') }}
                            </label>
                        </div>
                    </fieldset>

                    <div>
                        <label for="proof" class="form-label">{{ __('Bukti transfer') }}</label>
                        <input type="file" id="proof" name="proof" class="form-control"
                               accept="image/jpeg,image/png,image/webp" aria-describedby="proofHelp" required>
                        <div id="proofHelp" class="form-text">{{ __('JPG, PNG, atau WEBP. Maksimal 5 MB.') }}</div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">{{ __('Batal') }}</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-1" aria-hidden="true"></i> {{ __('Kirim untuk Verifikasi') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Copy the account number to the clipboard
        document.getElementById('copyAccount').addEventListener('click', function () {
            const number = document.getElementById('account-number').textContent;
            const icon = this.querySelector('i');

            navigator.clipboard.writeText(number).then(function () {
                icon.className = 'bi bi-check-lg';
                setTimeout(function () { icon.className = 'bi bi-copy'; }, 1500);
            });
        });
    </script>
@endpush
