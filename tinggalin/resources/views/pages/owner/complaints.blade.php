@extends('layouts.dashboard')

@section('title', __('Komplain'))

@php use App\Support\Badge; @endphp

@section('content')

    <x-page-head :title="__('Komplain')" :subtitle="__('Pantau dan perbarui progres penanganan keluhan fasilitas penghuni.')">
        <x-filter-tabs :label="__('Filter status komplain')" :current="$status" :tabs="[
            '' => __('Semua').' ('.$counts->sum().')',
            'OPEN' => 'Open ('.($counts['OPEN'] ?? 0).')',
            'IN_PROGRESS' => 'In Progress ('.($counts['IN_PROGRESS'] ?? 0).')',
            'RESOLVED' => 'Resolved ('.($counts['RESOLVED'] ?? 0).')',
        ]" />
    </x-page-head>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><x-stat variant="danger" :label="__('Komplain Open')" :value="$counts['OPEN'] ?? 0" icon="bi-chat-left-dots" :sub="__('Menunggu penugasan teknisi')" /></div>
        <div class="col-md-4"><x-stat variant="warning" :label="__('Sedang Dikerjakan')" :value="$counts['IN_PROGRESS'] ?? 0" icon="bi-clock"
            :sub="$inProgress ? ($inProgress->tenant->activeRental ? __('Kamar :number', ['number' => $inProgress->tenant->activeRental->room->room_number]).' · ' : '').$inProgress->title : __('Tidak ada yang sedang dikerjakan')" /></div>
        <div class="col-md-4"><x-stat variant="primary" :label="__('Selesai Bulan Ini')" :value="$resolvedCount" icon="bi-check-lg"
            :sub="$avgDays !== null ? __('Rata-rata penyelesaian :days hari', ['days' => $avgDays]) : __('Belum ada yang selesai')" /></div>
    </div>

    <section class="card border-0 shadow-sm rounded-4" aria-label="{{ __('Daftar komplain') }}">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="ps-3">{{ __('Keluhan') }}</th><th scope="col">{{ __('Kamar & Penghuni') }}</th>
                        <th scope="col">{{ __('Prioritas') }}</th><th scope="col">{{ __('Tanggal') }}</th>
                        <th scope="col">{{ __('Status') }}</th><th scope="col" class="pe-3">{{ __('Ubah Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($complaints as $c)
                        <tr>
                            <td class="ps-3" style="min-width: 240px;">
                                <div class="fw-semibold">{{ $c->title }}</div>
                                <div class="small text-secondary">{{ \Illuminate\Support\Str::limit($c->description, 90) }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">@if ($c->tenant->activeRental){{ __('Kamar :number', ['number' => $c->tenant->activeRental->room->room_number]) }}@else —@endif</div>
                                <div class="small text-secondary">{{ $c->tenant->user->name }}</div>
                            </td>
                            <td><x-badge :pair="Badge::priority($c->priority)" /></td>
                            <td class="text-nowrap">{{ $c->created_at->translatedFormat('d M Y') }}</td>
                            <td><x-badge :pair="Badge::complaint($c->status)" /></td>
                            <td class="pe-3">
                                @php $next = \App\Models\Complaint::nextStatuses($c->status); @endphp
                                @if ($next)
                                    <form method="POST" action="{{ route('owner.complaints.status', $c) }}" class="d-flex gap-1">
                                        @csrf @method('PATCH')
                                        <label for="cs{{ $c->id }}" class="visually-hidden">{{ __('Status') }}</label>
                                        <select id="cs{{ $c->id }}" name="status" class="form-select form-select-sm" style="min-width: 8.5rem;">
                                            @foreach ($next as $k)
                                                <option value="{{ $k }}">{{ \App\Support\Badge::complaint($k)[1] }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-outline-primary">{{ __('Simpan') }}</button>
                                    </form>
                                @else
                                    <span class="small text-secondary"><i class="bi bi-lock" aria-hidden="true"></i> {{ __('Selesai, tidak dapat diubah') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">{{ __('Tidak ada komplain.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($complaints->hasPages())<div class="p-3 pb-0">{{ $complaints->links() }}</div>@endif
    </section>

@endsection
