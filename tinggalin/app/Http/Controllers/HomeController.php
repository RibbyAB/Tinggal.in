<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $rooms = Room::browsable()->get();

        return view('pages.home', [
            'rooms' => $rooms,
            'minPrice' => $rooms->where('status', 'AVAILABLE')->min('price') ?? $rooms->min('price'),
            'typeCount' => $rooms->pluck('type')->unique()->count(),
        ]);
    }

    public function show(Room $room): View
    {
        abort_if($room->status === 'MAINTENANCE', 404);

        return view('pages.rooms.show', [
            'room' => $room,
            'others' => Room::browsable()->where('id', '!=', $room->id)->where('status', 'AVAILABLE')->limit(3)->get(),
        ]);
    }
}
