<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse {
        if (Auth::check() && Auth::user()->isAdmin()) return redirect()->route('admin.dashboard');
        return view('admin.auth.login');
    }
    public function login(Request $request): RedirectResponse {
        $credentials = $request->validate([
            'email'=>['required','email'],'password'=>['required','string'],
        ],['email.required'=>'Email wajib diisi.','email.email'=>'Format email tidak valid.','password.required'=>'Password wajib diisi.']);
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email'=>'Email atau password tidak sesuai.']);
        }
        if (! Auth::user()->isAdmin()) {
            Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
            throw ValidationException::withMessages(['email'=>'Akun ini bukan akun admin restoran.']);
        }
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard')->with('success','Selamat datang kembali, '.Auth::user()->name.'.');
    }
    public function showChangePassword(): View {
        return view('admin.auth.change-password');
    }
    public function updatePassword(Request $request): RedirectResponse {
        $validated = $request->validate([
            'current_password'=>['required','current_password'],
            'password'=>['required','confirmed','different:current_password',Password::min(8)],
        ],[
            'current_password.required'=>'Password saat ini wajib diisi.',
            'current_password.current_password'=>'Password saat ini tidak sesuai.',
            'password.required'=>'Password baru wajib diisi.',
            'password.confirmed'=>'Konfirmasi password baru tidak sama.',
            'password.different'=>'Password baru harus berbeda dari password saat ini.',
            'password.min'=>'Password baru minimal 8 karakter.',
        ]);
        $request->user()->update(['password'=>Hash::make($validated['password'])]);
        $request->session()->regenerate();
        return redirect()->route('admin.password.edit')->with('success','Password admin berhasil diganti. Gunakan password baru pada login berikutnya.');
    }
    public function logout(Request $request): RedirectResponse {
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect()->route('home')->with('success','Anda telah keluar dari panel admin.');
    }
}
