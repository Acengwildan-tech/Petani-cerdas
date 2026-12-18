<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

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

    public function showRegister()
    {
        return redirect()->route('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required',
        ], [
            'email.required' => 'Email atau Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = trim((string) $request->input('email'));
        $isEmail = filter_var($loginInput, FILTER_VALIDATE_EMAIL) !== false;
        $loginField = $isEmail ? 'email' : 'username';

        $credentials = [
            $loginField => strtolower($loginInput),
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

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
        $request->merge([
            'username' => strtolower(trim((string) $request->input('username'))),
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validator = Validator::make($request->all(), [
            'username' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-zA-Z0-9._@-]+$/',
                'unique:users,username',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => 'required|min:4',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah dipakai, silakan gunakan nama lain.',
            'username.regex' => 'Username hanya boleh berisi huruf, angka, titik, garis bawah, tanda hubung, atau @.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email sudah terdaftar, silakan gunakan email lain atau langsung login.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 4 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('login')
                ->withErrors($validator)
                ->withInput()
                ->with('form_type', 'register');
        }

        $validated = $validator->validated();
        $username = trim($validated['username']);
        $email = strtolower(trim($validated['email']));

        $user = User::create([
            'name' => $username,
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($validated['password']),
            'role' => 'petani',
            'plan' => 'free',
            'status' => 'Aktif',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('petani.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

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
