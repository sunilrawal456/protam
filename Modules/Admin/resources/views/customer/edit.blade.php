@extends('admin::layouts.master')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0">Edit Customer Detail   </h1>
                </div>
                <div class="col-sm-6 text-right">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('customer')}}">Customer</a></li>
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
                       <form action="{{route('customer.update',$customer->id)}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="card-body">
                                <div class="row">
                                    <!-- First Name -->
                                    <div class="col-md-6 mb-4">
                                        <!---->
                                        <label for="first_name">First Name </label>
                                        <input type="text" name="first_name" id="first_name"
                                               class="form-control"
                                               value="{{ old('first_name',$customer->name) }}"
                                               placeholder="Enter first name">
                                               @if($errors->has('first_name'))
                                                    <span class="text-danger">{{ $errors->first('first_name') }}</span>
                                                @endif

                                      
                                    </div>

                                    <!-- Last Name -->
                                    <div class="col-md-6 mb-4">
                                        <label for="last_name">Last Name </label>
                                        <input type="text" name="last_name" id="last_name"
                                               class="form-control "
                                               value="{{ old('last_name',$customer->last_name) }}"
                                               placeholder="Enter last name">
                                                @if($errors->has('last_name'))
                                                    <span class="text-danger">{{ $errors->first('last_name') }}</span>
                                                @endif
                                        
                                    </div>

                                    <!-- Username -->
                                    <div class="col-md-6 mb-4">
                                        <label for="user_name">Username </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                
                                            </div>
                                            <input type="text" name="user_name" id="user_name"
                                                   class="form-control"
                                                   value="{{ old('user_name',$customer->user_name) }}"
                                                   placeholder="Enter username">
                                        </div>
                                        
                                        @if($errors->has('user_name'))
                                                    <span class="text-danger">{{ $errors->first('user_name') }}</span>
                                        @endif
                                        
                                    </div>
                                    
                                   <!-- email -->
                                    <div class="col-md-6 mb-4">
                                        <label for="email">email </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                
                                            </div>
                                            <input type="email" name="email" id="email"
                                                   class="form-control "
                                                   value="{{ old('email',$customer->email) }}"
                                                   placeholder="Enter email">
                                        </div>
                                        
                                         @if($errors->has('email'))
                                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                         @endif
                                        
                                    </div>
                                    

                                    <!-- Company -->
                                    <div class="col-md-6 mb-4">
                                        <label for="company">Company Name</label>
                                        <input type="text" name="company" id="company"
                                               class="form-control"
                                               value="{{ old('company',$customer->company_name) }}"
                                               placeholder="Enter company name">
                                         @if($errors->has('company'))
                                            <span class="text-danger">{{ $errors->first('company') }}</span>
                                         @endif
                                       
                                    </div>

                                    <!-- Tax ID -->
                                    <div class="col-md-6 mb-4">
                                        <label for="tax_id">Tax ID</label>
                                        <input type="text" name="tax_id" id="tax_id"
                                               class="form-control"
                                               value="{{ old('tax_id',$customer->tax_id) }}"
                                               placeholder="Enter tax identification number">
                                         @if($errors->has('tax_id'))
                                            <span class="text-danger">{{ $errors->first('tax_id') }}</span>
                                         @endif
                                        
                                    </div>

                                    <!-- Address -->
                                    <div class="col-md-6 mb-4">
                                        <label for="address">Address</label>
                                        <input type="text" name="address" id="address"
                                               class="form-control "
                                               value="{{ old('address',$customer->address) }}"
                                               placeholder="Enter street address">
                                        @if($errors->has('address'))
                                            <span class="text-danger">{{ $errors->first('address') }}</span>
                                        @endif
                                        
                                    </div>

                                    <!-- Commune -->
                                    <div class="col-md-6 mb-4">
                                        <label for="commune">Commune</label>
                                        <input type="text" name="commune" id="commune"
                                               class="form-control"
                                               value="{{ old('commune',$customer->commune) }}"
                                               placeholder="Enter commune">
                                        @if($errors->has('commune'))
                                            <span class="text-danger">{{ $errors->first('commune') }}</span>
                                        @endif
                                    </div>

                                    <!-- Price Factor -->
                                    <div class="col-md-6 mb-4">
                                        <label for="price_factor">Price Factor</label>
                                        <div class="input-group">
                                            <input type="number" name="prime_factor" step="0.01" id="price_factor"
                                                   class="form-control"
                                                   value="{{ $customer->prime_factor }}"
                                                   placeholder="1.0">
                                            <div class="input-group-append">
                                                <span class="input-group-text">x</span>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">Multiplier for base prices</small>
                                        @if($errors->has('prime_factor'))
                                            <span class="text-danger">{{ $errors->first('prime_factor') }}</span>
                                        @endif
                                       
                                    </div>
                                    <!--password-->
                                    <div class="col-md-6 mb-4">
                                        <label for="password">Password</label>
                                        <input type="password" name="password" 
                                               class="form-control @error('password') is-invalid @enderror"
                                              
                                               placeholder="Enter password">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                 </div>
                            </div>
                           <!-- Footer -->
                            <div class="card-footer bg-white text-right">
                                
                                   <a href="{{ route('customer') }}" class="btn btn-secondary mr-2">
                                        <i class="fas fa-arrow-left mr-1"></i> Back
                                    </a>
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="fas fa-save mr-1"></i> Save Customer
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