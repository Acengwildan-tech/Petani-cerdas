@php
    $notifItems = $items ?? [];
    $notifUnread = (int) ($unreadCount ?? 0);
    $dropdownId = $dropdownId ?? 'roleNotifDropdown';
    $emptyDescription = $emptyText ?? 'Semua aktivitas dan pemberitahuan terbaru sudah terbaca.';
@endphp

<div
    class="relative"
    id="roleNotifWrapper"
    data-dropdown-id="{{ $dropdownId }}"
    data-read-url="{{ $readUrl }}"
    data-read-all-url="{{ $readAllUrl }}"
>
    <button
        type="button"
        id="roleNotifButton"
        onclick="toggleRoleNotifications()"
        aria-expanded="false"
        aria-controls="{{ $dropdownId }}"
        class="relative p-1.5 sm:p-2 text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition cursor-pointer"
        title="Notifikasi"
    >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        <span
            id="notifBadgeCount"
            class="{{ $notifUnread > 0 ? 'flex' : 'hidden' }} absolute -top-0.5 -right-0.5 min-w-[16px] h-4 px-1 rounded-full bg-emerald-600 text-white text-[9px] font-bold items-center justify-center ring-2 ring-white"
        >
            {{ $notifUnread > 9 ? '9+' : $notifUnread }}
        </span>
    </button>

    <div
        id="{{ $dropdownId }}"
        class="hidden fixed left-4 right-4 top-16 sm:absolute sm:left-auto sm:right-0 sm:top-full sm:mt-2 sm:w-96 bg-white rounded-2xl border border-slate-200 shadow-xl z-50 overflow-hidden"
    >
        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-2 bg-slate-50/70">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-900">Notifikasi</span>
                <span
                    id="notifHeaderUnread"
                    class="{{ $notifUnread > 0 ? 'inline-flex' : 'hidden' }} px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold"
                >
                    {{ $notifUnread }} baru
                </span>
            </div>

            <button
                type="button"
                id="markAllNotifBtn"
                onclick="markAllRoleNotificationsRead()"
                class="{{ $notifUnread > 0 ? '' : 'hidden' }} text-[11px] font-semibold text-emerald-700 hover:text-emerald-800 hover:underline cursor-pointer"
            >
                Tandai semua dibaca
            </button>
        </div>

        <div class="px-4 py-2 border-b border-slate-100 flex items-center gap-1.5 bg-white">
            <button
                type="button"
                id="notifTabAll"
                onclick="filterRoleNotifications('all')"
                class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-emerald-50 text-emerald-700 transition cursor-pointer"
            >
                Semua ({{ count($notifItems) }})
            </button>
            <button
                type="button"
                id="notifTabUnread"
                onclick="filterRoleNotifications('unread')"
                class="px-2.5 py-1 rounded-lg text-[11px] font-semibold text-slate-500 hover:bg-slate-100 transition cursor-pointer"
            >
                Belum Dibaca (<span id="notifTabUnreadCount">{{ $notifUnread }}</span>)
            </button>
        </div>

        <div id="roleNotifList" class="max-h-80 overflow-y-auto divide-y divide-slate-100">
            @foreach ($notifItems as $item)
                @php
                    $isUnread = ! ($item['is_read'] ?? false);
                    $type = $item['type'] ?? 'rekomendasi';
                    $iconWrapperClass = match ($type) {
                        'panen' => 'bg-amber-100 text-amber-700',
                        'pupuk' => 'bg-blue-100 text-blue-700',
                        'user' => 'bg-sky-100 text-sky-700',
                        'paket_urgent' => 'bg-red-100 text-red-700',
                        'paket' => 'bg-amber-100 text-amber-700',
                        default => 'bg-emerald-100 text-emerald-700',
                    };
                    $badgeClass = match ($type) {
                        'panen' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                        'pupuk' => 'bg-blue-50 text-blue-700 border-blue-200/80',
                        'user' => 'bg-sky-50 text-sky-700 border-sky-200/80',
                        'paket_urgent' => 'bg-red-50 text-red-700 border-red-200/80',
                        'paket' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                        default => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                    };
                @endphp
                <div
                    class="notif-item group px-4 py-3 transition cursor-pointer {{ $isUnread ? 'bg-emerald-50/45 hover:bg-emerald-50/80' : 'bg-white hover:bg-slate-50' }}"
                    data-notif-key="{{ $item['key'] }}"
                    data-notif-read="{{ $isUnread ? 'false' : 'true' }}"
                    data-notif-url="{{ $item['url'] }}"
                    onclick="openRoleNotification(this)"
                >
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl {{ $iconWrapperClass }} flex items-center justify-center shrink-0 mt-0.5">
                            @if ($type === 'panen')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            @elseif ($type === 'pupuk')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            @elseif ($type === 'user')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            @elseif ($type === 'paket_urgent' || $type === 'paket')
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                            @else
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="px-1.5 py-0.5 rounded border {{ $badgeClass }} text-[10px] font-bold">
                                    {{ $item['badge'] ?? 'Info' }}
                                </span>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <span class="text-[10px] text-slate-400">{{ $item['time'] ?? '' }}</span>
                                    <span class="notif-dot {{ $isUnread ? 'inline-block' : 'hidden' }} w-2 h-2 rounded-full bg-emerald-500"></span>
                                </div>
                            </div>

                            <p class="notif-title text-xs {{ $isUnread ? 'font-bold text-slate-900' : 'font-semibold text-slate-700' }} leading-snug">
                                {{ $item['title'] }}
                            </p>
                            <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                {{ $item['message'] }}
                            </p>

                            @if ($isUnread)
                                <div class="notif-read-action mt-1.5">
                                    <button
                                        type="button"
                                        onclick="event.stopPropagation(); markSingleRoleNotificationRead(this.closest('.notif-item'))"
                                        class="text-[10px] font-semibold text-emerald-700 hover:underline cursor-pointer"
                                    >
                                        Tandai dibaca
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            <div id="notifEmptyState" class="{{ count($notifItems) > 0 ? 'hidden' : '' }} px-5 py-8 text-center">
                <p class="text-xs font-semibold text-slate-600">Tidak ada notifikasi</p>
                <p class="text-[11px] text-slate-400 mt-1">{{ $emptyDescription }}</p>
            </div>
        </div>

        @if (! empty($footerLeftUrl) || ! empty($footerRightUrl))
            <div class="px-4 py-2.5 border-t border-slate-100 bg-slate-50/70 flex items-center justify-between text-[11px]">
                @if (! empty($footerLeftUrl))
                    <a href="{{ $footerLeftUrl }}" class="font-semibold text-slate-600 hover:text-emerald-700 transition">
                        {{ $footerLeftLabel ?? 'Lihat Detail' }}
                    </a>
                @else
                    <span></span>
                @endif
                @if (! empty($footerRightUrl))
                    <a href="{{ $footerRightUrl }}" class="font-semibold text-emerald-700 hover:underline transition">
                        {{ $footerRightLabel ?? 'Buka Halaman →' }}
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>

@once
    @vite(['resources/js/notification-dropdown.js'])
@endonce
