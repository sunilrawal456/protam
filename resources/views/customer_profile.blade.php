
@extends('layouts.master')
@section('content')
<main>
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">My Profile</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{route('customer.dashboard')}}">Home</a></li>
                            <li class="breadcrumb-item active">My Profile</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- First Card -->
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title">Customer Details</h3>
                                
                            </div>
                            <div class="card-body">
                                <div class="detail_sec">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label>Customer Name</label>
                                            <h4 class="detail-ttl">{{$customerDetails->name}} {{$customerDetails->last_name ?? " "}}</h4>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label>User Name</label>
                                            <h6 class="detail-ttl">{{$customerDetails->user_name ?? "-"}}</h6>
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label>Email</label>
                                            <h6 class="detail-ttl">{{$customerDetails->email ?? "-"}}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Second Card -->
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title">Company Detail</h3>
                               
                            </div>
                            <div class="card-body">
                                <div class="detail_sec">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label>Company Name</label>
                                            <h6 class="detail-ttl">{{$customerDetails->company_name ?? "-"}}</h6>
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label>Tax Id</label>
                                            <h6 class="detail-ttl">{{$customerDetails->tax_id ?? "-"}}</h6>
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label>Address</label>
                                            <h6 class="detail-ttl">{{$customerDetails->address ?? "-"}}</h6>
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label>Commune</label>
                                            <h6 class="detail-ttl">{{$customerDetails->commune ?? "-"}}</h6>
                                        </div>
                                        <!--<div class="col-md-4 mb-3">-->
                                        <!--    <label>Price Factor</label>-->
                                        <!--    <h6 class="detail-ttl">{{$customerDetails->prime_factor ?? "-"}}</h6>-->
                                        <!--</div>-->
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <!--<a href="{{ url()->previous() }}" class="btn btn-secondary">-->
                                <!--    <i class="fas fa-arrow-left mr-1"></i> Back to List-->
                                <!--</a>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>
@endsection