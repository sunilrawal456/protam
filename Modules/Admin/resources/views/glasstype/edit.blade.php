@extends('admin::layouts.master')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0">Edit SubCategory</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('admin.product.index')}}">Subcategory</a></li>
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
                        <form action="{{route('admin.product.update',base64_encode($glassType->id))}}" method="POST" enctype="multipart/form-data" autcomplete="off">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                    
                                    @php
                                        $selectedCategories = explode(',', $glassType->category_id);
                                    @endphp
                                    
                                    <div class="col-md-6 mb-4">
                                        <label for="name">Select Category</label>
                                           <select class="form-control" name="category">
                                              
                                                @foreach($categories as $categorie)
                                                <option value="{{$categorie->name}}" {{($categorie->name==$glassType->category_id)?'selected':''}}>{{$categorie->name}}</option>
                                                @endforeach
                                            </select>
                                        @if($errors->has('category'))
                                            <span class="text-danger">{{ $errors->first('category') }}</span>  
                                        @endif
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="name">Subcategory</label>
                                        <input type="text" name="name" class="form-control" value="{{ old('name',$glassType->name) }}" placeholder="Enter name">
                                        @if($errors->has('name'))
                                        <span class="text-danger">{{$errors->first('name')}}</span>  
                                        @endif
                                    </div>
                                </div>
                                
                                 @foreach($glassType->glassTypeDetails as $index => $detail)
                                <div class="row deleteRows">
                                    <div class="col-md-10">
                                        <div class="row">
                                            <div class="col-md-4 mb-4">
                                                <label for="thickness">Thickness</label>
                                                <input type="text" name="thickness[]" class="form-control" value="{{ old('thickness.'.$index, $detail->thickness) }}" placeholder="Enter thickness">
                                            </div>
                                            <div class="col-md-4 mb-4">
                                                <label for="protam_price">Protam Price</label>
                                                <input type="text" name="protam_price[]" class="form-control" value="{{ old('protam_price.'.$index, $detail->protam_price) }}" placeholder="Enter protam price">
                                            </div>
                                            <div class="col-md-4 mb-4">
                                                <label for="provider_price">Provider Price</label>
                                                <input type="text" name="provider_price[]" class="form-control" value="{{ old('provider_price.'.$index, $detail->provider_price) }}" placeholder="Enter provider price">
                                            </div>
                                           
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        @if($index == 0)
                                            <button type="button" class="addMoreBtn btn btn-success" style="margin-top: 32px !important;">Add more</button>
                                        @else
                                            <button type="button" class="btn btn-danger deleteRow" style="margin-top: 32px !important;">Delete</button>
                                        @endif
                                    </div>
                                </div>
                                @endforeach 
                                <main class="addMoreInsert">
                                    
                                </main>
                            </div>
                            
                      
                            
                            <div class="card-footer bg-white text-right">
                                    <a href="{{ route('admin.product.index') }}" class="btn btn-secondary mr-2">
                                        <i class="fas fa-arrow-left mr-1"></i> Back
                                    </a>
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="mr-1"></i> Edit Subcategory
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
@section('script')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(document).ready(function(){
    $('.addMoreBtn').click(function(){
        $('.addMoreInsert').append('<div class="row deleteRows"><div class=col-md-10><div class=row><div class="col-md-4 mb-4"><label for=name>Thickness</label> <input class=form-control name=thickness[] placeholder="Enter Thickness" value="{{ old('name') }}"> @if($errors->has('name')) <span class=text-danger>{{$errors->first('name')}}</span> @endif</div><div class="col-md-4 mb-4"><label for=name>Provider Price</label> <input class=form-control name=provider_price[] placeholder="Enter name"value="{{ old('name') }}"> @if($errors->has('name')) <span class=text-danger>{{$errors->first('name')}}</span> @endif</div><div class="col-md-4 mb-4"><label for=name>Protam Price</label> <input class=form-control name=protam_price[] placeholder="Enter name"value="{{ old('name') }}"> @if($errors->has('name')) <span class=text-danger>{{$errors->first('name')}}</span> @endif</div></div></div><div class=col-md-2><button style="margin-top: 32px !important;" class="addMoreBtn btn btn-danger deleteRow">Delete</button></div></div>');
    });
    $(document).on('click', '.deleteRow', function(){
        $(this).parent().parent().remove();
    });
});
</script>
@endsection