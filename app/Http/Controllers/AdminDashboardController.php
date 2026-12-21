<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesRoleNotifications;
use App\Models\IotDevice;
use App\Models\IotProblem;
use App\Models\LogPemeliharaan;
use App\Models\User;
use App\Services\DatabaseMaintenanceService;
use App\Services\RoleNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class AdminDashboardController extends Controller
{
    use HandlesRoleNotifications;

    public function __construct(
        private readonly RoleNotificationService $notificationService,
        private readonly DatabaseMaintenanceService $databaseMaintenance
    ) {}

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
        $databaseSummary = [];
        $maintenanceLogs = collect();
        $petaniList = collect();
        $activeIotDevices = collect();

        if (request()->query('halaman') === 'log') {
            $databaseSummary = $this->databaseMaintenance->overview();
            $maintenanceLogs = Schema::hasTable('log_pemeliharaan')
                ? LogPemeliharaan::with('admin')->latest('created_at')->take(8)->get()
                : collect();
        }

        if (request()->query('halaman') === 'hardware' && Schema::hasTable('iot_devices')) {
            $petaniList = User::where('role', 'petani')->orderBy('name')->get();

            // Sinkronisasi otomatis: petani paket iot/pro yang belum punya kode IoT
            $premiumUsers = $petaniList->whereIn('plan', ['iot', 'pro']);
            foreach ($premiumUsers as $pUser) {
                $existing = IotDevice::where('user_id', $pUser->id)->first();
                if (! $existing) {
                    IotDevice::create([
                        'user_id' => $pUser->id,
                        'device_id' => $this->generateNextDeviceCode(),
                        'api_token' => Str::random(64),
                        'name' => 'NodeMCU ESP8266 (' . $pUser->name . ')',
                        'expires_at' => $pUser->plan_expires_at ?? now()->addMonth(),
                    ]);
                }
            }

            $activeIotDevices = IotDevice::with('user')
                ->where(function ($query) {
                    $query->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                })
                ->where(function ($query) {
                    $query->whereNull('user_id')
                        ->orWhereHas('user', function ($u) {
                            $u->whereIn('plan', ['iot', 'pro']);
                        });
                })
                ->latest('id')
                ->get();
        }

        return view('admin.dashboard', compact(
            'users',
            'iotProblems',
            'pendingProblemsCount',
            'databaseSummary',
            'maintenanceLogs',
            'petaniList',
            'activeIotDevices'
        ));
    }

    public function log()
    {
        $this->ensureAdmin();

        $iotProblems = $this->getIotProblems();
        $pendingProblemsCount = $iotProblems->where('status', 'Menunggu')->count();
        $databaseSummary = $this->databaseMaintenance->overview();
        $maintenanceLogs = Schema::hasTable('log_pemeliharaan')
            ? LogPemeliharaan::with('admin')->latest('created_at')->take(8)->get()
            : collect();

        return view('admin.log', compact(
            'iotProblems',
            'pendingProblemsCount',
            'databaseSummary',
            'maintenanceLogs'
        ));
    }

    public function backupDatabase(): BinaryFileResponse|RedirectResponse
    {
        $this->ensureAdmin();

        try {
            $backup = $this->databaseMaintenance->createBackup();
            $this->recordMaintenance(
                'Cadangan basis data',
                'Cadangan SQL berhasil dibuat: '.$backup['filename'],
                'Berhasil'
            );

            return response()->download($backup['path'], $backup['filename'], [
                'Content-Type' => 'application/sql; charset=UTF-8',
            ]);
        } catch (Throwable $exception) {
            Log::error('Pencadangan basis data gagal.', [
                'admin_id' => Auth::id(),
                'exception' => $exception,
            ]);
            $this->recordMaintenance(
                'Cadangan basis data',
                'Pencadangan SQL gagal. Periksa log aplikasi untuk detail.',
                'Gagal'
            );

            return back()->with('error', 'Cadangan basis data gagal dibuat. Periksa konfigurasi dan log aplikasi.');
        }
    }

    public function cleanOldLogs(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'days' => ['required', 'integer', 'in:30,60,90'],
        ], [
            'days.required' => 'Rentang hari wajib dipilih.',
            'days.in' => 'Rentang hari yang dipilih tidak tersedia.',
        ]);

        try {
            $days = (int) $validated['days'];
            $deletedRows = DB::transaction(function () use ($days): int {
                $deletedRows = $this->databaseMaintenance->cleanOldLogs($days);
                $description = $deletedRows.' baris log lebih lama dari '.$days.' hari dihapus.';
                $this->recordMaintenance('Pembersihan log lama', $description, 'Berhasil');

                return $deletedRows;
            });
            $description = $deletedRows.' baris log lebih lama dari '.$days.' hari dihapus.';

            return back()->with('success', $description);
        } catch (Throwable $exception) {
            Log::error('Pembersihan log lama gagal.', [
                'admin_id' => Auth::id(),
                'exception' => $exception,
            ]);
            $this->recordMaintenance(
                'Pembersihan log lama',
                'Pembersihan log gagal. Periksa log aplikasi untuk detail.',
                'Gagal'
            );

            return back()->with('error', 'Pembersihan log gagal. Tidak ada data yang dihapus jika tabel log tidak tersedia.');
        }
    }

    public function clearSystemCache(): RedirectResponse
    {
        $this->ensureAdmin();

        try {
            foreach (['view:clear', 'route:clear', 'config:clear'] as $command) {
                if (Artisan::call($command) !== 0) {
                    throw new RuntimeException('Perintah '.$command.' gagal dijalankan.');
                }
            }

            $description = 'Cache tampilan, route, dan konfigurasi berhasil dibersihkan. Cache data IoT tetap dipertahankan.';
            $this->recordMaintenance('Pembersihan cache sistem', $description, 'Berhasil');

            return back()->with('success', $description);
        } catch (Throwable $exception) {
            Log::error('Pembersihan cache sistem gagal.', [
                'admin_id' => Auth::id(),
                'exception' => $exception,
            ]);
            $this->recordMaintenance(
                'Pembersihan cache sistem',
                'Pembersihan cache gagal. Periksa log aplikasi untuk detail.',
                'Gagal'
            );

            return back()->with('error', 'Pembersihan cache sistem gagal. Periksa log aplikasi untuk detail.');
        }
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

        return back()->with('success', 'Status laporan masalah IoT dari '.($iotProblem->user->name ?? 'Petani').' berhasil diperbarui.');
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
            && ! User::where('email', $validated['username'])->exists()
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
            ->with('success', 'Akun baru untuk '.$user->name.' berhasil ditambahkan.');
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
            ->with('success', 'Paket langganan '.$user->name.' berhasil diperbarui.');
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
            ->with('success', 'Akun '.$nama.' berhasil dihapus.');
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
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin.');
        }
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
            'name' => ! empty($validated['name']) ? $validated['name'] : 'NodeMCU ESP8266',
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

    private function recordMaintenance(string $action, string $description, string $status): void
    {
        if (! Schema::hasTable('log_pemeliharaan')) {
            throw new RuntimeException('Tabel riwayat pemeliharaan belum tersedia. Jalankan migrasi basis data.');
        }

        LogPemeliharaan::create([
            'admin_id' => Auth::id(),
            'jenis_aksi' => $action,
            'keterangan' => $description,
            'status' => $status,
        ]);
    }
}