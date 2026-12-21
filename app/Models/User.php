<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'plan',
        'plan_expires_at',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'plan_expires_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function iotDevice(): HasOne
    {
        return $this->hasOne(IotDevice::class);
    }

    public function isTrialExpired(): bool
    {
        if ($this->role !== 'petani' || $this->plan !== 'free' || ! $this->created_at) {
            return false;
        }

        return $this->created_at->copy()->addDays(7)->isPast();
    }

    public function trialDaysRemaining(): int
    {
        if ($this->plan !== 'free' || ! $this->created_at) {
            return 0;
        }

        $days = (int) now()->startOfDay()->diffInDays($this->created_at->copy()->addDays(7)->startOfDay(), false);

        return max(0, $days);
    }

    public function hasFeatureAccess(string $feature): bool
    {
        if ($this->role !== 'petani') {
            return true;
        }

        if ($feature === 'paket') {
            return true;
        }

        if ($this->isTrialExpired()) {
            return false;
        }

        return match ($this->plan) {
            'iot', 'pro' => true,
            'basic' => in_array($feature, ['dashboard', 'jadwal', 'laporan'], true),
            default => in_array($feature, ['dashboard', 'jadwal'], true),
        };
    }

    public function planLabel(): string
    {
        if ($this->plan === 'free') {
            return $this->isTrialExpired()
                ? 'Trial Habis (Kedaluwarsa)'
                : 'Gratis Trial (Sisa ' . $this->trialDaysRemaining() . ' hari)';
        }

        $base = match ($this->plan) {
            'basic' => 'Premium Basic',
            'iot', 'pro' => 'Premium IoT',
            default => 'Gratis Trial',
        };

        if ($this->plan_expires_at) {
            if ($this->plan_expires_at->isPast()) {
                return $base . ' (Kedaluwarsa)';
            }

            $days = max(0, (int) now()->startOfDay()->diffInDays($this->plan_expires_at->copy()->startOfDay(), false));
            return $base . ' (Sisa ' . $days . ' hari)';
        }

        return $base;
    }
}
