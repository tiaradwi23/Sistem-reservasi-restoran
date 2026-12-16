<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
class AuthController extends Controller
{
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
        // Cast `hashed` pada model User yang meng-hash password baru.
        $request->user()->update(['password'=>$validated['password']]);
        $request->session()->regenerate();
        return redirect()->route('admin.password.edit')->with('success','Password admin berhasil diganti. Gunakan password baru pada login berikutnya.');
    }
    public function logout(Request $request): RedirectResponse {
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect()->route('home')->with('success','Anda telah keluar dari panel admin.');
    }
}
