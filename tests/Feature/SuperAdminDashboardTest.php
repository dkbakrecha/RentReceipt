<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_dashboard_shows_only_admin_widgets(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $free = User::factory()->create(['role' => 'landlord']);
        Subscription::create(['user_id' => $free->id, 'plan' => 'free', 'status' => 'active']);
        $pro = User::factory()->create(['role' => 'landlord']);
        Subscription::create(['user_id' => $pro->id, 'plan' => 'pro', 'status' => 'active']);
        $basic = User::factory()->create(['role' => 'landlord']);
        Subscription::create(['user_id' => $basic->id, 'plan' => 'basic', 'status' => 'active']);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Landlords (Free + Pro)')
            ->assertSee('Total receipts generated')
            ->assertSee('2');
    }

    public function test_manage_users_lists_only_landlords_and_shows_contact(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $landlord = User::factory()->create(['role' => 'landlord']);
        $landlord->landlordProfile()->create([
            'name' => $landlord->name,
            'email' => $landlord->email,
            'phone' => '9876543210',
            'address' => 'Test address',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee('9876543210')
            ->assertSee('Edit');
    }
}
