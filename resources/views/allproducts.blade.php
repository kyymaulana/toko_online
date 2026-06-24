@extends('maindesign')

@section('all_products')
<div class="container">
      <div class="heading_container heading_center">
        <h2>
          Semua Produk
        </h2>
      </div>
      <div class="row">
        @foreach ($products as $product)
        <div class="col-sm-6 col-md-4 col-lg-3">
          <div class="box">
            <a href="{{route('product_details', $product->id)}}">
              <div class="img-box">
                <img src="{{asset('products/'.$product->product_image)}}" alt="">
              </div>
              <div class="detail-box">
                <h6>
                  {{$product->product_title}}
                </h6>
                <h6>
                  Price
                  <span>
                    Rp{{$product->product_price}}
                  </span>
                </h6>
              </div>
              <div class="new">
                <span>
                  New 
                </span>
              </div>
            </a>
          </div>
        </div>
        @endforeach
      </div>
      <div class="btn-box">
        <a href="{{route('index')}}">
          Lihat semua produk terbaru
        </a>
      </div>
    </div>
@endsection