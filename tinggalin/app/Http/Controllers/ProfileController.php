<?php

namespace App\Http\Controllers;

use App\Exceptions\AppException;
use App\Http\Requests\TenantRequest;
use App\Models\Tenant;
use App\Services\TenantService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private readonly TenantService $tenantService) {}

    public function show(Request $request): View
    {
        $tenant = Tenant::with('user', 'activeRental.room')->findOrFail($request->attributes->get('tenant_id'));

        return view('pages.tenant.profile', ['tenant' => $tenant, 'rental' => $tenant->activeRental]);
    }

    public function update(TenantRequest $request): RedirectResponse
    {
        try {
            $this->tenantService->updateTenant($request->attributes->get('tenant_id'), $request->validated(), $request->user());
        } catch (AppException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Profil diperbarui.'));
    }

    public function password(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', __('Password berhasil diperbarui.'));
    }
}
