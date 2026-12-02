@extends('components.layouts.app')
@section('title', 'JahitSantai')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ukuran.css') }}">
@endpush

@section('content')
    @include('profil.header', ['active' => 'ukuran'])

    @if (session('sukses'))
        <div class="uk-alert uk-alert-ok">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
        <div class="uk-alert uk-alert-err">{{ $errors->first() }}</div>
    @endif

    <div class="uk-grid">
        <div>
            <section class="uk-card">
                <div class="uk-hd">
                    <h2>Profil Ukuran</h2>
                    <span class="uk-badge">{{ count($profil) }} Tersimpan</span>
                </div>

                @foreach ($profil as $key => $p)
                    <button type="button" class="uk-prof {{ $key === $aktif ? 'on' : '' }}" data-key="{{ $key }}">
                        <b>{{ $p['nama'] }}</b>
                        <span>{{ $p['deskripsi'] }}</span>
                    </button>
                @endforeach

                <button type="button" class="uk-add">+ Tambah profil baru</button>
            </section>

            <section class="uk-card uk-tips">
                <h2>Tips Pengukuran</h2>
                <p>Gunakan pita ukur fleksibel. Berdiri tegak tanpa menahan napas dan jangan menarik pita ukur terlalu kencang untuk hasil jahit yang pas dan nyaman.</p>
                <strong>Butuh bantuan?</strong>
                <a href="https://youtu.be/MFzoOidChFk?si=tHkKPwVJWuVXbW86">Tonton Video Panduan</a>
            </section>
        </div>

        <form class="uk-card uk-right" method="POST" action="{{ route('profil.ukuran.simpan') }}" id="form-ukuran">
            @csrf
            <input type="hidden" name="profil" id="profil-aktif" value="{{ $aktif }}">

            <div class="uk-hd">
                <h2>Detail Ukuran</h2>
                <span class="uk-badge s" id="tag">{{ $profil[$aktif]['tag'] }}</span>
            </div>

            <div class="uk-fields">
                @php
                    $kolom = [
                        'lingkar_dada' => 'Lingkar Dada',
                        'lingkar_pinggang' => 'Lingkar Pinggang',
                        'lingkar_pinggul' => 'Lingkar Pinggul',
                        'lebar_bahu' => 'Lebar Bahu',
                        'panjang_lengan' => 'Panjang Lengan',
                    ];
                @endphp

                @foreach ($kolom as $name => $label)
                    <div>
                        <label for="{{ $name }}">{{ $label }}</label>
                        <div class="uk-in">
                            <input type="number" step="0.1" id="{{ $name }}" name="{{ $name }}"
                                   value="{{ old($name, $profil[$aktif][$name]) }}">
                            <small>cm</small>
                        </div>
                    </div>
                @endforeach

                <div>
                    <label for="panjang_bawahan" id="label-panjang">{{ $profil[$aktif]['label_panjang'] }}</label>
                    <div class="uk-in">
                        <input type="number" step="0.1" id="panjang_bawahan" name="panjang_bawahan"
                               value="{{ old('panjang_bawahan', $profil[$aktif]['panjang_bawahan']) }}">
                        <small>cm</small>
                    </div>
                </div>
            </div>

            <div class="uk-pref">
                <label for="preferensi_fitting">Preferensi Fitting</label>
                <div class="uk-in">
                    <input type="text" id="preferensi_fitting" name="preferensi_fitting"
                           value="{{ old('preferensi_fitting', $profil[$aktif]['preferensi_fitting']) }}">
                </div>
            </div>

            <div class="uk-act">
                <button type="button" class="uk-btn p" id="btn-batal">Batal</button>
                <button type="submit" class="uk-btn o">Simpan Ukuran</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        window.PROFIL_UKURAN = @json($profil);
        window.PROFIL_AKTIF = @json($aktif);
    </script>
    <script src="{{ asset('js/profil.js') }}"></script>
@endpush