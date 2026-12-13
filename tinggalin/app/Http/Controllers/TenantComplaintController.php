<?php

namespace App\Http\Controllers;

use App\Exceptions\AppException;
use App\Http\Requests\ComplaintRequest;
use App\Models\Complaint;
use App\Models\Tenant;
use App\Services\ComplaintService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenantComplaintController extends Controller
{
    public function __construct(private readonly ComplaintService $complaintService) {}

    public function index(Request $request): View
    {
        $tenantId = $request->attributes->get('tenant_id');

        return view('pages.tenant.complaints', [
            'rental' => Tenant::with('activeRental.room')->find($tenantId)?->activeRental,
            'complaints' => Complaint::where('tenant_id', $tenantId)->latest()->get(),
        ]);
    }

    public function store(ComplaintRequest $request): RedirectResponse
    {
        try {
            $this->complaintService->createComplaint(
                $request->validated(), null, $request->attributes->get('tenant_id'), $request->user()->id
            );
        } catch (AppException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Komplain berhasil dikirim.'));
    }
}
