<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    
    
    public function boot(): void
    {
        if (! function_exists('rand_color')) {
            function rand_color()
            {
                $colors = [
                    '#6366f1', '#8b5cf6', '#d946ef', '#ec4899',
                    '#f43f5e', '#ef4444', '#f97316', '#f59e0b',
                    '#10b981', '#14b8a6', '#06b6d4', '#0ea5e9',
                    '#3b82f6', '#6366f1', '#8b5cf6', '#d946ef'
                ];
                return $colors[array_rand($colors)];
            }
        }
        Gate::before(function ($user, $ability) {
            if (! $user) return null;
            if (isset($user->role) && $user->role === 'مدير') {
                return true;
            }
            return null;
        });

        $perms = [
            'view_support_teams','view_users','create_users','view_stores','create_stores',
            'view_products','create_products','view_orders','view_invoices','manage_deliveries','view_reports','approve_users',
            'view_phone_verifications','manage_phone_verifications',
            'view_device_verifications','manage_device_verifications',
            'view_order_merchant_approvals','manage_order_merchant_approvals',
            'view_payment_methods','create_payment_methods','manage_payment_methods'
        ];

        foreach ($perms as $p) {
            Gate::define($p, function ($user) use ($p) {
                if (! $user) return false;
                if ($user->isAdmin()) return true;
                if ($user->isSupport()) {
                    return $user->hasSupportPermission($p);
                }
                return false;
            });
        }
    }
}
