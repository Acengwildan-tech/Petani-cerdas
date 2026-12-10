<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $this->ensureAdmin();

        $users = User::orderByRaw('CASE WHEN id = ? THEN 0 ELSE 1 END', [Auth::id()])
            ->orderBy('id')
            ->get();

        return view('admin.dashboard', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $this->ensureAdmin();

        $request->merge([
            'username' => strtolower(trim((string) $request->input('username'))),
            'email' => ($email = strtolower(trim((string) $request->input('email')))) !== '' ? $email : null,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-zA-Z0-9._@-]+$/',
                'unique:users,username',
            ],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:4'],
            'role' => ['required', 'in:petani,penyuluh,admin'],
            'plan' => ['nullable', 'in:free,basic,pro,iot'],
            'status' => ['required', 'in:Aktif,Non-Aktif'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.regex' => 'Username hanya boleh berisi huruf, angka, titik, garis bawah, tanda hubung, atau @.',
            'username.unique' => 'Username sudah digunakan oleh akun lain.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 4 karakter.',
            'role.required' => 'Peran akun wajib dipilih.',
            'role.in' => 'Peran akun tidak valid.',
            'plan.in' => 'Paket langganan tidak valid.',
            'status.required' => 'Status akun wajib dipilih.',
            'status.in' => 'Status akun tidak valid.',
        ]);

        $plan = match ($validated['role']) {
            'admin' => 'iot',
            'penyuluh' => 'pro',
            default => $validated['plan'] ?? 'free',
        };

        $resolvedEmail = $validated['email'];
        if (
            $resolvedEmail === null
            && filter_var($validated['username'], FILTER_VALIDATE_EMAIL)
            && !User::where('email', $validated['username'])->exists()
        ) {
            $resolvedEmail = $validated['username'];
        }

        $user = User::create([
            'name' => trim($validated['name']),
            'username' => $validated['username'],
            'email' => $resolvedEmail,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'plan' => $plan,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.dashboard', ['halaman' => 'pengguna'])
            ->with('success', 'Akun baru untuk ' . $user->name . ' berhasil ditambahkan.');
    }

    public function updateUserPlan(Request $request, User $user)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'plan' => ['required', 'in:free,basic,pro,iot'],
        ]);

        $user->update([
            'plan' => $validated['plan'],
        ]);

        return redirect()
            ->route('admin.dashboard', ['halaman' => 'pengguna'])
            ->with('success', 'Paket langganan ' . $user->name . ' berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        $this->ensureAdmin();

        if ($user->id === Auth::id()) {
            return redirect()
                ->route('admin.dashboard', ['halaman' => 'pengguna'])
                ->with('error', 'Akun yang sedang login tidak dapat dihapus.');
        }

        $nama = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.dashboard', ['halaman' => 'pengguna'])
            ->with('success', 'Akun ' . $nama . ' berhasil dihapus.');
    }

    private function ensureAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin.');
        }
    }
}
