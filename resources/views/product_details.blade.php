@extends('maindesign') 
<base href="/public">
@section('product_detail')
<style>
    body{
        background: #f4f7fb;
    }

    .product-card{
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: 0.3s;
    }

    .product-card:hover{
        transform: translateY(-5px);
    }

    .product-image{
        background: linear-gradient(135deg,#f8fafc,#e2e8f0);
        padding: 30px;
        text-align: center;
    }

    .product-image img{
        max-height: 400px;
        object-fit: contain;
        transition: 0.4s;
    }

    .product-image img:hover{
        transform: scale(1.05);
    }

    .product-detail{
        padding: 35px;
    }

    .product-title{
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 10px;
        color: #111827;
    }

    .category-badge{
        display: inline-block;
        background: #eef2ff;
        color: #4f46e5;
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .price{
        font-size: 34px;
        font-weight: bold;
        color: #10b981;
        margin-bottom: 20px;
    }

    .description{
        color: #6b7280;
        line-height: 1.8;
        margin-bottom: 25px;
    }

    .stock{
        font-size: 15px;
        margin-bottom: 25px;
    }

    .stock-success{
        color: #16a34a;
        font-weight: 600;
    }

    .stock-danger{
        color: #dc2626;
        font-weight: 600;
    }

    .btn-cart{
        background: linear-gradient(135deg,#2563eb,#1d4ed8);
        border: none;
        padding: 14px 28px;
        border-radius: 12px;
        color: white;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
        box-shadow: 0 8px 20px rgba(37,99,235,0.3);
    }

    .btn-cart:hover{
        transform: translateY(-2px);
        background: linear-gradient(135deg,#1d4ed8,#1e40af);
        color: white;
    }

    .btn-back{
        padding: 14px 28px;
        border-radius: 12px;
        text-decoration: none;
        border: 1px solid #d1d5db;
        color: #374151;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-back:hover{
        background: #111827;
        color: white;
    }

    /* SUCCESS ALERT */
    .cart-alert{
        background: linear-gradient(135deg,#10b981,#059669);
        color: white;
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 8px 20px rgba(16,185,129,0.3);
        animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn{
        from{
            opacity: 0;
            transform: translateY(-10px);
        }
        to{
            opacity: 1;
            transform: translateY(0);
        }
    }
    /* BACKGROUND OVERLAY */
.checkout-popup{
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.45);
    backdrop-filter: blur(3px);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 99999;
    animation: fadeIn 0.3s ease;
}

/* MODAL BOX */
.checkout-modal{
    width: 350px;
    background: white;
    border-radius: 22px;
    padding: 35px 30px;
    text-align: center;
    box-shadow: 0 20px 50px rgba(0,0,0,0.25);
    animation: popupScale 0.35s ease;
}

/* CHECK ICON */
.success-check{
    width: 85px;
    height: 85px;
    background: #22c55e;
    color: white;
    font-size: 48px;
    font-weight: bold;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 20px;
    box-shadow: 0 10px 25px rgba(34,197,94,0.4);
}

/* TITLE */
.checkout-modal h2{
    color: #22c55e;
    font-size: 36px;
    font-weight: bold;
    margin-bottom: 10px;
}

/* TEXT */
.checkout-modal p{
    color: #6b7280;
    font-size: 16px;
    margin-bottom: 28px;
}

/* BUTTON */
.checkout-modal button{
    background: #22c55e;
    color: white;
    border: none;
    padding: 12px 35px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.checkout-modal button:hover{
    background: #16a34a;
    transform: scale(1.05);
}

/* ANIMATION */
@keyframes popupScale{
    from{
        transform: scale(0.7);
        opacity: 0;
    }
    to{
        transform: scale(1);
        opacity: 1;
    }
}

@keyframes fadeIn{
    from{
        opacity: 0;
    }
    to{
        opacity: 1;
    }
}
</style>
@if(session('cart_message'))
<div class="checkout-popup" id="checkoutPopup">
    <div class="checkout-modal">
        <div class="success-check">
            ✓
        </div>
        <h2>Berhasil Ditambahkan ke Keranjang!</h2>
        <p>
            Product added to cart successfully
        </p>
        <button onclick="closePopup()">
            OK
        </button>
    </div>
</div>
@endif

<div class="container mt-5">
    <div class="product-card">
        <div class="row g-0">

            {{-- IMAGE --}}
            <div class="col-md-5">
                <div class="product-image">
                    <img src="{{ asset('products/'.$product->product_image) }}"
                         class="img-fluid"
                         alt="{{ $product->product_title }}">
                </div>
            </div>

            {{-- DETAIL --}}
            <div class="col-md-7">
                <div class="product-detail">

                    <h2 class="product-title">
                        {{ $product->product_title }}
                    </h2>

                    <div class="category-badge">
                        {{ $product->product_category }}
                    </div>

                    <div class="price">
                        Rp {{ number_format($product->product_price) }}
                    </div>

                    <div class="description">
                        {{ $product->product_description }}
                    </div>

                    <div class="stock">
                        <strong>Stock:</strong>

                        @if($product->product_quantity > 0)
                            <span class="stock-success">
                                {{ $product->product_quantity }} Available
                            </span>
                        @else
                            <span class="stock-danger">
                                Out of Stock
                            </span>
                        @endif
                    </div>

                    <div class="d-flex gap-3 mt-4">

                        @if($product->product_quantity > 0)
                            <a href="{{ route('add_to_cart', $product->id) }}"
                               class="btn-cart">
                                🛒 Add to Cart
                            </a>
                        @else
                            <button class="btn btn-secondary btn-lg" disabled>
                                Out of Stock
                            </button>
                        @endif

                        <a href="{{ route('viewallproducts') }}"
                           class="btn-back">
                            ← Back
                        </a>

                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
function closePopup(){
    document.getElementById('checkoutPopup').style.display = 'none';
}

// auto close 4 detik
setTimeout(() => {
    let popup = document.getElementById('checkoutPopup');

    if(popup){
        popup.style.display = 'none';
    }
}, 4000);
</script>
@endsection
