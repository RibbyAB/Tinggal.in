<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Payment;
use App\Models\Rental;
use App\Services\DashboardService;
use App\Services\ReportService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService,
        private readonly ReportService $reportService,
    ) {}

    public function owner(): View
    {
        $overview = $this->dashboardService->getOwnerDashboard();
        $revenue = collect($this->reportService->getRevenueReport(6));

        return view('pages.owner.dashboard', [
            'overview' => $overview,
            'activeTenants' => Rental::where('status', 'ACTIVE')->count(),
            'revenue' => $revenue,
            'revenueMax' => max(1, $revenue->max('revenue')),
            'pendingPayments' => Payment::with(['bill.rental.tenant.user', 'bill.rental.room', 'proof:id,payment_id'])
                ->where('status', 'PENDING')->latest()->limit(8)->get(),
            'complaints' => Complaint::with('tenant.user', 'tenant.activeRental.room')
                ->whereIn('status', ['OPEN', 'IN_PROGRESS'])->latest()->limit(6)->get(),
        ]);
    }
}
