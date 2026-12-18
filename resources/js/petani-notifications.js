let currentNotifFilter = 'all';

function getPetaniNotifConfig() {
    const wrapper = document.getElementById('petaniNotifWrapper');
    return {
        readUrl: wrapper?.dataset.readUrl || '',
        readAllUrl: wrapper?.dataset.readAllUrl || '',
    };
}

function togglePetaniNotifications() {
    const dropdown = document.getElementById('petaniNotifDropdown');
    const button = document.getElementById('petaniNotifButton');
    if (!dropdown || !button) return;

    const isHidden = dropdown.classList.contains('hidden');
    dropdown.classList.toggle('hidden', !isHidden);
    button.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
}

function closePetaniNotifications() {
    const dropdown = document.getElementById('petaniNotifDropdown');
    const button = document.getElementById('petaniNotifButton');
    if (!dropdown || !button) return;

    dropdown.classList.add('hidden');
    button.setAttribute('aria-expanded', 'false');
}

function filterPetaniNotifications(filter) {
    currentNotifFilter = filter;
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

    syncNotificationEmptyAndCounts();
}

function applyNotificationReadUI(itemEl) {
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

function syncNotificationEmptyAndCounts() {
    const items = Array.from(document.querySelectorAll('#petaniNotifList .notif-item'));
    let unreadCount = 0;
    let visibleCount = 0;

    items.forEach((item) => {
        const isUnread = item.dataset.notifRead === 'false';
        if (isUnread) unreadCount++;

        const shouldShow = currentNotifFilter === 'all' || isUnread;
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

async function markSinglePetaniNotificationRead(itemEl) {
    if (!itemEl) return;
    const key = itemEl.dataset.notifKey;
    if (!key || itemEl.dataset.notifRead === 'true') return;

    applyNotificationReadUI(itemEl);
    syncNotificationEmptyAndCounts();

    const { readUrl } = getPetaniNotifConfig();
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

async function openPetaniNotification(itemEl) {
    if (!itemEl) return;
    const url = itemEl.dataset.notifUrl;
    await markSinglePetaniNotificationRead(itemEl);
    if (url) {
        window.location.href = url;
    }
}

async function markAllPetaniNotificationsRead() {
    document.querySelectorAll('#petaniNotifList .notif-item').forEach(applyNotificationReadUI);
    syncNotificationEmptyAndCounts();

    const { readAllUrl } = getPetaniNotifConfig();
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
    const wrapper = document.getElementById('petaniNotifWrapper');
    if (wrapper && !wrapper.contains(event.target)) {
        closePetaniNotifications();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closePetaniNotifications();
    }
});

window.togglePetaniNotifications = togglePetaniNotifications;
window.closePetaniNotifications = closePetaniNotifications;
window.filterPetaniNotifications = filterPetaniNotifications;
window.markSinglePetaniNotificationRead = markSinglePetaniNotificationRead;
window.openPetaniNotification = openPetaniNotification;
window.markAllPetaniNotificationsRead = markAllPetaniNotificationsRead;
