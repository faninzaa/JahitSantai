(function () {
    const icon = (d) =>
        `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">${d}</svg>`;

    const items = [
        { name: 'Beranda', href: '/dashboardberanda', svg: icon('<path d="M3 11l9-8 9 8v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1Z"/>') },
        { name: 'User', href: '/dashboarduser', svg: icon('<circle cx="9" cy="8" r="4"/><path d="M2 21c0-4 3-6 7-6s7 2 7 6M17 4a4 4 0 0 1 0 8M22 21c0-3-2-5-4-5.6"/>') },
        { name: 'Katalog', href: '/dashboardkatalog', svg: icon('<rect x="3" y="3" width="18" height="5" rx="1"/><path d="M5 8v12h14V8M10 12h4"/>') },
        { name: 'Pesanan', href: '/dashboardpesanan', svg: icon('<circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M2 3h3l2.6 12.2a1 1 0 0 0 1 .8h9.2a1 1 0 0 0 1-.8L21 7H6"/>') },
        { name: 'Pesan', href: '/admin/chat', svg: icon('<path d="M4 4h16v12H8l-4 4Z"/><path d="M8 9h8M8 12h5"/>') },
        { name: 'Ulasan', href: '/dashboardulasan', svg: icon('<path d="M4 4h16v13H4z"/><path d="M8 21h8M8 14l3-3 2 2 3-4"/>') },
    ];

    const current = document.body.dataset.page;
    const nav = document.getElementById('nav');
    if (!nav) return;

    nav.innerHTML = items
        .map((i) =>
            `<a href="${i.href}" class="${i.name === current ? 'on' : ''}"${i.name === current ? ' aria-current="page"' : ''}>${i.svg}<span>${i.name}</span></a>`)
        .join('');
})();