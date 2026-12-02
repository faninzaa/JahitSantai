function createPager(el, onChange, sizeSelect) {
    const state = { page: 1, perPage: 10, total: 0 };
    const totalPages = () => Math.max(1, Math.ceil(state.total / state.perPage));

    const icon = d => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${d}</svg>`;
    const NEXT = icon('<path d="M6 17l5-5-5-5M13 17l5-5-5-5"/>');
    const PREV = icon('<path d="M18 17l-5-5 5-5M11 17l-5-5 5-5"/>');

    function render() {
        const tp = totalPages();
        let end = Math.min(tp, Math.max(1, state.page - 2) + 4);
        let start = Math.max(1, end - 4);

        let nums = '';
        for (let i = start; i <= end; i++) {
            nums += `<button type="button" data-p="${i}" class="${i === state.page ? 'on' : ''}">${i}</button>`;
        }

        el.innerHTML = `
            ${state.page > 1 ? `<button type="button" class="pg-nav" data-nav="prev" aria-label="Sebelumnya">${PREV}</button>` : ''}
            ${nums}
            ${state.page < tp ? `<button type="button" class="pg-nav" data-nav="next" aria-label="Berikutnya">${NEXT}</button>` : ''}`;
    }

    el.addEventListener('click', e => {
        const btn = e.target.closest('button');
        if (!btn) return;
        if (btn.dataset.p) state.page = Number(btn.dataset.p);
        else if (btn.dataset.nav === 'next') state.page++;
        else if (btn.dataset.nav === 'prev') state.page--;
        else return;
        render();
        onChange();
    });

    // dropdown "baris" sekarang ada di luar pagination (di baris filter)
    if (sizeSelect) {
        sizeSelect.addEventListener('change', () => {
            state.perPage = Number(sizeSelect.value);
            state.page = 1;
            render();
            onChange();
        });
    }

    return {
        setTotal(total, keepPage = false) {
            state.total = total;
            state.page = keepPage ? Math.min(state.page, totalPages()) : 1;
            render();
        },
        slice(items) {
            const s = (state.page - 1) * state.perPage;
            return items.slice(s, s + state.perPage);
        }
    };
}