function openAddAccountModal() {
    const modal = document.getElementById('addAccountModal');
    if (!modal) return;
    modal.classList.add('active');
    togglePlanField();
    const nameInput = document.getElementById('account_name');
    if (nameInput) nameInput.focus();
}

function closeAddAccountModal() {
    const modal = document.getElementById('addAccountModal');
    if (!modal) return;
    modal.classList.remove('active');
}

function closeModalOnBackdrop(event) {
    if (event.target.id === 'addAccountModal') {
        closeAddAccountModal();
    }
}

function togglePlanField() {
    const roleSelect = document.getElementById('account_role');
    const planGroup = document.getElementById('planFieldGroup');
    const planSelect = document.getElementById('account_plan');
    const internalNote = document.getElementById('internalAccessNote');

    if (!roleSelect || !planGroup || !planSelect || !internalNote) return;

    const isPetani = roleSelect.value === 'petani';
    planGroup.style.display = isPetani ? 'block' : 'none';
    planSelect.disabled = !isPetani;
    internalNote.style.display = isPetani ? 'none' : 'block';
}

function toggleAdminPassword(inputId, button) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const eyeOpen = button.querySelector('.eye-open');
    const eyeClosed = button.querySelector('.eye-closed');

    if (input.type === 'password') {
        input.type = 'text';
        if (eyeOpen) eyeOpen.style.display = 'none';
        if (eyeClosed) eyeClosed.style.display = 'block';
    } else {
        input.type = 'password';
        if (eyeOpen) eyeOpen.style.display = 'block';
        if (eyeClosed) eyeClosed.style.display = 'none';
    }
}

let currentAdminNotifFilter = 'all';

function getAdminNotifUrls() {
    const wrapper = document.getElementById('adminNotifWrapper');
    return {
        readUrl: wrapper?.dataset.readUrl || '',
        readAllUrl: wrapper?.dataset.readAllUrl || '',
    };
}

function toggleAdminNotifications() {
    const dropdown = document.getElementById('adminDashboardNotifDropdown');
    const button = document.getElementById('adminNotifButton');
    if (!dropdown || !button) return;
    const isHidden = dropdown.classList.contains('hidden');
    dropdown.classList.toggle('hidden', !isHidden);
    button.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
}

function closeAdminNotifications() {
    const dropdown = document.getElementById('adminDashboardNotifDropdown');
    const button = document.getElementById('adminNotifButton');
    if (!dropdown || !button) return;
    dropdown.classList.add('hidden');
    button.setAttribute('aria-expanded', 'false');
}

function filterAdminNotifications(filter) {
    currentAdminNotifFilter = filter;
    const tabAll = document.getElementById('adminTabAll');
    const tabUnread = document.getElementById('adminTabUnread');
    if (tabAll && tabUnread) {
        tabAll.classList.toggle('active', filter === 'all');
        tabUnread.classList.toggle('active', filter === 'unread');
    }
    syncAdminNotificationCounts();
}

function applyAdminNotificationReadUI(itemEl) {
    if (!itemEl) return;
    itemEl.dataset.notifRead = 'true';
    itemEl.classList.remove('unread');
    const dot = itemEl.querySelector('.notif-item-dot');
    if (dot) dot.classList.add('hidden');
    const readBtn = itemEl.querySelector('.notif-read-btn');
    if (readBtn) readBtn.remove();
}

function syncAdminNotificationCounts() {
    const items = Array.from(document.querySelectorAll('#adminNotifList .notif-item'));
    let unreadCount = 0;
    let visibleCount = 0;

    items.forEach((item) => {
        const isUnread = item.dataset.notifRead === 'false';
        if (isUnread) unreadCount++;
        const shouldShow = currentAdminNotifFilter === 'all' || isUnread;
        item.classList.toggle('hidden', !shouldShow);
        if (shouldShow) visibleCount++;
    });

    const badge = document.getElementById('adminNotifBadge');
    const headerUnread = document.getElementById('adminNotifHeaderUnread');
    const markAllBtn = document.getElementById('adminMarkAllNotifBtn');
    const tabUnreadCount = document.getElementById('adminTabUnreadCount');
    const emptyState = document.getElementById('adminNotifEmptyState');

    if (badge) {
        badge.textContent = unreadCount > 9 ? '9+' : String(unreadCount);
        badge.classList.toggle('hidden', unreadCount === 0);
    }
    if (headerUnread) {
        headerUnread.textContent = unreadCount + ' baru';
        headerUnread.classList.toggle('hidden', unreadCount === 0);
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

async function markSingleAdminNotificationRead(itemEl) {
    if (!itemEl) return;
    const key = itemEl.dataset.notifKey;
    if (!key || itemEl.dataset.notifRead === 'true') return;

    applyAdminNotificationReadUI(itemEl);
    syncAdminNotificationCounts();

    const { readUrl } = getAdminNotifUrls();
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

async function openAdminNotification(itemEl) {
    if (!itemEl) return;
    const url = itemEl.dataset.notifUrl;
    await markSingleAdminNotificationRead(itemEl);
    if (url) {
        window.location.href = url;
    }
}

async function markAllAdminNotificationsRead() {
    document.querySelectorAll('#adminNotifList .notif-item').forEach(applyAdminNotificationReadUI);
    syncAdminNotificationCounts();

    const { readAllUrl } = getAdminNotifUrls();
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

function filterDashboardProblems(status, btn) {
    document.querySelectorAll('.problem-filters .problem-filter-btn').forEach((el) => {
        el.classList.remove('active');
    });
    if (btn) btn.classList.add('active');

    document.querySelectorAll('#dashboardProblemList .problem-card').forEach((card) => {
        const match = status === 'Semua' || card.dataset.status === status;
        card.classList.toggle('hidden', !match);
    });
}

function initializeAdminUserSearch() {
    const searchInput = document.getElementById('adminUserSearch');
    const clearButton = document.getElementById('adminUserSearchClear');
    const resetButton = document.getElementById('adminUserSearchReset');
    const emptyResetButton = document.getElementById('adminUserSearchEmptyReset');
    const visibleCount = document.getElementById('adminUserVisibleCount');
    const emptyRow = document.getElementById('adminUserSearchEmpty');
    const userRows = Array.from(document.querySelectorAll('#adminUsersTableBody tr[data-search]'));

    if (!searchInput || !clearButton || !resetButton || !emptyResetButton || !visibleCount || !emptyRow) {
        return;
    }

    function applySearch() {
        const keyword = searchInput.value.toLowerCase().trim();
        let matchingCount = 0;

        userRows.forEach((row) => {
            const matches = keyword === '' || (row.dataset.search || '').includes(keyword);

            row.classList.toggle('user-search-row-hidden', !matches);

            if (matches) {
                matchingCount++;
            }
        });

        clearButton.classList.toggle('user-search-control-hidden', keyword === '');
        resetButton.classList.toggle('user-search-control-hidden', keyword === '');
        emptyRow.classList.toggle('user-search-hidden', matchingCount > 0 || keyword === '' || userRows.length === 0);
        visibleCount.textContent = String(matchingCount);
    }

    function resetSearch() {
        searchInput.value = '';
        applySearch();
        searchInput.focus();
    }

    searchInput.addEventListener('input', applySearch);
    searchInput.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            resetSearch();
        }
    });
    clearButton.addEventListener('click', resetSearch);
    resetButton.addEventListener('click', resetSearch);
    emptyResetButton.addEventListener('click', resetSearch);
}

document.addEventListener('click', (event) => {
    const wrapper = document.getElementById('adminNotifWrapper');
    if (wrapper && !wrapper.contains(event.target)) {
        closeAdminNotifications();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeAddAccountModal();
        closeAdminNotifications();
    }
});

togglePlanField();
initializeAdminUserSearch();

window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        window.location.reload();
    }
});

window.openAddAccountModal = openAddAccountModal;
window.closeAddAccountModal = closeAddAccountModal;
window.closeModalOnBackdrop = closeModalOnBackdrop;
window.togglePlanField = togglePlanField;
window.toggleAdminPassword = toggleAdminPassword;
window.toggleAdminNotifications = toggleAdminNotifications;
window.closeAdminNotifications = closeAdminNotifications;
window.filterAdminNotifications = filterAdminNotifications;
window.markSingleAdminNotificationRead = markSingleAdminNotificationRead;
window.openAdminNotification = openAdminNotification;
window.markAllAdminNotificationsRead = markAllAdminNotificationsRead;
window.filterDashboardProblems = filterDashboardProblems;
