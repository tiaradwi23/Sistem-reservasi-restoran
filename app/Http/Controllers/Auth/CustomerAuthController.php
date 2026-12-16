<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : $this->redirectAfterCustomerAuth($request);
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password tidak sesuai.',
            ]);
        }

        $user = Auth::user();

        if (! $user->isAdmin() && ! $user->isCustomer()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun ini tidak memiliki akses ke website restoran.',
            ]);
        }

        $request->session()->regenerate();

        // Satu halaman login untuk semua akun. Role yang tersimpan di
        // database menentukan tujuan setelah login, tanpa pilihan role
        // pada form: admin ke dashboard, pelanggan ke reservasi.
        if ($user->isAdmin()) {
            $request->session()->forget('url.intended');

            return redirect()->route('admin.dashboard')
                ->with('success', 'Selamat datang kembali, '.$user->name.'.');
        }

        return $this->redirectAfterCustomerAuth($request)
            ->with('success', 'Selamat datang kembali, '.$user->name.'.');
    }

    public function showRegister(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : $this->redirectAfterCustomerAuth($request);
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => strtolower(trim((string) $request->input('email'))),
            'phone' => trim((string) $request->input('phone')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan login.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, tanda + atau - (9-20 karakter).',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $user = new User();
        $user->forceFill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            // Cast `hashed` pada model User adalah satu-satunya mekanisme
            // hashing password; kirim nilai mentah agar tidak ambigu.
            'password' => $validated['password'],
            'role' => User::ROLE_CUSTOMER,
            'is_admin' => false,
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectAfterCustomerAuth($request)
            ->with('success', 'Registrasi berhasil. Selamat datang, '.$user->name.'.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah keluar dari akun Anda.');
    }

    private function redirectAfterCustomerAuth(Request $request): RedirectResponse
    {
        $intended = $request->session()->pull('url.intended');
        $path = is_string($intended) ? parse_url($intended, PHP_URL_PATH) : null;

        // Hanya tujuan pelanggan yang diteruskan. Ini mencegah URL intended
        // lama dari area admin membawa pelanggan ke halaman terlarang.
        return redirect()->to(
            in_array($path, ['/reservasi', '/status-reservasi'], true)
                ? $intended
                : route('reservations.create')
        );
    }
}
