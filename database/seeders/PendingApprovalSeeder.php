<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Area;
use App\Models\User;
use App\Models\Store;
use App\Models\Product;
use App\Models\SupportTeam;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\DeviceVerificationAttempt;
use App\Models\PhoneVerification;
use Illuminate\Support\Str;

class PendingApprovalSeeder extends Seeder
{
    public function run()
    {
        // clean up any existing sample data so the seeder can be run multiple times
        // remove any existing sample users completely (including soft-deleted)
        User::whereIn('phone', ['0550000000','0551111111','0552222222'])->forceDelete();
        Store::whereIn('store_name', ['محل التاجر التجريبي','محل البقالة التجريبي'])->delete();
        Order::where('id', '>=', 0)->whereNull('support_team_id')->delete(); // this is crude but we'll drop any leftover order for sample scenario

        // make sure we have at least one area
        $area = Area::first() ?? Area::create(['name' => 'المنطقة التجريبية']);

        // create a support user and team to assign orders to
        $supportUser = User::create([
            'first_name' => 'محمد',
            'father_name' => 'دعم',
            'grandfather_name' => '',
            'last_name' => 'فريق',
            'gender' => 'ذكر',
            'birth_date' => now()->subYears(30),
            'nationality' => 'سعودي',
            'phone' => '0550000000',
            'email' => 'support@example.com',
            'password' => bcrypt('password'),
            'address' => 'الرياض، المملكة العربية السعودية',
            'id_card_type' => 'هوية_وطنية',
            'id_number' => 'SUPP'.rand(1000,9999),
            'issue_date' => now()->subYears(5),
            'expiry_date' => now()->addYears(5),
            'place_of_issue' => 'الرياض',
            'role' => 'دعم',
            'area_id' => $area->id,
            'registration_status' => 'موافق',
            'is_active' => true,
        ]);

        $supportTeam = SupportTeam::create([
            'user_id' => $supportUser->id,
            'area_id' => $area->id,
        ]);

        // merchant user with pending registration
        $merchant = User::create([
            'first_name' => 'سعيد',
            'father_name' => 'تاجر',
            'grandfather_name' => '',
            'last_name' => 'رمضان',
            'gender' => 'ذكر',
            'birth_date' => now()->subYears(25),
            'nationality' => 'سعودي',
            'phone' => '0551111111',
            'email' => 'merchant@example.com',
            'password' => bcrypt('password'),
            'address' => 'جدة، المملكة العربية السعودية',
            'id_card_type' => 'هوية_وطنية',
            'id_number' => 'MER'.rand(1000,9999),
            'issue_date' => now()->subYears(3),
            'expiry_date' => now()->addYears(2),
            'place_of_issue' => 'جدة',
            'role' => 'مالك_محل',
            'area_id' => $area->id,
            'registration_status' => 'قيد_المراجعة',
            'is_active' => false,
        ]);

        $merchantStore = Store::create([
            'user_id' => $merchant->id,
            'store_type' => 'تاجر',
            'store_name' => 'محل التاجر التجريبي',
            'area_id' => $area->id,
            'address' => 'الرياض، حي العليا',
            'latitude' => 21.543333,
            'longitude' => 39.172779,
            'is_approved' => false,
        ]);

        // add products to merchant store
        $product1 = Product::create([
            'store_id' => $merchantStore->id,
            'name' => 'منتج تجريبي 1',
            'price' => 50.00,
            'is_available' => true,
        ]);
        $product2 = Product::create([
            'store_id' => $merchantStore->id,
            'name' => 'منتج تجريبي 2',
            'price' => 30.00,
            'is_available' => true,
        ]);

        // device verification attempt and phone verification for merchant
        DeviceVerificationAttempt::createAttempt($merchant->id, Str::uuid()->toString(), 'test-device', '127.0.0.1');
        PhoneVerification::createVerification($merchant->phone, '127.0.0.1', ['browser' => 'seeder']);

        // grocery store owner user with pending registration
        $grocery = User::create([
            'first_name' => 'أحمد',
            'father_name' => 'بقال',
            'grandfather_name' => '',
            'last_name' => 'القرية',
            'gender' => 'ذكر',
            'birth_date' => now()->subYears(28),
            'nationality' => 'سعودي',
            'phone' => '0552222222',
            'email' => 'grocery@example.com',
            'password' => bcrypt('password'),
            'address' => 'الدمام، المملكة العربية السعودية',
            'id_card_type' => 'هوية_وطنية',
            'id_number' => 'GROC'.rand(1000,9999),
            'issue_date' => now()->subYears(4),
            'expiry_date' => now()->addYears(1),
            'place_of_issue' => 'الدمام',
            'role' => 'مالك_محل',
            'area_id' => $area->id,
            'registration_status' => 'قيد_المراجعة',
            'is_active' => false,
        ]);

        $groceryStore = Store::create([
            'user_id' => $grocery->id,
            'store_type' => 'بقالة',
            'store_name' => 'محل البقالة التجريبي',
            'area_id' => $area->id,
            'address' => 'الدمام، حي النخيل',
            'latitude' => 21.490000,
            'longitude' => 39.215000,
            'is_approved' => false,
        ]);

        // create a new order for the grocery store
        $order = Order::create([
            'store_id' => $groceryStore->id,
            'total_amount' => 0,
            'delivery_fee' => 0,
            'delivery_address' => $groceryStore->address,
            'status' => 'قيد_الانتظار',
            'payment_method_id' => null,
            'payment_status' => 'بانتظار_الدفع',
            'approval_flow' => 'support',
            'merchant_approval_status' => 'بانتظار',
            'support_team_id' => $supportTeam->id,
            'customer_visible' => false,
        ]);

        // add a detail referencing one of the merchant's products (optional)
        OrderDetail::create([
            'order_id' => $order->id,
            'store_id' => $merchantStore->id,
            'product_id' => $product1->id,
            'quantity' => 2,
            'price_at_time' => $product1->price,
            'subtotal' => $product1->price * 2,
        ]);

        // adjust order totals
        $order->total_amount = $order->orderDetails()->sum('total');
        $order->save();
    }
}
