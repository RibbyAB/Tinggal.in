<?php

namespace App\Http\Controllers;

use App\Exceptions\AppException;
use App\Http\Requests\RentalRequest;
use App\Models\Rental;
use App\Models\Room;
use App\Models\Tenant;
use App\Services\RentalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RentalController extends Controller
{
    public function __construct(private readonly RentalService $rentalService) {}

    public function index(Request $request): View
    {
        $rentals = Rental::with('tenant.user', 'room')->where('status', 'ACTIVE')->orderByDesc('start_date')->get();

        $freeRooms = Room::where('status', 'AVAILABLE')->orderBy('room_number')->get();
        $freeTenants = Tenant::with('user')->whereDoesntHave('rentals', fn ($q) => $q->where('status', 'ACTIVE'))->get()
            ->sortBy(fn ($t) => $t->user->name)->values();

        $checkedOutThisMonth = Rental::where('status', 'COMPLETED')
            ->whereYear('end_date', now()->year)->whereMonth('end_date', now()->month)->count();

        return view('pages.owner.rentals', compact('rentals', 'freeRooms', 'freeTenants', 'checkedOutThisMonth'));
    }

    public function store(RentalRequest $request): RedirectResponse
    {
        try {
            $this->rentalService->createRental($request->validated(), $request->user());
        } catch (AppException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Penghuni berhasil check-in.'));
    }

    public function checkout(Request $request, Rental $rental): RedirectResponse
    {
        try {
            $this->rentalService->checkoutRental($rental->id, $request->user());
        } catch (AppException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Penghuni berhasil check-out.'));
    }
}
