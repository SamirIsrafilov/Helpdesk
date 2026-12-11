<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_register_always_creates_customer_even_if_role_is_sent(): void
    {
        $this->post(route('register'), [
            'name' => 'Hacker',
            'email' => 'h@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard'));

        $this->assertSame(Role::Customer, User::where('email', 'h@example.com')->first()->role);
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create();

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->from(route('login'))
            ->post(route('login'), ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_customer_and_agent_cannot_open_admin_pages(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs(User::factory()->agent()->create())->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_admin_can_make_customer_an_agent(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();

        $this->actingAs($admin)->patch(route('admin.users.update', $customer), ['role' => 'agent'])
            ->assertSessionHasNoErrors();

        $this->assertSame(Role::Agent, $customer->fresh()->role);
    }

    public function test_admin_cannot_assign_admin_role_or_change_admins(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create();
        $customer = User::factory()->create();

        // UI-dan admin təyin etmək olmaz
        $this->actingAs($admin)->patch(route('admin.users.update', $customer), ['role' => 'admin'])
            ->assertSessionHasErrors('role');
        $this->assertSame(Role::Customer, $customer->fresh()->role);

        // Başqa adminin və öz rolunu dəyişmək olmaz
        $this->actingAs($admin)->patch(route('admin.users.update', $otherAdmin), ['role' => 'customer'])
            ->assertForbidden();
        $this->actingAs($admin)->patch(route('admin.users.update', $admin), ['role' => 'customer'])
            ->assertForbidden();
    }

    public function test_customer_cannot_change_roles(): void
    {
        $customer = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($customer)->patch(route('admin.users.update', $other), ['role' => 'agent'])
            ->assertForbidden();
        $this->assertSame(Role::Customer, $other->fresh()->role);
    }
}