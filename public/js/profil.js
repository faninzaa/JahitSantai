(function () {
    var data = window.PROFIL_UKURAN || {};
    var aktif = window.PROFIL_AKTIF;
    var kolom = ['lingkar_dada', 'lingkar_pinggang', 'lingkar_pinggul', 'lebar_bahu',
        'panjang_lengan', 'panjang_bawahan', 'preferensi_fitting'];

    function isi(key) {
        var p = data[key];
        if (!p) return;
        aktif = key;
        document.getElementById('profil-aktif').value = key;
        document.getElementById('tag').textContent = p.tag;
        document.getElementById('label-panjang').textContent = p.label_panjang;
        kolom.forEach(function (k) {
            var el = document.getElementById(k);
            if (el) el.value = p[k];
        });
        document.querySelectorAll('.uk-prof').forEach(function (b) {
            b.classList.toggle('on', b.dataset.key === key);
        });
    }

    document.querySelectorAll('.uk-prof').forEach(function (b) {
        b.addEventListener('click', function () { isi(b.dataset.key); });
    });

    document.getElementById('btn-batal').addEventListener('click', function () { isi(aktif); });
})();
