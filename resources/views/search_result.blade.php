@extends('maindesign')

@section('index')
<div class="container">
  <h4 class="mb-4">
    Hasil pencarian: "{{ $keywords }}"
  </h4>

  @if($products->count() > 0)
    <div class="row">
      @foreach($products as $product)
        <div class="col-md-3 mb-4">
          <div class="card">
            <img src="{{ asset('storage/'.$product->image) }}" class="card-img-top">
            <div class="card-body">
              <h5>{{ $product->name }}</h5>
              <p>Rp {{ number_format($product->price) }}</p>
              <a href="{{ route('product.detail', $product->id) }}" class="btn btn-sm btn-primary">
                Detail
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @else
    <p class="text-danger">Produk tidak ditemukan 😢</p>
  @endif
</div>
@endsection
