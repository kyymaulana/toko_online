@extends('admin.maindesign')

@section('view_orders')
<style>
    .status-form {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .status-select {
        padding: 6px 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        background-color: #fff;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .status-select:hover {
        border-color: #3498db;
    }

    .status-select:focus {
        outline: none;
        border-color: #3498db;
        box-shadow: 0 0 0 2px rgba(52,152,219,0.2);
    }

    .status-btn {
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        background: #3498db;
        color: #fff;
        font-size: 13px;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .status-btn:hover {
        background: #2980b9;
    }

    .download-btn {
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        background: #e67e22;
        color: #fff;
        font-size: 13px;
        cursor: pointer;
        transition: background 0.2s ease;
        text-decoration: none;
    }

    .download-btn:hover {
        background: #d35400;
        color: #fff;
    }

    .align-middle-group {
        vertical-align: middle !important;
    }
</style>

<div class="container mt-4">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Daftar Kelola Semua Pesanan</h4>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-secondary text-center">
                    <tr>
                        <th>Costumer Name</th>
                        <th>Nama barang</th>
                        <th>Qty</th> 
                        <th>Alamat</th>
                        <th>NO Phone</th>
                        <th>Total Price</th> 
                        <th>Image</th>
                        <th width="150">Action</th>
                        <th width="150">Unduh</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $ordersByUser = $orders->groupBy('user_id');
                    @endphp

                    @forelse($ordersByUser as $userId => $userOrders)
                        @php
                            $packages = $userOrders->groupBy(function($item) {
                                return trim($item->reciver_address) . '-' . trim($item->reciver_phone);
                            });
                            $isFirstUserRow = true;
                        @endphp

                        @foreach($packages as $packageKey => $packageItems)
                            @php
                                $packageTotalPrice = $packageItems->sum(function($item) {
                                    return $item->product->product_price * $item->quantity;
                                });
                                $packageStatus = $packageItems->first()->status;
                                $isFirstPackageRow = true;
                            @endphp

                            @foreach($packageItems as $order)
                            <tr>
                                @if($isFirstUserRow)
                                    <td rowspan="{{ $userOrders->count() }}" class="align-middle-group font-weight-bold">
                                        {{ $order->user->name ?? 'User Terhapus' }}
                                    </td>
                                    @php $isFirstUserRow = false; @endphp
                                @endif

                                <td>{{ $order->product->product_title }}</td>
                                
                                <td class="text-center">
                                    <span class="badge bg-primary text-white" style="font-size: 13px;">
                                        {{ $order->quantity }}x
                                    </span>
                                </td>
                                
                                @if($isFirstPackageRow)
                                    <td rowspan="{{ $packageItems->count() }}" class="align-middle-group">
                                        {{ Str::limit($order->reciver_address, 60) }}
                                    </td>

                                    <td rowspan="{{ $packageItems->count() }}" class="text-center align-middle-group">
                                        {{ $order->reciver_phone }}
                                    </td>
                                    
                                    <td rowspan="{{ $packageItems->count() }}" class="text-center align-middle-group font-weight-bold" style="color: #2ecc71; font-size: 15px;">
                                        Rp {{ number_format($packageTotalPrice, 0, ',', '.') }}
                                    </td>
                                @endif
                                
                                <td class="text-center"> 
                                    <img src="{{ asset('products/'.$order->product->product_image) }}" 
                                         width="80" 
                                         class="img-thumbnail">
                                </td>

                                @if($isFirstPackageRow)
                                    <td rowspan="{{ $packageItems->count() }}" class="text-center align-middle-group">
                                        @if($packageStatus == 'Delivered')
                                            <span class="badge bg-success text-white" style="font-size: 13px; padding: 8px 12px;">
                                                Delivered
                                            </span>
                                        @else
                                            <form action="{{ route('admin.change_status', $order->id) }}"
                                                  method="POST"
                                                  class="status-form">
                                                @csrf

                                                <select name="status" class="status-select">
                                                    <option value="{{ $packageStatus }}" selected>
                                                        {{ ucfirst($packageStatus) }}
                                                    </option>
                                                    <option value="Processing">Processing</option>
                                                    <option value="Shipped">Shipped</option>
                                                    <option value="Delivered">Delivered</option>
                                                </select>

                                                <button type="submit"
                                                        class="status-btn"
                                                        onclick="return confirm('Yakin ubah status untuk SELURUH BARANG di paket ini?')">
                                                    Update
                                                </button>
                                            </form>
                                        @endif
                                    </td>

                                    <td rowspan="{{ $packageItems->count() }}" class="text-center align-middle-group">
                                        @if($packageStatus == 'Delivered')
                                            <a href="{{ route('admin.downloadpdf', $order->id) }}" class="download-btn">Unduh</a>
                                        @else
                                            <span class="text-muted" style="font-weight: bold;">-</span>
                                        @endif
                                    </td>
                                    
                                    @php $isFirstPackageRow = false; @endphp
                                @endif
                            </tr>
                            @endforeach
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                Belum ada data pesanan yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection