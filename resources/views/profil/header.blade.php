<h1 class="page-title">Profil Saya</h1>
<p class="page-subtitle">Kelola informasi akun dan pengaturan Anda</p>

<div class="tabs">
    <a href="{{ url('/profil/profiluser') }}" class="tab {{ $active === 'info' ? 'active' : '' }}">Informasi akun</a>
    <a href="{{ url('/profil/profilpesanan') }}" class="tab {{ $active === 'pesanan' ? 'active' : '' }}">Riwayat pesanan</a>
    <a href="{{ url('/profil/profilulasan') }}" class="tab {{ $active === 'ulasan' ? 'active' : '' }}">Riwayat ulasan</a>
</div>