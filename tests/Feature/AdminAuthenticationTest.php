<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $regularUser;
    protected string $secretLoginUrl;

    protected function setUp(): void
    {
        parent::setUp();

        $this->secretLoginUrl = '/' . trim(env('ADMIN_LOGIN_PATH', 'akses-internal-d1n3l0g1q-x9z2'), '/');

        // Create admin user
        $this->admin = User::create([
            'name' => 'Admin Dinelogiq',
            'email' => 'flazened@gmail.com',
            'password' => Hash::make('vQ8!rN4#zL2@pX7$kM9^dT6&'),
            'is_admin' => true,
        ]);

        // Create regular user (non-admin)
        $this->regularUser = User::create([
            'name' => 'Regular Customer',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('secret123'),
            'is_admin' => false,
        ]);
    }

    public function test_guest_cannot_access_admin_dashboard_and_is_redirected_to_secret_login(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertStatus(302);
        $response->assertRedirect($this->secretLoginUrl);
    }

    public function test_guest_cannot_access_crud_endpoints(): void
    {
        $response = $this->post('/admin/menu-controller', [
            'name' => 'Hack Item',
            'price' => 1000,
            'category' => 'Main Course',
            'status' => 'available',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect($this->secretLoginUrl);
    }

    public function test_regular_user_cannot_access_admin_dashboard(): void
    {
        $response = $this->actingAs($this->regularUser)->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    public function test_admin_can_view_secret_login_page(): void
    {
        $response = $this->get($this->secretLoginUrl);

        $response->assertStatus(200);
        $response->assertSee('INTERNAL ACCESS');
        $response->assertSee('Identity Email');
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $response = $this->post($this->secretLoginUrl, [
            'email' => 'flazened@gmail.com',
            'password' => 'vQ8!rN4#zL2@pX7$kM9^dT6&',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_login_fails_with_invalid_password_without_leaking_info(): void
    {
        $response = $this->from($this->secretLoginUrl)->post($this->secretLoginUrl, [
            'email' => 'flazened@gmail.com',
            'password' => 'WrongPassword123!',
        ]);

        $response->assertRedirect($this->secretLoginUrl);
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_fails_with_unregistered_email(): void
    {
        $response = $this->from($this->secretLoginUrl)->post($this->secretLoginUrl, [
            'email' => 'unknown@example.com',
            'password' => 'SomePassword123!',
        ]);

        $response->assertRedirect($this->secretLoginUrl);
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_brute_force_rate_limiting_activates_after_five_attempts(): void
    {
        RateLimiter::clear('flazened@gmail.com|127.0.0.1');

        for ($i = 0; $i < 5; $i++) {
            $this->post($this->secretLoginUrl, [
                'email' => 'flazened@gmail.com',
                'password' => 'WrongPassword!',
            ]);
        }

        // The 6th attempt must be rate-limited
        $response = $this->from($this->secretLoginUrl)->post($this->secretLoginUrl, [
            'email' => 'flazened@gmail.com',
            'password' => 'WrongPassword!',
        ]);

        $response->assertSessionHasErrors('email');
        $error = session('errors')->first('email');
        $this->assertStringContainsString('percobaan login', $error);
    }

    public function test_admin_can_logout_and_session_is_terminated(): void
    {
        $this->actingAs($this->admin);
        $this->assertAuthenticated();

        $response = $this->post(route('admin.logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_admin_responses_include_cache_control_headers_to_prevent_history_caching(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $this->assertTrue($response->headers->hasCacheControlDirective('no-cache'));
        $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        $this->assertTrue($response->headers->hasCacheControlDirective('must-revalidate'));
        $response->assertHeader('Pragma', 'no-cache');
    }
}
