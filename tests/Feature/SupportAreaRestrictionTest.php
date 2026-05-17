<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Area;

class SupportAreaRestrictionTest extends TestCase
{
    use RefreshDatabase;

    public function test_support_user_cannot_view_users_outside_their_area()
    {
        $areaA = Area::create(['name' => 'A']);
        $areaB = Area::create(['name' => 'B']);

        $support = User::create([
            'first_name' => 'Support', 'father_name' => '', 'grandfather_name' => '', 'last_name' => 'One',
            'phone' => '96770000001', 'email' => 'support@example.com', 'password' => bcrypt('password'),
            'role' => 'دعم', 'area_id' => $areaA->id, 'registration_status' => 'موافق', 'is_active' => true,
        ]);

        $userInB = User::create([
            'first_name' => 'UserB', 'father_name' => '', 'grandfather_name' => '', 'last_name' => 'Two',
            'phone' => '96770000002', 'email' => 'userb@example.com', 'password' => bcrypt('password'),
            'role' => 'مالك_محل', 'area_id' => $areaB->id, 'registration_status' => 'موافق', 'is_active' => true,
        ]);

        $this->actingAs($support)
            ->get(route('admin.users.show', $userInB->id))
            ->assertStatus(403);
    }

    public function test_support_index_only_shows_users_in_same_area()
    {
        $areaA = Area::create(['name' => 'A']);
        $areaB = Area::create(['name' => 'B']);

        $support = User::create([
            'first_name' => 'Support', 'father_name' => '', 'grandfather_name' => '', 'last_name' => 'One',
            'phone' => '96770000011', 'email' => 'support2@example.com', 'password' => bcrypt('password'),
            'role' => 'دعم', 'area_id' => $areaA->id, 'registration_status' => 'موافق', 'is_active' => true,
        ]);

        $userA = User::create([
            'first_name' => 'UserA', 'father_name' => '', 'grandfather_name' => '', 'last_name' => 'A',
            'phone' => '96770000012', 'email' => 'usera@example.com', 'password' => bcrypt('password'),
            'role' => 'مالك_محل', 'area_id' => $areaA->id, 'registration_status' => 'موافق', 'is_active' => true,
        ]);

        $userB = User::create([
            'first_name' => 'UserB', 'father_name' => '', 'grandfather_name' => '', 'last_name' => 'B',
            'phone' => '96770000013', 'email' => 'userb2@example.com', 'password' => bcrypt('password'),
            'role' => 'مالك_محل', 'area_id' => $areaB->id, 'registration_status' => 'موافق', 'is_active' => true,
        ]);

        $resp = $this->actingAs($support)->get(route('admin.users.index'));
        $resp->assertStatus(200);
        $resp->assertSeeText($userA->first_name);
        $resp->assertDontSeeText($userB->first_name);
    }
}
