<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IotDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class IoTController extends Controller
{
    public function sync(Request $request)
    {
        $validated = $request->validate([
            'device_id' => 'required|string',
            'api_token' => 'required|string',
            'moisture' => 'required|numeric|min:0|max:100',
            'raw_value' => 'nullable|numeric',
            'pompa_air' => 'nullable|integer',
            'pompa_pest' => 'nullable|integer',
            'mode_auto' => 'nullable|integer',
        ]);

        $device = IotDevice::with('user')
            ->where('device_id', $validated['device_id'])
            ->where('api_token', $validated['api_token'])
            ->first();

        if (! $device) {
            return response()->json([
                'message' => 'Perangkat tidak sah atau token tidak cocok.',
            ], 403);
        }

        if ($device->isExpired() || ($device->user && ! $device->user->hasFeatureAccess('kontrol'))) {
            return response()->json([
                'message' => 'Masa aktif paket Premium IoT telah berakhir atau langganan petani tidak aktif.',
            ], 403);
        }

        $id = $device->device_id;

        // Simpan pembacaan terakhir & stempel waktu (Unix timestamp untuk cek status Online/Offline)
        Cache::put("iot_moisture_{$id}", (int) $validated['moisture'], now()->addMinutes(10));
        Cache::put("iot_raw_{$id}", (int) ($validated['raw_value'] ?? 0), now()->addMinutes(10));
        Cache::put("iot_last_seen_ts_{$id}", now()->timestamp, now()->addMinutes(10));
        Cache::put("iot_last_seen_str_{$id}", now()->format('H:i:s'), now()->addMinutes(10));

        // Jika Mode Otomatis aktif, sinkronkan status pompa air mengikuti logika sensor Arduino
        $modeAuto = (int) Cache::get("iot_mode_auto_{$id}", $validated['mode_auto'] ?? 1);
        if ($modeAuto === 1 && isset($validated['pompa_air'])) {
            Cache::put("iot_relay1_{$id}", (int) $validated['pompa_air'], now()->addMinutes(10));
        }

        $relayAir = (int) Cache::get("iot_relay1_{$id}", $validated['pompa_air'] ?? 0);
        if (isset($validated['pompa_pest'])) {
            Cache::put("iot_relay2_{$id}", (int) $validated['pompa_pest'], now()->addMinutes(10));
        }
        $relayPestisida = (int) Cache::get("iot_relay2_{$id}", $validated['pompa_pest'] ?? 0);

        return response()->json([
            'status' => 'ok',
            'moisture' => (int) $validated['moisture'],
            'mode_auto' => $modeAuto,
            'relay_air' => $relayAir,
            'relay_pestisida' => $relayPestisida,
        ]);
    }
}
