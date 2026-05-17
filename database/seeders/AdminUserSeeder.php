<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'first_name' => 'مدير',
            'father_name' => 'النظام',
            'grandfather_name' => '',
            'last_name' => '',
            'gender' => 'ذكر',
            'birth_date' => '1990-01-01',
            'nationality' => 'يمني',
            'phone' => '967700000001',
            'email' => 'admin@system.com',
            'password' => Hash::make('pass12345'),
            'address' => 'صنعاء',
            'id_card_type' => 'هوية_وطنية',
            'id_number' => '1234567890',
            'issue_date' => '2020-01-01',
            'expiry_date' => '2030-01-01',
            'place_of_issue' => 'صنعاء',
            'role' => 'مدير',
            'registration_status' => 'موافق',
            'is_active' => true,
        ]);

        User::create([
            'first_name' => 'دعم',
            'father_name' => 'الفني',
            'grandfather_name' => '',
            'last_name' => '',
            'gender' => 'ذكر',
            'birth_date' => '1995-01-01',
            'nationality' => 'يمني',
            'phone' => '967700000002',
            'email' => 'support@system.com',
            'password' => Hash::make('pass123'),
            'address' => 'صنعاء',
            'id_card_type' => 'هوية_وطنية',
            'id_number' => '1234567891',
            'issue_date' => '2020-01-01',
            'expiry_date' => '2030-01-01',
            'place_of_issue' => 'صنعاء',
            'role' => 'دعم',
            'registration_status' => 'موافق',
            'is_active' => true,
        ]);
    }
}