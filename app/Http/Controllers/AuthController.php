<?php

namespace App\Http\Controllers;

use App\Models\RegistrationOtp;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    private const OTP_EXPIRY_MINUTES = 10;
    private const OTP_MAX_ATTEMPTS = 5;
    private const OTP_RESEND_COOLDOWN_SECONDS = 60;
    private const PENDING_EMAIL_SESSION_KEY = 'pending_registration_email';

    public function __construct(
        private readonly WhatsAppService $whatsApp,
    ) {}

    /**
     * Tampilkan halaman login.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToDashboard(Auth::user());
        }

        return view('auth.index', [
            'initialMode'      => 'login',
            'googleConfigured' => $this->isGoogleOAuthConfigured(),
        ]);
    }

    /**
     * Proses login dengan email dan password.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt([
            'email'    => Str::lower(trim($credentials['email'])),
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Akun Anda telah dinonaktifkan. Hubungi administrator.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return $this->redirectToDashboard($user);
    }

    /**
     * Tampilkan halaman pendaftaran customer.
     */
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToDashboard(Auth::user());
        }

        return view('auth.index', [
            'initialMode'      => 'register',
            'googleConfigured' => $this->isGoogleOAuthConfigured(),
        ]);
    }

    /**
     * Proses pendaftaran tahap 1: validasi data dan kirim kode OTP ke WhatsApp.
     */
    public function register(Request $request): RedirectResponse
    {
        $rawWhatsapp = (string) $request->input('whatsapp', '');

        $request->merge([
            'email'    => Str::lower(trim((string) $request->input('email', ''))),
            'whatsapp' => WhatsAppService::normalizePhone($rawWhatsapp),
        ]);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'min:2', 'max:100'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'whatsapp' => ['required', 'string', 'regex:/^62[0-9]{8,13}$/', 'unique:users,whatsapp'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'name.min'          => 'Nama minimal 2 karakter.',
            'name.max'          => 'Nama maksimal 100 karakter.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email sudah digunakan.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.regex'    => 'Format nomor WhatsApp tidak valid (contoh: 081234567890).',
            'whatsapp.unique'   => 'Nomor WhatsApp sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
        ]);

        $email = $validated['email'];
        $whatsapp = $validated['whatsapp'];
        $name = trim($validated['name']);

        try {
            $this->issueRegistrationOtp($email, $whatsapp, $name, Hash::make($validated['password']));
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput(array_merge($request->except('password'), ['whatsapp' => $rawWhatsapp]))
                ->withErrors(['whatsapp' => 'Gagal mengirim kode OTP ke WhatsApp. Periksa konfigurasi gateway WhatsApp lalu coba lagi.']);
        }

        $request->session()->put(self::PENDING_EMAIL_SESSION_KEY, $email);

        return redirect()->route('register.otp')
            ->with('status', 'Kode OTP 6 digit telah dikirim ke WhatsApp +' . $whatsapp . '.');
    }

    /**
     * Tampilkan halaman input kode OTP pendaftaran.
     */
    public function showOtpForm(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToDashboard(Auth::user());
        }

        $email = $request->session()->get(self::PENDING_EMAIL_SESSION_KEY);
        if (! is_string($email) || $email === '') {
            return redirect()->route('register');
        }

        $record = RegistrationOtp::where('email', $email)->first();
        if (! $record) {
            $request->session()->forget(self::PENDING_EMAIL_SESSION_KEY);

            return redirect()->route('register')
                ->withErrors(['whatsapp' => 'Sesi verifikasi OTP tidak ditemukan. Silakan daftar ulang.']);
        }

        $cooldownEndsAt = $record->last_sent_at?->copy()->addSeconds(self::OTP_RESEND_COOLDOWN_SECONDS);
        $resendWaitSeconds = ($cooldownEndsAt && now()->lt($cooldownEndsAt))
            ? (int) ceil(now()->diffInSeconds($cooldownEndsAt, false))
            : 0;

        return view('auth.verify-otp', [
            'email'             => $email,
            'whatsapp'          => '+' . $record->whatsapp,
            'isLogMode'         => $this->whatsApp->isLogMode(),
            'resendWaitSeconds' => $resendWaitSeconds,
        ]);
    }

    /**
     * Verifikasi kode OTP WhatsApp dan aktifkan akun customer.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $email = $request->session()->get(self::PENDING_EMAIL_SESSION_KEY);
        if (! is_string($email) || $email === '') {
            return redirect()->route('register')
                ->withErrors(['whatsapp' => 'Sesi pendaftaran berakhir. Silakan daftar kembali.']);
        }

        $validated = $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits'   => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $record = RegistrationOtp::where('email', $email)->first();
        if (! $record) {
            $request->session()->forget(self::PENDING_EMAIL_SESSION_KEY);

            return redirect()->route('register')
                ->withErrors(['whatsapp' => 'Data pendaftaran tidak ditemukan. Silakan daftar kembali.']);
        }

        if ($record->expires_at->isPast()) {
            return back()->withErrors([
                'otp' => 'Kode OTP telah kedaluwarsa. Silakan kirim ulang kode OTP.',
            ]);
        }

        if ($record->attempts >= self::OTP_MAX_ATTEMPTS) {
            return back()->withErrors([
                'otp' => 'Terlalu banyak percobaan salah. Silakan kirim ulang kode OTP baru.',
            ]);
        }

        if (! Hash::check($validated['otp'], $record->otp_hash)) {
            $record->increment('attempts');

            return back()->withErrors([
                'otp' => 'Kode OTP salah. Periksa kembali pesan WhatsApp Anda.',
            ]);
        }

        if (User::where('email', $record->email)->exists() || User::where('whatsapp', $record->whatsapp)->exists()) {
            $record->delete();
            $request->session()->forget(self::PENDING_EMAIL_SESSION_KEY);

            return redirect()->route('login')
                ->withErrors(['email' => 'Email atau nomor WhatsApp sudah terdaftar. Silakan masuk.']);
        }

        DB::transaction(function () use ($record): void {
            User::create([
                'name'                 => $record->name,
                'email'                => $record->email,
                'whatsapp'             => $record->whatsapp,
                'password'             => $record->password,
                'role'                 => 'customer',
                'is_active'            => true,
                'whatsapp_verified_at' => now(),
            ]);

            $record->delete();
        });

        $request->session()->forget(self::PENDING_EMAIL_SESSION_KEY);

        return redirect()->route('login')
            ->with('status', 'Nomor WhatsApp berhasil diverifikasi dan akun Anda telah dibuat! Silakan masuk.');
    }

    /**
     * Kirim ulang kode OTP ke WhatsApp pendaftaran.
     */
    public function resendOtp(Request $request): RedirectResponse
    {
        $email = $request->session()->get(self::PENDING_EMAIL_SESSION_KEY);
        if (! is_string($email) || $email === '') {
            return redirect()->route('register');
        }

        $record = RegistrationOtp::where('email', $email)->first();
        if (! $record) {
            $request->session()->forget(self::PENDING_EMAIL_SESSION_KEY);

            return redirect()->route('register');
        }

        $cooldownEndsAt = $record->last_sent_at?->copy()->addSeconds(self::OTP_RESEND_COOLDOWN_SECONDS);
        if ($cooldownEndsAt && now()->lt($cooldownEndsAt)) {
            $waitSeconds = (int) ceil(now()->diffInSeconds($cooldownEndsAt, false));

            return back()->withErrors([
                'otp' => "Tunggu {$waitSeconds} detik sebelum mengirim ulang kode OTP.",
            ]);
        }

        try {
            $this->issueRegistrationOtp($record->email, $record->whatsapp, $record->name, $record->password);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'otp' => 'Gagal mengirim ulang kode OTP ke WhatsApp. Periksa konfigurasi gateway lalu coba lagi.',
            ]);
        }

        return back()->with('status', 'Kode OTP baru telah dikirim ke WhatsApp +' . $record->whatsapp . '.');
    }

    /**
     * Arahkan pengguna ke halaman otorisasi Google.
     */
    public function redirectToGoogle(): RedirectResponse
    {
        if (! $this->isGoogleOAuthConfigured()) {
            return redirect()->route('login')->withErrors([
                'google' => 'Login Google belum dikonfigurasi. Isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET pada file .env.',
            ]);
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Tangani callback OAuth dari Google.
     */
    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        if (! $this->isGoogleOAuthConfigured()) {
            return redirect()->route('login')->withErrors([
                'google' => 'Login Google belum dikonfigurasi. Isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET pada file .env.',
            ]);
        }

        if ($request->filled('error')) {
            return redirect()->route('login')->withErrors([
                'google' => 'Login Google dibatalkan atau ditolak. Silakan coba lagi.',
            ]);
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Login Google gagal. Silakan coba lagi.']);
        }

        $email = Str::lower((string) $googleUser->getEmail());
        $user = User::where('google_id', $googleUser->getId())->first()
            ?? User::where('email', $email)->first();

        if ($user) {
            $updates = [
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
            ];
            if (! $user->email_verified_at) {
                $updates['email_verified_at'] = now();
            }
            $user->update($updates);
        } else {
            $displayName = trim((string) $googleUser->getName());
            if ($displayName === '') {
                $displayName = Str::before($email, '@') ?: 'Pengguna Google';
            }

            $user = User::create([
                'name'              => $displayName,
                'email'             => $email,
                'google_id'         => $googleUser->getId(),
                'avatar'            => $googleUser->getAvatar(),
                'role'              => $this->isConfiguredAdminEmail($email) ? 'admin' : 'customer',
                'is_active'         => true,
                'email_verified_at' => now(),
            ]);
        }

        if (! $user->is_active) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Akun Anda telah dinonaktifkan. Hubungi administrator.']);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return $this->redirectToDashboard($user);
    }

    /**
     * Logout pengguna dan hapus sesi.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function issueRegistrationOtp(string $email, string $whatsapp, string $name, string $hashedPassword): void
    {
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        RegistrationOtp::updateOrCreate(
            ['email' => $email],
            [
                'whatsapp'     => $whatsapp,
                'name'         => $name,
                'password'     => $hashedPassword,
                'otp_hash'     => Hash::make($otp),
                'attempts'     => 0,
                'expires_at'   => now()->addMinutes(self::OTP_EXPIRY_MINUTES),
                'last_sent_at' => now(),
            ]
        );

        $this->whatsApp->sendOtp($whatsapp, $name, $otp, self::OTP_EXPIRY_MINUTES);
    }

    private function isGoogleOAuthConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    private function isConfiguredAdminEmail(string $email): bool
    {
        $adminEmail = Str::lower(trim((string) config('services.google.admin_email')));

        return $adminEmail !== '' && $adminEmail === Str::lower(trim($email));
    }

    private function redirectToDashboard(User $user): RedirectResponse
    {
        return redirect()->intended(
            $user->isAdmin() ? route('admin.dashboard') : route('customer.dashboard')
        );
    }
}
