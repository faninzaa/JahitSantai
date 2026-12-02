@extends('components.layouts.app')
@section('title', 'JahitSantai')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pesanan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/proful.css') }}">
@endpush

@section('content')
    @include('profil.header', ['active' => 'ulasan'])

    @php
        $user = auth()->user();
        $foto = $user->foto ? asset('storage/' . $user->foto) : null;
        $inisial = strtoupper(mb_substr($user->name, 0, 1));
    @endphp

    @if (session('success'))
        <div class="alert alert-success" style="margin-top:20px">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error" style="margin-top:20px">{{ session('error') }}</div>
    @endif

    {{-- Filter --}}
    <div class="chips">
        <a href="{{ request()->url() }}?tab=selesai" class="chip {{ $tab === 'selesai' ? 'active' : '' }}">Telah Diulas
            ({{ $telahDiulas->count() }})</a>
        <a href="{{ request()->url() }}?tab=menunggu" class="chip {{ $tab === 'menunggu' ? 'active' : '' }}">Menunggu Diulas
            ({{ $menunggu->count() }})</a>
    </div>

    <div class="card-list">
        @if ($tab === 'selesai')
            @forelse ($telahDiulas as $u)
                <div class="card review">
                    <div class="review-head">
                        @if ($foto)
                            <img src="{{ $foto }}" alt="{{ $user->name }}" class="review-avatar">
                        @else
                            <span class="review-avatar review-avatar-ph">{{ $inisial }}</span>
                        @endif                        <div>
                            <p class="review-name">{{ $user->name }}</p>
                            <div class="stars">
                                {{ str_repeat('★', $u->rating) }}<span
                                    style="color:#cbd5e1">{{ str_repeat('★', 5 - $u->rating) }}</span>
                            </div>
                        </div>
                    </div>
                    <p class="review-service">Layanan: {{ $u->pesanan->layanan->nama_layanan ?? 'Layanan tidak ditemukan' }}</p>
                    @if ($u->isi_ulasan)
                        <p class="review-text">{{ $u->isi_ulasan }}</p>
                    @endif
                </div>
            @empty
                <p class="empty">Belum ada ulasan yang kamu kirim.</p>
            @endforelse
        @else
            @forelse ($menunggu as $o)
                <div class="card order">
                    <svg class="order-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 7h12l1 13H5L6 7z" />
                        <path d="M9 7a3 3 0 016 0" />
                    </svg>

                    <div class="order-info">
                        <div class="order-id">#{{ $o->order_id }} <span class="badge">{{ $o->label_status }}</span></div>
                        <h3 class="order-name">{{ $o->layanan->nama_layanan ?? 'Layanan tidak ditemukan' }}</h3>
                        <p class="order-date">Dipesan {{ $o->created_at->translatedFormat('j F Y') }}</p>
                    </div>

                    <div class="order-side">
                        <div class="order-total">
                            <p>Total<br>Rp {{ number_format($o->total, 0, ',', '.') }}</p>
                        </div>
                        <div class="btn-row">
                            <a href="{{ route('pesanan.create', ['layanan' => $o->layanan_id]) }}" class="btn">Pesan Lagi</a>
                            <button type="button" class="btn btn-fill btn-ulasan" data-id="{{ $o->id }}"
                                data-nama="{{ $o->layanan->nama_layanan ?? 'Layanan' }}">Beri Ulasan</button>
                        </div>
                    </div>
                </div>
            @empty
                <p class="empty">Tidak ada pesanan yang menunggu ulasan.</p>
            @endforelse
        @endif
    </div>

    @include('profil.ulasan')
@endsection