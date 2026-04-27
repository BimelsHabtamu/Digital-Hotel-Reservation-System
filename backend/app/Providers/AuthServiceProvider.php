<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot(): void
    {
        // ── Coarse role gates ────────────────────────────────────────────────────
        Gate::define('admin', fn($user) => (bool) $user->is_admin);

        Gate::define('receptionist', fn($user) => (bool) $user->is_receptionist);

        Gate::define('admin-or-receptionist', fn($user)
            => $user->is_admin || $user->is_receptionist);

        // ── Fine-grained permission gates ────────────────────────────────────────

        // Room management
        Gate::define('rooms.create',  fn($user) => (bool) $user->is_admin);
        Gate::define('rooms.edit',    fn($user) => (bool) $user->is_admin);
        Gate::define('rooms.delete',  fn($user) => (bool) $user->is_admin);
        Gate::define('rooms.status',  fn($user) => $user->is_admin || $user->is_receptionist);

        // Booking management
        Gate::define('bookings.viewAll',    fn($user) => $user->is_admin || $user->is_receptionist);
        Gate::define('bookings.updateStatus', fn($user) => $user->is_admin || $user->is_receptionist);
        Gate::define('bookings.delete',     fn($user) => (bool) $user->is_admin);
        Gate::define('bookings.checkin',    fn($user) => $user->is_admin || $user->is_receptionist);

        // Payments
        Gate::define('payments.viewAll',  fn($user) => $user->is_admin || $user->is_receptionist);
        Gate::define('payments.confirm',  fn($user) => $user->is_admin || $user->is_receptionist);
        Gate::define('payments.refund',   fn($user) => (bool) $user->is_admin);

        // Reviews
        Gate::define('reviews.moderate', fn($user) => $user->is_admin || $user->is_receptionist);

        // Reports — admin only
        Gate::define('reports.view', fn($user) => (bool) $user->is_admin);

        // User management — admin only
        Gate::define('users.manage', fn($user) => (bool) $user->is_admin);
    }
}
