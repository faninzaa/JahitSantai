@extends('components.layouts.app')
@section('title', 'JahitSantai')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pesanan.css') }}?v={{ time() }}">
    <style>
        .modal {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 100;
            padding: 16px;
        }

        .modal[hidden] {
            display: none;
        }

        .modal-box {
            background: #fff;
            border-radius: 14px;
            padding: 24px;
            width: 100%;
            max-width: 420px;
            position: relative;
        }

        .modal-box h3 {
            margin: 0 0 4px;
        }

        .modal-sub {
            margin: 0 0 16px;
            color: #64748b;
            font-size: 14px;
        }

        .modal-close {
            position: absolute;
            top: 10px;
            right: 14px;
            background: none;
            border: 0;
            font-size: 24px;
            cursor: pointer;
        }

        .modal-box textarea {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 10px;
            font: inherit;
            resize: vertical;
            box-sizing: border-box;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 16px;
        }

        .modal-err {
            color: #dc2626;
            font-size: 13px;
            margin: 8px 0 0;
        }

        .stars {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 4px;
            margin-bottom: 12px;
        }

        .stars input {
            display: none;
        }

        .stars label {
            font-size: 32px;
            color: #cbd5e1;
            cursor: pointer;
            line-height: 1;
        }

        .stars input:checked~label,
        .stars label:hover,
        .stars label:hover~label {
            color: #f59e0b;
        }

        .modal-box.modal-lg {
            max-width: 640px;
            padding: 24px 26px 26px;
            background: #f6f8ff;
            border-radius: 16px;
            max-height: 92vh;
            overflow-y: auto;
        }

        .dt-head {
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 16px;
            margin-bottom: 16px;
            border-bottom: 1px solid #dfe4f1;
        }

        .dt-icon {
            width: 30px;
            height: 30px;
            flex: none;
            color: #1e2a47;
        }

        .dt-head h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #1e2a47;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 4px 10px;
        }

        .dt-sub {
            margin: 4px 0 0;
            font-size: 14px;
            color: #334155;
        }

        .dt-badge {
            display: inline-block;
            padding: 2px 14px;
            border-radius: 999px;
            background: #dbe4fb;
            color: #1e2a47;
            font-size: 11px;
            font-weight: 500;
        }

        .dt-badge-no {
            background: #fee2e2;
            color: #991b1b;
        }

        .dt-card {
            background: #fff;
            border: 1px solid #dfe4f1;
            border-radius: 8px;
            padding: 12px 14px 16px;
        }

        .dt-card-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            font-size: 14px;
            color: #1e2a47;
            padding-bottom: 10px;
            margin-bottom: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        .dt-est {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 400;
            color: #475569;
        }

        .dt-est[hidden] {
            display: none;
        }

        .dt-est svg {
            width: 14px;
            height: 14px;
        }

        .dt-steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            padding: 4px 0 2px;
        }

        .dt-step {
            text-align: center;
            font-size: 12px;
            color: #1e2a47;
        }

        .dt-check {
            width: 22px;
            height: 22px;
            margin: 0 auto 10px;
            border-radius: 4px;
            background: #b8bcc6;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            line-height: 1;
        }

        .dt-step.done .dt-check,
        .dt-step.current .dt-check {
            background: #1e2a47;
        }

        .dt-step b {
            display: block;
            font-weight: 600;
        }

        .dt-step small {
            display: block;
            margin-top: 2px;
            font-size: 10px;
            color: #475569;
        }

        .dt-step.pending,
        .dt-step.pending small {
            color: #a0a4ae;
        }

        .dt-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-top: 14px;
        }

        .dt-service {
            margin: 0 0 10px;
            font-weight: 600;
            font-size: 13px;
            color: #1e2a47;
        }

        .dt-notes {
            list-style: none;
            margin: 0 0 14px;
            padding: 10px 12px;
            background: #f6f8ff;
            border: 1px solid #dfe4f1;
            border-radius: 8px;
            font-size: 12px;
            color: #1e2a47;
        }

        .dt-notes[hidden] {
            display: none;
        }

        .dt-notes li {
            padding: 4px 0;
        }

        .dt-notes li::before {
            content: "✓";
            margin-right: 10px;
            font-weight: 700;
        }

        .dt-notes li.no::before {
            content: "○";
            color: #94a3b8;
            font-weight: 400;
        }

        .dt-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 10px;
            border: 0;
            border-radius: 4px;
            background: #1e2a47;
            color: #fff;
            font: inherit;
            font-size: 11px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            box-sizing: border-box;
        }

        .dt-btn svg {
            width: 14px;
            height: 14px;
            flex: none;
        }

        .dt-btn:hover {
            background: #2a3a63;
        }

        .dt-rows {
            font-size: 12px;
            margin-bottom: 14px;
        }

        .dt-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            color: #475569;
        }

        .dt-row b {
            color: #1e2a47;
            font-weight: 600;
        }

        .dt-row[hidden] {
            display: none;
        }

        .dt-total {
            margin-top: 4px;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
        }

        @media (max-width: 640px) {
            .dt-grid {
                grid-template-columns: 1fr;
            }

            .dt-steps {
                grid-template-columns: repeat(2, 1fr);
                row-gap: 16px;
            }
        }
    </style>
@endpush

@section('content')
    @include('profil.header', ['active' => 'pesanan'])

    @php
        $chips = [
            'semua' => 'Semua',
            'belum-bayar' => 'Belum Bayar',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            'batal' => 'Dibatalkan',
        ];

        // Label untuk status baru (status lama tetap memakai $o->label_status)
        $labelBaru = [
            'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
        ];
    @endphp

    {{-- Pesan dari controller (pesanan terkirim / belum bisa dibayar) --}}
    @if (session('success'))
        <div class="flash flash-ok">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="flash flash-err">{{ session('error') }}</div>
    @endif

    {{-- Filter --}}
    <div class="chips">
        @foreach ($chips as $key => $label)
            <a href="{{ request()->url() }}?status={{ $key }}"
                class="chip {{ $filter === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    {{-- Daftar pesanan --}}
    <div class="card-list">
        @forelse ($orders as $o)
            @php
                $menungguKonfirmasi = $o->status === 'menunggu_konfirmasi';
                $menungguBayar = $o->status === 'menunggu_pembayaran';
                $adaPenawaran = !empty($o->harga_jasa);
            @endphp
            <div class="card order">
                <svg class="order-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 7h12l1 13H5L6 7z" />
                    <path d="M9 7a3 3 0 016 0" />
                </svg>
                <div class="order-info">
                    <div class="order-id">
                        #{{ $o->order_id }}
                        <span class="badge">{{ $labelBaru[$o->status] ?? $o->label_status }}</span>
                    </div>
                    <h3 class="order-name">{{ $o->layanan->nama_layanan ?? 'Layanan tidak ditemukan' }}</h3>
                    <p class="order-date">Dipesan {{ $o->created_at->translatedFormat('j F Y') }}</p>

                    {{-- Penawaran dari penjahit --}}
                    @if ($adaPenawaran)
                        <div class="order-quote">
                            @if (!empty($o->meter_kain))
                                Meter kain: <b>{{ rtrim(rtrim(number_format($o->meter_kain, 2, ',', '.'), '0'), ',') }} m</b><br>
                            @endif
                            Biaya jasa: Rp {{ number_format($o->harga_jasa, 0, ',', '.') }}<br>
                            @if (!empty($o->harga_kain))
                                Biaya kain: Rp {{ number_format($o->harga_kain, 0, ',', '.') }}
                            @endif
                        </div>
                    @endif
                </div>

                <div class="order-side">
                    <div class="order-total">
                        <p>Total<br>
                            @if ($menungguKonfirmasi && !$adaPenawaran)
                                Menunggu penawaran
                            @else
                                Rp {{ number_format($o->total, 0, ',', '.') }}
                            @endif
                        </p>
                        @php
                            $k = $o->kelompok_status;
                            $batal = $k === 'batal';
                            $bayar = in_array($k, ['diproses', 'selesai']);

                            $steps = [
                                ['label' => 'Pesanan Diterima', 'sub' => $o->created_at->translatedFormat('j F, H.i'), 'state' => 'done'],
                                ['label' => 'Pembayaran', 'sub' => $bayar ? 'Lunas' : 'Menunggu', 'state' => $bayar ? 'done' : ($batal ? 'pending' : 'current')],
                                ['label' => 'Pengerjaan', 'sub' => $k === 'selesai' ? 'Selesai' : ($k === 'diproses' ? 'Sedang berjalan' : 'Tahap berikutnya'), 'state' => $k === 'selesai' ? 'done' : ($k === 'diproses' ? 'current' : 'pending')],
                                ['label' => 'Selesai', 'sub' => $k === 'selesai' ? 'Pesanan selesai' : 'Tahap akhir', 'state' => $k === 'selesai' ? 'done' : 'pending'],
                            ];

                            $catatan = [];
                            if ($o->sumber_kain) {
                                $catatan[] = ['text' => $o->sumber_kain === 'pelanggan' ? 'Kain dari pelanggan' : 'Kain dari penjahit', 'done' => true];
                            }
                            if ($o->sumber_kain === 'pelanggan') {
                                $catatan[] = ['text' => $o->kain_dikirim_at ? 'Kain sudah dikirim' : 'Kain belum dikirim', 'done' => (bool) $o->kain_dikirim_at];
                            }
                            if ($o->metode_ukur) {
                                $catatan[] = ['text' => $o->metode_ukur === 'sampel' ? 'Ukuran lewat sampel baju' : 'Metode ukur: ' . ucfirst($o->metode_ukur), 'done' => true];
                            }
                            if ($o->metode_ukur === 'sampel') {
                                $catatan[] = ['text' => $o->sampel_dikirim_at ? 'Sampel sudah dikirim' : 'Sampel belum dikirim', 'done' => (bool) $o->sampel_dikirim_at];
                            }

                            $detail = [
                                'order_id' => $o->order_id,
                                'layanan' => $o->layanan->nama_layanan ?? 'Layanan tidak ditemukan',
                                'status' => $labelBaru[$o->status] ?? $o->label_status,
                                'tanggal' => $o->created_at->translatedFormat('j F Y'),
                                'bayar' => $bayar ? 'Lunas' : ($batal ? 'Dibatalkan' : 'Belum bayar'),
                                'bayar_ok' => $bayar,
                                'steps' => $steps,
                                'catatan' => $catatan,
                                'meter' => !empty($o->meter_kain) ? rtrim(rtrim(number_format($o->meter_kain, 2, ',', '.'), '0'), ',') . ' m' : null,
                                'jasa' => !empty($o->harga_jasa) ? 'Rp ' . number_format($o->harga_jasa, 0, ',', '.') : null,
                                'kain' => !empty($o->harga_kain) ? 'Rp ' . number_format($o->harga_kain, 0, ',', '.') : null,
                                'total' => ($menungguKonfirmasi && !$adaPenawaran) ? 'Menunggu penawaran' : 'Rp ' . number_format($o->total, 0, ',', '.'),
                                'no_tagihan' => '#' . $o->order_id,
                                'estimasi' => !empty($o->estimasi_selesai)
                                    ? 'Estimasi selesai ' . \Carbon\Carbon::parse($o->estimasi_selesai)->translatedFormat('j F H.i') . ' WIB'
                                    : null,
                            ];
                        @endphp
                        <button type="button" class="btn-detail" data-order="{{ $o->id }}"
                            data-detail="{{ json_encode($detail) }}">Detail</button>
                    </div>

                    @if ($o->kelompok_status === 'selesai')
                        @if (!$o->ulasan)
                            <button type="button" class="btn btn-fill btn-ulasan" data-id="{{ $o->id }}"
                                data-nama="{{ $o->layanan->nama_layanan ?? 'Layanan' }}">Beri Ulasan</button>
                        @endif
                    @elseif ($o->kelompok_status === 'batal')
                    @elseif ($menungguKonfirmasi)
                        <span class="btn btn-disabled">Menunggu Penjahit</span>
                    @elseif ($menungguBayar)
                        @if ($adaPenawaran && $o->total > 0)
                            <a href="{{ route('pesanan.bayar', $o->id) }}" class="btn btn-fill">Bayar Sekarang</a>
                        @else
                            <span class="btn btn-disabled">Menunggu Penjahit</span>
                        @endif
                    @elseif ($o->kelompok_status === 'belum-bayar')
                        <a href="{{ route('pesanan.bayar', $o->id) }}" class="btn btn-fill">Bayar Sekarang</a>
                    @else
                        <span class="btn btn-disabled">Sedang Diproses</span>
                    @endif

                    @php
                        $sudahBayar = in_array($o->status, ['paid', 'diproses']);
                        $kirimItems = [];
                        if ($o->sumber_kain === 'pelanggan') {
                            $kirimItems['kain'] = ['Kirim Kain', 'Kain terkirim', $o->kain_dikirim_at];
                        }
                        if ($o->metode_ukur === 'sampel') {
                            $kirimItems['sampel'] = ['Kirim Sampel', 'Sampel terkirim', $o->sampel_dikirim_at];
                        }
                    @endphp

                    @if ($sudahBayar && count($kirimItems))
                        <div class="order-kirim">
                            @foreach ($kirimItems as $jenis => [$tombol, $sudah, $waktu])
                                @if ($waktu)
                                    <span class="kirim-done">{{ $sudah }}</span>
                                @else
                                    <form method="POST" action="{{ route('pesanan.kirim', [$o->id, $jenis]) }}"
                                        onsubmit="return confirm('Konfirmasi bahwa kamu sudah mengirim {{ $jenis === 'kain' ? 'kain' : 'sampel baju' }}?')">
                                        @csrf
                                        <button type="submit" class="btn-kirim">{{ $tombol }}</button>
                                    </form>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="empty">Belum ada pesanan pada kategori ini.</p>
        @endforelse
    </div>
    <div class="modal" id="modalUlasan" hidden>
        <div class="modal-box">
            <button type="button" class="modal-close" data-close aria-label="Tutup">&times;</button>
            <h3>Beri Ulasan</h3>
            <p class="modal-sub" id="ulasanNama"></p>

            <form method="POST" id="formUlasan" data-action="{{ route('ulasan.store', ':id') }}">
                @csrf
                <div class="stars">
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

    <div class="modal" id="modalDetail" hidden>
        <div class="modal-box modal-lg">
            <button type="button" class="modal-close" data-close aria-label="Tutup">&times;</button>

            <div class="dt-head">
                <svg class="dt-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 7h12l1 13H5L6 7z" />
                    <path d="M9 7a3 3 0 016 0" />
                </svg>
                <div>
                    <h3>Detail &amp; Progres Pesanan <span id="dtOrderId"></span>
                        <span class="dt-badge" id="dtStatus"></span>
                    </h3>
                    <p class="dt-sub" id="dtSub"></p>
                </div>
            </div>

            <div class="dt-card">
                <div class="dt-card-title">
                    <span>Status Pelacakan Jahitan</span>
                    <span class="dt-est" id="dtEstWrap" hidden>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                        <span id="dtEst"></span>
                    </span>
                </div>
                <div class="dt-steps" id="dtSteps"></div>
            </div>

            <div class="dt-grid">
                <div class="dt-card">
                    <div class="dt-card-title">Catatan</div>
                    <p class="dt-service" id="dtLayanan"></p>
                    <ul class="dt-notes" id="dtCatatan"></ul>
                    <a href="{{ url('/chat') }}" class="dt-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M4 5h16v11H9l-5 4V5z" />
                            <path d="M8 9.5h8M8 12.5h5" />
                        </svg>
                        Chat Penjahit
                    </a>
                </div>

                <div class="dt-card">
                    <div class="dt-card-title">
                        <span>Ringkasan Biaya</span>
                        <span class="dt-badge dt-badge-ok" id="dtBayar"></span>
                    </div>
                    <div class="dt-rows">
                        <div class="dt-row" data-field="no_tagihan"><span>No. Tagihan</span><b></b></div>
                        <div class="dt-row" data-field="meter"><span>Meter kain</span><b></b></div>
                        <div class="dt-row" data-field="jasa"><span>Biaya jasa</span><b></b></div>
                        <div class="dt-row" data-field="kain"><span>Biaya kain</span><b></b></div>
                        <div class="dt-row dt-total" data-field="total"><span>Total</span><b></b></div>
                    </div>
                    <button type="button" class="dt-btn" onclick="window.print()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 4v11M7.5 11l4.5 4.5 4.5-4.5M5 19h14" />
                        </svg>
                        Unduh Invoice
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('modalUlasan');
            const form = document.getElementById('formUlasan');

            document.querySelectorAll('.btn-ulasan').forEach(btn => {
                btn.addEventListener('click', () => {
                    form.action = form.dataset.action.replace(':id', btn.dataset.id);
                    document.getElementById('ulasanNama').textContent = btn.dataset.nama;
                    form.reset();
                    modal.hidden = false;
                });
            });

            modal.addEventListener('click', e => {
                if (e.target === modal || e.target.hasAttribute('data-close')) modal.hidden = true;
            });
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') modal.hidden = true;
            });
        })();

        (function () {
            const modal = document.getElementById('modalDetail');
            const $ = id => document.getElementById(id);

            document.querySelectorAll('.btn-detail').forEach(btn => {
                btn.addEventListener('click', () => {
                    const d = JSON.parse(btn.dataset.detail);

                    $('dtOrderId').textContent = '#' + d.order_id;
                    $('dtStatus').textContent = d.status;
                    $('dtSub').textContent = d.layanan + ' · Dipesan ' + d.tanggal;
                    $('dtLayanan').textContent = d.layanan;
                    $('dtEst').textContent = d.estimasi || '';
                    $('dtEstWrap').hidden = !d.estimasi;

                    const bayar = $('dtBayar');
                    bayar.textContent = d.bayar;
                    bayar.className = 'dt-badge ' + (d.bayar_ok ? 'dt-badge-ok' : 'dt-badge-no');

                    // tahapan
                    const steps = $('dtSteps');
                    steps.innerHTML = '';
                    d.steps.forEach(s => {
                        const el = document.createElement('div');
                        el.className = 'dt-step ' + s.state;
                        el.innerHTML = '<div class="dt-check"></div><b></b><small></small>';
                        el.querySelector('.dt-check').textContent = s.state === 'pending' ? '' : '✓';
                        el.querySelector('b').textContent = s.label;
                        el.querySelector('small').textContent = s.sub;
                        steps.appendChild(el);
                    });

                    // catatan
                    const notes = $('dtCatatan');
                    notes.innerHTML = '';
                    d.catatan.forEach(c => {
                        const li = document.createElement('li');
                        if (!c.done) li.className = 'no';
                        li.textContent = c.text;
                        notes.appendChild(li);
                    });
                    notes.hidden = d.catatan.length === 0;

                    // biaya
                    modal.querySelectorAll('.dt-row').forEach(row => {
                        const val = d[row.dataset.field];
                        row.hidden = !val;
                        row.querySelector('b').textContent = val || '';
                    });

                    modal.hidden = false;
                });
            });

            modal.addEventListener('click', e => {
                if (e.target === modal || e.target.hasAttribute('data-close')) modal.hidden = true;
            });
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') modal.hidden = true;
            });
        })();
    </script>
@endsection