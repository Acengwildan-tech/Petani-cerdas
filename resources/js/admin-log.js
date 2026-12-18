function filterAdminProblems(status, btn) {
    document.querySelectorAll('.problem-filter-btn').forEach((el) => {
        el.classList.remove('bg-emerald-600', 'text-white');
        el.classList.add('bg-slate-100', 'text-slate-600');
    });
    if (btn) {
        btn.classList.add('bg-emerald-600', 'text-white');
        btn.classList.remove('bg-slate-100', 'text-slate-600');
    }
    document.querySelectorAll('#adminProblemList .problem-card').forEach((card) => {
        const match = status === 'Semua' || card.dataset.status === status;
        card.classList.toggle('hidden', !match);
    });
}

window.filterAdminProblems = filterAdminProblems;
