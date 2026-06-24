<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nota Transaksi Digital</title>
    <style>
        body { font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif; color: #333; line-height: 1.6; }
        .invoice-box { max-width: 800px; margin: auto; padding: 20px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); }
        .table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
        .table th { background: #f8f9fa; border-bottom: 2px solid #ddd; font-weight: bold; padding: 12px; font-size: 14px; }
        .table td { padding: 12px; border-bottom: 1px solid #eee; font-size: 14px; }
        .total-row { font-weight: bold; background: #f8f9fa; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .title { font-size: 26px; font-weight: bold; color: #2c3e50; margin-bottom: 5px; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table style="width: 100%; margin-bottom: 30px;">
            <tr>
                <td>
                    <div class="title">SPAREPART KOMPUTER STORE</div>
                    <small>Sistem Informasi E-Commerce </small>
                </td>
                <td class="text-right" style="vertical-align: top;">
                    <strong>NOTA PENJUALAN</strong><br>
                    ID Transaksi: #ORD-{{ $order->id }}<br>
                    Tanggal Cetak: {{ date('d M Y') }}
                </td>
            </tr>
        </table>

        <table style="width: 100%; margin-bottom: 30px; background: #fafafa; padding: 15px; border-radius: 6px;">
            <tr>
                <td>
                    <strong>Tujuan Pengiriman:</strong><br>
                    Nama Customer : {{ $order->user->name ?? 'Pelanggan Lama' }}<br>
                    No. Telepon : {{ $order->reciver_phone }}<br>
                    Alamat Lengkap: {{ $order->reciver_address }}
                </td>
            </tr>
        </table>

        <table class="table">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th class="text-center">Harga Satuan</th>
                    <th class="text-center">Kuantitas</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
    @foreach($ordersInInvoice as $item)
    <tr>
        <td>{{ $item->product->product_title ?? 'Produk' }}</td>
        <td class="text-center">Rp {{ number_format($item->product->product_price ?? 0, 0, ',', '.') }}</td>
        <td class="text-center">{{ $item->quantity ?? 1 }}x</td>
        <td class="text-right">Rp {{ number_format(($item->product->product_price ?? 0) * ($item->quantity ?? 1), 0, ',', '.') }}</td>
    </tr>
    @endforeach

    <tr class="total-row">
        <td colspan="3" class="text-right">Total Pembayaran :</td>
        <td class="text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
    </tr>
</tbody>
        </table>
    </div>
</body>
</html>