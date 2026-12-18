let currentRoleNotifFilter = 'all';

function getRoleNotifConfig() {
    const wrapper = document.getElementById('roleNotifWrapper');
    return {
        wrapper,
        dropdownId: wrapper?.dataset.dropdownId || 'roleNotifDropdown',
        readUrl: wrapper?.dataset.readUrl || '',
        readAllUrl: wrapper?.dataset.readAllUrl || '',
    };
}

function toggleRoleNotifications() {
    const { dropdownId } = getRoleNotifConfig();
    const dropdown = document.getElementById(dropdownId);
    const button = document.getElementById('roleNotifButton');
    if (!dropdown || !button) return;

    const isHidden = dropdown.classList.contains('hidden');
    dropdown.classList.toggle('hidden', !isHidden);
    button.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
}

function closeRoleNotifications() {
    const { dropdownId } = getRoleNotifConfig();
    const dropdown = document.getElementById(dropdownId);
    const button = document.getElementById('roleNotifButton');
    if (!dropdown || !button) return;

    dropdown.classList.add('hidden');
    button.setAttribute('aria-expanded', 'false');
}

function filterRoleNotifications(filter) {
    currentRoleNotifFilter = filter;
    const tabAll = document.getElementById('notifTabAll');
    const tabUnread = document.getElementById('notifTabUnread');

    if (tabAll && tabUnread) {
        if (filter === 'unread') {
            tabUnread.classList.add('bg-emerald-50', 'text-emerald-700');
            tabUnread.classList.remove('text-slate-500', 'hover:bg-slate-100');
            tabAll.classList.remove('bg-emerald-50', 'text-emerald-700');
            tabAll.classList.add('text-slate-500', 'hover:bg-slate-100');
        } else {
            tabAll.classList.add('bg-emerald-50', 'text-emerald-700');
            tabAll.classList.remove('text-slate-500', 'hover:bg-slate-100');
            tabUnread.classList.remove('bg-emerald-50', 'text-emerald-700');
            tabUnread.classList.add('text-slate-500', 'hover:bg-slate-100');
        }
    }

    syncRoleNotificationCounts();
}

function applyRoleNotificationReadUI(itemEl) {
    if (!itemEl) return;
    itemEl.dataset.notifRead = 'true';
    itemEl.classList.remove('bg-emerald-50/45', 'hover:bg-emerald-50/80');
    itemEl.classList.add('bg-white', 'hover:bg-slate-50');

    const dot = itemEl.querySelector('.notif-dot');
    if (dot) dot.classList.add('hidden');

    const title = itemEl.querySelector('.notif-title');
    if (title) {
        title.classList.remove('font-bold', 'text-slate-900');
        title.classList.add('font-semibold', 'text-slate-700');
    }

    const action = itemEl.querySelector('.notif-read-action');
    if (action) action.remove();
}

function syncRoleNotificationCounts() {
    const items = Array.from(document.querySelectorAll('#roleNotifList .notif-item'));
    let unreadCount = 0;
    let visibleCount = 0;

    items.forEach((item) => {
        const isUnread = item.dataset.notifRead === 'false';
        if (isUnread) unreadCount++;

        const shouldShow = currentRoleNotifFilter === 'all' || isUnread;
        item.classList.toggle('hidden', !shouldShow);
        if (shouldShow) visibleCount++;
    });

    const badge = document.getElementById('notifBadgeCount');
    const headerUnread = document.getElementById('notifHeaderUnread');
    const markAllBtn = document.getElementById('markAllNotifBtn');
    const tabUnreadCount = document.getElementById('notifTabUnreadCount');
    const emptyState = document.getElementById('notifEmptyState');

    if (badge) {
        badge.textContent = unreadCount > 9 ? '9+' : String(unreadCount);
        badge.classList.toggle('hidden', unreadCount === 0);
        badge.classList.toggle('flex', unreadCount > 0);
    }

    if (headerUnread) {
        headerUnread.textContent = unreadCount + ' baru';
        headerUnread.classList.toggle('hidden', unreadCount === 0);
        headerUnread.classList.toggle('inline-flex', unreadCount > 0);
    }

    if (markAllBtn) {
        markAllBtn.classList.toggle('hidden', unreadCount === 0);
    }

    if (tabUnreadCount) {
        tabUnreadCount.textContent = String(unreadCount);
    }

    if (emptyState) {
        emptyState.classList.toggle('hidden', visibleCount > 0);
    }
}

async function markSingleRoleNotificationRead(itemEl) {
    if (!itemEl) return;
    const key = itemEl.dataset.notifKey;
    if (!key || itemEl.dataset.notifRead === 'true') return;

    applyRoleNotificationReadUI(itemEl);
    syncRoleNotificationCounts();

    const { readUrl } = getRoleNotifConfig();
    if (!readUrl) return;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    try {
        await fetch(readUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({ key }),
            keepalive: true,
        });
    } catch (e) {
        // UI already updated optimistically
    }
}

async function openRoleNotification(itemEl) {
    if (!itemEl) return;
    const url = itemEl.dataset.notifUrl;
    await markSingleRoleNotificationRead(itemEl);
    if (url) {
        window.location.href = url;
    }
}

async function markAllRoleNotificationsRead() {
    document.querySelectorAll('#roleNotifList .notif-item').forEach(applyRoleNotificationReadUI);
    syncRoleNotificationCounts();

    const { readAllUrl } = getRoleNotifConfig();
    if (!readAllUrl) return;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    try {
        await fetch(readAllUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
        });
    } catch (e) {
        // UI already updated optimistically
    }
}

document.addEventListener('click', (event) => {
    const wrapper = document.getElementById('roleNotifWrapper');
    if (wrapper && !wrapper.contains(event.target)) {
        closeRoleNotifications();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeRoleNotifications();
    }
});

window.toggleRoleNotifications = toggleRoleNotifications;
window.closeRoleNotifications = closeRoleNotifications;
window.filterRoleNotifications = filterRoleNotifications;
window.markSingleRoleNotificationRead = markSingleRoleNotificationRead;
window.openRoleNotification = openRoleNotification;
window.markAllRoleNotificationsRead = markAllRoleNotificationsRead;
