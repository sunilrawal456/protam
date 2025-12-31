@extends('layouts.master')
@section('content')


<style>
    
    .total-price-section {
    border: 1px solid #dee2e6;
    display: inline-block;
}
    
</style>
<main>
    <div class="content-wrapper">

        <!-- Page Header -->
        <div class="content-header">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <h1 class="m-0 text-primary">Quotation Details</h1>
                <ol class="breadcrumb float-sm-right mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">
                             Home
                        </a>
                    </li>
                    
                    <li class="breadcrumb-item active">
                      View Quotation
                    </li>
                </ol>
            </div>
        </div>

        <!-- Content Section -->
        <section class="content">
            <div class="container-fluid">
                <div class="card card-primary card-outline">

                    <!-- Card Header -->
                    <div class="card-header d-flex justify-content-end">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="row">

                            <!-- ==================== Basic Information (Show Once) ==================== -->
                            <div class="col-12 mb-3">
                                <h5 class="section-title bg-light p-2 rounded">
                                    <i class="fas fa-info-circle mr-2"></i> Basic Information
                                </h5>
                            </div>

                            @php
                                $basicInfo = [
                                   
                                    'Customer Name' => $quote->name ?? '-',
                                    'Company Name' => $quote->company ?? '-',
                                    'Supervisor' => $quote->supervisor ?? '-',
                                    'Construction Site' => $quote->construction_site ?? '-',
                                    'Address' => $quote->address ?? '-',
                                    'Budget' => $quote->budget ?? '-',
                                    'Version' => $quote->version ?? '-',
                                    'Quotation Date' =>date('d-M-Y', strtotime($quote->quote_date)) ?? '-',
                                    'Folio' => $quote->folio ?? '-',
                                ];
                            @endphp

                            @foreach($basicInfo as $label => $value)
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted">{{ $label }}</label>
                                    <h6 class="detail-ttl font-weight-bold text-dark">{{ $value }}</h6>
                                </div>
                            @endforeach

                        
                            <div class="col-12 mt-4">
                                <h5 class="section-title bg-light p-2 rounded">
                                    <i class="fas fa-list mr-2"></i> Quotations Detail
                                </h5>
                            </div>

                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                    <thead class="thead-light">
                                        <tr>
                                            <th style="color:white">S.No</th>
                                            <th style="color:white">Element</th>
                                            <th style="color:white">Height (mm)</th>
                                            <th style="color:white">Width (mm)</th>
                                            <th style="color:white">Delivery</th>
                                            <th style="color:white">Amount</th>
                                            <th style="color:white">Glass A (Type x Thickness(mm))</th>
                                            <th style="color:white">Glass B (Type x Thickness(mm))</th>
                                            <th style="color:white">Separator (Type / Thickness(mm) / Color)</th>
                                            <th style="color:white">Pieced (Thickness(mm))</th>
                                            <th style="color:white">Circular Cut (Thickness(mm))</th>
                                            <th style="color:white">Price($)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($quotes as $index => $item)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $item->element == 1 ? 'Vidrio' : 'Thermopanel' }}</td>
                                                <td>{{ $item->height ?? '-' }}</td>
                                                <td>{{ $item->width ?? '-' }}</td>
                                                <td>{{ $item->delivery ?? '-' }}</td>
                                                <td>{{ $item->amount ? number_format($item->amount, 2) : '-' }}</td>
                                                <td>
                                                    {{ $item->glasstype->name ?? '-' }} x {{ $item->glass_A_thickness ?? '-' }}
                                                    
                                                </td>
                                                <td>
                                                    @if(is_null($item->glass_B_thickness))
                                                        -
                                                    @endif

                                                    @if(($item->glass_B_thickness)) 
                                                    @if(isset($item->glasstype->name))
                                                        {{ $item->glasstype->name }} x {{ $item->glass_B_thickness ?? '-' }}
                                                    @else
                                                        -
                                                    @endif
                                                    
                                                    @endif    
                                                </td>
                                                <td>
                                                    @if(is_null($item->thickness_separator))
                                                      -
                                                    @endif
                                                    
                                                    @if($item->thickness_separator)
                                                        {{ $item->seprator->name ?? '-' }} /
                                                        {{ $item->thickness_separator ?? '-' }} /
                                                        {{ $item->color_separator ?? '-' }}
                                                    @endif
                                                </td>
                                               
                                                <td>
                                                    @if(is_null($item->piecedthickness))
                                                       -
                                                    @else
                                                    {{ $item->shapecut->name ?? '-' }} ({{ $item->piecedthickness ?? '-' }})
                                                    @endif
                                                </td>
                                                <td>
                                                    @if(is_null($item->circularthickness))
                                                       -
                                                    @else
                                                    {{ $item->circularcutdetail->name ?? '-' }} ({{ $item->circularthickness ?? '-' }})
                                                    @endif
                                                </td>
                                                <td>
                                                  {{ $item->price ?? '-' }}
                                                
                                                </td>    
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                </div>
                            </div>

                        </div>
                    </div>
                    
                    
                                        <!-- Add this after the table but before the card footer -->
        <div class="col-12 mt-3">
                <div class="d-flex justify-content-between align-items-center">
                    
                    
                    <div>
                        <a href="{{route('admin.quotation.pdf',$quotation_id)}}" class="btn btn-danger">
                            <i class="fas fa-file-pdf mr-1"></i> Download PDF
                        </a>
                    </div>
                    
                    
                    <!-- Total Price Section -->
                    <div class="total-price-section bg-light p-3 rounded">
                        <h6 class="font-weight-bold text-primary mb-0">
                            Total Price: ${{$total }}
                        </h6>
                    </div>
                    
                    <!-- PDF Download Button -->
                    
                    
                    
                </div>
            </div>

                    <!-- Card Footer -->
                    <div class="card-footer text-right">
                        <a href="{{ route('customer.quotation.view') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Back to List
                        </a>
                    </div>

                </div>
            </div>
        </section>
    </div>
</main>
@endsection

@push('styles')
<style>
    .section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #495057;
    }
    .sub-section-title {
        font-size: 1rem;
        font-weight: 500;
        border-bottom: 1px dashed #dee2e6;
        padding-bottom: 5px;
        margin-bottom: 15px;
    }
    .detail-ttl {
        padding: 5px 0;
        border-bottom: 1px solid #f1f1f1;
    }
    .card-primary.card-outline {
        border-top: 3px solid #007bff;
    }
    .table thead th {
        background: #f8f9fa;
        font-weight: 600;
        text-align: center;
    }
    .table td {
        text-align: center;
        vertical-align: middle;
    }
</style>
@endpush
