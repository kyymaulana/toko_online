@extends('admin.maindesign')

@section('view_category')

@if(session('deletecategory_message'))
    <div class="alert alert-success">
        {{ session('deletecategory_message') }}
    </div>
@endif

@if(session('deleteproduct_message'))
    <div class="alert alert-danger">
        {{ session('deleteproduct_message') }}
    </div>
@endif

        <div class="list-inline-item">
        <form action="{{ route('admin.searchproduct') }}" method="post">
            @csrf
            <div class="form-group">
                <input type="text" name="search" placeholder="What are you searching for...">
                <button type="submit" class="submit">Search</button> 
            </div>
        </form>
        </div>

<div class="container mt-4">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Product List</h4>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-secondary text-center">
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Image</th>
                        <th>Category</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->product_title }}</td>
                        <td>{{ Str::limit($product->product_description, 60) }}</td>
                        <td class="text-center">{{ $product->product_quantity }}</td>
                        <td>Rp {{ number_format($product->product_price) }}</td>
                        <td class="text-center">
                            <img src="{{ asset('products/'.$product->product_image) }}" 
                                 width="80" 
                                 class="img-thumbnail">
                        </td>
                        <td>{{ $product->product_category }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.updateproduct', $product->id) }}" 
                               class="btn btn-warning btn-sm">
                                Update
                            </a>
                            <a href="{{ route('admin.deleteproduct', $product->id) }}" 
                               onclick="return confirm('Yakin ingin menghapus?')" 
                               class="btn btn-danger btn-sm">
                                Delete
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>

@endsection
