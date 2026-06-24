@extends('admin.maindesign')

@section('add_category')

    @if(session('category_messagge'))
        <div class="alert alert-success">
            {{ session('category_messagge') }}
        </div>
    @endif
    <div class="container fluid">   
    <Form action="{{route('admin.postaddcategory')}}" method="POST" >
        @csrf
        <input type="text" name= "category" placeholder="Enter Category Name">
        <input type="submit" name = "submit" value="Add Category">
    </Form>
    </div>

@endsection
