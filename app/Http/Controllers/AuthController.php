<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $r)
    {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($c, $r->boolean('remember'))) {
            $r->session()->regenerate();

            if (! $r->user()->hasVerifiedEmail()) {
                return redirect()->route('verification.notice');
            }

            return redirect()->intended($this->home());
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
    }

    public function showRegister(Request $r)
    {
        return view('auth.register', ['role' => $r->query('role', 'recipient')]);
    }

    public function register(Request $r)
    {
        $v = $r->validate([
            'role' => 'required|in:'.implode(',', array_keys(User::ROLES)), 'name' => 'required|string|max:80', 'organization' => 'required|string|max:80',
            'phone' => 'nullable|string|max:20', 'email' => 'required|email|unique:users,email', 'password' => 'required|min:6|confirmed',
            'lat' => 'nullable|numeric|between:-90,90|required_with:lng', 'lng' => 'nullable|numeric|between:-180,180|required_with:lat',
            'avatar' => 'nullable|image|max:2048',
        ], ['avatar.image' => 'Foto profil harus berupa gambar.', 'avatar.max' => 'Ukuran foto profil maksimal 2 MB.']);
        if ($r->hasFile('avatar')) {
            $v['avatar_path'] = $r->file('avatar')->store('avatars', config('filesystems.media_disk', 'public'));
        }
        unset($v['avatar']);

        $user = User::create($v);
        event(new Registered($user));
        Auth::login($user);
        $r->session()->regenerate();

        return redirect()->route('verification.notice')->with('ok', 'Akun berhasil dibuat. Silakan verifikasi email Anda untuk mulai beraktivitas.');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function showVerifyNotice(Request $r)
    {
        return $r->user()->hasVerifiedEmail()
            ? redirect($this->home())
            : view('auth.verify-email');
    }

    public function verifyEmail(EmailVerificationRequest $r)
    {
        $r->fulfill();

        return redirect($this->home())->with('ok', 'Email berhasil diverifikasi. Selamat datang di FoodLoop!');
    }

    public function resendVerification(Request $r)
    {
        if ($r->user()->hasVerifiedEmail()) {
            return redirect($this->home());
        }

        $r->user()->sendEmailVerificationNotification();

        return back()->with('ok', 'Tautan verifikasi baru telah dikirim ke email Anda.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $r)
    {
        $r->validate(['email' => 'required|email']);
        $status = Password::sendResetLink($r->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('ok', __($status))
            : back()->withErrors(['email' => __($status)])->onlyInput('email');
    }

    public function showResetPassword(Request $r, string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $r->query('email')]);
    }

    public function resetPassword(Request $r)
    {
        $r->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $status = Password::reset($r->only('email', 'password', 'password_confirmation', 'token'), function (User $user, string $password) {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($user));
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('ok', __($status))
            : back()->withErrors(['email' => __($status)])->onlyInput('email');
    }

    private function home(): string
    {
        return auth()->user()->role === 'provider' ? route('status') : route('map');
    }
}
