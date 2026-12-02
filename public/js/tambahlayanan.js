document.addEventListener('DOMContentLoaded', () => {
    // ===== Upload / ganti / hapus foto =====
    const gantiBtn = document.getElementById('gantiFotoBtn');
    const hapusBtn = document.getElementById('hapusFotoBtn');
    const input = document.getElementById('gambarInput');
    const preview = document.getElementById('fotoPreview');
    const form = document.getElementById('layananForm');

    gantiBtn?.addEventListener('click', () => input.click());

    input?.addEventListener('change', () => {
        const file = input.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            preview.style.backgroundImage = `url(${e.target.result})`;
            preview.querySelector('.foto-placeholder')?.remove();
            removeHapusFlag();
        };
        reader.readAsDataURL(file);
    });

    hapusBtn?.addEventListener('click', () => {
        input.value = '';
        preview.style.backgroundImage = 'none';
        if (!preview.querySelector('.foto-placeholder')) {
            const span = document.createElement('span');
            span.className = 'foto-placeholder';
            span.textContent = 'Belum ada foto';
            preview.appendChild(span);
        }
        let flag = document.getElementById('removeGambarFlag');
        if (!flag) {
            flag = document.createElement('input');
            flag.type = 'hidden';
            flag.name = 'hapus_gambar';
            flag.id = 'removeGambarFlag';
            form.appendChild(flag);
        }
        flag.value = '1';
    });

    function removeHapusFlag() {
        document.getElementById('removeGambarFlag')?.remove();
    }

    // ===== Dropdown navbar: bahasa, notifikasi, profil =====
    const dropdowns = [
        { btn: document.getElementById('langBtn'), menu: document.getElementById('langMenu') },
        { btn: document.getElementById('bellBtn'), menu: document.getElementById('notifMenu') },
        { btn: document.getElementById('meBtn'),   menu: document.getElementById('meMenu') },
    ].filter(d => d.btn && d.menu);

    function closeAll() {
        dropdowns.forEach(({ btn, menu }) => {
            menu.classList.remove('show');
            btn.setAttribute('aria-expanded', 'false');
        });
    }

    dropdowns.forEach(({ btn, menu }) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const wasOpen = menu.classList.contains('show');
            closeAll();
            if (!wasOpen) {
                menu.classList.add('show');
                btn.setAttribute('aria-expanded', 'true');
            }
        });
        // klik di dalam menu tidak menutup menu (kecuali pilih bahasa, lihat di bawah)
        menu.addEventListener('click', (e) => e.stopPropagation());
    });

    // klik di luar atau tekan Esc menutup semua menu
    document.addEventListener('click', closeAll);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAll();
    });

    // ===== Pilihan bahasa =====
    const langOpts = document.querySelectorAll('.lang-opt');
    const LANG_KEY = 'jahitsantai_lang';

    function getLang() {
        try { return localStorage.getItem(LANG_KEY) || 'id'; } catch (e) { return 'id'; }
    }

    function applyLang(lang) {
        langOpts.forEach(o => o.classList.toggle('active', o.dataset.lang === lang));
        document.documentElement.lang = lang;
    }

    applyLang(getLang());

    langOpts.forEach(opt => {
        opt.addEventListener('click', () => {
            const lang = opt.dataset.lang;
            try { localStorage.setItem(LANG_KEY, lang); } catch (e) { /* abaikan */ }
            applyLang(lang);
            closeAll();
            // Jika sudah ada route ganti bahasa di Laravel, aktifkan baris ini:
            // window.location.href = '/bahasa/' + lang;
        });
    });
});