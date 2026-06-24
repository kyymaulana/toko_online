@extends('maindesign')

@section('viewcart_product')

<style>
    * {
        box-sizing: border-box;
        font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
    }

    body {
        background: #f4f6f9;
    }

    .cart-container {
        max-width: 1100px;
        margin: 40px auto;
        padding: 0 20px;
    }

    h2 {
        margin-bottom: 25px;
        font-weight: 700;
        color: #2c3e50;
    }

    .cart-box {
        display: flex;
        gap: 30px;
    }

    /* TABLE STYLING */
    .cart-table {
        flex: 2;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 16px;
        text-align: center;
        border-bottom: 1px solid #f1f2f6;
        vertical-align: middle; /* Membuat semua item sejajar di tengah secara vertikal */
    }

    th {
        background: #f8f9fa;
        color: #7f8c8d;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    /* Layout Produk (Gambar & Teks bersandingan) */
    .product-cell {
        display: flex;
        align-items: center;
        gap: 15px;
        text-align: left;
    }

    .product-cell img {
        width: 75px;
        height: 75px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #eaeaea;
    }

    .product-title {
        font-weight: 600;
        color: #2c3e50;
        font-size: 14px;
        line-height: 1.4;
    }

    /* Input Quantity Modern */
    .qty-input {
        width: 65px;
        height: 38px;
        text-align: center;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-weight: 600;
        color: #333;
        outline: none;
        transition: all 0.2s;
    }

    .qty-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .product-price {
        font-weight: 600;
        color: #2c3e50;
        font-size: 15px;
    }

    /* Tombol Hapus Bulat */
    .remove-btn {
        color: #e74c3c;
        font-size: 18px;
        text-decoration: none;
        display: inline-block;
        width: 32px;
        height: 32px;
        line-height: 30px;
        border-radius: 50%;
        background: #fff5f5;
        border: 1px solid #ffe3e3;
        font-weight: bold;
        transition: all 0.2s;
    }

    .remove-btn:hover {
        background: #e74c3c;
        color: #fff;
        border-color: #e74c3c;
    }

    /* ALERT BANNER */
    .alert-success {
        background: #e6f4ea;
        color: #137333;
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 500;
        border-left: 4px solid #137333;
    }

    /* SUMMARY STYLING */
    .summary {
        flex: 1;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        padding: 24px;
        height: fit-content;
    }

    .summary h3 {
        margin-bottom: 20px;
        color: #2c3e50;
        font-size: 18px;
        font-weight: 700;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 14px;
        color: #7f8c8d;
        font-size: 14px;
    }

    .total {
        font-weight: 700;
        font-size: 18px;
        color: #2c3e50;
        border-top: 1px dashed #eee;
        padding-top: 14px;
        margin-top: 14px;
    }

    .checkout {
        display: block;
        width: 100%;
        padding: 14px;
        background: #27ae60;
        color: #fff;
        text-align: center;
        text-decoration: none;
        border-radius: 8px;
        margin-top: 20px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        font-size: 15px;
        transition: background 0.2s;
    }

    .checkout:hover {
        background: #219150;
    }

    .back {
        display: inline-block;
        margin-top: 15px;
        color: #7f8c8d;
        text-decoration: none;
        font-size: 14px;
    }

    .back:hover {
        color: #2c3e50;
    }

    .checkout-form label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 6px;
        margin-top: 14px;
    }

    .checkout-form input,
    .checkout-form select,
    .checkout-form textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
    }

    .checkout-form input:focus,
    .checkout-form select:focus,
    .checkout-form textarea:focus {
        border-color: #27ae60;
    }

    .checkout-form textarea {
        resize: none;
        height: 80px;
    }

    /* SUCCESS POPUP */
    .success-popup {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        animation: fadeIn 0.3s ease;
    }

    .success-content {
        background: #fff;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        width: 350px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        animation: scaleUp 0.3s ease;
    }

    .check-icon {
        width: 70px;
        height: 70px;
        background: #27ae60;
        color: white;
        font-size: 35px;
        font-weight: bold;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 15px;
    }

    .success-content h3 {
        margin-bottom: 10px;
        color: #27ae60;
    }

    .success-content p {
        color: #555;
        margin-bottom: 20px;
    }

    .success-content button {
        padding: 10px 25px;
        border: none;
        background: #27ae60;
        color: white;
        border-radius: 8px;
        cursor: pointer;
        font-size: 15px;
    }

    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes scaleUp { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }

    @media (max-width: 768px) {
        .cart-box {
            flex-direction: column;
        }
    }
</style>

<div class="cart-container">
    <h2>🛒 Keranjang Belanja</h2>

    @if(session('cart_message'))
        <div class="alert-success">
            ✓ {{ session('cart_message') }}
        </div>
    @endif

    <div class="cart-box">

        <!-- CART LIST -->
        <div class="cart-table">
            <table>
                <thead>
                    <tr>
                        <th style="text-align: left; padding-left: 20px;">Produk</th>
                        <th>Quantity</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

                @forelse($cart as $cart_product)
                    <tr>
                        <!-- Kolom Produk Lebih Rapi -->
                        <td style="padding-left: 20px;">
                            <div class="product-cell">
                                <img src="{{ asset('products/'.$cart_product->product->product_image) }}">
                                <div class="product-title">
                                    {{ $cart_product->product->product_title }}
                                </div>
                            </div>
                        </td>
                        
                        <!-- Kolom Quantity Input Modern -->
                        <td>
                            <form action="{{ route('updatecartproduct', $cart_product->product_id) }}" method="POST" style="margin:0;">
                                @csrf
                                @method('PATCH')
                                <input type="number" 
                                       name="quantity" 
                                       value="{{ $cart_product->quantity }}" 
                                       min="1" 
                                       class="qty-input" 
                                       onchange="this.form.submit()">
                            </form>
                        </td>
                        
                        <!-- Kolom Harga -->
                        <td>
                            <span class="product-price">
                                Rp {{ number_format($cart_product->product->product_price * $cart_product->quantity) }}
                            </span>
                        </td>
                        
                        <!-- Kolom Aksi Tombol Hapus Bulat -->
                        <td>
                            <a href="{{ route('removecartproduct', $cart_product->product_id) }}"
                               onclick="return confirm('Hapus produk ini?')"
                               class="remove-btn">&times;</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 40px; color: #7f8c8d;">Keranjang masih kosong</td>
                    </tr>
                @endforelse

                </tbody>
            </table>
        </div>

        <!-- SUMMARY -->
        <div class="summary">
            <h3>Ringkasan</h3>

            <div class="summary-row">
                <span>Total Item</span>
                <span style="font-weight:600; color:#2c3e50;">{{ $cart->sum('quantity') }}</span>
            </div>

            <div class="summary-row total">
                <span>Total</span>
                <span>
                    Rp {{ number_format(
                        $cart->sum(fn($item) => $item->product->product_price * $item->quantity)
                    ) }}
                </span>
            </div>

            @if($cart->isNotEmpty())
                <!-- FORM CHECKOUT -->
                <form action="{{ route('confrim_order') }}" method="POST" class="checkout-form">
                    @csrf

                    <label>Metode Pembayaran</label>
                    <select name="payment_method" required>
                        <option value="">-- Pilih Metode Pembayaran --</option>
                        <option value="COD">COD (Bayar di Tempat)</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="E-Wallet">E-Wallet (Dana / OVO / Gopay)</option>
                    </select>

                    <label>Nomor Telepon</label>
                    <input type="text" name="reciver_phone" placeholder="08xxxxxxxxxx" required>

                    <label>Alamat Lengkap</label>
                    <textarea name="reciver_address" placeholder="Masukkan alamat lengkap..." minlength="10" required></textarea>

                    <button type="submit" name="submit" class="checkout">
                        Checkout
                    </button>
                </form>
            @else
                <div style="margin-top:20px; padding:12px; background:#ffecec; color:#d63031; border-radius:8px; text-align:center; font-size:14px;">
                    Keranjang masih kosong, silakan pilih produk terlebih dahulu.
                </div>
            @endif

            <a href="{{ route('viewallproducts') }}" class="back">
                ← Lanjut Belanja
            </a>
        </div>

    </div>
</div>

@if(session('confrim_order'))
<div class="success-popup" id="successPopup">
    <div class="success-content">
        <div class="check-icon">✔</div>
        <h3>Checkout Berhasil!</h3>
        <p>{{ session('confrim_order') }}</p>
        <button onclick="closePopup()">OK</button>
    </div>
</div>
@endif

<script>
function closePopup(){
    document.getElementById('successPopup').style.display = 'none';
}
</script>
@endsection