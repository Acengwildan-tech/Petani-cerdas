(() => {
    const searchInput = document.getElementById('searchInput');
    const clearSearchBtn = document.getElementById('clearSearchBtn');
    const statusFilter = document.getElementById('statusFilter');
    const komoditasFilter = document.getElementById('komoditasFilter');
    const resetFilterBtn = document.getElementById('resetFilterBtn');
    const emptyResetBtn = document.getElementById('emptyResetBtn');
    const visibleCountEl = document.getElementById('visibleCount');
    const emptyStateRow = document.getElementById('emptyStateRow');
    const emptyStateText = document.getElementById('emptyStateText');
    const emptyStateSub = document.getElementById('emptyStateSub');
    const dataRows = Array.from(document.querySelectorAll('#lahanTableBody tr[data-search]'));

    if (!searchInput) return;

    function applyFilters() {
        const keyword = searchInput.value.toLowerCase().trim();
        const selectedStatus = statusFilter.value;
        const selectedKomoditas = komoditasFilter.value;
        const hasActiveFilter = keyword !== '' || selectedStatus !== '' || selectedKomoditas !== '';

        clearSearchBtn.classList.toggle('hidden', searchInput.value === '');
        resetFilterBtn.classList.toggle('hidden', !hasActiveFilter);

        let visibleCount = 0;

        dataRows.forEach((row) => {
            const searchText = row.dataset.search || '';
            const rowStatus = row.dataset.status || '';
            const rowKomoditas = row.dataset.komoditas || '';

            const matchKeyword = keyword === '' || searchText.includes(keyword);
            const matchStatus = selectedStatus === '' || rowStatus === selectedStatus;
            const matchKomoditas = selectedKomoditas === '' || rowKomoditas === selectedKomoditas;

            const isMatch = matchKeyword && matchStatus && matchKomoditas;
            row.classList.toggle('hidden', !isMatch);

            if (isMatch) visibleCount++;
        });

        visibleCountEl.textContent = visibleCount;

        if (visibleCount === 0) {
            emptyStateRow.classList.remove('hidden');
            if (dataRows.length === 0) {
                emptyStateText.textContent = 'Belum ada data lahan binaan.';
                emptyStateSub.textContent = 'Data lahan milik petani binaan akan otomatis tampil di sini.';
                emptyResetBtn.classList.add('hidden');
            } else {
                emptyStateText.textContent = 'Data petani atau blok lahan tidak ditemukan.';
                emptyStateSub.textContent = 'Coba ubah kata kunci pencarian atau pilih ulang filter.';
                emptyResetBtn.classList.remove('hidden');
            }
        } else {
            emptyStateRow.classList.add('hidden');
        }
    }

    function resetFilters() {
        searchInput.value = '';
        statusFilter.value = '';
        komoditasFilter.value = '';
        applyFilters();
        searchInput.focus();
    }

    searchInput.addEventListener('input', applyFilters);
    statusFilter.addEventListener('change', applyFilters);
    komoditasFilter.addEventListener('change', applyFilters);
    clearSearchBtn.addEventListener('click', () => {
        searchInput.value = '';
        applyFilters();
        searchInput.focus();
    });
    resetFilterBtn.addEventListener('click', resetFilters);
    emptyResetBtn.addEventListener('click', resetFilters);
    searchInput.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            searchInput.value = '';
            applyFilters();
        }
    });
})();
