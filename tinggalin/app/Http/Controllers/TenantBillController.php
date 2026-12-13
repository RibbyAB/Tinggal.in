<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\Tenant;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenantBillController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService) {}

    public function index(Request $request): View
    {
        $tenantId = $request->attributes->get('tenant_id');
        $tenant = Tenant::with('activeRental.room')->find($tenantId);
        $rental = $tenant?->activeRental;

        $bills = Bill::whereHas('rental', fn ($q) => $q->where('tenant_id', $tenantId))
            ->with('payments')
            ->orderByDesc('bill_year')->orderByDesc('bill_month')->get();

        $payments = Payment::whereHas('bill.rental', fn ($q) => $q->where('tenant_id', $tenantId))
            ->with(['bill', 'verifiedBy'])->latest('paid_at')->limit(10)->get();

        $payable = $this->paymentService->getPayableBills($tenantId);

        return view('pages.tenant.bills', [
            'rental' => $rental,
            'bills' => $bills,
            'payments' => $payments,
            'payable' => $payable,
            'currentBill' => $payable->first(),
            'owner' => User::where('role', 'OWNER')->first(),
        ]);
    }
}
