(() => {
    const searchInput = document.getElementById('adminUserSearch');
    const clearSearchButton = document.getElementById('adminUserSearchClear');
    const resetSearchButton = document.getElementById('adminUserSearchReset');
    const emptyResetButton = document.getElementById('adminUserEmptyReset');
    const visibleCount = document.getElementById('adminUserVisibleCount');
    const emptyStateRow = document.getElementById('adminUserEmptyRow');
    const userRows = Array.from(document.querySelectorAll('#adminUserTableBody tr[data-search]'));

    if (!searchInput) {
        return;
    }

    function applySearch() {
        const keyword = searchInput.value.toLowerCase().trim();
        const hasKeyword = keyword !== '';
        let matchingCount = 0;

        clearSearchButton.classList.toggle('hidden', !hasKeyword);
        resetSearchButton.classList.toggle('hidden', !hasKeyword);

        userRows.forEach((row) => {
            const matches = !hasKeyword || (row.dataset.search || '').includes(keyword);

            row.classList.toggle('hidden', !matches);

            if (matches) {
                matchingCount++;
            }
        });

        visibleCount.textContent = matchingCount;
        emptyStateRow.classList.toggle('hidden', matchingCount > 0);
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
    clearSearchButton.addEventListener('click', resetSearch);
    resetSearchButton.addEventListener('click', resetSearch);
    emptyResetButton.addEventListener('click', resetSearch);
})();
