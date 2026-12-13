<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Room;
use App\Services\ReportService;
use App\Support\Badge;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reportService) {}

    private function months(Request $request): int
    {
        return in_array((int) $request->query('months'), [3, 6, 12], true) ? (int) $request->query('months') : 6;
    }

    private function since(int $months): Carbon
    {
        return now()->subMonthsNoOverflow($months - 1)->startOfMonth();
    }

    public function index(Request $request): View
    {
        $months = $this->months($request);
        $revenue = collect($this->reportService->getRevenueReport($months));

        $byType = [];
        $payments = Payment::with('bill.rental.room')->where('status', 'APPROVED')
            ->where('verified_at', '>=', $this->since($months))->get();
        foreach ($payments as $p) {
            $type = $p->bill->rental->room->type;
            $byType[$type] = ($byType[$type] ?? 0) + (float) $p->amount;
        }
        $typeRows = collect(['DELUXE', 'VIP', 'STANDARD'])->map(fn ($type) => [
            'type' => $type,
            'price' => Room::where('type', $type)->avg('price'),
            'revenue' => $byType[$type] ?? 0,
        ]);

        return view('pages.owner.reports', [
            'months' => $months,
            'revenue' => $revenue,
            'revenueMax' => max(1, $revenue->max('revenue')),
            'total' => $revenue->sum('revenue'),
            'thisMonth' => (float) ($revenue->last()['revenue'] ?? 0),
            'potential' => (float) Room::sum('price'),
            'roomCount' => Room::count(),
            'typeRows' => $typeRows,
            'typeMax' => max(1, $typeRows->max('revenue')),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $months = $this->months($request);
        $payments = Payment::with('bill.rental.tenant.user', 'bill.rental.room')->where('status', 'APPROVED')
            ->where('verified_at', '>=', $this->since($months))->orderBy('verified_at')->get();

        return response()->streamDownload(function () use ($payments) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Tanggal verifikasi', 'Penghuni', 'Kamar', 'Periode', 'Metode', 'Jumlah']);
            foreach ($payments as $p) {
                fputcsv($out, [
                    $p->verified_at->format('Y-m-d'),
                    $p->bill->rental->tenant->user->name,
                    $p->bill->rental->room->room_number,
                    sprintf('%04d-%02d', $p->bill->bill_year, $p->bill->bill_month),
                    Badge::method($p->method),
                    (int) $p->amount,
                ]);
            }
            fclose($out);
        }, 'laporan-pendapatan-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
