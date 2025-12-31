
<style>
    .card-body {
    overflow: auto;
}
</style>

@extends('admin::layouts.master')
@section('content');
<main>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Quotations</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">Quote</li>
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
                        
                        <div class="card-body">
                            <table id="table" class="table table-bordered" >
                                <thead>
                                    <tr>
                                        <th class="text-center">S.No</th>
                                        <th>Date</th>
                                        <th>Company Name</th>
                                        <th>Customer</th>
                                     
                                        <th>Address</th>
                                        <th>Action</th>
                                      
                                    </tr>
                                </thead>
                                   <tbody>
                                       @foreach($quotes as $index =>$quote)
                                        <tr>
                                             <td>{{$index+1}}</td>
                                              <td>{{date('d-M-Y', strtotime($quote->quote_date))}}</td>
                                             <td>{{$quote->company??'-'}}</td>
                                             <td>{{$quote->customer->name??'-'}}</td>
                                         
                                             <td>{{$quote->address??'-'}}</td>
                                             <td class="text-center">
                                                <a href="{{route('view.quotation',$quote->quotation_id)}}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i> View Quotation
                                                </a>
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