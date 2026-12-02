<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Pesanan - JahitSantai</title>
    <style>
        body {
            margin: 0;
            background: #f4f6fb;
        }

        .bayar-wrap {
            max-width: 480px;
            margin: 40px auto;
            padding: 0 16px;
            font-family: Arial, Helvetica, sans-serif;
        }

        .bayar-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #1a1a2e;
        }

        .bayar-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            padding: 24px;
            margin-bottom: 24px;
        }

        .bayar-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 15px;
        }

        .bayar-label {
            color: #666;
        }

        .bayar-value {
            font-weight: 600;
            color: #1a1a2e;
            text-align: right;
        }

        .bayar-divider {
            border: none;
            border-top: 1px solid #e5e5e5;
            margin: 16px 0;
        }

        .bayar-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 18px;
        }

        .bayar-total-label {
            font-weight: 700;
        }

        .bayar-total-value {
            font-weight: 700;
            color: #1E2A4A;
        }

        .btn-bayar {
            display: block;
            width: 100%;
            background-color: #1E2A4A;
            color: #fff;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .btn-bayar:hover {
            background-color: #2B3556;
        }

        .btn-sukses {
            background-color: #16a34a;
        }

        .btn-sukses:hover {
            background-color: #15803d;
        }

        .status-lain {
            text-align: center;
            color: #dc2626;
            font-weight: 500;
        }

        .status-badge {
            text-transform: capitalize;
        }
    </style>
</head>

<body>

    <div class="bayar-wrap">
        <h1 class="bayar-title">Pembayaran Pesanan</h1>

        <div class="bayar-card">
            <div class="bayar-row">
                <span class="bayar-label">No. Pesanan</span>
                <span class="bayar-value">{{ $pesanan->order_id }}</span>
            </div>
            <div class="bayar-row">
                <span class="bayar-label">Penerima</span>
                <span class="bayar-value">{{ $pesanan->nama_penerima }}</span>
            </div>
            <div class="bayar-row">
                <span class="bayar-label">Metode Pengiriman</span>
                <span class="bayar-value">
                    {{ $pesanan->metode_pengiriman === 'kurir' ? 'Kurir' : 'Ambil Sendiri' }}
                </span>
            </div>
            <div class="bayar-row">
                <span class="bayar-label">Status</span>
                <span class="bayar-value status-badge">{{ $pesanan->status }}</span>
            </div>

            <hr class="bayar-divider">

            <div class="bayar-total-row">
                <span class="bayar-total-label">Total</span>
                <span class="bayar-total-value">
                    Rp {{ number_format($pesanan->total, 0, ',', '.') }}
                </span>
            </div>
        </div>

        @if (in_array($pesanan->status, ['pending', 'menunggu_pembayaran']))
            <button id="pay-button" class="btn-bayar">Bayar Sekarang</button>
        @elseif($pesanan->status === 'paid' || $pesanan->status === 'success')
            <a href="{{ route('pesanan.sukses', $pesanan->id) }}" class="btn-bayar btn-sukses">
                Pembayaran Berhasil — Lihat Detail
            </a>
        @else
            <p class="status-lain">Status pesanan: {{ $pesanan->status }}</p>
        @endif
    </div>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>

    <script>
        const urlSukses = '{{ route('pesanan.sukses', $pesanan->id) }}';
        document.getElementById('pay-button')?.addEventListener('click', function () {
            snap.pay('{{ $pesanan->snap_token }}', {
                onSuccess: function () { window.location.href = urlSukses; },
                onPending: function () { window.location.href = urlSukses; },
                onError: function () { alert('Pembayaran gagal, silakan coba lagi.'); }
            });
        });
    </script>

</body>

</html>