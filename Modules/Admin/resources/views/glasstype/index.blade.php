@extends('admin::layouts.master')
<style>
    .new_subcat {
    width: 100%;
    text-align: end;
}
.colm_selec_categ form {
    display: flex;
    gap: 11px;
}
.colm_selec_categ form .form-check {
    width: 100%;
}
</style>
@section('content');
<main>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">SubCategory</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">Subcategory</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    @include('admin::alertmessage')
                    <div class="card">
                        
                        <div class="card-header d-flex justify-content-between align-items-center">
                               <div class="col-md-4 mb-4 colm_selec_categ">
                                <label for="category">Select Category</label>
                                    <form action="{{route('admin.product.index')}}" method="get">
                                        <div class="form-check pl-0">
                                            <select class="form-control" name="category">
                                                <option  value="">All</option>  
                                                @foreach($categories as $categorie)
                                                <option value="{{$categorie->name}}"  {{ $selectedCategory == $categorie->name ? 'selected' : '' }}  >{{$categorie->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <input type="submit" class="btn btn-primary">
                                    </form>
                               </div>
                            <div class="new_subcat">
                            <a href="{{route('admin.product.create')}}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Subcategory
                            </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="table" class="table table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text-center">S.No</th>
                                        <th>Category</th>
                                        <th>Subcategory</th>
                                        <th>Thickness</th>
                                        <th>Action</th>    
                                    </tr>
                                </thead>
                                   <tbody>
                                        @foreach($glassTypes as $index => $glassType)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>{{ $glassType->category_id??'-' }}</td>
                                                <td>{{ $glassType->name  ?? 'N/A'  }}</td>
                                                <td>{{ $glassType->glassTypeDetails->pluck('thickness')->implode(', ') ?: 'N/A' }} </td>
                                                <td class="text-center">
                                                <a href="{{route('admin.product.edit',base64_encode($glassType->id))}}" class="btn btn-sm btn-info" title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.product.delete', base64_encode($glassType->id)) }}" method="POST" style="display: inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger show_confirm" title="Delete">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                  </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
</main>
@endsection
@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
<script type="text/javascript">
     $('.show_confirm').click(function(event) {
         var form =  $(this).closest("form");
         var name = $(this).data("name");
         event.preventDefault();
         swal({
              title: `Are you sure you want to delete this record?`,
              icon: "warning",
              buttons: true,
              dangerMode: true,
           })

          .then((willDelete) => {
            if (willDelete) {
             form.submit();
            }
        });

      });
</script>
@endsection