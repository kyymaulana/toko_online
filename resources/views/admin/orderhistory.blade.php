@extends('admin.maindesign')

@section('view_orders')
<style>
    .badge-status { padding: 8px 12px; font-size: 13px; border-radius: 6px; }
    .download-btn { padding: 6px 12px; border: none; border-radius: 6px; background: #e67e22; color: #fff; font-size: 13px; text-decoration: none; }
    .download-btn:hover { background: #d35400; color: #fff; }
</style>

<div class="container mt-4">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Riwayat Pesanan Selesai</h4>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-secondary text-center">
                    <tr>
                        <th>Costumer Name</th>
                        <th>Nama barang</th>
                        <th>Qty</th> 
                        <th>Alamat</th>
                        <th>NO Phone</th>
                        <th>Total Price</th> 
                        <th>Image</th>
                        <th width="150">Status</th>
                        <th width="150">Unduh</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->user->name ?? 'User Terhapus' }}</td>
                        <td>{{ $order->product->product_title }}</td>
                        <td class="text-center">
                            <span class="badge bg-primary text-white" style="font-size: 13px;">{{ $order->quantity }}x</span>
                        </td>
                        <td>{{ Str::limit($order->reciver_address, 60) }}</td>
                        <td class="text-center">{{ $order->reciver_phone }}</td>
                        <td>Rp {{ number_format($order->product->product_price * $order->quantity, 0, ',', '.') }}</td>
                        <td class="text-center"> 
                            <img src="{{ asset('products/'.$order->product->product_image) }}" width="80" class="img-thumbnail">
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success text-white badge-status">Delivered</span>
                        </td>
                        <td class="text-center">
                            <a href="#" class="download-btn">Unduh</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection