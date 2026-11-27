<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Selamat Datang Kembali');
    }

    public function test_admin_can_login_and_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@test.local',
            'password' => Hash::make('AdminSecret123!'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@test.local',
            'password' => 'AdminSecret123!',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('filament.admin.pages.dashboard'));
    }

    public function test_customer_with_initial_password_is_redirected_to_password_change(): void
    {
        $customer = User::factory()->customerWithInitialPassword()->create([
            'email' => 'customer@test.local',
            'password' => Hash::make('InitialPass123!'),
        ]);

        $response = $this->post('/login', [
            'email' => 'customer@test.local',
            'password' => 'InitialPass123!',
        ]);

        $this->assertAuthenticatedAs($customer);
        $response->assertRedirect(route('password.change'));
    }

    public function test_customer_cannot_access_dashboard_before_changing_password(): void
    {
        $customer = User::factory()->customerWithInitialPassword()->create();

        $response = $this->actingAs($customer)->get(route('customer.dashboard'));

        $response->assertRedirect(route('password.change'));
        $response->assertSessionHas('warning');
    }

    public function test_customer_can_change_password_and_is_granted_dashboard_access(): void
    {
        $customer = User::factory()->customerWithInitialPassword()->create([
            'password' => Hash::make('OldPassword123!'),
        ]);

        $response = $this->actingAs($customer)->post(route('password.change.update'), [
            'current_password' => 'OldPassword123!',
            'password' => 'NewSecurePassword2026!',
            'password_confirmation' => 'NewSecurePassword2026!',
        ]);

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertFalse($customer->fresh()->must_change_password);
        $this->assertTrue(Hash::check('NewSecurePassword2026!', $customer->fresh()->password));

        // Sekarang akses dashboard pelanggan langsung berhasil
        $dashboardResponse = $this->actingAs($customer->fresh())->get(route('customer.dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Dashboard Pelanggan');
    }

    public function test_customer_cannot_access_admin_dashboard(): void
    {
        $customer = User::factory()->create([
            'role' => UserRole::Customer,
            'must_change_password' => false,
        ]);

        $response = $this->actingAs($customer)->get('/admin');

        $response->assertStatus(403);
    }

    public function test_admin_cannot_access_customer_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('customer.dashboard'));

        $response->assertStatus(403);
    }

    public function test_unauthenticated_user_cannot_access_protected_areas(): void
    {
        $this->get('/admin')->assertRedirect(route('filament.admin.auth.login'));
        $this->get(route('customer.dashboard'))->assertRedirect(route('login'));
    }

    public function test_user_can_logout(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('logout'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }
}
