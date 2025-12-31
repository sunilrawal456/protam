@extends('admin::layouts.master')
@section('content');
<main>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Customer</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">Customer</li>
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
                            <a href="{{route('customer-create')}}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Customer
                            </a>
                        </div>
                        <div class="card-body">
                            <table id="table" class="table table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text-center">S.No</th>
                                        <th>Name</th>
                                        <th>User Name</th>
                                        <th>Company Name</th>
                                        <th>Price Factor</th>
                                        <th> Action</th>    
                                    </tr>
                                </thead>
                                 <tbody>
                                  @foreach($users as $index => $user)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $user->name.''.$user->last_name }}</td>
                                        <td>{{ $user->user_name }}</td>
                                        <td>{{ $user->company_name }}</td>
                                        <td>{{ $user->prime_factor }}</td>
                                        <td class="text-center">
                                            <a href="{{route('users.show', $user->id)}}" class="btn btn-sm btn-info" title="View">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            
                                            <a href="{{route('customer.edit',$user->id)}}" class="btn btn-sm btn-info" title="View">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                           
                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">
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