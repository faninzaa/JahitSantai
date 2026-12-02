document.addEventListener('DOMContentLoaded', () => {
    loadKatalog();

    const meBtn = document.getElementById('meBtn');
    const meMenu = document.getElementById('meMenu');
    meBtn.addEventListener('click', (e) => {
        meMenu.classList.toggle('on');
        e.stopPropagation();
    });
    document.addEventListener('click', () => meMenu.classList.remove('on'));
});

const bellBtn = document.getElementById('bellBtn');
const notifMenu = document.getElementById('notifMenu');
bellBtn.addEventListener('click', (e) => {
    notifMenu.classList.toggle('on');
    e.stopPropagation();
});
document.addEventListener('click', () => notifMenu.classList.remove('on'));

let allKatalog = [];
let filteredKatalog = [];
const pager = createPager(
    document.querySelector('[data-pg]'),
    drawKatalogRows,
    document.getElementById('perPage')
);
function loadKatalog() {
    fetch('/api/katalog')
        .then(r => r.json())
        .then(data => {
            allKatalog = data.data || [];
            renderKatalogTable(allKatalog);
        })
        .catch(err => console.error('Gagal load katalog:', err));
}

document.getElementById('searchLayanan').addEventListener('input', () => applyFilters());
document.getElementById('statusFilter').addEventListener('change', () => applyFilters());
document.getElementById('kategoriFilter').addEventListener('change', () => applyFilters());

function applyFilters(keepPage = false) {
    const keyword = document.getElementById('searchLayanan').value.toLowerCase();
    const status = document.getElementById('statusFilter').value; // "all" | "1" | "0"
    const kategori = document.getElementById('kategoriFilter').value;
    const filtered = allKatalog.filter(l => {
        const matchKeyword = l.nama_layanan.toLowerCase().includes(keyword);
        const matchStatus = status === 'all' || String(Number(l.is_published)) === status;
        const matchKategori = kategori === 'all' || l.kategori === kategori;
        return matchKeyword && matchStatus && matchKategori;
    });
    renderKatalogTable(filtered, keepPage === true);
}

function isiFilterKategori(items) {
    const select = document.getElementById('kategoriFilter');
    const kategoriUnik = [...new Set(items.map(l => l.kategori))];
    kategoriUnik.forEach(k => {
        const opt = document.createElement('option');
        opt.value = k;
        opt.textContent = k;
        select.appendChild(opt);
    });
}

function renderKatalogTable(items, keepPage = false) {
    filteredKatalog = items;
    pager.setTotal(items.length, keepPage);
    drawKatalogRows();
}

function drawKatalogRows() {
    const kb = document.getElementById('kb');
    if (filteredKatalog.length === 0) {
        kb.innerHTML = `<tr><td colspan="7" class="stub">Tidak ada data yang cocok.</td></tr>`;
        return;
    }

    const rows = pager.slice(filteredKatalog);
    const start = filteredKatalog.indexOf(rows[0]);

    kb.innerHTML = rows.map((l, i) => `
        <tr>
            <td class="c">${start + i + 1}</td>
            <td class="nama"><div class="clamp-1">${l.nama_layanan}</div></td>
            <td><img class="thumb-layanan" src="${l.gambar}" alt="${l.nama_layanan}"></td>            
            <td>${l.harga}</td>
            <td class="deskripsi"><div class="clamp">${l.deskripsi}</div></td>            
            <td class="c"><span class="badge">${l.status}</span></td>
            <td class="c">
                <div class="aksi-wrap">
                    <a href="/dashboardkatalog/${l.id}/editlayanan" class="btn-aksi" title="Edit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                        </svg>
                    </a>
                    <button class="btn-aksi danger" onclick="hapusLayanan(${l.id})" title="Hapus">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                            <path d="M10 11v6M14 11v6"/>
                        </svg>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

function renderNav() {
    const menuItems = [
        { label: 'Beranda', href: '/dashboardberanda', icon: '<path d="M3 12l9-9 9 9M5 10v10a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V10"/>' },
        { label: 'User', href: '/dashboarduser', icon: '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>' },
        { label: 'Katalog', href: '/dashboardkatalog', icon: '<path d="M21 8V21H3V8"/><path d="M1 3h22v5H1z"/><path d="M10 12h4"/>' },
        { label: 'Pesanan', href: '/dashboardpesanan', icon: '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>' },
        { label: 'Pesan', href: '/dashboardpesan', icon: '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>' },
        { label: 'Ulasan', href: '/dashboardulasan', icon: '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4z"/>' },
    ];

    const currentPage = document.body.dataset.page;
    const nav = document.getElementById('nav');
    nav.innerHTML = menuItems.map(item => `
        <a href="${item.href}" class="${item.label === currentPage ? 'on' : ''}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${item.icon}</svg>
            <span>${item.label}</span>
        </a>`).join('');
}
function hapusLayanan(id) {
    if (!confirm('Yakin ingin menghapus layanan ini?')) return;
    fetch(`/api/katalog/${id}`, { method: 'DELETE' })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                allKatalog = allKatalog.filter(l => l.id !== id);
                applyFilters(true);
            } else {
                alert('Gagal menghapus: ' + (res.message || 'unknown error'));
            }
        })
        .catch(err => alert('Error: ' + err.message));
}