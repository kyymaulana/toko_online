@extends('admin.maindesign')

<base href="/public">
@section('add_product')

@if(session('product_message'))
    <div class="alert alert-success">
        {{ session('product_message') }}
    </div>
@endif

<div class="container mt-4">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Product</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.postupdateproduct', $product->id) }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Product Title</label>
                    <input type="text" 
                           name="product_title" 
                           class="form-control"
                           value="{{ $product->product_title }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="product_description" 
                              class="form-control" 
                              rows="4">{{ $product->product_description }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" 
                               name="product_quantity" 
                               class="form-control"
                               value="{{ $product->product_quantity }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" 
                               name="product_price" 
                               class="form-control"
                               value="{{ $product->product_price }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    <img src="{{ asset('products/'.$product->product_image) }}" 
                         class="img-thumbnail mb-2" 
                         width="120">
                </div>

                <div class="mb-3">
                    <label class="form-label">Change Image</label>
                    <input type="file" 
                           name="product_image" 
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Category (Current: {{ $product->product_category }})
                    </label>
                    <select name="product_category" class="form-select">
                        @foreach($categories as $category)
                            <option value="{{ $category->category }}">
                                {{ $category->category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-success">
                    Update Product
                </button>
            </form>
        </div>
    </div>
</div>

@endsection
