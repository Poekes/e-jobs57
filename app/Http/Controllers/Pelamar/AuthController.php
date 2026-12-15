<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\ApplicantProfile;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\ApplicationFieldHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View
    {
        return view('pages.pelamar.login', [
            'redirect' => $request->query('redirect', ''),
            'siteSettings' => SiteSetting::allAsMap(),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $throttleKey = Str::transliterate(Str::lower($credentials['email']).'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik."]);
        }

        if (! Auth::attempt([
            'email' => Str::lower($credentials['email']),
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Email atau password tidak sesuai.']);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();
        $defaultRoute = $user->isAdmin()
            ? route('dashboard', absolute: false)
            : route('pelamar.dashboard', absolute: false);

        $redirect = ApplicationFieldHelper::safeRedirectPath(
            $request,
            $request->input('redirect'),
            $defaultRoute
        );

        if ($user->isAdmin() && str_starts_with($redirect, '/pelamar')) {
            $redirect = route('dashboard', absolute: false);
        }

        return redirect()->intended($redirect);
    }

    public function showRegister(Request $request): View
    {
        return view('pages.pelamar.register', [
            'redirect' => $request->query('redirect', ''),
            'siteSettings' => SiteSetting::allAsMap(),
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'max:30'],
            'education_level' => ['required', Rule::in(['SMA/SMK', 'D3', 'S1', 'Lainnya'])],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Alamat email ini sudah terdaftar. Silakan masuk menggunakan akun Anda.',
            'phone.required' => 'Nomor HP / WhatsApp aktif wajib diisi.',
            'education_level.required' => 'Pendidikan terakhir wajib dipilih.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        /** @var User $user */
        $user = DB::transaction(function () use ($validated): User {
            $user = new User([
                'name' => trim((string) $validated['name']),
                'email' => Str::lower(trim((string) $validated['email'])),
                'phone' => trim((string) $validated['phone']),
                'password' => Hash::make((string) $validated['password']),
            ]);
            $user->role = User::ROLE_APPLICANT;
            $user->email_verified_at = Carbon::now();
            $user->save();

            ApplicantProfile::query()->create([
                'user_id' => $user->id,
                'education_level' => $validated['education_level'],
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        $redirect = ApplicationFieldHelper::safeRedirectPath(
            $request,
            $request->input('redirect'),
            route('pelamar.dashboard', absolute: false)
        );

        return redirect($redirect)->with('status', 'Akun pelamar berhasil dibuat. Selamat datang di E-JOBS57!');
    }
}
