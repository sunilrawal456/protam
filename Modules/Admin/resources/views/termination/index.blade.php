@extends('admin::layouts.master')
@section('content');
<main>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Finish</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">Finish</li>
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
                            <h3 class="card-title"></h3>
                            <a href="{{route('admin.finish.create')}}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Finish
                            </a>
                        </div>
                        <div class="card-body">
                            <table id="table" class="table table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text-center">S.No</th>
                                        <th>Name</th>
                                        <th>Thickness</th>
                                        <th>Action</th>    
                                    </tr>
                                </thead>
                                   <tbody>
                                       @foreach($terminations as $index => $termination)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>{{ $termination->name  ?? 'N/A'  }}</td>
                                                <td>{{ $termination->terminationdetails->pluck('thickness')->implode(', ') ?: 'N/A' }}</td>

                                                <td class="text-center">
                                                <a href="{{route('admin.finish.edit',base64_encode($termination->id))}}" class="btn btn-sm btn-info" title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.finish.delete', base64_encode($termination->id)) }}" method="POST" style="display: inline-block;">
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