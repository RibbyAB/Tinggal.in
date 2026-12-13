<?php

namespace App\Http\Controllers;

use App\Exceptions\AppException;
use App\Http\Requests\TenantRequest;
use App\Models\Rental;
use App\Models\Tenant;
use App\Services\TenantService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function __construct(private readonly TenantService $tenantService) {}

    public function index(Request $request): View
    {
        $tenants = $this->tenantService->listTenants($request->only('search') + ['limit' => 12]);

        $active = Rental::where('status', 'ACTIVE');
        $latest = Rental::with('tenant.user', 'room')->where('status', 'ACTIVE')->orderByDesc('start_date')->first();

        return view('pages.owner.tenants', [
            'tenants' => $tenants,
            'stats' => [
                'activeTenants' => (clone $active)->count(),
                'occupiedRooms' => (clone $active)->distinct('room_id')->count('room_id'),
                'latest' => $latest,
            ],
        ]);
    }

    public function show(Tenant $tenant): View
    {
        return view('pages.owner.tenant-show', ['tenant' => $this->tenantService->getTenantById($tenant->id)]);
    }

    public function store(TenantRequest $request): RedirectResponse
    {
        try {
            $this->tenantService->createTenant($request->validated(), $request->user());
        } catch (AppException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Penghuni berhasil ditambahkan.'));
    }

    public function update(TenantRequest $request, Tenant $tenant): RedirectResponse
    {
        try {
            $this->tenantService->updateTenant($tenant->id, $request->validated(), $request->user());
        } catch (AppException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Data penghuni diperbarui.'));
    }
}
