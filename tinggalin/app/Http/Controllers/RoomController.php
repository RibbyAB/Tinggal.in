<?php

namespace App\Http\Controllers;

use App\Exceptions\AppException;
use App\Http\Requests\RoomRequest;
use App\Models\Room;
use App\Services\RoomService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function __construct(private readonly RoomService $roomService) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'status']) + ['limit' => 12];
        $rooms = $this->roomService->listRooms($filters);
        $rooms->load(['rentals' => fn ($q) => $q->where('status', 'ACTIVE')->with('tenant.user')]);

        $counts = Room::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $stats = [
            'total' => $counts->sum(),
            'available' => (int) ($counts['AVAILABLE'] ?? 0),
            'occupied' => (int) ($counts['OCCUPIED'] ?? 0),
            'maintenance' => (int) ($counts['MAINTENANCE'] ?? 0),
            'floors' => Room::distinct('floor')->count('floor'),
            'types' => Room::distinct('type')->count('type'),
            'maintenanceRooms' => Room::where('status', 'MAINTENANCE')->orderBy('room_number')->pluck('room_number'),
        ];

        return view('pages.owner.rooms', ['rooms' => $rooms, 'stats' => $stats]);
    }

    public function store(RoomRequest $request): RedirectResponse
    {
        try {
            $this->roomService->createRoom($request->validated(), $request->user());
        } catch (AppException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Kamar berhasil ditambahkan.'));
    }

    public function update(RoomRequest $request, Room $room): RedirectResponse
    {
        try {
            $this->roomService->updateRoom($room->id, $request->validated(), $request->user());
        } catch (AppException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Data kamar diperbarui.'));
    }

    public function updateStatus(Request $request, Room $room): RedirectResponse
    {
        $request->validate(['status' => ['required', 'in:AVAILABLE,MAINTENANCE']]);

        try {
            $this->roomService->updateRoomStatus($room->id, $request->input('status'), $request->user());
        } catch (AppException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Status kamar diperbarui.'));
    }
}
