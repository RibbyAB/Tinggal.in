<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/rooms/{room}', function ($room) {
    return view('pages.rooms.show', [
        'room' => $room,
    ]);
})->whereIn('room', ['204', '205', '206', '301', '302', '303'])->name('rooms.show');

Route::get('/login', function () {
    return view('pages.login');
})->name('login');

Route::post('/login', function () {
    return redirect()->route('owner.dashboard');
});

Route::get('/owner/dashboard', function () {
    return view('pages.owner.dashboard', [
        'role' => 'Owner',
        'userName' => 'Budi Santoso',
    ]);
})->name('owner.dashboard');

Route::get('/tenant/bills', function () {
    return view('pages.tenant.bills', [
        'role' => 'Tenant',
        'userName' => 'Tenant Demo',
    ]);
})->name('tenant.bills.index');

Route::post('/tenant/bills', function () {
    return redirect()->route('tenant.bills.index');
})->name('tenant.bills.store');

Route::get('/lang/{locale}', function ($locale) {
    if (! in_array($locale, ['id', 'en'])) {
        abort(404);
    }

    session(['locale' => $locale]);

    return back();
})->name('lang.switch');
