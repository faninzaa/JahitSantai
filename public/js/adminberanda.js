document.addEventListener('DOMContentLoaded', () => {
    initMenus();
    initChart();
});

function initMenus() {
    const pairs = [['meBtn', 'meMenu'], ['bellBtn', 'notifMenu']];
    const closeAll = () => pairs.forEach(([, m]) => document.getElementById(m)?.classList.remove('on'));

    pairs.forEach(([btnId, menuId]) => {
        const btn = document.getElementById(btnId);
        const menu = document.getElementById(menuId);
        if (!btn || !menu) return;
        btn.addEventListener('click', e => {
            const open = menu.classList.contains('on');
            closeAll();
            if (!open) menu.classList.add('on');
            e.stopPropagation();
        });
    });
    document.addEventListener('click', closeAll);
}

function initChart() {
    const canvas = document.getElementById('chartPesanan');
    if (!canvas || typeof Chart === 'undefined') return;

    const css = getComputedStyle(document.documentElement);
    const navy = css.getPropertyValue('--navy').trim() || '#1E2A4A';
    const line = css.getPropertyValue('--line').trim() || '#D5D9E5';
    const muted = css.getPropertyValue('--muted').trim() || '#5B6379';

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: window.CHART_LABELS || [],
            datasets: [{
                label: 'Pesanan',
                data: window.CHART_DATA || [],
                backgroundColor: navy,
                borderRadius: 6,
                maxBarThickness: 36
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: c => ` ${c.parsed.y} pesanan` } }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: muted, font: { family: 'Inter' } } },
                y: {
                    beginAtZero: true,
                    grid: { color: line },
                    border: { display: false },
                    ticks: { color: muted, precision: 0, font: { family: 'Inter' } }
                }
            }
        }
    });
}