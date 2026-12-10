<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required',
        ]);

        $loginField = User::where('username',$request->email)->exists()
            ? 'username'
            : 'email';

        $credentials = [
            $loginField =>$request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {$user = Auth::user();

            if ($user->status !== 'Aktif') {
                Auth::logout();
                return back()->with('error', 'Akun Anda dinonaktifkan oleh Admin.');
            }

            $request->session()->regenerate();

            return $this->redirectByRole($user->role);
        }

        return back()
            ->with('error', 'Username/Email atau password salah!')
            ->onlyInput('email');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-zA-Z0-9._-]+@petanicerdas\.id$/',
                'unique:users,username',
            ],
            'password' => 'required|min:4',
        ], [
            'username.regex' => 'Username harus menggunakan format nama@petanicerdas.id (contoh: dedi@petanicerdas.id).',
            'username.unique' => 'Username sudah dipakai, silakan gunakan nama lain.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => strtolower($request->username),
            'email' => strtolower($request->username),
            'password' => Hash::make($request->password),
            'role' => 'petani',
            'plan' => 'free',
            'status' => 'Aktif',
        ]);

        Auth::login($user);$request->session()->regenerate();

        return redirect()->route('petani.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();$request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'penyuluh' => redirect()->route('penyuluh.dashboard'),
            default => redirect()->route('petani.dashboard'),
        };
    }
}