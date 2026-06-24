@extends('admin.maindesign')
@section('view_category')
    @if(session('deletecategory_message'))
        <div class="alert alert-success">
            {{ session('deletecategory_message') }}
        </div>
    @endif
<table style="width : 100%; border-collapse:font family Arial, sans-serif;">
    <thead>
          <tr style="background-color:#f2f2f2; text-align:left; padding:8px;">
            <th style="padding: 12 px; text-align: left; border-bottom:1 px solid #ddd;"><h2>Category Id</h2></th>
            <th style="padding: 12 px; text-align: left; border-bottom:1 px solid #ddd;"><h2>Category Name</h2></th>
             <th style="padding: 12 px; text-align: left; border-bottom:1 px solid #ddd;"><h2>Action</h2></th>
          </tr>
    </thead>
    <tbody> 
        @foreach($categories as $category)
    <tr style="border-bottom:1px solid #ddd; padding:8px;">
        <td style="padding: 12px;">{{$category->id}}</td>
        <td style="padding: 12px;">{{$category->category}}</td>
        <td class="p-2">
    <a href="{{ route('admin.categoryupdate',$category->id) }}" 
       class="btn btn-success btn-sm">
       Update
    </a>

    <a href="{{ route('admin.categorydelete',$category->id) }}" 
       onclick="return confirm('apa ingin hapus')" 
       class="btn btn-danger btn-sm">
       Delete
    </a>
</td>

        
     
    </tr>
    @endforeach
    </tbody>
</table>
@endsection