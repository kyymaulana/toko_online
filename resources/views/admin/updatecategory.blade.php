@extends('admin.maindesign')

<base href="/public">
@section('update_category')

    @if(session('updatecategory_message'))
        <div class="alert alert-success">
            {{ session('updatecategory_message') }}
        </div>
    @endif
    <div class="container fluid">   
    <Form action="{{route('admin.postupdatecategory',$category->id)}}" method="POST" >
        @csrf
        <input type="text" name= "category" value="{{$category->category}}">
        <input type="submit" name = "submit" value="update Category">
    </Form>  
    </div>

@endsection
