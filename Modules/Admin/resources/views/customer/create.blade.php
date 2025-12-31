@extends('admin::layouts.master')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0">Add Customer</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <ol class="breadcrumb float-sm-right bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('customer')}}">Customer</a></li>
                        <li class="breadcrumb-item active">Create</li>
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
                       <form action="{{route('customer.store')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                    <!-- First Name -->
                                    <div class="col-md-6 mb-4">
                                        <label for="first_name">First Name </label>
                                        <input type="text" name="first_name" id="first_name"
                                               class="form-control @error('first_name') is-invalid @enderror"
                                               value="{{ old('first_name') }}"
                                               placeholder="Enter first name">
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Last Name -->
                                    <div class="col-md-6 mb-4">
                                        <label for="last_name">Last Name </label>
                                        <input type="text" name="last_name" id="last_name"
                                               class="form-control @error('last_name') is-invalid @enderror"
                                               value="{{ old('last_name') }}"
                                               placeholder="Enter last name">
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Username -->
                                    <div class="col-md-6 mb-4">
                                        <label for="user_name">Username </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                
                                            </div>
                                            <input type="text" name="user_name" id="user_name"
                                                   class="form-control @error('user_name') is-invalid @enderror"
                                                   value="{{ old('user_name') }}"
                                                   placeholder="Enter username">
                                        </div>
                                        @error('user_name')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                   <!-- email -->
                                    <div class="col-md-6 mb-4">
                                        <label for="email">email </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                
                                            </div>
                                            <input type="email" name="email" id="email"
                                                   class="form-control @error('email') is-invalid @enderror"
                                                   value="{{ old('email') }}"
                                                   placeholder="Enter email">
                                        </div>
                                        @error('email')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    

                                    <!-- Company -->
                                    <div class="col-md-6 mb-4">
                                        <label for="company">Company Name</label>
                                        <input type="text" name="company" id="company"
                                               class="form-control @error('company') is-invalid @enderror"
                                               value="{{ old('company') }}"
                                               placeholder="Enter company name">
                                        @error('company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Tax ID -->
                                    <div class="col-md-6 mb-4">
                                        <label for="tax_id">Tax ID</label>
                                        <input type="text" name="tax_id" id="tax_id"
                                               class="form-control @error('tax_id') is-invalid @enderror"
                                               value="{{ old('tax_id') }}"
                                               placeholder="Enter tax identification number">
                                        @error('tax_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Address -->
                                    <div class="col-md-6 mb-4">
                                        <label for="address">Address</label>
                                        <input type="text" name="address" id="address"
                                               class="form-control @error('address') is-invalid @enderror"
                                               value="{{ old('address') }}"
                                               placeholder="Enter street address">
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Commune -->
                                    <div class="col-md-6 mb-4">
                                        <label for="commune">Commune</label>
                                        <input type="text" name="commune" id="commune"
                                               class="form-control @error('commune') is-invalid @enderror"
                                               value="{{ old('commune') }}"
                                               placeholder="Enter commune">
                                        @error('commune')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Price Factor -->
                                    <div class="col-md-6 mb-4">
                                        <label for="price_factor">Price Factor</label>
                                        <div class="input-group">
                                            <input type="number" name="price_factor" step="0.01" id="price_factor"
                                                   class="form-control @error('price_factor') is-invalid @enderror"
                                                   value="{{ old('price_factor', 1.0) }}"
                                                   placeholder="1.0">
                                            <div class="input-group-append">
                                                <span class="input-group-text">x</span>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">Multiplier for base prices</small>
                                        @error('price_factor')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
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