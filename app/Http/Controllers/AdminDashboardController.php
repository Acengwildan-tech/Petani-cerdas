<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesRoleNotifications;
use App\Models\IotDevice;
use App\Models\IotProblem;
use App\Models\User;
use App\Services\RoleNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    use HandlesRoleNotifications;

    public function __construct(
        private readonly RoleNotificationService $notificationService
    ) {
    }
    public function index()
    {
        $this->ensureAdmin();

        if (Schema::hasColumn('users', 'plan_expires_at')) {
            User::where('role', 'petani')
                ->whereNotNull('plan_expires_at')
                ->where('plan_expires_at', '<', now())
                ->where('status', 'Aktif')
                ->update(['status' => 'Non-Aktif']);
        }

        $users = User::orderByRaw('CASE WHEN id = ? THEN 0 ELSE 1 END', [Auth::id()])
            ->orderBy('id')
            ->get();

        $iotProblems = $this->getIotProblems();
        $pendingProblemsCount = $iotProblems->where('status', 'Menunggu')->count();

        $activeIotDevices = Schema::hasTable('iot_devices')
            ? IotDevice::with('user')
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                })
                ->where(function ($q) {
                    $q->whereNull('user_id')
                        ->orWhereHas('user', fn ($u) => $u->whereIn('plan', ['iot', 'pro']));
                })
                ->orderBy('id')
                ->get()
            : collect();

        $petaniList = $users->where('role', 'petani')->values();

        return view('admin.dashboard', compact('users', 'iotProblems', 'pendingProblemsCount', 'activeIotDevices', 'petaniList'));
    }

    public function log()
    {
        $this->ensureAdmin();

        $iotProblems = $this->getIotProblems();
        $pendingProblemsCount = $iotProblems->where('status', 'Menunggu')->count();

        return view('admin.log', compact('iotProblems', 'pendingProblemsCount'));
    }

    public function updateIotProblem(Request $request, IotProblem $iotProblem)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'status' => ['required', 'in:Menunggu,Diproses,Selesai'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status penanganan wajib dipilih.',
            'status.in' => 'Status penanganan tidak valid.',
        ]);

        $iotProblem->update([
            'status' => $validated['status'],
            'catatan_admin' => ($note = trim((string) ($validated['catatan_admin'] ?? ''))) !== '' ? $note : null,
            'resolved_at' => $validated['status'] === 'Selesai' ? now() : null,
        ]);

        return back()->with('success', 'Status laporan masalah IoT dari ' . ($iotProblem->user->name ?? 'Petani') . ' berhasil diperbarui.');
    }

    public function destroyIotProblem(IotProblem $iotProblem)
    {
        $this->ensureAdmin();

        $iotProblem->delete();

        return back()->with('success', 'Laporan masalah IoT berhasil dihapus.');
    }

    private function getIotProblems()
    {
        if (! Schema::hasTable('iot_problems')) {
            return collect();
        }

        return IotProblem::with('user')
            ->latest('created_at')
            ->get();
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

        $isPaidPlan = in_array($validated['plan'], ['basic', 'iot', 'pro'], true);

        $user->update([
            'plan' => $validated['plan'],
            'plan_expires_at' => $isPaidPlan ? now()->addMonth() : null,
            'status' => 'Aktif',
        ]);

        if (Schema::hasTable('iot_devices')) {
            $device = IotDevice::where('user_id', $user->id)->first();
            if (in_array($validated['plan'], ['iot', 'pro'], true)) {
                if ($device) {
                    $device->update(['expires_at' => now()->addMonth()]);
                } else {
                    IotDevice::create([
                        'user_id' => $user->id,
                        'device_id' => $this->generateNextDeviceCode(),
                        'api_token' => Str::random(64),
                        'name' => 'NodeMCU ESP8266 (' . $user->name . ')',
                        'expires_at' => now()->addMonth(),
                    ]);
                }
            } elseif ($device) {
                $device->update(['expires_at' => now()->subMinute()]);
            }
        }

        return redirect()
            ->route('admin.dashboard', ['halaman' => 'pengguna'])
            ->with('success', 'Paket langganan ' . $user->name . ' berhasil diperbarui.');
    }

    public function storeIotDevice(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'device_id' => ['nullable', 'string', 'max:64', 'unique:iot_devices,device_id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'name' => ['nullable', 'string', 'max:100'],
        ], [
            'device_id.unique' => 'Kode perangkat IoT sudah digunakan.',
        ]);

        $deviceId = ! empty($validated['device_id'])
            ? strtoupper(trim($validated['device_id']))
            : $this->generateNextDeviceCode();

        if (! empty($validated['user_id'])) {
            IotDevice::where('user_id', $validated['user_id'])->update(['user_id' => null]);
        }

        $device = IotDevice::create([
            'user_id' => $validated['user_id'] ?? null,
            'device_id' => $deviceId,
            'api_token' => Str::random(64),
            'name' => $validated['name'] ?: 'NodeMCU ESP8266',
            'expires_at' => now()->addMonth(),
        ]);

        return redirect()
            ->route('admin.dashboard', ['halaman' => 'hardware'])
            ->with('success', 'Kode perangkat IoT ' . $device->device_id . ' berhasil dibuat (berlaku 1 bulan).');
    }

    public function destroyIotDevice(IotDevice $iotDevice)
    {
        $this->ensureAdmin();

        $code = $iotDevice->device_id;
        $iotDevice->delete();

        return redirect()
            ->route('admin.dashboard', ['halaman' => 'hardware'])
            ->with('success', 'Kode perangkat IoT ' . $code . ' berhasil dihapus.');
    }

    private function generateNextDeviceCode(): string
    {
        $num = IotDevice::count() + 1;
        do {
            $code = 'PC-' . str_pad((string) $num, 2, '0', STR_PAD_LEFT);
            $num++;
        } while (IotDevice::where('device_id', $code)->exists());

        return $code;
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

    public function notifications()
    {
        $this->ensureAdmin();

        return $this->handleNotificationsIndex($this->notificationService);
    }

    public function markNotificationRead(Request $request)
    {
        $this->ensureAdmin();

        return $this->handleMarkNotificationRead($request, $this->notificationService);
    }

    public function markAllNotificationsRead(Request $request)
    {
        $this->ensureAdmin();

        return $this->handleMarkAllNotificationsRead($request, $this->notificationService);
    }

    private function ensureAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin.');
        }
    }
}
