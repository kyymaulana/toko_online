@extends('maindesign')

@section('content')

<style>
.payment-container{
    max-width:900px;
    margin:40px auto;
    background:#fff;
    padding:25px;
    border-radius:8px;
    box-shadow:0 4px 10px rgba(0,0,0,.1);
    font-family:Arial, Helvetica, sans-serif;
}
.payment-title{
    margin-bottom:20px;
}
.payment-box{
    display:flex;
    gap:30px;
}
.payment-left, .payment-right{
    flex:1;
}
.payment-left h4,
.payment-right h4{
    margin-bottom:15px;
}
input, textarea, select{
    width:100%;
    padding:10px;
    margin-bottom:12px;
    border:1px solid #ccc;
    border-radius:5px;
}
textarea{
    resize:none;
    height:80px;
}
.summary-row{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
}
.total{
    font-weight:bold;
    font-size:18px;
}
.pay-btn{
    width:100%;
    padding:12px;
    background:#27ae60;
    border:none;
    color:#fff;
    font-size:16px;
    border-radius:6px;
    cursor:pointer;
}
.pay-btn:hover{
    background:#219150;
}
</style>

<div class="payment-container">
    <h2 class="payment-title">💳 Pembayaran</h2>

    <form action="{{ route('place.order') }}" method="POST">
        @csrf

        <div class="payment-box">

            <!-- LEFT -->
            <div class="payment-left">
                <h4>Data Penerima</h4>

                <input type="text" name="name" placeholder="Nama Lengkap" required>
                <input type="text" name="phone" placeholder="Nomor Telepon" required>
                <textarea name="address" placeholder="Alamat Lengkap" required></textarea>

                <h4>Metode Pembayaran</h4>
                <select name="payment_method" required>
                    <option value="COD">COD (Bayar di Tempat)</option>
                    <option value="Transfer">Transfer Bank</option>
                </select>
            </div>

            <!-- RIGHT -->
            <div class="payment-right">
                <h4>Ringkasan Pesanan</h4>

                <div class="summary-row">
                    <span>Total Item</span>
                    <span>{{ $cart->count() }}</span>
                </div>

                <div class="summary-row total">
                    <span>Total</span>
                    <span>Rp {{ number_format($total) }}</span>
                </div>

                <button class="pay-btn" type="submit">
                    Buat Pesanan
                </button>
            </div>

        </div>
    </form>
</div>

@endsection
