<?php

namespace App\Http\Controllers\Concerns;

use App\Services\RoleNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

trait HandlesRoleNotifications
{
    protected function handleNotificationsIndex(RoleNotificationService $service)
    {
        return response()->json(
            $service->getNotificationsFor(Auth::user())
        );
    }

    protected function handleMarkNotificationRead(Request $request, RoleNotificationService $service)
    {
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:120'],
        ]);

        $user = Auth::user();
        $service->markAsRead($user, $validated['key']);
        $data = $service->getNotificationsFor($user);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'unread_count' => $data['unread_count'],
            ]);
        }

        return back();
    }

    protected function handleMarkAllNotificationsRead(Request $request, RoleNotificationService $service)
    {
        $user = Auth::user();
        $service->markAllAsRead($user);
        $data = $service->getNotificationsFor($user);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'unread_count' => $data['unread_count'],
            ]);
        }

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
