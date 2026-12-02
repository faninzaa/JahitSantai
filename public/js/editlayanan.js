(function () {
    var dropdowns = [
        { btn: document.getElementById('langBtn'), menu: document.getElementById('langMenu') },
        { btn: document.getElementById('bellBtn'), menu: document.getElementById('notifMenu') },
        { btn: document.getElementById('meBtn'),   menu: document.getElementById('meMenu') }
    ].filter(function (d) { return d.btn && d.menu; });

    function closeAll() {
        dropdowns.forEach(function (d) {
            d.menu.classList.remove('show');
            d.btn.setAttribute('aria-expanded', 'false');
        });
    }

    dropdowns.forEach(function (d) {
        d.btn.addEventListener('click', function (e) {
            e.stopPropagation();
            e.stopImmediatePropagation();
            var wasOpen = d.menu.classList.contains('show');
            closeAll();
            if (!wasOpen) {
                d.menu.classList.add('show');
                d.btn.setAttribute('aria-expanded', 'true');
            }
        });
        d.menu.addEventListener('click', function (e) { e.stopPropagation(); });
    });

    document.addEventListener('click', closeAll);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeAll();
    });

    var langOpts = document.querySelectorAll('.lang-opt');
    var LANG_KEY = 'jahitsantai_lang';

    function getLang() {
        try { return localStorage.getItem(LANG_KEY) || 'id'; } catch (e) { return 'id'; }
    }

    function applyLang(lang) {
        langOpts.forEach(function (o) {
            o.classList.toggle('active', o.getAttribute('data-lang') === lang);
        });
        document.documentElement.lang = lang;
    }

    applyLang(getLang());

    langOpts.forEach(function (opt) {
        opt.addEventListener('click', function () {
            var lang = opt.getAttribute('data-lang');
            try { localStorage.setItem(LANG_KEY, lang); } catch (e) {}
            applyLang(lang);
            closeAll();
        });
    });

    var form = document.getElementById('editForm');
    var input = document.getElementById('gambarInput');
    var preview = document.getElementById('fotoPreview');
    var gantiBtn = document.getElementById('gantiFotoBtn');
    var hapusBtn = document.getElementById('hapusFotoBtn');

    function removeHapusFlag() {
        var flag = document.getElementById('hapusGambarFlag');
        if (flag) flag.remove();
    }

    if (gantiBtn && input) {
        gantiBtn.addEventListener('click', function () { input.click(); });
    }

    if (input && preview) {
        input.addEventListener('change', function () {
            var file = input.files[0];
            if (!file) return;
            preview.src = URL.createObjectURL(file);
            removeHapusFlag();
        });
    }

    if (hapusBtn && preview && form) {
        hapusBtn.addEventListener('click', function () {
            if (input) input.value = '';
            preview.src = preview.getAttribute('data-placeholder') || '';

            var flag = document.getElementById('hapusGambarFlag');
            if (!flag) {
                flag = document.createElement('input');
                flag.type = 'hidden';
                flag.name = 'hapus_gambar';
                flag.id = 'hapusGambarFlag';
                form.appendChild(flag);
            }
            flag.value = '1';
        });
    }
})();