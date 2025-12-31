@extends('admin::layouts.master')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0">Edit Category</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}"></i> Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('admin.category.index')}}">Category</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0">
                        <!--<div class="card-header bg-primary text-white">-->
                        <!--    <h4 class="mb-0"><i class="nav-icon fas fa-box mr-2"></i>Category</h4>-->
                        <!--</div>-->
                        <form action="{{route('admin.category.update',base64_encode($category->id))}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                   <div class="col-md-6 mb-4">
                                        <label for="first_name">Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ old('name',$category->name) }}" placeholder="Enter  name">
                                        @if($errors->has('name'))
                                        <span class="text-danger">{{$errors->first('name')}}</span>  
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white text-right">
                                    <a href="{{ route('admin.category.index') }}" class="btn btn-secondary mr-2">
                                        <i class="fas fa-arrow-left mr-1"></i> Back
                                    </a>
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="fas fa-save mr-1"></i> Edit Category
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
