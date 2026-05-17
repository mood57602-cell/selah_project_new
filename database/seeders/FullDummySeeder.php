<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Area;
use App\Models\User;
use App\Models\Store;
use App\Models\Product;
use App\Models\Order;
use App\Models\SupportTeam;
use App\Models\PaymentMethod;
use App\Models\RequiredDocument;
use App\Models\SystemSetting;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Schema;

class FullDummySeeder extends Seeder
{
    public function run()
    {
        // // Create areas
        // $areas = collect([
        //     ['name' => 'المنطقة المركزية', 'center_latitude' => 15.355, 'center_longitude' => 44.208, 'polygon_coordinates' => []],
        //     ['name' => 'منطقة الشرق', 'center_latitude' => 15.450, 'center_longitude' => 44.300, 'polygon_coordinates' => []],
        //     ['name' => 'منطقة الغرب', 'center_latitude' => 15.250, 'center_longitude' => 44.100, 'polygon_coordinates' => []],
        // ])->map(function($a){ return Area::create($a); });

        // // Create sample users (customers)
        // for ($i = 1; $i <= 5; $i++) {
        //     // generate unique phone
        //     do {
        //         $phone = '9677' . random_int(1000000, 9999999);
        //     } while (User::where('phone', $phone)->exists());

        //     // generate unique email
        //     $email = 'customer' . $i . '@example.com';
        //     if (User::where('email', $email)->exists()) {
        //         $email = 'customer' . $i . '.' . time() . '@example.com';
        //     }

        //     // unique id_number
        //     do {
        //         $idnum = 'CUST' . random_int(100000, 999999);
        //     } while (User::where('id_number', $idnum)->exists());

        //     User::create([
        //         'first_name' => 'عميل' . $i,
        //         'father_name' => 'تجريبي',
        //         'grandfather_name' => '',
        //         'last_name' => 'User',
        //         'gender' => 'ذكر',
        //         'birth_date' => '1990-01-01',
        //         'nationality' => 'يمني',
        //         'phone' => $phone,
        //         'email' => $email,
        //         'password' => Hash::make('password'),
        //         'address' => 'عنوان تجريبي',
        //         'id_card_type' => 'هوية_وطنية',
        //         'id_number' => $idnum,
        //         'issue_date' => '2020-01-01',
        //         'expiry_date' => '2030-01-01',
        //         'place_of_issue' => 'صنعاء',
        //         'role' => 'مالك_محل',
        //         'area_id' => $areas->random()->id,
        //         'registration_status' => 'موافق',
        //         'is_active' => true,
        //     ]);
        // }

        // // Create some store owners and stores
        // for ($i = 1; $i <= 3; $i++) {
        //     // ensure unique phone/email/id for owner
        //     do {
        //         $ownerPhone = '9677' . random_int(1000000, 9999999);
        //     } while (User::where('phone', $ownerPhone)->exists());

        //     $ownerEmail = 'owner' . $i . '@example.com';
        //     if (User::where('email', $ownerEmail)->exists()) {
        //         $ownerEmail = 'owner' . $i . '.' . time() . '@example.com';
        //     }

        //     do {
        //         $ownerIdNum = 'OWN' . random_int(100000, 999999);
        //     } while (User::where('id_number', $ownerIdNum)->exists());

        //     $owner = User::create([
        //         'first_name' => 'مالك' . $i,
        //         'father_name' => 'محل',
        //         'grandfather_name' => '',
        //         'last_name' => 'Owner',
        //         'gender' => 'ذكر',
        //         'birth_date' => '1985-01-01',
        //         'nationality' => 'يمني',
        //         'phone' => $ownerPhone,
        //         'email' => $ownerEmail,
        //         'password' => Hash::make('password'),
        //         'address' => 'عنوان المحل',
        //         'id_card_type' => 'هوية_وطنية',
        //         'id_number' => $ownerIdNum,
        //         'issue_date' => '2020-01-01',
        //         'expiry_date' => '2030-01-01',
        //         'place_of_issue' => 'صنعاء',
        //         'role' => 'مالك_محل',
        //         'area_id' => $areas->random()->id,
        //         'registration_status' => 'موافق',
        //         'is_active' => true,
        //     ]);

        //     $store = Store::create([
        //         'user_id' => $owner->id,
        //         'store_type' => 'بقالة',
        //         'commercial_info' => null,
        //         'store_name' => 'محل تجريبي ' . $i,
        //         'latitude' => 15.35 + ($i * 0.001),
        //         'longitude' => 44.20 + ($i * 0.001),
        //         'address' => 'عنوان المحل',
        //         'area_id' => $owner->area_id,
        //         'is_approved' => true,
        //     ]);

        //     // create products for store if model exists
        //     if (class_exists(Product::class)) {
        //         for ($p = 1; $p <= 5; $p++) {
        //             Product::create([
        //                 'store_id' => $store->id,
        //                 'name' => "منتج {$p} - {$store->store_name}",
        //                 'description' => 'وصف المنتج',
        //                 'price' => rand(200,2000)/10,
        //                 'is_available' => true,
        //             ]);
        //         }
        //     }
        // }

        // // Create some orders for demo
        // if (class_exists(Order::class)) {
        //     $stores = Store::limit(3)->get();
        //     foreach ($stores as $store) {
        //         for ($o = 1; $o <= 2; $o++) {
        //             Order::create([
        //                 'store_id' => $store->id,
        //                 'total_amount' => rand(1000,5000)/10,
        //                 'delivery_fee' => 0,
        //                 'status' => 'قيد_الانتظار',
        //                 'payment_method_id' => null,
        //                 'payment_status' => 'بانتظار_الدفع',
        //                 'approval_flow' => 'support',
        //                 'delivery_address' => 'عنوان توصيل تجريبي',
        //                 'customer_visible' => true,
        //                 'notes' => 'طلب تجريبي',
        //             ]);
        //         }
        //     }
        // }

        // // Create payment methods
        // $methods = ['الدفع عند الاستلام', 'دفع إلكتروني'];
        // foreach ($methods as $m) {
        //     if (class_exists(PaymentMethod::class)) {
        //         PaymentMethod::create(['name' => $m, 'is_active' => true]);
        //     }
        // }

        // // Required documents
        // if (class_exists(RequiredDocument::class)) {
        //     RequiredDocument::firstOrCreate(
        //         ['document_type' => 'id_card', 'user_role' => 'مالك_محل'],
        //         ['document_name' => 'نسخة الهوية', 'is_required' => true]
        //     );
        // }

        // // System settings
        // if (class_exists(SystemSetting::class)) {
        //     SystemSetting::firstOrCreate(['key' => 'general.site_name'], ['value' => config('app.name'), 'type' => 'نص', 'group' => 'general', 'is_editable' => true]);
        // }

        // Support team seeding removed to keep seed data clean. Create support users
        // via admin UI to ensure proper area assignments and permissions.
    }
}
