@extends('components.layouts.app')
@section('title', 'JahitSantai')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/profilus.css') }}">
@endpush

@section('content')
    @include('profil.header', ['active' => 'info'])

    @php
        $user = auth()->user();
        $inisial = strtoupper(mb_substr($user->name, 0, 1));
    @endphp

    <div class="info-wrap">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Card: Info user singkat --}}
        <div class="card info-user">
            <div class="info-user-left">

                {{-- Foto / inisial + upload --}}
                <form id="form-foto" method="POST" action="{{ route('profil.foto.update') }}"
                    enctype="multipart/form-data">
                    @csrf

                    <label for="foto-upload" class="avatar-upload" title="Ganti foto profil">
                        @if ($user->foto)
                            <img src="{{ asset('storage/' . $user->foto) }}" alt="{{ $user->name }}">
                        @else
                            <span class="avatar-ph">{{ $inisial }}</span>
                        @endif
                        <span class="avatar-overlay">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                    </label>

                    <input id="foto-upload" type="file" name="foto" accept="image/png,image/jpeg" hidden>
                </form>

                <div>
                    <h3 class="info-name">{{ $user->name }}</h3>
                    <p class="info-email">{{ $user->email }}</p>
                    <p class="info-since">Bergabung sejak {{ $user->created_at->translatedFormat('F Y') }}</p>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('profil.update') }}">
            @csrf
            @method('PUT')

            <div class="card form-card">
                <h3 class="form-title">Data Pribadi</h3>

                <div class="form-grid">
                    <div class="field">
                        <label for="name">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}">
                    </div>

                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}">
                    </div>

                    <div class="field">
                        <label for="alamat">Alamat</label>
                        <input id="alamat" type="text" name="alamat" value="{{ old('alamat', $user->alamat) }}"
                            placeholder="Contoh: Jl. Cendrawasih No. 10, Surabaya">
                    </div>

                    <div class="field">
                        <label for="no_hp">No. WhatsApp</label>
                        <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                            placeholder="08xxxxxxxxxx">
                    </div>
                </div>
            </div>

            <div class="save-row">
                <button type="submit" class="btn btn-fill btn-lg">Simpan Perubahan</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('foto-upload').addEventListener('change', function (e) {
            if (e.target.files[0]) {
                document.getElementById('form-foto').submit();
            }
        });
    </script>
@endsection