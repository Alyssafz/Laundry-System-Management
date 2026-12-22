<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginForm() { return view('auth', ['daftar' => false]); }
    public function registerForm() { return view('auth', ['daftar' => true]); }

    public function login(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required', 'role' => 'required|in:admin,karyawan']);
        if (!Auth::attempt($data)) {
            return back()->withErrors(['email' => 'Email, password, atau pilihan masuk salah.'])->onlyInput('email');
        }
        $r->session()->regenerate(); // cegah session fixation
        return redirect()->intended('/');
    }

    public function register(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);
        Auth::login(User::create($data)); // password otomatis di-hash oleh model User
        $r->session()->regenerate();
        return redirect('/');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/login');
    }
}
