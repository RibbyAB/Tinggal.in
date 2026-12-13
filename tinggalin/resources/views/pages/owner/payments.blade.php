@extends('layouts.dashboard')

@section('title', __('Pembayaran'))

@php use App\Support\Badge; use App\Support\Money; use Carbon\Carbon; $isOwner = auth()->user()->role === 'OWNER'; @endphp

@section('content')

    <x-page-head :title="__('Pembayaran')" :subtitle="__('Verifikasi bukti transfer penghuni — persetujuan Approve / Reject khusus Owner.')">
        <x-filter-tabs :label="__('Filter status pembayaran')" :current="$status" :tabs="[
            '' => __('Semua').' ('.$counts->sum().')',
            'PENDING' => __('Menunggu').' ('.($counts['PENDING'] ?? 0).')',
            'APPROVED' => __('Disetujui').' ('.($counts['APPROVED'] ?? 0).')',
            'REJECTED' => __('Ditolak').' ('.($counts['REJECTED'] ?? 0).')',
        ]" />
    </x-page-head>

    <section class="card border-0 shadow-sm rounded-4" aria-label="{{ __('Daftar pembayaran') }}">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="ps-3">{{ __('Penghuni') }}</th><th scope="col">{{ __('Jumlah') }}</th>
                        <th scope="col">{{ __('Metode') }}</th><th scope="col">{{ __('Tanggal Upload') }}</th>
                        <th scope="col">{{ __('Bukti') }}</th><th scope="col">{{ __('Status') }}</th>
                        <th scope="col" class="text-end pe-3">{{ __('Aksi (Khusus Owner)') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        @php $bill = $payment->bill; $rental = $bill->rental; @endphp
                        <tr>
                            <td class="ps-3"><x-who :name="$rental->tenant->user->name" :sub="__('Kamar :number', ['number' => $rental->room->room_number]).' · '.Carbon::create($bill->bill_year, $bill->bill_month, 1)->translatedFormat('M Y')" /></td>
                            <td class="fw-semibold text-nowrap">{{ Money::format($payment->amount) }}</td>
                            <td><span class="badge text-bg-light border fw-normal">{{ Badge::method($payment->method) }}</span></td>
                            <td class="text-nowrap">{{ ($payment->paid_at ?? $payment->created_at)->translatedFormat('d M Y') }}</td>
                            <td>
                                @if ($payment->proof)
                                    <a href="{{ route('payments.proof', $payment) }}" target="_blank" rel="noopener" class="small text-nowrap"><i class="bi bi-image" aria-hidden="true"></i> {{ __('Lihat') }}</a>
                                @else — @endif
                            </td>
                            <td><x-badge :pair="Badge::payment($payment->status)" /></td>
                            <td class="text-end pe-3 text-nowrap">
                                @if ($payment->status === 'PENDING')
                                    @if ($isOwner)
                                        <form method="POST" action="{{ route('owner.payments.approve', $payment) }}" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Approve</button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $payment->id }}"><i class="bi bi-x-lg" aria-hidden="true"></i> Reject</button>
                                    @else
                                        <span class="small text-secondary">{{ __('Menunggu owner') }}</span>
                                    @endif
                                @elseif ($payment->verifiedBy)
                                    <span class="small text-secondary">{{ __('Diverifikasi :name', ['name' => $payment->verifiedBy->name]) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-4">{{ __('Belum ada pembayaran.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($payments->hasPages())<div class="p-3 pb-0">{{ $payments->links() }}</div>@endif
    </section>

    @if ($isOwner)
        @foreach ($payments->where('status', 'PENDING') as $payment)
            <div class="modal fade" id="rejectModal{{ $payment->id }}" tabindex="-1" aria-labelledby="rejectModalTitle{{ $payment->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <form class="modal-content rounded-4" method="POST" action="{{ route('owner.payments.reject', $payment) }}">
                        @csrf @method('PATCH')
                        <div class="modal-header border-0 pb-0">
                            <h2 class="modal-title h5 fw-bold" id="rejectModalTitle{{ $payment->id }}">{{ __('Tolak Pembayaran') }}</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Tutup') }}"></button>
                        </div>
                        <div class="modal-body">
                            <label for="note{{ $payment->id }}" class="form-label">{{ __('Alasan penolakan') }}</label>
                            <textarea id="note{{ $payment->id }}" name="note" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">{{ __('Batal') }}</button>
                            <button type="submit" class="btn btn-danger">{{ __('Tolak') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    @endif

@endsection
