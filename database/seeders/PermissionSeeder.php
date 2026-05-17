<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        // إعادة تعيين ذاكرة التخزين المؤقت
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // إنشاء الصلاحيات
        $permissions = [
            'view_users', 'create_users', 'edit_users', 'delete_users',
            'approve_users', 'reject_users',
            'view_stores', 'create_stores', 'edit_stores', 'delete_stores',
            'approve_stores',
            'view_products', 'create_products', 'edit_products', 'delete_products',
            'view_orders', 'manage_orders', 'assign_orders', 'calculate_delivery_fee',
            'view_invoices', 'manage_invoices', 'merge_invoices',
            'view_deliveries', 'assign_delivery',
            'view_reports',
            'manage_areas', 'manage_delivery_fee_rules',
            'manage_payment_methods',
            'manage_settings',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'web']);
        }

        // إنشاء الأدوار
        $adminRole = Role::create(['name' => 'مدير', 'guard_name' => 'web']);
        $supportManagerRole = Role::create(['name' => 'مشرف دعم', 'guard_name' => 'web']);
        $supportRole = Role::create(['name' => 'دعم', 'guard_name' => 'web']);

        // إعطاء جميع الصلاحيات للمدير
        $adminRole->givePermissionTo(Permission::all());

        // صلاحيات مشرف الدعم
        $supportManagerRole->givePermissionTo([
            'view_users', 'approve_users', 'reject_users',
            'view_stores', 'approve_stores',
            'view_products', 'create_products', 'edit_products',
            'view_orders', 'manage_orders', 'assign_orders', 'calculate_delivery_fee',
            'view_invoices', 'manage_invoices', 'merge_invoices',
            'view_deliveries', 'assign_delivery',
            'view_reports',
        ]);

        // صلاحيات فريق الدعم العادي
        $supportRole->givePermissionTo([
            'view_users',
            'view_stores',
            'view_products',
            'view_orders', 'manage_orders',
            'view_invoices',
            'view_deliveries',
        ]);

        // تعيين دور المدير للمستخدم الأول
        $admin = User::where('email', 'admin@system.com')->first();
        if ($admin) {
            $admin->assignRole('مدير');
        }

        // تعيين دور الدعم للمستخدم الثاني
        $support = User::where('email', 'support@system.com')->first();
        if ($support) {
            $support->assignRole('دعم');
        }
    }
}