<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_cannot_access_landlord_operations(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);

        $this->actingAs($admin)
            ->get(route('properties.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('receipts.create'))
            ->assertForbidden();
    }

    public function test_super_admin_can_access_user_and_subscription_management(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);

        $this->actingAs($admin)
            ->get(route('admin.users'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.subscriptions'))
            ->assertOk();
    }
}
