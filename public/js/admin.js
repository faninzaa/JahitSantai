document.addEventListener('DOMContentLoaded', () => {
    loadUsers();

    const meBtn = document.getElementById('meBtn');
    const meMenu = document.getElementById('meMenu');
    meBtn.addEventListener('click', (e) => {
        meMenu.classList.toggle('on');
        e.stopPropagation();
    });
    document.addEventListener('click', () => meMenu.classList.remove('on'));
});

let allUsers = [];
let filteredUsers = [];
const pager = createPager(
    document.querySelector('[data-pg]'),
    drawUserRows,
    document.getElementById('perPage')
);
function loadUsers() {
    fetch('/api/users')
        .then(r => r.json())
        .then(data => {
            allUsers = data.data || [];
            renderUserTable(allUsers);
        })
        .catch(err => console.error('Gagal load users:', err));
}

const bellBtn = document.getElementById('bellBtn');
const notifMenu = document.getElementById('notifMenu');
bellBtn.addEventListener('click', (e) => {
    notifMenu.classList.toggle('on');
    e.stopPropagation();
});
document.addEventListener('click', () => notifMenu.classList.remove('on'));

function renderUserTable(users, keepPage = false) {
    filteredUsers = users;
    pager.setTotal(users.length, keepPage);
    drawUserRows();
}

function drawUserRows() {
    const ub = document.getElementById('ub');
    if (filteredUsers.length === 0) {
        ub.innerHTML = `<tr><td colspan="6" class="empty">Tidak ada data yang cocok.</td></tr>`;
        return;
    }

    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => (
        { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
    ));
    const labelRole = r => r === 'admin' ? 'Admin' : 'User';

    ub.innerHTML = pager.slice(filteredUsers).map(u => `
    <tr>
        <td class="c no">${filteredUsers.indexOf(u) + 1}</td>
        <td>${esc(u.name)}</td>
        <td>${esc(u.email)}</td>
        <td class="c"><span class="role ${esc(u.role)}">${labelRole(u.role)}</span></td>
        <td>${new Date(u.created_at).toLocaleDateString('id-ID')}</td>
        <td class="c">
            <button type="button" class="del-btn" data-id="${u.id}"
                title="Hapus akun" aria-label="Hapus akun ${esc(u.name)}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v6M14 11v6"/>
                </svg>
            </button>
        </td>
    </tr>`).join('');
}
document.getElementById('searchAkun').addEventListener('input', () => applyFilters());
document.getElementById('roleFilter').addEventListener('change', () => applyFilters());

function applyFilters(keepPage = false) {
    const keyword = document.getElementById('searchAkun').value.toLowerCase();
    const role = document.getElementById('roleFilter').value;
    const filtered = allUsers.filter(u => {
        const matchKeyword = u.name.toLowerCase().includes(keyword) || u.email.toLowerCase().includes(keyword);
        const matchRole = role === 'all' || u.role === role;
        return matchKeyword && matchRole;
    });
    renderUserTable(filtered, keepPage === true);
}

document.getElementById('ub')?.addEventListener('click', async (e) => {
    const btn = e.target.closest('.del-btn');
    if (!btn) return;
    if (!confirm('Hapus akun ini?')) return;

    btn.disabled = true;
    try {
        const res = await fetch(`/api/users/${btn.dataset.id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        if (!res.ok) throw new Error('HTTP ' + res.status);

        allUsers = allUsers.filter(u => String(u.id) !== btn.dataset.id);
        applyFilters(true);
    } catch (err) {
        btn.disabled = false;
        alert('Gagal menghapus akun. Coba lagi.');
    }
});