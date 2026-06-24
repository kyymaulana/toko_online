@extends('admin.maindesign')

@section('add_product')

@if(session('product_message'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('product_message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Add New Product</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.postaddproduct') }}" 
                          method="POST" 
                          enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Product Title</label>
                            <input type="text" 
                                   name="product_title" 
                                   class="form-control"
                                   placeholder="Enter product title">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Product Description</label>
                            <textarea name="product_description" 
                                      class="form-control" 
                                      rows="4"
                                      placeholder="Product description..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Quantity</label>
                                <input type="number" 
                                       name="product_quantity" 
                                       class="form-control"
                                       placeholder="Enter quantity">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price</label>
                                <input type="number" 
                                       name="product_price" 
                                       class="form-control"
                                       placeholder="Enter price">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Product Image</label>
                            <input type="file" 
                                   name="product_image" 
                                   class="form-control">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Category</label>
                            <select name="product_category" class="form-select">
                                <option disabled selected>-- Select Category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->category }}">
                                        {{ $category->category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">
                                Add Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
