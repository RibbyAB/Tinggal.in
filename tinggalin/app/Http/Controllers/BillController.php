<?php

namespace App\Http\Controllers;

use App\Exceptions\AppException;
use App\Services\BillService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Bill;
use Carbon\Carbon;

class BillController extends Controller
{
    public function __construct(private readonly BillService $billService) {}

    public function index(Request $request): View
    {
        $period = $request->query('period');
        $date = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $period)
            ? Carbon::createFromFormat('Y-m-d', $period.'-01')
            : now()->startOfMonth();

        $base = Bill::where('bill_year', $date->year)->where('bill_month', $date->month);
        $sum = fn ($status) => (float) (clone $base)->where('status', $status)->sum('amount');
        $count = fn ($status) => (clone $base)->where('status', $status)->count();

        $stats = [
            'total' => (float) (clone $base)->sum('amount'),
            'count' => (clone $base)->count(),
            'paidSum' => $sum('PAID'), 'paidCount' => $count('PAID'),
            'pendingCount' => $count('PENDING_VERIFICATION'),
            'unpaidCount' => (clone $base)->whereIn('status', ['UNPAID', 'OVERDUE'])->count(),
        ];

        $status = $request->query('status');
        $query = Bill::with(['rental.tenant.user', 'rental.room', 'payments'])
            ->where('bill_year', $date->year)->where('bill_month', $date->month);
        if ($status === 'UNPAID') {
            $query->whereIn('status', ['UNPAID', 'OVERDUE']);
        } elseif (in_array($status, ['PENDING_VERIFICATION', 'PAID'], true)) {
            $query->where('status', $status);
        }

        return view('pages.owner.bills', [
            'bills' => $query->orderBy('id')->paginate(15)->withQueryString(),
            'stats' => $stats,
            'date' => $date,
            'status' => $status,
        ]);
    }

    /** Buat tagihan untuk periode terpilih (default bulan ini) bagi semua sewa aktif yang belum punya. */
    public function generateAll(Request $request): RedirectResponse
    {
        $data = $request->validate(['period' => ['nullable', 'date_format:Y-m']]);
        $date = isset($data['period']) ? Carbon::createFromFormat('Y-m-d', $data['period'].'-01')->startOfDay() : now()->startOfMonth();

        if ($date->gt(now()->addMonth()->endOfMonth())) {
            return back()->with('error', __('Tagihan hanya bisa dibuat sampai bulan depan.'));
        }

        $label = $date->translatedFormat('F Y');
        $rentals = $this->billService->getBillableRentals()
            ->filter(fn ($r) => $r->start_date->lte($date->copy()->endOfMonth()));

        if ($rentals->isEmpty()) {
            return back()->with('error', __('Tidak ada sewa aktif untuk ditagih pada periode :period.', ['period' => $label]));
        }

        $created = 0;
        foreach ($rentals as $rental) {
            try {
                $this->billService->generateBill([
                    'rental_id' => $rental->id,
                    'bill_month' => $date->month,
                    'bill_year' => $date->year,
                    'due_date' => $date->copy()->day(10),
                ], $request->user());
                $created++;
            } catch (AppException) {
                // Tagihan periode ini sudah ada: lewati.
            }
        }

        $redirect = redirect()->route('owner.bills.index', ['period' => $date->format('Y-m')]);

        if ($created === 0) {
            return $redirect->with('info', __('Semua :count sewa aktif sudah memiliki tagihan periode :period. Tidak ada yang perlu dibuat.', ['count' => $rentals->count(), 'period' => $label]));
        }

        return $redirect->with('success', __(':count tagihan periode :period berhasil dibuat.', ['count' => $created, 'period' => $label]));
    }
}
