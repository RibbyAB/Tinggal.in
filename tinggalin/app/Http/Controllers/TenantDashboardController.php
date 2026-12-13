<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Complaint;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenantDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $tenantId = $request->attributes->get('tenant_id');
        $rental = Tenant::with('activeRental.room')->find($tenantId)?->activeRental;

        $bills = $rental
            ? Bill::with('payments')->where('rental_id', $rental->id)->orderByDesc('bill_year')->orderByDesc('bill_month')->limit(3)->get()
            : collect();

        $activeComplaints = Complaint::where('tenant_id', $tenantId)->whereIn('status', ['OPEN', 'IN_PROGRESS'])->latest()->get();

        return view('pages.tenant.dashboard', [
            'rental' => $rental,
            'bills' => $bills,
            'currentBill' => $bills->first(fn ($b) => $b->status !== 'PAID') ?? $bills->first(),
            'complaints' => $activeComplaints,
            'manager' => User::where('role', 'OWNER')->first(),
        ]);
    }
}
