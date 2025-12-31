@extends('admin::layouts.master')
@section('content');
<main>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Category</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">Category</li>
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
                            <!-- <a href="{{route('admin.category.create')}}" class="btn btn-primary">-->
                            <!--    <i class="fas fa-plus"></i> Add Category-->
                            <!--</a>-->
                        </div>
                        <div class="card-body">
                            <table id="table" class="table table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text-center">S.No</th>
                                        <th>Name</th>
                                        <!--<th>Action</th>    -->
                                    </tr>
                                </thead>
                                   <tbody>
                                        @foreach($categories as $index => $categorie)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>{{ $categorie->name }}</td>
                                                <!--<td class="text-center">-->
                                                <!--    <a href="{{route('admin.category.edit',base64_encode($categorie->id))}}" class="btn btn-sm btn-info" title="Edit">-->
                                                <!--        <i class="fa fa-edit"></i>-->
                                                <!--    </a>-->
                                                <!--</td>-->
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