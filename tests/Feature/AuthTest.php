<?php

namespace Tests\Feature;

use App\Models\RegistrationOtp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_register_via_whatsapp_otp_and_is_redirected_to_login(): void
    {
        config([
            'services.whatsapp.driver'  => 'fonnte',
            'services.whatsapp.api_url' => 'https://api.fonnte.com/send',
            'services.whatsapp.token'   => 'test-fonnte-token',
        ]);

        $sentOtp = null;

        Http::fake([
            'https://api.fonnte.com/send' => function (HttpRequest $request) use (&$sentOtp) {
                if (preg_match('/\*(\d{6})\*/', (string) ($request['message'] ?? ''), $matches)) {
                    $sentOtp = $matches[1];
                }

                return Http::response(['status' => true], 200);
            },
        ]);

        $response = $this->post('/register', [
            'name'     => 'Aditia Pratama',
            'email'    => 'aditia@example.com',
            'whatsapp' => '081234567890',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('register.otp'));
        $this->assertNull(User::where('email', 'aditia@example.com')->first());
        $this->assertNotNull($sentOtp);

        Http::assertSent(function (HttpRequest $request) {
            return $request->url() === 'https://api.fonnte.com/send'
                && $request->header('Authorization')[0] === 'test-fonnte-token'
                && $request['target'] === '6281234567890';
        });

        $verifyResponse = $this->post('/register/verify-otp', [
            'otp' => $sentOtp,
        ]);

        $verifyResponse->assertRedirect(route('login'));
        $verifyResponse->assertSessionHas('status');

        $user = User::where('email', 'aditia@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('Aditia Pratama', $user->name);
        $this->assertSame('6281234567890', $user->whatsapp);
        $this->assertSame('customer', $user->role);
        $this->assertTrue($user->is_active);
        $this->assertNotNull($user->whatsapp_verified_at);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertNull(RegistrationOtp::where('email', 'aditia@example.com')->first());
        $this->assertGuest();
    }

    public function test_otp_verification_rejects_wrong_and_expired_codes(): void
    {
        config(['services.whatsapp.driver' => 'log']);

        $this->post('/register', [
            'name'     => 'Budi Santoso',
            'email'    => 'budi@example.com',
            'whatsapp' => '081298765432',
            'password' => 'password123',
        ])->assertRedirect(route('register.otp'));

        // Kode OTP salah
        $this->from('/register/verify-otp')->post('/register/verify-otp', [
            'otp' => '000000',
        ])->assertRedirect('/register/verify-otp')->assertSessionHasErrors(['otp']);

        $this->assertNull(User::where('email', 'budi@example.com')->first());
        $otpRecord = RegistrationOtp::where('email', 'budi@example.com')->first();
        $this->assertSame(1, $otpRecord->attempts);

        // Simulasikan OTP kedaluwarsa
        $otpRecord->update(['expires_at' => now()->subMinute()]);

        $this->from('/register/verify-otp')->post('/register/verify-otp', [
            'otp' => '123456',
        ])->assertRedirect('/register/verify-otp')->assertSessionHasErrors(['otp']);

        $this->assertNull(User::where('email', 'budi@example.com')->first());
    }

    public function test_whatsapp_otp_can_be_resent_after_cooldown(): void
    {
        config([
            'services.whatsapp.driver'  => 'fonnte',
            'services.whatsapp.api_url' => 'https://api.fonnte.com/send',
            'services.whatsapp.token'   => 'test-fonnte-token',
        ]);

        Http::fake(['*' => Http::response(['status' => true], 200)]);

        $this->post('/register', [
            'name'     => 'Siti Aminah',
            'email'    => 'siti@example.com',
            'whatsapp' => '081311223344',
            'password' => 'password123',
        ])->assertRedirect(route('register.otp'));

        // Masih dalam cooldown 60 detik
        $this->from('/register/verify-otp')->post('/register/resend-otp')
            ->assertRedirect('/register/verify-otp')
            ->assertSessionHasErrors(['otp']);

        // Lewati cooldown
        RegistrationOtp::where('email', 'siti@example.com')
            ->update(['last_sent_at' => now()->subSeconds(65)]);

        $this->from('/register/verify-otp')->post('/register/resend-otp')
            ->assertRedirect('/register/verify-otp')
            ->assertSessionHas('status');

        Http::assertSentCount(2);
    }

    public function test_registration_rejects_duplicate_email_and_duplicate_whatsapp(): void
    {
        Http::fake();
        User::factory()->create([
            'email'    => 'taken@example.com',
            'whatsapp' => '628123450000',
        ]);

        $this->from('/register')->post('/register', [
            'name'     => 'Pengguna Baru',
            'email'    => 'taken@example.com',
            'whatsapp' => '08123450000',
            'password' => 'password123',
        ])->assertRedirect('/register')->assertSessionHasErrors(['email', 'whatsapp']);

        $this->assertSame(1, User::count());
        Http::assertNothingSent();
    }

    public function test_registration_rejects_invalid_fields(): void
    {
        Http::fake();

        $response = $this->from('/register')->post('/register', [
            'name'     => 'A',
            'email'    => 'bukan-email',
            'whatsapp' => '123',
            'password' => '1234567',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors(['name', 'email', 'whatsapp', 'password']);
        $this->assertSame(0, User::count());
        Http::assertNothingSent();
    }

    public function test_customer_and_admin_are_redirected_to_their_dashboards_on_valid_login(): void
    {
        $customer = User::factory()->create([
            'email'    => 'cust@example.com',
            'password' => Hash::make('secret123'),
            'role'     => 'customer',
        ]);

        $this->post('/login', [
            'email'    => 'cust@example.com',
            'password' => 'secret123',
        ])->assertRedirect(route('customer.dashboard'));

        $this->assertAuthenticatedAs($customer);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $admin = User::factory()->create([
            'email'    => 'admin@example.com',
            'password' => Hash::make('secret123'),
            'role'     => 'admin',
        ]);

        $this->post('/login', [
            'email'    => 'admin@example.com',
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_with_invalid_credentials_fails_with_generic_message(): void
    {
        User::factory()->create([
            'email'    => 'cust@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->from('/login')->post('/login', [
            'email'    => 'cust@example.com',
            'password' => 'salah-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        $this->assertGuest();
    }

    public function test_inactive_customer_cannot_login(): void
    {
        User::factory()->create([
            'email'     => 'inactive@example.com',
            'password'  => Hash::make('secret123'),
            'role'      => 'customer',
            'is_active' => false,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email'    => 'inactive@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_unauthenticated_users_are_redirected_and_customer_cannot_access_admin(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/admin')->assertRedirect(route('login'));

        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($customer)->get('/admin')->assertStatus(403);
        $this->actingAs($customer)->get('/dashboard')->assertStatus(200);
    }

    public function test_google_redirect_fails_gracefully_when_client_credentials_are_missing(): void
    {
        config([
            'services.google.client_id'     => '',
            'services.google.client_secret' => '',
        ]);

        $response = $this->get('/auth/google');

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['google']);
    }

    public function test_google_redirect_includes_client_id_when_configured(): void
    {
        config([
            'services.google.client_id'     => 'test-client-id.apps.googleusercontent.com',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect'      => 'http://localhost:8000/auth/google/callback',
        ]);

        $response = $this->get('/auth/google');

        $response->assertStatus(302);
        $location = $response->headers->get('Location');
        $this->assertStringContainsString('accounts.google.com/o/oauth2/auth', $location);
        $this->assertStringContainsString('client_id=test-client-id.apps.googleusercontent.com', $location);
    }

    public function test_google_callback_creates_admin_for_configured_admin_email(): void
    {
        config([
            'services.google.client_id'     => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect'      => 'http://localhost:8000/auth/google/callback',
            'services.google.admin_email'   => 'aditiaca8@gmail.com',
        ]);

        $socialiteUser = Mockery::mock(SocialiteUser::class);
        $socialiteUser->shouldReceive('getId')->andReturn('google-123');
        $socialiteUser->shouldReceive('getEmail')->andReturn('aditiaca8@gmail.com');
        $socialiteUser->shouldReceive('getName')->andReturn('Aditia');
        $socialiteUser->shouldReceive('getAvatar')->andReturn('https://example.com/avatar.png');

        Socialite::shouldReceive('driver->user')->once()->andReturn($socialiteUser);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('admin.dashboard'));
        $user = User::where('email', 'aditiaca8@gmail.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('admin', $user->role);
        $this->assertNotNull($user->email_verified_at);
        $this->assertAuthenticatedAs($user);
    }

    public function test_google_callback_creates_customer_for_non_admin_email_and_rejects_inactive_user(): void
    {
        config([
            'services.google.client_id'     => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect'      => 'http://localhost:8000/auth/google/callback',
            'services.google.admin_email'   => 'aditiaca8@gmail.com',
        ]);

        $socialiteUser = Mockery::mock(SocialiteUser::class);
        $socialiteUser->shouldReceive('getId')->andReturn('google-456');
        $socialiteUser->shouldReceive('getEmail')->andReturn('customer@gmail.com');
        $socialiteUser->shouldReceive('getName')->andReturn('Customer Biasa');
        $socialiteUser->shouldReceive('getAvatar')->andReturn('https://example.com/c.png');

        Socialite::shouldReceive('driver->user')->twice()->andReturn($socialiteUser);

        $this->get('/auth/google/callback')->assertRedirect(route('customer.dashboard'));

        $customer = User::where('email', 'customer@gmail.com')->first();
        $this->assertNotNull($customer);
        $this->assertSame('customer', $customer->role);

        $this->post('/logout');
        $customer->update(['is_active' => false]);

        $response = $this->get('/auth/google/callback');
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['google']);
        $this->assertGuest();
    }

    public function test_google_callback_handles_cancelled_oauth_consent(): void
    {
        config([
            'services.google.client_id'     => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
        ]);

        $response = $this->get('/auth/google/callback?error=access_denied');

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['google']);
        $this->assertGuest();
    }

    public function test_login_and_register_pages_render_with_correct_initial_sliding_mode(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('id="authStage"', false)
            ->assertSee('Masuk dengan Google');

        $this->get('/register')
            ->assertOk()
            ->assertSee('class="auth-stage is-register"', false)
            ->assertSee('Kirim Kode OTP ke WhatsApp');
    }
}
