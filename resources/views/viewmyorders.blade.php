<x-app-layout>
    <x-slot name="header">
        <div class="py-4 px-6"
             style="background: linear-gradient(135deg, #0f172a, #1e293b, #111827); border-bottom: 1px solid rgba(255,255,255,0.1);">
            <h2 class="font-semibold text-2xl text-white dark:text-gray-200 leading-tight">
                📋 Dashboard Orderan
            </h2>
        </div>
    </x-slot>

    <style>
        /* Modern Table Styles */
        .order-table-container {
            background: linear-gradient(135deg, #0f172a, #1e293b, #111827);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .order-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .order-card-header {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .order-card-header h4 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
            color: white;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Modern Table */
        .modern-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            color: #e5e7eb;
        }

        .modern-table thead th {
            background: rgba(30, 41, 59, 0.8);
            color: #f3f4f6;
            font-weight: 600;
            padding: 1rem;
            border-bottom: 2px solid rgba(59, 130, 246, 0.5);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .modern-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .modern-table tbody tr:hover {
            background: rgba(59, 130, 246, 0.1);
            transform: scale(1.01);
        }

        .modern-table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .status-processing {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .status-completed {
            background: rgba(34, 197, 94, 0.2);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .status-cancelled {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        /* Form Controls */
        .status-form {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            justify-content: center;
        }

        .status-select {
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            background: rgba(30, 41, 59, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #e5e7eb;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .status-select:hover {
            border-color: #3b82f6;
            background: rgba(59, 130, 246, 0.1);
        }

        .status-select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.3);
        }

        .status-btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.5rem;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .status-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
        }

        /* Image Thumbnail */
        .order-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 0.5rem;
            border: 2px solid rgba(255, 255, 255, 0.1);
            transition: all 0.2s ease;
        }

        .order-image:hover {
            transform: scale(1.1);
            border-color: #3b82f6;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .modern-table thead {
                display: none;
            }
            
            .modern-table tbody tr {
                display: block;
                margin-bottom: 1rem;
                border-radius: 0.5rem;
                background: rgba(30, 41, 59, 0.4);
            }
            
            .modern-table tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 1rem;
                border: none;
                padding: 0.75rem;
            }
            
            .modern-table tbody td:before {
                content: attr(data-label);
                font-weight: 600;
                color: #9ca3af;
                font-size: 0.75rem;
                text-transform: uppercase;
            }
        }
    </style>

    <div class="order-table-container">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="order-card">
                <div class="order-card-header">
                    <h4>
                        📦 Daftar Orderan
                        <span style="font-size: 0.875rem; background: rgba(59,130,246,0.2); padding: 0.25rem 0.75rem; border-radius: 9999px;">
                            Total: {{ $orders->count() }} Pesanan
                        </span>
                    </h4>
                </div>

                <div class="card-body" style="padding: 1.5rem; overflow-x: auto;">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Customer Name</th>
                                <th>Nama Barang</th>
                                <th>Quantity</th>
                                <th>Alamat</th>
                                <th>No Phone</th>
                                <th>Price</th>
                                <th>Image</th>
                                <th width="200">Status & Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td data-label="Customer Name">
                                    <strong>{{ $order->user->name }}</strong>
                                </td>
                                <td data-label="Nama Barang">
                                    {{ $order->product->product_title }}
                                </td>
                                <td data-label="Quantity">
                                    {{ $order->quantity }}x
                                </td>
                                <td data-label="Alamat">
                                    {{ Str::limit($order->reciver_address, 50) }}
                                </td>
                                <td data-label="No Phone">
                                    {{ $order->reciver_phone }}
                                </td>
                                <td data-label="Price">
                                    <span style="color: #4ade80; font-weight: 600;">
                                        Rp{{ number_format($order->product->product_price * $order->quantity) }}
                                    </span>
                                </td>
                                <td data-label="Image" class="text-center">
                                    <img src="{{ asset('products/'.$order->product->product_image) }}" 
                                         class="order-image">
                                </td>
                                <td data-label="Status & Action">
                                    {{ $order->status }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>