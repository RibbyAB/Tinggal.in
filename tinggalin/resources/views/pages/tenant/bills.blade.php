@extends('layouts.dashboard')

@section('title', __('Tagihan & Pembayaran'))

@php
    use App\Support\Money;
    use Carbon\Carbon;

    $monthName = fn ($bill) => Carbon::create($bill->bill_year, $bill->bill_month, 1)->translatedFormat('F Y');
    $methodLabel = ['BANK_TRANSFER' => 'Transfer Bank', 'E_WALLET' => 'E-Wallet', 'CASH' => __('Tunai')];
    $billBadge = [
        'UNPAID' => ['bg-danger-subtle text-danger-emphasis', __('Belum Dibayar')],
        'OVERDUE' => ['bg-danger-subtle text-danger-emphasis', __('Terlambat')],
        'PENDING_VERIFICATION' => ['bg-warning-subtle text-warning-emphasis', __('Menunggu')],
        'PAID' => ['badge-available', __('Lunas')],
    ];
    $payBadge = [
        'PENDING' => ['bg-warning-subtle text-warning-emphasis', __('Menunggu'), 'bi-hourglass-split', 'stat-icon-warning'],
        'APPROVED' => ['badge-available', __('Disetujui'), 'bi-check-circle-fill', ''],
        'REJECTED' => ['bg-danger-subtle text-danger-emphasis', __('Ditolak'), 'bi-x-circle-fill', 'stat-icon-warning'],
    ];
    $bank = config('app.bank');
@endphp

@section('content')

    {{-- Page header --}}
    <div class="mb-4">
        <h1 class="dashboard-title">{{ __('Tagihan & Pembayaran') }}</h1>
        <p class="text-secondary mb-0">
            @if ($rental)
                {{ __('Kamar :number', ['number' => $rental->room->room_number]) }} · {{ ucfirst(strtolower($rental->room->type)) }} · {{ __('sewa sejak :date', ['date' => $rental->start_date->translatedFormat('F Y')]) }}
            @else
                {{ __('Kamu belum memiliki sewa aktif. Hubungi pengelola kost.') }}
            @endif
        </p>
    </div>

    {{-- Current bill + bank account --}}
    <section class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4" aria-labelledby="current-bill-title">
        <div class="row g-0">
            <div class="col-lg-7 bill-hero p-4 p-md-5">
                @if ($currentBill)
                    @php $days = (int) now()->startOfDay()->diffInDays($currentBill->due_date->copy()->startOfDay(), false); @endphp
                    <p class="mb-3">
                        <span class="badge rounded-pill bg-white text-danger">
                            <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                            @if ($days > 0)
                                {{ __('Jatuh tempo :days hari lagi', ['days' => $days]) }}
                            @elseif ($days === 0)
                                {{ __('Jatuh tempo hari ini') }}
                            @else
                                {{ __('Terlambat :days hari', ['days' => abs($days)]) }}
                            @endif
                        </span>
                    </p>
                    <h2 id="current-bill-title" class="bill-period mb-1">{{ __('Tagihan :period', ['period' => $monthName($currentBill)]) }}</h2>
                    <p class="bill-amount mb-2">{{ Money::format($currentBill->amount) }}</p>
                    <p class="bill-note mb-4">
                        {{ __('Bayar sebelum') }} <strong>{{ $currentBill->due_date->translatedFormat('j F Y') }}</strong> {{ __('agar status tidak menjadi terlambat.') }}
                    </p>
                    <button type="button" class="btn btn-light btn-lg fw-semibold" data-bs-toggle="modal" data-bs-target="#uploadModal">
                        <i class="bi bi-upload me-1" aria-hidden="true"></i> {{ __('Bayar Sekarang') }}
                    </button>
                @else
                    <h2 id="current-bill-title" class="bill-period mb-1">{{ __('Tidak ada tagihan yang harus dibayar') }}</h2>
                    <p class="bill-note mb-0">{{ __('Semua tagihanmu sudah lunas atau sedang diverifikasi pemilik.') }}</p>
                @endif
            </div>
            <div class="col-lg-5 p-4 p-md-5">
                <h3 class="h6 fw-bold mb-3">{{ __('Transfer ke rekening pemilik') }}</h3>
                <dl class="bank-info mb-0">
                    <dt>Bank</dt>
                    <dd>{{ $bank['name'] }}</dd>
                    <dt>{{ __('Nomor rekening') }}</dt>
                    <dd class="d-flex align-items-center gap-2">
                        <span id="account-number">{{ $bank['account'] }}</span>
                        <button type="button" class="btn btn-sm btn-light border py-0" id="copyAccount"
                                aria-label="{{ __('Salin nomor rekening') }}">
                            <i class="bi bi-copy" aria-hidden="true"></i>
                        </button>
                    </dd>
                    <dt>{{ __('Atas nama') }}</dt>
                    <dd class="mb-0">{{ $bank['holder'] ?? $owner?->name }}</dd>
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
                            @forelse ($bills as $bill)
                                <tr>
                                    <th scope="row">{{ $monthName($bill) }}</th>
                                    <td class="text-nowrap">{{ Money::format($bill->amount) }}</td>
                                    <td class="text-nowrap">{{ $bill->due_date->translatedFormat('j M') }}</td>
                                    <td><span class="badge rounded-pill {{ $billBadge[$bill->status][0] }}">{{ $billBadge[$bill->status][1] }}</span></td>
                                    <td class="text-end">
                                        @if (in_array($bill->status, ['UNPAID', 'OVERDUE']))
                                            <button type="button" class="btn btn-sm btn-primary text-nowrap" data-bs-toggle="modal"
                                                    data-bs-target="#uploadModal" data-bill="{{ $bill->id }}">
                                                <i class="bi bi-upload" aria-hidden="true"></i> {{ __('Bayar') }}
                                            </button>
                                        @else
                                            @php $lastPayment = $bill->payments->sortByDesc('paid_at')->first(); @endphp
                                            @if ($lastPayment)
                                                <a href="{{ route('payments.proof', $lastPayment) }}" target="_blank" rel="noopener" class="btn btn-sm btn-light border">{{ __('Detail') }}</a>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-secondary py-4">{{ __('Belum ada tagihan.') }}</td></tr>
                            @endforelse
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
                    @forelse ($payments as $payment)
                        @php [$cls, $label, $icon, $iconCls] = $payBadge[$payment->status]; @endphp
                        <li class="list-group-item px-0 d-flex gap-3">
                            <span class="stat-icon {{ $iconCls }}"><i class="bi {{ $icon }}" aria-hidden="true"></i></span>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <span class="fw-semibold">{{ $monthName($payment->bill) }}</span>
                                    <span class="badge rounded-pill {{ $cls }}">{{ $label }}</span>
                                </div>
                                <p class="small text-secondary mb-0">
                                    {{ Money::format($payment->amount) }} · {{ $payment->paid_at->translatedFormat('j M Y') }} · {{ $methodLabel[$payment->method] ?? $payment->method }}
                                </p>
                                <p class="small text-secondary mb-0">
                                    @if ($payment->status === 'PENDING')
                                        {{ __('Sedang dicek pemilik kost') }}
                                    @elseif ($payment->status === 'APPROVED')
                                        {{ __('Diverifikasi :name, :date', ['name' => $payment->verifiedBy?->name, 'date' => $payment->verified_at?->translatedFormat('j M Y')]) }}
                                    @else
                                        {{ $payment->rejection_note }}
                                    @endif
                                    · <a href="{{ route('payments.proof', $payment) }}" target="_blank" rel="noopener">{{ __('Lihat bukti') }}</a>
                                </p>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-secondary">{{ __('Belum ada pembayaran.') }}</li>
                    @endforelse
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
                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="bill" class="form-label">{{ __('Tagihan') }}</label>
                        <select id="bill" name="bill_id" class="form-select" required>
                            @foreach ($payable as $b)
                                <option value="{{ $b->id }}" data-amount="{{ (int) $b->amount }}" @selected(old('bill_id') == $b->id)>
                                    {{ $monthName($b) }} — {{ Money::format($b->amount) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="amount-display" class="form-label">{{ __('Jumlah dibayar') }}</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" id="amount-display" class="form-control" value="{{ $payable->first() ? number_format($payable->first()->amount, 0, ',', '.') : '' }}"
                                   aria-describedby="amountHelp" readonly>
                            <input type="hidden" id="amount" name="amount" value="{{ (int) ($payable->first()->amount ?? 0) }}">
                        </div>
                        <div id="amountHelp" class="form-text">{{ __('Terisi otomatis sesuai tagihan yang dipilih.') }}</div>
                    </div>

                    <fieldset class="mb-3">
                        <legend class="form-label fs-6">{{ __('Metode') }}</legend>
                        <div class="d-flex gap-2">
                            <input type="radio" class="btn-check" name="method" id="methodBank" value="BANK_TRANSFER" checked>
                            <label class="btn btn-outline-primary flex-fill" for="methodBank">
                                <i class="bi bi-bank" aria-hidden="true"></i> Transfer Bank
                            </label>
                            <input type="radio" class="btn-check" name="method" id="methodWallet" value="E_WALLET">
                            <label class="btn btn-outline-primary flex-fill" for="methodWallet">
                                <i class="bi bi-phone" aria-hidden="true"></i> E-Wallet
                            </label>
                            <input type="radio" class="btn-check" name="method" id="methodCash" value="CASH">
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
                    <button type="submit" class="btn btn-primary" @disabled($payable->isEmpty())>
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

        // Keep the amount in sync with the selected bill; preselect from the row's "Bayar" button.
        const billSelect = document.getElementById('bill');
        function syncAmount() {
            const opt = billSelect.options[billSelect.selectedIndex];
            if (!opt) return;
            const amount = opt.dataset.amount || 0;
            document.getElementById('amount').value = amount;
            document.getElementById('amount-display').value = Number(amount).toLocaleString('id-ID');
        }
        billSelect.addEventListener('change', syncAmount);
        document.getElementById('uploadModal').addEventListener('show.bs.modal', function (e) {
            const id = e.relatedTarget && e.relatedTarget.dataset.bill;
            if (id) { billSelect.value = id; syncAmount(); }
        });

        @if ($errors->any())
            bootstrap.Modal.getOrCreateInstance(document.getElementById('uploadModal')).show();
        @endif
    </script>
@endpush
