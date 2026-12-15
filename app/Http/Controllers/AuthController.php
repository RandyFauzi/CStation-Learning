<?php

namespace App\Http\Controllers;

use App\Models\StudentProfile;
use App\Models\User;
use App\Models\UserOauthAccount;
use App\Services\AuditService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login', [
            'googleEnabled' => $this->isGoogleConfigured(),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = strtolower($credentials['email']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        if (! Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'is_active' => true], $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => 'Email atau password tidak sesuai, atau akun sedang dinonaktifkan.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $user = $request->user();
        $user->update(['last_login_at' => now()]);

        return $this->redirectByRole($user);
    }

    public function showRegister(): View
    {
        return view('auth.register', [
            'googleEnabled' => $this->isGoogleConfigured(),
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:191', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // Security rule: public registration ALWAYS creates a Student account.
        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => Hash::make($validated['password']),
                'role' => 'student',
                'is_active' => true,
            ]);

            StudentProfile::create(['user_id' => $user->id]);

            return $user;
        });

        AuditService::log($user->id, 'student_registered', 'User', $user->id, 'Public registration', [], $request);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/dashboard')->with('success', 'Selamat datang di CStation Learning! Akun Student Anda berhasil dibuat.');
    }

    public function redirectToGoogle(): RedirectResponse
    {
        if (! $this->isGoogleConfigured()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Login Google belum dikonfigurasi oleh Admin (GOOGLE_CLIENT_ID / GOOGLE_CLIENT_SECRET masih kosong di .env).',
            ]);
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            return redirect()->route('login')->withErrors([
                'email' => 'Autentikasi Google dibatalkan atau gagal. Silakan coba lagi.',
            ]);
        }

        $email = strtolower((string) $googleUser->getEmail());
        if ($email === '') {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Google Anda tidak menyertakan alamat email.',
            ]);
        }

        $user = DB::transaction(function () use ($googleUser, $email, $request) {
            $oauth = UserOauthAccount::query()
                ->where('provider', 'google')
                ->where('provider_user_id', (string) $googleUser->getId())
                ->first();

            if ($oauth && $oauth->user) {
                $user = $oauth->user;
                $oauth->update(['avatar_url' => $googleUser->getAvatar()]);
                return $user;
            }

            $user = User::where('email', $email)->first();

            if (! $user) {
                // New user via Google OAuth ALWAYS gets 'student' role
                $user = User::create([
                    'name' => $googleUser->getName() ?: explode('@', $email)[0],
                    'email' => $email,
                    'password' => null,
                    'role' => 'student',
                    'avatar_url' => $googleUser->getAvatar(),
                    'is_active' => true,
                ]);
                $user->forceFill(['email_verified_at' => now()])->save();

                StudentProfile::create(['user_id' => $user->id]);
                AuditService::log($user->id, 'student_registered_google', 'User', $user->id, 'Google OAuth registration', [], $request);
            } else {
                if (! $user->email_verified_at) {
                    $user->forceFill(['email_verified_at' => now()])->save();
                }
                if (! $user->avatar_url && $googleUser->getAvatar()) {
                    $user->update(['avatar_url' => $googleUser->getAvatar()]);
                }
            }

            UserOauthAccount::updateOrCreate(
                ['provider' => 'google', 'provider_user_id' => (string) $googleUser->getId()],
                ['user_id' => $user->id, 'avatar_url' => $googleUser->getAvatar()]
            );

            return $user;
        });

        if (! $user->is_active) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan. Hubungi Admin CStation.',
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);

        return $this->redirectByRole($user);
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $status = PasswordBroker::sendResetLink($request->only('email'));

        return $status === PasswordBroker::RESET_LINK_SENT
            ? back()->with('success', 'Tautan reset password telah dikirim ke email Anda.')
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $status = PasswordBroker::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status === PasswordBroker::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Password berhasil direset. Silakan masuk dengan password baru Anda.')
            : back()->withErrors(['email' => [__($status)]]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function isGoogleConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    private function redirectByRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->intended('/admin'),
            'tutor' => redirect()->intended('/tutor'),
            default => redirect()->intended('/dashboard'),
        };
    }
}
