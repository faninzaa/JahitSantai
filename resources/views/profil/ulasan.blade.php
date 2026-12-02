@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modal.css') }}?v={{ time() }}">
@endpush

<div class="modal" id="modalUlasan" hidden>
    <div class="modal-box">
        <button type="button" class="modal-close" data-close aria-label="Tutup">&times;</button>
        <h3>Beri Ulasan</h3>
        <p class="modal-sub" id="ulasanNama"></p>

        <form method="POST" id="formUlasan" data-action="{{ route('ulasan.store', ':id') }}">
            @csrf
            <div class="rate-stars">
                @for ($i = 5; $i >= 1; $i--)
                    <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}" required>
                    <label for="star{{ $i }}" title="{{ $i }} bintang">★</label>
                @endfor
            </div>

            <textarea name="komentar" rows="4" maxlength="500"
                placeholder="Ceritakan pengalamanmu (opsional)">{{ old('komentar') }}</textarea>

            @if ($errors->any())
                <p class="modal-err">{{ $errors->first() }}</p>
            @endif

            <div class="modal-actions">
                <button type="button" class="btn" data-close>Batal</button>
                <button type="submit" class="btn btn-fill">Kirim</button>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('js/ulasan.js') }}?v={{ time() }}" defer></script>