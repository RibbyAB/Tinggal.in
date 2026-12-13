<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production') && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceHttps();
        }

        Paginator::useBootstrapFive();

        // Layout dashboard butuh $role & $userName dari user yang sedang login.
        View::composer(['layouts.dashboard', 'partials.sidebar', 'partials.topbar', 'pages.*'], function ($view) {
            $user = auth()->user();
            $view->with([
                'role' => $user ? ucfirst(strtolower($user->role)) : '',
                'userName' => $user?->name ?? '',
            ]);
        });

        // Angka di lonceng notifikasi: yang perlu ditindak oleh pengguna itu.
        View::composer('partials.topbar', function ($view) {
            $user = auth()->user();
            $count = 0;
            $url = '#';
            if ($user && $user->role === 'TENANT' && $user->tenant) {
                $count = \App\Models\Bill::whereIn('status', ['UNPAID', 'OVERDUE'])
                    ->whereHas('rental', fn ($q) => $q->where('tenant_id', $user->tenant->id)->where('status', 'ACTIVE'))->count();
                $url = route('tenant.bills.index');
            } elseif ($user) {
                $count = \App\Models\Payment::where('status', 'PENDING')->count()
                    + \App\Models\Complaint::where('status', 'OPEN')->count();
                $url = $user->role === 'OWNER' || $user->role === 'ADMIN' ? route('owner.payments.index') : '#';
            }
            $view->with(['notifCount' => $count, 'notifUrl' => $url]);
        });
    }
}
