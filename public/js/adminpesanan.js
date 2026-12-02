(function () {
    const pairs = [
        ['bellBtn', 'notifMenu'],
        ['meBtn', 'meMenu'],
    ];
    const menus = pairs.map(([b, m]) => [document.getElementById(b), document.getElementById(m)]);

    menus.forEach(([btn, menu]) => {
        if (!btn || !menu) return;
        btn.addEventListener('click', (e) => {
            if (menu.contains(e.target)) return;
            const open = menu.classList.contains('on');
            menus.forEach(([, m]) => m && m.classList.remove('on'));
            if (!open) menu.classList.add('on');
        });
    });

    document.addEventListener('click', (e) => {
        menus.forEach(([btn, menu]) => {
            if (btn && menu && !btn.contains(e.target)) menu.classList.remove('on');
        });
    });

    const form = document.getElementById('filterForm');
    const q = form && form.querySelector('input[name="q"]');
    if (q) {
        let t;
        q.addEventListener('input', () => {
            clearTimeout(t);
            t = setTimeout(() => form.submit(), 500);
        });
    }

    const stMenu = document.getElementById('stMenu');
    const toastEl = document.getElementById('toast');

    if (stMenu) {
        const csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content;
        const labels = {};
        stMenu.querySelectorAll('.st-opt').forEach((o) => {
            labels[o.dataset.status] = o.textContent.trim();
        });

        let activeBtn = null;
        let toastTimer;

        function toast(msg, isError) {
            if (!toastEl) return;
            toastEl.textContent = msg;
            toastEl.classList.toggle('err', !!isError);
            toastEl.classList.add('show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toastEl.classList.remove('show'), 2200);
        }

        function closeStatusMenu() {
            stMenu.classList.remove('on');
            if (activeBtn) {
                activeBtn.setAttribute('aria-expanded', 'false');
                activeBtn = null;
            }
        }

        function openStatusMenu(btn) {
            activeBtn = btn;
            btn.setAttribute('aria-expanded', 'true');

            stMenu.querySelectorAll('.st-opt').forEach((o) => {
                o.classList.toggle('active', o.dataset.status === btn.dataset.status);
            });

            // tampilkan dulu supaya tingginya bisa diukur
            stMenu.classList.add('on');
            const r = btn.getBoundingClientRect();
            const h = stMenu.offsetHeight;
            const w = stMenu.offsetWidth;

            let top = r.bottom + 6;
            if (top + h > window.innerHeight - 8) top = Math.max(8, r.top - h - 6); // muncul ke atas bila tidak muat
            let left = r.right - w;

            stMenu.style.top = top + 'px';
            stMenu.style.left = Math.max(8, left) + 'px';
        }

        // Perbarui kartu ringkasan (Pending / Proses / Pendapatan) tanpa reload halaman
        async function refreshStats() {
            try {
                const res = await fetch(window.location.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const fresh = doc.querySelector('.stats');
                const now = document.querySelector('.stats');
                if (fresh && now) now.innerHTML = fresh.innerHTML;
            } catch (e) {
                /* kartu akan ikut benar saat halaman dimuat ulang */
            }
        }

        // klik badge -> buka / tutup menu
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.st-btn');
            if (btn) {
                const sama = activeBtn === btn && stMenu.classList.contains('on');
                closeStatusMenu();
                if (!sama) openStatusMenu(btn);
                return;
            }
            if (!stMenu.contains(e.target)) closeStatusMenu();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeStatusMenu();
        });
        window.addEventListener('resize', closeStatusMenu);
        window.addEventListener('scroll', closeStatusMenu, true);

        // pilih status
        stMenu.addEventListener('click', async (e) => {
            const opt = e.target.closest('.st-opt');
            if (!opt || !activeBtn) return;

            const btn = activeBtn;
            const status = opt.dataset.status;
            const lama = btn.dataset.status;
            closeStatusMenu();

            if (status === lama) return;

            // konfirmasi hanya untuk perubahan yang berisiko
            if (['selesai', 'batal'].includes(status)) {
                const ok = confirm(`Ubah status pesanan ${btn.dataset.order} menjadi "${labels[status]}"?`);
                if (!ok) return;
            }

            btn.classList.add('loading');
            try {
                const res = await fetch(btn.dataset.url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({ status }),
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);

                Object.keys(labels).forEach((k) => btn.classList.remove(k));
                btn.classList.add(status);
                btn.dataset.status = status;
                btn.querySelector('.st-label').textContent = labels[status];

                toast('Status diperbarui');
                refreshStats();
            } catch (err) {
                toast('Gagal mengubah status', true);
            } finally {
                btn.classList.remove('loading');
            }
        });
    }
})();